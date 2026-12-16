
# Self-hosted window

`LGD_TXNAME` **PaymentByKey** · `LGD_WINDOW_TYPE` Self-hosted window (hub type)

Calls an individual card company's own window or an easy payment service directly, without the unified payment window. The approval flow after authentication is the same as in the unified payment window.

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
| [Credit and debit card](#card) | `SC0010` | 13 | 1 |
| [Easy payment](#easypay) | - | 6 | 7 |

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
| `LGD_SELF_CUSTOM` | TBD | - | For direct easy payment calls (hub type), use LGD_SELF_CUSTOM = "N". |
| `LGD_VERSION` | TBD | - | Module information. Omitting this parameter does not block the service, but it is used to identify which service is in use. Do not change or remove it. |
| `LGD_ENCODING` | Optional | - | Sets the encoding used when opening the payment window (default: EUC-KR). Example: UTF-8. To use UTF-8 for the server response to the approval request after authentication, set output_UTF8 = 1 in mall.conf (0 for EUC-KR). Default `EUC-KR`. Use only when opening the window by form submit with an encoding other than EUC-KR. |
| `LGD_ENCODING_RETURNURL` | Optional | - | Character encoding for the authentication result sent to LGD_RETURNURL. Default `EUC-KR`. If you send UTF-8, values are delivered to LGD_RETURNURL in UTF-8. |
| `LGD_OID` | Required | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. Must be at least 10 characters long. |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_BUYER` | Required | 10 | Buyer name |
| `LGD_PRODUCTINFO` | Required | 128 | Name of the purchased product |
| `LGD_RETURNURL` | Required | 255 | URL of the page that receives the authentication result. Must use the same protocol and host as the authentication page (place it in the same directory as the authentication page). |
| `LGD_TAXFREEAMOUNT` | Optional | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |
| `LGD_TAX_EXEMPTION_AMOUNT` | TBD | 9 | Amount excluded from taxation within the total payment amount (LGD_AMOUNT). Used only for disposable product deposits. |
| `LGD_BUYERSSN` | TBD | 6 | Buyer's date of birth (or business registration number) |
| `LGD_BUYERADDRESS` | Optional | 128 | Buyer address |
| `LGD_BUYERPHONE` | Optional | 11 | Buyer mobile phone number |
| `LGD_BUYEREMAIL` | Optional | 40 | Buyer email |
| `LGD_PRODUCTCODE` | Optional | 40 | Product code |
| `LGD_RECEIVER` | Optional | 10 | Recipient |
| `LGD_RECEIVERPHONE` | Optional | 15 | Recipient phone number |
| `LGD_DELIVERYINFO` | Optional | 128 | Shipping information |
| `LGD_CUSTOM_USABLEPAY` | Optional | - | Use SC0010 for credit cards and easy payment. To show only specific payment methods, for example SC0010-SC0030. |
| `LGD_CUSTOM_CARDPOINTUSEYN` | Optional | 1 | Sets whether to use credit card points in the unified payment window (default: N). Points are applied without asking the buyer. Example: Y: use when a points merchant must always apply points. Default `N`. |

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

The 36 fields always returned in the approval response, regardless of the payment method. For complete definitions, see [Transaction response fields](../common/response-fields.md).

Only the frequently checked fields are listed below.

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_PAYTYPE` | 6 | Payment method code |
| `LGD_PAYDATE` | 14 | Payment date and time |
| `LGD_HASHDATA` | - | Hash data |

<details>
<summary>Show the other 32 common response fields</summary>

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_FINANCECODE` | 10 | Financial institution code |
| `LGD_FINANCENAME` | 20 | Financial institution name |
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
| `LGD_CARDNOINTYN` | 1 | Whether merchant-funded interest-free installments apply (response parameter). 1: merchant-funded interest-free installment, 0: standard installment |
| `LGD_EASYPAY_DISCOUNT` | - | Points used for easy payment (Naver distinguishes paid and free points; only free charged points apply). |
| `LGD_EASYPAY_TRANTYPE` | - | Easy payment code |
| `LGD_FINANCEAUTHNUM` | 20 | Financial institution approval number |

</details>

---

## Additional parameters by payment method

### Credit and debit cards {#card}

`LGD_PAYTYPE` **SC0010**

**Additional request parameters**

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_INSTALL` | TBD | 2 | Installment months (2 digits). For example, 00: lump sum, 03: 3 months |
| `LGD_NOINT` | TBD | 1 | Selects whether to apply merchant-funded interest-free installments. Used in the card company's own window (hub type). Caution: If you set interest-free installments for periods not separately agreed with the card company, the merchant may have to pay the full interest-free fee. Example: LGD_NOINT = 1: merchant-funded interest-free installment. Example: LGD_NOINT = 0: standard card installment (even with 0, card company interest-free promotions apply automatically when eligible). |
| `LGD_CARDTYPE` | TBD | - | Selects the credit card code for payments in the card company's own window (direct card company window call). Use a single card company code. Required for the card company's own window. Example: 41 |
| `LGD_SP_CHAIN_CODE` | TBD | - | Controls the use of card company app cards. Available only for KB, Samsung, NH, Shinhan, Hyundai, and Lotte. Example: 3 = launch the app card directly. Example: 4 = app card only (other payment options are hidden or disabled). |
| `LGD_AUTO_DISCOUNT` | TBD | - | Selects whether to apply credit card instant discount promotions (which vary by card and payment amount range) to the transaction. Used in the card company's own window (hub type). The unified payment window provides a UI for choosing the instant discount, but the card company's own window skips the Toss Payments window and is called directly, so you set the instant discount with this parameter. If Y, the instant discount is applied when the transaction meets the promotion conditions. Example: Y: apply the instant discount. |
| `LGD_CANCELURL` `Mobile only` | TBD | - | URL of the page to move to when Ansim Click payment is aborted |
| `LGD_BUYERID` `Mobile only` | Optional | 15 | Buyer ID |
| `LGD_BUYERIP` `Mobile only` | Optional | 15 | Buyer IP address. Required for gift certificate payments. |
| `LGD_KVPMISPAUTOAPPYN` `Mobile only` | Required | 1 | For in-app payments, the value is always "A". Example: LGD_KVPMISPAUTOAPPYN = "A" (do not change). Default `N`. Y: ISP asynchronous processing, A: ISP synchronous processing, N: ISP synchronous processing (iOS web-to-web). |
| `LGD_KVPMISPWAPURL` `Mobile only` | Required | 255 | Specifies the app scheme shown to the user after ISP authentication completes. For in-app payments, set different values for Android and iOS. Android: LGD_KVPMISPWAPURL = "" (always empty). iOS: LGD_KVPMISPWAPURL = "merchant app scheme". With ISP asynchronous processing, this is the URL of the payment success page shown after approval. * Called only when approval succeeds; the parameters sent with the payment request are passed through as GET parameters. Show the success page after checking the result of DB processing (LGD_KVPMISPNOTEURL). Pass this parameter even with ISP synchronous processing. |
| `LGD_KVPMISPCANCELURL` `Mobile only` | Required | 255 | Specifies the app scheme shown to the user when ISP authentication is canceled or fails. For in-app payments, set different values for Android and iOS. Android: LGD_KVPMISPCANCELURL = "" (always empty). iOS: LGD_KVPMISPCANCELURL = "merchant app scheme". With ISP asynchronous processing, this is the URL of the cancellation page shown when the user cancels in the ISP app. Pass this parameter even with ISP synchronous processing. |
| `LGD_MPILOTTEAPPCARDWAPURL` `Mobile only` | TBD | - | Specifies the app scheme shown to the user after Lotte Card authentication. Required for payments in the merchant's iOS app. This parameter is separate from LGD_KVPMISPWAPURL. Example: LGD_MPILOTTEAPPCARDWAPURL = "merchant app scheme". |
| `LGD_MALL_APP_NAME` `Mobile only` | TBD | - | Specifies the app scheme shown to the user after Samsung, Hyundai, or Shinhan Card authentication. Required for payments in the merchant's iOS app. This parameter is separate from LGD_KVPMISPWAPURL. Example: LGD_MALL_APP_NAME = "merchant app scheme". |

**Additional response parameters**

| Parameter | Max length | Description |
| --- | --- | --- |
| `TAXFREEAMOUNT` | - | Tax-free amount |

### Easy payment {#easypay}

**Additional request parameters**

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_INSTALLRANGE` | Optional | - | Installment months to display. Used in the unified payment window or for direct easy payment calls (hub type). Always use ':' as the separator and the same format as the default. Default: 0:2:3:4:5:6:7:8:9:10:11:12. Incorrect example: 0:02:03:04:05:06:07:08:09:10:11:12. |
| `LGD_NOINTINF` | Optional | - | Sets interest-free installments funded by the merchant (merchant-funded interest-free installments). Used in the unified payment window or for direct easy payment calls (hub type). Applies merchant-funded interest-free installments to specific cards and installment periods. <Caution> If you set interest-free installments for periods not separately agreed with the card company, the merchant may have to pay the full interest-free fee. Format: card-months:months, card-months. Example: for KB Kookmin 3 and 6 months and Samsung 3 to 6 months, 11-3:6,51-3:4:5:6. Card company code-installment months, for example 11-2:3,31-2:3. |
| `LGD_BUYERID` `Mobile only` | Optional | 15 | Buyer ID |
| `LGD_BUYERIP` `Mobile only` | Optional | 15 | Buyer IP address. Required for gift certificate payments. |
| `LGD_MONEPAYAPPYN` `Mobile only` | TBD | - | Returns the buyer to the merchant app after easy payment authentication (for example, Toss Pay, PAYCO, or Kakao Pay). Example: LGD_MONEPAYAPPYN="Y" |
| `LGD_MONEPAY_RETURNURL` `Mobile only` | TBD | - | Specifies the app scheme shown to the user after easy payment authentication. Required for payments in the merchant's iOS app. Available when LGD_MONEPAYAPPYN="Y". This parameter is separate from LGD_KVPMISPWAPURL. Example: LGD_MONEPAY_RETURNURL = "merchant app scheme". |

**Additional response parameters**

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. '0000' means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_MID` | 15 | Merchant ID issued by Toss Payments |
| `LGD_OID` | 64 | Merchant order ID (transaction ID created by the merchant) |
| `LGD_TID` | 24 | Toss Payments transaction ID |
| `LGD_AMOUNT` | 12 | Payment amount |
| `LGD_TAXFREEAMOUNT` | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |

---

## Error handling

`LGD_RESPCODE` is `0000` on success. For the complete list, see [Response codes](../common/codes.md).
