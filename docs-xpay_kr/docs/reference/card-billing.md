# 카드 빌링 결제

`LGD_TXNAME` **CardAuth**

발급된 `LGD_BILLKEY`로 결제를 요청하는 자동결제 방식입니다. 비인증 결제와 `LGD_TXNAME`이 같지만 카드번호 대신 빌링키를 사용합니다.

호출 순서는 [XPayClient 호출 패턴](../common/call-pattern.md)을 참고하세요.

## 카드빌링키 발급 요청 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `LGD_TXNAME` | 미정 | - | 메소드 : CardAuth |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_OID` | 필수 | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 (최소 10자 이상) |
| `LGD_AMOUNT` | 필수 | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_PAN` | 미정 | - | 빌링키 (LGD_BILLKEY) |
| `LGD_INSTALL` | 미정 | 2 | 할부개월 (2자리) ex) 00:일시불, 03:3개월 |
| `LGD_EXPYEAR` | 미정 | 2 | 유효기간(년) (YY:2자리) |
| `LGD_EXPMON` | 미정 | 2 | 유효기간(월) (MM:2자리) |
| `LGD_PIN` | 미정 | 2 | 카드비밀번호 앞2자리 |
| `LGD_PRIVATENO` | 미정 | 10 | 구매자 생년월일 6자리 (YYMMDD) or 사업자번호 10자리 |
| `VBV_ECI` | 미정 | 3 | 고정값 : 010 (Key-in, 빌링) |

## 카드빌링키 발급 응답 파라미터

| 파라미터 | 최대길이 | 설명 |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | 응답코드 '0000' 이면 성공 이외는 실패 |
| `LGD_RESPMSG` | 160 | 응답메세지 |
| `LGD_MID` | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_OID` | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 |
| `LGD_TID` | 24 | TossPayments 거래번호 |
| `LGD_AMOUNT` | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_BILLKEY` | 128 | TossPayments에서 부여한 신용카드 빌링결제용 인증키 |

## 빌링키로 최종결제 요청 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `LGD_TXNAME` | 미정 | - | 메소드 : CardAuth |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_OID` | 필수 | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 (최소 10자 이상) |
| `LGD_AMOUNT` | 필수 | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_PAN` | 미정 | - | 빌링키 (LGD_BILLKEY) |
| `LGD_INSTALL` | 미정 | 2 | 할부개월 (2자리) ex) 00:일시불, 03:3개월 |
| `VBV_ECI` | 미정 | 3 | 고정값 : 010 (Key-in, 빌링) |
| `LGD_TAXFREEAMOUNT` | 선택 | 9 | 총 결제금액(LGD_AMOUNT) 중 면세금액 계약 시, “부분면세” 적용하여야 사용이 가능한 파라미터 입니다. 예시 1) 구매하고자 하는 물품의 금액이 15,000원이고 면세 받고자 하는 금액이 15,000원일 경우 LGD_TAXFREEAMOUNT = 15000 예시 2) 단일주문번호로 여러 물품을 구매한 금액이 45,000원이고 일부가 면세품목(면세총액 35,000원)일 경우 LGD_TAXFREEAMOUNT = 35000 |
| `LGD_BUYER` | 필수 | 10 | 구매자명 |
| `LGD_BUYERID` | 선택 | 15 | 구매자 아이디 |
| `LGD_BUYERPHONE` | 선택 | 11 | 구매자 휴대폰번호 |
| `LGD_BUYEREMAIL` | 선택 | 40 | 구매자 이메일 |
| `LGD_BUYERADDRESS` | 선택 | 128 | 구매자주소 |
| `LGD_BUYERSSN` | 미정 | 6 | 구매자 생년월일(또는 사업자번호) |
| `LGD_RECEIVER` | 선택 | 10 | 수취인 |
| `LGD_RECEIVERPHONE` | 선택 | 15 | 수취인전화번호 |
| `LGD_DELIVERYINFO` | 선택 | 128 | 배송정보 |
| `LGD_PRODUCTCODE` | 선택 | 40 | 상품코드 |
| `LGD_PRODUCTINFO` | 필수 | 128 | 구매한 상품명 |

## 빌링키로 최종결제 응답 파라미터

| 파라미터 | 최대길이 | 설명 |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | 응답코드 '0000' 이면 성공 이외는 실패 |
| `LGD_RESPMSG` | 160 | 응답메세지 |
| `LGD_MID` | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_OID` | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 |
| `LGD_TID` | 24 | TossPayments 거래번호 |
| `LGD_AMOUNT` | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `TAXFREEAMOUNT` | - | 면세금액 |
| `LGD_PAYTYPE` | 6 | 결제수단코드 |
| `LGD_FINANCECODE` | 10 | 결제기관코드 |
| `LGD_FINANCENAME` | 20 | 결제기관명 |
| `LGD_PAYDATE` | 14 | 결제일시 yyyyMMddHHmmss 형식 |
| `LGD_HASHDATA` | - | 해쉬데이타 주문정보 위변조 방지용 |
| `LGD_ESCROWYN` | 1 | 최종 에스크로 적용 여부 Y : 에스크로 적용, N : 에스크로 미적용 |
| `LGD_BUYER` | 10 | 구매자명 |
| `LGD_BUYERID` | 15 | 구매자 아이디 |
| `LGD_BUYERPHONE` | 11 | 구매자 휴대폰번호 |
| `LGD_BUYEREMAIL` | 40 | 구매자 이메일 |
| `LGD_BUYERADDRESS` | 128 | 구매자주소 |
| `LGD_BUYERSSN` | 6 | 구매자 생년월일(또는 사업자번호) |
| `LGD_PRODUCTINFO` | 128 | 구매한 상품명 |
| `LGD_PRODUCTCODE` | 40 | 상품코드 |
| `LGD_RECEIVER` | 10 | 수취인 |
| `LGD_RECEIVERPHONE` | 15 | 수취인전화번호 |
| `LGD_TIMESTAMP` | 14 | 타임스탬프 |
| `LGD_CARDACQUIRER` | 2 | 카드 매입사 코드 |
| `LGD_CARDGUBUN1` | 1 | 신용카드 추가정보1 0 : 개인, 1 : 법인, 9 : 미확인 0:개인, 1:법인, 9:미확인 |
| `LGD_CARDGUBUN2` | 1 | 신용카드 추가정보2 0 : 신용, 1 : 체크, 2 : 기프트, 9 : 미확인 0:신용, 1:체크, 2:기프트, 9:미확인 |
| `LGD_CARDNOINTEREST_YN` | - | 카드사부담 무이자 적용 여부 응답 파라미터 1 : 카드사무이자할부, 0 : 일반할부 |
| `LGD_CARDNOINTYN` | 1 | 상점부담 무이자 적용 여부 응답 파라미터 1 : 상점무이자할부, 0 : 일반할부 0:일반할부,  1:무이자할부 |
| `LGD_DCNO` | - | 즉시할인 적용된 거래 여부 확인 "DC" : 즉시할인적용 |
| `LGD_DISCOUNTUSEAMOUNT` | 10 | 즉시할인 적용 금액 즉시할인된 금액 |
| `LGD_DISCOUNTUSEYN` | - | 즉시할인 적용 유무 1 : 즉시할인적용, 0 : 미적용 즉시할인여부 0:할인안됨, 1:할인됨 |
| `LGD_PCANCELFLAG` | - | 부분취소가능여부 1: 부분취소가능, 0 : 부분취소불가 0: 부분취소불가능,  1: 부분취소가능 |
| `LGD_PCANCELSTR` | - | 부분취소불가시 응답메시지(부분취소 가능시 0) 부분취소가능시는 "0" 으로 리턴 |
| `LGD_CARDNUM` | 20 | 신용카드번호(일반 가맹점은 *처리됨) |
| `LGD_CARDINSTALLMONTH` | 2 | 신용카드할부개월 포인트 결제시 할부개월 +60으로 리턴됨 현대 포인트 결제시 할부개월 +80으로 리턴됨 save 포인트 : 할부개월 + 40 포인트 결제 : 할부개월 + 60  현대카드 포인트 : 할부개월 + 80 |
| `LGD_FINANCEAUTHNUM` | 20 | 결제기관승인번호 |
| `LGD_BILLKEY` | 128 | TossPayments에서 부여한 신용카드 빌링결제용 인증키 |

## 코드 예제

토스페이먼츠가 제공하는 JSP 샘플 `CardAuth.jsp`에서 빌링키 결제에 필요한 부분만 추린 코드입니다. 다른 언어의 샘플도 동일한 순서를 따릅니다.

```java
<%@ page import="lgdacom.XPayClient.XPayClient" %>
<%
String configPath = "C:/lgdacom";  // 웹에서 접근할 수 없는 경로에 둡니다.

XPayClient xpay = new XPayClient();
if (!xpay.Init(configPath, CST_PLATFORM)) {
    // 초기화 실패. lgdacom.conf, mall.conf 설치 상태와 mall.conf의 "MID = mertkey" 등록을 확인하세요.
    return;
}

xpay.Init_TX(LGD_MID);
xpay.Set("LGD_TXNAME", "CardAuth");
xpay.Set("LGD_OID", LGD_OID);
xpay.Set("LGD_AMOUNT", LGD_AMOUNT);
xpay.Set("LGD_PAN", LGD_BILLKEY);                // 카드번호 대신 발급받은 빌링키
xpay.Set("LGD_INSTALL", LGD_INSTALL);            // 할부개월수 (일시불: 00)
xpay.Set("VBV_ECI", "010");
xpay.Set("LGD_BUYERPHONE", LGD_BUYERPHONE);
xpay.Set("LGD_BUYER", LGD_BUYER);
xpay.Set("LGD_BUYERID", LGD_BUYERID);
xpay.Set("LGD_BUYERIP", request.getRemoteAddr());
xpay.Set("LGD_PRODUCTINFO", LGD_PRODUCTINFO);

if (xpay.TX()) {
    if ("0000".equals(xpay.m_szResCode)) {
        // 결제 성공. 결과를 DB에 저장합니다.
        boolean isDBOK = true;  // DB 처리에 실패하면 false
        if (!isDBOK) {
            xpay.Rollback("상점 DB처리 실패로 인하여 Rollback 처리 [TID:" + xpay.Response("LGD_TID", 0)
                + ",MID:" + xpay.Response("LGD_MID", 0) + ",OID:" + xpay.Response("LGD_OID", 0) + "]");
        }
    } else {
        // 결제 실패. 실패 결과를 DB에 저장합니다.
    }
} else {
    // API 요청 실패. xpay.m_szResCode, xpay.m_szResMsg로 사유를 확인하고 실패 결과를 DB에 저장합니다.
}
%>
```

### 확인 포인트

- 빌링키 결제는 [카드 비인증 결제](card-keyin.md)와 같은 `CardAuth` 거래입니다. `LGD_PAN`에 카드번호 대신 발급받은 `LGD_BILLKEY`를 넣는다는 점만 다릅니다.
- 샘플 `CardAuth.jsp`는 비인증 결제와 같은 파일이라 Key-in용 유효기간·비밀번호·생년월일 처리가 들어 있습니다. 빌링키 결제에서는 이 값을 보내지 않으므로 위 코드에서는 뺐습니다.
- `xpay.TX()`가 `true`면 통신에 성공한 것이고, 결제 성공 여부는 `xpay.m_szResCode`가 `0000`인지로 판단합니다.
- 결제는 성공했지만 상점 DB 저장에 실패했다면 `xpay.Rollback()`으로 자동취소합니다. 이 처리를 빠뜨리면 구매자는 결제됐는데 주문이 없는 상태가 됩니다.
- 빌링키를 결제창에서 발급받는 방법은 [결제창 빌링키 발급](card-billing-window.md)을 참고합니다.

*출처: 샘플 `TossPayments_CardBilling_JSP/CardAuth.jsp`*

## 오류 처리

`LGD_RESPCODE`가 `0000`이면 성공입니다. 전체 목록은 [응답 코드](../common/codes.md)를 참고하세요.
