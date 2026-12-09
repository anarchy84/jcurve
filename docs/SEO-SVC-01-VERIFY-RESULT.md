총평: **불합격** — D의 오류 응답이 외부 Referer로 이동하고, L의 홈·SEO 제목이 중복된다. 무력화 실험 11건은 모두 최종 복구 완료, 각 실험 전후 `git status --short`·`git diff | shasum` 동일.

**복구·동시 작업 고지:** 실험 1의 첫 복구 검사에서 삭제한 줄이 다른 위치에 삽입된 불일치를 발견해 즉시 원문으로 재복구했다. 최종 해시는 실험 전과 같다. 세션 전체 시작/종료 diff 해시는 다르다(`b42d810…` → `96a460c…`). 검증 중 내가 수정하지 않은 `docs/collab/QUEUE.md`에 Q-044 한 행이 추가된 것이 원인이다. 해당 파일을 제외한 diff는 시작 해시와 같다. 이 차이를 숨기거나 다른 세션의 변경을 되돌리지 않았다.

**완료 직전 추가 관찰:** 최종 status 조회에서는 다른 작업에서 생성한 것으로 보이는 `fig/seo-*.blade.php` 6개와 `svc-freecheck.blade.php`도 새 미추적 파일로 나타났다. 내가 만든 파일이 아니며 이번 실행으로 검증하지 않았다. 추적 파일 diff는 위 해시 그대로였다. 아래 결과는 실행 당시의 화면과 코드에 한정하며, 이후 병행 변경의 합격 근거로 사용할 수 없다.

# SEO-SVC-01 독립 검증 결과

- 검증일: 2026-12-09, Asia/Seoul.
- 검증관: 구현 세션과 분리된 Codex 세션. Claude 화면 변경까지 읽기·요청 검증했다. 최종 제품 승인과는 구분한다.
- 폴더: `/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website`.
- 브랜치: `wip/2026-12-09-seo-services`, HEAD `3a12021d61854e5286af7771a870bbe5d033c6c9`.
- 비교 기준: `e7474f6`.
- 읽은 지시서: `docs/SPEC-CODEX-SEO-SVC-01-VERIFY.md`, 구현 지시서·반환물, AGENTS·COLLAB·요청 큐, 전역 협업 스킬.
- .env 직접 열람, 외부 네트워크 요청, 배포, 커밋, 브랜치 변경, stash, reset, worktree 생성, 폴더 밖 파일 갱신을 하지 않았다.
- 영구 수정은 이 결과 문서 하나다. 임시 테스트와 출력 파일은 삭제했다.

## 1. 먼저 실행한 게이트

### 전체 테스트

실행: `php artisan test`

최초 실제 출력, 종료 코드 0:

```json
{"tool":"phpunit","result":"passed","tests":415,"passed":415,"assertions":29730,"duration_ms":15655}
```

무력화 실험과 임시 테스트 제거 뒤 실제 출력, 종료 코드 0:

```json
{"tool":"phpunit","result":"passed","tests":415,"passed":415,"assertions":29730,"duration_ms":10932}
```

**판정: 통과.** 다만 기존 테스트 전체 초록이 D·L의 실제 화면/복귀 계약까지 보장하지는 않는다.

### Pint

실행: `./vendor/bin/pint --test`, 종료 코드 1.

```json
{"tool":"pint","result":"fail","files":[{"path":"app/Services/Seo/OnPageAuditor.php","fixers":["new_with_parentheses","array_indentation","single_quote","fully_qualified_strict_types","control_structure_braces","control_structure_continuation_position","unary_operator_spaces","no_multiple_statements_per_line","braces_position","statement_indentation","not_operator_with_successor_space","single_line_empty_body","blank_line_before_statement","ordered_imports"]},{"path":"app/Services/Seo/UrlGuard.php","fixers":["no_unneeded_control_parentheses","control_structure_braces","unary_operator_spaces","braces_position","statement_indentation","not_operator_with_successor_space","blank_line_before_statement"]},{"path":"resources/views/partials/jc/menu.php","fixers":["fully_qualified_strict_types","single_line_after_imports"]}]}
```

변경 PHP 목록은 다음 명령으로 구했다:

```sh
git diff --name-only e7474f6 -- '*.php'
```

그 목록 전체를 인자로 `./vendor/bin/pint --test`를 실행한 결과, 종료 코드 1:

```json
{"tool":"pint","result":"fail","files":[{"path":"resources/views/partials/jc/menu.php","fixers":["fully_qualified_strict_types","single_line_after_imports"]}]}
```

위 두 문단의 의미: 변경된 PHP 전체 기준으로도 menu.php에서 실패한다. 백엔드 소유 PHP 11개만 지정한 다음 명령은 통과했다:

```sh
./vendor/bin/pint --test app/Http/Controllers/ContactController.php app/Http/Controllers/PageController.php app/Http/Controllers/ResourceFileController.php app/Http/Middleware/CaptureContactUtm.php app/Services/Leads/ContactUtm.php bootstrap/app.php config/seo.php routes/web.php tests/Feature/ContactUtmCaptureTest.php tests/Feature/SeoServiceContactTest.php tests/Feature/SeoServicePagesTest.php
```

```json
{"tool":"pint","result":"passed"}
```

기존 문제 여부도 실행으로 구분했다. `git show e7474f6:<파일>`로 위 3개 파일의 원문을 읽어 임시 파일로 만들고 다음 명령을 실행했다:

```sh
./vendor/bin/pint --test .verify-seo-svc-01/baseline-menu.php .verify-seo-svc-01/baseline-OnPageAuditor.php .verify-seo-svc-01/baseline-UrlGuard.php
```

종료 코드 1. 세 임시 파일 모두 현재와 같은 fixer 목록으로 실패했다. 원문과 임시 파일은 정리했고, 포맷 수정은 하지 않았다. **판정: 전체/변경 PHP 게이트 실패, 지적 자체는 기존 문제. 백엔드 11개는 통과.**

### 변경 범위

실행: `git diff --stat e7474f6`, `git diff --name-only e7474f6`.

최초 실제 요약:

```text
26 files changed, 2646 insertions(+), 85 deletions(-)
```

컨트롤러·UTM 서비스/미들웨어·bootstrap·라우트·SEO 설정·서비스 화면 8개와 공용 문의 폼·CSS·메뉴·llms·관련 테스트·지시/반환 문서다. 구현 백엔드와 Claude 화면 변경을 합친 작업 범위와 부합한다. media·migration·의존성·routes/pages.php 변경은 없다. 작업 중 추가된 요청 큐 한 행은 별도로 추적했다.

## 2. 독립 시나리오 A~N

### 실행 방법과 관찰 집계

시나리오 A~M은 임시 PHPUnit 클래스 `tests/Feature/SeoSvcIndependentVerifyTest.php`를 만들어 실행했다. 프로덕션 컨트롤러와 Blade를 대체하지 않았다. 성공 화면·오류 화면을 실제 라우트로 요청했고, 각 관찰값을 JSON으로 기록한 뒤 테스트 함수 끝에서 실패 여부를 검사했다.

실제 실행 명령:

```sh
php artisan test --filter=SeoSvcIndependentVerifyTest
```

최종 실제 출력, 종료 코드 1:

```json
{"tool":"phpunit","result":"failed","tests":12,"passed":10,"assertions":12,"duration_ms":1666,"failed":2}
```

```text
Tests\Feature\SeoSvcIndependentVerifyTest::test_d_error_returns
  D.referer.1
Tests\Feature\SeoSvcIndependentVerifyTest::test_l_page_contracts_and_links
  L.unique-meta
```

관찰 항목은 **430개, 조건 충족 428개·불충족 2개**다. 이 수를 PHPUnit assertion 수나 독립 테스트 수로 바꿔 부르지 않는다. D의 기준 커밋 비교 관찰 1개는 기존 문제임을 확인한 진단 항목이다.

| 시나리오 | 조건 충족 관찰 | 불충족 관찰 |
|---|---:|---:|
| A | 9 | 0 |
| B | 97 | 0 |
| C | 8 | 0 |
| D | 10 | 1 |
| E | 8 | 0 |
| F | 2 | 0 |
| G | 7 | 0 |
| H | 4 | 0 |
| I | 1 | 0 |
| J | 31 | 0 |
| K | 9 | 0 |
| L | 167 | 1 |
| M | 75 | 0 |

테스트 환경은 phpunit.xml의 SQLite `:memory:`·array 세션을 사용했다. 요청 제한·허니팟은 지시대로 해당 임시 테스트에서만 `withoutMiddleware([ProtectAgainstSpam::class, ThrottleRequests::class])`로 제외했다. HTTP는 `Http::preventStrayRequests()`, 알림은 `Http::fake()`로 차단했다. Turnstile 설정도 테스트 내에서 비웠다. 페이지·링크 검증은 `InsightCategorySeeder`, `LegacyRedirectSeeder`, `LegacyContentSeeder`, `KeywordInsightSeeder`, `GeoAeoInsightSeeder`를 임시 DB에 순서대로 실행했다. kw01을 생략한 초기 임시 DB에서 보였던 두 글 404는 시딩을 갖춘 뒤 재검증해 해소됐으며 결함으로 집계하지 않았다.

아래 A~M의 실행 명령은 위 공통 독립 검증 명령이며, 각 절에 해당 테스트 함수와 실제 관찰 출력을 붙인다. 임시 클래스·실행 출력은 최종 정리했다.

### A. 되돌아가기 주소 조작 — 통과

함수: `test_a_untrusted_sources`.

다음 9개 source 각각에 `redirect=https://evil.example/`, `next=//evil.example`, `_previous[url]=https://evil.example/`, `return_to=https://evil.example/`를 함께 보냈다:

```text
https://evil.example/
//evil.example
/\evil.example
svc-seo-geo/../../admin
SVC-SEO-GEO
svc-seo-geo%00
["svc-seo-geo"]
"x" 300자
lp-website#x
```

9건 모두 같은 실제 결과:

```json
{"status":302,"location":"http://localhost/contact-us/"}
```

미등록 source는 일반 문의로 저장됐다. 이 통과는 **정상 접수 후 source 기반 복귀**에 대한 판정이며, 검증 오류의 Referer 복귀는 D에서 별도로 실패했다.

### B. 서버 검증 — 통과

함수: `test_b_validation`.

8개 서비스 출처 각각에서 다음 12개 잘못된 입력을 보냈다: phone 누락·빈 값·공백, privacy_agree 누락·0·no·배열, service_interest 미등록·배열, message 한글 2001자, name 한글 256자, 잘못된 email. **96건 모두 302 오류 복귀, 해당 필드 오류 존재, leads 0건.**

실제 관찰 발췌:

```json
{
  "field": "phone",
  "status": 302,
  "errors": {
    "phone": [
      "The phone field is required."
    ]
  },
  "leads": 0
}
```

배열 동의 값도 거절됐다:

```json
{
  "field": "privacy_agree",
  "status": 302,
  "errors": {
    "privacy_agree": [
      "The privacy agree field must be accepted."
    ]
  },
  "leads": 0
}
```

출처 없는 일반 문의는 phone·privacy_agree 없이 정상 접수: `status=302, leads=1, phone=null`. 기존 일반 문의 계약이 유지됐다.

### C. 실제 화면의 성공 안내·전환 스크립트 — 통과

함수: `test_c_real_success_pages`. PageController mock 없이 실행했다.

| source | 실제 Location의 경로 | 첫 GET: 상태 / 안내 / 이벤트 | 둘째 GET: 상태 / 안내 / 이벤트 |
|---|---|---|---|
| svc-seo | /seo/#svc-contact | 200 / 있음 / 있음 | 200 / 없음 / 없음 |
| svc-seo-aeo | /services/seo/aeo#svc-contact | 200 / 있음 / 있음 | 200 / 없음 / 없음 |
| svc-seo-geo | /services/seo/geo#svc-contact | 200 / 있음 / 있음 | 200 / 없음 / 없음 |
| svc-seo-naver | /services/seo/naver#svc-contact | 200 / 있음 / 있음 | 200 / 없음 / 없음 |
| svc-seo-technical | /services/seo/technical#svc-contact | 200 / 있음 / 있음 | 200 / 없음 / 없음 |
| svc-seo-migration | /services/seo/migration#svc-contact | 200 / 있음 / 있음 | 200 / 없음 / 없음 |
| svc-seo-ai-visibility | /services/seo/ai-visibility#svc-contact | 200 / 있음 / 있음 | 200 / 없음 / 없음 |
| svc-seo-brand-analysis | /services/seo/brand-analysis#svc-contact | 200 / 있음 / 있음 | 200 / 없음 / 없음 |

첫 GET에는 “문의가 접수됐습니다”와 `event: 'generate_lead'`, 해당 source의 `form_type`가 있었다. 둘째 GET에는 안내·이벤트가 없었다. 실제 출력 발췌:

```json
{
  "location": "http://localhost/seo/#svc-contact",
  "first": 200,
  "banner": true,
  "generate_lead": true,
  "form_type": true,
  "second": 200,
  "second_banner": false,
  "second_event": false
}
```

`svc-seo`는 `/seo/#svc-contact`로 바로 이동해 중간 301 없이 200이었다. GA4에 실제 이벤트를 전송하거나 브라우저에서 JS를 실행한 검증은 아니다.

### D. 입력 오류 복귀 — 실패

함수: `test_d_error_returns`.

정상적인 해당 서비스 Referer에서는 8개 모두 서비스 화면으로 돌아와 한국어 phone 오류, “입력한 내용을 다시 확인해 주세요.”, 이전 이름 값을 표시했다.

```json
{
  "location": "http://localhost/services/seo/geo",
  "status": 200,
  "phone_error": true,
  "summary": true,
  "old_name": true
}
```

Referer가 없을 때와 외부일 때 실제 출력:

```json
{
  "referer": null,
  "location": "http://localhost",
  "status": 302
}
```

```json
{
  "referer": "https://evil.example/form",
  "location": "https://evil.example/form",
  "status": 302
}
```

**외부 Referer에서 Location이 외부 주소다. 지시서의 “외부로 나가면 실패” 조건에 걸린다.** Referer가 없으면 서비스 페이지가 아닌 홈으로 간다.

재현 절차: 테스트 환경에서 지시된 두 미들웨어만 제외 → 정상 서비스 payload의 phone을 빈 값으로 변경 → POST `/contact-us/`에 외부 Referer 헤더 전달 → 302 Location 확인. 외부 사이트로 실제 이동하거나 요청하지 않았다.

기존/신규 구분을 위해 기준 커밋의 ContactController를 별도 클래스 이름으로 임시 파일에 읽어 테스트 전용 메모리 라우트에 연결했다. 코드의 동작은 바꾸지 않았으며, 일반 문의 email을 잘못 입력해 같은 오류 복귀를 비교했다:

```json
{
  "status": 302,
  "location": "https://evil.example/form",
  "meaning": "existing baseline behavior, not a passing security gate"
}
```

기준 커밋에서도 같은 외부 Location이 나왔다. **기존 검증 오류 복귀의 문제이며, 새 서비스 출처도 그 경로를 사용한다.** 원인 추정은 `ContactController.php:71`의 기본 `$request->validate()` 실패가 source 허용표를 사용하는 성공 복귀 분기보다 먼저 발생하고, 기본 오류 복귀가 Referer를 따르는 것이다.

### E. 문의 출처·plan·알림 개인정보 — 통과

함수: `test_e_storage_and_alerts`.

8개 모두 저장된 message 첫 줄이 구현 지시서의 `[담당자가 볼 이름]`과 일치했다. 서비스 source에 `plan=sales`를 보내도 “구성:”이 저장 태그·알림에 들어가지 않았다. Http fake가 받은 알림 출처도 같았고, 기본 설정에서 테스트 고객의 이름·전화번호가 빠졌다.

실제 저장 첫 줄과 fake 알림:

```json
{
  "first_line": "[GEO 서비스 페이지]",
  "alert": "*새 문의 #3* — GEO 서비스 페이지\n관심 서비스: seo · 접수: 2026-12-09 14:27 (한국 시각)\n이름·연락처·문의 내용은 이 알림에 넣지 않았습니다. 리드 목록에서 확인하세요: http://localhost/admin/leads"
}
```

실제 Slack 전송은 하지 않았다.

### F. 페이지 유입 → 문의 UTM — 통과

함수: `test_f_entry_to_submission`.

실행 흐름: GET `/services/seo/geo?utm_source=x&utm_medium=cpc` → 일반 문의 페이지 GET 후 접수 / 서비스 폼으로 바로 접수, 두 경로를 각각 확인했다.

일반 문의 실제 출력:

```json
{
  "utm": {
    "utm_source": "x",
    "utm_medium": "cpc"
  },
  "session_has_utm": false,
  "status": 302
}
```

서비스 폼 실제 출력:

```json
{
  "utm": {
    "utm_source": "x",
    "utm_medium": "cpc"
  },
  "session_has_utm": false,
  "status": 302
}
```

둘 다 저장값이 같고, 접수 뒤 세션 `contact.utm`은 삭제됐다.

### G. UTM 값·관리자 화면·CSV — 통과

함수: `test_g_utm_storage_admin_csv`. 각 값을 실제 GET 쿼리로 진입시켜 문의 저장 후 관리자 목록과 CSV를 요청했다.

| 입력 | 저장 | 관리자 목록 / CSV |
|---|---|---|
| utm_source[]=a | null | UTM 없음 |
| 빈 값 | null | UTM 없음 |
| 공백 | null | UTM 없음 |
| 한글 300자 | 한글 255자 | 쿼리 인코딩 문자열 |
| script 태그 | 문자열 보존 | 쿼리 인코딩, 실행 가능한 원문 태그 없음 |
| =HYPERLINK("http://x") | 문자열 보존 | utm_source= 접두사 + %3D… |
| first + 줄바꿈 + second | 내부 줄바꿈 보존 | %0A로 표시/내려받기 |

수식 입력의 실제 출력:

```json
{
  "input": "=HYPERLINK(\"http://x\")",
  "stored": {
    "utm_source": "=HYPERLINK(\"http://x\")"
  },
  "admin_contains_encoded": true,
  "csv_utm": "utm_source=%3DHYPERLINK%28%22http%3A%2F%2Fx%22%29",
  "raw_script": false
}
```

스크립트 입력도 `raw_script=false`, `admin_contains_encoded=true`였다. UTM CSV 셀은 `http_build_query` 결과라 `utm_source=`로 시작하며 위험한 수식 기호로 시작하지 않았다. 따라서 이 실험에서 **새 UTM CSV 수식 주입은 재현되지 않았다.** 관리자 Blade는 쿼리 인코딩 결과를 escaping한다.

`git diff --numstat e7474f6 -- app/Http/Controllers/Admin/LeadController.php`는 출력이 없었다. 같은 CSV UTM 처리 방식은 기준 커밋에도 있다. 전 필드·전 스프레드시트 제품의 CSV 안전성을 포괄 판정한 것은 아니다.

### H. 세션 생성·병합·GET 제한 — 통과

함수: `test_h_i_capture_rules`. 관련 기존 테스트도 무력화 실험 공통 명령으로 별도 실행했다.

실제 관찰:

```text
UTM 없는 첫 GET: contact.utm 없음
1차 ?utm_source=a&utm_campaign=c1
2차 ?utm_source=b
UTM 없는 /contact-us/ GET 뒤: {"utm_source":"b","utm_campaign":"c1"}
HEAD ?utm_source=head: contact.utm 없음
contact.store POST ?utm_source=post: leads.utm={"utm_source":"post"}
```

POST의 위 값은 ContactController의 기존 처리다. 미들웨어가 GET 외에는 세션을 읽거나 쓰지 않는지는 `ContactUtmCaptureTest::test_middleware_never_reads_or_writes_utm_session_for_uncaptured_requests`의 POST·HEAD 데이터셋이 실제 통과했다. 이 테스트는 session mock의 `get`·`put` 호출 자체를 금지한다.

### I. 다섯 키 밖 값 — 통과

함수: `test_h_i_capture_rules`.

실제 GET: `/services/seo/geo?gclid=a&fbclid=b&utm_id=c`.

```json
{
  "utm": null
}
```

이 값들은 세션에 생기지 않았다. 허용된 UTM과 섞었을 때의 제외 동작도 기존 `test_capture_merges_sanitized_values_and_ignores_other_query_keys`가 실제 통과했다.

### J. 공개 주소 보존 — 통과, 지시서의 “10쌍” 수량은 정정 필요

함수: `test_j_public_urls`. 기준 파일 확인 명령: `git show e7474f6:bootstrap/app.php`.

원주소 12개 모두 200:

```text
/seo/ /seo-backlinks/ /wordpress-agency/
/naver-place-marketing/ /naver-shopping-marketing/ /kakao-gift/ /coupang/
/about-us/ /contact-us/ /blog/ /blog/seo/ /blog/link-building/
```

현재 설정 이름은 `seo.preserved_map`이다. 전체는 **15쌍 = 위 공개 페이지 12쌍 + 글 3쌍**이었다. 지시서의 “legacy 표 10쌍”으로 줄이지 않고 15쌍 전부 요청했다. 쿼리는 모두 `utm_source=x`였다.

| 요청 경로 | 최종 공개 경로 | 응답 | 첫 301 Set-Cookie | 쿼리 |
|---|---|---|---|---|
| /company | /about-us/ | 301 → 200 | [] | 보존 |
| /contact | /contact-us/ | 301 → 200 | [] | 보존 |
| /insights | /blog/ | 301 → 200 | [] | 보존 |
| /insights/category/seo | /blog/seo/ | 301 → 200 | [] | 보존 |
| /insights/category/link-building | /blog/link-building/ | 301 → 200 | [] | 보존 |
| /services/seo | /seo/ | 301 → 200 | [] | 보존 |
| /services/seo/backlinks | /seo-backlinks/ | 301 → 200 | [] | 보존 |
| /services/wordpress | /wordpress-agency/ | 301 → 200 | [] | 보존 |
| /services/seo/naver-place | /naver-place-marketing/ | 301 → 200 | [] | 보존 |
| /services/seo/naver-shopping | /naver-shopping-marketing/ | 301 → 200 | [] | 보존 |
| /services/seo/kakao-gift | /kakao-gift/ | 301 → 200 | [] | 보존 |
| /services/seo/coupang | /coupang/ | 301 → 200 | [] | 보존 |
| /insights/chrome-및-firefox에서-nofollow-링크를-확인하는-방법 | /seo/chrome-및-firefox에서-nofollow-링크를-확인하는-방법/ | 301 → 200 | [] | 보존 |
| /insights/11가지-최고의-seo-실수와-이를-피하는-방법 | /seo/11가지-최고의-seo-실수와-이를-피하는-방법/ | 301 → 200 | [] | 보존 |
| /insights/경쟁자를-압도하는-6가지-고급-링크-구축-전략 | /seo/경쟁자를-압도하는-6가지-고급-링크-구축-전략/ | 301 → 200 | [] | 보존 |

추가 실제 출력:

```text
GET /seo → 301 Location=http://localhost/seo/
GET /independent-unknown-url → 404
GET /independent-gone-url → 410
X-Robots-Tag: noindex
```

410은 테스트 DB에 `from_path=independent-gone-url, to_path=/, status_code=410`인 LegacyRedirect를 만든 뒤 실제 예외 처리 경로를 요청했다.

커널의 전역 middleware 속성을 조회한 실제 첫 항목:

```text
App\Http\Middleware\PreservePublicUrls
```

그 뒤는 ValidatePathEncoding, InvokeDeferredCallbacks, TrustProxies, HandleCors, maintenance, ValidatePostSize, TrimStrings, ConvertEmptyStringsToNull 순서였다. 기준 커밋도 `$middleware->prepend(PreservePublicUrls::class)`였다. **Claude가 전역 맨 앞으로 복원한 판단은 이 로컬 검증에서 타당하다.** 이동에는 쿠키가 없고, 도착 GET에서 UTM을 담으며 문의 저장까지 이어졌다.

### K. 라우트 우선순위·경계 — 통과

함수: `test_k_routes`.

신규 5개 경로는 각각 `services.seo.<이름>` 명시 라우트로 매칭되고 200이었다.

```text
/services/seo/naver-place → 301 /naver-place-marketing/
/services/seo/없는값 → 404
/services/seo/naver/ → 200, Location 없음
/services/seo/Naver → 404, Location 없음
```

끝 슬래시 naver는 200으로 직접 렌더되며 canonical은 슬래시 없는 공개 주소였다. 이번 지시서는 이 응답의 기록을 요구하므로 추가 301을 필수 조건으로 간주하지 않았다.

### L. 화면 8개·FAQ·메타·링크·JSON-LD — 실패(제목 중복)

함수: `test_l_page_contracts_and_links`.

| 화면 | source | 화면 FAQ / FAQPage | h1 | svc-contact / CSRF / 허니팟 필드 수 | canonical |
|---|---|---:|---:|---:|---|
| /seo/ | svc-seo | 5 / 5 | 1 | 1 / 1 / 2 | 일치 |
| /services/seo/aeo | svc-seo-aeo | 5 / 5 | 1 | 1 / 1 / 2 | 일치 |
| /services/seo/geo | svc-seo-geo | 10 / 10 | 1 | 1 / 1 / 2 | 일치 |
| /services/seo/naver | svc-seo-naver | 7 / 7 | 1 | 1 / 1 / 2 | 일치 |
| /services/seo/technical | svc-seo-technical | 7 / 7 | 1 | 1 / 1 / 2 | 일치 |
| /services/seo/migration | svc-seo-migration | 7 / 7 | 1 | 1 / 1 / 2 | 일치 |
| /services/seo/ai-visibility | svc-seo-ai-visibility | 7 / 7 | 1 | 1 / 1 / 2 | 일치 |
| /services/seo/brand-analysis | svc-seo-brand-analysis | 6 / 6 | 1 | 1 / 1 / 2 | 일치 |

8개 모두 action의 경로는 공개 접수 주소 `/contact-us/`였고 폼 구역은 하나였다. FAQ 개수뿐 아니라 화면 summary 질문 문자열 배열과 FAQPage 질문 배열을 순서까지 비교해 일치했다. JSON-LD는 전부 파싱됐다. 새 5개에는 Service와 BreadcrumbList가 모두 있었다. /seo/의 해당 두 타입 유무는 신규 5개 요구와 분리했다.

실제 링크 검사 출력 집계:

```json
{"unique_internal_hrefs":62,"status_200":62,"broken":0,"same_page_fragment_occurrences":97,"missing_fragment_ids":0}
```

링크가 참조하는 kw01·kw02 데이터까지 갖춘 DB에서 검사했다. 외부 href는 요청하지 않았다.

메타 실제 집계:

```json
{"pages":10,"unique_titles":9,"unique_descriptions":10}
```

홈과 `/seo/`의 title이 모두 다음과 같았다:

```text
구글 네이버 SEO 업체 | 검색엔진 최적화 전문 | 제이커브
```

8개 서비스끼리는 제목이 다르지만, 홈까지 서로 달라야 한다는 조건은 실패다. 기준 확인 명령과 출력:

```sh
git show e7474f6:resources/views/pages/home.blade.php
git show e7474f6:resources/views/services/seo.blade.php
```

```text
home:12 @section('title', '구글 네이버 SEO 업체 | 검색엔진 최적화 전문 | 제이커브')
seo:29  @section('title', '구글 네이버 SEO 업체 | 검색엔진 최적화 전문 | 제이커브')
```

**기존 중복이다.** 이번 변경이 새로 만든 제목 충돌로 분류하지 않는다. 원문 SEO 보존 정책과 맞물리므로 검증관이 임의 수정하지 않았다.

### M. 사이트맵·llms·메뉴·공개 화면 — 통과

함수: `test_m_sitemap_llms_menu_public_pages`.

다섯 주소 각각의 실제 출력은 같았다:

```json
{"sitemap_occurrences":1,"llms_route":true,"llms_static":true,"header_links":2}
```

GET `/sitemaps/services/1.xml`, GET `/llms.txt`, `public/llms.txt` 파일, 홈 HTML의 header 안 링크를 확인했다. 다섯 링크는 데스크톱·모바일 메뉴에 각각 한 번씩 있다.

`seo.pages`·`seo.services`·`seo.preserved_paths`·`seo.subpage_prefixes`에 대응하는 subpages 항목과 자료실·llms를 합쳐 중복을 제거한 공개 경로 70개를 요청했다:

```json
{"paths":70,"status_200":60,"status_301":10,"status_500_or_above":0}
```

동적 콘텐츠의 모든 DB 레코드를 전수한 수는 아니다.

### N. 새 화면 본문 카피 — 위험 표현 점검 통과 / 숫자 범위·외부 사실 미검증

실제 실행: 임시 검증의 DOM `#main` 텍스트를 페이지별로 추출하고, 다음 형태의 Python 검색을 수행했다.

```python
re.findall(r'.{0,50}(?:HDRN|BEOX|BEO|위커프).{0,60}', text, re.I)
re.findall(r'.{0,30}(?:[0-9]+(?:억|만|건|개|%|년)|보장).{0,90}', text)
```

5개 본문에서 HDRN·BEOX·BEO·위커프 이름은 0건이었다. 검색 순위·노출·AI 추천을 보장하는 약속이나 근거 없는 고객 성과/사례 수치도 발견하지 못했다. “보장”이 있는 문장은 “보장하지 않습니다”, “하지 않는 것” 목록 등 부정·제외 문맥이었다.

실제 도구·서비스 명칭은 다음처럼 존재한다. 경쟁사 이름을 없애려고 정상적인 검색 서비스명까지 누락으로 판정하지 않았다.

| 페이지 | 본문에서 확인한 명칭 |
|---|---|
| naver | 네이버, 구글, 서치어드바이저 |
| technical | 네이버, 구글, 서치 콘솔, Google, 아임웹, 카페24, 워드프레스 |
| migration | 네이버, 구글, 서치어드바이저, 서치 콘솔, 워드프레스 |
| ai-visibility | 네이버, 구글, 서치어드바이저, 서치 콘솔, ChatGPT, Perplexity |
| brand-analysis | 네이버, 구글, 서치어드바이저, 서치 콘솔 |

migration의 실제 본문(`resources/views/services/seo/migration.blade.php:200`·201):

```text
기존 주소 12개를 그대로 유지
내부에서 쓰는 새 경로 10개로 들어와도, 한 번의 영구 이동으로 기존 주소에 도착합니다.
```

12개는 J의 지정 공개 페이지 수와 일치한다. “새 경로 10개”는 J에서 확인한 페이지 매핑 12개/전체 15개와 수량이 다르다. **어떤 10개를 운영에서 확인한 것인지 표본 목록·집계 범위가 없어 일치 확인 불가다.** 10개 표본이라는 의미일 가능성을 배제하지 않으며, 이를 곧바로 “거짓 실적”으로 판정하지 않는다. 지시서 자체의 “10쌍”도 같은 확인이 필요하다.

본문의 “2026-12-09 운영 사이트에서 직접 확인” 이력, 네이버 출시 시점·검색엔진 정책·공식 가이드 인용 사실은 외부 요청 금지 때문에 독립 확인하지 못했다. 문장 존재와 로컬 구현의 부합 범위만 검사했다.

## 3. 테스트 무력화 실험 1~11

공통 실행 명령(실험 9 제외):

```sh
php artisan test --filter='SeoServiceContactTest|SeoServicePagesTest|ContactUtmCaptureTest'
```

실험 9는 지정한 301/UTM 테스트 하나만 돌렸다. 기존 테스트를 수정하거나 기대값을 완화하지 않았다.

| 번호 | 잠깐 바꾼 방어 | 결과 | 통과/실행 | 실패 수 | 최종 status·diff / 원문 |
|---|---|---|---:|---:|---|
| 1 | svc-seo-geo 허용표 항목 삭제 | 빨강 | 51/55 | 4 | 동일 / 복구 |
| 2 | 복귀 주소의 명시적 PreservedPaths::path 제거 | 초록 | 55/55 | 0 | 동일 / 복구 |
| 3 | phone을 출처와 무관하게 nullable로 변경 | 빨강 | 47/55 | 8 | 동일 / 복구 |
| 4 | privacy_agree 규칙 삭제 | 빨강 | 47/55 | 8 | 동일 / 복구 |
| 5 | web에서 CaptureContactUtm 제거 | 빨강 | 41/55 | 14 | 동일 / 복구 |
| 6 | UTM 255자 절단 제거 | 빨강 | 53/55 | 2 | 동일 / 복구 |
| 7 | UTM is_string 검사 제거 | 빨강 | 52/55 | 2 실패 + 오류 1 | 동일 / 복구 |
| 8 | 신규 라우트 5개를 seoSub 뒤로 이동 | 빨강 | 40/55 | 15 | 동일 / 복구 |
| 9 | PreservePublicUrls를 전역에서 web 뒤로 이동 | 빨강 | 0/1 | 1 | 동일 / 복구 |
| 10 | 서비스 문의에도 plan 반영 | 빨강 | 39/55 | 16 | 동일 / 복구 |
| 11 | 사이트맵 services에서 brand-analysis 제거 | 빨강 | 53/55 | 2 | 동일 / 복구 |

실험 2는 **“그 테스트는 ContactController의 이 명시적 wrapper 제거를 검출하지 않는다”**가 관찰 결론이다. 다만 실제 회귀를 만들어 놓고 초록이 된 경우와 구분해야 한다. 기존 `PreservedUrlGenerator::format()`이 route()의 주소를 이미 공개 주소로 바꿔, 지시서가 예상한 `/services/seo` 복귀가 발생하지 않았다. 해당 실험에서도 55/55와 직접 공개 주소 도착 검사가 유지됐다. 중복 호출의 삭제를 감지하지 않는다는 이유만으로 공개 복귀 동작 테스트가 무효라고 단정하지 않는다.

### 실험별 복구 증거

각 실험의 바로 전과 최종 복구 후 실행:

```sh
git status --short
git diff | shasum
```

| 실험 | 전 SHA-1 | 후 SHA-1 | status 원문 비교 |
|---|---|---|---|
| 1 | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 같음 |
| 2 | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 같음 |
| 3 | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 같음 |
| 4 | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 같음 |
| 5 | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 같음 |
| 6 | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 같음 |
| 7 | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 같음 |
| 8 | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 같음 |
| 9 | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 같음 |
| 10 | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 같음 |
| 11 | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 96a460c9b825d5882e9d186b6aa0742ed86dbffa | 같음 |

실험 1의 첫 복구 시도에서는 해시가 `bde4b068c3a4eb1554fbec6c878d865d80fc68b7`이어서 계속 진행하지 않고 파일을 원문 전체와 비교해 즉시 복구했다. 그 뒤 `96a460c9b825d5882e9d186b6aa0742ed86dbffa`로 돌아왔다. 나머지 실험은 최초 복구 검사부터 같았다.

최종적으로 ContactController, ContactUtm, bootstrap/app.php, routes/web.php, config/seo.php **5개 모두 실험 전 원문과 바이트 단위 동일**함을 별도로 확인했다.

### 실험 1. svc-seo-geo 허용표 항목 삭제

대상: `app/Http/Controllers/ContactController.php`  
실행: `php artisan test --filter='SeoServiceContactTest|SeoServicePagesTest|ContactUtmCaptureTest'`

변경 전:

```php
        'svc-seo-geo' => ['route' => 'services.seo.geo', 'anchor' => 'svc-contact', 'label' => 'GEO 서비스 페이지'],
```

변경 후:

```php
(해당 항목 삭제)
```

실제 출력:

```text
EXIT: 1
{"tool": "phpunit", "result": "failed", "tests": 55, "passed": 51, "assertions": 378, "duration_ms": 744, "failed": 4}
Tests\Feature\ContactUtmCaptureTest::test_service_form_submission_uses_previously_captured_utm :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "geo" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "geo" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_service_alerts_use_the_same_source_label_and_ignore_landing_plans with data set "geo" :: Failed asserting that two strings are equal.
```

### 실험 2. 복귀 주소의 명시적 PreservedPaths::path 제거

대상: `app/Http/Controllers/ContactController.php`  
실행: `php artisan test --filter='SeoServiceContactTest|SeoServicePagesTest|ContactUtmCaptureTest'`

변경 전:

```php
PreservedPaths::path(route($landing['route'], $landing['parameters'] ?? [], false))
```

변경 후:

```php
route($landing['route'], $landing['parameters'] ?? [], false)
```

실제 출력:

```text
EXIT: 0
{"tool": "phpunit", "result": "passed", "tests": 55, "passed": 55, "assertions": 397, "duration_ms": 679}
```

### 실험 3. phone을 출처와 무관하게 nullable로 변경

대상: `app/Http/Controllers/ContactController.php`  
실행: `php artisan test --filter='SeoServiceContactTest|SeoServicePagesTest|ContactUtmCaptureTest'`

변경 전:

```php
$landing ? 'required' : 'nullable'
```

변경 후:

```php
'nullable'
```

실제 출력:

```text
EXIT: 1
{"tool": "phpunit", "result": "failed", "tests": 55, "passed": 47, "assertions": 341, "duration_ms": 755, "failed": 8}
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "seo" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "aeo" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "geo" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "naver" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "technical" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "migration" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "ai-visibility" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "brand-analysis" :: Failed asserting that two strings are equal.
```

### 실험 4. privacy_agree 규칙 삭제

대상: `app/Http/Controllers/ContactController.php`  
실행: `php artisan test --filter='SeoServiceContactTest|SeoServicePagesTest|ContactUtmCaptureTest'`

변경 전:

```php
] + ($landing ? ['privacy_agree' => ['accepted']] : []));
```

변경 후:

```php
]);
```

실제 출력:

```text
EXIT: 1
{"tool": "phpunit", "result": "failed", "tests": 55, "passed": 47, "assertions": 373, "duration_ms": 588, "failed": 8}
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "seo" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "aeo" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "geo" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "naver" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "technical" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "migration" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "ai-visibility" :: Failed asserting that two strings are equal.
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "brand-analysis" :: Failed asserting that two strings are equal.
```

### 실험 5. web에서 CaptureContactUtm 제거

대상: `bootstrap/app.php`  
실행: `php artisan test --filter='SeoServiceContactTest|SeoServicePagesTest|ContactUtmCaptureTest'`

변경 전:

```php
$middleware->web(append: [CaptureContactUtm::class]);
```

변경 후:

```php
$middleware->web(append: []);
```

실제 출력:

```text
EXIT: 1
{"tool": "phpunit", "result": "failed", "tests": 55, "passed": 41, "assertions": 361, "duration_ms": 573, "failed": 14}
Tests\Feature\ContactUtmCaptureTest::test_public_entry_utm_reaches_a_later_contact_submission with data set #0 :: null does not match expected type "array".
Tests\Feature\ContactUtmCaptureTest::test_public_entry_utm_reaches_a_later_contact_submission with data set #1 :: null does not match expected type "array".
Tests\Feature\ContactUtmCaptureTest::test_public_entry_utm_reaches_a_later_contact_submission with data set #2 :: null does not match expected type "array".
Tests\Feature\ContactUtmCaptureTest::test_public_entry_utm_reaches_a_later_contact_submission with data set #3 :: null does not match expected type "array".
Tests\Feature\ContactUtmCaptureTest::test_public_entry_utm_reaches_a_later_contact_submission with data set #4 :: null does not match expected type "array".
Tests\Feature\ContactUtmCaptureTest::test_service_form_submission_uses_previously_captured_utm :: Failed asserting that null is identical to Array &0 [
Tests\Feature\ContactUtmCaptureTest::test_capture_merges_sanitized_values_and_ignores_other_query_keys :: Failed asserting that two arrays are equal.
Tests\Feature\ContactUtmCaptureTest::test_non_array_stored_utm_is_replaced_only_when_new_utm_exists :: 'unchanged' does not match expected type "array".
Tests\Feature\ContactUtmCaptureTest::test_a_request_without_utm_preserves_the_previous_capture :: null does not match expected type "array".
Tests\Feature\ContactUtmCaptureTest::test_public_url_redirect_keeps_query_and_utm_is_captured_on_arrival_through_contact :: null does not match expected type "array".
Tests\Feature\ContactUtmCaptureTest::test_admin_and_api_responses_keep_previously_captured_utm :: null does not match expected type "array".
Tests\Feature\ContactUtmCaptureTest::test_download_redirect_keeps_utm_for_a_later_contact_submission :: null does not match expected type "array".
Tests\Feature\ContactUtmCaptureTest::test_website_landing_keeps_its_source_plan_utm_and_session_cleanup :: Failed asserting that null is identical to Array &0 [
Tests\Feature\ContactUtmCaptureTest::test_resource_request_keeps_utm_unlock_and_cleanup_without_capturing_post_query :: Failed asserting that null is identical to Array &0 [
```

### 실험 6. UTM 255자 절단 제거

대상: `app/Services/Leads/ContactUtm.php`  
실행: `php artisan test --filter='SeoServiceContactTest|SeoServicePagesTest|ContactUtmCaptureTest'`

변경 전:

```php
mb_substr(trim($value), 0, 255)
```

변경 후:

```php
trim($value)
```

실제 출력:

```text
EXIT: 1
{"tool": "phpunit", "result": "failed", "tests": 55, "passed": 53, "assertions": 395, "duration_ms": 713, "failed": 2}
Tests\Feature\ContactUtmCaptureTest::test_capture_merges_sanitized_values_and_ignores_other_query_keys :: Failed asserting that two arrays are equal.
Tests\Feature\ContactUtmCaptureTest::test_contact_post_query_keeps_its_existing_merge_and_sanitization_behavior :: Failed asserting that two arrays are identical.
```

### 실험 7. UTM is_string 검사 제거

대상: `app/Services/Leads/ContactUtm.php`  
실행: `php artisan test --filter='SeoServiceContactTest|SeoServicePagesTest|ContactUtmCaptureTest'`

변경 전:

```php
is_string($value) && trim($value) !== ''
```

변경 후:

```php
trim($value) !== ''
```

실제 출력:

```text
EXIT: 2
{"tool": "phpunit", "result": "failed", "tests": 55, "passed": 52, "assertions": 391, "duration_ms": 946, "failed": 2, "errors": 1}
Tests\Feature\ContactUtmCaptureTest::test_capture_merges_sanitized_values_and_ignores_other_query_keys :: Expected response status code [200] but received 500.
Tests\Feature\ContactUtmCaptureTest::test_contact_post_query_keeps_its_existing_merge_and_sanitization_behavior :: Expected response status code [201, 301, 302, 303, 307, 308] but received 500.
Tests\Feature\ContactUtmCaptureTest::test_middleware_never_reads_or_writes_utm_session_for_uncaptured_requests with data set "empty and non-text values" :: trim(): Argument #1 ($string) must be of type string, array given
```

### 실험 8. 신규 라우트 5개를 seoSub 뒤로 이동

대상: `routes/web.php`  
실행: `php artisan test --filter='SeoServiceContactTest|SeoServicePagesTest|ContactUtmCaptureTest'`

변경 전:

```php
Route::get('/services/seo/naver', [PageController::class, 'seoNaver'])->name('services.seo.naver');
Route::get('/services/seo/technical', [PageController::class, 'seoTechnical'])->name('services.seo.technical');
Route::get('/services/seo/migration', [PageController::class, 'seoMigration'])->name('services.seo.migration');
Route::get('/services/seo/ai-visibility', [PageController::class, 'seoAiVisibility'])->name('services.seo.ai-visibility');
Route::get('/services/seo/brand-analysis', [PageController::class, 'seoBrandAnalysis'])->name('services.seo.brand-analysis');
Route::get('/services/seo/{sub}', [PageController::class, 'seoSub'])->name('services.seo.sub');
```

변경 후:

```php
Route::get('/services/seo/{sub}', [PageController::class, 'seoSub'])->name('services.seo.sub');
Route::get('/services/seo/naver', [PageController::class, 'seoNaver'])->name('services.seo.naver');
Route::get('/services/seo/technical', [PageController::class, 'seoTechnical'])->name('services.seo.technical');
Route::get('/services/seo/migration', [PageController::class, 'seoMigration'])->name('services.seo.migration');
Route::get('/services/seo/ai-visibility', [PageController::class, 'seoAiVisibility'])->name('services.seo.ai-visibility');
Route::get('/services/seo/brand-analysis', [PageController::class, 'seoBrandAnalysis'])->name('services.seo.brand-analysis');
```

실제 출력:

```text
EXIT: 1
{"tool": "phpunit", "result": "failed", "tests": 55, "passed": 40, "assertions": 317, "duration_ms": 946, "failed": 15, "risky": 5}
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "naver" :: Expected response status code [200] but received 500.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "technical" :: Expected response status code [200] but received 500.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "migration" :: Expected response status code [200] but received 500.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "ai-visibility" :: Expected response status code [200] but received 500.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "brand-analysis" :: Expected response status code [200] but received 500.
Tests\Feature\SeoServicePagesTest::test_explicit_routes_precede_the_legacy_wildcard with data set "naver" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServicePagesTest::test_explicit_routes_precede_the_legacy_wildcard with data set "technical" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServicePagesTest::test_explicit_routes_precede_the_legacy_wildcard with data set "migration" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServicePagesTest::test_explicit_routes_precede_the_legacy_wildcard with data set "ai-visibility" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServicePagesTest::test_explicit_routes_precede_the_legacy_wildcard with data set "brand-analysis" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "naver" :: Expected response status code [200] but received 404.
Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "technical" :: Expected response status code [200] but received 404.
Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "migration" :: Expected response status code [200] but received 404.
Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "ai-visibility" :: Expected response status code [200] but received 404.
Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "brand-analysis" :: Expected response status code [200] but received 404.
```

### 실험 9. PreservePublicUrls를 전역에서 web 뒤로 이동

대상: `bootstrap/app.php`  
실행: `php artisan test --filter=ContactUtmCaptureTest::test_public_url_redirect_keeps_query_and_utm_is_captured_on_arrival_through_contact`

변경 전:

```php
$middleware->prepend(PreservePublicUrls::class);
        // 어느 화면으로 들어와도 utm 을 세션에 담아 문의까지 따라가게 한다(SEO-SVC-01).
        $middleware->web(append: [CaptureContactUtm::class]);
```

변경 후:

```php
// 어느 화면으로 들어와도 utm 을 세션에 담아 문의까지 따라가게 한다(SEO-SVC-01).
        $middleware->web(append: [CaptureContactUtm::class, PreservePublicUrls::class]);
```

실제 출력:

```text
EXIT: 1
{"tool": "phpunit", "result": "failed", "tests": 1, "passed": 0, "assertions": 4, "duration_ms": 108, "failed": 1}
Tests\Feature\ContactUtmCaptureTest::test_public_url_redirect_keeps_query_and_utm_is_captured_on_arrival_through_contact :: Session has unexpected key [contact.utm].
```

### 실험 10. 서비스 문의에도 plan 반영

대상: `app/Http/Controllers/ContactController.php`  
실행: `php artisan test --filter='SeoServiceContactTest|SeoServicePagesTest|ContactUtmCaptureTest'`

변경 전:

```php
$request->input('source') === 'lp-website' ? $request->input('plan') : null
```

변경 후:

```php
$request->input('plan')
```

실제 출력:

```text
EXIT: 1
{"tool": "phpunit", "result": "failed", "tests": 55, "passed": 39, "assertions": 357, "duration_ms": 1235, "failed": 16}
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "seo" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "aeo" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "geo" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "naver" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "technical" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "migration" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "ai-visibility" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash with data set "brand-analysis" :: Failed asserting that two strings are identical.
Tests\Feature\SeoServiceContactTest::test_service_alerts_use_the_same_source_label_and_ignore_landing_plans with data set "seo" :: An expected request was not recorded.
Tests\Feature\SeoServiceContactTest::test_service_alerts_use_the_same_source_label_and_ignore_landing_plans with data set "aeo" :: An expected request was not recorded.
Tests\Feature\SeoServiceContactTest::test_service_alerts_use_the_same_source_label_and_ignore_landing_plans with data set "geo" :: An expected request was not recorded.
Tests\Feature\SeoServiceContactTest::test_service_alerts_use_the_same_source_label_and_ignore_landing_plans with data set "naver" :: An expected request was not recorded.
Tests\Feature\SeoServiceContactTest::test_service_alerts_use_the_same_source_label_and_ignore_landing_plans with data set "technical" :: An expected request was not recorded.
Tests\Feature\SeoServiceContactTest::test_service_alerts_use_the_same_source_label_and_ignore_landing_plans with data set "migration" :: An expected request was not recorded.
Tests\Feature\SeoServiceContactTest::test_service_alerts_use_the_same_source_label_and_ignore_landing_plans with data set "ai-visibility" :: An expected request was not recorded.
Tests\Feature\SeoServiceContactTest::test_service_alerts_use_the_same_source_label_and_ignore_landing_plans with data set "brand-analysis" :: An expected request was not recorded.
```

### 실험 11. 사이트맵 services에서 brand-analysis 제거

대상: `config/seo.php`  
실행: `php artisan test --filter='SeoServiceContactTest|SeoServicePagesTest|ContactUtmCaptureTest'`

변경 전:

```php
'/services/seo/brand-analysis',
```

변경 후:

```php
(해당 항목 삭제)
```

실제 출력:

```text
EXIT: 1
{"tool": "phpunit", "result": "failed", "tests": 55, "passed": 53, "assertions": 395, "duration_ms": 783, "failed": 2}
Tests\Feature\SeoServicePagesTest::test_explicit_routes_precede_the_legacy_wildcard with data set "brand-analysis" :: Failed asserting that an array contains '/services/seo/brand-analysis'.
Tests\Feature\SeoServicePagesTest::test_service_page_search_and_contact_contract with data set "brand-analysis" :: Failed asserting that '<?xml version="1.0" encoding="UTF-8"?>\n
```


## 4. 결함·게이트 미충족 및 영향

| 심각도 | 항목 | 재현/근거 | 영향 | 이번 변경과의 관계 |
|---|---|---|---|---|
| P1 | 검증 실패 응답의 외부 Referer 복귀 | D: 빈 phone + 외부 Referer → 302 외부 Location | “외부로 나가지 않는다” 계약 위반. 문의 오류 시 사이트를 이탈한다. | 기준 커밋의 잘못된 email에서도 동일. 기존 오류 복귀를 새 폼도 사용. |
| P2 | 홈·SEO title 중복 | L: 10페이지 title 9종, 기준 커밋에도 동일한 두 section | 지시서의 홈 포함 제목 고유성 게이트 실패 | 기존 문제. 원문 보존 정책과의 조정 판단 필요. |
| 확인 필요 | migration “새 경로 10개” 집계 범위 | N: 지정 공개 페이지 매핑 12개, 전체 15쌍 | 로컬 전수검증 수와 카피 수의 대응을 설명할 수 없음 | 신규 카피. 당시 운영의 10개 표본 목록은 미제시. |
| P3 | Pint 전체/변경 PHP 게이트 실패 | menu.php, 전체 실행 추가 2파일. 기준 원문에서도 동일 fixer | 요구한 포맷 게이트 미충족 | 기존 지적. 신규 백엔드 PHP 11개는 통과. |
| P2 보조 관찰 | Referer 없는 오류가 홈으로 복귀 | D: Location=http://localhost | 서비스 화면의 입력 오류/재입력 흐름을 잃는다. | 기본 오류 복귀 동작. 지시서는 행선지 기록만 요구. |

새로운 데이터 손실·중복 전환·새로운 XSS/CSV 수식 주입·신규 5개 페이지 404/500은 최종 로컬 검증에서 재현하지 못했다. 이것을 검증하지 않은 운영 환경의 안전성까지 확장하지 않는다.

## 5. 미검증 항목과 완료 경계

- 외부 네트워크, 운영 도메인·DB·세션/프록시·캐시·MySQL·배포 상태.
- 실제 Slack 수신과 실 브라우저 GA4 전송. HTML 안 성공 이벤트의 일회성 생성까지만 확인했다.
- 모바일/실기기 레이아웃·포커스·JS 실행. 요청/DOM 기반 화면 검증을 수행했으며 브라우저 조작은 하지 않았다.
- 외부 링크 도착지, 공식 문서의 최신 사실, 운영에서 수집했다는 10개 경로 표본.
- 동적 DB 콘텐츠 전수·모든 CSV 필드/모든 스프레드시트 제품의 안전성.
- 완료 직전 생긴 미추적 화면 조각 7개 및 이후 병행 변경. 파일 목록은 마지막 status 원문에 남겼다.
- 최종 승인·수정·배포는 하지 않았다. 검증관이 확인한 불합격 근거를 반환한다.

## 6. 세션 전체 diff 보존과 정리

작업 시작 실제 `git diff | shasum`:

```text
b42d81007ee3d644083e062fe42f721de8b71baa  -
```

임시 파일 정리 후 실제 출력:

```sh
git diff | shasum
git diff -- . ':!docs/collab/QUEUE.md' | shasum
git diff --numstat -- docs/collab/QUEUE.md
git diff --check
```

```text
96a460c9b825d5882e9d186b6aa0742ed86dbffa  -
b42d81007ee3d644083e062fe42f721de8b71baa  -
1       0       docs/collab/QUEUE.md
```

diff --check는 종료 코드 0, 출력 없음. 요청 큐의 추가 행은 `Q-044 | 2026-12-09 14:20 | Claude→Codex` 공지였다. 내가 갱신하지 않았으며 그대로 보존했다. 모든 실험은 이 큐 변경 이후에 시작해 각각 전후 전체 diff가 같았다.

임시 검증 클래스·기준 커밋 복사본·본문 추출·JSONL 관찰 출력과 임시 폴더는 모두 제거했다. 테스트 구현을 영구 추가하거나 제품 코드를 고치지 않았다.

결과 문서 저장 후 최종 조회 명령과 실제 출력:

```sh
git status --short
git diff | shasum
git diff -- . ':!docs/collab/QUEUE.md' | shasum
git diff --check
```

```text
 M bootstrap/app.php
 M docs/collab/QUEUE.md
 M public/css/jc-svc.css
 M public/llms.txt
 M resources/views/partials/jc/menu.php
 M resources/views/partials/jc/svc-contact.blade.php
 M resources/views/seo/llms.blade.php
 M resources/views/services/seo.blade.php
 M resources/views/services/seo/aeo.blade.php
 M resources/views/services/seo/geo.blade.php
 M resources/views/services/seo/migration.blade.php
 M resources/views/services/seo/naver.blade.php
 M resources/views/services/seo/technical.blade.php
 M tests/Feature/ContactUtmCaptureTest.php
?? docs/SEO-SVC-01-VERIFY-RESULT.md
?? docs/SPEC-CODEX-SEO-SVC-01-VERIFY.md
?? resources/views/partials/jc/fig/seo-ai-visibility.blade.php
?? resources/views/partials/jc/fig/seo-brand-analysis.blade.php
?? resources/views/partials/jc/fig/seo-migration.blade.php
?? resources/views/partials/jc/fig/seo-naver.blade.php
?? resources/views/partials/jc/fig/seo-route.blade.php
?? resources/views/partials/jc/fig/seo-technical.blade.php
?? resources/views/partials/jc/svc-freecheck.blade.php
96a460c9b825d5882e9d186b6aa0742ed86dbffa  -
b42d81007ee3d644083e062fe42f721de8b71baa  -
```

위 status의 기존 변경·추가된 화면 조각은 보존했다. 이 검증 세션이 최종적으로 새로 남긴 파일은 `docs/SEO-SVC-01-VERIFY-RESULT.md` 하나다.
