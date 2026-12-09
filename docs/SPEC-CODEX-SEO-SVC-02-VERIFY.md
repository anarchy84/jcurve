# SEO-SVC-02 — 독립 검증 지시서 (Codex 검증 세션, 구현 세션과 분리)

- 작성: Claude (2026-12-09). **수정하지 마라. 판정과 근거만 내라.** 유일한 예외는 5절의 무력화 실험이고, 실험마다 원상복구해서 전후 `git status --short` 와 `git diff | shasum` 이 같음을 적는다.
- 폴더: `/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website` · 브랜치 `wip/2026-12-09-seo-services` · HEAD `9078b18`(자동 체크포인트, 작업 폴더 깨끗함) · 비교 기준 `e7474f6`.
- 읽을 것: `docs/SPEC-CODEX-SEO-SVC-02.md`(계약 A~E), `docs/SEO-SVC-02-IMPL-RESULT.md`, `docs/SEO-SVC-01-VERIFY-RESULT.md` D절.
- 금지: 제품·테스트 코드의 영구 수정, 커밋·브랜치·stash·reset, 외부 네트워크(`docseo.co.kr`·`evil.example` 실제 요청 금지), `.env` 열람, 폴더 밖 수정. 영수증 판정 관련 코드가 새로 생겼는지도 한 줄로 확인한다(있으면 실패).
- 급한 작업이다. 장황한 로그 대신 **판정 표 + 실패 재현 절차 + 실제 출력 발췌**로 짧게 쓴다. 결과는 `docs/SEO-SVC-02-VERIFY-RESULT.md` 하나.

## 1. 게이트

`php artisan test` 전체(599 예상), `./vendor/bin/pint --test` 를 이번에 바뀐 PHP(`git diff --name-only 3a12021 -- '*.php'`)에 대해. 실제 출력 요약을 붙인다.

## 2. 공격 시나리오 — 입력 오류 복귀(`app/Http/Controllers/ContactController.php` 의 `errorReturnUrl`)

기존 테스트를 믿지 말고 임시 테스트나 임시 스크립트로 직접 요청해 Location 을 본다(임시 파일은 끝나면 지운다).

- **R1 (출처 9개 × Referer 9종)**: `lp-website` + `svc-seo…` 8개. phone 을 비워 오류를 낸다. Referer = 없음 / 해당 화면 / `https://evil.example/form` / `//evil.example/x` / `https://evil.example\@{host}/x` / `http://{host}.evil.example/` / `https://{host}@evil.example/` / `javascript://{host}/%0aalert(1)` / 아주 긴 값(8KB). **기대: Location 의 호스트 = 요청 호스트, 경로 = 그 화면의 공개 주소, 조각 = anchor.** 하나라도 다르면 실패.
- **R2 (일반 문의: source 없음·모르는 값·배열)**: email 을 틀리게. Referer = 같은 호스트 `/services/seo/geo?utm_source=x&a=1` → 그 경로+쿼리 / 없음 → `/contact-us/` / 다른 호스트 → `/contact-us/` / `https://{host}//evil.example/x` → **`//evil.example/x` 로 가면 실패**(문의 화면이어야 한다) / `https://{host}/\evil.example` → 문의 화면 / `ftp://{host}/x` → 문의 화면 / 쿼리에 `%0d%0aSet-Cookie:x=1` → 응답 헤더가 늘어나면 실패.
- **R3**: 오류 뒤 세션에 errors 와 이전 입력값이 있고 leads 는 0건. 성공 접수의 Location·세션 값·알림·UTM 저장은 SEO-SVC-01 때와 같다(기존 테스트 통과로 갈음 가능, 근거 명시).
- **R4**: Turnstile 키를 설정하고 `Http::fake` 로 거절·오류 응답 → 복귀 주소가 R1·R2 표와 같다.
- **R5 (관찰만)**: 요청 Host 헤더를 `evil.example` 로 바꾸면 Location 호스트가 어떻게 되는가. 기준 커밋과 같은 동작인지 비교해 「기존 동작/새 문제」로만 분류한다.

## 3. 공격 시나리오 — 화면

대상 8쪽: `/seo/`, `/services/seo/{aeo,geo,naver,technical,migration,ai-visibility,brand-analysis}` + 홈 `/`.

- **V1 무료 진단**: 계약 B 전 항목. 추가로 — 페이지 안 `https://docseo.co.kr` 로 시작하는 모든 링크가 `target="_blank"` + `rel` 에 `noopener` 인가, `http://docseo` 나 오타 도메인은 없는가, `#free-check` id 가 쪽마다 정확히 1개인가.
- **V2 일러스트·그림**: 계약 C 전 항목. 추가로 — 8쪽의 `figure.jc-nc-hero svg` 를 XML 파서로 읽어 오류가 없는가(닫히지 않은 태그·잘못된 속성). 새 그림 조각(`resources/views/partials/jc/fig/seo-*.blade.php`)과 본문 그림·`svc-freecheck.blade.php` 가 쓰는 `jf-*`·`jf__*`·`jc-free*` 클래스가 `public/css/jc-viz.css`·`public/css/jc-svc.css` 에 정의돼 있는가(정의 없는 클래스 목록을 낸다). 두 CSS 의 중괄호 짝이 맞는가.
- **V3 원문 보존**: 기준 커밋(`git show e7474f6:<파일>`)의 `/seo/`·aeo·geo·홈 화면 소스에서 눈에 보이는 문장(태그 사이 글자 12자 이상)을 뽑아, 지금 소스에 **하나도 빠짐없이** 남아 있는지 본다. 빠진 문장이 있으면 실패. `<title>`·meta description 도 같아야 한다.
- **V4 허브**: 계약 D 전 항목. FAQ 10 = FAQPage 10(순서), 앞 5개 문자열 불변, id 중복 없음, 조각 링크 대상 존재, 내부 링크 200.
- **V5 표현**: 이번에 추가된 글(허브 새 5구역, 무료 진단 띠, 새 그림, FAQ 추가 5개)에 순위·노출·AI 인용을 **약속하는** 문장이 있는가(부정문은 허용). 금액 표기가 있는가. 예시 값이 들어간 그림(브랜드 대조표, 주소 단위 진단표, 기록표, 일정, 네이버 첫 화면)에 「예시」 고지가 붙어 있는가. 남의 고유 이름(BEOX·BEO·위커프·hdrn)이 들어갔는가.
- **V6 회귀**: 그림을 쓰는 기존 쪽(`/services`, `/solutions`, `/company`, `/work`, `/services/performance-marketing`) 200 + `section.jf` 존재. `jc-viz.css` 에 **추가된 규칙**이 기존 선택자를 덮어쓰지 않는가(추가분의 선택자 목록과 기존 정의 충돌 여부).
- **V7 접근성 기본**: 무료 진단 띠의 `aria-labelledby` 대상 존재, 장식 SVG 는 `aria-hidden`, 새 표는 `thead th` 가 있음, 링크에 읽을 글자가 있음.

## 4. 판정 형식

시나리오마다 `통과/실패/확인 필요` + 근거(실제 출력 발췌). 실패는 재현 절차와 「이번 변경이 만든 것/기존 것」 구분.

## 5. 테스트 무력화 실험 (각각: 고침 → 관련 테스트 실행 → 빨개졌는지 기록 → 원상복구 → 전후 해시 비교)

1. `ContactController::store` 의 `throw $e->redirectTo(...)` 를 `throw $e;` 로.
2. `errorReturnUrl` 의 호스트 비교 조건 삭제.
3. `errorReturnUrl` 의 `//` 시작 경로 차단 조건 삭제.
4. `errorReturnUrl` 의 `if ($landing)` 분기 삭제(랜딩도 Referer 를 따르게).
5. `naver.blade.php` 에서 `@include('partials.jc.svc-freecheck')` 삭제.
6. `svc-freecheck.blade.php` 의 버튼 href 를 `https://docseo.co.kr/seo/` 로.
7. 같은 버튼에서 `rel="noopener"` 삭제.
8. `technical.blade.php` 히어로의 `<figure class="jc-nc-hero">…</figure>` 삭제.
9. `migration.blade.php` 의 `@include('partials.jc.fig.seo-migration')` 삭제.
10. `seo.blade.php` 의 `$faqs` 마지막 항목 삭제.
11. `seo.blade.php` 의 첫 FAQ 질문 문자열 한 글자 변경.
12. `seo.blade.php` 의 `id="seo-cost"` 를 다른 id 로.
13. `#seo-cost` 본문에 「월 100만원」 삽입.
14. `home.blade.php` 의 닥터SEO 버튼 줄 삭제.
15. `aeo.blade.php` 페이지 내 탐색의 `#free-check` 링크 삭제.

되돌려도 초록인 실험은 「그 테스트는 이 방어를 지키지 않는다」고 적는다.

## 6. 반환물 — `docs/SEO-SVC-02-VERIFY-RESULT.md`

맨 위 한 줄 총평(합격/불합격 + 이유) → 게이트 출력 → 시나리오 판정 표 → 무력화 실험 표(빨강/초록, 복구 해시) → 결함 목록(심각도·재현·이번 변경과의 관계) → 미검증 항목.
