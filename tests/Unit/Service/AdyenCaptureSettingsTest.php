<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidSolutionCatalysts\Adyen\Tests\Unit\Service;

use OxidSolutionCatalysts\Adyen\Core\Module;
use OxidSolutionCatalysts\Adyen\Service\AdyenCaptureSettings;
use OxidSolutionCatalysts\Adyen\Service\ModuleSettings;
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
        string $moduleOption,
        string $cachedIntent,
        string $sessionIntent,
        bool $manual,
        bool $authoriseOnly,
        bool $manualAllowed
    ): void {
        $sut = $this->getSut($moduleOption, $cachedIntent, $sessionIntent);

        $this->assertSame($manual, $sut->isManualCapture($paymentId));
        $this->assertSame(!$manual, $sut->isImmediateCapture($paymentId));
        $this->assertSame($authoriseOnly, $sut->isAuthoriseOnly($paymentId));
        $this->assertSame(
            $manualAllowed,
            $sut->isCaptureDelayAllowed($paymentId, Module::ADYEN_CAPTURE_DELAY_MANUAL)
        );
        $this->assertTrue($sut->isCaptureDelayAllowed($paymentId, Module::ADYEN_CAPTURE_DELAY_IMMEDIATE));
    }

    public function captureProvider(): array
    {
        $card = Module::PAYMENT_CREDITCARD_ID;
        $payPal = Module::PAYMENT_PAYPAL_ID;
        $manual = Module::ADYEN_CAPTURE_DELAY_MANUAL;
        $immediate = Module::ADYEN_CAPTURE_DELAY_IMMEDIATE;

        return [
            'card manual' => [$card, $manual, '', '', true, false, true],
            'card immediate' => [$card, $immediate, '', '', false, false, true],
            'card unaffected by paypal sale' => [$card, $manual, 'capture', 'capture', true, false, true],
            'paypal auth, manual' => [$payPal, $manual, 'authorize', '', true, true, true],
            'paypal auth, immediate' => [$payPal, $immediate, 'authorize', '', false, true, true],
            'paypal sale (cache), manual not possible' => [$payPal, $manual, 'capture', '', false, false, false],
            'paypal sale (cache), immediate' => [$payPal, $immediate, 'capture', '', false, false, false],
            'paypal sale (session wins)' => [$payPal, $manual, 'authorize', 'capture', false, false, false],
            'paypal unknown intent, manual' => [$payPal, $manual, '', '', true, true, true],
        ];
    }

    public function testRawValues(): void
    {
        $sut = $this->getSut(Module::ADYEN_CAPTURE_DELAY_MANUAL, 'authorize', '', '5');
        $this->assertSame('5', $sut->getRawMerchantCaptureDelay());
        $this->assertTrue($sut->isMerchantCaptureDelayFromAdyen());
        $this->assertSame('authorize', $sut->getPayPalIntent());

        $sut = $this->getSut(Module::ADYEN_CAPTURE_DELAY_MANUAL, '', '', '', AdyenCaptureSettings::SOURCE_DEFAULT);
        $this->assertFalse($sut->isMerchantCaptureDelayFromAdyen());
    }

    private function getSut(
        string $moduleOption,
        string $cachedIntent,
        string $sessionIntent,
        string $merchantCaptureDelay = 'manual',
        string $source = AdyenCaptureSettings::SOURCE_ADYEN
    ): AdyenCaptureSettings {
        $session = $this->createMock(SessionSettings::class);
        $session->method('getPayPalIntent')->willReturn($sessionIntent);

        $moduleSettings = $this->createMock(ModuleSettings::class);
        $moduleSettings->method('isManualCapture')
            ->willReturn($moduleOption === Module::ADYEN_CAPTURE_DELAY_MANUAL);
        $moduleSettings->method('isImmediateCapture')
            ->willReturn($moduleOption === Module::ADYEN_CAPTURE_DELAY_IMMEDIATE);

        $sut = $this->getMockBuilder(AdyenCaptureSettings::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['refresh'])
            ->getMock();

        foreach (
            [
                'sessionSettings' => $session,
                'moduleSettings' => $moduleSettings,
                'settings' => [
                    'source' => $source,
                    'captureDelay' => $merchantCaptureDelay,
                    'payPalIntent' => $cachedIntent,
                ],
            ] as $name => $value
        ) {
            $property = new ReflectionProperty(AdyenCaptureSettings::class, $name);
            $property->setAccessible(true);
            $property->setValue($sut, $value);
        }

        return $sut;
    }
}
