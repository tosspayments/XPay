
# Unified payment window

`LGD_TXNAME` **PaymentByKey** · `LGD_WINDOW_TYPE` Unified payment window

Opens the unified payment window provided by Toss Payments for payment. When the buyer selects a payment method and completes authentication in the window, `LGD_PAYKEY` is issued, and you request approval with this key.

> This page covers both PC and mobile. Parameters used only on mobile are marked with the `Mobile only` badge.

> Required status is based on `Standard payment window integration specification v1.0.2`. `Conditional` means required only for specific payment methods. `TBD` means the standard specification does not state the requirement and it needs to be confirmed.

## Payment flow

1. Build the payment window request parameters in a form and open the payment window.
2. When the buyer completes authentication, `LGD_PAYKEY` is delivered in the authentication response.
3. Request approval with `LGD_PAYKEY` through XPayClient and receive the approval response.

For the call sequence, see [XPayClient call pattern](../common/call-pattern.md).

## Supported payment methods

| Payment method | `LGD_PAYTYPE` | Additional request fields | Additional response fields |
| --- | --- | --- | --- |
| [Credit and debit card](#card) | `SC0010` | 14 | 15 |
| [Bank transfer](#transfer) | `SC0030` | 9 | 5 |
| [Virtual account](#virtual-account) | `SC0040` | 4 | 11 |
| [Mobile phone payment](#mobile) | `SC0060` | 0 | 1 |
| [Gift certificate](#gift) | `SC0111` | 0 | 2 |

## Common request parameters

Payment window request parameters used by all payment methods.

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `CST_PLATFORM` | TBD | - | Selects the live or test environment of the server that communicates with Toss Payments. service (live environment) or test (test environment). |
| `CST_MID` | TBD | 15 | Merchant ID contracted with Toss Payments |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_CUSTOM_PROCESSTYPE` | Optional | - | Merchant-defined process type (fixed value: TWOTR). Default `TWOTR`. Set automatically; the merchant does not need to send it. |
| `LGD_DOMAIN_URL` | TBD | - | Module connection URL. Use the fixed value "xpayvvip" (opens the payment window over TLS 1.2). This parameter is required to open the payment window (authentication) over TLS 1.2. Do not change or remove it. |
| `LGD_WINDOW_TYPE` | TBD | - | How the payment window is opened. Use the fixed value for the device that opens the window: "iframe" for PC, "submit" for mobile devices. |
| `LGD_TIMESTAMP` | Optional | 14 | Timestamp |
| `LGD_HASHDATA` | Required | - | Hash data for preventing order information tampering |
| `LGD_VERSION` | TBD | - | Module information. Omitting this parameter does not block the service, but it is used to identify which service is in use. Do not change or remove it. |
| `LGD_CUSTOM_SESSIONTIMEOUT` | Optional | - | Merchant-defined payment window session timeout, in seconds (default when null: 1200 [20 minutes]). Default `1200`. |
| `LGD_ENCODING` | Optional | - | Sets the encoding used when opening the payment window (default: EUC-KR). Example: UTF-8. To use UTF-8 for the server response to the approval request after authentication, set output_UTF8 = 1 in mall.conf (0 for EUC-KR). Default `EUC-KR`. Use only when opening the window by form submit with an encoding other than EUC-KR. |
| `LGD_ENCODING_RETURNURL` | Optional | - | Character encoding for the authentication result sent to LGD_RETURNURL. Default `EUC-KR`. If you send UTF-8, values are delivered to LGD_RETURNURL in UTF-8. |
| `LGD_OSTYPE_CHECK` | Optional | 1 | Restricts the payment module by device. If the value is "P", the payment module does not run when the window is opened on a mobile device. P: allow the payment module only in PC web browsers. M: check for the mobile payment module. To prevent the PC module from running on mobile, set "P" for the PC module. Always set "P" for PC and "M" for mobile. |
| `LGD_BACKBTN_YN` | Optional | - | (Legacy payment window) Specifies whether to show the "Back" button that returns to the "Select payment method" page, so the buyer can choose a different payment method (card, bank transfer, virtual account, and so on) after selecting one. Y: show the Back button. N: hide the Back button. |
| `LGD_CUSTOM_LOGO` | Optional | - | Merchant logo image URL. When set, the logo appears at the top left of the payment window. Available only in the legacy payment window. Height 21 px (width fits the payment window). Logo image size: 38 px high by 200 px wide. |
| `LGD_CENTER_FLAG` | TBD | - | When you open the payment window with LGD_WINDOW_TYPE=submit and LGD_CENTER_FLAG="Y", the payment window is centered. |
| `LGD_AUTOFILLYN_BUYER` | Optional | 1 | Autofill for the buyer name. Specifies whether to fill in the buyer name automatically in the payment window (Y: autofill, N: disabled). Default `N`. |
| `LGD_AUTOFILLYN_BUYERSSN` | Optional | - | Autofill for date of birth (or business registration number). Specifies whether to fill in the date of birth (or business registration number) automatically in the payment window (Y: autofill, N: disabled). Default `N`. |
| `LGD_READONLYYN_BUYERSSN` | Optional | - | Read-only date of birth (or business registration number). Specifies whether the buyer cannot edit the date of birth (or business registration number) in the payment window (Y: read-only, N: disabled). Default `N`. |
| `LGD_DISPLAY_BUYERPHONE` | Optional | 1 | Shows the mobile phone number field (Y: show, N: hide). Default `Y`. |
| `LGD_DISPLAY_BUYEREMAIL` | Optional | 1 | Shows the email field (Y: show, N: hide). Default `Y`. |
| `LGD_DISPLAY_ACCOUNTPID` | Optional | 1 | Shows the date of birth (or business registration number) field for virtual accounts (Y: show, N: hide). Default `Y`. |
| `LGD_DISABLE_AGREE` | TBD | 1 | (Legacy payment window) Specifies whether to display the terms of service. Use this when the merchant already displays the terms on its order page and the payment window does not need to show them. 'Y': hide the terms, 'N': show the terms. |
| `LGD_OID` | Required | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. Must be at least 10 characters long. |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_BUYER` | Required | 10 | Buyer name |
| `LGD_PRODUCTINFO` | Required | 128 | Name of the purchased product |
| `LGD_RETURNURL` | Required | 255 | URL of the page that receives the authentication result. Must use the same protocol and host as the authentication page (place it in the same directory as the authentication page). |
| `LGD_TAXFREEAMOUNT` | Optional | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |
| `LGD_TAX_EXEMPTION_AMOUNT` | TBD | 9 | Amount excluded from taxation within the total payment amount (LGD_AMOUNT). Used only for disposable product deposits. |
| `LGD_BUYERSSN` | TBD | 6 | Buyer's date of birth (or business registration number) |
| `LGD_BUYERID` | Optional | 15 | Buyer ID |
| `LGD_BUYERIP` | Optional | 15 | Buyer IP address. Required for gift certificate payments. |
| `LGD_BUYERADDRESS` | Optional | 128 | Buyer address |
| `LGD_BUYERPHONE` | Optional | 11 | Buyer mobile phone number |
| `LGD_BUYEREMAIL` | Optional | 40 | Buyer email |
| `LGD_PRODUCTCODE` | Optional | 40 | Product code |
| `LGD_RECEIVER` | Optional | 10 | Recipient |
| `LGD_RECEIVERPHONE` | Optional | 15 | Recipient phone number |
| `LGD_DELIVERYINFO` | Optional | 128 | Shipping information |
| `LGD_CLOSEDATE` | Optional | 14 | Payment deadline (for virtual accounts, the deposit deadline). Format: yyyyMMddHHmmss |
| `LGD_CUSTOM_USABLEPAY` | Optional | - | Use SC0010 for credit cards and easy payment. To show only specific payment methods, for example SC0010-SC0030. |

## Authentication response parameters

The following parameters are delivered after payment window authentication. They are always the same regardless of the payment method.

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. '0000' means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_MID` | 15 | Merchant ID issued by Toss Payments |
| `LGD_OID` | 64 | Merchant order ID (transaction ID created by the merchant) |
| `LGD_AMOUNT` | 12 | Payment amount |
| `LGD_PAYKEY` | - | Authentication key for payment approval |

## Common approval response parameters

The 23 fields always returned in the approval response, regardless of the payment method. For complete definitions, see [Transaction response fields](../common/response-fields.md).

Only the frequently checked fields are listed below.

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. '0000' means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_TID` | 24 | Toss Payments transaction ID |
| `LGD_OID` | 64 | Merchant order ID (transaction ID created by the merchant) |
| `LGD_AMOUNT` | 12 | Payment amount |
| `LGD_PAYTYPE` | 6 | Payment method code |
| `LGD_PAYDATE` | 14 | Payment date and time |
| `LGD_HASHDATA` | - | Hash data |

<details>
<summary>Show the other 15 common response fields</summary>

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_MID` | 15 | Merchant ID issued by Toss Payments |
| `LGD_FINANCECODE` | 10 | Financial institution code |
| `LGD_FINANCENAME` | 20 | Financial institution name |
| `LGD_ESCROWYN` | 1 | Final escrow status. Y: escrow applied, N: escrow not applied |
| `LGD_BUYER` | 10 | Buyer name |
| `LGD_BUYERID` | 15 | Buyer ID |
| `LGD_BUYERPHONE` | 11 | Buyer mobile phone number |
| `LGD_BUYEREMAIL` | 40 | Buyer email |
| `LGD_BUYERADDRESS` | 128 | Buyer address |
| `LGD_BUYERSSN` | 6 | Buyer's date of birth (or business registration number) |
| `LGD_PRODUCTINFO` | 128 | Name of the purchased product |
| `LGD_PRODUCTCODE` | 40 | Product code |
| `LGD_RECEIVER` | 10 | Recipient |
| `LGD_RECEIVERPHONE` | 15 | Recipient phone number |
| `LGD_TIMESTAMP` | 14 | Timestamp |

</details>

---

## Additional parameters by payment method

### Credit and debit cards {#card}

`LGD_PAYTYPE` **SC0010**

**Additional request parameters**

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_INSTALLRANGE` | Optional | - | Installment months to display. Used in the unified payment window or for direct easy payment calls (hub type). Always use ':' as the separator and the same format as the default. Default: 0:2:3:4:5:6:7:8:9:10:11:12. Incorrect example: 0:02:03:04:05:06:07:08:09:10:11:12. |
| `LGD_NOINTINF` | Optional | - | Sets interest-free installments funded by the merchant (merchant-funded interest-free installments). Used in the unified payment window or for direct easy payment calls (hub type). Applies merchant-funded interest-free installments to specific cards and installment periods. <Caution> If you set interest-free installments for periods not separately agreed with the card company, the merchant may have to pay the full interest-free fee. Format: card-months:months, card-months. Example: for KB Kookmin 3 and 6 months and Samsung 3 to 6 months, 11-3:6,51-3:4:5:6. Card company code-installment months, for example 11-2:3,31-2:3. |
| `LGD_CUSTOM_CARDPOINTUSEYN` | Optional | 1 | Sets whether to use credit card points in the unified payment window (default: N). Points are applied without asking the buyer. Example: Y: use when a points merchant must always apply points. Default `N`. |
| `LGD_USABLECARD` | Optional | - | Specifies the card companies available in the payment window. Use card company codes joined with hyphens (-). If you omit the parameter or send an empty value, all contracted cards are available by default. Example: 11-31-41-51-61-71-91. To show only specific card companies, for example 11-31-41. |
| `LGD_DISABLECARD` | Optional | - | Specifies card companies to hide in the payment window. Use card company codes joined with hyphens (-). Example: 11-31-41. To hide specific card companies, for example 4V-4M-4J. |
| `LGD_LANGUAGE` | Optional | 2 | Used for payments with cards issued overseas. Example: English: LGD_LANGUAGE (value=EN). Example: Chinese: LGD_LANGUAGE (value=ZH). Example: Japanese: LGD_LANGUAGE (value=JA). EN: English payment window for foreign cards (default is Korean). Applies only to foreign cards; use with LGD_CUSTOM_FIRSTPAY. |
| `LGD_CUSTOM_SELECTABLE_CARD_TYPES` | TBD | - | Used for manual (key-in) payments. Selects the card types shown in the payment window. If you omit the parameter, all types are shown. Example: personal cards (value=PERSONAL). Example: corporate cards (value=CORPORATE). Example: foreign cards (value=FOREIGN). Example: show corporate and personal cards in that order (value=CORPORATE, PERSONAL). |
| `LGD_KVPMISPAUTOAPPYN` `Mobile only` | Required | 1 | For in-app payments, the value is always "A". Example: LGD_KVPMISPAUTOAPPYN = "A" (do not change). Default `N`. Y: ISP asynchronous processing, A: ISP synchronous processing, N: ISP synchronous processing (iOS web-to-web). |
| `LGD_KVPMISPWAPURL` `Mobile only` | Required | 255 | Specifies the app scheme shown to the user after ISP authentication completes. For in-app payments, set different values for Android and iOS. Android: LGD_KVPMISPWAPURL = "" (always empty). iOS: LGD_KVPMISPWAPURL = "merchant app scheme". With ISP asynchronous processing, this is the URL of the payment success page shown after approval. * Called only when approval succeeds; the parameters sent with the payment request are passed through as GET parameters. Show the success page after checking the result of DB processing (LGD_KVPMISPNOTEURL). Pass this parameter even with ISP synchronous processing. |
| `LGD_KVPMISPCANCELURL` `Mobile only` | Required | 255 | Specifies the app scheme shown to the user when ISP authentication is canceled or fails. For in-app payments, set different values for Android and iOS. Android: LGD_KVPMISPCANCELURL = "" (always empty). iOS: LGD_KVPMISPCANCELURL = "merchant app scheme". With ISP asynchronous processing, this is the URL of the cancellation page shown when the user cancels in the ISP app. Pass this parameter even with ISP synchronous processing. |
| `LGD_MPILOTTEAPPCARDWAPURL` `Mobile only` | TBD | - | Specifies the app scheme shown to the user after Lotte Card authentication. Required for payments in the merchant's iOS app. This parameter is separate from LGD_KVPMISPWAPURL. Example: LGD_MPILOTTEAPPCARDWAPURL = "merchant app scheme". |
| `LGD_MALL_APP_NAME` `Mobile only` | TBD | - | Specifies the app scheme shown to the user after Samsung, Hyundai, or Shinhan Card authentication. Required for payments in the merchant's iOS app. This parameter is separate from LGD_KVPMISPWAPURL. Example: LGD_MALL_APP_NAME = "merchant app scheme". |
| `LGD_MONEPAYAPPYN` `Mobile only` | TBD | - | Returns the buyer to the merchant app after easy payment authentication (for example, Toss Pay, PAYCO, or Kakao Pay). Example: LGD_MONEPAYAPPYN="Y" |
| `LGD_MONEPAY_RETURNURL` `Mobile only` | TBD | - | Specifies the app scheme shown to the user after easy payment authentication. Required for payments in the merchant's iOS app. Available when LGD_MONEPAYAPPYN="Y". This parameter is separate from LGD_KVPMISPWAPURL. Example: LGD_MONEPAY_RETURNURL = "merchant app scheme". |

<details>
<summary>Show 15 additional response parameters</summary>

| Parameter | Max length | Description |
| --- | --- | --- |
| `TAXFREEAMOUNT` | - | Tax-free amount |
| `LGD_CARDACQUIRER` | 2 | Card acquirer code |
| `LGD_CARDGUBUN1` | 1 | Credit card additional information 1. 0: personal, 1: corporate, 9: unknown |
| `LGD_CARDGUBUN2` | 1 | Credit card additional information 2. 0: credit, 1: debit, 2: gift, 9: unknown |
| `LGD_CARDNOINTEREST_YN` | - | Whether card-company-funded interest-free installments apply (response parameter). 1: card company interest-free installment, 0: standard installment |
| `LGD_CARDNOINTYN` | 1 | Whether merchant-funded interest-free installments apply (response parameter). 1: merchant-funded interest-free installment, 0: standard installment |
| `LGD_DCNO` | - | Indicates whether an instant discount was applied to the transaction. "DC": instant discount applied |
| `LGD_DISCOUNTUSEAMOUNT` | 10 | Instant discount amount |
| `LGD_DISCOUNTUSEYN` | - | Whether an instant discount was applied. 1: applied, 0: not applied |
| `LGD_PCANCELFLAG` | - | Whether partial cancellation is available. 1: available, 0: not available |
| `LGD_PCANCELSTR` | - | Message when partial cancellation is not available (0 if available) |
| `LGD_CARDNUM` | 20 | Credit card number (masked with * for general merchants) |
| `LGD_CARDINSTALLMONTH` | 2 | Credit card installment months. For point payments, returned as installment months + 60. For Hyundai points, returned as installment months + 80. |
| `LGD_FINANCEAUTHNUM` | 20 | Financial institution approval number |
| `LGD_TAXFREEAMOUNT` `Mobile only` | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |

</details>

### Bank transfer {#transfer}

`LGD_PAYTYPE` **SC0030**

**Additional request parameters**

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_CASHRECEIPTYN` | Optional | 1 | Whether to use cash receipts (default: Y). Example: Y: use cash receipts. Example: N: do not use cash receipts. Default `Y`. |
| `LGD_DEFAULTCASHRECEIPTUSE` | Optional | 1 | Use this when you need a default selection for the cash receipt purpose. Example: 0: not issued, 1: income deduction, 2: expense proof. Default `0, 1, 2` (default selection for the cash receipt purpose in the payment window). |
| `LGD_USABLEBANK` | Optional | - | Specifies the banks available in the payment window. Use bank codes joined with hyphens (-). If you omit the parameter or send an empty value, all contracted banks are available by default. Example: "003-004-020-088". To show only specific banks, for example 03-06-11. |
| `LGD_DISABLEBANK` | Optional | - | Specifies banks to hide in the payment window. Use bank codes joined with hyphens (-). Example: "003-004". To exclude only the banks you do not want to offer, list them, for example 03-06-11. |
| `LGD_ACTIVEXYN` | Optional | 1 | Whether to use ActiveX. Always use the fixed value "N". 'N': Non-ActiveX. Any other value (including omitting the parameter): bank transfer runs in the ActiveX environment (Internet Explorer). |
| `LGD_ESCROW_USEYN` | Optional | 1 | Sets whether escrow applies. If empty, the buyer chooses in the payment window. Example: Y: apply escrow. Example: N: do not apply escrow. When you use escrow parameters in the payment request, always set a value (null is not allowed). |
| `LGD_MTRANSFERAUTOAPPYN` `Mobile only` | Required | 1 | For mobile web payments, set different values for Android and iOS. Example: A for Android, N for iOS. Default `N`. Y: asynchronous bank transfer processing, A: synchronous bank transfer processing, N: synchronous bank transfer processing (iOS web-to-web). |
| `LGD_MTRANSFERWAPURL` `Mobile only` | Required | 255 | Specifies the app scheme shown to the user after bank transfer authentication completes. In apps, set different values for Android and iOS. Android: LGD_MTRANSFERWAPURL = "" (always empty). iOS: LGD_MTRANSFERWAPURL = "merchant app scheme". With asynchronous bank transfer processing, this is the URL of the payment success page shown after approval. * Called only when approval succeeds; the parameters sent with the payment request are passed through as GET parameters. Show the success page after checking the result of DB processing (LGD_MTRANSFERNOTEURL). Pass this parameter even with synchronous processing. |
| `LGD_MTRANSFERCANCELURL` `Mobile only` | Required | 255 | Specifies the app scheme shown to the user when bank transfer authentication is canceled or fails. In apps, set different values for Android and iOS. Android: LGD_MTRANSFERCANCELURL = "" (always empty). iOS: LGD_MTRANSFERCANCELURL = "merchant app scheme". With asynchronous bank transfer processing, this is the URL of the cancellation page shown when the payment fails due to a timeout or an error. Pass this parameter even with synchronous processing. |

**Additional response parameters**

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_TAXFREEAMOUNT` | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |
| `LGD_CASHRECEIPTNUM` | 9 | Cash receipt approval number |
| `LGD_CASHRECEIPTSELFYN` | 1 | Whether self-issuance applies to the cash receipt. Y: self-issuance applied, other: not applied |
| `LGD_CASHRECEIPTKIND` | 4 | Cash receipt type. 0: income deduction, 1: expense proof |
| `LGD_DISCOUNTUSEAMOUNT` | 10 | Instant discount amount |

### Virtual account {#virtual-account}

`LGD_PAYTYPE` **SC0040**

**Additional request parameters**

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_CASHRECEIPTYN` | Optional | 1 | Whether to use cash receipts (default: Y). Example: Y: use cash receipts. Example: N: do not use cash receipts. Default `Y`. |
| `LGD_DEFAULTCASHRECEIPTUSE` | Optional | 1 | Use this when you need a default selection for the cash receipt purpose. Example: 0: not issued, 1: income deduction, 2: expense proof. Default `0, 1, 2` (default selection for the cash receipt purpose in the payment window). |
| `LGD_CASNOTEURL` | Required | 255 | Sets the URL of the page that receives deposit and cancellation results for virtual accounts (including deposit cancellations made by the bank). Toss Payments sends a notification to this URL when a deposit or cancellation occurs on an issued virtual account. You must handle both events: 1) the buyer makes a deposit (deposit event), or 2) after the deposit, the bank cancels it for its own reasons (cancellation event). After processing the event (for example, updating the database), return OK; Toss Payments then treats the notification as successfully received. ※ Results cannot be received on ports other than the standard ports (HTTP 80, HTTPS 443). This is the page that receives and processes virtual account assignment, deposit, and cancellation results (DB processing). |
| `LGD_ESCROW_USEYN` | Optional | 1 | Sets whether escrow applies. If empty, the buyer chooses in the payment window. Example: Y: apply escrow. Example: N: do not apply escrow. When you use escrow parameters in the payment request, always set a value (null is not allowed). |

<details>
<summary>Show 11 additional response parameters</summary>

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_TAXFREEAMOUNT` | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |
| `LGD_CASHRECEIPTNUM` | 9 | Cash receipt approval number |
| `LGD_CASHRECEIPTSELFYN` | 1 | Whether self-issuance applies to the cash receipt. Y: self-issuance applied, other: not applied |
| `LGD_CASHRECEIPTKIND` | 4 | Cash receipt type. 0: income deduction, 1: expense proof |
| `LGD_ACCOUNTNUM` | 15 | Issued virtual account number |
| `LGD_CASTAMOUNT` | 12 | Cumulative deposit amount: fixed to 0 |
| `LGD_CASCAMOUNT` | 12 | Current deposit amount: fixed to 0 |
| `LGD_CASFLAG` | 10 | Transaction type. Fixed to R (assignment). |
| `LGD_CASSEQNO` | 6 | Virtual account sequence number: fixed to 000 |
| `LGD_PAYER` | - | Virtual account depositor name entered by the buyer in the unified payment window |
| `LGD_SAOWNER` | - | Account holder name shown when depositing into the issued virtual account (defaults to the merchant name) |

</details>

### Mobile phone payment {#mobile}

`LGD_PAYTYPE` **SC0060**

No additional request parameters.

**Additional response parameters**

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_TAXFREEAMOUNT` | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |

### Gift certificates {#gift}

`LGD_PAYTYPE` **SC0111**

No additional request parameters.

**Additional response parameters**

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_TAXFREEAMOUNT` | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |
| `LGD_FINANCEAUTHNUM` | 20 | Financial institution approval number |

---

## Error handling

`LGD_RESPCODE` is `0000` on success. For the complete list, see [Response codes](../common/codes.md).
