<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidSolutionCatalysts\Adyen\Service;

use Adyen\Service\Checkout;
use Adyen\Service\Management;
use OxidEsales\Eshop\Application\Model\Country;
use OxidEsales\Eshop\Core\Config;
use OxidSolutionCatalysts\Adyen\Core\Module;
use OxidSolutionCatalysts\Adyen\Model\PayPalIntent;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * The capture settings configured at Adyen are the only source of truth, the module has no capture
 * setting of its own:
 * - capture delay of the merchant account (Management API, `GET /merchants/{merchantId}`,
 *   needs the role "Management API - Account read" for the API credential)
 * - intent of the PayPal connection (`/paymentMethods`, see PayPalIntent)
 *
 * The module only knows "immediate" and "manual". A delay of n days is handled as "immediate":
 * the payment is captured automatically, there is nothing to do in the backend. Without the
 * Management API role the Adyen default applies: immediate capture.
 *
 * The values are cached in the shop configuration (oxconfig) for CACHE_TTL seconds, as they are
 * also needed in webhooks and in the backend, and reloaded on the module settings page.
 *
 * @extendable-class
 */
class AdyenCaptureSettings
{
    public const CACHE_VAR_NAME = 'oscAdyenCaptureSettings';
    public const CACHE_TTL = 3600;

    public const SOURCE_ADYEN = 'adyen';
    public const SOURCE_DEFAULT = 'default';

    private AdyenSDKLoader $adyenSDK;
    private ModuleSettings $moduleSettings;
    private SessionSettings $sessionSettings;
    private Context $context;
    private Config $shopConfig;
    private LoggerInterface $logger;

    private ?array $settings = null;

    public function __construct(
        AdyenSDKLoader $adyenSDK,
        ModuleSettings $moduleSettings,
        SessionSettings $sessionSettings,
        Context $context,
        Config $shopConfig,
        LoggerInterface $logger
    ) {
        $this->adyenSDK = $adyenSDK;
        $this->moduleSettings = $moduleSettings;
        $this->sessionSettings = $sessionSettings;
        $this->context = $context;
        $this->shopConfig = $shopConfig;
        $this->logger = $logger;
    }

    /**
     * Capture in the shop backend, nothing is captured automatically
     */
    public function isManualCapture(string $paymentId): bool
    {
        return !$this->isPayPalDirectCapture($paymentId)
            && $this->getMerchantCaptureDelay() === Module::ADYEN_CAPTURE_DELAY_MANUAL;
    }

    /**
     * Captured right after the authorisation, by the module (PaymentGateway)
     */
    public function isImmediateCapture(string $paymentId): bool
    {
        return !$this->isManualCapture($paymentId);
    }

    /**
     * Ask Adyen in /payments to authorise only (additionalData.manualCapture). Always, except for
     * PayPal with a direct-capture connection (SALE): the PayPal SDK is loaded with intent
     * "capture" then and refuses an order Adyen creates with intent "authorize".
     * With "immediate" the module captures right after the authorisation, so the capture is
     * recorded in the order history and refunds are possible from the backend.
     */
    public function isAuthoriseOnly(string $paymentId): bool
    {
        return !$this->isPayPalDirectCapture($paymentId);
    }

    public function isPayPalDirectCapture(string $paymentId): bool
    {
        return $paymentId === Module::PAYMENT_PAYPAL_ID && $this->getPayPalIntent() === PayPalIntent::CAPTURE;
    }

    /**
     * "immediate" or "manual"
     */
    public function getMerchantCaptureDelay(): string
    {
        return $this->getRawMerchantCaptureDelay() === Module::ADYEN_CAPTURE_DELAY_MANUAL
            ? Module::ADYEN_CAPTURE_DELAY_MANUAL
            : Module::ADYEN_CAPTURE_DELAY_IMMEDIATE;
    }

    /**
     * As delivered by Adyen: "immediate", "manual", a number of days, or '' (not readable)
     */
    public function getRawMerchantCaptureDelay(): string
    {
        return (string)($this->getSettings()['captureDelay'] ?? '');
    }

    /**
     * true: the capture delay is read from Adyen, false: the Adyen default applies
     */
    public function isMerchantCaptureDelayFromAdyen(): bool
    {
        return ($this->getSettings()['source'] ?? '') === self::SOURCE_ADYEN;
    }

    /**
     * Intent of the PayPal connection. The /paymentMethods response of the current checkout wins
     * (session), otherwise the cached value.
     */
    public function getPayPalIntent(): string
    {
        $intent = $this->sessionSettings->getPayPalIntent();
        if ($intent !== '') {
            return $intent;
        }

        return (string)($this->getSettings()['payPalIntent'] ?? '');
    }

    /**
     * Reload from Adyen, e.g. on the module settings page
     */
    public function refresh(): void
    {
        $this->settings = $this->loadFromAdyen();
        $this->saveCache($this->settings);
    }

    protected function getSettings(): array
    {
        if (is_null($this->settings)) {
            $cached = $this->loadCache();
            if (is_null($cached)) {
                $this->refresh();
            } else {
                $this->settings = $cached;
            }
        }

        return $this->settings ?? [];
    }

    protected function loadFromAdyen(): array
    {
        $merchantAccount = $this->moduleSettings->getMerchantAccount();
        $settings = [
            'key' => $this->getCacheKey(),
            'time' => time(),
            'source' => self::SOURCE_DEFAULT,
            'captureDelay' => '',
            'payPalIntent' => '',
        ];

        try {
            $client = $this->adyenSDK->getAdyenSDK();
        } catch (Throwable $exception) {
            $this->logger->error('AdyenCaptureSettings: no Adyen client', ['exception' => $exception]);
            return $settings;
        }

        try {
            $merchant = (new Management($client))->merchantAccount->get($merchantAccount);
            $captureDelay = is_array($merchant) ? strtolower((string)($merchant['captureDelay'] ?? '')) : '';
            if ($captureDelay !== '') {
                $settings['captureDelay'] = $captureDelay;
                $settings['source'] = self::SOURCE_ADYEN;
            }
        } catch (Throwable $exception) {
            // typically HTTP 403: the API credential lacks the role "Management API - Account read"
            $this->logger->warning(
                'AdyenCaptureSettings: capture delay of the merchant account not readable,'
                . ' the Adyen default (immediate) applies',
                ['exception' => $exception]
            );
        }

        try {
            $currencyDecimals = $this->context->getActiveCurrencyDecimals();
            $paymentMethods = (new Checkout($client))->paymentMethods([
                'merchantAccount' => $merchantAccount,
                'countryCode' => $this->getHomeCountryIso(),
                'amount' => [
                    'currency' => $this->context->getActiveCurrencyName(),
                    'value' => '10' . str_repeat('0', $currencyDecimals),
                ],
            ]);
            $settings['payPalIntent'] = PayPalIntent::fromPaymentMethodsResponse(
                is_array($paymentMethods) ? $paymentMethods : []
            );
        } catch (Throwable $exception) {
            $this->logger->warning(
                'AdyenCaptureSettings: PayPal intent not readable from /paymentMethods',
                ['exception' => $exception]
            );
        }

        return $settings;
    }

    /**
     * The intent does not depend on the shopper: use the first home country of the shop, there is
     * no user in webhooks or on the command line
     */
    protected function getHomeCountryIso(): string
    {
        $homeCountries = (array)$this->shopConfig->getConfigParam('aHomeCountry');
        $countryId = (string)(reset($homeCountries) ?: '');
        $country = oxNew(Country::class);
        if ($countryId !== '' && $country->load($countryId)) {
            $countryIso = (string)$country->getFieldData('oxisoalpha2');
            if ($countryIso !== '') {
                return $countryIso;
            }
        }

        return 'DE';
    }

    protected function loadCache(): ?array
    {
        $value = $this->shopConfig->getShopConfVar(self::CACHE_VAR_NAME);
        $cached = is_string($value) ? json_decode($value, true) : null;

        if (
            !is_array($cached)
            || ($cached['key'] ?? '') !== $this->getCacheKey()
            || (int)($cached['time'] ?? 0) < time() - self::CACHE_TTL
        ) {
            return null;
        }

        return $cached;
    }

    protected function saveCache(array $settings): void
    {
        try {
            $this->shopConfig->saveShopConfVar('str', self::CACHE_VAR_NAME, (string)json_encode($settings));
        } catch (Throwable $exception) {
            $this->logger->error('AdyenCaptureSettings: cache not saved', ['exception' => $exception]);
        }
    }

    /**
     * A change of the credentials or of the operation mode invalidates the cache
     */
    protected function getCacheKey(): string
    {
        return md5(
            $this->moduleSettings->getOperationMode() . '|'
            . $this->moduleSettings->getMerchantAccount() . '|'
            . $this->moduleSettings->getAPIKey()
        );
    }
}
