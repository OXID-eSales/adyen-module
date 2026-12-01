<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidSolutionCatalysts\Adyen\Tests\Integration\Model;

use OxidEsales\TestingLibrary\UnitTestCase;
use OxidSolutionCatalysts\Adyen\Model\Payment;
use OxidSolutionCatalysts\Adyen\Core\Module;
use OxidSolutionCatalysts\Adyen\Tests\Integration\Traits\CaptureSettingsCache;

class PaymentTest extends UnitTestCase
{
    use CaptureSettingsCache;

    public function setup(): void
    {
        parent::setUp();
        foreach ($this->providerTestPaymentData() as $dataSet) {
            [$paymentId] = $dataSet;
            $payment = oxNew(Payment::class);
            $payment->setId($paymentId);
            $payment->assign([
                'oxpayment__oxactive' => true
            ]);
            $payment->save();
        }
    }

    public function tearDown(): void
    {
        parent::tearDown();
        foreach ($this->providerTestPaymentData() as $dataSet) {
            [$paymentId] = $dataSet;
            $payment = oxNew(Payment::class);
            $payment->load($paymentId);
            $payment->delete();
        }
    }

    /**
     * @dataProvider providerTestPaymentData
     */
    public function testIsAdyenPaymentAndCheckCapture($paymentId, $isManualCapture, $isImmediateCapture): void
    {
        // the capture settings come from Adyen only: merchant account "manual", PayPal "authorize"
        $this->setAdyenCaptureSettingsCache(Module::ADYEN_CAPTURE_DELAY_MANUAL, 'authorize');

        // Check:  isAdyenPayment
        $payment = oxNew(Payment::class);
        $payment->load($paymentId);
        $this->assertSame(isset(Module::PAYMENT_DEFINTIONS[$paymentId]), $payment->isAdyenPayment());

        // Check: showInPaymentCtrl
        $isActive = $payment->getFieldData('oxactive') === '1' ;
        $this->assertSame(
            (
                isset(Module::PAYMENT_DEFINTIONS[$paymentId]) &&
                Module::PAYMENT_DEFINTIONS[$paymentId]['paymentCtrl'] &&
                $isActive
            ),
            $payment->showInPaymentCtrl()
        );


        // Check: hideInitially
        $isActive = $payment->getFieldData('oxactive') === '1' ;
        $this->assertSame(
            (
                isset(Module::PAYMENT_DEFINTIONS[$paymentId]) &&
                Module::PAYMENT_DEFINTIONS[$paymentId]['hideInitially'] &&
                $isActive
            ),
            $payment->hideInitially()
        );

        // Check: showInOrderCtrl
        $isActive = $payment->getFieldData('oxactive') === '1' ;
        $this->assertSame(
            (
                isset(Module::PAYMENT_DEFINTIONS[$paymentId]) &&
                !Module::PAYMENT_DEFINTIONS[$paymentId]['paymentCtrl'] &&
                $isActive
            ),
            $payment->showInOrderCtrl()
        );

        // Check isAdyenManualCapture
        $this->assertSame(
            (
                isset(Module::PAYMENT_DEFINTIONS[$paymentId]) &&
                Module::PAYMENT_DEFINTIONS[$paymentId]['capturedelay'] &&
                $isManualCapture
            ),
            $payment->isAdyenManualCapture()
        );
        // Check isAdyenImmediateCapture
        $this->assertSame(
            (
                isset(Module::PAYMENT_DEFINTIONS[$paymentId]) &&
                Module::PAYMENT_DEFINTIONS[$paymentId]['capturedelay'] &&
                $isImmediateCapture
            ),
            $payment->isAdyenImmediateCapture()
        );

        $payment->assign([
            'oxpayment__oxactive' => true
        ]);
        $payment->save();
    }

    public function testPayPalDirectCaptureIsNeverManual(): void
    {
        $this->setAdyenCaptureSettingsCache(Module::ADYEN_CAPTURE_DELAY_MANUAL, 'capture');

        $payment = oxNew(Payment::class);
        $payment->load(Module::PAYMENT_PAYPAL_ID);
        $this->assertFalse($payment->isAdyenManualCapture());
        $this->assertTrue($payment->isAdyenImmediateCapture());

        $payment = oxNew(Payment::class);
        $payment->load(Module::PAYMENT_CREDITCARD_ID);
        $this->assertTrue($payment->isAdyenManualCapture());
    }

    public function providerTestPaymentData(): array
    {
        // matches the cache seeded in the test: merchant account "manual", PayPal "authorize"
        $paymentData = [
            [
                'dummy',
                false,
                false
            ]
        ];

        foreach (array_keys(Module::PAYMENT_DEFINTIONS) as $paymentId) {
            $paymentData[] = [
                $paymentId,
                true,
                false
            ];
        }

        return $paymentData;
    }
}
