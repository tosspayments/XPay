# 현금영수증

`LGD_TXNAME` **CashReceipt**

현금영수증을 발급하거나 발급을 취소합니다.

호출 순서는 [XPayClient 호출 패턴](../common/call-pattern.md)을 참고하세요.

## 현금영수증 발급 요청 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `LGD_TXNAME` | 미정 | - | 거래명. `CashReceipt`로 고정합니다. |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_METHOD` | 미정 | - | 요청 구분. `AUTH`: 발급, `CANCEL`: 취소 |
| `LGD_PAYTYPE` | 미정 | 6 | 결제수단코드. `SC0030`: 계좌이체, `SC0040`: 가상계좌, `SC0100`: 무통장입금 단독 |
| `LGD_OID` | 필수 | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 (최소 10자 이상) |
| `LGD_TID` | 미정 | 24 | TossPayments 거래번호 |
| `LGD_AMOUNT` | 필수 | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_CASHCARDNUM` | 미정 | 20 | 현금영수증 발급번호 소득공제: 주민등록번호, 휴대폰번호, 현금영수증카드번호 지출증빙 : 사업자등록번호 |
| `LGD_CASHRECEIPTUSE` | 미정 | 1 | 현금영수증 발급용도 (1: 소득공제, 2: 지출증빙, 0: 미발행) |
| `LGD_CUSTOM_BUSINESSNUM` | 미정 | 10 | 현금영수증 발급자 사업자등록번호 현금영수증 발급 연동시에만 적용 |
| `LGD_CUSTOM_MERTPHONE` | 미정 | 11 | 현금영수증 발급자 전화번호 현금영수증 발급 연동시에만 적용 |
| `LGD_CUSTOM_MERTNAME` | 미정 | 20 | 현금영수증 발급자 상점명 현금영수증 발급 연동시에만 적용 |
| `LGD_CUSTOM_CEONAME` | 미정 | 12 | 현금영수증 발급자 상점대표자 현금영수증 발급 연동시에만 적용 |
| `LGD_CUSTOM_MERTADDRESS` | 미정 | 40 | 현금영수증 발급자 주소 |
| `LGD_TRADEDATE` | 미정 | 14 | 현금영수증 발급 일자(yyyyMMddhhmmss) 거래일(=현금영수증 발급일) 로 부터 최대 2일 전 (D-2) 까지만 설정 가능. 허용 가능한 날짜를 초과해 넘겨도 발급성공을 넘겨주지만, 국세청 결과조회시 에러로 넘어오기 때문에 최대 2일 전까지만 사용 가능합니다. |
| `LGD_PRODUCTINFO` | 필수 | 128 | 구매한 상품명 |
| `LGD_TAXFREEAMOUNT` | 선택 | 9 | 총 결제금액(LGD_AMOUNT) 중 면세금액 계약 시, “부분면세” 적용하여야 사용이 가능한 파라미터 입니다. 예시 1) 구매하고자 하는 물품의 금액이 15,000원이고 면세 받고자 하는 금액이 15,000원일 경우 LGD_TAXFREEAMOUNT = 15000 예시 2) 단일주문번호로 여러 물품을 구매한 금액이 45,000원이고 일부가 면세품목(면세총액 35,000원)일 경우 LGD_TAXFREEAMOUNT = 35000 |
| `LGD_VAT` | 미정 | 12 | 상점정의 부가세액 토스페이먼츠에서 자동계산한 현금영수증 부가세액이 상점에서 계산한 부가세액과 맞지 않을 경우 상점이 설정한 VAT로 설정이 필요한 경우에 사용합니다. |
| `LGD_SEQNO` | 미정 | 3 | 가상계좌 seqno 고정값 : 001 (가상계좌[LGD_PAYTYPE=SC0040] 또는 무통장 단독입금[LGD_PAYTYPE=SC0100] 일때) 과오납허용 은행사용 상점의 경우, 입금순서에 따라 해당 현금영수증 발급됨 무통장입금 단독발행건의 경우, 주문번호 (LGD_OID)의 중복사용 방지를 위해 반드시 “001”을 고정하여넣어주시기 바랍니다. |

## 현금영수증 발급 응답 파라미터

| 파라미터 | 최대길이 | 설명 |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | 응답코드 '0000' 이면 성공 이외는 실패 |
| `LGD_RESPMSG` | 160 | 응답메세지 |
| `LGD_OID` | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 |
| `LGD_TID` | 24 | TossPayments 거래번호 |
| `LGD_CASHRECEIPTNUM` | 9 | 현금영수증 승인번호 |
| `LGD_RESPDATE` | 14 | 부분취소 일시 (YYYYMMDDhhmmss) |

## 현금영수증 취소 요청 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `LGD_TXNAME` | 미정 | - | 거래명. `CashReceipt`로 고정합니다. |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_METHOD` | 미정 | - | 요청 구분. `AUTH`: 발급, `CANCEL`: 취소 |
| `LGD_PAYTYPE` | 미정 | 6 | 결제수단코드. `SC0030`: 계좌이체, `SC0040`: 가상계좌, `SC0100`: 무통장입금 단독 |
| `LGD_TID` | 미정 | 24 | TossPayments 거래번호 |
| `LGD_OID` | 필수 | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 (최소 10자 이상) |
| `LGD_AMOUNT` | 필수 | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_SEQNO` | 미정 | 3 | 가상계좌 seqno 고정값 : 001 (가상계좌[LGD_PAYTYPE=SC0040] 또는 무통장 단독입금[LGD_PAYTYPE=SC0100] 일때) 과오납허용 은행사용 상점의 경우, 입금순서에 따라 해당 현금영수증 발급됨 무통장입금 단독발행건의 경우, 주문번호 (LGD_OID)의 중복사용 방지를 위해 반드시 “001”을 고정하여넣어주시기 바랍니다. |

## 현금영수증 취소 응답 파라미터

| 파라미터 | 최대길이 | 설명 |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | 응답코드 '0000' 이면 성공 이외는 실패 |
| `LGD_RESPMSG` | 160 | 응답메세지 |
| `LGD_OID` | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 |
| `LGD_TID` | 24 | TossPayments 거래번호 |
| `LGD_CASHRECEIPTNUM` | 9 | 현금영수증 승인번호 |
| `LGD_RESPDATE` | 14 | 부분취소 일시 (YYYYMMDDhhmmss) |

## 코드 예제

토스페이먼츠가 제공하는 JSP 샘플 `CashReceipt.jsp`에서 연동에 필요한 부분만 추린 코드입니다. 다른 언어의 샘플도 동일한 순서를 따릅니다.

```java
<%@ page import="lgdacom.XPayClient.XPayClient" %>
<%
String configPath = "C:/lgdacom";  // 웹에서 접근할 수 없는 경로에 둡니다.

XPayClient xpay = new XPayClient();
if (!xpay.Init(configPath, CST_PLATFORM)) {
    // 환경파일 로드 실패. lgdacom.conf, mall.conf 설치 상태를 확인하세요.
    return;
}

xpay.Init_TX(LGD_MID);
xpay.Set("LGD_TXNAME", "CashReceipt");
xpay.Set("LGD_METHOD", LGD_METHOD);    // AUTH: 발급, CANCEL: 취소
xpay.Set("LGD_PAYTYPE", LGD_PAYTYPE);  // SC0030: 계좌이체, SC0040: 가상계좌, SC0100: 무통장입금 단독

if (LGD_METHOD.equals("AUTH")) {       // 현금영수증 발급 요청
    xpay.Set("LGD_OID", LGD_OID);
    xpay.Set("LGD_CUSTOM_MERTNAME", LGD_CUSTOM_MERTNAME);
    xpay.Set("LGD_CUSTOM_BUSINESSNUM", LGD_CUSTOM_BUSINESSNUM);
    xpay.Set("LGD_CUSTOM_MERTPHONE", LGD_CUSTOM_MERTPHONE);
    xpay.Set("LGD_CASHCARDNUM", LGD_CASHCARDNUM);
    xpay.Set("LGD_AMOUNT", LGD_AMOUNT);
    xpay.Set("LGD_CASHRECEIPTUSE", LGD_CASHRECEIPTUSE);  // 1: 소득공제, 2: 지출증빙

    if (LGD_PAYTYPE.equals("SC0030")) {          // 기결제된 계좌이체 건
        xpay.Set("LGD_TID", LGD_TID);
    } else if (LGD_PAYTYPE.equals("SC0040")) {   // 기결제된 가상계좌 건
        xpay.Set("LGD_TID", LGD_TID);
        xpay.Set("LGD_SEQNO", "001");
    } else {                                     // 무통장입금 단독 건
        xpay.Set("LGD_PRODUCTINFO", LGD_PRODUCTINFO);
    }
} else {                               // 현금영수증 취소 요청
    xpay.Set("LGD_TID", LGD_TID);
    if (LGD_PAYTYPE.equals("SC0040")) {          // 가상계좌 건
        xpay.Set("LGD_SEQNO", "001");
    }
}

if (xpay.TX()) {
    // 통신 성공. 거래 결과는 LGD_RESPCODE로 판단합니다.
    String respCode = xpay.Response("LGD_RESPCODE", 0);
    String respMsg  = xpay.Response("LGD_RESPMSG", 0);
    String tid      = xpay.Response("LGD_TID", 0);
    if ("0000".equals(respCode)) {
        // 발급 또는 취소 성공. 결과를 DB에 저장하세요.
    } else {
        // 발급 또는 취소 실패. respMsg로 사유를 확인하세요.
    }
} else {
    // API 요청 실패. xpay.m_szResCode, xpay.m_szResMsg로 사유를 확인하세요.
}
%>
```

### 확인 포인트

- 하나의 페이지에서 `LGD_METHOD`로 발급(`AUTH`)과 취소(`CANCEL`)를 나눕니다. 발급할 때만 상점 정보(`LGD_CUSTOM_*`), 발급번호(`LGD_CASHCARDNUM`), 금액, 발급용도를 보냅니다.
- 결제수단(`LGD_PAYTYPE`)에 따라 보낼 값이 다릅니다.

| 결제수단 | 발급(`AUTH`) | 취소(`CANCEL`) |
| --- | --- | --- |
| `SC0030` 계좌이체 | `LGD_TID` | `LGD_TID` |
| `SC0040` 가상계좌 | `LGD_TID`, `LGD_SEQNO=001` | `LGD_TID`, `LGD_SEQNO=001` |
| `SC0100` 무통장입금 단독 | `LGD_PRODUCTINFO` | `LGD_TID` |

- `LGD_TID`는 이미 결제된 건의 토스페이먼츠 거래번호입니다. 결제 승인 때 받은 `LGD_PAYKEY`와 혼동하지 않습니다.
- `xpay.TX()`의 결과는 **통신 성공 여부**이고 `LGD_RESPCODE`는 **거래 결과**입니다. 통신은 성공했지만 발급이나 취소가 실패한 경우가 있으므로 두 값을 모두 확인하세요.
- 응답 전체를 순회하려면 `xpay.ResponseNameCount()`와 `xpay.ResponseName(i)`를 사용합니다.

*출처: 샘플 `TossPayments_no_session_JSP/CashReceipt.jsp`*

## 오류 처리

`LGD_RESPCODE`가 `0000`이면 성공입니다. 전체 목록은 [응답 코드](../common/codes.md)를 참고하세요.
