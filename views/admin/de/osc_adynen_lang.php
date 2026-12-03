<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

use OxidSolutionCatalysts\Adyen\Core\Module;

$sLangName = 'Deutsch';

// -------------------------------
// RESOURCE IDENTIFIER = STRING
// -------------------------------
$aLang = [
    'charset' => 'UTF-8',
    'tbclorder_adyen' => 'Adyen',

    // osc_adyen_order.tpl
    'OSC_ADYEN_NO_ADYEN_ORDER' => 'Das ist keine Adyen-Bestellung',
    'OSC_ADYEN_PSPREFERENCE' => 'PSP Referenz',
    'OSC_ADYEN_PARENTPSPREFERENCE' => 'Haupt PSP Referenz',
    'OSC_ADYEN_TIMESTAMP' => 'Zeitstempel',
    'OSC_ADYEN_STATUS' => 'Adyen Status',
    'OSC_ADYEN_HISTORY' => 'Adyen Bestell-Historie',
    'OSC_ADYEN_ACTION'  => 'Adyen Aktion',

    'OSC_ADYEN_CAPTUREMONEY' => 'Geldeinzug',
    'OSC_ADYEN_CAPTURE' => 'einziehen',

    'OSC_ADYEN_REFUNDMONEY' => 'Gelderstattung',
    'OSC_ADYEN_REFUND' => 'erstatten',

    'OSC_ADYEN_CANCELORDER' => 'Bestellung stornieren',
    'OSC_ADYEN_CANCEL' => 'stornieren',
    'OSC_ADYEN_CANCEL_NOT_POSSIBLE' => 'Das löschen der Bestellung ist leider nicht möglich, da bereits Gelder von Adyen transferiert wurden.',

    'OSC_ADYEN_ACTION' . Module::ADYEN_ACTION_AUTHORIZE => 'Authorisierung',
    'OSC_ADYEN_ACTION' . Module::ADYEN_ACTION_CAPTURE => 'Geldeinzug',
    'OSC_ADYEN_ACTION' . Module::ADYEN_ACTION_REFUND => 'Erstattung',
    'OSC_ADYEN_ACTION' . Module::ADYEN_ACTION_CANCEL => 'Abbruch',
    'OSC_ADYEN_ACTION' . Module::ADYEN_ACTION_REPORT => 'Berichte',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_AUTHORISED => 'Autorisiert',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_CANCELLED => 'Storniert',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_CAPTURED => 'Erfasst',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_CAPTURE_FAILED => 'Erfassung fehlgeschlagen',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_ERROR => 'Fehler',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_EXPIRED => 'Abgelaufen',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_RECEIVED => 'Empfangen',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUSED => 'Abgelehnt',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_SENTFORSETTLE => 'Zur Abrechnung geschickt',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_SETTLESCHEDULED => 'Abrechnung geplant',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_SETTLED => 'Abgerechnet',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_CHARGEBACK => 'Der Kunde hat für diese Bestellung eine Rückbuchung durchgeführt und der Betrag wurde von dem Händlerkonto abgezogen.',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_NOTIFICATION_OF_CHARGEBACK => 'Der Kunde hat für diese Bestellung eine formelle Rückbuchung angekündigt und das Streitverfahren (Dispute) eröffnet. Ab jetzt läuft die Frist, in der Beweise eingereicht werden können.',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUNDED => 'Erstattet',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REPORT_AVAILABLE => 'Bericht verfügbar',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUNDFAILED => 'Rückerstattung fehlgeschlagen',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUND_FAILED => 'Rückerstattung fehlgeschlagen',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUNDEDREVERSED => 'Rückerstattet storniert',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_REFUNDSCHEDULED => 'Rückerstattung geplant',
    'OSC_ADYEN_STATUS' . Module::ADYEN_STATUS_SENTFORREFUND => 'Zur Rückerstattung gesendet',

    // extend order_list.tpl
    'ORDER_SEARCH_FIELD_PSPREFERENCE' => 'Adyen PSP Referenz',

    // extend module_config.tpl
    'OSC_ADYEN_CONFIG_HEAD' => 'wichtige Modul-Informationen',
    'OSC_ADYEN_CONFIG_OPTIONS' => 'Modul-Einstellungen',
    'OSC_ADYEN_CONFIG_CAPTURE_HEAD' => 'Geldeinzug (Capture) in Adyen',
    'OSC_ADYEN_CONFIG_CAPTURE_MERCHANT' => 'Händlerkonto',
    'OSC_ADYEN_CONFIG_CAPTURE_IMMEDIATE' => 'sofort',
    'OSC_ADYEN_CONFIG_CAPTURE_MANUAL' => 'manuell',
    'OSC_ADYEN_CONFIG_CAPTURE_DEFAULT' => 'nicht lesbar - dem API-Schlüssel fehlt die Rolle "Management API — Account read"',
    'OSC_ADYEN_CONFIG_CAPTURE_DAYS' => 'Tage',
    'OSC_ADYEN_CONFIG_CAPTURE_NOT_MANUAL' => 'Adyen zieht selbst ein. Damit die Einstellungen zum Geldeinzug unten greifen, in Adyen auf "manuell" stellen',
    'OSC_ADYEN_CONFIG_CAPTURE_PAYPAL' => 'PayPal-Verbindung',
    'OSC_ADYEN_CONFIG_CAPTURE_PAYPAL_SALE' => 'direkter Geldeinzug (Capture) - PayPal zieht immer sofort ein, nur "Sofort" möglich. Umstellung auf Auth nur über den Adyen-Support',
    'OSC_ADYEN_CONFIG_CAPTURE_PAYPAL_AUTH' => 'Autorisierung & Capture (Auth) - "Sofort" und "Manuell" möglich. Umstellung auf Capture nur über den Adyen-Support',
    'OSC_ADYEN_CONFIG_CAPTURE_PAYPAL_UNKNOWN' => 'nicht ermittelbar (PayPal nicht aktiv?)',
    'OSC_ADYEN_CONFIG_CAPTURE_HINT' => 'Den Geldeinzug je Zahlart stellen Sie unten unter "Erfassungsverzögerung für ausgewählte Zahlungsarten" ein: Bei "Sofort" zieht das Modul direkt nach der Autorisierung ein, bei "Manuell" ziehen Sie unter Bestellungen verwalten > Bestellungen > Reiter Adyen ein.',
    'OSC_ADYEN_CONFIG_CAPTURE_PAYPAL_MANUAL_NOT_ALLOWED' => 'PayPal kann nicht auf "Manuell" stehen: Die PayPal-Verbindung in Adyen zieht direkt ein (Capture). Die Einstellung wurde auf "Sofort" gesetzt.',
    'OSC_ADYEN_CONFIG_SDK' => 'genutzte SDK-Version',
    'OSC_ADYEN_CONFIG_WEBHOOKURL' => 'Webhook-Url (Bitte kopieren und im Adyen-Backend hinterlegen)',
    'OSC_ADYEN_CONFIG_HEALTH_CONFIG' => 'Konfiguration vollständig',
    'OSC_ADYEN_CONFIG_HEALTH_ADYEN' => 'Zahlarten im Adyen-Admin vorhanden',
];
