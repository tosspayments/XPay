# TossPGPOS 연동 샘플 (Visual Basic 6)

토스페이먼츠 POS Agent(TossPGPOS)와 연동하는 Visual Basic 6 샘플입니다. **Windows에서만** 실행됩니다.

## 받기

- [tosspgpos-vb6.zip](https://github.com/tosspayments/XPay/raw/main/OffPG/Samples/vb6/tosspgpos-vb6.zip)

## 포함 기능

신용카드 승인, 현금영수증 발급

## 실행 전 준비

1. 매장 PC에 POS Agent를 설치하고 환경설정 → 상점 등록·KEY 다운로드 → 무결성 검사를 마칩니다. ([POS Agent 설치 및 설정](https://tosspayments.github.io/XPay/XPay-Docs-Kr/offline/install.html))
2. POS Agent가 실행 중이고 IC 리더기가 연결되어 있어야 합니다.
3. Visual Basic 6.0에서 `Project1.vbp` 파일을 엽니다.

## 참고

`Form1.frm`의 `Declare` 경로가 `C:\TossPGPos\TossPGPOSClient.dll`입니다. 소스 파일은 CP949(ANSI)로 저장되어 있습니다.

샘플의 주문번호, 금액, 구매자 정보는 예시 값입니다. 실제 연동에서는 상점 ID(`LGD_MID`)와 주문번호를 상점 값으로 바꿔주세요.

## 파일

```text
tosspgpos-vb6/Form1.frm
tosspgpos-vb6/Project1.vbp
```

자세한 내용은 [오프라인 결제 문서](https://tosspayments.github.io/XPay/XPay-Docs-Kr/offline/overview.html)를 참고하세요.
