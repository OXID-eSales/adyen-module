<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidSolutionCatalysts\Adyen\Tests\Unit\Model;

use OxidSolutionCatalysts\Adyen\Model\PayPalIntent;
use PHPUnit\Framework\TestCase;

final class PayPalIntentTest extends TestCase
{
    /**
     * @dataProvider responseProvider
     */
    public function testFromPaymentMethodsResponse(array $response, string $expected): void
    {
        $this->assertSame($expected, PayPalIntent::fromPaymentMethodsResponse($response));
    }

    public function responseProvider(): array
    {
        return [
            'sale connection' => [
                ['paymentMethods' => [
                    ['type' => 'scheme'],
                    ['type' => 'paypal', 'configuration' => ['merchantId' => 'X', 'intent' => 'capture']],
                ]],
                PayPalIntent::CAPTURE,
            ],
            'auth connection' => [
                ['paymentMethods' => [['type' => 'paypal', 'configuration' => ['intent' => 'AUTHORIZE']]]],
                PayPalIntent::AUTHORIZE,
            ],
            'no intent' => [['paymentMethods' => [['type' => 'paypal']]], ''],
            'unknown intent' => [['paymentMethods' => [['type' => 'paypal', 'configuration' => ['intent' => 'x']]]], ''],
            'no paypal' => [['paymentMethods' => [['type' => 'scheme']]], ''],
            'empty' => [[], ''],
        ];
    }
}
