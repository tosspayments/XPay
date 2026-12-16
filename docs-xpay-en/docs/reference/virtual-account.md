# Issue and change virtual accounts

`LGD_TXNAME` **CyberAccount** · `LGD_METHOD` **ASSIGN / CHANGE**

Issues a virtual account for the buyer to deposit into, or changes the information of an issued account. `LGD_METHOD` is `ASSIGN` for issuance and `CHANGE` for changes.

For the call sequence, see [XPayClient call pattern](../common/call-pattern.md).

## Virtual account issuance request parameters

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_TXNAME` | TBD | - | Method: CardAuth |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_METHOD` | TBD | - | SEARCH: retrieves the currently registered split sales slips. REGISTER: registers a split (LGD_PRODUCTINFO is required; LGD_STEPID is required for a partial cancellation). CANCEL: deletes a split (LGD_STEPID is required for a partial cancellation). |
| `LGD_OID` | Required | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. Must be at least 10 characters long. |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_BANKCODE` | TBD | 3 | Bank code of the deposit account |
| `LGD_PRODUCTINFO` | Required | 128 | Name of the purchased product |
| `LGD_BUYER` | Required | 10 | Buyer name |
| `LGD_BUYERSSN` | TBD | 6 | Buyer's date of birth (or business registration number) |
| `LGD_BUYERPHONE` | Optional | 11 | Buyer mobile phone number |
| `LGD_BUYEREMAIL` | Optional | 40 | Buyer email |
| `LGD_ACCOUNTOWNER` | TBD | - | Depositor name (can be replaced with the buyer name when the account is issued) |
| `LGD_ACCOUNTPID` | TBD | 13 | Buyer personal identification number (6 to 13 digits). Required for fixed accounts. |
| `LGD_CLOSEDATE` | Optional | 14 | Payment deadline (for virtual accounts, the deposit deadline). Format: yyyyMMddHHmmss |
| `LGD_CASHCARDNUM` | TBD | 20 | Cash receipt identification number. Income deduction: resident registration number, mobile phone number, or cash receipt card number. Expense proof: business registration number. |
| `LGD_CASHRECEIPTUSE` | TBD | 1 | Cash receipt purpose (1: income deduction, 2: expense proof, 0: not issued) |
| `LGD_TAXFREEAMOUNT` | Optional | 9 | Tax-free amount within the total payment amount (LGD_AMOUNT). Available only with a "partial tax exemption" contract. Example 1: if the product costs 15,000 KRW and the tax-free amount is 15,000 KRW, LGD_TAXFREEAMOUNT = 15000. Example 2: if multiple products under one order ID total 45,000 KRW and some are tax-free (35,000 KRW in total), LGD_TAXFREEAMOUNT = 35000. |
| `LGD_ESCROW_USEYN` | Optional | 1 | Sets whether escrow applies. If empty, the buyer chooses in the payment window. Example: Y: apply escrow. Example: N: do not apply escrow. When you use escrow parameters in the payment request, always set a value (null is not allowed). |
| `LGD_CASNOTEURL` | Conditional | 255 | Sets the URL of the page that receives deposit and cancellation results for virtual accounts (including deposit cancellations made by the bank). Toss Payments sends a notification to this URL when a deposit or cancellation occurs on an issued virtual account. You must handle both events: 1) the buyer makes a deposit (deposit event), or 2) after the deposit, the bank cancels it for its own reasons (cancellation event). After processing the event (for example, updating the database), return OK; Toss Payments then treats the notification as successfully received. ※ Results cannot be received on ports other than the standard ports (HTTP 80, HTTPS 443). This is the page that receives and processes virtual account assignment, deposit, and cancellation results (DB processing). |

## Virtual account change request parameters

| Parameter | Required | Max length | Description |
| --- | --- | --- | --- |
| `LGD_TXNAME` | TBD | - | Method: CardAuth |
| `LGD_MID` | Required | 15 | Merchant ID issued by Toss Payments |
| `LGD_METHOD` | TBD | - | SEARCH: retrieves the currently registered split sales slips. REGISTER: registers a split (LGD_PRODUCTINFO is required; LGD_STEPID is required for a partial cancellation). CANCEL: deletes a split (LGD_STEPID is required for a partial cancellation). |
| `LGD_OID` | Required | 64 | Merchant order ID (transaction ID created by the merchant). Letters and digits only; must be unique per order. Must be at least 10 characters long. |
| `LGD_AMOUNT` | Required | 12 | Payment amount. Digits only, without separators such as ','. |
| `LGD_PRODUCTINFO` | Required | 128 | Name of the purchased product |
| `LGD_BUYER` | Required | 10 | Buyer name |
| `LGD_BUYERPHONE` | Optional | 11 | Buyer mobile phone number |
| `LGD_BUYEREMAIL` | Optional | 40 | Buyer email |
| `LGD_ACCOUNTPID` | TBD | 13 | Buyer personal identification number (6 to 13 digits). Required for fixed accounts. |
| `LGD_CLOSEDATE` | Optional | 14 | Payment deadline (for virtual accounts, the deposit deadline). Format: yyyyMMddHHmmss |

## Virtual account issuance and change response parameters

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

## Code example

The following code extracts the parts needed for integration from the JSP sample `CyberAccount.jsp` provided by Toss Payments. Samples in other languages follow the same order.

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
xpay.Set("LGD_TXNAME", "CyberAccount");
xpay.Set("LGD_METHOD", LGD_METHOD);
xpay.Set("LGD_OID", LGD_OID);
xpay.Set("LGD_AMOUNT", LGD_AMOUNT);
xpay.Set("LGD_PRODUCTINFO", LGD_PRODUCTINFO);
xpay.Set("LGD_BANKCODE", LGD_BANKCODE);
xpay.Set("LGD_CASHRECEIPTUSE", LGD_CASHRECEIPTUSE);
xpay.Set("LGD_CASHCARDNUM", LGD_CASHCARDNUM);
xpay.Set("LGD_CLOSEDATE", LGD_CLOSEDATE);
xpay.Set("LGD_CASNOTEURL", LGD_CASNOTEURL);
xpay.Set("LGD_TAXFREEAMOUNT", LGD_TAXFREEAMOUNT);
xpay.Set("LGD_BUYER", LGD_BUYER);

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

*Source: sample `TossPayments_CyberAccount_JSP/TossPayments_CyberAccount_JSP/CyberAccount.jsp`*

## Error handling

`LGD_RESPCODE` is `0000` on success. For the complete list, see [Response codes](../common/codes.md).
