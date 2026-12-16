# Card non-authenticated payment

`LGD_TXNAME` **CardAuth**

A non-authenticated payment in which you collect the card number directly. Also called a manual or key-in payment. Use the fixed value `010` for `VBV_ECI`.

For the call sequence, see [XPayClient call pattern](../common/call-pattern.md).

## Card non-authenticated payment request parameters

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_TXNAME` | TBD | - | Method: CardAuth |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_OID` | Required | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. Must be at least 10 characters long. |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Digits only, without separators such as ','. |
| `VBV_ECI` | TBD | 3 | Fixed value: 010 (key-in, billing) |
| `LGD_PAN` | TBD | - | Billing key (LGD_BILLKEY) |
| `LGD_INSTALL` | TBD | 2 | Installment months (2 digits). For example, 00: lump sum, 03: 3 months |
| `LGD_EXPYEAR` | TBD | 2 | Expiration year (YY, 2 digits) |
| `LGD_EXPMON` | TBD | 2 | Expiration month (MM, 2 digits) |
| `LGD_PIN` | TBD | 2 | First 2 digits of the card password |
| `LGD_PRIVATENO` | TBD | 10 | Buyer's date of birth (6 digits, YYMMDD) or business registration number (10 digits) |
| `LGD_BUYER` | Required | 10 | Buyer name |
| `LGD_BUYERID` | Optional | 15 | Buyer ID |
| `LGD_BUYERPHONE` | Optional | 11 | Buyer mobile phone number |
| `LGD_BUYEREMAIL` | Optional | 40 | Buyer email |
| `LGD_PRODUCTINFO` | Required | 128 | Name of the purchased product |
| `LGD_TAXFREEAMOUNT` | Optional | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |
| `LGD_NOINT` | TBD | 1 | Selects whether to apply merchant-funded interest-free installments. Used in the card company's own window (hub type). Caution: If you set interest-free installments for periods not separately agreed with the card company, the merchant may have to pay the full interest-free fee. Example: LGD_NOINT = 1: merchant-funded interest-free installment. Example: LGD_NOINT = 0: standard card installment (even with 0, card company interest-free promotions apply automatically when eligible). |
| `LGD_POINTUSE` | TBD | 1 | Whether to use points (use: Y, do not use: N). * Parameter used with CardAuth. |

## Card non-authenticated payment response parameters

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. '0000' means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_MID` | 15 | Merchant ID issued by Toss Payments |
| `LGD_OID` | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. |
| `LGD_TID` | 24 | Toss Payments transaction ID |
| `LGD_AMOUNT` | 12 | Payment amount. Digits only, without separators such as ','. |
| `TAXFREEAMOUNT` | - | Tax-free amount |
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

The following code extracts the parts needed for integration from the JSP sample `CardAuth.jsp` provided by Toss Payments. Samples in other languages follow the same order.

```java
<%@ page import="lgdacom.XPayClient.XPayClient" %>
<%
String configPath = "C:/lgdacom";  // Place this in a path that is not accessible from the web.

XPayClient xpay = new XPayClient();
if (!xpay.Init(configPath, CST_PLATFORM)) {
    // Initialization failed. Check the lgdacom.conf and mall.conf installation and the "MID = mertkey" entry in mall.conf.
    return;
}

xpay.Init_TX(LGD_MID);
xpay.Set("LGD_TXNAME", "CardAuth");
xpay.Set("LGD_OID", LGD_OID);
xpay.Set("LGD_AMOUNT", LGD_AMOUNT);
xpay.Set("LGD_PAN", LGD_PAN);                    // Card number
xpay.Set("LGD_INSTALL", LGD_INSTALL);            // Installment months (lump sum: 00)
xpay.Set("VBV_ECI", VBV_ECI);                    // 010: Key-in
xpay.Set("LGD_BUYERPHONE", LGD_BUYERPHONE);
xpay.Set("LGD_BUYER", LGD_BUYER);
xpay.Set("LGD_BUYERID", LGD_BUYERID);
xpay.Set("LGD_BUYERIP", request.getRemoteAddr());
xpay.Set("LGD_PRODUCTINFO", LGD_PRODUCTINFO);

if (VBV_ECI.equals("010")) {                     // Key-in only
    xpay.Set("LGD_EXPYEAR", LGD_EXPYEAR);        // Expiration year (YY)
    xpay.Set("LGD_EXPMON", LGD_EXPMON);          // Expiration month (MM)
    xpay.Set("LGD_PIN", LGD_PIN);                // First 2 digits of the card password (optional)
    xpay.Set("LGD_PRIVATENO", LGD_PRIVATENO);    // Date of birth (YYMMDD) or business registration number (optional)
}

if (xpay.TX()) {
    if ("0000".equals(xpay.m_szResCode)) {
        // Payment succeeded. Save the result to the DB.
        boolean isDBOK = true;  // false if DB processing fails
        if (!isDBOK) {
            xpay.Rollback("Rollback due to merchant DB processing failure [TID:" + xpay.Response("LGD_TID", 0)
                + ",MID:" + xpay.Response("LGD_MID", 0) + ",OID:" + xpay.Response("LGD_OID", 0) + "]");
        }
    } else {
        // Payment failed. Save the failure to the DB.
    }
} else {
    // API request failed. Check xpay.m_szResCode and xpay.m_szResMsg for the reason and save the failure to the DB.
}
%>
```

### Key points

- Send the expiration date (`LGD_EXPYEAR`, `LGD_EXPMON`), password (`LGD_PIN`), and date of birth or business registration number (`LGD_PRIVATENO`) only for key-in (`VBV_ECI=010`).
- `LGD_PIN` and `LGD_PRIVATENO` are optional. If you do not send `LGD_PRIVATENO`, the password is not checked either.
- Set `LGD_BUYERIP` to the IP address of the buyer who requested the payment (`request.getRemoteAddr()`).
- If `xpay.TX()` returns `true`, communication succeeded; determine whether the payment succeeded by checking that `xpay.m_szResCode` is `0000`.
- If the payment succeeds but saving to the merchant database fails, cancel automatically with `xpay.Rollback()`. If you skip this, the buyer is charged but no order exists.
- To iterate over the entire response, use `xpay.ResponseNameCount()` and `xpay.ResponseName(i)`.

> **Note**
> The same sample also supports card reading on POS terminals (`VBV_ECI=020`, swipe). In that case, put the track data in `LGD_PAN` instead of the card number, and do not send the expiration date, password, or date of birth.

*Source: sample `TossPayments_POS_JSP/CardAuth.jsp`*

## Error handling

`LGD_RESPCODE` is `0000` on success. For the complete list, see [Response codes](../common/codes.md).
