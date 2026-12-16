# 휴대폰 빌링 결제

`LGD_TXNAME` **Mobile**

휴대폰 결제를 자동결제로 사용합니다.

호출 순서는 [XPayClient 호출 패턴](../common/call-pattern.md)을 참고하세요.

## 휴대폰빌링키 발급 인증 요청 (STEP1) 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `LGD_TXNAME` | 미정 | - | 메소드 : CardAuth |
| `LGD_STEP` | 미정 | - | STEP1 (고정값) |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_OID` | 필수 | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 (최소 10자 이상) |
| `LGD_AMOUNT` | 필수 | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_MOBILECOM` | 미정 | 1 | 이동통신사 구분 (1:SKT / 2:KT / 3:LGU) |
| `LGD_MOBILENUM` | 미정 | 15 | 결제할 휴대폰번호 |
| `LGD_MOBILESSN` | 미정 | 7 | 주민번호 앞 7자리 |
| `LGD_PRODUCTINFO` | 필수 | 128 | 구매한 상품명 |
| `LGD_BUYER` | 필수 | 10 | 구매자명 |

## 휴대폰빌링키 발급 인증 응답 (STEP1) 파라미터

| 파라미터 | 최대길이 | 설명 |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | 응답코드 '0000' 이면 성공 이외는 실패 |
| `LGD_RESPMSG` | 160 | 응답메세지 |
| `LGD_MID` | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_TID` | 24 | TossPayments 거래번호 |
| `LGD_AMOUNT` | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_PAYTYPE` | 6 | 결제수단코드 |
| `LGD_MOBILECOM` | 1 | 이동통신사 구분 (1:SKT / 2:KT / 3:LGU) |

## 휴대폰 결제 및 빌링키 발급 요청 (STEP2) 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `LGD_TXNAME` | 미정 | - | 메소드 : CardAuth |
| `LGD_STEP` | 미정 | - | STEP1 (고정값) |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_TID` | 미정 | 24 | TossPayments 거래번호 |
| `LGD_AUTHNUMBER` | 미정 | 6 | 인증번호 6자리. STEP1 인증 성공 후 SMS로 수신한 인증번호를 입력 |
| `LGD_AMOUNT` | 필수 | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_MOBILECOM` | 미정 | 1 | 이동통신사 구분 (1:SKT / 2:KT / 3:LGU) |
| `LGD_MOBILENUM` | 미정 | 15 | 결제할 휴대폰번호 |
| `LGD_MOBILESSN` | 미정 | 7 | 주민번호 앞 7자리 |
| `LGD_PRODUCTINFO` | 필수 | 128 | 구매한 상품명 |
| `LGD_BUYER` | 필수 | 10 | 구매자명 |

## 휴대폰 결제 및 빌링키 발급 응답 (STEP2) 파라미터

| 파라미터 | 최대길이 | 설명 |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | 응답코드 '0000' 이면 성공 이외는 실패 |
| `LGD_RESPMSG` | 160 | 응답메세지 |
| `LGD_MID` | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_OID` | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 |
| `LGD_TID` | 24 | TossPayments 거래번호 |
| `LGD_AMOUNT` | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_PAYDATE` | 14 | 결제일시 yyyyMMddHHmmss 형식 |
| `LGD_PAYTYPE` | 6 | 결제수단코드 |
| `LGD_FINANCECODE` | 10 | 결제기관코드 |
| `LGD_FINANCENAME` | 20 | 결제기관명 |
| `LGD_BILLKEY` | 128 | TossPayments에서 부여한 신용카드 빌링결제용 인증키 |

## 휴대폰빌링키 결제 요청 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `LGD_TXNAME` | 미정 | - | 메소드 : CardAuth |
| `LGD_AUTHMODE` | 미정 | - | BILLING (고정값) |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_OID` | 필수 | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 (최소 10자 이상) |
| `LGD_AMOUNT` | 필수 | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_MOBILECOM` | 미정 | 1 | 이동통신사 구분 (1:SKT / 2:KT / 3:LGU) |
| `LGD_MOBILENUM` | 미정 | 15 | 결제할 휴대폰번호 |
| `LGD_MOBILESSN` | 미정 | 7 | 주민번호 앞 7자리 |
| `LGD_BILLKEY` | 미정 | 128 | TossPayments에서 부여한 신용카드 빌링결제용 인증키 |
| `LGD_PRODUCTINFO` | 필수 | 128 | 구매한 상품명 |
| `LGD_BUYER` | 필수 | 10 | 구매자명 |

## 휴대폰빌링키 결제 응답 파라미터

| 파라미터 | 최대길이 | 설명 |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | 응답코드 '0000' 이면 성공 이외는 실패 |
| `LGD_RESPMSG` | 160 | 응답메세지 |
| `LGD_MID` | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_OID` | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 |
| `LGD_TID` | 24 | TossPayments 거래번호 |
| `LGD_AMOUNT` | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_PAYDATE` | 14 | 결제일시 yyyyMMddHHmmss 형식 |
| `LGD_PAYTYPE` | 6 | 결제수단코드 |
| `LGD_FINANCECODE` | 10 | 결제기관코드 |
| `LGD_FINANCENAME` | 20 | 결제기관명 |
| `LGD_BILLKEY` | 128 | TossPayments에서 부여한 신용카드 빌링결제용 인증키 |

## 코드 예제

토스페이먼츠가 제공하는 JSP 샘플 `MobileBilling.jsp`에서 연동에 필요한 부분만 추린 코드입니다. 다른 언어의 샘플도 동일한 순서를 따릅니다.

```java
<%@ page import="lgdacom.XPayClient.XPayClient" %>
<%
String configPath = "C:/lgdacom";

XPayClient xpay = new XPayClient();
if (!xpay.Init(configPath, CST_PLATFORM)) {
    // 환경파일 로드 실패. lgdacom.conf, mall.conf 설치 상태를 확인하세요.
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
            // 성공. 거래 결과를 DB에 저장하세요.
            boolean isDBOK = true;
            if (!isDBOK) {
                xpay.Rollback("상점 DB 처리 실패로 인한 Rollback [TID:" + tid + "]");
            }
        }
    }
}
%>
```

### 확인 포인트

- `xpay.m_szResCode`는 **통신 응답코드**이고 `LGD_RESPCODE`는 **거래 응답코드**입니다. 둘 다 `0000`이어야 결제 성공입니다. 통신은 성공했지만 거래가 실패한 경우가 있으므로 반드시 두 값을 모두 확인하세요.
- `xpay.Response(파라미터명, 0)`으로 응답값을 꺼냅니다. 두 번째 인자는 인덱스이며 같은 이름의 응답이 여러 개인 경우에만 0이 아닌 값을 사용합니다.
- 승인은 성공했지만 상점 DB 저장에 실패했다면 `xpay.Rollback()`으로 자동취소하세요. 이 처리를 빠뜨리면 고객은 결제됐는데 주문이 없는 상태가 됩니다.
- 응답 전체를 순회하려면 `xpay.ResponseNameCount()`와 `xpay.ResponseName(i)`를 사용합니다.

*출처: 샘플 `TossPayments_MobileBilling_JSP/TossPayments_MobileBilling_JSP/MobileBilling.jsp`*

## 오류 처리

`LGD_RESPCODE`가 `0000`이면 성공입니다. 전체 목록은 [응답 코드](../common/codes.md)를 참고하세요.
