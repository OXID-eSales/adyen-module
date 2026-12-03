<?php

namespace OxidSolutionCatalysts\Adyen\Model;

use OxidSolutionCatalysts\Adyen\Core\Module;

class ModuleOptionsCaptureDelay
{
    public function getTranslationDEArrayForOption(string $keyDelay, string $description): array
    {
        return [
            $keyDelay => $description,
            $keyDelay . '_' . Module::ADYEN_CAPTURE_DELAY_MANUAL => 'Manuell',
            $keyDelay . '_' . Module::ADYEN_CAPTURE_DELAY_IMMEDIATE => 'Sofort',
            'HELP_' . $keyDelay =>
                '"Sofort": Das Modul zieht den Betrag für ' . $description
                . ' direkt nach der Autorisierung ein. "Manuell": Der Geldeinzug wird unter'
                . ' Bestellungen verwalten > Bestellungen > Reiter Adyen angestoßen.'
                . ' Voraussetzung für beides: Der Geldeinzug des Händlerkontos steht in Adyen auf "manuell"'
                . ' (Customer Area > Settings > Merchant settings), sonst zieht Adyen selbst ein.',
        ];
    }
    public function getTranslationENArrayForOption(string $keyDelay, string $description): array
    {
        return [
            $keyDelay => $description,
            $keyDelay . '_' . Module::ADYEN_CAPTURE_DELAY_MANUAL => 'Manual',
            $keyDelay . '_' . Module::ADYEN_CAPTURE_DELAY_IMMEDIATE => 'Immediate',
            'HELP_' . $keyDelay =>
                '"Immediate": the module captures the amount for ' . $description
                . ' right after the authorisation. "Manual": the capture is triggered under'
                . ' Administer Orders > Orders > Tab Adyen.'
                . ' Requirement for both: the capture delay of the merchant account at Adyen is "manual"'
                . ' (Customer Area > Settings > Merchant settings), otherwise Adyen captures itself.',
        ];
    }
}
