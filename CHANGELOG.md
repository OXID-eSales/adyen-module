# Change Log for OxidSolutionCatalysts Adyen

All notable changes to this project will be documented in this file.
The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [2.2.1] - Unreleased

### FIX

- Cancelling an order in the backend sent a cancel request to Adyen for **every** order, whatever payment method it was paid with. `Model/Order::cancelOrder()` called `cancelAdyenOrder()` in the `else` branch of the refund check, and `isAdyenCancelPossible()` only looks at the captured amount, not at the payment method - so for a Stripe, PayPal or invoice order the module asked Adyen to cancel a payment with an empty `pspReference`, and Adyen answered with HTTP 422 "Required field 'paymentPspReference' is not provided". The exception was caught and logged, so the cancellation itself went through, but every non-Adyen cancellation left an error with a full stack trace in `oxideshop.log`, which also sent the analysis of an unrelated missing Stripe cancellation mail down the wrong path. The cancel request is now only sent for Adyen orders (`isAdyenOrder()`). Files touched: `src/Model/Order.php`.
- The same change was made in the OXID 6 module `osc/adyen`.
- PayPal (via Adyen): the PayPal window closed again right after opening, with "Expected intent from order api call to be authorize, got capture" in the browser console, for merchant accounts that capture PayPal payments immediately. The component configuration had `intent: "authorize"` hard-coded since 2023. Adyen creates the PayPal order itself, with the capture mode of the merchant account, and the PayPal SDK refuses an order whose intent differs from the one the button was rendered with. The hard-coded value only started to take effect with the Web SDK 6 upgrade: `checkout.create('paypal', configuration)` used to receive the whole configuration, where `intent` sits below `paymentMethodsConfiguration.paypal`, while the components are now created with that block merged in. The intent now follows the module setting for the PayPal capture delay (`osc_adyen_CaptureDelay_oscadyenpaypal`): "capture" for immediate capture, "authorize" for manual and delayed capture. That setting has to match the capture configuration of the Adyen merchant account. Files touched: `src/Service/JSAPITemplateConfiguration.php`, `views/twig/payment/adyen_assets_configuration.html.twig`.
- The same change was made in the OXID 6 module `osc/adyen`.
- The Twig order template for themes other than Apex (`views/twig/extensions/themes/default/page/checkout/order.html.twig`) used `payment` in its `checkout_order_btn_submit_bottom` block without assigning it. Twig keeps a variable set inside a block local to that block, so the payment the core sets in its `shippingAndPayment` block never reached this one: `payment.showInOrderCtrl()` evaluated to nothing and the Adyen payment button was replaced by the default order button. The template now fetches the payment itself, as the Apex variant already did. Found while fixing a server error of the same kind in the OXID 6 module `osc/adyen` (1.2.1), where the Smarty block failed on the undefined variable. Files touched: `views/twig/extensions/themes/default/page/checkout/order.html.twig`.
- PayPal (via Adyen), follow-up on the intent fix above: with the capture delay for PayPal set to "manual" the PayPal window still closed with "Expected intent from order api call to be authorize, got capture" on merchant accounts that capture PayPal payments immediately. The intent of the PayPal order is not set by the module nor by the Adyen Web SDK (it passes the configured `intent` through to the PayPal SDK URL): Adyen creates the PayPal order itself during `/payments`, and the module's request carried no capture information at all, so Adyen applied the capture delay of the merchant account. The `/payments` request for PayPal now asks for `additionalData.manualCapture = true` when the module setting is "manual", so the order is created with intent "authorize", matching the button, whatever the merchant account is configured to - and the payment is really left for the capture from the shop backend instead of being captured by Adyen right away. Immediate and delayed capture still rely on the merchant account, as before; other payment methods are not changed. Files touched: `src/Model/AdyenAPIPayments.php`, `src/Service/Payment.php`.
- The same change was made in the OXID 6 module `osc/adyen`.
- PayPal (via Adyen), second follow-up: with the capture delay for PayPal set to "immediate" the PayPal window still closed right after opening. The PayPal SDK is loaded with the intent of the PayPal connection in Adyen (Adyen Web takes `intent` and `merchantId` from the `/paymentMethods` response, `configuration` of `paypal`; the values in `paymentMethodsConfiguration.paypal` of the module have no effect). With an "authorisation & capture" connection (AUTH) that is always "authorize", but without `manualCapture` Adyen created the PayPal order with the capture delay of the merchant account, i.e. with intent "capture" for immediate capture. The `/payments` request for PayPal now always asks for `additionalData.manualCapture = true`, so Adyen only authorises; for "immediate" the module captures right after the authorisation (`PaymentGateway`, as for the other payment methods), for "manual" the capture is triggered in the shop backend. "After n days" is no longer offered for PayPal, as the capture delay of the merchant account never applies to an authorise-only payment; a value saved before is handled as "manual" (`ModuleSettings::getCaptureDelay()`), so no order is left uncaptured unnoticed. The intent logic of the first fix (`JSAPITemplateConfiguration::payPalIntent`) is removed, the template has the fixed value "authorize" again. The help text of the PayPal setting explains both modes and that they require an AUTH connection, set up by the Adyen support (https://docs.adyen.com/payment-methods/paypal, "Capture flow"). Existing installations keep "after n days" in the select of the module settings until the module configuration is reinstalled. The other payment methods are not changed: according to the Adyen documentation all of them support separate captures. Files touched: `metadata.php`, `src/Service/Payment.php`, `src/Service/ModuleSettings.php`, `src/Service/JSAPITemplateConfiguration.php`, `views/twig/payment/adyen_assets_configuration.html.twig`, `views/admin_twig/{de,en}/module_options.php`, `tests/Unit/Service/ModuleSettingsTest.php`.
- The same change was made in the OXID 6 module `osc/adyen`.

## [2.2.0] - 2026-10-16

### NEW

- [0007986](https://bugs.oxid-esales.com/view.php?id=7986): Confirmation mails for refunds and cancellations triggered in the backend. Two new module settings in the module configuration (group "Confirmation mails") decide who is notified, separately per event: `osc_adyen_RefundMailRecipient` and `osc_adyen_CancelMailRecipient`, each with `0` no mail (default), `1` customer, `2` shop owner, `3` both. Defaults are `0`, so updating the module does not start sending mail to existing customers unannounced. The refund mail is sent at the point where Adyen accepted the refund (`Model/Order::refundAdyenOrder()`, right after the history entry is written), which covers the refund button in the order view (`Controller/Admin/AdminOrderController::refundAdyenAmount()`) and removing an order position (`Service/Controller/Admin/OrderArticleControllerService::refundOrderIfNeeded()`); it names order number, refunded amount and order total. The cancellation mail is sent by the existing `Model/Order::cancelOrder()` override after the cancellation was processed — that override is the single place both backend cancel paths run through (storno button in the order list and the Adyen cancel button in the order view), and it is the only place that knows whether the cancellation refunded money: if it did, that mail states the refunded amount and the refund mail is suppressed, so the customer receives one mail instead of two. New `Core/Email` (chain extension, four Twig templates under `views/twig/email/{html,plain}/`, addressed as `@osc_adyen/email/html/refund` and so on) and `Core/RefundMailService`, which is the only place deciding whether and to whom a mail goes out; mail or logging failures are caught there, because the refund or cancellation has already happened and must not surface as an error page in the backend. Rendering switches the admin mode off and back on, because these mails are triggered from the backend but use frontend templates and frontend language files - without that, core idents such as `ORDER_NUMBER` render as "ERROR: Translation for ORDER_NUMBER not found!" in the customer's mail. Both classes are deliberately free of trigger logic so they can move to the central payment base module later; the same feature is being rolled out to PayPal (0007984), Amazon Pay (0007985), Stripe (0007987) and Unzer (0007989).
- Follow-up on the confirmation mails above, after the first customer feedback: the customer facing texts named the payment provider inside the sentence ("we have issued a refund for you via Adyen." and "Adyen credits the amount to the payment method you used at Adyen."). For a provider that covers several payment methods that is too specific to be correct — the amount goes back to the card, bank account or wallet the customer actually paid with, not to "Adyen" as the customer reads it. `OSC_ADYEN_REFUND_MAIL_INTRO` and `OSC_ADYEN_REFUND_MAIL_NOTE` are therefore provider neutral now and word for word identical across all payment modules that offer refunds (PayPal, Amazon Pay, Adyen, Stripe, Unzer), so a shop running more than one of them no longer sends differently worded refund mails: "we have issued a refund for you." / "The refund has been credited to the payment method you originally used. When the amount becomes available depends on your payment method and your bank." `OSC_ADYEN_REFUND_MAIL_NOTE` is rendered by the cancellation mail as well (whenever an amount was refunded along with the cancellation), so that mail follows the same wording without a second ident. The shop owner copy keeps the provider information, but takes it out of the sentence: `OSC_ADYEN_REFUND_MAIL_INTRO_OWNER` now reads "A refund has been issued for the following order (Adyen Payment Provider)." — the mail is read next to the order in the backend, where knowing which provider moved the money is the point. The shop owner subjects (`OSC_ADYEN_REFUND_MAIL_SUBJECT_OWNER`, `OSC_ADYEN_CANCEL_MAIL_SUBJECT_OWNER`) keep their "Adyen:" prefix on purpose: a merchant who runs several payment modules sorts and filters these mails by that prefix, and a trailing parenthesis would not survive a truncated subject line in the inbox list. No code and no template change was needed — the provider names only ever lived in the language files (`translations/de/osc_adyen_de_lang.php`, `translations/en/osc_adyen_en_lang.php`); the mail templates address the idents only. The same wording change was made in the OXID 6.5 module `osc/adyen`.
- `Model/Order::refundAdyenOrder()` now takes the triggering backend action as a second parameter (`ModuleSettings::REFUND_CONTEXT_*`, default `refund`) and returns `bool` instead of `void`: `true` once Adyen accepted the refund. The cancellation flow needs that signal to decide whether its mail may name a refunded amount. Existing callers that ignore the return value are unaffected.
- Follow-up on the confirmation mails above: `Core/RefundMailService` was never registered in `services.yaml` (the `resource` import only covers `src/Service/*`), while `Model/Order` fetches it from the container. Every backend cancellation and every successful backend refund therefore ended in a fatal `ServiceNotFoundException` ("You have requested a non-existent service OxidSolutionCatalysts\Adyen\Core\RefundMailService") right after Adyen had accepted the modification - the cancellation or refund itself was done and recorded in the Adyen history, but the backend showed an error page and no mail was sent. The service is registered now (public, no arguments). Found while testing capture/refund/cancel against Checkout API v71. The same fix was made in the OXID 6 module `osc/adyen`.

### CHANGED

- Co-badged cards / Interchange Fees Regulation (IFR): upgrade to Adyen Web Components 6.21.0 and Checkout API v71, the combination Adyen names as "compliant out of the box" (https://docs.adyen.com/online-payments/co-badged-cards-compliance). The EU regulation requires that a shopper paying with a card that carries two schemes (e.g. Cartes Bancaires + Visa) can choose the scheme; Mastercard announced fines for non-compliant merchants after 2026-08-31. With Web SDK 5.27.0 and Checkout API v70 the module was below Adyen's requirement. The 6.21 card component renders the brand selection itself as soon as the BIN lookup returns more than one brand the merchant account supports, and the chosen brand travels in `state.data.paymentMethod.brand` to `/payments` unchanged - no own selector UI and no server-side change for the brand were needed. Which brands are offered still depends on the merchant account: a co-badged card only shows the choice if `/paymentMethods` returns both schemes for that account.
  - **Checkout API v71:** `adyen/php-api-library` stays on 14.x, which hardcodes v70. The new `Service/AdyenClient` extends `Adyen\Client` and returns `Module::ADYEN_CHECKOUT_API_VERSION` (`v71`) from `getApiCheckoutVersion()`; every checkout resource of the library builds its endpoint through that method, so payments, details, payment methods, captures, refunds and cancels switch together. `Service/AdyenSDKLoader` now creates this client. v70 -> v71 is additive for all endpoints the module uses (compared against Adyen's OpenAPI specifications).
  - **Web SDK 6.21.0:** `Core/Module::ADYEN_SDK_VERSION` and the SRI hashes are updated. The SDK is loaded from `checkoutshopper-{test|live}.cdn.adyen.com` - the previous host only redirects there for 6.x. **Shops with a Content Security Policy must allow `checkoutshopper-live.cdn.adyen.com` (and `-test` for sandbox) for scripts, styles, frames and connections**; 6.x also loads its translations from that host.
  - Template changes for the breaking changes of Web SDK 6 (`views/twig/payment/adyen_assets.html.twig`, `adyen_assets_configuration.html.twig`): components are created with `AdyenWeb.createComponent()` instead of the removed `checkout.create()`; `AdyenCheckout` only receives its own core properties, the module specific fields (`deliveryAddress`, `shopperEmail`, `lineItems`, the per payment method configuration, ...) are passed to the components directly, because Web SDK 6 supports `paymentMethodsConfiguration` for Drop-in only; `onSubmit`/`onAdditionalDetails` finish via `actions.resolve()`/`actions.reject()` - for a `/payments` response with an action the SDK now handles the action itself, for a final response the module still writes pspReference, result code and amount into the order form before resolving, because `actions.resolve()` does not pass these on; the AGB guard for Twint/Klarna leaves the promise open on purpose, so the shopper only has to tick the box instead of running into the failed payment handling. The card component on the order page gets `showPayButton: false` instead of hiding Adyen's pay button via DOM in `onLoad` - the old selector picked the first `button` in the container, which is not safe once the component renders its own brand selection. The removed PayPal callback `onShippingChange` (only logged) is dropped.
  - `countryCode` is mandatory for `AdyenCheckout` since Web SDK 6 and is now set on the payment page as well (`Service/JSAPIConfigurationService`), not only on the order page.
  - The same change was made in the OXID 6 module `osc/adyen`.

### FIX

- Module settings: the "Sandbox" option of the operation mode was shown as "ERROR: Translation for SHOP_MODULE_osc_adyen_OperationMode_test not found!". The setting stores `test|live` (`metadata.php`, `ModuleSettings::OPERATION_MODE_SANDBOX`), but the admin language files defined the key with the suffix `_sandbox`, which is never looked up. The key is renamed to `_test` in `views/admin_twig/{de,en}/module_options.php`; the label stays "Sandbox". The same fix was made in the OXID 6.5 module `osc/adyen`.
- Credit card on the order page: the card component was rendered without the "name on card" field, because the per payment method configuration (`hasHolderName`, `holderNameRequired`, `hideCVC`) never reached the template. `Service/JSAPITemplateConfiguration::paymentMethodsConfigurationNeedsCardField()` still checked for `PaymentController`, although the card component has been mounted on the order page since the card was moved to the last checkout step. The OXID 6 module made that switch to `OrderController` together with the move (AM-132, 2024-09); in this module the template part was ported but this condition was not. It now checks `OrderController`, as in `osc/adyen`.
- Make `Model\Order` independent of the `getServiceFromContainer()` name. This model is a chain extension, and in an `oxNew()` chain every `$this->` call resolves to the implementation of the outermost class - so a module sitting above this one in the chain that carries an identically named trait method replaces this module's one, including its semantics. That is not theory: combined with the TeleCash module, whose trait answers with `null` for an unavailable service instead of throwing, `init()` assigned `null` to the typed, non-nullable properties `$queryBuilderFactory` and `$oxNewService` and every `oxNew(Order::class)` in the shop died with `TypeError: Cannot assign null to property ...$queryBuilderFactory` - checkout, order finalization and the admin order list alike. All twelve container lookups in this class now go through the new `private getAdyenServiceFromContainer()`, which resolves through `ContainerFactory` directly and, being private, cannot be replaced by any other chain member; the class no longer binds `Traits\ServiceContainer`, so it does not occupy that shared name for modules below it either. No behaviour change for this module on its own. TeleCash fixes the collision from its side as well by prefixing its trait members (see its changelog).
- Rename the `composer.json` key `conflicts` to `conflict`. Composer silently ignores the plural form, so the constraint meant to keep the module out of OXID eShop `<7.0` was never evaluated and the module could be installed into a shop line it does not support — the incompatibility only surfaced at runtime. The key is renamed, the constraint itself is unchanged. Same fix as in the Amazon Pay module (2.2.1). The same fix was made in the OXID 6.5 module `osc/adyen`.
- [0007976](https://bugs.oxid-esales.com/view.php?id=7976): Prevent orders from being finalized/recorded with an authorized amount that is lower than the order total. When a shopper started a redirect payment (e.g. Klarna) and then changed the basket in a parallel tab/session before completing it, Adyen only authorized the original (smaller) amount while the shop finalized the order for the current (larger) total. The backend then showed the full order value as "Authorized", and with delayed/two-step capture (Klarna captures only when the goods ship) this surfaced as an over-capture attempt at capture time. Two complementary changes:
  - **Record the real authorized amount:** `Service/PaymentGateway::doFinishAdyenPayment()` now reads `paymentDetails.amount.value` from the Adyen `/payments/details` response on redirect return and converts it currency-aware (via `AdyenPayment::getOxidAmount()` / the currency's decimals, so JPY/KWD etc. are handled correctly) before writing the AUTHORIZE history entry; immediate capture also captures this authorized amount rather than the order total (`Model/Order::captureAdyenOrder()` still caps it to the remaining capturable sum). Flows where Adyen reports no amount (in-page PaymentCtrl) keep the previous behaviour (fall back to the order total).
  - **Safety net (abort under-authorized orders):** `Controller/OrderController::return()` now compares the Adyen-authorized amount against the current basket gross total *before* finalizing (new `OrderReturnService::isAuthorizedAmountSufficient()`, integer minor-unit comparison). If the authorization does not cover the current cart, the pending Adyen authorization is cancelled (session-based `PaymentCancel`, mirroring `Model/Order::removeAdyenPaymentFromSession()`) and the shopper is kept on the order page with a new message (`OSC_ADYEN_RETURN_REASON_AMOUNT_MISMATCH`, de/en) to pay again — no under-authorized order is created. Normal orders (authorization covers the cart) are unaffected.
  - The currency-decimals resolution used by both paths was centralized in `AdyenPayment::getCurrencyDecimalsByName()`. Added regression unit tests.
  - Files touched: `src/Service/PaymentGateway.php`, `src/Service/OrderReturnService.php`, `src/Service/TranslationMapper.php`, `src/Controller/OrderController.php`, `src/Traits/AdyenPayment.php`, `translations/de/osc_adyen_de_lang.php`, `translations/en/osc_adyen_en_lang.php`, `tests/Unit/Service/PaymentGatewayTest.php`, `tests/Unit/Service/OrderReturnServiceTest.php`.

## [2.1.10] - 2026-06-11

### FIX

- Twint and Klarna: enforce AGB acceptance before the redirect-payment button can be triggered, so the shopper cannot leave the order page without confirming the terms
- Twint and Klarna: visually disable the payment button while required agreement checkboxes are unchecked
- Twint and Klarna: accept the agreement state on return from the third-party page (the order form is gone after the redirect, so the hidden AGB inputs need to be reinstated server-side)

## [2.1.9] - 2026-04-09

### Security

- Fix critical HMAC webhook bypass: change default `isHMACVerified` to `false` (fail-closed)
- Fix HMAC bypass via injected `hmacSignatureUtil` in webhook payload: always use `new HmacSignature()`
- Set `isHMACVerified = false` on any exception during HMAC validation (catch `\Throwable`)
- Remove commented-out `return true` debug bypass in `Event::isHMACVerified()`
- Add merchant account verification (`isMerchantVerified()`) to `AdyenWebhookController`
- Add CSRF protection (`checkSessionChallenge`) to `AdyenJSController::payments()` and `details()`
- Fix SQL operator precedence in `AdyenHistoryList::getOxidOrderIdByPSPReference()` using `expr()->orX()`
- Replace direct `$_GET` access with `Registry::getRequest()` in `OrderReturnService`
- Remove `|raw` from payment description output in checkout template
- Remove XDEBUG_SESSION_START parameter from Adyen fetch URL
- Add SECURITY.md documenting known security considerations and intentionally unfixed items

## [2.1.8] - 2025-09-19

- Fix that Captured is shown two times in order history and therefore refundable amount is wrong
- don't mark order as paid when authorizing payment
- fix address selection

## [2.1.7] - 2025-03-28

- move CreditCard-Form to the last page in checkout

## [2.1.6] - 2025-02-07

- request Adyen cancellation when finalizeOrder fails due to stock exceptions

## [2.1.5] - 2024-03-05

- [0007571](https://bugs.oxid-esales.com/view.php?id=7571): Fix It is possible to complete a purchase (with the Adyen payment method) without paying
- show ApplePay only if it is possible

## [2.1.4] - 2024-02-23

- [0007569](https://bugs.oxid-esales.com/view.php?id=7569): Fix Maintenance Mode after entering Sandbox Data
- Take over all changes from Version 1.1.2 to 1.1.4
- Split Version for OXID 7

## [1.1.1] - 2023-09-08

### Fixed

- fix Core-Compatibilities-Issues with return-types

## [1.1.0] - 2023-08-28

### Fixed

- prevent wrong delivery address shown up in PayPal modal

## [1.0.1] - 2023-05-19

### Fixed

- prevent wrong submit payment (without paymentinformations) by clicking 'orderStep'-Link

### Changed

- actual Payments: CreditCard, PayPal, Google Pay, Klarna Sofortbezahlung, Klarna, klarna Ratenzahlung, Twint, Apple Pay

## [1.0.0] - 2023-02-01

### Changed

- initial release
- actual Payments: CreditCard, PayPal
