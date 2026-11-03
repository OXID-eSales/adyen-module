<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidSolutionCatalysts\Adyen\Model;

/**
 * @SuppressWarnings(PHPMD.TooManyFields) is too high, hard to refactor
 */
class AdyenAPIPayments
{
    protected string $reference;
    protected array $paymentMethod;
    protected string $merchantAccount;
    protected string $returnUrl;
    protected string $currencyName;
    protected string $currencyAmount;
    protected string $applicationName;
    protected string $applicationVersion;
    protected string $platformName;
    protected string $platformVersion;
    protected string $platformIntegrator;
    protected array $browserInfo;
    protected string $origin;
    protected string $shopperEmail;
    protected string $shopperIP;
    protected string $shopperReference;
    protected string $shopperCountryCode;
    protected array $lineItems;
    protected array $deliveryAddress;
    protected array $shopperName;
    protected bool $manualCapture = false;

    public function setReference(string $reference): void
    {
        $this->reference = $reference;
    }

    public function setPaymentMethod(array $paymentMethod): void
    {
        $this->paymentMethod = $paymentMethod;
    }

    public function setBrowserInfo(array $browserInfo): void
    {
        $this->browserInfo = $browserInfo;
    }

    public function setMerchantAccount(string $merchantAccount): void
    {
        $this->merchantAccount = $merchantAccount;
    }

    public function setReturnUrl(string $returnUrl): void
    {
        $this->returnUrl = $returnUrl;
    }

    public function setCurrencyName(string $currencyName): void
    {
        $this->currencyName = $currencyName;
    }

    public function setCurrencyAmount(string $currencyAmount): void
    {
        $this->currencyAmount = $currencyAmount;
    }

    public function setMerchantApplicationName(string $applicationName): void
    {
        $this->applicationName = $applicationName;
    }

    public function setMerchantApplicationVersion(string $applicationVersion): void
    {
        $this->applicationVersion = $applicationVersion;
    }


    public function setPlatformName(string $platformName): void
    {
        $this->platformName = $platformName;
    }

    public function setPlatformVersion(string $platformVersion): void
    {
        $this->platformVersion = $platformVersion;
    }

    public function setPlatformIntegrator(string $platformIntegrator): void
    {
        $this->platformIntegrator = $platformIntegrator;
    }

    public function setOrigin(string $origin): void
    {
        $this->origin = $origin;
    }

    public function setShopperEmail(string $shopperEmail): void
    {
        $this->shopperEmail = $shopperEmail;
    }

    public function setShopperIP(string $shopperIP): void
    {
        $this->shopperIP = $shopperIP;
    }

    public function setShopperReference(string $shopperReference): void
    {
        $this->shopperReference = $shopperReference;
    }

    public function setShopperCountryCode(string $shopperCountryCode): void
    {
        $this->shopperCountryCode = $shopperCountryCode;
    }

    public function setLineItems(array $lineItems): void
    {
        $this->lineItems = $lineItems;
    }

    public function setDeliveryAddress(array $deliveryAddress): void
    {
        $this->deliveryAddress = $deliveryAddress;
    }

    public function setShopperName(array $shopperName): void
    {
        $this->shopperName = $shopperName;
    }

    /**
     * Authorise only, the capture is triggered later from the shop. Without it Adyen applies the
     * capture delay of the merchant account.
     */
    public function setManualCapture(bool $manualCapture): void
    {
        $this->manualCapture = $manualCapture;
    }

    public function getAdyenPaymentsParams(): array
    {
        $params = [
            'paymentMethod' => $this->paymentMethod,
            'browserInfo' => $this->browserInfo,
            'amount' => [
                'currency' => $this->currencyName,
                'value' => $this->currencyAmount,
            ],
            'reference' => $this->reference,
            'returnUrl' => $this->returnUrl,
            'merchantAccount' => $this->merchantAccount,
            'applicationInfo' => [
                'merchantApplication' => [
                    'name' => $this->applicationName,
                    'version' => $this->applicationVersion
                ],
                'externalPlatform' => [
                    'name' => $this->platformName,
                    'version' => $this->platformVersion,
                    'integrator' => $this->platformIntegrator
                ]
            ],
            'deliveryAddress' => [
                'city' => $this->deliveryAddress['city'],
                'country' => $this->deliveryAddress['country'],
                'houseNumberOrName' => $this->deliveryAddress['houseNumberOrName'],
                'postalCode' => $this->deliveryAddress['postalCode'],
                'stateOrProvince' => $this->deliveryAddress['stateOrProvince'],
                'street' => $this->deliveryAddress['street'],
            ],
            'shopperName' => [
                'firstName' => $this->shopperName['firstName'],
                'gender' => 'UNKNOWN',
                'lastName' => $this->shopperName['lastName'],
            ],
            'shopperEmail' => $this->shopperEmail,
            'shopperIP' => $this->shopperIP,
            'shopperReference' => $this->shopperReference,
            'countryCode' => $this->shopperCountryCode,
            'authenticationData' => [
                'threeDSRequestData' => [
                    'nativeThreeDS' => 'preferred'
                ]
            ],
            'channel' => 'Web',
            'origin' => $this->origin,
            'lineItems' => $this->lineItems
        ];

        if ($this->manualCapture) {
            $params['additionalData'] = ['manualCapture' => 'true'];
        }

        return $params;
    }
}
