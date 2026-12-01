<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidSolutionCatalysts\Adyen\Tests\Integration\Traits;

use OxidEsales\EshopCommunity\Internal\Container\ContainerFactory;
use OxidSolutionCatalysts\Adyen\Service\AdyenCaptureSettings;
use ReflectionMethod;

/**
 * Seeds the cache of AdyenCaptureSettings, so the tests need no Adyen API call
 */
trait CaptureSettingsCache
{
    protected function setAdyenCaptureSettingsCache(string $captureDelay, string $payPalIntent = ''): void
    {
        /** @var AdyenCaptureSettings $captureSettings */
        $captureSettings = ContainerFactory::getInstance()->getContainer()->get(AdyenCaptureSettings::class);

        $getCacheKey = new ReflectionMethod($captureSettings, 'getCacheKey');
        $getCacheKey->setAccessible(true);
        $saveCache = new ReflectionMethod($captureSettings, 'saveCache');
        $saveCache->setAccessible(true);

        $saveCache->invoke($captureSettings, [
            'key' => $getCacheKey->invoke($captureSettings),
            'time' => time(),
            'source' => AdyenCaptureSettings::SOURCE_ADYEN,
            'captureDelay' => $captureDelay,
            'payPalIntent' => $payPalIntent,
        ]);
    }
}
