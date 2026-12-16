# Ansim Key-in payment window

`LGD_TXNAME` not used · XPayClient not used for approval

The buyer enters credit card information in the Ansim Key-in payment window to pay. Unlike the standard payment window, this window also processes the approval, so the merchant does not request approval through XPayClient. The payment window sends the result to `LGD_NOTEURL` (server to server) and `LGD_RETURNURL` (browser redirect).

> **Note**
> This page is based on the Non-ActiveX Ansim Key-in payment window. To cancel a payment, use [Cancel and partially cancel](cancel.md) as with other payments.

## Requirements {#requirements}

| Item | Description |
| --- | --- |
| Supported cards | BC, KB Kookmin, Hyundai, Hana, Samsung, Lotte, Shinhan |
| KB Kookmin Card restriction | Available only for flower delivery, travel agency, cosmetics, hotel, and accommodation booking businesses. |
| Sign-in | The buyer signs in to the payment window with a corporate digital certificate (formerly called a public certificate). The session stays signed in as long as payments continue within the session timeout. |

## Payment flow {#flow}

| Order | Segment | Description |
| --- | --- | --- |
| 1 | Buyer → payment request page | The buyer requests payment on the merchant's payment request page. |
| 2 | Payment request page → payment window | Opens the Ansim Key-in payment window with `open_paymentwindow()`. |
| 3 | Buyer → payment window | The buyer enters card information and pays. The payment window processes the approval. |
| 4 | Payment window → `LGD_NOTEURL` | Toss Payments sends the payment result to the merchant server (backend). The merchant records the result in its database. |
| 5 | `LGD_NOTEURL` → Toss Payments | The merchant responds with `OK` or another value to report the result of DB processing. |

If you also set `LGD_RETURNURL`, the payment result is also delivered to that page through the browser after payment completes. For details, see [Receive payment results](#result).

## Build the payment request page {#request-page}

### 1. Build the form {#request-form}

Put the payment request parameters in hidden fields of the form with `id="LGD_PAYINFO"`.

```html
<form method="post" id="LGD_PAYINFO">
  <input type="hidden" name="LGD_MID" value="merchant ID">
  <input type="hidden" name="LGD_OID" value="order ID">
  <input type="hidden" name="LGD_AMOUNT" value="payment amount">
  <input type="hidden" name="LGD_BUYER" value="buyer name">
  <input type="hidden" name="LGD_PRODUCTINFO" value="product name">
  <input type="hidden" name="LGD_NOTEURL" value="https://merchant-url/note_url.jsp">
  <input type="hidden" name="LGD_ACTIVEXYN" value="N">
  <!-- To redirect to a result page after payment, add the following two fields. -->
  <input type="hidden" name="LGD_RETURNURL" value="https://merchant-url/return_url.jsp">
  <input type="hidden" name="LGD_CUSTOM_RESULTTYPE" value="SUBMIT">
</form>
```

### 2. Include the payment window script {#request-script}

Always place the Ansim Key-in payment window script after `</body>`.

```html
</body>
<script language="javascript" src="https://xpay.tosspayments.com/ansim-keyin/js/ansim_crossplatform.js" type="text/javascript"></script>
</html>
```

### 3. Open the payment window {#request-open}

When the buyer clicks the payment button, pass the form and the payment environment to `open_paymentwindow()` to open the payment window. The environment is `test` or `service` (production).

```html
<script type="text/javascript">
function doAnsimKeyin() {
    // CST_PLATFORM: test or service
    ret = open_paymentwindow(document.getElementById('LGD_PAYINFO'), '<%= CST_PLATFORM %>');
}
</script>

<input type="button" value="Pay" onclick="doAnsimKeyin()">
```

In the test environment, use the issued merchant ID prefixed with `t` for `LGD_MID`. For details, see [MID rules](../getting-started/config.md#mid-rules).

## Payment window request parameters {#request-params}

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_OID` | Required | 64 | Merchant order ID. Must be unique per merchant ID and cannot contain spaces or special characters (at least 10 and up to 63 characters). See [Order ID rules](#oid-rules). |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Enter digits only, without commas (for example, `23400`). |
| `LGD_BUYER` | Required | 10 | Buyer name |
| `LGD_PRODUCTINFO` | Required | 128 | Product name (purchase details) |
| `LGD_ACTIVEXYN` | Required | 1 | Whether to use ActiveX. Always send `N`. If you send any other value or omit the parameter, the window runs in ActiveX mode. |
| `LGD_NOTEURL` | Optional | 255 | URL of the merchant page that receives the payment result and updates the database. Set this if you want to record payment results in your database. Only standard ports (HTTP 80, HTTPS 443) are supported. |
| `LGD_RETURNURL` | Optional | 255 | URL of the page that receives the result after payment completes. Use with `LGD_CUSTOM_RESULTTYPE`. |
| `LGD_CUSTOM_RESULTTYPE` | Optional | - | Send `SUBMIT` when you use `LGD_RETURNURL`. If you omit it, the payment window stays open after payment completes. |
| `LGD_TAXFREEAMOUNT` | Optional | 9 | Tax-free amount within the total payment amount. Use this when the order includes tax-free products, and check that you have a "partial tax exemption" contract before use. |
| `LGD_ENCODING` | Optional | - | Payment window encoding. The default is `EUC-KR`. Send this only when you use another encoding (for example, `UTF-8`). |
| `LGD_ENCODING_NOTEURL` | Optional | - | Encoding of the payment result sent to `LGD_NOTEURL`. The default is `EUC-KR`. If you send `UTF-8`, the values are delivered in UTF-8. |

## Receive payment results {#result}

| Delivery method | Delivery path | Purpose |
| --- | --- | --- |
| `LGD_NOTEURL` | Toss Payments server → merchant server | Verifies the payment result and updates the database. |
| `LGD_RETURNURL` | Payment window → buyer's browser → merchant page | Shows the payment result page and closes the payment window. |

Both receive the same [payment result parameters](#result-params). Record payment results in your database from `LGD_NOTEURL`, which does not go through the browser.

### Handle LGD_NOTEURL {#noteurl}

The `LGD_NOTEURL` page processes the result in the following order.

1. Create the response hash from the received parameters and compare it with `LGD_HASHDATA`.
2. If the hash matches, record the payment success or failure in the database according to `LGD_RESPCODE`.
3. If DB processing succeeds, respond with `OK`.

| Situation | Merchant action | Response |
| --- | --- | --- |
| Hash matches, `LGD_RESPCODE` is `0000` | Records the successful payment in the database. | `OK` if the update succeeds |
| Hash matches, `LGD_RESPCODE` is not `0000` | Records the failed payment in the database. | `OK` if the update succeeds |
| Hash mismatch | Do not update the database. Log the verification failure. | A value other than `OK` |

The response hash is the MD5 value of the following values concatenated in order. For details, see [Response hash](../common/hashdata.md#response-hash).

```text
LGD_HASHDATA = MD5( LGD_MID + LGD_OID + LGD_AMOUNT + LGD_RESPCODE + LGD_TIMESTAMP + LGD_MERTKEY )
```

Because Ansim Key-in does not use XPayClient for approval, the `LGD_NOTEURL` page creates the hash directly with the mertkey. Look up the mertkey in [Find your mertkey](../getting-started/config.md#mertkey), and keep it in server code or configuration that is not exposed externally.

```java
String LGD_MERTKEY = "";  // Merchant mertkey

String src = LGD_MID + LGD_OID + LGD_AMOUNT + LGD_RESPCODE + LGD_TIMESTAMP + LGD_MERTKEY;
byte[] digest = java.security.MessageDigest.getInstance("MD5").digest(src.getBytes());

StringBuilder hash = new StringBuilder();
for (byte b : digest) {
    hash.append(String.format("%02x", b & 0xff));
}

if (hash.toString().equals(LGD_HASHDATA)) {
    // Hash verified: process the DB according to LGD_RESPCODE, then output "OK"
} else {
    // Hash verification failed: log it and output a value other than "OK"
}
```

> **Caution**
> When DB processing completes successfully, respond with `OK` only. If the response contains anything other than `OK`, it is treated as a failure. Payment results treated as failed are resent to `LGD_NOTEURL` for 2 hours.

To find the reason for a failed delivery, look up the transaction in the merchant admin under **Payment history > All transactions > Failed deliveries**, and then click the transaction ID (TID) to open the details.

### Handle LGD_RETURNURL (optional) {#returnurl}

If you send `LGD_RETURNURL` together with `LGD_CUSTOM_RESULTTYPE=SUBMIT`, the payment window delivers the result to `LGD_RETURNURL` after payment completes. On this page, show the payment result and close the payment window with JavaScript if needed.

If you do not send `LGD_CUSTOM_RESULTTYPE`, the payment window stays open after payment completes.

## Payment result parameters {#result-params}

Parameters delivered to `LGD_NOTEURL` and `LGD_RETURNURL`.

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. `0000` means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_MID` | 15 | Merchant ID |
| `LGD_OID` | 64 | Merchant order ID |
| `LGD_AMOUNT` | 12 | Payment amount |
| `LGD_TID` | 24 | Toss Payments transaction ID. Store it in your database; it is required for troubleshooting and cancellations. |
| `LGD_PAYTYPE` | 6 | Payment method code. `SC0010` for credit cards. |
| `LGD_PAYDATE` | 14 | Payment date and time (`yyyyMMddHHmmss`) |
| `LGD_TIMESTAMP` | 14 | Timestamp |
| `LGD_HASHDATA` | - | Hash for verifying that the payment result has not been tampered with |
| `LGD_FINANCECODE` | 10 | Financial institution code |
| `LGD_FINANCENAME` | 20 | Financial institution name |
| `LGD_FINANCEAUTHNUM` | 20 | Financial institution approval number |
| `LGD_CARDINSTALLMONTH` | 2 | Credit card installment months. For point payments, a fixed value is added to the installment months (Save points +40, points +60, Hyundai Card points +80). |

<details>
<summary>Show 23 additional result parameters</summary>

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_TAXFREEAMOUNT` | 9 | Tax-free amount |
| `LGD_ESCROWYN` | 1 | Whether escrow applies. `Y`: applied, `N`: not applied |
| `LGD_BUYER` | 10 | Buyer name |
| `LGD_BUYERID` | 15 | Buyer ID |
| `LGD_BUYERPHONE` | 11 | Buyer mobile phone number |
| `LGD_BUYEREMAIL` | 40 | Buyer email |
| `LGD_BUYERADDRESS` | 128 | Buyer address |
| `LGD_BUYERSSN` | 6 | Buyer's date of birth or business registration number |
| `LGD_PRODUCTINFO` | 128 | Product name |
| `LGD_PRODUCTCODE` | 40 | Product code |
| `LGD_RECEIVER` | 10 | Recipient |
| `LGD_RECEIVERPHONE` | 15 | Recipient phone number |
| `LGD_CARDNUM` | 20 | Credit card number. Partially masked with `*` for general merchants. |
| `LGD_CARDACQUIRER` | 2 | Card acquirer code |
| `LGD_CARDGUBUN1` | 1 | Credit card additional information 1. `0`: personal, `1`: corporate, `9`: unknown |
| `LGD_CARDGUBUN2` | 1 | Credit card additional information 2. `0`: credit, `1`: debit, `2`: gift, `9`: unknown |
| `LGD_CARDNOINTEREST_YN` | - | Whether card-company-funded interest-free installments apply. `1`: card company interest-free installment, `0`: standard installment |
| `LGD_CARDNOINTYN` | 1 | Whether merchant-funded interest-free installments apply. `1`: merchant-funded interest-free installment, `0`: standard installment |
| `LGD_DCNO` | - | Whether the transaction has an instant discount. `DC` if an instant discount was applied. |
| `LGD_DISCOUNTUSEYN` | - | Whether an instant discount was applied. `1`: applied, `0`: not applied |
| `LGD_DISCOUNTUSEAMOUNT` | 10 | Instant discount amount |
| `LGD_PCANCELFLAG` | - | Whether partial cancellation is available. `1`: available, `0`: not available |
| `LGD_PCANCELSTR` | - | Reason message when partial cancellation is not available. `0` if partial cancellation is available. |

</details>

## Before you integrate {#notes}

### Order ID (LGD_OID) rules {#oid-rules}

1. The order ID must be unique per merchant ID. It identifies orders for each merchant ID.
2. Spaces and special characters (such as `/`, `:`, `*`, `?`, `"`, `<`, `>`, and `|`) are not allowed. We recommend using only letters, digits, `_`, and `-`.
3. The order ID must be at least 10 characters long.

### Store the transaction ID (LGD_TID) {#tid}

`LGD_TID` is the transaction ID that Toss Payments assigns to each approval. It is required for troubleshooting and [cancellations](cancel.md), so always store it in your payment result database.

### Merchant admin {#merchant-admin}

| Environment | Address |
| --- | --- |
| Test | `https://pgweb.tosspayments.com/tmert` |
| Production | `https://pgweb.tosspayments.com` |

## Sample files {#samples}

The JSP sample package (`TossPayments_NonActive_AnsimKeyin_JSP`) consists of two files. The default encoding is EUC-KR.

| File | Description | Merchant edits |
| --- | --- | --- |
| `pay_req_na.jsp` | Payment request page. Builds the form, includes the payment window script, and calls `open_paymentwindow()`. | Change `CST_PLATFORM`, `CST_MID`, and `LGD_NOTEURL` |
| `note_url.jsp` | DB processing page for payment results. Verifies the response hash and responds with `OK`. | Enter `LGD_MERTKEY` and implement DB processing |

## Error handling {#errors}

`LGD_RESPCODE` is `0000` on success. For the complete list, see [Response codes](../common/codes.md).
