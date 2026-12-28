# TossPGPOS 연동 샘플 (Visual C# (WinForms))

토스페이먼츠 POS Agent(TossPGPOS)와 연동하는 Visual C# (WinForms) 샘플입니다. **Windows에서만** 실행됩니다.

## 받기

- [tosspgpos-csharp.zip](https://github.com/tosspayments/XPay/raw/main/OffPG/Samples/csharp/tosspgpos-csharp.zip)

## 포함 기능

신용카드 승인

## 실행 전 준비

1. 매장 PC에 POS Agent를 설치하고 환경설정 → 상점 등록·KEY 다운로드 → 무결성 검사를 마칩니다. ([POS Agent 설치 및 설정](https://tosspayments.github.io/XPay/XPay-Docs-Kr/offline/install.html))
2. POS Agent가 실행 중이고 IC 리더기가 연결되어 있어야 합니다.
3. Visual Studio (.NET Framework WinForms)에서 `UPlusPGSendNet.sln` 파일을 엽니다.

## 참고

.NET Framework 3.5, x86(32비트)으로 빌드하는 프로젝트입니다. `Form1.cs`의 `DllImport` 경로가 `C:\TossPGPos\TossPGPOSClient.dll`입니다. 64비트(x64)로 빌드하려면 `TossPGPOSClient64.dll`로 바꿉니다. 응답을 읽는 데 포인터를 쓰므로 "안전하지 않은 코드 허용"(`AllowUnsafeBlocks`)이 켜져 있습니다.

샘플의 주문번호, 금액, 구매자 정보는 예시 값입니다. 실제 연동에서는 상점 ID(`LGD_MID`)와 주문번호를 상점 값으로 바꿔주세요.

## 파일

```text
tosspgpos-csharp/Form1.Designer.cs
tosspgpos-csharp/Form1.cs
tosspgpos-csharp/Form1.resx
tosspgpos-csharp/Program.cs
tosspgpos-csharp/Properties/AssemblyInfo.cs
tosspgpos-csharp/Properties/Resources.Designer.cs
tosspgpos-csharp/Properties/Resources.resx
tosspgpos-csharp/Properties/Settings.Designer.cs
tosspgpos-csharp/Properties/Settings.settings
tosspgpos-csharp/UPlusPGSendNet.csproj
tosspgpos-csharp/UPlusPGSendNet.sln
```

자세한 내용은 [오프라인 결제 문서](https://tosspayments.github.io/XPay/XPay-Docs-Kr/offline/overview.html)를 참고하세요.
