# SEO-SVC-02 구현 결과 — 테스트 계약 고정

- 담당: Codex — 지정 테스트 구현·실행 증거 반환. Claude의 별도 검증·최종 판정은 남아 있다.
- 작업 시각: 2026-12-09 14:57 KST 기준 최종 실행.
- 작업 폴더: `/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website`.
- 실제 브랜치: `wip/2026-12-09-seo-services`.
- 실제 시작 HEAD: `a028a06b0ccf013f1fec7a9d4b8e76c8853df3cf`. 지시서에 적힌 `3a12021`과 달랐다. 브랜치·HEAD를 바꾸지 않고 시작 시점의 미커밋 변경을 기준으로 보존했다.
- 메타·기존 구역 원문 비교 기준: `e7474f6`의 `resources/views/services/seo.blade.php`를 읽기 전용으로 확인했다.
- 실행 환경: 로컬 PHP 8.5.8, PHPUnit 설정의 SQLite `:memory:`, 배열 세션·캐시.

## 1. 변경 파일과 범위

| 파일 | 변경 내용 |
|---|---|
| `tests/Feature/SeoServiceContactTest.php` | 서비스 8개 데이터셋의 입력 오류 복귀 기대값에 `#svc-contact` 추가. 302와 세션 오류 단언을 유지하고 Location을 직접 비교. |
| `tests/Feature/WebsiteLandingTest.php` | 입력 오류를 다루는 기존 함수 2개의 복귀 기대값에 `#lp-contact` 추가. 총 POST 3곳의 Location을 직접 비교. 기존 오류 안내·비문자 입력·저장 방지·일반 문의 성공 단언 유지. |
| `tests/Feature/ContactErrorReturnTest.php` | 신규 145개 데이터셋: 허용 source 9개 × Referer 6종(54), 일반 문의 source 4종 × Referer 13종(52), Turnstile 복귀 대상 12종 × 실패 3종(36), 실제 요청 호스트 3종. |
| `tests/Feature/SeoServiceVisualsTest.php` | 신규 39개 데이터셋: 무료 진단 링크·홈 폼·히어로·그림·문의 폼·허브 구역·FAQ·메타·canonical·링크·문구 회귀. |
| `docs/SEO-SVC-02-IMPL-RESULT.md` | 이 반환물. |

`tests/Feature/SeoKeywordViewsTest.php`에는 `/seo/`의 FAQ 개수를 고정한 데이터셋이 없으므로 지시서대로 수정하지 않았다. 기존 GEO FAQ 10개 검사는 그대로 사용한다.

기존 파일 diff 집계:

```text
3       2       tests/Feature/SeoServiceContactTest.php
12      10      tests/Feature/WebsiteLandingTest.php
```

핵심 기대값 변경:

```diff
- ->assertRedirect($path)->assertSessionHasErrors([$field]);
+ $response->assertStatus(302)->assertSessionHasErrors([$field]);
+ $this->assertSame(url($path).'#svc-contact', $response->headers->get('Location'));

- ->assertRedirect('/lp/website')
+ $response->assertStatus(302);
+ $this->assertSame(url('/lp/website').'#lp-contact', $response->headers->get('Location'));
```

변경 이유는 계약 A의 확정된 오류 복귀 주소가 공개 주소와 폼 조각을 포함하기 때문이다. `assertRedirect()` 불일치 시 프로젝트의 오류 렌더러가 `Call to a member function all() on array`를 내므로, 상태와 Location을 분리해 실제 주소 차이가 드러나게 했다. 성공 복귀 테스트는 변경하지 않았다.

시작 시 존재하던 제품 변경 14개와 미추적 지시서를 포함해 Git 추적·미추적 파일 958개의 SHA-256을 메모리에 기록하고 작업 후 비교했다. 결과 문서 저장 전 차이는 위 테스트 4개뿐이었다. 제품 코드·기존 다른 파일의 바이트 변경은 없었다. 결과 문서 저장 후 허용된 5개 파일만 차이가 있는지도 재확인했다.

`app/**`, `resources/**`, `public/**`, `routes/**`, `config/**`, `bootstrap/**`, `database/**`를 수정하지 않았다. `.env` 직접 열람, 폴더 밖 파일 수정, 큐·대시보드 수정, 커밋·푸시·브랜치 변경·stash·reset·배포는 하지 않았다.

## 2. 실행 명령과 실제 출력

### 2-1. 수정 전 기존 오류 재현

```sh
php artisan test --filter='SeoServiceContactTest|WebsiteLandingTest'
```

종료 코드 `2`. 실제 JSON의 요약 필드:

```json
{"tool":"phpunit","result":"failed","tests":37,"passed":27,"assertions":314,"duration_ms":573,"errors":10}
```

실제 `error_details`의 테스트 이름 10개:

```text
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "seo"
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "aeo"
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "geo"
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "naver"
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "technical"
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "migration"
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "ai-visibility"
Tests\Feature\SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent with data set "brand-analysis"
Tests\Feature\WebsiteLandingTest::test_landing_requires_phone_and_consent_but_the_general_form_does_not
Tests\Feature\WebsiteLandingTest::test_landing_still_opens_after_non_text_values_are_rejected
```

10개 메시지는 모두 다음과 같았다:

```text
Call to a member function all() on array
```

### 2-2. 새 테스트 최초 실행과 보조 기대값 교정

```sh
php artisan test --filter='ContactErrorReturnTest|SeoServiceVisualsTest|SeoServiceContactTest|WebsiteLandingTest'
```

종료 코드 `1`. 실제 요약 필드:

```json
{"tool":"phpunit","result":"failed","tests":220,"passed":216,"assertions":3113,"duration_ms":2446,"failed":4}
```

실패는 모두 `ContactErrorReturnTest::test_general_errors_use_only_same_host_http_paths_or_the_public_contact_page`의 `origin only` 데이터셋이었다. source는 각각 `null`, `svc-seo-unknown`, `https://evil.example/x`, `['svc-seo']`였다.

```text
Expected: http://localhost/
Actual:   http://localhost
```

보조 입력 `Referer: https://localhost`에는 원래 경로·쿼리가 없다. Laravel URL 생성기는 이 origin을 후행 `/` 없이 정규화하므로 해당 기대값을 `http://localhost`로 바로잡았다. 명시된 공개 주소 `/contact-us/`, `/seo/`와 모든 폼 조각은 정확한 문자열 단언을 유지한다. 이 차이는 외부 복귀나 잘못된 화면 이동을 재현한 제품 결함이 아니다.

### 2-3. 최종 전체 테스트

```sh
php artisan test
```

종료 코드 `0`. **최종 실제 출력 전체**:

```json
{"tool":"phpunit","result":"passed","tests":599,"passed":599,"assertions":33374,"duration_ms":12732}
```

성공 출력에는 `failures`와 `error_details` 필드가 없으며 실패 목록도 없다. 새 테스트는 184개다. 이전 입력값의 연락처·source·plan·동의값까지 단언을 보강한 최종 파일로 실행한 결과다.

그 전 전체 실행도 종료 코드 `0`이었다:

```json
{"tool":"phpunit","result":"passed","tests":599,"passed":599,"assertions":32872,"duration_ms":11043}
```

### 2-4. 최종 Pint

```sh
./vendor/bin/pint --test tests/Feature/SeoServiceContactTest.php tests/Feature/WebsiteLandingTest.php tests/Feature/ContactErrorReturnTest.php tests/Feature/SeoServiceVisualsTest.php
```

종료 코드 `0`. 실제 출력 전체:

```json
{"tool":"pint","result":"passed"}
```

### 2-5. 변경 범위 확인

```sh
git diff --check
git diff --numstat -- tests/Feature/SeoServiceContactTest.php tests/Feature/WebsiteLandingTest.php
git status --short
```

`git diff --check`: 종료 코드 `0`, 출력 없음. 기존 제품 변경이 있는 작업 폴더라 `git status` 전체를 이번 변경으로 간주하지 않았다. 시작 때 기록한 경로별 SHA-256과 비교한 이번 변경 목록:

```text
tests/Feature/SeoServiceContactTest.php
tests/Feature/WebsiteLandingTest.php
tests/Feature/ContactErrorReturnTest.php
tests/Feature/SeoServiceVisualsTest.php
docs/SEO-SVC-02-IMPL-RESULT.md
```

## 3. 계약과 테스트 대응표

아래 `ContactErrorReturnTest`를 `Contact`, `SeoServiceVisualsTest`를 `Visuals`로 표기한다. 데이터셋 수를 포함한 실행 수이며 독립 검증의 합격 판정은 아니다.

| 계약 | 테스트 함수 | 무엇이 깨지면 실패하는가 |
|---|---|---|
| A: 허용 source 9개, Referer와 무관한 공개 주소·조각 | `Contact::test_allowed_sources_return_to_the_public_form_despite_the_referer` (54) | 서비스·랜딩 중 하나라도 오류 복귀가 다른 화면·조각 없는 주소·외부 주소가 되면 실패. 정상·다른 내부 화면·헤더 없음·외부·프로토콜 상대·역슬래시 Referer를 각각 검사. |
| A: 일반 문의와 허용표 밖 source | `Contact::test_general_errors_use_only_same_host_http_paths_or_the_public_contact_page` (52) | 같은 호스트 HTTP/HTTPS의 경로·쿼리가 사라지거나, 외부·호스트 위장·다른 프로토콜·위험 경로·헤더 없음에서 `/contact-us/` 이외로 복귀하면 실패. |
| A: ValidationException, Turnstile 포함 | `Contact::test_turnstile_errors_keep_the_same_return_and_old_input_contract` (36) | 토큰 거절·토큰 없음·검증 서버 503에서 복귀 규칙이나 Turnstile 오류가 사라지면 실패. 9개 허용 source와 일반 문의 3경로 검사. |
| A: 실제 요청 호스트 유지 | `Contact::test_error_location_keeps_the_actual_request_host` (3) | 설정의 공개 호스트나 Referer 호스트가 실제 요청 호스트를 덮어쓰면 실패. HTTPS `forms.example.test` 요청과 `seo.public_url`을 분리. |
| A: 오류·이전 입력·미저장 | 위 Contact 함수 전부의 `assertErrorReturn()` | 302, 오류 필드, 이전 입력의 이름·회사·이메일·연락처·서비스·내용·source·plan·동의값(제출된 필드만), 요청 호스트를 검사. leads가 저장되거나 성공 flash가 생겨도 실패. |
| A: 기존 입력 오류 계약 갱신 | `SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent`, `WebsiteLandingTest::test_landing_requires_phone_and_consent_but_the_general_form_does_not`, `WebsiteLandingTest::test_landing_still_opens_after_non_text_values_are_rejected` | 연락처·동의 오류, 폼 조각, 비문자 오류 후 화면·기존 입력 보존, 일반 문의의 기존 성공 동작 중 하나가 깨지면 실패. |
| A: 성공 복귀·세션 불변 | 기존 `SeoServiceContactTest::test_service_inquiries_return_directly_to_the_public_form_with_flash`, `WebsiteLandingTest::test_landing_inquiry_is_tagged_and_returns_to_the_landing_form` 및 전체 기존 테스트 | 성공 시 공개 폼 복귀·저장값·성공 flash가 달라지면 기존 테스트가 실패. 수정하지 않음. |
| B: 무료 진단 띠 1개·외부/내부 링크 각 1개 | `Visuals::test_free_check_band_hero_button_and_local_navigation` (8) | `section#free-check` 중복·누락, 닥터SEO href·버튼 글자·자가진단 공개 주소가 달라지면 실패. |
| B: 히어로 7쪽 버튼 1개·GEO 0개, local-nav 링크 1개 | 위 함수 (8) | 페이지별 개수나 `#free-check` 링크가 달라지면 실패. |
| B: 모든 닥터SEO 첫 화면 링크의 새 창·noopener | 위 함수와 홈 테스트의 `assertDocseoLinkAttributes()` | 페이지 내 어느 `a[href="https://docseo.co.kr/"]`든 `target="_blank"` 또는 `rel` 토큰 `noopener`가 빠지면 실패. |
| B: 홈 jc-tool 외부 링크·기존 자가진단 폼 | `Visuals::test_home_keeps_the_local_check_form_and_adds_the_external_diagnostic_button` | 링크 개수·문구·속성, 폼의 action·GET·필수 URL 입력·제출 버튼이 깨지면 실패. |
| C: 8쪽 미디어 히어로·figure 직계 SVG·h1 | `Visuals::test_hero_illustration_leading_figure_and_contact_form_remain_single` (8) | hero 클래스·figure·직계 SVG·aria-hidden 또는 페이지 h1 개수가 달라지면 실패. |
| C: 히어로 다음 그림, local-nav 앞 1개 | 위 함수 (8) | 히어로 다음 첫 section이 `jf`가 아니거나 local-nav 앞에 해당 그림이 없거나 중복되면 실패. 허브 뒤쪽 `seo-route`는 별도로 검사. |
| C: 본문 그림 5곳 | `Visuals::test_inline_figures_are_inside_their_designated_sections` (5) | technical `tc-audit`, migration `mg-timeline`, AI visibility `av-record`, SEO `seo-engines`·`seo-terms` 안의 `div.jf.jf--in` 개수가 1이 아니면 실패. |
| C: seo-route 링크 8개·내부 주소·200 | `Visuals::test_seo_route_figure_has_eight_internal_links_that_resolve_with_at_most_one_301` | section/class·링크 수가 달라지거나 외부 주소·404/500·302·2번 이상 리다이렉트가 생기면 실패. 301은 한 번만 허용. |
| D: 기존 구역 10개와 새 구역 5개 | `Visuals::test_seo_hub_keeps_existing_sections_and_adds_all_five_new_sections` | `seo-problem`부터 `seo-faq`까지 기존 구역(`seo-drseo` 포함) 또는 새 5개 구역의 누락·중복 시 실패. |
| D: SEO FAQ 10개·JSON-LD 순서·원문 5개 | `Visuals::test_visible_faq_questions_match_the_schema_count_and_order`의 seo 데이터셋 | 화면과 FAQPage가 각각 10개가 아니거나 순서·첫 5개 질문의 원문이 달라지면 실패. JSON 파싱도 엄격하게 수행. |
| D: 기준 title·description 불변 | `Visuals::test_seo_hub_title_description_and_canonical_keep_the_baseline_values` | `e7474f6`에서 확인한 원문과 정확히 다르면 실패. 현재 제품에서 기대값을 추출하지 않음. |
| D: 중복 id·페이지 내 조각·전체 내부 링크 | `Visuals::test_seo_hub_ids_fragments_and_all_internal_links_are_valid` | 페이지 전체 id 중복, 같은 페이지를 가리키는 비어 있지 않은 조각의 대상 누락, 내부 링크의 200 도달 실패 시 실패. 헤더·푸터도 포함. |
| D: 금액·약속 표현 금지 | `Visuals::test_new_seo_sections_do_not_publish_prices_or_ranking_promises` (5) | scope·cost에 숫자+원/만원, 새 5개 구역에 `보장합니다`·`약속합니다`·`1위`(사이 공백 포함)가 나오면 실패. `보장하지 않습니다`·`약속하지 않습니다`는 이 금지식에 걸리지 않음. |
| E: 8쪽 200·h1·문의 폼 1개 | 위 8쪽 page helper·히어로/문의 폼 테스트 | 페이지 응답·h1·`svc-contact` 구역과 내부 form의 개수가 깨지면 실패. |
| E: canonical 불변 | 허브 메타 테스트, `Visuals::test_aeo_and_geo_canonicals_keep_their_public_paths`, 기존 `SeoServicePagesTest::test_service_page_search_and_contact_contract` | SEO·AEO·GEO·신규 5쪽의 기존 공개 canonical과 다르면 실패. 기존 신규 5쪽 테스트는 수정하지 않음. |
| E: 나머지 FAQ 화면/스키마 일치 | 위 FAQ 함수의 aeo·naver·technical·migration·ai-visibility·brand-analysis 데이터셋, 기존 `SeoKeywordViewsTest::test_faq_schema_matches_the_fixed_count_and_visible_questions`의 geo 데이터셋 | 화면과 FAQPage의 수·질문 순서가 다르면 실패. 기존 GEO 검사는 중복 작성하지 않음. |

## 4. 제품 결함과 재현 절차

최종 구현 테스트를 계약대로 실행한 범위에서는 **제품 코드 실패 항목이 재현되지 않았다**. 제품 코드를 고치지 않았다. 처음의 기존 테스트 10건은 변경된 복귀 주소를 반영하지 않은 기대값 문제였고, 새 테스트 최초 실행의 4건은 위에 기록한 경로 없는 origin의 표기 기대값 교정이었다.

독립 검증에서 각 분기를 다시 재현할 명령:

```sh
php artisan test --filter=ContactErrorReturnTest
php artisan test --filter=SeoServiceVisualsTest
php artisan test --filter='SeoServiceContactTest|WebsiteLandingTest|SeoKeywordViewsTest|SeoServicePagesTest'
```

오류 복귀 테스트는 POST에 Referer 문자열만 넣는다. `evil.example`로 이동하거나 네트워크 요청을 보내지 않는다. 닥터SEO는 렌더링된 href·문구·target·rel만 검사한다. Turnstile은 `Http::fake()`의 거절·503 응답을 사용하며 신규 테스트는 `Http::preventStrayRequests()`로 실제 HTTP 호출을 차단한다.

## 5. 미검증 항목과 인계

- 이 문서는 구현 세션의 테스트 실행 증거다. 별도 세션의 독립 검증과 Claude의 최종 합격 판정은 수행하지 않았다.
- 제품 방어 코드의 무력화 실험은 수행하지 않았다. 이번 지시서·사용자 지시가 제품 코드 수정을 금지했으며, 검증은 별도 세션이 맡는다.
- 브라우저 시각 품질·반응형 배치·JS·실기기 조작은 미검증이다. 이번 테스트는 Laravel 요청·DOM·세션·격리 DB 계약을 검사한다.
- 운영 서버·실제 PHP 배포 버전·MySQL·프록시·운영 캐시·실제 Turnstile·Slack 수신·외부 링크 도착지는 미검증이다. 외부 요청·배포 없이 로컬에서 실행했다.
- 내부 칼럼 링크는 기존 `InsightCategorySeeder`·`KeywordInsightSeeder`·`GeoAeoInsightSeeder`로 격리된 테스트 DB에 원고를 넣고 검사했다. 운영 DB의 시딩 상태를 증명하지 않는다.
- 금액·약속 문구 검사는 계약에 지정된 표현과 공백 변형을 검사한다. 자연어의 모든 우회 표현을 판별하는 검사는 아니다.
- 이전 검증 문서 L절의 홈/SEO 제목 중복을 이번에 수정하거나 고유성 게이트로 추가하지 않았다. 이번 계약 D는 SEO 허브의 기존 title·description 보존이다.
