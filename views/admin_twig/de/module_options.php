<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

use OxidSolutionCatalysts\Adyen\Service\ModuleSettings;


$aLang = [
    'charset' => 'UTF-8',
    'SHOP_MODULE_GROUP_osc_adyen_mails' => 'Bestätigungsmails',
    'SHOP_MODULE_osc_adyen_RefundMailRecipient' => 'Bestätigungsmail bei Rückerstattung',
    'SHOP_MODULE_osc_adyen_RefundMailRecipient_0' => 'Keine Mail versenden',
    'SHOP_MODULE_osc_adyen_RefundMailRecipient_1' => 'An den Kunden',
    'SHOP_MODULE_osc_adyen_RefundMailRecipient_2' => 'An den Shop-Betreiber',
    'SHOP_MODULE_osc_adyen_RefundMailRecipient_3' => 'An Kunden und Shop-Betreiber',
    'HELP_SHOP_MODULE_osc_adyen_RefundMailRecipient' => 'Wer wird per E-Mail informiert, wenn im Backend eine Rückerstattung ausgelöst wurde und Adyen sie angenommen hat? Das betrifft den Rückerstattungs-Button in der Bestellansicht und das Entfernen einzelner Bestellpositionen. Die Mail nennt Bestellnummer und erstatteten Betrag.',
    'SHOP_MODULE_osc_adyen_CancelMailRecipient' => 'Bestätigungsmail bei Storno',
    'SHOP_MODULE_osc_adyen_CancelMailRecipient_0' => 'Keine Mail versenden',
    'SHOP_MODULE_osc_adyen_CancelMailRecipient_1' => 'An den Kunden',
    'SHOP_MODULE_osc_adyen_CancelMailRecipient_2' => 'An den Shop-Betreiber',
    'SHOP_MODULE_osc_adyen_CancelMailRecipient_3' => 'An Kunden und Shop-Betreiber',
    'HELP_SHOP_MODULE_osc_adyen_CancelMailRecipient' => 'Wer wird per E-Mail informiert, wenn eine Adyen-Bestellung im Backend storniert wurde? Ist zum Zeitpunkt des Stornos schon Geld eingezogen, erstattet das Modul es automatisch — diese Mail nennt dann auch den erstatteten Betrag, und es wird nur diese eine Mail versendet, keine zusätzliche Rückerstattungs-Mail.',
    'SHOP_MODULE_GROUP_osc_adyen_API' => 'Adyen API',
    'SHOP_MODULE_GROUP_osc_adyen_SANDBOX' => 'Adyen Zugangsdaten Sandbox',
    'SHOP_MODULE_GROUP_osc_adyen_LIVE' => 'Adyen Zugangsdaten Live',
    'SHOP_MODULE_GROUP_osc_adyen_Languages' => 'Sprach-Konfiguration',
    'SHOP_MODULE_GROUP_osc_adyen_Backend' => 'Adminbereich-Einstellungen',
    'SHOP_MODULE_GROUP_osc_adyen_KLARNA' => 'Klarna Einstellungen',

    'SHOP_MODULE_' . ModuleSettings::OPERATION_MODE => 'Betriebsmodus',
    'SHOP_MODULE_' . ModuleSettings::OPERATION_MODE . '_test' => 'Sandbox',
    'SHOP_MODULE_' . ModuleSettings::OPERATION_MODE . '_live' => 'Live',
    'SHOP_MODULE_' . ModuleSettings::LOGGING_ACTIVE => 'Protokollierung aktiv?',
    'SHOP_MODULE_' . ModuleSettings::ANALYTICS_ACTIVE => 'Analytics aktiv?',

    'SHOP_MODULE_' . ModuleSettings::SANDBOX_API_KEY => 'API Schlüssel',
    'SHOP_MODULE_' . ModuleSettings::SANDBOX_CLIENT_KEY => 'Client Schlüssel',
    'SHOP_MODULE_' . ModuleSettings::SANDBOX_HMAC_SIGNATURE => 'HMAC Code (Schlüssel-Hash-Nachrichtenauthentifizierungscode)',
    'SHOP_MODULE_' . ModuleSettings::SANDBOX_MERCHANT_ACCOUNT => 'Shopbetreiber Konto',
    'SHOP_MODULE_' . ModuleSettings::SANDBOX_PAYPAL_MERCHANT_ID => 'PayPal Merchant Id',
    'SHOP_MODULE_' . ModuleSettings::SANDBOX_GOOGLE_PAY_MERCHANT_ID => 'Google Pay Merchant Id',
    'HELP_SHOP_MODULE_' . ModuleSettings::SANDBOX_GOOGLE_PAY_MERCHANT_ID => 'Die Live-"Google Pay Merchant Id" wird nur benötigt, wenn Sie Google Pay über Adyen nutzen wollen',
    'HELP_SHOP_MODULE_' . ModuleSettings::SANDBOX_PAYPAL_MERCHANT_ID => 'Die Live-"PayPal Merchant Id" wird nur benötigt, wenn Sie PayPal über Adyen nutzen wollen',

    'SHOP_MODULE_' . ModuleSettings::LIVE_API_KEY => 'API Schlüssel',
    'SHOP_MODULE_' . ModuleSettings::LIVE_CLIENT_KEY => 'Client Schlüssel',
    'SHOP_MODULE_' . ModuleSettings::LIVE_HMAC_SIGNATURE => 'HMAC Code (Schlüssel-Hash-Nachrichtenauthentifizierungscode)',
    'SHOP_MODULE_' . ModuleSettings::LIVE_MERCHANT_ACCOUNT => 'Shopbetreiber Konto',
    'SHOP_MODULE_' . ModuleSettings::LIVE_PAYPAL_MERCHANT_ID => 'PayPal Merchant Id',
    'SHOP_MODULE_' . ModuleSettings::LIVE_GOOGLE_PAY_MERCHANT_ID => 'Google Pay Merchant Id',

    'HELP_SHOP_MODULE_' . ModuleSettings::LIVE_PAYPAL_MERCHANT_ID => 'Die Sandbox-"PayPal Merchant Id" wird nur benötigt, wenn Sie PayPal über Adyen nutzen wollen',
    'SHOP_MODULE_' . ModuleSettings::LIVE_ENDPOINT_PREFIX => 'Live Endpoint Prefix',
    'HELP_SHOP_MODULE_' . ModuleSettings::LIVE_ENDPOINT_PREFIX => 'Im Live-System wir für jeden Merchant ein Prefix gebraucht. Der Prefix wird in Adyen definiert. (siehe: https://docs.adyen.com/development-resources/live-endpoints)',
    'SHOP_MODULE_' . ModuleSettings::LANGUAGES => 'Sprachlokalisierungen passend zur OXID-Sprache',
    'HELP_SHOP_MODULE_' . ModuleSettings::LANGUAGES =>
        'Geben Sie für jede OXID-Sprache (Stammdaten > Sprachen > Sprache > Sprachkürzel) eine passende Sprach- und Regionlokalisierung
        (ISO 639-1 alpha-2 / ISO 3166-1 alpha-2) an. Für jede Einstellung eine Zeile (z.B. en => en_US)',
];
