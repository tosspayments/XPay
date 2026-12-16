# Cash receipts

`LGD_TXNAME` **CashReceipt**

Issues a cash receipt or cancels an issued cash receipt.

For the call sequence, see [XPayClient call pattern](../common/call-pattern.md).

## Cash receipt issuance request parameters

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_TXNAME` | TBD | - | Transaction name. Fixed to `CashReceipt`. |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_METHOD` | TBD | - | Request type. `AUTH`: issue, `CANCEL`: cancel |
| `LGD_PAYTYPE` | TBD | 6 | Payment method code. `SC0030`: bank transfer, `SC0040`: virtual account, `SC0100`: standalone bank deposit |
| `LGD_OID` | Required | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. Must be at least 10 characters long. |
| `LGD_TID` | TBD | 24 | Toss Payments transaction ID |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_CASHCARDNUM` | TBD | 20 | Cash receipt identification number. Income deduction: resident registration number, mobile phone number, or cash receipt card number. Expense proof: business registration number. |
| `LGD_CASHRECEIPTUSE` | TBD | 1 | Cash receipt purpose (1: income deduction, 2: expense proof, 0: not issued) |
| `LGD_CUSTOM_BUSINESSNUM` | TBD | 10 | Business registration number of the cash receipt issuer. Applies only to cash receipt issuance integrations. |
| `LGD_CUSTOM_MERTPHONE` | TBD | 11 | Phone number of the cash receipt issuer. Applies only to cash receipt issuance integrations. |
| `LGD_CUSTOM_MERTNAME` | TBD | 20 | Merchant name of the cash receipt issuer. Applies only to cash receipt issuance integrations. |
| `LGD_CUSTOM_CEONAME` | TBD | 12 | Representative of the cash receipt issuer. Applies only to cash receipt issuance integrations. |
| `LGD_CUSTOM_MERTADDRESS` | TBD | 40 | Address of the cash receipt issuer |
| `LGD_TRADEDATE` | TBD | 14 | Cash receipt issue date (yyyyMMddhhmmss). Can be set up to 2 days before the transaction date (= cash receipt issue date, D-2). If you send a date beyond the allowed range, issuance still returns success, but the National Tax Service lookup returns an error, so use a date no more than 2 days earlier. |
| `LGD_PRODUCTINFO` | Required | 128 | Name of the purchased product |
| `LGD_TAXFREEAMOUNT` | Optional | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |
| `LGD_VAT` | TBD | 12 | Merchant-defined VAT amount. Use this when the cash receipt VAT calculated by Toss Payments does not match the VAT calculated by the merchant and you need to apply the merchant's VAT. |
| `LGD_SEQNO` | TBD | 3 | Virtual account sequence number. Fixed value: 001 (when the payment method is virtual account [LGD_PAYTYPE=SC0040] or standalone bank deposit [LGD_PAYTYPE=SC0100]). For merchants using banks that allow overpayment or underpayment, cash receipts are issued in deposit order. For standalone bank deposit receipts, always set "001" to prevent duplicate use of the order ID (LGD_OID). |

## Cash receipt issuance response parameters

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. '0000' means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_OID` | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. |
| `LGD_TID` | 24 | Toss Payments transaction ID |
| `LGD_CASHRECEIPTNUM` | 9 | Cash receipt approval number |
| `LGD_RESPDATE` | 14 | Partial cancellation date and time (YYYYMMDDhhmmss) |

## Cash receipt cancellation request parameters

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_TXNAME` | TBD | - | Transaction name. Fixed to `CashReceipt`. |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_METHOD` | TBD | - | Request type. `AUTH`: issue, `CANCEL`: cancel |
| `LGD_PAYTYPE` | TBD | 6 | Payment method code. `SC0030`: bank transfer, `SC0040`: virtual account, `SC0100`: standalone bank deposit |
| `LGD_TID` | TBD | 24 | Toss Payments transaction ID |
| `LGD_OID` | Required | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. Must be at least 10 characters long. |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_SEQNO` | TBD | 3 | Virtual account sequence number. Fixed value: 001 (when the payment method is virtual account [LGD_PAYTYPE=SC0040] or standalone bank deposit [LGD_PAYTYPE=SC0100]). For merchants using banks that allow overpayment or underpayment, cash receipts are issued in deposit order. For standalone bank deposit receipts, always set "001" to prevent duplicate use of the order ID (LGD_OID). |

## Cash receipt cancellation response parameters

| Parameter | Max length | Description |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | Response code. '0000' means success; any other value means failure. |
| `LGD_RESPMSG` | 160 | Response message |
| `LGD_OID` | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. |
| `LGD_TID` | 24 | Toss Payments transaction ID |
| `LGD_CASHRECEIPTNUM` | 9 | Cash receipt approval number |
| `LGD_RESPDATE` | 14 | Partial cancellation date and time (YYYYMMDDhhmmss) |

## Code example

The following code extracts the parts needed for integration from the JSP sample `CashReceipt.jsp` provided by Toss Payments. Samples in other languages follow the same order.

```java
<%@ page import="lgdacom.XPayClient.XPayClient" %>
<%
String configPath = "C:/lgdacom";  // Place this in a path that is not accessible from the web.

XPayClient xpay = new XPayClient();
if (!xpay.Init(configPath, CST_PLATFORM)) {
    // Failed to load the configuration files. Check the lgdacom.conf and mall.conf installation.
    return;
}

xpay.Init_TX(LGD_MID);
xpay.Set("LGD_TXNAME", "CashReceipt");
xpay.Set("LGD_METHOD", LGD_METHOD);    // AUTH: issue, CANCEL: cancel
xpay.Set("LGD_PAYTYPE", LGD_PAYTYPE);  // SC0030: bank transfer, SC0040: virtual account, SC0100: standalone bank deposit

if (LGD_METHOD.equals("AUTH")) {       // Cash receipt issuance request
    xpay.Set("LGD_OID", LGD_OID);
    xpay.Set("LGD_CUSTOM_MERTNAME", LGD_CUSTOM_MERTNAME);
    xpay.Set("LGD_CUSTOM_BUSINESSNUM", LGD_CUSTOM_BUSINESSNUM);
    xpay.Set("LGD_CUSTOM_MERTPHONE", LGD_CUSTOM_MERTPHONE);
    xpay.Set("LGD_CASHCARDNUM", LGD_CASHCARDNUM);
    xpay.Set("LGD_AMOUNT", LGD_AMOUNT);
    xpay.Set("LGD_CASHRECEIPTUSE", LGD_CASHRECEIPTUSE);  // 1: income deduction, 2: expense proof

    if (LGD_PAYTYPE.equals("SC0030")) {          // Previously paid bank transfer
        xpay.Set("LGD_TID", LGD_TID);
    } else if (LGD_PAYTYPE.equals("SC0040")) {   // Previously paid virtual account
        xpay.Set("LGD_TID", LGD_TID);
        xpay.Set("LGD_SEQNO", "001");
    } else {                                     // Standalone bank deposit
        xpay.Set("LGD_PRODUCTINFO", LGD_PRODUCTINFO);
    }
} else {                               // Cash receipt cancellation request
    xpay.Set("LGD_TID", LGD_TID);
    if (LGD_PAYTYPE.equals("SC0040")) {          // Virtual account
        xpay.Set("LGD_SEQNO", "001");
    }
}

if (xpay.TX()) {
    // Communication succeeded. Determine the transaction result from LGD_RESPCODE.
    String respCode = xpay.Response("LGD_RESPCODE", 0);
    String respMsg  = xpay.Response("LGD_RESPMSG", 0);
    String tid      = xpay.Response("LGD_TID", 0);
    if ("0000".equals(respCode)) {
        // Issuance or cancellation succeeded. Save the result to the DB.
    } else {
        // Issuance or cancellation failed. Check respMsg for the reason.
    }
} else {
    // API request failed. Check xpay.m_szResCode and xpay.m_szResMsg for the reason.
}
%>
```

### Key points

- A single page distinguishes issuance (`AUTH`) from cancellation (`CANCEL`) with `LGD_METHOD`. Send the merchant information (`LGD_CUSTOM_*`), identification number (`LGD_CASHCARDNUM`), amount, and purpose only when issuing.
- The values to send depend on the payment method (`LGD_PAYTYPE`).

| Payment method | Issue (`AUTH`) | Cancel (`CANCEL`) |
| --- | --- | --- |
| `SC0030` Bank transfer | `LGD_TID` | `LGD_TID` |
| `SC0040` Virtual account | `LGD_TID`, `LGD_SEQNO=001` | `LGD_TID`, `LGD_SEQNO=001` |
| `SC0100` Standalone bank deposit | `LGD_PRODUCTINFO` | `LGD_TID` |

- `LGD_TID` is the Toss Payments transaction ID of the previously paid transaction. Do not confuse it with the `LGD_PAYKEY` received at payment approval.
- The result of `xpay.TX()` indicates **whether communication succeeded**, and `LGD_RESPCODE` indicates **the transaction result**. Communication can succeed while issuance or cancellation fails, so check both values.
- To iterate over the entire response, use `xpay.ResponseNameCount()` and `xpay.ResponseName(i)`.

*Source: sample `TossPayments_no_session_JSP/CashReceipt.jsp`*

## Error handling

`LGD_RESPCODE` is `0000` on success. For the complete list, see [Response codes](../common/codes.md).
