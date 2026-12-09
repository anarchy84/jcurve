# SEO-SVC-01 구현 반환물

- 작업: Codex 백엔드 구현. 화면·카피는 Claude 소유이며 동시에 작업 중이다.
- 기준 커밋: `e7474f6b744ef7d0f16b44e775ac9af3658090d2`.
- 작업 폴더: `/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website`.
- 이 문서는 구현 내용과 개발 중 명령 실행 기록이다. 독립 검증 및 최종 합격 판정은 하지 않았다.

## 1. 바꾼 파일

| 파일 | 구현 내용 |
|---|---|
| `app/Http/Controllers/PageController.php` | 새 SEO 서비스 화면을 반환하는 메서드 5개 추가. |
| `routes/web.php` | `naver`, `technical`, `migration`, `ai-visibility`, `brand-analysis` 라우트를 `seoSub` 와일드카드 앞에 등록. |
| `config/seo.php` | 서비스 사이트맵 목록에 새 주소 5개 추가. 원주소 보존 목록은 변경하지 않음. |
| `app/Http/Controllers/ContactController.php` | 서비스 출처 8개, 최종 공개 주소로 복귀, 서비스 문의의 `plan` 무시, 공통 UTM 처리 연결. |
| `app/Http/Controllers/ResourceFileController.php` | 중복 GET UTM 수집을 미들웨어로 옮기고 공통 세션 키 사용. 자료 접수 뒤 UTM 삭제·잠금 해제 유지. |
| `app/Services/Leads/ContactUtm.php` | 허용된 UTM 5개 값 정리와 기존 세션에 합치는 처리를 공통화. |
| `app/Http/Middleware/CaptureContactUtm.php` | `web`의 GET 요청에서만 UTM 수집. 유효한 UTM이 없으면 세션을 읽거나 쓰지 않음. |
| `bootstrap/app.php` | `StartSession` → `CaptureContactUtm` → `PreservePublicUrls` 순서 지정. 주소 보존 미들웨어를 전역에서 `web`으로 옮김. |
| `tests/Feature/SeoServicePagesTest.php` | 명시적 라우트 5종과 화면·색인·canonical·문의 폼·사이트맵 계약 5종 작성. |
| `tests/Feature/SeoServiceContactTest.php` | 출처 8종의 복귀·flash·저장 문구·필수값·알림과 미등록/배열 출처 처리 작성. |
| `tests/Feature/ContactUtmCaptureTest.php` | 페이지 진입·서비스 문의·값 정리·무변경·POST/HEAD 제외·301·관리자/API/다운로드·기존 랜딩/자료실 흐름 작성. |
| `docs/SEO-SVC-01-IMPL-RESULT.md` | 지시서 6절의 구현 반환물. |

`LeadAlert` 자체는 수정하지 않았다. 기존 호출 경로에 전달하는 출처 표시가 서비스 이름을 사용한다.

`rg -n 'services/seo/geo' app config bootstrap routes --glob '*.php'`로 찾은 별도 고정 주소는 `routes/web.php`, `config/seo.php`였다. `FeedCatalog::sections()`는 `config('seo.services')`를 공용으로 읽으므로 추가 목록을 만들지 않았다. `UrlAuditManifest`의 원주소 감사 대상 목록에 새 페이지를 원주소처럼 넣지 않았다.

## 2. 실행한 명령과 실제 출력

### 2.1 백엔드 중심 개발 테스트

명령:

```sh
php artisan test --filter='ContactUtmCaptureTest|SeoServiceContactTest|SeoServicePagesTest::test_explicit_routes_precede_the_legacy_wildcard'
```

최초 실행은 50개 중 41개 통과, 9개 실패였다. 실제 JSON의 요약 필드:

```json
{"tool":"phpunit","result":"failed","tests":50,"passed":41,"assertions":338,"duration_ms":553,"failed":9}
```

초기 실패는 테스트 작성 과정의 두 지점이었다. UTM 병합 기대 배열의 키 순서 1건을 기존 `array_replace` 순서에 맞췄다. 나머지 8건은 flash를 도착 GET의 응답 종료 뒤에 검사한 문제였다. flash는 도착 GET의 컨트롤러 실행 중 검사하도록 바꿨다. 이 수정 때 운영 구현은 바꾸지 않았다.

같은 명령의 수정 뒤 실제 전체 출력, 종료 코드 `0`:

```json
{"tool":"phpunit","result":"passed","tests":50,"passed":50,"assertions":346,"duration_ms":547}
```

8개 복귀 테스트에서는 `PageController`의 도착 메서드만 기존 `contact` 뷰를 반환하도록 대체했다. 실제 라우트와 미들웨어를 통과시켜 중간 301 없이 200에 도착하고, 도착 요청 처리 중 flash를 읽을 수 있는지 검사한다. 신규 Blade 파일의 존재·내용에 의존하지 않도록 분리했다.

### 2.2 전체 테스트

명령:

```sh
php artisan test
```

종료 코드 `1`. 실제 JSON 요약 필드 발췌이며 긴 예외 스택은 제외했다:

```json
{"tool":"phpunit","result":"failed","tests":415,"passed":412,"assertions":28582,"duration_ms":10807,"failed":3}
```

이 실행의 실패 목록은 다음 세 화면 계약 테스트였다:

```text
Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "naver"
Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "technical"
Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "migration"
```

세 화면 모두 이 실행 시점에는 Blade 파일이 없었다. 신규 테스트는 55개이며, 전체 실행의 실패 목록은 신규 화면 계약 테스트에만 있다.

이후 Claude의 동시 화면 작업이 진행되어 화면 묶음만 다시 실행했다. 다음 Python 명령은 PHP 명령의 JSON을 파싱해 요약과 실제 실패 원인 줄만 출력하며 파일을 저장하지 않는다:

```sh
python3 - <<'PY'
import json
import subprocess
command=['php','artisan','test','--filter=SeoServicePagesTest']
result=subprocess.run(command, capture_output=True, text=True)
print('COMMAND: '+ ' '.join(command))
print('EXIT_CODE: '+str(result.returncode))
output=json.loads(result.stdout)
print(json.dumps({key:value for key,value in output.items() if key != 'failures'}, ensure_ascii=False))
for failure in output.get('failures', []):
    print(failure['test'])
    print('\n'.join(line for line in failure['message'].splitlines() if line.startswith(('Expected response', 'View [', 'InvalidArgumentException:'))))
if result.stderr:
    print(result.stderr)
PY
```

실제 출력:

```text
COMMAND: php artisan test --filter=SeoServicePagesTest
EXIT_CODE: 1
{"tool": "phpunit", "result": "failed", "tests": 10, "passed": 8, "assertions": 62, "duration_ms": 410, "failed": 2}
Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "naver"
Expected response status code [200] but received 500.
InvalidArgumentException: View [services.seo.naver] not found. in /Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website/vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:138
View [services.seo.naver] not found.
Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "technical"
Expected response status code [200] but received 500.
InvalidArgumentException: View [services.seo.technical] not found. in /Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website/vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:138
View [services.seo.technical] not found.
```

전체 415개 결과와 마지막 화면 10개 결과는 실행 시점이 다르다. 마지막 화면 실행 뒤에는 전체 테스트를 다시 실행하지 않았다.

### 2.3 Pint

변경한 PHP 파일 11개만 대상으로 아래 명령을 두 번 실행했다. 파일을 수정하는 Pint 명령은 사용하지 않았다.

```sh
./vendor/bin/pint --test app/Http/Controllers/ContactController.php app/Http/Controllers/PageController.php app/Http/Controllers/ResourceFileController.php app/Http/Middleware/CaptureContactUtm.php app/Services/Leads/ContactUtm.php bootstrap/app.php config/seo.php routes/web.php tests/Feature/ContactUtmCaptureTest.php tests/Feature/SeoServiceContactTest.php tests/Feature/SeoServicePagesTest.php
```

두 번 모두 종료 코드 `0`, 실제 전체 출력:

```json
{"tool":"pint","result":"passed"}
```

### 2.4 git 상태와 수정 범위

반환 문서를 만든 뒤 실행한 명령:

```sh
git status --short
```

실제 전체 출력:

```text
 M app/Http/Controllers/ContactController.php
 M app/Http/Controllers/PageController.php
 M app/Http/Controllers/ResourceFileController.php
 M bootstrap/app.php
 M config/seo.php
 M routes/web.php
?? app/Http/Middleware/CaptureContactUtm.php
?? app/Services/Leads/ContactUtm.php
?? docs/SEO-SVC-01-IMPL-RESULT.md
?? docs/SPEC-CODEX-SEO-SVC-01.md
?? public/css/jc-svc.css
?? resources/views/partials/jc/svc-contact.blade.php
?? resources/views/services/seo/ai-visibility.blade.php
?? resources/views/services/seo/brand-analysis.blade.php
?? resources/views/services/seo/migration.blade.php
?? resources/views/services/seo/technical.blade.php
?? tests/Feature/ContactUtmCaptureTest.php
?? tests/Feature/SeoServiceContactTest.php
?? tests/Feature/SeoServicePagesTest.php
```

시작 시점의 `git status --short` 출력은 다음 한 줄이었다:

```text
?? docs/SPEC-CODEX-SEO-SVC-01.md
```

위 최종 상태에는 Claude가 동시에 작성한 `public/css/jc-svc.css`, `resources/views/**`가 섞여 있다. Codex는 1절의 파일과 이 반환 문서만 저장했다. 워킹트리 전체를 대상으로 금지 파일 변경이 0건이라고 판정하지 않는다. 특히 `technical` 뷰는 마지막 화면 테스트 뒤 상태 수집 시점에 나타났으므로, 존재만으로 테스트 결과를 갱신하지 않았다.

추가 명령:

```sh
git diff --check -- app/Http/Controllers/ContactController.php app/Http/Controllers/PageController.php app/Http/Controllers/ResourceFileController.php bootstrap/app.php config/seo.php routes/web.php
```

종료 코드 `0`, 출력 없음.

## 3. 「화면 대기」로 남긴 테스트

마지막 화면 묶음 실행 기준으로 다음 2개다. 건너뛰기 처리나 기대값 완화는 하지 않았다.

1. `Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "naver"` — `services.seo.naver` 뷰 없음.
2. `Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "technical"` — `services.seo.technical` 뷰 없음.

앞선 전체 실행에서 실패했던 `migration`은 마지막 화면 묶음에서는 실패 목록에서 빠졌다. 이 문서는 위 명령들의 실행 시점 결과이며, Claude가 계속 수정하는 화면의 최종 상태를 판정하지 않는다.

## 4. 미검증 항목과 구현 선택

- 독립 검증, 테스트 무력화 실험, 최종 합격 판정은 수행하지 않았다. 이 문서의 도구 출력은 개발 중 실행 기록이다.
- 최종 화면 8종에서 접수 안내·오류 문구가 실제 사용자에게 어떻게 보이는지, 브라우저·모바일 조작은 확인하지 않았다.
- 실제 슬랙 전송, 운영 도메인, 운영 DB, 운영 세션·프록시·캐시 설정과 배포는 확인하지 않았다. 새 알림 테스트는 `Http::fake()`를 사용했다.
- 문의 테스트의 허니팟·요청 제한은 지시서대로 해당 테스트에서만 비활성화했다. 운영 라우트의 설정은 변경하지 않았다.
- UTM 수집을 컨트롤러의 GET 처리에서 `web` 미들웨어로 옮겼다. POST 문의 쿼리의 UTM은 기존처럼 `ContactController::store()`가 정리·병합하고, 자료 접수 POST 쿼리는 새로 수집하지 않는다.
- `PreservePublicUrls`가 전역에서 세션 시작 전에 301을 반환하던 구조로는 그 응답에 세션 UTM을 저장할 수 없다. 그래서 `web` 안에서 세션 시작 직후 수집과 301을 순서대로 실행하도록 옮겼다. 모델 바인딩·인증보다 먼저 이 두 미들웨어가 실행된다.
- 서비스 복귀 주소는 허용표의 라우트·고정 파라미터로 상대 경로를 만들고 `PreservedPaths::path()`로 최종 공개 경로를 적용한다. `svc-seo`는 `/seo/#svc-contact`다. 사용자 입력을 복귀 경로로 사용하지 않는다.
- `plan`은 `source=lp-website`에만 반영한다. 서비스 출처·일반 문의에 전달된 `plan`은 저장 태그와 알림 이름에 넣지 않는다.
- UTM이 없거나 모두 유효하지 않으면 새 미들웨어는 해당 세션을 읽거나 쓰지 않는다. GET 이외 요청과 HEAD도 수집하지 않는다. 문의·자료 접수 뒤 기존 세션 삭제는 유지했다.
- 현재 작업 폴더 밖 대시보드·요청 큐는 갱신하지 않았다. 이번 사용자 지시의 폴더·소유 파일 제한을 따랐다.
- 커밋·푸시·브랜치 변경·stash·reset·배포·의존성 설치·마이그레이션 추가·외부 네트워크 호출은 하지 않았다.

## 5. Claude 화면에서 맞출 계약

모든 서비스 폼은 기존 `contact.store`로 POST하고 `id="svc-contact"` 구역 안에 둔다. 숨은 `source`, 필수 `phone`, `privacy_agree` 동의, 기존 `service_interest` 허용값을 사용한다. SEO 문의는 `service_interest=seo`를 사용할 수 있다. 서버가 넘기는 flash는 `status=inquiry-received`, `lead_service_interest`이며 도착 GET에서 표시한다. 서비스 폼에는 `plan`을 넣지 않는다.

| source | 최종 공개 복귀 주소 | 문의·알림의 출처 이름 |
|---|---|---|
| `svc-seo` | `/seo/#svc-contact` | SEO 서비스 페이지 |
| `svc-seo-aeo` | `/services/seo/aeo#svc-contact` | AEO 서비스 페이지 |
| `svc-seo-geo` | `/services/seo/geo#svc-contact` | GEO 서비스 페이지 |
| `svc-seo-naver` | `/services/seo/naver#svc-contact` | 네이버 SEO 서비스 페이지 |
| `svc-seo-technical` | `/services/seo/technical#svc-contact` | 구글 SEO 서비스 페이지 |
| `svc-seo-migration` | `/services/seo/migration#svc-contact` | SEO 마이그레이션 서비스 페이지 |
| `svc-seo-ai-visibility` | `/services/seo/ai-visibility#svc-contact` | AI 검색 노출 모니터링 서비스 페이지 |
| `svc-seo-brand-analysis` | `/services/seo/brand-analysis#svc-contact` | 브랜드 검색 분석 서비스 페이지 |

| 새 뷰 / 라우트 이름 | 제목에 포함할 말 | canonical 경로 |
|---|---|---|
| `services.seo.naver` | 네이버 SEO | `/services/seo/naver` |
| `services.seo.technical` | 구글 SEO | `/services/seo/technical` |
| `services.seo.migration` | SEO 마이그레이션 | `/services/seo/migration` |
| `services.seo.ai-visibility` | AI 검색 노출 | `/services/seo/ai-visibility` |
| `services.seo.brand-analysis` | 브랜드 검색 분석 | `/services/seo/brand-analysis` |

기존 공개 호스트 판단 규칙에 따라 운영 호스트에서는 `robots=index` 계약을 맞춘다. 개발 호스트의 기존 noindex 정책은 그대로다. 뷰·CSS·llms 파일은 Codex가 만들거나 수정하지 않았다.
