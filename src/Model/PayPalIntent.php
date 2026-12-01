<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidSolutionCatalysts\Adyen\Model;

/**
 * Intent of the PayPal connection at Adyen, as announced in the `/paymentMethods` response
 * (`paymentMethods[type=paypal].configuration.intent`):
 * - "authorize": connection with "authorisation & capture" (AUTH), the capture is a separate step
 * - "capture": connection with direct capture (SALE, Adyen default), PayPal captures right away
 */
final class PayPalIntent
{
    public const AUTHORIZE = 'authorize';
    public const CAPTURE = 'capture';

    /**
     * @return string "authorize", "capture" or '' if the response does not tell
     */
    public static function fromPaymentMethodsResponse(array $paymentMethodsResponse): string
    {
        /** @var array $paymentMethods */
        $paymentMethods = $paymentMethodsResponse['paymentMethods'] ?? [];
        foreach ($paymentMethods as $paymentMethod) {
            if (!is_array($paymentMethod) || ($paymentMethod['type'] ?? '') !== 'paypal') {
                continue;
            }
            $intent = $paymentMethod['configuration']['intent'] ?? '';
            $intent = is_string($intent) ? strtolower($intent) : '';

            return in_array($intent, [self::AUTHORIZE, self::CAPTURE], true) ? $intent : '';
        }

        return '';
    }
}
