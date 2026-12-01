<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

use OxidSolutionCatalysts\Adyen\Service\ModuleSettings;


$aLang = [
    'charset' => 'UTF-8',
    'SHOP_MODULE_GROUP_osc_adyen_mails' => 'Confirmation mails',
    'SHOP_MODULE_osc_adyen_RefundMailRecipient' => 'Confirmation mail on refund',
    'SHOP_MODULE_osc_adyen_RefundMailRecipient_0' => 'Do not send a mail',
    'SHOP_MODULE_osc_adyen_RefundMailRecipient_1' => 'To the customer',
    'SHOP_MODULE_osc_adyen_RefundMailRecipient_2' => 'To the shop owner',
    'SHOP_MODULE_osc_adyen_RefundMailRecipient_3' => 'To customer and shop owner',
    'HELP_SHOP_MODULE_osc_adyen_RefundMailRecipient' => 'Who is notified by email once a refund was triggered in the backend and Adyen accepted it? This covers the refund button in the order view and removing single order positions. The mail states the order number and the refunded amount.',
    'SHOP_MODULE_osc_adyen_CancelMailRecipient' => 'Confirmation mail on cancellation',
    'SHOP_MODULE_osc_adyen_CancelMailRecipient_0' => 'Do not send a mail',
    'SHOP_MODULE_osc_adyen_CancelMailRecipient_1' => 'To the customer',
    'SHOP_MODULE_osc_adyen_CancelMailRecipient_2' => 'To the shop owner',
    'SHOP_MODULE_osc_adyen_CancelMailRecipient_3' => 'To customer and shop owner',
    'HELP_SHOP_MODULE_osc_adyen_CancelMailRecipient' => 'Who is notified by email once an Adyen order was cancelled in the backend? If money had already been captured at that point, the module refunds it automatically - this mail then also states the refunded amount, and only this single mail is sent, no additional refund mail.',
    'SHOP_MODULE_GROUP_osc_adyen_API' => 'Adyen API',
    'SHOP_MODULE_GROUP_osc_adyen_SANDBOX' => 'Adyen Access Sandbox',
    'SHOP_MODULE_GROUP_osc_adyen_LIVE' => 'Adyen Access Live',
    'SHOP_MODULE_GROUP_osc_adyen_Languages' => 'Language-Configuration',
    'SHOP_MODULE_GROUP_osc_adyen_Backend' => 'Backend-Options',
    'SHOP_MODULE_GROUP_osc_adyen_KLARNA' => 'Klarna Settings',

    'SHOP_MODULE_' . ModuleSettings::OPERATION_MODE => 'Operation Mode',
    'SHOP_MODULE_' . ModuleSettings::OPERATION_MODE . '_test' => 'Sandbox',
    'SHOP_MODULE_' . ModuleSettings::OPERATION_MODE . '_live' => 'Live',
    'SHOP_MODULE_' . ModuleSettings::LOGGING_ACTIVE => 'Logging active?',
    'SHOP_MODULE_' . ModuleSettings::ANALYTICS_ACTIVE => 'Analytics active?',

    'SHOP_MODULE_' . ModuleSettings::SANDBOX_API_KEY => 'API Key',
    'SHOP_MODULE_' . ModuleSettings::SANDBOX_CLIENT_KEY => 'Client Key',
    'SHOP_MODULE_' . ModuleSettings::SANDBOX_HMAC_SIGNATURE => 'HMAC Code (keyed-hash message authentication code)',
    'SHOP_MODULE_' . ModuleSettings::SANDBOX_MERCHANT_ACCOUNT => 'Merchant Account',
    'SHOP_MODULE_' . ModuleSettings::SANDBOX_PAYPAL_MERCHANT_ID => 'PayPal Merchant Id',
    'SHOP_MODULE_' . ModuleSettings::SANDBOX_GOOGLE_PAY_MERCHANT_ID => 'Google Pay Merchant Id',
    'HELP_SHOP_MODULE_' . ModuleSettings::SANDBOX_GOOGLE_PAY_MERCHANT_ID => 'The Live-"Google Pay Merchant Id" is only required if you want to use Google Pay via Adyen',
    'HELP_SHOP_MODULE_' . ModuleSettings::SANDBOX_PAYPAL_MERCHANT_ID => 'The Live-"PayPal Merchant Id" is only required if you want to use PayPal via Adyen',

    'SHOP_MODULE_' . ModuleSettings::LIVE_API_KEY => 'API Key',
    'SHOP_MODULE_' . ModuleSettings::LIVE_CLIENT_KEY => 'Client Key',
    'SHOP_MODULE_' . ModuleSettings::LIVE_HMAC_SIGNATURE => 'HMAC Code (keyed-hash message authentication code)',
    'SHOP_MODULE_' . ModuleSettings::LIVE_MERCHANT_ACCOUNT => 'Merchant Account',
    'SHOP_MODULE_' . ModuleSettings::LIVE_PAYPAL_MERCHANT_ID => 'PayPal Merchant Id',
    'SHOP_MODULE_' . ModuleSettings::LIVE_GOOGLE_PAY_MERCHANT_ID => 'Google Pay Merchant Id',
    'HELP_SHOP_MODULE_' . ModuleSettings::LIVE_PAYPAL_MERCHANT_ID => 'The Sandbox-"PayPal Merchant Id" is only required if you want to use PayPal via Adyen',
    'SHOP_MODULE_' . ModuleSettings::LIVE_ENDPOINT_PREFIX => 'Live Endpoint Prefix',
    'HELP_SHOP_MODULE_' . ModuleSettings::LIVE_ENDPOINT_PREFIX => 'In the live system, a prefix is needed for each merchant. The prefix is defined in Adyen. (check: https://docs.adyen.com/development-resources/live-endpoints)',
    'SHOP_MODULE_' . ModuleSettings::LANGUAGES => 'Language localizations matching the OXID language',
    'HELP_SHOP_MODULE_' . ModuleSettings::LANGUAGES =>
        'Enter a suitable language and region localization (ISO 639-1 alpha-2 / ISO 3166-1 alpha-2) for each OXID language
        (Master Settings > Languages > Language > Language abbreviation). One line for each setting (e.g. en => en_US)',
];
