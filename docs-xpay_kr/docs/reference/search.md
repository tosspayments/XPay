# 거래조회

`LGD_TXNAME` **Search**

거래번호 또는 주문번호로 단건 거래를 조회합니다.

호출 순서는 [XPayClient 호출 패턴](../common/call-pattern.md)을 참고하세요.

## 거래 조회 요청 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `LGD_TXNAME` | 미정 | - | 메소드 : CardAuth |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_TID` | 미정 | 24 | TossPayments 거래번호 |
| `LGD_OID` | 필수 | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 (최소 10자 이상) |
| `LGD_PAYTYPE` | 미정 | 6 | 결제수단코드 |

## 거래 조회 응답 파라미터

| 파라미터 | 최대길이 | 설명 |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | 응답코드 '0000' 이면 성공 이외는 실패 |
| `LGD_RESPMSG` | 160 | 응답메세지 |
| `LGD_MID` | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_TID` | 24 | TossPayments 거래번호 |
| `LGD_OID` | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 |
| `LGD_PAYTYPE` | 6 | 결제수단코드 |

## 코드 예제

토스페이먼츠가 제공하는 JSP 샘플 `Search.jsp`에서 연동에 필요한 부분만 추린 코드입니다. 다른 언어의 샘플도 동일한 순서를 따릅니다.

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
xpay.Set("LGD_TXNAME", "Search");
xpay.Set("LGD_TID", LGD_TID);
xpay.Set("LGD_OID", LGD_OID);
xpay.Set("LGD_PAYTYPE", LGD_PAYTYPE);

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

*출처: 샘플 `TossPayments_Search_JSP/TossPayments_Search_JSP/Search.jsp`*

## 오류 처리

`LGD_RESPCODE`가 `0000`이면 성공입니다. 전체 목록은 [응답 코드](../common/codes.md)를 참고하세요.
