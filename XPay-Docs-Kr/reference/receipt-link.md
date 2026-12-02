# 매출전표·현금영수증 출력 (옵션)

`LGD_TXNAME` 미사용 · `receipt_link.js`

결제가 끝난 거래의 매출전표나 현금영수증을 고객에게 보여주는 옵션입니다. XPayClient로 요청하지 않고, 토스페이먼츠가 제공하는 `receipt_link.js`를 페이지에 추가한 뒤 출력 함수를 호출합니다.

## 출력 대상

| 영수증 | 대상 거래 | 호출 함수 |
| --- | --- | --- |
| 매출전표 | 신용·체크카드 결제, 카드로 결제한 간편결제 | `showReceiptByTID` |
| 현금영수증 | 계좌이체, 가상계좌 등 현금성 결제 중 현금영수증 발급을 요청했거나 자진발급된 건 | `showCashReceipts` |

> 테스트 환경에서는 매출전표와 현금영수증을 제공하지 않습니다. 라이브 환경의 거래로 확인합니다.

## 스크립트 추가

영수증을 출력할 페이지에 `receipt_link.js`를 추가합니다. 매출전표와 현금영수증 모두 같은 스크립트를 사용합니다.

```html
<script src="https://pgweb.tosspayments.com/WEB_SERVER/js/receipt_link.js"></script>
```

## 매출전표

필요한 위치에서 `showReceiptByTID`를 호출합니다.

```html
<a href="javascript:showReceiptByTID('LGD_MID', 'LGD_TID', 'authdata')">영수증 출력</a>
```

| 파라미터 | 필수 | 설명 |
| --- | --- | --- |
| `LGD_MID` | 필수 | 상점아이디 |
| `LGD_TID` | 필수 | 토스페이먼츠 거래번호 |
| `authdata` | 필수 | 권한이 있는 사용자의 요청인지 검증하는 값. [authdata 생성](#authdata-생성) 참고 |

### authdata 생성

아래 값을 순서대로 이어붙인 문자열을 MD5로 해싱합니다.

| 순서 | 파라미터 | 설명 |
| --- | --- | --- |
| 1 | `LGD_MID` | 상점아이디 |
| 2 | `LGD_TID` | 토스페이먼츠 거래번호 |
| 3 | `LGD_MERTKEY` | 상점키 |

```text
authdata = MD5( LGD_MID + LGD_TID + LGD_MERTKEY )
```

결제 요청 해쉬와 규칙이 다릅니다. 결제 요청 해쉬는 [해쉬데이터 생성](../common/hashdata.md)을 참고합니다.

> 상점키는 서버에서만 사용합니다. authdata는 반드시 서버에서 생성하고, 페이지에는 해싱한 결과만 출력합니다.

## 현금영수증

필요한 위치에서 `showCashReceipts`를 호출합니다.

```html
<a href="javascript:showCashReceipts('LGD_MID', 'LGD_OID', 'seqno', '거래종류', 'service_type')">현금영수증 출력</a>
```

| 파라미터 | 필수 | 설명 |
| --- | --- | --- |
| `LGD_MID` | 필수 | 상점아이디 |
| `LGD_OID` | 필수 | 상점 주문번호 |
| `seqno` | 조건부 필수 | 입금순서. 3자리로 보냅니다. (예: `001`) 가상계좌는 필수입니다. |
| 거래종류 | 필수 | `BANK` : 계좌이체, `CAS` : 가상계좌, `CR` : 무통장입금 등록건 |
| `service_type` | 필수 | `service` : 서비스 거래, `test` : 테스트 거래 |

## 코드 예제

JSP로 매출전표와 현금영수증 출력 링크를 만드는 코드입니다. `LGD_MID`, `LGD_TID`, `LGD_OID`에는 결제 결과로 받은 값을 넣습니다.

```java
<%@ page import="java.security.MessageDigest" %>
<%
String LGD_MID     = "상점아이디";
String LGD_TID     = "거래번호";
String LGD_OID     = "주문번호";
String LGD_MERTKEY = "상점키";    // mall.conf의 mertkey와 같은 값. 서버에서만 사용합니다.

// authdata = MD5( LGD_MID + LGD_TID + LGD_MERTKEY )
MessageDigest md = MessageDigest.getInstance("MD5");
byte[] digest = md.digest((LGD_MID + LGD_TID + LGD_MERTKEY).getBytes("UTF-8"));
StringBuilder authdata = new StringBuilder();
for (byte b : digest) {
    authdata.append(String.format("%02x", b));
}
%>
<script src="https://pgweb.tosspayments.com/WEB_SERVER/js/receipt_link.js"></script>

<!-- 매출전표 -->
<a href="javascript:showReceiptByTID('<%=LGD_MID%>', '<%=LGD_TID%>', '<%=authdata%>')">영수증 출력</a>

<!-- 현금영수증 (가상계좌) -->
<a href="javascript:showCashReceipts('<%=LGD_MID%>', '<%=LGD_OID%>', '001', 'CAS', 'service')">현금영수증 출력</a>
```

## 확인 포인트

- 영수증 출력은 `LGD_TXNAME`이 따로 없는 옵션입니다. XPayClient를 호출하지 않고, 브라우저에서 `receipt_link.js`의 함수를 호출합니다.
- 매출전표는 `LGD_TID`로, 현금영수증은 `LGD_OID`로 거래를 찾습니다. 결제 결과를 저장할 때 두 값을 함께 저장합니다.
- 가상계좌 현금영수증은 `seqno`를 빠뜨리면 어느 입금 건의 영수증인지 알 수 없습니다.
- 테스트 환경에서는 영수증이 출력되지 않습니다. 라이브 거래로 확인합니다.
