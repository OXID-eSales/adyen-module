<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidSolutionCatalysts\Adyen\Tests\Unit\Service;

use OxidSolutionCatalysts\Adyen\Core\Module;
use OxidSolutionCatalysts\Adyen\Service\AdyenCaptureSettings;
use OxidSolutionCatalysts\Adyen\Service\SessionSettings;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

final class AdyenCaptureSettingsTest extends TestCase
{
    /**
     * @dataProvider captureProvider
     */
    public function testCaptureDecision(
        string $paymentId,
        string $captureDelay,
        string $source,
        string $cachedIntent,
        string $sessionIntent,
        bool $manual,
        bool $authoriseOnly
    ): void {
        $sut = $this->getSut($captureDelay, $source, $cachedIntent, $sessionIntent);

        $this->assertSame($manual, $sut->isManualCapture($paymentId));
        $this->assertSame(!$manual, $sut->isImmediateCapture($paymentId));
        $this->assertSame($authoriseOnly, $sut->isAuthoriseOnly($paymentId));
    }

    public function captureProvider(): array
    {
        $card = Module::PAYMENT_CREDITCARD_ID;
        $payPal = Module::PAYMENT_PAYPAL_ID;
        $adyen = AdyenCaptureSettings::SOURCE_ADYEN;
        $default = AdyenCaptureSettings::SOURCE_DEFAULT;

        return [
            'card, account manual' => [$card, 'manual', $adyen, '', '', true, true],
            'card, account immediate' => [$card, 'immediate', $adyen, '', '', false, true],
            'card, account n days = immediate' => [$card, '3', $adyen, '', '', false, true],
            'card, no management role = Adyen default immediate' => [$card, '', $default, '', '', false, true],
            'paypal auth, account manual' => [$payPal, 'manual', $adyen, 'authorize', '', true, true],
            'paypal auth, account immediate' => [$payPal, 'immediate', $adyen, 'authorize', '', false, true],
            'paypal sale (cache), account manual' => [$payPal, 'manual', $adyen, 'capture', '', false, false],
            'paypal sale (session wins)' => [$payPal, 'manual', $adyen, 'authorize', 'capture', false, false],
            'paypal unknown intent, account manual' => [$payPal, 'manual', $adyen, '', '', true, true],
            'card unaffected by paypal sale' => [$card, 'manual', $adyen, 'capture', 'capture', true, true],
        ];
    }

    public function testRawValues(): void
    {
        $sut = $this->getSut('5', AdyenCaptureSettings::SOURCE_ADYEN, 'authorize', '');
        $this->assertSame('5', $sut->getRawMerchantCaptureDelay());
        $this->assertSame(Module::ADYEN_CAPTURE_DELAY_IMMEDIATE, $sut->getMerchantCaptureDelay());
        $this->assertTrue($sut->isMerchantCaptureDelayFromAdyen());
        $this->assertSame('authorize', $sut->getPayPalIntent());

        $sut = $this->getSut('', AdyenCaptureSettings::SOURCE_DEFAULT, '', '');
        $this->assertFalse($sut->isMerchantCaptureDelayFromAdyen());
    }

    private function getSut(
        string $captureDelay,
        string $source,
        string $cachedIntent,
        string $sessionIntent
    ): AdyenCaptureSettings {
        $session = $this->createMock(SessionSettings::class);
        $session->method('getPayPalIntent')->willReturn($sessionIntent);

        $sut = $this->getMockBuilder(AdyenCaptureSettings::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['refresh'])
            ->getMock();

        $sessionProperty = new ReflectionProperty(AdyenCaptureSettings::class, 'sessionSettings');
        $sessionProperty->setAccessible(true);
        $sessionProperty->setValue($sut, $session);

        $settingsProperty = new ReflectionProperty(AdyenCaptureSettings::class, 'settings');
        $settingsProperty->setAccessible(true);
        $settingsProperty->setValue($sut, [
            'source' => $source,
            'captureDelay' => $captureDelay,
            'payPalIntent' => $cachedIntent,
        ]);

        return $sut;
    }
}
