# 가상계좌 발급·변경

`LGD_TXNAME` **CyberAccount** · `LGD_METHOD` **ASSIGN / CHANGE**

구매자가 입금할 가상계좌를 발급하거나 발급된 계좌 정보를 변경합니다. `LGD_METHOD`가 `ASSIGN`이면 발급, `CHANGE`이면 변경입니다.

호출 순서는 [XPayClient 호출 패턴](../common/call-pattern.md)을 참고하세요.

## 가상계좌 발급 요청 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `LGD_TXNAME` | 미정 | - | 메소드 : CardAuth |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_METHOD` | 미정 | - | SEARCH : 현재 등록되어 있는 분할 매출전표 내역 조회 REGISTER : 등록 (* LGD_PRODUCTINFO, 부분취소일 경우 LGD_STEPID 필수) CANCEL : 삭제 (* 부분취소일 경우 LGD_STEPID 필수) |
| `LGD_OID` | 필수 | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 (최소 10자 이상) |
| `LGD_AMOUNT` | 필수 | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_BANKCODE` | 미정 | 3 | 입금계좌 은행코드 |
| `LGD_PRODUCTINFO` | 필수 | 128 | 구매한 상품명 |
| `LGD_BUYER` | 필수 | 10 | 구매자명 |
| `LGD_BUYERSSN` | 미정 | 6 | 구매자 생년월일(또는 사업자번호) |
| `LGD_BUYERPHONE` | 선택 | 11 | 구매자 휴대폰번호 |
| `LGD_BUYEREMAIL` | 선택 | 40 | 구매자 이메일 |
| `LGD_ACCOUNTOWNER` | 미정 | - | 입금자명 (계좌발급시 구매자명으로 대체 가능) |
| `LGD_ACCOUNTPID` | 미정 | 13 | 구매자 개인식별변호 (6자리~13자리) 고정계좌 사용시 필수 |
| `LGD_CLOSEDATE` | 선택 | 14 | 결제 가능한 마감 시간 (가상계좌는 입금 마감시간) 예) yyyyMMddHHmmss yyyyMMddHHmmss 형식 |
| `LGD_CASHCARDNUM` | 미정 | 20 | 현금영수증 발급번호 소득공제: 주민등록번호, 휴대폰번호, 현금영수증카드번호 지출증빙 : 사업자등록번호 |
| `LGD_CASHRECEIPTUSE` | 미정 | 1 | 현금영수증 발급용도 (1: 소득공제, 2: 지출증빙, 0: 미발행) |
| `LGD_TAXFREEAMOUNT` | 선택 | 9 | 총 결제금액(LGD_AMOUNT) 중 면세금액 계약 시, “부분면세” 적용하여야 사용이 가능한 파라미터 입니다. 예시 1) 구매하고자 하는 물품의 금액이 15,000원이고 면세 받고자 하는 금액이 15,000원일 경우 LGD_TAXFREEAMOUNT = 15000 예시 2) 단일주문번호로 여러 물품을 구매한 금액이 45,000원이고 일부가 면세품목(면세총액 35,000원)일 경우 LGD_TAXFREEAMOUNT = 35000 |
| `LGD_ESCROW_USEYN` | 선택 | 1 | 에스크로 적용 여부를 설정하는 파라미터 입니다. 빈값일 경우 결제창에서 구매자가 선택하게 됩니다. 예) Y : 에스크로 적용 예) N : 에스크로 미적용 (결제요청시)에스크로 관련 파라미터를 사용할 경우, 반드시 값을 설정하여 요청(Null 불가) |
| `LGD_CASNOTEURL` | 조건부 필수 | 255 | 가상계좌 결제수단의 입금/취소(은행에서 인위적인 입금취소처리 포함) 결과 수신페이지 URL 을 설정합니다. 발급된 가상계좌에 대한 입금이나 취소 이벤트를 설정한 URL 로 통보를 처리합니다. 반드시 입금, 취소 각각의 이벤트를 둘다 처리를 해주셔야 합니다. 1) 구매자가 "입금" 을 하거나 (입금 이벤트) 2) 혹은 입금 이후 은행에서 은행의 사유로 "입금취소" (취소 이벤트) 가 발생하기도 합니다. 이 때 토스페이먼츠는 셋팅된 URL 로 노티를 드립니다. 입금/취소 에 대한 이벤트 (DB 처리 등등) 처리 후 응답값에 OK 를 리턴하면 토스페이먼츠는 통보에 대한 수신을 정상적으로 처리한 것으로 판단 합니다. ※표준포트(http:80, https:443) 이외의 포트로 응답결과를 수신할 수 없음 가상계좌  할당/입금/취소 결과수신 및 결과처리페이지 (DB 처리), 표준포트(http:80, https:443) 이외의 포트로 응답결과를 수신할 수 없음 |

## 가상계좌 변경 요청 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `LGD_TXNAME` | 미정 | - | 메소드 : CardAuth |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_METHOD` | 미정 | - | SEARCH : 현재 등록되어 있는 분할 매출전표 내역 조회 REGISTER : 등록 (* LGD_PRODUCTINFO, 부분취소일 경우 LGD_STEPID 필수) CANCEL : 삭제 (* 부분취소일 경우 LGD_STEPID 필수) |
| `LGD_OID` | 필수 | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 (최소 10자 이상) |
| `LGD_AMOUNT` | 필수 | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_PRODUCTINFO` | 필수 | 128 | 구매한 상품명 |
| `LGD_BUYER` | 필수 | 10 | 구매자명 |
| `LGD_BUYERPHONE` | 선택 | 11 | 구매자 휴대폰번호 |
| `LGD_BUYEREMAIL` | 선택 | 40 | 구매자 이메일 |
| `LGD_ACCOUNTPID` | 미정 | 13 | 구매자 개인식별변호 (6자리~13자리) 고정계좌 사용시 필수 |
| `LGD_CLOSEDATE` | 선택 | 14 | 결제 가능한 마감 시간 (가상계좌는 입금 마감시간) 예) yyyyMMddHHmmss yyyyMMddHHmmss 형식 |

## 가상계좌 발급/변경 응답 파라미터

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
| `LGD_CASHRECEIPTNUM` | 9 | 현금영수증 승인번호 |
| `LGD_CASHRECEIPTSELFYN` | 1 | 현금영수증자진발급제유무 Y: 자진발급제 적용, 그외 : 미적용 Y': 자진발급 |
| `LGD_CASHRECEIPTKIND` | 4 | 현금영수증 종류 0: 소득공제용, 1: 지출증빙용 0':소득공제, '1':지출증빙 |
| `LGD_ACCOUNTNUM` | 15 | 발급된 가상계좌 번호 |
| `LGD_CASTAMOUNT` | 12 | 입금누적금액 : 0 으로 고정 |
| `LGD_CASCAMOUNT` | 12 | 현입금금액 : 0 으로 고정 |
| `LGD_CASFLAG` | 10 | 거래종류 R:할당 으로 고정 |
| `LGD_CASSEQNO` | 6 | 가상계좌 일련번호 : 000 으로 고정 |
| `LGD_PAYER` | - | 통합결제창에서 구매자가 입력한 가상계좌 입금자명 |
| `LGD_SAOWNER` | - | 발급받은 가상계좌로 입금할 때 노출되는 계좌주명 (디폴트는 상점명으로 표기됨) 상점명이 디폴트로 리턴 |

## 코드 예제

토스페이먼츠가 제공하는 JSP 샘플 `CyberAccount.jsp`에서 연동에 필요한 부분만 추린 코드입니다. 다른 언어의 샘플도 동일한 순서를 따릅니다.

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

*출처: 샘플 `TossPayments_CyberAccount_JSP/TossPayments_CyberAccount_JSP/CyberAccount.jsp`*

## 오류 처리

`LGD_RESPCODE`가 `0000`이면 성공입니다. 전체 목록은 [응답 코드](../common/codes.md)를 참고하세요.
