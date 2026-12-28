# TossPGPOS 연동 샘플 (Visual C++ (MFC))

토스페이먼츠 POS Agent(TossPGPOS)와 연동하는 Visual C++ (MFC) 샘플입니다. **Windows에서만** 실행됩니다.

## 받기

- [tosspgpos-mfc.zip](https://github.com/tosspayments/XPay/raw/main/OffPG/Samples/mfc/tosspgpos-mfc.zip)

## 포함 기능

신용카드 승인·취소, 현금영수증 발급·취소

## 실행 전 준비

1. 매장 PC에 POS Agent를 설치하고 환경설정 → 상점 등록·KEY 다운로드 → 무결성 검사를 마칩니다. ([POS Agent 설치 및 설정](https://tosspayments.github.io/XPay/XPay-Docs-Kr/offline/install.html))
2. POS Agent가 실행 중이고 IC 리더기가 연결되어 있어야 합니다.
3. Visual Studio (MFC)에서 `TossPGPOSSend.sln` 파일을 엽니다.

## 참고

`LoadLibrary`로 DLL을 불러옵니다. 승인은 `c:\TossPGPos\TossPGPOSClient.dll`, 취소·현금영수증은 실행 폴더의 `TossPGPOSClient.dll`을 불러오므로 Release 빌드는 `C:\TossPGPos`에서 실행하거나 경로를 맞춰주세요. Debug 빌드의 DLL 경로는 개발용이므로 바꿔서 사용하세요.

샘플의 주문번호, 금액, 구매자 정보는 예시 값입니다. 실제 연동에서는 상점 ID(`LGD_MID`)와 주문번호를 상점 값으로 바꿔주세요.

## 파일

```text
tosspgpos-mfc/ReadMe.txt
tosspgpos-mfc/StdAfx.cpp
tosspgpos-mfc/StdAfx.h
tosspgpos-mfc/TossPGPOSClient.h
tosspgpos-mfc/TossPGPOSSend.cpp
tosspgpos-mfc/TossPGPOSSend.h
tosspgpos-mfc/TossPGPOSSend.rc
tosspgpos-mfc/TossPGPOSSend.sln
tosspgpos-mfc/TossPGPOSSend.vcproj
tosspgpos-mfc/TossPGPOSSendDlg.cpp
tosspgpos-mfc/TossPGPOSSendDlg.h
tosspgpos-mfc/res/TossPGPOSSend.ico
tosspgpos-mfc/res/TossPGPOSSend.rc2
tosspgpos-mfc/resource.h
```

자세한 내용은 [오프라인 결제 문서](https://tosspayments.github.io/XPay/XPay-Docs-Kr/offline/overview.html)를 참고하세요.
