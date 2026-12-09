# SPEC-CODEX-SEO-SVC-01-VERIFY — SEO-SVC-01 독립 검증 지시서

- 작성: Claude, 2026-12-09 · 대상 작업: `docs/SPEC-CODEX-SEO-SVC-01.md`(구현 지시서), `docs/SEO-SVC-01-IMPL-RESULT.md`(구현 세션 반환물)
- 작업 폴더: `/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website` · 브랜치 `wip/2026-12-09-seo-services` · 기준 커밋 `e7474f6`
- 너는 **구현 세션과 다른 세션의 검증관**이다. 구현 세션의 「통과」는 믿지 말고 직접 실행해 확인한다.

## 0. 절대 규칙

1. **고치지 마라. 판정과 근거만 낸다.** 결함을 찾으면 재현 방법·실제 출력·원인 추정을 적고 끝낸다. 코드를 다듬거나 테스트를 보강하지 않는다.
2. 유일한 예외는 6절의 **테스트 무력화 실험** — 방어 코드를 잠깐 되돌렸다가 **반드시 원상복구**한다. 실험 전후에 `git status --short` 와 `git diff | shasum` 을 찍어 **똑같음**을 증명한다. 다르면 그 사실을 결과 맨 위에 적는다.
3. 검증용으로 필요한 임시 스크립트·임시 테스트는 저장소 밖(예: `$TMPDIR`)에 두거나, 저장소 안에 만들었다면 끝나기 전에 지운다. 결과 문서 하나만 남긴다.
4. `.env` 는 열지 않는다. 외부 네트워크 호출 금지. 커밋·브랜치 변경·stash·reset 금지.
5. 화면(`resources/views/**`)·CSS 는 Claude 가 썼다. 이것도 검증 대상이다(읽기·요청만, 수정 금지).
6. 「잘 됐다」는 문장만 쓰지 않는다. 모든 판정에 **실행한 명령과 실제 출력**을 붙인다. 확인하지 못한 것은 「미검증」으로 적는다.

## 1. 구현 뒤에 Claude 가 바꾼 것 (알고 시작한다)

- `bootstrap/app.php`: 구현 세션이 `PreservePublicUrls` 를 전역 맨 앞에서 `web` 묶음 뒤쪽으로 옮겼는데, **Claude 가 전역 맨 앞(`prepend`)으로 되돌렸다.** 이유: 공개 주소 301 은 검색에 중요한 경로라 세션·쿠키를 만들기 전에, 라우트에 걸리지 않는 주소에도 예전처럼 동작해야 한다. 이동이 쿼리를 그대로 들고 가므로 utm 은 도착한 주소의 GET 에서 담으면 된다. `CaptureContactUtm` 만 `web` 묶음에 남겼다.
- `tests/Feature/ContactUtmCaptureTest.php`: 위에 맞춰 테스트 하나를 고쳤다(`test_public_url_redirect_keeps_query_and_utm_is_captured_on_arrival_through_contact` — 301 응답에서는 세션에 utm 이 없고, 도착한 주소에서 담긴다).
- 화면: 새 서비스 페이지 5개, 공용 문의 폼 조각 `partials/jc/svc-contact.blade.php`, 기존 `/seo/`·AEO·GEO 페이지의 마지막에 문의 폼, 메뉴·llms 연결.

이 판단 자체가 틀렸다고 보면 그렇게 판정하고 근거를 댄다.

## 2. 먼저 돌릴 것

- `php artisan test` 전체(출력은 JSON 한 덩어리 — 요약 필드와 실패 목록만 뽑는다). 기대: 415개 전부 통과.
- `./vendor/bin/pint --test` — 이번에 바뀐 PHP 파일(`git diff --name-only e7474f6 -- '*.php'` + 새 파일)에 지적이 없는지.
- `git diff --stat e7474f6` 로 바뀐 파일 전체를 보고, 지시서 범위를 벗어난 변경이 있는지.

## 3. 공격 시나리오 — 문의 접수 (`contact.store`)

테스트 코드로 재현한다(임시 테스트를 써서 돌리고 지운다). 요청 제한·허니팟은 `withoutMiddleware([ProtectAgainstSpam::class, ThrottleRequests::class])`.

A. **되돌아가기 주소 조작.** `source` 에 아래 값을 넣어 접수했을 때, 응답의 `Location` 이 **우리 사이트의 일반 문의 주소**여야 한다. 외부 주소·받은 값이 들어간 주소로 가면 실패.
   `https://evil.example/` · `//evil.example` · `/\evil.example` · `svc-seo-geo/../../admin` · `SVC-SEO-GEO`(대문자) · `svc-seo-geo%00` · `['svc-seo-geo']`(배열) · 300자 문자열 · `lp-website#x`
   그리고 `redirect`·`next`·`_previous`·`return_to` 같은 값을 같이 보내도 무시되는지.
B. **서버 검증 우회.** 서비스 출처 8개에서: `phone` 누락·빈 값·공백만, `privacy_agree` 누락·`0`·`no`·배열, `service_interest` 목록 밖 값·배열, `message` 2001자, `name` 256자, `email` 형식 오류 → 전부 거절, `leads` 0건. 반대로 일반 문의(출처 없음)는 예전처럼 `phone` 없이 접수되는지.
C. **접수 안내가 실제 화면에 보이는가.** 구현 세션의 테스트는 도착 화면을 `contact` 뷰로 바꿔서 확인했다 — **진짜 화면으로** 다시 확인한다. 출처 8개 각각: 접수 → `Location` 따라가기 → 200 → 본문에 「문의가 접수됐습니다」와 `generate_lead` 스크립트(`form_type` 이 그 출처 값)가 있다. 같은 주소를 한 번 더 열면 안내와 스크립트가 **없다**(전환 이벤트가 두 번 나가면 안 된다). `svc-seo` 는 `/seo/#svc-contact` 로 한 번에 가는지(중간 301 없음).
D. **입력 오류로 되돌아올 때.** 서비스 페이지 폼에서 오류가 나면 그 서비스 페이지로 되돌아와 한국어 오류 문구(「연락처를 입력해 주세요.」 등)와 「입력한 내용을 다시 확인해 주세요.」가 보이고 입력값이 남는다. `Referer` 가 없을 때·외부 사이트일 때 어디로 가는지도 적는다(외부로 나가면 실패).
E. **문의 내용의 출처 표시.** 저장된 `leads.message` 첫 줄이 표의 이름과 같은지, 서비스 출처에서 `plan` 값을 보내도 표시·알림에 들어가지 않는지, 슬랙 알림(`Http::fake`)의 출처 이름이 맞는지, 알림 본문에 이름·연락처가 기본값에서 빠지는지(기존 정책 유지).

## 4. 공격 시나리오 — 유입 정보(utm)

F. `/services/seo/geo?utm_source=x&utm_medium=cpc` 로 들어온 뒤 `/contact-us/` 에서 접수 → `leads.utm` 에 두 값. 서비스 페이지 폼으로 접수해도 같다. 접수 뒤 세션의 `contact.utm` 이 비는지.
G. 값 처리: `utm_source[]=a`(배열) · 빈 값 · 공백만 · 300자 · `<script>alert(1)</script>` · `=HYPERLINK("http://x")` · 줄바꿈이 든 값. 저장 규칙(문자열만·빈 값 버림·255자)이 지켜지는지, 그리고 그 값이 **관리자 문의 목록 화면과 CSV 내려받기**에서 어떻게 나오는지(화면에서 스크립트로 실행되면 실패. CSV 수식 주입은 이번 변경으로 새로 생긴 문제인지 원래 있던 문제인지 구분해 보고).
H. utm 없는 GET 은 세션의 `contact.utm` 을 만들지도 지우지도 않는다. 두 번 방문(1차 `utm_source=a&utm_campaign=c1`, 2차 `utm_source=b`) → `{utm_source: b, utm_campaign: c1}`. HEAD·POST 요청의 쿼리는 미들웨어가 담지 않는다(POST 는 `contact.store` 의 기존 처리만).
I. 다섯 키 밖의 값(`gclid`·`fbclid`·`utm_id`)은 저장되지 않는다.

## 5. 공격 시나리오 — 주소·라우트·화면 (회귀가 가장 위험한 곳)

J. **공개 주소 보존 회귀.** 기준 커밋과 지금을 비교한다(`git stash` 금지 — `git worktree` 도 만들지 말고, `git show e7474f6:bootstrap/app.php` 로 예전 내용을 읽어 차이를 따진 뒤 지금 코드에 요청을 보내 확인). 아래가 모두 맞아야 한다.
   - 원주소 12개가 200: `/seo/` `/seo-backlinks/` `/wordpress-agency/` `/naver-place-marketing/` `/naver-shopping-marketing/` `/kakao-gift/` `/coupang/` `/about-us/` `/contact-us/` `/blog/` `/blog/seo/` `/blog/link-building/`
   - 새 경로 → 원주소 한 번에 301, 쿼리 보존: `/services/seo?utm_source=x` → `/seo/?utm_source=x` 등 10쌍(`config/seo.php` 의 legacy 표).
   - **301 응답에 세션 쿠키(`Set-Cookie`)가 없다.** 있으면 실패(이동 응답에서 세션을 열지 않기로 했다).
   - 끝 슬래시 없는 원주소(`/seo`)의 동작, 없는 주소의 404·410 동작이 기존 테스트대로인지.
   - `PreservePublicUrls` 가 전역 미들웨어 목록 맨 앞에 있는지(`php artisan route:list -v` 나 커널 조회로 증명).
K. **라우트.** 새 주소 5개가 `seoSub` 와일드카드에 먹히지 않는다. 기존 `/services/seo/naver-place` 등(→ 원주소 301)은 그대로. `/services/seo/없는값` 은 기존과 같은 404. `/services/seo/naver/`(끝 슬래시)·`/services/seo/Naver`(대문자)의 응답을 적는다.
L. **화면 8개**(새 5개 + `/seo/`·`/services/seo/aeo`·`/services/seo/geo`): 각각
   - `id="svc-contact"` 구역이 정확히 1개, 폼의 `action` 이 문의 접수 공개 주소, 숨은 `source` 값이 표와 같고, CSRF 토큰과 허니팟 칸이 있다.
   - 본문(`#main`) 안의 `details > summary` 개수 = FAQPage 구조화 데이터의 질문 개수 = 화면의 질문 개수.
   - `h1` 1개, `<title>`·메타 설명이 8개끼리, 그리고 홈·`/contact-us/` 와도 서로 다르다. canonical 이 자기 공개 주소.
   - 화면 안의 모든 내부 링크(`href`)가 200 이거나 한 번의 301 뒤 200 이다(깨진 링크 0). `#` 으로 시작하는 링크는 같은 화면에 그 `id` 가 있다.
   - 구조화 데이터(JSON-LD)가 전부 문법상 유효하고, Service·BreadcrumbList 가 새 5개에도 나온다.
M. **사이트맵·llms.** 서비스 사이트맵에 새 주소 5개가 정확히 한 번씩. `/llms.txt`(라우트)와 `public/llms.txt` 양쪽에 다섯 주소가 있다. 메뉴(헤더·모바일)에 다섯 링크가 나오고 모든 공개 화면이 500 없이 열린다(메뉴는 모든 화면에 들어가므로 라우트 이름 하나만 틀려도 전부 깨진다).
N. **카피 사실 점검(읽기).** 새 화면 5개의 본문에서 ① 순위·노출·추천을 보장하는 표현 ② 근거 없는 수치·고객 사례 ③ 다른 회사 이름·도구 이름(HDRN, BEOX, BEO, 위커프 등)이 있는지 찾는다. `migration` 화면의 「기존 주소 12개」「새 경로 10개」는 J 에서 네가 센 숫자와 맞는지 대조한다.

## 6. 테스트 무력화 실험 (하나씩, 매번 원상복구)

방어 코드를 아래처럼 잠깐 되돌리고 관련 테스트를 돌려 **빨개지는지** 본다. 초록으로 남으면 「그 테스트는 이 방어를 지키지 않는다」로 보고한다. 실험마다: 바꾼 줄 · 돌린 명령 · 결과(빨강/초록, 실패한 테스트 이름) · 원상복구 확인.

1. `ContactController::LANDING_SOURCES` 에서 `svc-seo-geo` 줄 삭제
2. 되돌아가기 주소에서 `PreservedPaths::path(...)` 를 빼고 라우트 주소 그대로 쓰기(`svc-seo` 가 `/services/seo` 로 감)
3. `phone` 규칙을 출처와 무관하게 `nullable` 로
4. `privacy_agree` 규칙 삭제
5. `bootstrap/app.php` 에서 `CaptureContactUtm` 을 `web` 묶음에서 빼기
6. `ContactUtm::fromQuery` 의 255자 자르기 삭제
7. `ContactUtm::fromQuery` 의 `is_string` 검사 삭제(배열 통과)
8. `routes/web.php` 의 새 라우트 5개를 와일드카드 뒤로 옮기기
9. `bootstrap/app.php` 를 구현 세션 판(전역 `prepend` 삭제, `web(append: [CaptureContactUtm, PreservePublicUrls])`)으로 되돌리기 → 「301 응답에서 세션에 utm 이 없다」 테스트가 빨개지는지
10. `plan` 을 서비스 출처에서도 반영하도록 되돌리기
11. `config/seo.php` 의 `services` 에서 새 주소 하나 빼기

## 7. 결과물 — `docs/SEO-SVC-01-VERIFY-RESULT.md` 하나

1. 맨 위에 **총평 한 줄**: 합격 / 조건부(무엇을 고치면) / 불합격. 그리고 실험 전후 `git diff | shasum` 이 같은지.
2. 시나리오 A~N 각각: 판정(통과·실패·미검증) + 실행한 명령 + 실제 출력 발췌.
3. 무력화 실험 1~11 표: 빨강/초록, 실패한 테스트 이름.
4. 찾은 결함 목록(심각도·재현 방법·영향). 이번 변경으로 생긴 것과 원래 있던 것을 구분한다.
5. 확인하지 못한 것.
