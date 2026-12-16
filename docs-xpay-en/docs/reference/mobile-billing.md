# Mobile phone billing payment

`LGD_TXNAME` **Mobile**

Uses mobile phone payment as an automatic payment.

For the call sequence, see [XPayClient call pattern](../common/call-pattern.md).

## Mobile phone billing key authentication request (STEP1) parameters

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_TXNAME` | TBD | - | Method: CardAuth |
| `LGD_STEP` | TBD | - | STEP1 (fixed value) |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_OID` | Required | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. Must be at least 10 characters long. |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_MOBILECOM` | TBD | 1 | Mobile carrier (1: SKT, 2: KT, 3: LG U+) |
| `LGD_MOBILENUM` | TBD | 15 | Mobile phone number for payment |
| `LGD_MOBILESSN` | TBD | 7 | First 7 digits of the resident registration number |
| `LGD_PRODUCTINFO` | Required | 128 | Name of the purchased product |
| `LGD_BUYER` | Required | 10 | Buyer name |

## Mobile phone billing key authentication response (STEP1) parameters

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. '0000' means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_MID` | 15 | Merchant ID issued by Toss Payments |
| `LGD_TID` | 24 | Toss Payments transaction ID |
| `LGD_AMOUNT` | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_PAYTYPE` | 6 | Payment method code |
| `LGD_MOBILECOM` | 1 | Mobile carrier (1: SKT, 2: KT, 3: LG U+) |

## Mobile phone payment and billing key issuance request (STEP2) parameters

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_TXNAME` | TBD | - | Method: CardAuth |
| `LGD_STEP` | TBD | - | STEP1 (fixed value) |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_TID` | TBD | 24 | Toss Payments transaction ID |
| `LGD_AUTHNUMBER` | TBD | 6 | Six-digit verification code. Enter the code received by SMS after STEP1 authentication succeeds. |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_MOBILECOM` | TBD | 1 | Mobile carrier (1: SKT, 2: KT, 3: LG U+) |
| `LGD_MOBILENUM` | TBD | 15 | Mobile phone number for payment |
| `LGD_MOBILESSN` | TBD | 7 | First 7 digits of the resident registration number |
| `LGD_PRODUCTINFO` | Required | 128 | Name of the purchased product |
| `LGD_BUYER` | Required | 10 | Buyer name |

## Mobile phone payment and billing key issuance response (STEP2) parameters

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. '0000' means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_MID` | 15 | Merchant ID issued by Toss Payments |
| `LGD_OID` | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. |
| `LGD_TID` | 24 | Toss Payments transaction ID |
| `LGD_AMOUNT` | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_PAYDATE` | 14 | Payment date and time in yyyyMMddHHmmss format |
| `LGD_PAYTYPE` | 6 | Payment method code |
| `LGD_FINANCECODE` | 10 | Financial institution code |
| `LGD_FINANCENAME` | 20 | Financial institution name |
| `LGD_BILLKEY` | 128 | Credit card billing key issued by Toss Payments |

## Mobile phone billing key payment request parameters

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_TXNAME` | TBD | - | Method: CardAuth |
| `LGD_AUTHMODE` | TBD | - | BILLING (fixed value) |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_OID` | Required | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. Must be at least 10 characters long. |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_MOBILECOM` | TBD | 1 | Mobile carrier (1: SKT, 2: KT, 3: LG U+) |
| `LGD_MOBILENUM` | TBD | 15 | Mobile phone number for payment |
| `LGD_MOBILESSN` | TBD | 7 | First 7 digits of the resident registration number |
| `LGD_BILLKEY` | TBD | 128 | Credit card billing key issued by Toss Payments |
| `LGD_PRODUCTINFO` | Required | 128 | Name of the purchased product |
| `LGD_BUYER` | Required | 10 | Buyer name |

## Mobile phone billing key payment response parameters

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. '0000' means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_MID` | 15 | Merchant ID issued by Toss Payments |
| `LGD_OID` | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. |
| `LGD_TID` | 24 | Toss Payments transaction ID |
| `LGD_AMOUNT` | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_PAYDATE` | 14 | Payment date and time in yyyyMMddHHmmss format |
| `LGD_PAYTYPE` | 6 | Payment method code |
| `LGD_FINANCECODE` | 10 | Financial institution code |
| `LGD_FINANCENAME` | 20 | Financial institution name |
| `LGD_BILLKEY` | 128 | Credit card billing key issued by Toss Payments |

## Code example

The following code extracts the parts needed for integration from the JSP sample `MobileBilling.jsp` provided by Toss Payments. Samples in other languages follow the same order.

```java
<%@ page import="lgdacom.XPayClient.XPayClient" %>
<%
String configPath = "C:/lgdacom";

XPayClient xpay = new XPayClient();
if (!xpay.Init(configPath, CST_PLATFORM)) {
    // Failed to load the configuration files. Check the lgdacom.conf and mall.conf installation.
    return;
}

xpay.Init_TX(LGD_MID);
xpay.Set("LGD_TXNAME", "Mobile");
xpay.Set("LGD_AUTHMODE", "BILLING");
xpay.Set("LGD_OID", LGD_OID);
xpay.Set("LGD_AMOUNT", LGD_AMOUNT);
xpay.Set("LGD_MOBILECOM", LGD_MOBILECOM);
xpay.Set("LGD_MOBILENUM", LGD_MOBILENUM);
xpay.Set("LGD_MOBILESSN", LGD_MOBILESSN);
xpay.Set("LGD_PRODUCTINFO", LGD_PRODUCTINFO);
xpay.Set("LGD_BUYER", LGD_BUYER);
xpay.Set("LGD_BILLKEY", LGD_BILLKEY);

if (xpay.TX()) {
    if ("0000".equals(xpay.m_szResCode)) {
        String respCode = xpay.Response("LGD_RESPCODE", 0);
        String tid      = xpay.Response("LGD_TID", 0);
        if ("0000".equals(respCode)) {
            // Succeeded. Save the transaction result to the DB.
            boolean isDBOK = true;
            if (!isDBOK) {
                xpay.Rollback("Rollback due to merchant DB processing failure [TID:" + tid + "]");
            }
        }
    }
}
%>
```

### Key points

- `xpay.m_szResCode` is the **communication response code**, and `LGD_RESPCODE` is the **transaction response code**. A payment succeeds only when both are `0000`. Communication can succeed while the transaction fails, so always check both values.
- Get response values with `xpay.Response(parameter name, 0)`. The second argument is the index; use a value other than 0 only when there are multiple responses with the same name.
- If approval succeeds but saving to the merchant database fails, cancel automatically with `xpay.Rollback()`. If you skip this, the customer is charged but no order exists.
- To iterate over the entire response, use `xpay.ResponseNameCount()` and `xpay.ResponseName(i)`.

*Source: sample `TossPayments_MobileBilling_JSP/TossPayments_MobileBilling_JSP/MobileBilling.jsp`*

## Error handling

`LGD_RESPCODE` is `0000` on success. For the complete list, see [Response codes](../common/codes.md).
