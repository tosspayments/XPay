# 오프라인 결제 (TossPGPOS)

토스페이먼츠 POS Agent(TossPGPOS)로 매장의 카드 단말기 결제를 연동하는 설치 파일과 샘플입니다. **Windows에서만** 동작합니다.

- 연동 가이드 : [오프라인 결제 개요](https://tosspayments.github.io/XPay/XPay-Docs-Kr/offline/overview.html)

## 구성

```text
OffPG/
├── Agent/                     # POS Agent 설치 파일 (분할 압축)
│   ├── TossPGPOSInstall(1.1.1.0)_ON.zip, .z01 ~ .z05   # 일반(오픈망)
│   └── TossPGPOSInstall(1.1.1.0)_CN.zip, .z01 ~ .z05   # 폐쇄망
└── Samples/<언어>/            # POS 연동 샘플
    ├── README.md
    └── tosspgpos-<언어>.zip
```

설치 파일은 같은 구분의 `.zip`, `.z01` ~ `.z05` 6개를 모두 받은 뒤 `.zip`을 분할 압축을 지원하는 프로그램(반디집, 7-Zip 등)으로 풀어주세요. 일반(오픈망)과 폐쇄망 버전을 바꿔 설치하면 오류가 발생합니다.

## 샘플

| 언어 | 폴더 | 포함 기능 | 샘플 패키지 |
|---|---|---|---|
| Visual C# (WinForms) | `csharp` | 신용카드 승인 | [tosspgpos-csharp.zip](https://github.com/tosspayments/XPay/raw/main/OffPG/Samples/csharp/tosspgpos-csharp.zip) |
| Visual Basic 6 | `vb6` | 신용카드 승인, 현금영수증 발급 | [tosspgpos-vb6.zip](https://github.com/tosspayments/XPay/raw/main/OffPG/Samples/vb6/tosspgpos-vb6.zip) |
| Delphi | `delphi` | 신용카드 승인 | [tosspgpos-delphi.zip](https://github.com/tosspayments/XPay/raw/main/OffPG/Samples/delphi/tosspgpos-delphi.zip) |
| Visual C++ (MFC) | `mfc` | 신용카드 승인·취소, 현금영수증 발급·취소 | [tosspgpos-mfc.zip](https://github.com/tosspayments/XPay/raw/main/OffPG/Samples/mfc/tosspgpos-mfc.zip) |
| 웹 (Ajax) | `web` | 신용카드 승인·취소, 현금영수증 발급·취소 | [tosspgpos-web.zip](https://github.com/tosspayments/XPay/raw/main/OffPG/Samples/web/tosspgpos-web.zip) |

샘플에는 상점 ID, Mert Key 같은 상점 정보가 들어 있지 않습니다. 상점 정보는 POS Agent의 상점 등록 화면에 입력합니다.
