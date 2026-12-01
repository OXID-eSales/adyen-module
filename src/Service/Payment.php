<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidSolutionCatalysts\Adyen\Service;

use Exception;
use OxidEsales\Eshop\Application\Model\Address;
use OxidEsales\Eshop\Core\Registry;
use OxidSolutionCatalysts\Adyen\Core\Module;
use OxidSolutionCatalysts\Adyen\Core\Module as ModuleCore;
use OxidEsales\Eshop\Core\ViewConfig;
use OxidSolutionCatalysts\Adyen\Model\AdyenAPIPayments;
use OxidSolutionCatalysts\Adyen\Model\PayPalIntent;
use OxidEsales\Eshop\Application\Model\User;
use OxidSolutionCatalysts\Adyen\Traits\AdyenPayment;
use OxidEsales\Eshop\Application\Model\Payment as PaymentModel;
use OxidSolutionCatalysts\Adyen\Model\User as AdyenUser;
use OxidEsales\Eshop\Application\Controller\OrderController;

/**
 * @extendable-class
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects) is too high, hard to refactor
 */
class Payment extends PaymentBase
{
    use AdyenPayment;

    private array $paymentResult = [];

    private Context $context;

    private ModuleSettings $moduleSettings;

    private AdyenAPIResponsePayments $APIPayments;
    private CountryRepository $countryRepository;
    private AdyenAPILineItemsService $ApiLineItemsService;
    private SessionSettings $sessionSettings;
    private OxNewService $oxNewService;
    private UserAddress $userAddressService;

    public function __construct(
        Context $context,
        ModuleSettings $moduleSettings,
        AdyenAPIResponsePayments $APIPayments,
        CountryRepository $countryRepository,
        AdyenAPILineItemsService $ApiLineItemsService,
        SessionSettings $sessionSettings,
        OxNewService $oxNewService,
        UserAddress $userAddressService
    ) {
        $this->context = $context;
        $this->moduleSettings = $moduleSettings;
        $this->APIPayments = $APIPayments;
        $this->countryRepository = $countryRepository;
        $this->ApiLineItemsService = $ApiLineItemsService;
        $this->sessionSettings = $sessionSettings;
        $this->oxNewService = $oxNewService;
        $this->userAddressService = $userAddressService;
    }

    public function setPaymentResult(array $paymentResult): void
    {
        $this->paymentResult = $paymentResult;
    }

    public function getPaymentResult(): array
    {
        return $this->paymentResult;
    }

    public function collectPayments(
        float $amount,
        string $reference,
        array $paymentState,
        User $user,
        ViewConfig $viewConfig
    ): bool {
        $result = false;

        $payments = $this->oxNewService->oxNew(AdyenAPIPayments::class);
        $payments->setCurrencyName($this->context->getActiveCurrencyName());
        $payments->setReference($reference);
        $payments->setPaymentMethod($paymentState['paymentMethod'] ?? []);
        $payments->setOrigin($paymentState['origin'] ?? '');
        $payments->setBrowserInfo($paymentState['browserInfo'] ?? []);
        /** @var AdyenUser $user */
        $payments->setShopperEmail($paymentState['shopperEmail'] ?? $user->getAdyenStringData('oxusername'));
        $payments->setShopperIP($paymentState['shopperIP'] ?? $viewConfig->getRemoteAddress());
        $payments->setShopperReference($user->getId());
        $payments->setShopperCountryCode($this->countryRepository->getCountryIso());
        $payments->setLineItems($this->ApiLineItemsService->getLineItems());
        $payments->setCurrencyAmount($this->getAdyenAmount(
            $amount,
            $this->context->getActiveCurrencyDecimals()
        ));
        $payments->setMerchantAccount($this->moduleSettings->getMerchantAccount());
        $payments->setReturnUrl(
            $this->context->getPaymentReturnUrl(
                $viewConfig->getSessionChallengeToken(),
                $this->getDeliveryAddressMD5($user),
                $this->sessionSettings->getPspReference(),
                $this->sessionSettings->getResultCode(),
                $this->sessionSettings->getAmountCurrency()
            )
        );
        $payments->setMerchantApplicationName(Module::MODULE_NAME_EN);
        $payments->setMerchantApplicationVersion(Module::MODULE_VERSION_FULL);
        $payments->setPlatformName(Module::MODULE_PLATFORM_NAME);
        $payments->setPlatformVersion(Module::MODULE_PLATFORM_VERSION);
        $payments->setPlatformIntegrator(Module::MODULE_PLATFORM_INTEGRATOR);

        // The capture settings at Adyen are the only source of truth (AdyenCaptureSettings).
        // Adyen is always asked to authorise only, the module captures itself: right after the
        // authorisation if the merchant account captures immediately (PaymentGateway), otherwise
        // the capture is triggered in the shop backend. So every capture is recorded in the order
        // history and refunds are possible from the backend.
        // Exception: PayPal with a direct-capture connection (SALE, intent "capture" in
        // /paymentMethods). The PayPal SDK is loaded with that intent and refuses an order Adyen
        // creates with intent "authorize" for manualCapture, closing the window.
        $payments->setManualCapture(
            !(
                ($paymentState['paymentMethod']['type'] ?? '') === 'paypal'
                && $this->sessionSettings->getPayPalIntent() === PayPalIntent::CAPTURE
            )
        );

        $payments->setDeliveryAddress($this->userAddressService->getAdyenDeliveryAddress($user));
        $payments->setShopperName($this->userAddressService->getAdyenShopperName($user));

        try {
            $resultPayments = $this->APIPayments->getPayments($payments);
            if (is_array($resultPayments)) {
                $this->setPaymentResult($resultPayments);
                $result = true;
            }
        } catch (Exception $exception) {
            Registry::getLogger()->error("Error on getPayments call.", [$exception]);
            $this->setPaymentExecutionError(self::PAYMENT_ERROR_GENERIC);
        }
        return $result;
    }

    public function supportsCurrency(string $currency, string $paymentId): bool
    {
        // no supported_currencies field means all currency are supported
        if (!isset(ModuleCore::PAYMENT_DEFINTIONS[$paymentId]['supported_currencies'])) {
            return true;
        }

        return in_array($currency, ModuleCore::PAYMENT_DEFINTIONS[$paymentId]['supported_currencies']);
    }

    public function filterNonSupportedCurrencies(array &$payments, string $actualCurrency): array
    {
        return array_filter(
            $payments,
            function (PaymentModel $payment) use ($actualCurrency) {
                return $this->supportsCurrency($actualCurrency, $payment->getId());
            }
        );
    }

    public function filterNoSpecialMerchantId(array &$payments): array
    {
        return array_filter(
            $payments,
            function (PaymentModel $payment) {
                return !$this->isPayPalAndNoMerchantId($payment);
            }
        );
    }

    protected function isPayPalAndNoMerchantId(PaymentModel $payment): bool
    {
        return $payment->getId() === Module::PAYMENT_PAYPAL_ID
            && empty($this->moduleSettings->getPayPalMerchantId());
    }

    /**
     * Despite the historical "MD5" name, OXID core's
     * Order::validateDeliveryAddress() compares this against the raw
     * concatenated getEncodedDeliveryAddress() output, not an md5 hash
     * (see OXID core OrderController::getDeliveryAddressMD5 which also
     * returns the raw string). Hashing here would cause every redirect
     * return (Twint, Klarna) to be rejected as INVALIDDELADDRESSCHANGED.
     */
    protected function getDeliveryAddressMD5(User $oUser): string
    {
        $sDelAddress = $oUser->getEncodedDeliveryAddress();
        $sDelAddressId = Registry::getSession()->getVariable('deladrid');
        $sDelAddressId = is_string($sDelAddressId) ? $sDelAddressId : '';
        if ($sDelAddressId) {
            $oDelAdress = oxNew(Address::class);
            $oDelAdress->load($sDelAddressId);
            $sDelAddress .= $oDelAdress->getEncodedDeliveryAddress();
        }

        return $sDelAddress;
    }
}
