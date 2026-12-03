<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidSolutionCatalysts\Adyen\Controller\Admin;

use OxidSolutionCatalysts\Adyen\Core\Module;
use OxidSolutionCatalysts\Adyen\Service\AdyenCaptureSettings;
use OxidSolutionCatalysts\Adyen\Service\ModuleSettings;
use OxidSolutionCatalysts\Adyen\Traits\ServiceContainer;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * Checks the capture settings against the capture settings at Adyen when the module settings are
 * saved: "manual" for PayPal is not possible with a direct-capture PayPal connection (SALE).
 */
class ModuleConfiguration extends ModuleConfiguration_parent
{
    use ServiceContainer;

    public const CAPTURE_ERROR_PARAM = 'oscAdyenCaptureError';

    public function saveConfVars()
    {
        parent::saveConfVars();

        if ($this->_sModuleId !== Module::MODULE_ID) {
            return;
        }

        try {
            $this->checkCaptureSettings();
        } catch (Throwable $exception) {
            $this->getServiceFromContainer(LoggerInterface::class)->error(
                'ModuleConfiguration: capture settings not checked',
                ['exception' => $exception]
            );
        }
    }

    protected function checkCaptureSettings(): void
    {
        $captureSettings = $this->getServiceFromContainer(AdyenCaptureSettings::class);
        // the credentials may have changed with this save
        $captureSettings->refresh();

        $moduleSettings = $this->getServiceFromContainer(ModuleSettings::class);
        $paymentId = Module::PAYMENT_PAYPAL_ID;
        if (
            $moduleSettings->isManualCapture($paymentId)
            && !$captureSettings->isCaptureDelayAllowed($paymentId, Module::ADYEN_CAPTURE_DELAY_MANUAL)
        ) {
            $moduleSettings->saveCaptureDelay($paymentId, Module::ADYEN_CAPTURE_DELAY_IMMEDIATE);
            $this->addTplParam(self::CAPTURE_ERROR_PARAM, 'OSC_ADYEN_CONFIG_CAPTURE_PAYPAL_MANUAL_NOT_ALLOWED');
        }
    }
}
