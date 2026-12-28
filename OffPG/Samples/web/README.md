# TossPGPOS 연동 샘플 (웹 (Ajax))

토스페이먼츠 POS Agent(TossPGPOS)와 연동하는 웹 (Ajax) 샘플입니다. **Windows에서만** 실행됩니다.

## 받기

- [tosspgpos-web.zip](https://github.com/tosspayments/XPay/raw/main/OffPG/Samples/web/tosspgpos-web.zip)

## 포함 기능

신용카드 승인·취소, 현금영수증 발급·취소

## 실행 전 준비

1. 매장 PC에 POS Agent를 설치하고 환경설정 → 상점 등록·KEY 다운로드 → 무결성 검사를 마칩니다. ([POS Agent 설치 및 설정](https://tosspayments.github.io/XPay/XPay-Docs-Kr/offline/install.html))
2. POS Agent가 실행 중이고 IC 리더기가 연결되어 있어야 합니다.
3. Chrome 등 브라우저에서 `card-approval.html` 파일을 엽니다.

## 참고

브라우저에서 `http://127.0.0.1:10002`(POS Agent 웹 통신 모듈)로 요청합니다. 요청 값은 URL 인코딩하지 않고 그대로 보내므로 값에 `&`, `=`를 쓰지 마세요. 요청 직전 `alert`로 요청 본문을 보여 줍니다(확인용). `cash-receipt.html`은 발급 용도(`LGD_CASHRECEIPTUSE`) 기본값을 `1`(소득공제)로 넣었습니다.

샘플의 주문번호, 금액, 구매자 정보는 예시 값입니다. 실제 연동에서는 상점 ID(`LGD_MID`)와 주문번호를 상점 값으로 바꿔주세요.

## 파일

```text
tosspgpos-web/TossPGPOS.js
tosspgpos-web/card-approval.html
tosspgpos-web/card-cancel.html
tosspgpos-web/cash-receipt-cancel.html
tosspgpos-web/cash-receipt.html
```

자세한 내용은 [오프라인 결제 문서](https://tosspayments.github.io/XPay/XPay-Docs-Kr/offline/overview.html)를 참고하세요.
