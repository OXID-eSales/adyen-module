<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

use OxidSolutionCatalysts\Adyen\Core\Module;

$sLangName = 'English';

// -------------------------------
// RESOURCE IDENTIFIER = STRING
// -------------------------------
$aLang = [
    'charset' => 'UTF-8',
    'tbclorder_adyen' => 'Adyen',

    // osc_adyen_order.tpl
    'OSC_ADYEN_NO_ADYEN_ORDER' => 'This is no Adyen-Order',
    'OSC_ADYEN_PSPREFERENCE' => 'PSP Reference',
    'OSC_ADYEN_PARENTPSPREFERENCE' => 'Parent PSP Reference',
    'OSC_ADYEN_TIMESTAMP' => 'Timestamp',
    'OSC_ADYEN_STATUS' => 'Adyen Status',
    'OSC_ADYEN_HISTORY' => 'Adyen Order-History',
    'OSC_ADYEN_ACTION'  => 'Adyen Action',

    'OSC_ADYEN_CAPTUREMONEY' => 'Capture Money',
    'OSC_ADYEN_CAPTURE' => 'capture',

    'OSC_ADYEN_REFUNDMONEY' => 'Refund Money',
    'OSC_ADYEN_REFUND' => 'refund',

    'OSC_ADYEN_CANCELORDER' => 'Cancel Order',
    'OSC_ADYEN_CANCEL' => 'cancel',
    'OSC_ADYEN_CANCEL_NOT_POSSIBLE' => 'Unfortunately, it is not possible to delete the order because funds have already been transferred from Adyen.',

    'OSC_ADYEN_ACTION' . Module::ADYEN_ACTION_AUTHORIZE => 'Authorization',
    'OSC_ADYEN_ACTION' . Module::ADYEN_ACTION_CAPTURE => 'Capture',
    'OSC_ADYEN_ACTION' . Module::ADYEN_ACTION_REFUND => 'Refund',
    'OSC_ADYEN_ACTION' . Module::ADYEN_ACTION_CANCEL => 'Cancel',
    'OSC_ADYEN_ACTION' . Module::ADYEN_ACTION_REPORT => 'Report',    
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_AUTHORISED => 'Authorised',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_CANCELLED => 'Cancelled',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_CAPTURED => 'Captured',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_CAPTURE_FAILED => 'CaptureFailed',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_ERROR => 'Error',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_EXPIRED => 'Expired',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_RECEIVED => 'Received',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUSED => 'Refused',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_SENTFORSETTLE => 'SentForSettle',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_SETTLESCHEDULED => 'SettleScheduled',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_SETTLED => 'Settled',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_CHARGEBACK => 'The customer initiated a chargeback for this order, and the amount was deducted from the merchant account.',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_NOTIFICATION_OF_CHARGEBACK => 'The customer has announced a formal chargeback for this order and initiated the dispute process. The period for submitting evidence has now begun.',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUNDED => 'Refunded',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REPORT_AVAILABLE => 'available',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUNDFAILED => 'RefundFailed',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUND_FAILED => 'RefundFailed',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUNDEDREVERSED => 'RefundedReversed',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUNDSCHEDULED => 'RefundScheduled',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_SENTFORREFUND => 'SentForRefund',

    // extend order_list.tpl
    'ORDER_SEARCH_FIELD_PSPREFERENCE' => 'Adyen PSP Reference',

    // extend module_config.tpl
    'OSC_ADYEN_CONFIG_HEAD' => 'important Module-informations',
    'OSC_ADYEN_CONFIG_OPTIONS' => 'Module-options',
    'OSC_ADYEN_CONFIG_CAPTURE_HEAD' => 'Capture according to Adyen',
    'OSC_ADYEN_CONFIG_CAPTURE_MERCHANT' => 'Merchant account',
    'OSC_ADYEN_CONFIG_CAPTURE_IMMEDIATE' => 'immediate',
    'OSC_ADYEN_CONFIG_CAPTURE_MANUAL' => 'manual',
    'OSC_ADYEN_CONFIG_CAPTURE_DEFAULT' => 'Adyen default. The merchant account setting is not readable: the API key lacks the role "Management API — Account read"',
    'OSC_ADYEN_CONFIG_CAPTURE_DAYS' => 'days are set in Adyen, the module captures immediately',
    'OSC_ADYEN_CONFIG_CAPTURE_PAYPAL' => 'PayPal connection',
    'OSC_ADYEN_CONFIG_CAPTURE_PAYPAL_SALE' => 'direct capture - PayPal always captures immediately. Switching to auth only via the Adyen support',
    'OSC_ADYEN_CONFIG_CAPTURE_PAYPAL_AUTH' => 'authorisation & capture (auth) - as merchant account. Switching to capture only via the Adyen support',
    'OSC_ADYEN_CONFIG_CAPTURE_PAYPAL_UNKNOWN' => 'not detectable (PayPal not active?) - as merchant account',
    'OSC_ADYEN_CONFIG_CAPTURE_HINT' => 'The capture is set in Adyen only: Customer Area > Settings > Merchant settings. With "immediate" the module captures right after the authorisation, with "manual" you capture under Manage Orders > Orders > Tab Adyen.',
    'OSC_ADYEN_CONFIG_SDK' => 'used SDK-Version',
    'OSC_ADYEN_CONFIG_WEBHOOKURL' => 'Webhook-Url (Please copy and store in the Adyen backend)',
    'OSC_ADYEN_CONFIG_HEALTH_CONFIG' => 'configuration complete',
    'OSC_ADYEN_CONFIG_HEALTH_ADYEN' => 'Payment methods available in Adyen-Admin',
];
