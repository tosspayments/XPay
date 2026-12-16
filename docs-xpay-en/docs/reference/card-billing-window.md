# Billing key issuance via payment window

`LGD_TXNAME` **CardAuth**

Issues a billing key after buyer authentication in the unified payment window. The method is the same on PC and mobile.

For the call sequence, see [XPayClient call pattern](../common/call-pattern.md).

## Billing authentication window request parameters

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `CST_PLATFORM` | TBD | - | Selects the live or test environment of the server that communicates with Toss Payments. service (live environment) or test (test environment). |
| `CST_MID` | TBD | 15 | Merchant ID contracted with Toss Payments |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_DOMAIN_URL` | TBD | - | Module connection URL. Use the fixed value "xpayvvip" (opens the payment window over TLS 1.2). This parameter is required to open the payment window (authentication) over TLS 1.2. Do not change or remove it. |
| `LGD_WINDOW_TYPE` | TBD | - | How the payment window is opened. Use the fixed value for the device that opens the window: "iframe" for PC, "submit" for mobile devices. |
| `LGD_RETURNURL` | Required | 255 | URL of the page that receives the authentication result. Must use the same protocol and host as the authentication page (place it in the same directory as the authentication page). |
| `LGD_PAYWINDOWTYPE` | TBD | - | Authentication request type. Use "CardBillingAuth" for PC and "CardBillingAuth_smartphone" for mobile devices. |
| `LGD_VERSION` | TBD | - | Module information. Omitting this parameter does not block the service, but it is used to identify which service is in use. Do not change or remove it. |
| `LGD_ENCODING` | Optional | - | Sets the encoding used when opening the payment window (default: EUC-KR). Example: UTF-8. To use UTF-8 for the server response to the approval request after authentication, set output_UTF8 = 1 in mall.conf (0 for EUC-KR). Default `EUC-KR`. Use only when opening the window by form submit with an encoding other than EUC-KR. |
| `LGD_ENCODING_RETURNURL` | Optional | - | Character encoding for the authentication result sent to LGD_RETURNURL. Default `EUC-KR`. If you send UTF-8, values are delivered to LGD_RETURNURL in UTF-8. |
| `LGD_BUYERSSN` | TBD | 6 | Buyer's date of birth (or business registration number) |
| `LGD_CHECKSSNYN` | TBD | 1 | Whether to verify the buyer's date of birth. Set to Y to verify (default: N). |

## Billing authentication window response parameters

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. '0000' means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_MID` | 15 | Merchant ID issued by Toss Payments |
| `LGD_BILLKEY` | 128 | Credit card billing key issued by Toss Payments |
| `LGD_PAYTYPE` | 6 | Payment method code |
| `LGD_PAYDATE` | 14 | Payment date and time in yyyyMMddHHmmss format |
| `LGD_FINANCECODE` | 10 | Financial institution code |
| `LGD_FINANCENAME` | 20 | Financial institution name |
| `LGD_CARDNUM` | 20 | Credit card number (masked with * for general merchants) |
| `LGD_CARDGUBUN1` | 1 | Credit card additional information 1. 0: personal, 1: corporate, 9: unknown |
| `LGD_CARDGUBUN2` | 1 | Credit card additional information 2. 0: credit, 1: debit, 2: gift, 9: unknown |
| `LGD_CARDACQUIRER` | 2 | Card acquirer code |
| `LGD_CUSTOM_SELECTABLE_CARD_TYPES` | - | Used for manual (key-in) payments. Selects the card types shown in the payment window. If you omit the parameter, all types are shown. Example: personal cards (value=PERSONAL). Example: corporate cards (value=CORPORATE). Example: foreign cards (value=FOREIGN). Example: show corporate and personal cards in that order (value=CORPORATE, PERSONAL). |

## Payment approval request parameters

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_TXNAME` | TBD | - | Method: CardAuth |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_OID` | Required | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. Must be at least 10 characters long. |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_PAN` | TBD | - | Billing key (LGD_BILLKEY) |
| `LGD_INSTALL` | TBD | 2 | Installment months (2 digits). For example, 00: lump sum, 03: 3 months |
| `VBV_ECI` | TBD | 3 | Fixed value: 010 (key-in, billing) |
| `LGD_BUYER` | Required | 10 | Buyer name |
| `LGD_BUYERID` | Optional | 15 | Buyer ID |
| `LGD_BUYERPHONE` | Optional | 11 | Buyer mobile phone number |
| `LGD_BUYEREMAIL` | Optional | 40 | Buyer email |
| `LGD_BUYERADDRESS` | Optional | 128 | Buyer address |
| `LGD_BUYERSSN` | TBD | 6 | Buyer's date of birth (or business registration number) |
| `LGD_RECEIVER` | Optional | 10 | Recipient |
| `LGD_RECEIVERPHONE` | Optional | 15 | Recipient phone number |
| `LGD_DELIVERYINFO` | Optional | 128 | Shipping information |
| `LGD_PRODUCTCODE` | Optional | 40 | Product code |
| `LGD_PRODUCTINFO` | Required | 128 | Name of the purchased product |

## Payment approval response parameters

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. '0000' means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_MID` | 15 | Merchant ID issued by Toss Payments |
| `LGD_OID` | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. |
| `LGD_TID` | 24 | Toss Payments transaction ID |
| `LGD_AMOUNT` | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_TAXFREEAMOUNT` | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |
| `LGD_PAYTYPE` | 6 | Payment method code |
| `LGD_FINANCECODE` | 10 | Financial institution code |
| `LGD_FINANCENAME` | 20 | Financial institution name |
| `LGD_PAYDATE` | 14 | Payment date and time in yyyyMMddHHmmss format |
| `LGD_HASHDATA` | - | Hash data for preventing order information tampering |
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
| `LGD_PCANCELSTR` | - | Message when partial cancellation is not available. Returns "0" if partial cancellation is available. |
| `LGD_CARDNUM` | 20 | Credit card number (masked with * for general merchants) |
| `LGD_CARDINSTALLMONTH` | 2 | Credit card installment months. For point payments, returned as installment months + 60; for Hyundai points, + 80. Save points: installment months + 40. |
| `LGD_FINANCEAUTHNUM` | 20 | Financial institution approval number |

## Code example

The following code extracts the parts needed for billing key issuance from the JSP sample `TossPayments_CardBilling_JSP` provided by Toss Payments. Samples in other languages follow the same order.

| Order | File | Role |
| --- | --- | --- |
| 1 | `CardBillingAuth_Req.jsp` | Opens the billing authentication window |
| 2 | `returnurl.jsp` | Receives the authentication result and calls `payment_return()` on the parent page |
| 3 | `CardBillingAuth_Res.jsp` | Checks the authentication result and billing key, and stores the billing key |
| 4 | `CardAuth.jsp` | Pays with the billing key. See [Card billing payment](card-billing.md). |

### 1. Open the billing authentication window (CardBillingAuth_Req.jsp) {#code-req}

```java
<%
String LGD_MID       = ("test".equals(CST_PLATFORM) ? "t" : "") + CST_MID;
String LGD_RETURNURL = "https://merchant-url/returnurl.jsp";  // Same protocol and host as the current page

Map payReqMap = new HashMap();
payReqMap.put("CST_PLATFORM",      CST_PLATFORM);       // test or service
payReqMap.put("CST_MID",           CST_MID);
payReqMap.put("LGD_MID",           LGD_MID);
payReqMap.put("LGD_WINDOW_TYPE",   "iframe");           // Do not change
payReqMap.put("LGD_BUYERSSN",      LGD_BUYERSSN);       // Date of birth (6 digits) or business registration number (10 digits)
payReqMap.put("LGD_CHECKSSNYN",    LGD_CHECKSSNYN);     // If Y, checks that it matches the value entered in the window
payReqMap.put("LGD_RETURNURL",     LGD_RETURNURL);
payReqMap.put("LGD_PAYWINDOWTYPE", "CardBillingAuth");  // Do not change
payReqMap.put("LGD_VERSION",       "JSP_Non-ActiveX_CardBilling");  // Do not change or remove
payReqMap.put("LGD_DOMAIN_URL",    "xpayvvip");         // Do not change or remove

// Fields for the authentication result received from returnurl.jsp
for (String k : new String[]{"LGD_RESPCODE", "LGD_RESPMSG", "LGD_BILLKEY",
        "LGD_PAYTYPE", "LGD_PAYDATE", "LGD_FINANCECODE", "LGD_FINANCENAME"}) {
    payReqMap.put(k, "");
}
%>
```

Put every value in `payReqMap` in hidden fields of the form with `id="LGD_PAYINFO"` (with the same `name` and `id`), and open the authentication window with the payment window script.

```html
<!-- Test -->
<script language="javascript" src="https://pretest.tosspayments.com:9443/xpay/js/xpay_crossplatform.js" type="text/javascript"></script>
<!-- Production
<script language="javascript" src="https://xpayvvip.tosspayments.com/xpay/js/xpay_crossplatform.js" type="text/javascript"></script>
-->
<script type="text/javascript">
var LGD_window_type = 'iframe';

function launchCrossPlatform() {   // Bound to the authentication request button. Do not change.
    lgdwin = openXpay(document.getElementById('LGD_PAYINFO'), '<%= CST_PLATFORM %>', LGD_window_type, null, "", "");
}

function getFormObject() {         // You can change only the form name.
    return document.getElementById("LGD_PAYINFO");
}

function payment_return() {        // Called by returnurl.jsp.
    var fDoc = lgdwin.contentWindow || lgdwin.contentDocument;
    if (fDoc.document.getElementById('LGD_RESPCODE').value == "0000") {
        var keys = ["LGD_RESPCODE", "LGD_RESPMSG", "LGD_BILLKEY", "LGD_PAYTYPE",
                    "LGD_PAYDATE", "LGD_FINANCECODE", "LGD_FINANCENAME"];
        for (var i = 0; i < keys.length; i++) {
            document.getElementById(keys[i]).value = fDoc.document.getElementById(keys[i]).value;
        }
        var form = document.getElementById("LGD_PAYINFO");
        form.target = "_self";
        form.action = "CardBillingAuth_Res.jsp";
        form.submit();
    } else {
        alert("LGD_RESPCODE (result code) : " + fDoc.document.getElementById('LGD_RESPCODE').value + "\n"
            + "LGD_RESPMSG (result message) : " + fDoc.document.getElementById('LGD_RESPMSG').value);
        closeIframe();
    }
}
</script>
```

### 2. Receive the authentication result (returnurl.jsp) {#code-return}

When the authentication window sends the result to `LGD_RETURNURL`, put the received values in hidden fields and call `payment_return()` on the parent page.

```html
<body onload="parent.payment_return()">
<form method="post" name="LGD_RETURNINFO" id="LGD_RETURNINFO">
  <input type="hidden" id="LGD_RESPCODE"    name="LGD_RESPCODE"    value="<%= LGD_RESPCODE %>"/>
  <input type="hidden" id="LGD_RESPMSG"     name="LGD_RESPMSG"     value="<%= LGD_RESPMSG %>"/>
  <input type="hidden" id="LGD_BILLKEY"     name="LGD_BILLKEY"     value="<%= LGD_BILLKEY %>"/>
  <input type="hidden" id="LGD_PAYTYPE"     name="LGD_PAYTYPE"     value="<%= LGD_PAYTYPE %>"/>
  <input type="hidden" id="LGD_PAYDATE"     name="LGD_PAYDATE"     value="<%= LGD_PAYDATE %>"/>
  <input type="hidden" id="LGD_FINANCECODE" name="LGD_FINANCECODE" value="<%= LGD_FINANCECODE %>"/>
  <input type="hidden" id="LGD_FINANCENAME" name="LGD_FINANCENAME" value="<%= LGD_FINANCENAME %>"/>
</form>
</body>
```

### 3. Check the billing key (CardBillingAuth_Res.jsp) {#code-res}

```java
<%
request.setCharacterEncoding("euc-kr");
String LGD_RESPCODE = request.getParameter("LGD_RESPCODE");
String LGD_RESPMSG  = request.getParameter("LGD_RESPMSG");
String LGD_BILLKEY  = request.getParameter("LGD_BILLKEY");  // Used instead of the card number for later payments

if ("0000".equals(LGD_RESPCODE)) {
    // Authentication succeeded. Save LGD_BILLKEY to the DB with the buyer information.
}
%>
```

### Key points

- This step only authenticates to issue a billing key; it does not make a payment. To pay with the issued billing key, see [Card billing payment](card-billing.md).
- Use `LGD_WINDOW_TYPE`, `LGD_PAYWINDOWTYPE`, `LGD_VERSION`, and `LGD_DOMAIN_URL` exactly as in the sample.
- `LGD_RETURNURL` must use the same protocol and host as the authentication request page, because `returnurl.jsp` calls `payment_return()` on the parent page from inside the iframe.
- The payment window script URL differs between test and production. When you switch to production, change the script URL as well.

*Source: samples `TossPayments_CardBilling_JSP/CardBillingAuth_Req.jsp`, `returnurl.jsp`, and `CardBillingAuth_Res.jsp`*

## Error handling

`LGD_RESPCODE` is `0000` on success. For the complete list, see [Response codes](../common/codes.md).
