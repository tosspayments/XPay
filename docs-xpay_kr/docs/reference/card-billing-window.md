# 결제창 빌링키 발급

`LGD_TXNAME` **CardAuth**

통합결제창에서 구매자 인증을 거쳐 빌링키를 발급받습니다. PC와 모바일 모두 동일한 방식입니다.

호출 순서는 [XPayClient 호출 패턴](../common/call-pattern.md)을 참고하세요.

## 빌링인증창 호출 요청 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `CST_PLATFORM` | 미정 | - | 토스페이먼츠 서버와 통신하는 서버의 라이브/테스트 환경을 선택하는 파라미터 입니다. service (라이브 환경) 또는 test (테스트 환경) |
| `CST_MID` | 미정 | 15 | TossPayments와 계약된 상점아이디 |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_DOMAIN_URL` | 미정 | - | 모듈 연결 URL 정보 "xpayvvip" 를 고정값 으로 사용합니다. (TLS1.2로 결제창 호출) xpayvvip TLS1.2로 결제창(인증)을 호출하기 위한 필수 파라미터이므로 임의로 수정 및 삭제를 해서는 안됩니다. |
| `LGD_WINDOW_TYPE` | 미정 | - | 결제창 호출 방식을 의미하며 결제창을 호출하는 디바이스 환경에 따라 고정된 값을 사용해야 합니다. PC 일 경우 "iframe" 사용. 모바일 디바이스일 경우 "submit" 사용. |
| `LGD_RETURNURL` | 필수 | 255 | 인증결과 응답수신페이지 URL 인증페이지와 동일한 프로트콜 및 호스트이어야 함 (인증페이지와 동일 디렉토리에 위치), |
| `LGD_PAYWINDOWTYPE` | 미정 | - | 인증요청구분 PC 일 경우 "CardBillingAuth" 사용. 모바일 디바이스일 경우 "CardBillingAuth_smartphone" 사용. |
| `LGD_VERSION` | 미정 | - | 사용 모듈 정보 위 파라미터를 누락한다고 서비스 이용이 불가능한 것은 아니지만 어떤 서비스를 사용하는지 판단을 위한 것으로 해당 파라미터는 수정 및 삭제 금지 |
| `LGD_ENCODING` | 선택 | - | 결제창 호출 시 인코딩 방식 (기본값: EUC-KR) 을 설정합니다. 예) UTF-8 결제창 인증 완료 후 승인요청에 대한 서버응답의 인코딩 설정은 mall.conf 파일에서 UTF-8 사용일 경우 output_UTF8 = 1 을 사용하시면 됩니다. (EUR_KR 은 0 입니다.) 기본값 `EUC-KR` Form submit 방식으로 결제창 호출시 EUC-KR이외의 인코딩을 하는 경우만 사용 |
| `LGD_ENCODING_RETURNURL` | 선택 | - | 결제창 인증결과 수신페이지의 호출문자 인코딩방식을 LGD_RETURNURL에 전달(기본값: EUC-KR) 합니다. 기본값 `EUC-KR` UTF-8로 넘기면 UTF-8로 인코딩된 값을 LGD_RETURNURL 에 전달 |
| `LGD_BUYERSSN` | 미정 | 6 | 구매자 생년월일(또는 사업자번호) |
| `LGD_CHECKSSNYN` | 미정 | 1 | 구매자 생년월일 체크여부 체크를 원하면 Y로 설정하면 됩니다. (기본값 : N) |

## 빌링인증창 인증 응답 파라미터

| 파라미터 | 최대길이 | 설명 |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | 응답코드 '0000' 이면 성공 이외는 실패 |
| `LGD_RESPMSG` | 160 | 응답메세지 |
| `LGD_MID` | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_BILLKEY` | 128 | TossPayments에서 부여한 신용카드 빌링결제용 인증키 |
| `LGD_PAYTYPE` | 6 | 결제수단코드 |
| `LGD_PAYDATE` | 14 | 결제일시 yyyyMMddHHmmss 형식 |
| `LGD_FINANCECODE` | 10 | 결제기관코드 |
| `LGD_FINANCENAME` | 20 | 결제기관명 |
| `LGD_CARDNUM` | 20 | 신용카드번호(일반 가맹점은 *처리됨) |
| `LGD_CARDGUBUN1` | 1 | 신용카드 추가정보1 0 : 개인, 1 : 법인, 9 : 미확인 0:개인, 1:법인, 9:미확인 |
| `LGD_CARDGUBUN2` | 1 | 신용카드 추가정보2 0 : 신용, 1 : 체크, 2 : 기프트, 9 : 미확인 0:신용, 1:체크, 2:기프트, 9:미확인 |
| `LGD_CARDACQUIRER` | 2 | 카드 매입사 코드 |
| `LGD_CUSTOM_SELECTABLE_CARD_TYPES` | - | 수기(키인)결제 시 사용하는 파라미터입니다. 결제창에 노출될 카드 타입을 선택합니다. 파라미터를 전달하지 않으면 전체 노출됨 예) 개인카드 (value= PERSONAL) 예) 법인카드 (value= CORPORATE) 예) 해외카드 (value= FOREIGN) 예) 법인,개인카드 순서로 함께 노출 (value= CORPORATE, PERSONAL) |

## 결제 승인 요청 파라미터

| 파라미터 | 필수 | 최대길이 | 설명 |
| --- | --- | --- | --- |
| `LGD_TXNAME` | 미정 | - | 메소드 : CardAuth |
| `LGD_MID` | 필수 | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_OID` | 필수 | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 (최소 10자 이상) |
| `LGD_AMOUNT` | 필수 | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_PAN` | 미정 | - | 빌링키 (LGD_BILLKEY) |
| `LGD_INSTALL` | 미정 | 2 | 할부개월 (2자리) ex) 00:일시불, 03:3개월 |
| `VBV_ECI` | 미정 | 3 | 고정값 : 010 (Key-in, 빌링) |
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

## 결제 승인 응답 파라미터

| 파라미터 | 최대길이 | 설명 |
| --- | --- | --- |
| `LGD_RESPCODE` | 4 | 응답코드 '0000' 이면 성공 이외는 실패 |
| `LGD_RESPMSG` | 160 | 응답메세지 |
| `LGD_MID` | 15 | TossPayments에서 부여한 상점아이디 토스페이먼츠에서 발급한 상점아이디 |
| `LGD_OID` | 64 | 상점 주문번호(상점에서 작성한 거래번호) 영문 및 숫자로만 구성하며 주문별로 유일하게 생성 |
| `LGD_TID` | 24 | TossPayments 거래번호 |
| `LGD_AMOUNT` | 12 | 결제금액 구분자 ',' 등이 없이 숫자로만 구성 |
| `LGD_TAXFREEAMOUNT` | 9 | 총 결제금액(LGD_AMOUNT) 중 면세금액 계약 시, “부분면세” 적용하여야 사용이 가능한 파라미터 입니다. 예시 1) 구매하고자 하는 물품의 금액이 15,000원이고 면세 받고자 하는 금액이 15,000원일 경우 LGD_TAXFREEAMOUNT = 15000 예시 2) 단일주문번호로 여러 물품을 구매한 금액이 45,000원이고 일부가 면세품목(면세총액 35,000원)일 경우 LGD_TAXFREEAMOUNT = 35000 |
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

## 코드 예제

토스페이먼츠가 제공하는 JSP 샘플 `TossPayments_CardBilling_JSP`에서 빌링키 발급에 필요한 부분만 추린 코드입니다. 다른 언어의 샘플도 동일한 순서를 따릅니다.

| 순서 | 파일 | 역할 |
| --- | --- | --- |
| 1 | `CardBillingAuth_Req.jsp` | 빌링 인증창 호출 |
| 2 | `returnurl.jsp` | 인증 결과를 받아 부모 페이지의 `payment_return()` 호출 |
| 3 | `CardBillingAuth_Res.jsp` | 인증 결과와 빌링키 확인, 빌링키 저장 |
| 4 | `CardAuth.jsp` | 빌링키로 결제. [카드 빌링 결제](card-billing.md) 참고 |

### 1. 빌링 인증창 호출 (CardBillingAuth_Req.jsp) {#code-req}

```java
<%
String LGD_MID       = ("test".equals(CST_PLATFORM) ? "t" : "") + CST_MID;
String LGD_RETURNURL = "https://상점URL/returnurl.jsp";  // 현재 페이지와 같은 프로토콜, 호스트

Map payReqMap = new HashMap();
payReqMap.put("CST_PLATFORM",      CST_PLATFORM);       // test 또는 service
payReqMap.put("CST_MID",           CST_MID);
payReqMap.put("LGD_MID",           LGD_MID);
payReqMap.put("LGD_WINDOW_TYPE",   "iframe");           // 수정 불가
payReqMap.put("LGD_BUYERSSN",      LGD_BUYERSSN);       // 생년월일 6자리 또는 사업자번호 10자리
payReqMap.put("LGD_CHECKSSNYN",    LGD_CHECKSSNYN);     // Y면 인증창에서 입력한 값과 일치하는지 확인
payReqMap.put("LGD_RETURNURL",     LGD_RETURNURL);
payReqMap.put("LGD_PAYWINDOWTYPE", "CardBillingAuth");  // 수정 불가
payReqMap.put("LGD_VERSION",       "JSP_Non-ActiveX_CardBilling");  // 수정·삭제 금지
payReqMap.put("LGD_DOMAIN_URL",    "xpayvvip");         // 수정·삭제 금지

// returnurl.jsp에서 받은 인증 결과를 담을 필드
for (String k : new String[]{"LGD_RESPCODE", "LGD_RESPMSG", "LGD_BILLKEY",
        "LGD_PAYTYPE", "LGD_PAYDATE", "LGD_FINANCECODE", "LGD_FINANCENAME"}) {
    payReqMap.put(k, "");
}
%>
```

`payReqMap`의 값은 모두 `id="LGD_PAYINFO"` Form에 hidden 필드(`name`과 `id`가 같은 값)로 넣고, 결제창 스크립트로 인증창을 엽니다.

```html
<!-- 테스트 -->
<script language="javascript" src="https://pretest.tosspayments.com:9443/xpay/js/xpay_crossplatform.js" type="text/javascript"></script>
<!-- 서비스
<script language="javascript" src="https://xpayvvip.tosspayments.com/xpay/js/xpay_crossplatform.js" type="text/javascript"></script>
-->
<script type="text/javascript">
var LGD_window_type = 'iframe';

function launchCrossPlatform() {   // 인증 요청 버튼에 연결합니다. 수정 불가
    lgdwin = openXpay(document.getElementById('LGD_PAYINFO'), '<%= CST_PLATFORM %>', LGD_window_type, null, "", "");
}

function getFormObject() {         // Form 이름만 바꿀 수 있습니다.
    return document.getElementById("LGD_PAYINFO");
}

function payment_return() {        // returnurl.jsp가 호출합니다.
    var fDoc = lgdwin.contentWindow || lgdwin.contentDocument;
    if (fDoc.document.getElementById('LGD_RESPCODE').value == "0000") {
        var keys = ["LGD_RESPCODE", "LGD_RESPMSG", "LGD_BILLKEY", "LGD_PAYTYPE",
                    "LGD_PAYDATE", "LGD_FINANCECODE", "LGD_FINANCENAME"];
        for (var i = 0; i < keys.length; i++) {
            document.getElementById(keys[i]).value = fDoc.document.getElementById(keys[i]).value;
        }
        var form = document.getElementById("LGD_PAYINFO");
        form.target = "_self";
        form.action = "CardBillingAuth_Res.jsp";
        form.submit();
    } else {
        alert("LGD_RESPCODE (결과코드) : " + fDoc.document.getElementById('LGD_RESPCODE').value + "\n"
            + "LGD_RESPMSG (결과메시지) : " + fDoc.document.getElementById('LGD_RESPMSG').value);
        closeIframe();
    }
}
</script>
```

### 2. 인증 결과 수신 (returnurl.jsp) {#code-return}

인증창이 인증 결과를 `LGD_RETURNURL`로 보내면, 받은 값을 hidden 필드에 담고 부모 페이지의 `payment_return()`을 호출합니다.

```html
<body onload="parent.payment_return()">
<form method="post" name="LGD_RETURNINFO" id="LGD_RETURNINFO">
  <input type="hidden" id="LGD_RESPCODE"    name="LGD_RESPCODE"    value="<%= LGD_RESPCODE %>"/>
  <input type="hidden" id="LGD_RESPMSG"     name="LGD_RESPMSG"     value="<%= LGD_RESPMSG %>"/>
  <input type="hidden" id="LGD_BILLKEY"     name="LGD_BILLKEY"     value="<%= LGD_BILLKEY %>"/>
  <input type="hidden" id="LGD_PAYTYPE"     name="LGD_PAYTYPE"     value="<%= LGD_PAYTYPE %>"/>
  <input type="hidden" id="LGD_PAYDATE"     name="LGD_PAYDATE"     value="<%= LGD_PAYDATE %>"/>
  <input type="hidden" id="LGD_FINANCECODE" name="LGD_FINANCECODE" value="<%= LGD_FINANCECODE %>"/>
  <input type="hidden" id="LGD_FINANCENAME" name="LGD_FINANCENAME" value="<%= LGD_FINANCENAME %>"/>
</form>
</body>
```

### 3. 빌링키 확인 (CardBillingAuth_Res.jsp) {#code-res}

```java
<%
request.setCharacterEncoding("euc-kr");
String LGD_RESPCODE = request.getParameter("LGD_RESPCODE");
String LGD_RESPMSG  = request.getParameter("LGD_RESPMSG");
String LGD_BILLKEY  = request.getParameter("LGD_BILLKEY");  // 이후 결제 시 카드번호 대신 사용

if ("0000".equals(LGD_RESPCODE)) {
    // 인증 성공. LGD_BILLKEY를 구매자 정보와 함께 DB에 저장합니다.
}
%>
```

### 확인 포인트

- 이 단계는 빌링키를 발급받는 인증만 하고 결제는 하지 않습니다. 발급받은 빌링키로 결제하는 방법은 [카드 빌링 결제](card-billing.md)를 참고합니다.
- `LGD_WINDOW_TYPE`, `LGD_PAYWINDOWTYPE`, `LGD_VERSION`, `LGD_DOMAIN_URL`은 샘플 값 그대로 사용하고 바꾸지 않습니다.
- `LGD_RETURNURL`은 인증 요청 페이지와 같은 프로토콜과 호스트여야 합니다. `returnurl.jsp`가 iframe 안에서 부모 페이지의 `payment_return()`을 호출하기 때문입니다.
- 결제창 스크립트는 테스트와 서비스 주소가 다릅니다. 서비스로 전환할 때 스크립트 주소도 함께 바꿉니다.

*출처: 샘플 `TossPayments_CardBilling_JSP/CardBillingAuth_Req.jsp`, `returnurl.jsp`, `CardBillingAuth_Res.jsp`*

## 오류 처리

`LGD_RESPCODE`가 `0000`이면 성공입니다. 전체 목록은 [응답 코드](../common/codes.md)를 참고하세요.
