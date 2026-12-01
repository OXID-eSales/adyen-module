<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidSolutionCatalysts\Adyen\Service;

use OxidSolutionCatalysts\Adyen\Service\Module as ModuleService;

class PaymentConfigService
{
    private Module $moduleService;
    private AdyenCaptureSettings $captureSettings;

    public function __construct(
        ModuleService $moduleService,
        AdyenCaptureSettings $captureSettings
    ) {

        $this->moduleService = $moduleService;
        $this->captureSettings = $captureSettings;
    }

    /**
     * Checks if the payment method is an Adyen payment method
     */
    public function isAdyenPayment(string $paymentId): bool
    {
        return $this->moduleService->isAdyenPayment($paymentId);
    }

    /**
     * Checks if the payment method is an Adyen credit card payment method
     */
    public function isAdyenCreditCardPayment(string $paymentId): bool
    {
        return $this->moduleService->isAdyenCreditCardPayment($paymentId);
    }

    /**
     * Capture in the shop backend, according to the capture settings at Adyen
     */
    public function isAdyenManualCapture(string $paymentId): bool
    {
        return ($this->moduleService->isCaptureDelay($paymentId) &&
            $this->captureSettings->isManualCapture($paymentId)
        );
    }

    /**
     * Captured by the module right after the authorisation, according to the capture settings at Adyen
     */
    public function isAdyenImmediateCapture(string|null $paymentId): bool
    {
        return (!is_null($paymentId) &&
            $this->moduleService->isCaptureDelay($paymentId) &&
            $this->captureSettings->isImmediateCapture($paymentId)
        );
    }
}
