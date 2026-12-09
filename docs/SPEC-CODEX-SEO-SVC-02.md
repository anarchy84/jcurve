# SEO-SVC-02 — 테스트 구현 지시서 (Codex 구현 세션)

- 작성: Claude (2026-12-09) · 대상: Codex 구현 세션. 검증은 **다른 세션**이 따로 한다 — 이 세션에서 자기 합격 판정을 내리지 않는다.
- 작업 폴더: `/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website` (브랜치 `wip/2026-12-09-seo-services`, HEAD `3a12021`, 비교 기준 `e7474f6`). 커밋 안 된 변경이 쌓여 있다 — 그 상태가 기준이다.
- 먼저 읽을 것: `AGENTS.md`, `docs/COLLAB.md`, `docs/SEO-SVC-01-VERIFY-RESULT.md` 의 D·L 절, 이 문서.

## 1. 목표

Claude 가 화면·보안 통합부를 바꿨다. **테스트만** 그 계약에 맞게 고치고 새로 쓴다.

1. 문의 접수의 「입력 오류 복귀 주소」 계약 변경 → 기존 테스트 갱신 + 새 테스트.
2. 「SEO·GEO 무료 진단」 버튼·무료 진단 띠, 히어로 일러스트, 그림, SEO 허브의 새 구역·FAQ → 회귀 테스트 추가.

## 2. 소유 파일 (이것만 고친다)

- `tests/Feature/SeoServiceContactTest.php`, `tests/Feature/WebsiteLandingTest.php` — 오류 복귀 기대값 갱신.
- `tests/Feature/SeoKeywordViewsTest.php` — `/seo/` FAQ 고정 개수가 있으면 10 으로(없으면 손대지 않는다).
- 새 파일 `tests/Feature/ContactErrorReturnTest.php`, `tests/Feature/SeoServiceVisualsTest.php`.
- 반환물 `docs/SEO-SVC-02-IMPL-RESULT.md`.

## 3. 금지

- `app/**`, `resources/**`, `public/**`, `routes/**`, `config/**`, `bootstrap/**`, `database/**` **수정 금지.** 제품 코드에서 결함을 찾으면 고치지 말고 재현 절차와 함께 보고한다.
- 다른 테스트 파일의 단언을 지우거나 약하게 만들지 않는다. 기대값을 바꿀 때는 바꾼 이유를 반환물에 적는다.
- 외부 네트워크 요청 금지(`https://docseo.co.kr/` 를 실제로 요청하지 않는다. href 문자열만 본다). `.env` 열람 금지. 커밋·브랜치 변경·stash·reset·worktree 생성 금지. 이 폴더 밖 파일 수정 금지.
- 영수증 판정·한도·보상과 관련된 코드나 테스트를 만들지 않는다(이 작업과 무관하지만 전역 규칙이다).

## 4. 계약 (Claude 가 확정. 이대로 단언한다)

### A. 입력 오류 복귀 — `ContactController::store`

구현: 검증 실패(`ValidationException`, Turnstile 실패 포함)의 복귀 주소를 `errorReturnUrl()` 로 고정한다.

| 경우 | 302 Location |
|---|---|
| `source` 가 허용표에 있음(랜딩 1 + 서비스 8) | 그 화면의 **공개 주소 + `#` + anchor**. Referer 가 정상·없음·외부(`https://evil.example/x`)·`//evil.example`·역슬래시 포함 어느 것이든 같다 |
| `source` 없음/허용표 밖(일반 문의), Referer 가 같은 호스트의 http/https | 그 Referer 의 경로 + 쿼리(우리 사이트 주소로) |
| `source` 없음, Referer 없음 또는 다른 호스트 | 문의 화면 공개 주소(`/contact-us/`) |

- 공개 주소란 `PreservedPaths::path()` 를 거친 주소다. 예: `svc-seo` → `/seo/#svc-contact`, `svc-seo-naver` → `/services/seo/naver#svc-contact`, `lp-website` → `/lp/website#lp-contact`.
- 어느 경우에도 Location 의 호스트는 요청 호스트와 같아야 한다.
- 오류 목록과 이전 입력값은 그대로 따라간다(`assertSessionHasErrors`, old input). 문의는 저장되지 않는다.
- 접수 성공 시의 복귀 주소·세션 값은 바뀌지 않았다(기존 테스트 그대로 통과해야 한다).

기존 테스트 가운데 오류 복귀를 `assertRedirect($path)` (조각 없음)로 기대하던 곳이 10건 깨져 있다(`SeoServiceContactTest::test_each_service_requires_phone_and_privacy_consent` 8건, `WebsiteLandingTest` 2건). 위 표에 맞춰 기대값을 고친다. 이 프로젝트에서는 `assertRedirect` 가 틀리면 「Call to a member function all() on array」 로 보일 수 있다 — Location 을 직접 꺼내 비교하는 편이 낫다.

### B. 무료 진단 버튼·띠

대상 8쪽: `/seo/`, `/services/seo/aeo`, `/services/seo/geo`, `/services/seo/naver`, `/services/seo/technical`, `/services/seo/migration`, `/services/seo/ai-visibility`, `/services/seo/brand-analysis`.

- 각 쪽에 `section#free-check` 가 정확히 1개. 그 안에:
  - `a[href="https://docseo.co.kr/"]` 1개 — `target="_blank"`, `rel` 에 `noopener`, 글자에 「SEO·GEO 무료 진단」.
  - 사이트 안 자가진단 도구(`route('seo.check')` 의 공개 주소) 링크 1개.
- 히어로(`section.landing__hero`) 안의 `a[href="https://docseo.co.kr/"]`: `/services/seo/geo` 를 뺀 7쪽에 1개씩(GEO 는 버튼이 이미 3개라 넣지 않았다 — 0개여야 한다).
- 각 쪽의 `.landing__local-nav` 에 `a[href="#free-check"]` 1개.
- 홈(`/`)의 `.jc-tool` 안에 `a[href="https://docseo.co.kr/"]` 1개(새 창, noopener), 기존 자가진단 폼(`form.jc-tool`, action = seo.check)은 그대로.
- `https://docseo.co.kr/` 로 가는 링크는 전부 `target="_blank"` + `rel` 에 `noopener`.

### C. 히어로 일러스트·그림

- 8쪽 모두 `section.landing__hero.landing__hero--media` 안에 `figure.jc-nc-hero > svg[aria-hidden="true"]` 1개, `h1` 은 페이지에 1개.
- 히어로 바로 아래, `.landing__local-nav` 보다 앞에 `section.jf` 1개: `/seo/`·aeo·geo(기존) + naver·technical·migration·ai-visibility·brand-analysis(신규).
- 본문 그림 `div.jf.jf--in`: technical `#tc-audit` 안 1개, migration `#mg-timeline` 안 1개, ai-visibility `#av-record` 안 1개, `/seo/` 의 `#seo-engines`·`#seo-terms` 안 1개씩.
- `/seo/` 의 `section#seo-route.jf` 안 링크 8개 — 모두 내부 주소이고 요청하면 200(301 한 번을 거치는 주소는 따라가서 200).

### D. SEO 허브(`/seo/`)

- 새 구역 id: `seo-engines`, `seo-scope`, `seo-cost`, `seo-terms`, `seo-choose`. 기존 구역 id(`seo-problem` … `seo-faq`, `seo-drseo`)는 모두 남아 있다.
- 화면의 FAQ 질문 10개 = FAQPage JSON-LD 질문 10개(순서까지). 앞의 5개는 기존 질문 문자열 그대로다(원문 보존): 「SEO는 얼마나 걸리나요?」「검색광고와 SEO는 무엇이 다른가요?」「백링크만 늘리면 순위가 오르나요?」「AEO와 GEO를 하면 AI 답변에 반드시 나오나요?」「기존 사이트를 유지한 채 진행할 수 있나요?」.
- `<title>` 과 meta description 은 기준 커밋과 같다(원문 보존).
- 페이지 안 `id` 중복 없음. 같은 페이지 `#조각` 링크의 대상 id 가 모두 있다. 내부 링크는 모두 200.
- 새 구역 `#seo-scope`·`#seo-cost` 의 글에 금액 표기(숫자 + 「원」/「만원」)가 없다. 새 다섯 구역에 「보장합니다」「1위」 같은 약속 표현이 없다(「보장하지 않습니다」「약속하지 않습니다」는 허용).

### E. 8쪽 공통 회귀

- 응답 200, `h1` 1개, canonical 불변, FAQ 화면 수 = FAQPage 수(기존 테스트가 보는 것을 다시 만들 필요는 없다. 빠진 것만).
- 문의 폼(`#svc-contact`)은 1개 그대로.

## 5. 합격 게이트

1. `php artisan test` 전체 초록(출력은 JSON 한 덩어리다. 요약 필드와 failures 를 그대로 붙인다).
2. `./vendor/bin/pint --test <바꾼·새 테스트 파일들>` 통과.
3. 새 테스트는 계약 A~D 각 항목에 단언이 있다(무엇이 깨지면 빨개지는지 반환물에 표로 적는다).

## 6. 반환물 — `docs/SEO-SVC-02-IMPL-RESULT.md`

- 변경·추가한 파일 목록, 기대값을 바꾼 기존 테스트와 이유.
- 실행한 명령과 **실제 출력**(요약·실패 목록).
- 계약 항목 ↔ 테스트 함수 대응표.
- 계약대로 단언했더니 제품 코드가 실패하는 항목이 있으면: 고치지 말고 재현 절차·실제 값.
- 미검증 항목.
