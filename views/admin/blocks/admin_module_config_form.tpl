[{if $oModule->getInfo('id') == constant('\OxidSolutionCatalysts\Adyen\Core\Module::MODULE_ID')}]
    <h3>[{oxmultilang ident="OSC_ADYEN_CONFIG_HEAD"}]</h3>
    <ol>
        <li>
            [{oxmultilang ident="OSC_ADYEN_CONFIG_SDK" suffix="COLON"}]
            <b>[{$oViewConf->getAdyenSDKVersion()}]</b>
        </li>
        <li>
            [{oxmultilang ident="OSC_ADYEN_CONFIG_WEBHOOKURL" suffix="COLON"}]
            <b>[{$oViewConf->getWebhookControllerUrl()}]</b>
        </li>
        <li>
            [{oxmultilang ident="OSC_ADYEN_CONFIG_HEALTH_CONFIG" suffix="COLON"}]
            <b>[{if $oViewConf->checkAdyenConfigHealth()}][{oxmultilang ident="GENERAL_YES"}][{else}][{oxmultilang ident="GENERAL_NO"}][{/if}]</b>
        </li>
        <li>
            [{oxmultilang ident="OSC_ADYEN_CONFIG_HEALTH_ADYEN" suffix="COLON"}]
            <b>[{if $oViewConf->checkAdyenHealth()}][{oxmultilang ident="GENERAL_YES"}][{else}][{oxmultilang ident="GENERAL_NO"}][{/if}]</b>
        </li>
    </ol><br />
    [{* capture settings at Adyen, limiting the capture options of the module *}]
    [{assign var="adyenCapture" value=$oViewConf->getAdyenCaptureSettings()}]
    <h3>[{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_HEAD"}]</h3>
    [{if $oscAdyenCaptureError}]
        <p style="color: #c00;"><b>[{oxmultilang ident=$oscAdyenCaptureError}]</b></p>
    [{/if}]
    <ol>
        <li>
            [{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_MERCHANT" suffix="COLON"}]
            [{if !$adyenCapture.fromAdyen}]
                <b>[{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_DEFAULT"}]</b>
            [{elseif $adyenCapture.merchantCaptureDelay == 'manual'}]
                <b>[{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_MANUAL"}]</b>
            [{elseif $adyenCapture.merchantCaptureDelay == 'immediate'}]
                <b>[{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_IMMEDIATE"}]</b>
                - [{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_NOT_MANUAL"}]
            [{else}]
                <b>[{$adyenCapture.merchantCaptureDelay}] [{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_DAYS"}]</b>
                - [{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_NOT_MANUAL"}]
            [{/if}]
        </li>
        <li>
            [{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_PAYPAL" suffix="COLON"}]
            [{if $adyenCapture.payPalIntent == 'capture'}]
                <b>[{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_PAYPAL_SALE"}]</b>
            [{elseif $adyenCapture.payPalIntent == 'authorize'}]
                <b>[{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_PAYPAL_AUTH"}]</b>
            [{else}]
                <b>[{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_PAYPAL_UNKNOWN"}]</b>
            [{/if}]
        </li>
        <li>
            [{oxmultilang ident="OSC_ADYEN_CONFIG_CAPTURE_HINT"}]
        </li>
    </ol><br />
    <h3>[{oxmultilang ident="OSC_ADYEN_CONFIG_OPTIONS"}]</h3>
[{/if}]
[{$smarty.block.parent}]
