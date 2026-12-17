# 토스페이먼츠 XPay 연동 샘플

XPayClient 라이브러리로 토스페이먼츠 XPay 결제를 연동하는 샘플 코드입니다. 기능별 샘플을 그대로 실행해 보고, 상점 시스템에 맞게 수정해서 사용합니다.

> 샘플은 연동에 필요한 기본 흐름만 담고 있습니다. 운영 환경에서는 입력값 검증, 예외 처리, DB 처리를 상점 정책에 맞게 구현해야 합니다.

## 구성

`Samples` 폴더 아래에 언어별 폴더가 있고, 그 아래에 기능별 폴더가 있습니다. 기능별 폴더마다 zip 파일이 하나씩 있으며, zip 에는 **공통 라이브러리 + conf + 해당 기능의 샘플**이 함께 들어 있어서 필요한 기능의 zip 하나만 받아 풀면 바로 실행할 수 있습니다.

저장소 전체 구성과 zip 안의 파일 목록은 [저장소 지도](https://tosspayments.github.io/XPay/REPO_MAP.html)에서 한 번에 볼 수 있습니다.

```text
XPay/
├── Samples/
│   ├── java/                                # Java(JSP)
│   │   ├── cancel/
│   │   │   ├── README.md                    # 기능 설명 (진입 페이지, 수정할 값)
│   │   │   └── xpay-java-cancel.zip         # 공통 라이브러리 + conf + 취소 샘플
│   │   └── ...                              # 기능별 폴더 14개
│   ├── php/                                 # PHP (5.6 ~ 8.x)
│   ├── asp/                                 # ASP(Classic)
│   └── dotnet/                              # ASP.NET(C#)
├── XPay-Docs-Kr/                            # 연동 가이드 (https://tosspayments.github.io/XPay/XPay-Docs-Kr/)
├── XPay-Docs-En/                            # 영문 연동 가이드 (https://tosspayments.github.io/XPay/XPay-Docs-En/)
├── docs-src/                                # 연동 가이드 원본(마크다운, 국문 docs/ · 영문 docs-en/)과 HTML 생성 도구
└── REPO_MAP.html                            # 저장소 지도
```

zip 을 풀면 `xpay-<언어>-<기능>/` 폴더 아래에 아래 구조로 들어 있습니다.

| 언어 | 공통 라이브러리 | 설정 파일 |
| --- | --- | --- |
| java | `webapp/WEB-INF/lib/` (XPayClient 4.1.0.0, JDK 1.8 ~ 17 빌드), `lib-jdk1.7/` (JDK 1.7 빌드) | `lgdacom/conf/` (`cacerts` 포함) |
| php | `webapp/lgdacom/` (`XPayClient.php`, `JSON.php`) | `lgdacom/conf/` (`ca-bundle.crt` 포함) |
| asp | `install/XPayClientForCOM/` (COM 라이브러리 `XPayClientCom.dll`, X86/X64 × MD/MT) | `lgdacom/conf/` |
| dotnet | `webapp/bin/XPayClientNet.dll` | `lgdacom/conf/` |

각 zip 의 `README.md`에 설치 순서가, `webapp/<기능>/README.md`에 진입 페이지와 수정할 값이 정리되어 있습니다. 안심키인과 에스크로는 XPayClient 를 쓰지 않으므로 라이브러리와 설정 파일 없이 샘플만 들어 있습니다.

## 기능별 샘플

폴더 이름은 네 언어가 같습니다. 예를 들어 PHP 취소 샘플은 `Samples/php/cancel/xpay-php-cancel.zip` 입니다. 연동 가이드의 각 기능 페이지 상단 **샘플 파일** 항목에서도 언어별 zip 을 받을 수 있습니다.

| 기능 | 폴더 (`Samples/<언어>/` 아래) | 연동 가이드 |
| --- | --- | --- |
| 통합결제창 결제 (PC·모바일) | `unified-checkout` | 통합결제창 결제, XPayClient 호출 패턴 |
| 가상계좌 발급·변경, 입금 결과수신 | `virtual-account` | 가상계좌 발급·변경, 방화벽 및 IP 정보 |
| 취소·부분취소 | `cancel` | 취소·부분취소 |
| 현금영수증 | `cash-receipt` | 현금영수증 |
| 카드 비인증 결제 | `card-keyin` | 카드 비인증 결제 |
| 카드 빌링 결제 | `card-billing` | 카드 빌링 결제 |
| 결제창 빌링키 발급 (PC·모바일) | `card-billing-window` | 결제창 빌링키 발급 |
| 휴대폰 빌링 결제 | `mobile-billing` | 휴대폰 빌링 결제 |
| 분할정산 | `split-settlement` | 분할정산 |
| 계좌 유효성 확인 | `acc-cert` | 계좌 유효성 확인 |
| 거래 조회 | `search` | 거래조회 |
| 수동정산 | `settlement` | 수동정산 요청 |
| 안심키인 결제창 (XPayClient 미사용) | `ansim-keyin` | 안심키인 결제창 |
| 에스크로 배송등록·결과수신 (XPayClient 미사용) | `escrow` | 에스크로 |

일자별 거래·정산·현금영수증 조회와 무이자할부 조회는 XPayClient 없이 HTTPS로 직접 호출합니다. 호출 방법과 curl 예제는 연동 가이드의 HTTPS API 페이지를 참고합니다.

## 연동 가이드 문서

연동 가이드도 이 저장소에서 관리합니다. 국문 원본은 `docs-src/docs/`, 영문 원본은 `docs-src/docs-en/`의 마크다운입니다. `docs-src` 폴더에서 아래 명령을 실행하면 배포 폴더가 다시 만들어집니다.

```text
php build-static.php ../XPay-Docs-Kr       # 국문
php build-static.php ../XPay-Docs-En en    # 영문 (English)
```

두 문서는 상단의 언어 전환 링크(English / 한국어)로 같은 페이지끼리 연결됩니다. 국문을 고치면 영문의 같은 파일도 함께 고치고, 원본과 배포 폴더를 함께 커밋합니다. 자세한 내용은 `docs-src/실행방법.md`를 참고합니다.

An English version of the integration guide is available at https://tosspayments.github.io/XPay/XPay-Docs-En/.

## 보안 주의사항

- `mall.conf`에는 상점아이디와 mertkey가 들어갑니다. **저장소에 커밋하지 않습니다.** `.gitignore`에 등록되어 있으며, 저장소에는 `mall.conf.example`만 있습니다.
- `lgdacom` 폴더(설정과 로그)는 웹에서 접근할 수 없는 경로에 둡니다.
- 샘플 코드에 mertkey를 직접 입력해 테스트했다면, 커밋하기 전에 반드시 지웁니다.

## 문자 인코딩

모든 파일은 **UTF-8** 입니다. UTF-8 로 연동하려면 세 곳을 함께 설정해야 하며, 샘플에는 이미 반영되어 있습니다.

| 설정 | 위치 | 값 |
| --- | --- | --- |
| `output_UTF8` | `mall.conf` | `1` (XPayClient 응답을 UTF-8 로 받음) |
| `LGD_ENCODING`, `LGD_ENCODING_RETURNURL` | 결제창 호출 파라미터 | `UTF-8` |
| `LGD_ENCODING_NOTEURL` | 결제창 호출 파라미터 (`LGD_CASNOTEURL`·`LGD_NOTEURL` 사용 시) | `UTF-8` |

하나라도 빠지면 한글이 깨집니다.

## 샘플 작성 규칙

- 연동 가이드 기준 **필수 파라미터와 샘플 실행에 필요한 고정값만 활성**되어 있고, **선택 파라미터는 모두 주석**으로 들어 있습니다. 필요한 줄의 주석만 풀어 사용합니다.
- 결과 페이지는 주요 응답값만 화면에 출력하고, 나머지 응답 파라미터는 주석으로 넣어 두었습니다.
- 외부 CSS 없이 한 파일 안에서 동작하도록 단순하게 작성했습니다.
- 결과수신 주소(`LGD_RETURNURL`, `LGD_CASNOTEURL`, `LGD_NOTEURL`)는 각 요청 페이지 맨 위 "상점 설정"에 `https://상점도메인/...` 형태로 들어 있습니다. 실제 주소로 바꿉니다.
- 입력값 검증, 화면 출력 시 이스케이프 같은 문자열 처리는 넣지 않았습니다. 가맹점 환경에 맞게 구현합니다.

## 문의

찾는 정보가 없다면 (techsupport@tosspayments.com)로 알려주시기 바랍니다.
