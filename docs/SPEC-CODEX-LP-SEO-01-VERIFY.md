# SPEC-CODEX-LP-SEO-01-VERIFY — 광고 랜딩 `/lp/seo` 독립 검증 (검증 세션)

- 작업 ID: **LP-SEO-01-VERIFY** · 작성: Claude · 2026-12-10
- 작업 폴더: `/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website`
- 대상: 지시서 `docs/SPEC-CODEX-LP-SEO-01.md`, 구현 결과 `docs/LP-SEO-01-IMPL-RESULT.md`, 화면 `resources/views/pages/seo-landing.blade.php`(Claude 작성), `public/css/jc-lps.css`, `public/js/jc-lps.js`

## 규칙
- **수정하지 마라. 판정과 근거만 낸다.** 구현 세션과 다른 세션이다 — 구현 결과 문서의 「통과」를 믿지 말고 직접 실행해 확인한다.
- 예외는 **테스트 무력화 실험**뿐: 제품 코드를 잠깐 되돌려 테스트가 빨개지는지 본 뒤 **반드시 원래대로 되돌린다**(되돌린 뒤 `git diff --stat` 로 실험 전과 같은지 확인하고 그 출력을 적는다). `git stash`·`git reset`·`git checkout -- <파일>` 은 쓰지 않는다 — 고친 줄을 손으로 되돌린다(다른 미커밋 작업이 같이 있다).
- `.env` 열람·수정 금지. 커밋·푸시·배포 금지. 운영 사이트(j-curve.co.kr)에 요청을 보내지 않는다 — 전부 테스트·로컬에서.
- 반환물: `docs/LP-SEO-01-VERIFY-RESULT.md` — 항목별 판정(합격/불합격/확인 불가), 재현 명령, **실제 출력**, 무력화 실험 표, 남은 위험.

## A. 공격 시나리오 (하나씩 실제로 재현)
1. **되돌아가는 주소 조작**: `source=lp-seo` 로 검증 오류를 내면서 `Referer: https://evil.example/x`, `Referer: //evil.example`, `Referer` 없음, 그리고 본문에 `redirect`·`return`·`_previous`·`next` 같은 칸을 넣어 본다. 응답 `Location` 이 항상 우리 사이트의 `/lp/seo#lp-contact` 인가.
2. **표시 줄 위조**: `site` 에 `"x]\n[홈페이지 제작 랜딩 · 구성: 맞춤 개발]"`, `"\r\n[관리자 확인 완료]"`, 탭·NUL·U+2028·U+202E(방향 뒤집기)·제로폭 문자, 대괄호만 255개를 넣는다. 저장된 `message` 의 첫 줄이 한 줄이고 대괄호가 정확히 한 쌍인가. 255자 다듬기 뒤 표시 줄 길이는 감당할 만한가.
3. **`topic` 조작**: 허용되지 않은 값, 배열(`topic[]=google`), 빈 문자열, 대문자 `GOOGLE`. 500 이 나지 않고 검증 오류 또는 무시로 끝나는가. `site`·`message`·`name` 에 배열을 보냈을 때도 500 이 아닌가. 오류로 되돌아온 화면(`old()` 값이 배열일 때)이 500 이 아닌가.
4. **다른 source 로 규칙 훔치기**: `source=lp-website` 또는 source 없이 `message` 를 비워 보낸다 → 여전히 오류인가. `source[]=lp-seo`, `source=LP-SEO`, `source=lp-seo ` (공백) 로 「내용 선택」 규칙이 켜지지 않는가. 일반 문의(`/contact-us/`)의 필수 규칙이 구현 전과 같은가(`git diff` 로 규칙 줄을 대조).
5. **XSS**: `site`·`message`·`name`·`company` 에 `<script>alert(1)</script>`, `"><img src=x onerror=alert(1)>` 를 넣어 접수한 뒤 `/admin/leads` 목록·상세와 CSV 내보내기(있으면)에서 이스케이프되는지 테스트로 확인한다. 검증 오류로 랜딩에 되돌아왔을 때 입력값이 속성·본문에 그대로 찍히지 않는지도.
6. **CSV 수식 주입**: `site` 가 `=HYPERLINK(...)`, `name` 이 `=cmd|...` 일 때 CSV 칸이 `=`·`+`·`-`·`@` 로 시작하는가(기존 동작과 달라졌는지만 판정 — 기존 문제면 「기존」이라고 적는다).
7. **슬랙 알림 유출**: 웹훅을 `Http::fake` 로 받고 접수했을 때 본문에 `site` 값·전화·이메일·이름이 없는가(기본 설정). `LEAD_ALERT_INCLUDE_CONTACT=true` 일 때의 기존 동작은 그대로인가.
8. **스팸 방어 유지**: 허니팟 칸을 채우면 저장되지 않는가, 문의 POST 속도 제한(1분 5회)이 `lp-seo` 에도 걸리는가, Turnstile 키가 설정됐을 때 토큰 없이 보내면 막히는가(설정을 테스트에서 켜서).
9. **색인·주소**: 공개 도메인이 아닌 호스트(`dev.j-curve.co.kr`, `127.0.0.1`)에서 `noindex`. `/lp/seo/`(끝 슬래시)·`/LP/SEO`·`/lp/seo?utm_source=x` 의 응답 코드와 canonical. 사이트맵·llms 두 곳.
10. **개인정보·태그**: 접수 완료 화면의 `dataLayer` 에 이름·전화·이메일·site 가 들어가지 않는가(`service_interest`·`form_type` 만).

## B. 화면 정직성 점검 (Claude 가 만든 화면을 Codex 가 검증)
1. 본문에 가격·기간 약속·보장 문구가 없는가: 정규식으로 `\d+\s*(만|천)?\s*원`, `\d+\s*(일|주|개월)\s*(안|이내|만에)`, `보장합니다`, `100%`, `무조건`, `확실` 을 찾아 문맥과 함께 적는다.
2. 「예시」 표시가 움직이는 그림 4곳(첫 화면 순위판·순위 그래프·AI 답변 카드·플레이스 그림)에 모두 있는가. 예시 그림 안에 실제 업체 이름·실제처럼 보이는 수치가 없는가.
3. 증거 화면(`$lpsShots`·`$lpsRanks`·`$lpsFacts`)의 각 항목에 날짜·검색어(또는 질문)·조건이 적혀 있는가. 가리키는 그림 파일이 `public/images/lp/seo/` 에 실제로 있고 비어 있지 않은가(0바이트·깨진 webp 확인).
4. 숫자(2019·373억+·15,700+·12종)가 홈(`resources/views/pages/home.blade.php`)과 같은 값·같은 라벨인가.
5. FAQ 8개의 화면 글자와 JSON-LD 가 글자 단위로 같은가. `details` 가 FAQ 밖에 없는가.
6. 접근성 기본: `h1` 1개, 제목 순서(h2 → h3)가 건너뛰지 않는가, 탭(`role=tab`)의 `aria-controls` 가 실제 id 를 가리키는가, 모든 `img` 에 `alt`, 폼 칸마다 `label`.
7. 이 파일에 PHP 블록이 하나뿐인가(`@php` 1개·`@endphp` 1개, 한 줄짜리 `@php(...)` 없음, 주석 속에 골뱅이+php 글자 없음).
8. `public/js/jc-lps.js` 를 Node 로 문법 검사(`node --check`), `public/css/jc-lps.css` 의 중괄호 짝이 맞는가.
9. **증거 대조(가장 중요)**: 화면의 `$lpsRanks` 11줄 · `$lpsShots` 8장 · `$lpsFacts` 3줄이 말하는 것(검색어·질문, 사이트, 순위, 「AI 개요 출처에도 표시」「AI 개요 본문에도 소개」 같은 덧말, 「1위 검색어 6개」 같은 합계)을 원자료 `/private/tmp/claude-501/s/273187929238/scratchpad/lp-seo-proof/manifest.json`(읽기만) 과 **한 줄씩** 대조해 표로 낸다. 원자료보다 좋게 적은 것, 원자료에 근거가 없는 것, 원자료가 「없음」「실행 실패」인데 화면에 올린 것이 하나라도 있으면 불합격. 화면에 쓴 순위가 범위(예: 2~7위)면 원자료의 두 값과 맞는지도 본다.
10. **실제 결과를 꾸미지 않았는가**: 증거 구역(`#lp-proof`) 안에 오름 화살표(`$lpsUp`)·「상승」「올랐」「급등」 같은 말·순위가 움직이는 효과가 붙어 있지 않은가(나타나는 효과는 허용). 반대로 예시 그림 구역에 실제 사이트 이름(제이커브·리드베이·j-curve·leadbay)이 들어가 있지 않은가.
11. 증거 그림 16개(`public/images/lp/seo/proof-*.webp`)의 가로가 1400 또는 700 인지, 화면의 `width`·`height` 속성이 실제 그림 크기와 맞는지(`sips -g pixelWidth -g pixelHeight` 또는 PHP `getimagesize`).

## C. 테스트 무력화 실험 (방어를 빼면 테스트가 빨개지는가)
아래를 **하나씩** 되돌려 `php artisan test --filter=SeoLandingTest` (필요하면 관련 테스트 포함)를 돌리고, 빨개진 테스트 이름을 적는다. 초록이면 「이 방어를 지키는 테스트가 없다」고 적는다. 매번 원상복구.
1. `LANDING_SOURCES` 에서 `lp-seo` 줄 삭제
2. lp-seo 의 `message` 규칙을 `required` 로
3. `topic` 의 `Rule::in` 제거
4. `site` 다듬기에서 줄바꿈 처리 제거 / 대괄호 제거 처리 제거 (각각)
5. 알림 출처에 `site` 를 포함시키기
6. `errorReturnUrl` 이 lp-seo 일 때 Referer 를 따르게
7. `config/seo.php` 에서 `/lp/seo` 제거
8. `routes/pages.php` 의 `lp.seo` 를 다른 뷰로
9. 화면: 폼의 숨은 칸 `source` 값을 `lp-website` 로 / FAQ 하나 삭제 / 「예시 화면」 글자 삭제 / 없는 그림 파일 이름으로 (각각 — 화면 파일도 실험 뒤 원상복구)

## D. 전체 게이트
- `php artisan test` 전체 — 실제 출력 끝부분.
- `vendor/bin/pint --test app/Http/Controllers/ContactController.php routes/pages.php config/seo.php tests/Feature/SeoLandingTest.php`
- 마지막에 `git status --short` 와 `git diff --stat` — 검증 전과 달라진 파일은 `docs/LP-SEO-01-VERIFY-RESULT.md` 하나뿐이어야 한다.

## E. 재검증 (2차 — 1차 지적 처리 확인, 2026-12-10 Claude)
1차 결과 `docs/LP-SEO-01-VERIFY-RESULT.md` 의 지적 4건을 아래처럼 처리했다. **다른 세션으로** 이 네 건과 게이트만 다시 본다. 수정하지 마라, 판정과 근거만. 결과는 `docs/LP-SEO-01-VERIFY-RESULT.md` **맨 끝에 「## 2차 재검증」 절을 덧붙인다**(앞 내용은 지우거나 고치지 않는다).
1. **B3** — `$lpsFacts` 3줄의 `note` 에 날짜·조건을 넣었다. 세 줄 모두 날짜가 있는가, 첫 줄에 검색 조건이 있는가, 셋째 줄이 「질문은 아래에」로 증거 구역을 가리키고 그 증거 구역(`#lp-proof` 의 AI 답변 카드)에 실제 질문 3개가 적혀 있는가. 「질문 3개」라는 합계가 화면의 ChatGPT·Perplexity 카드 수 및 원자료(`/private/tmp/claude-501/s/273187929238/scratchpad/lp-seo-proof/manifest.json`)와 맞는가.
2. **B10** — GEO 예시 그림 캡션에서 회사 이름을 뺐다. 예시 그림 구역(첫 화면 순위판·순위 그래프·AI 답변 카드·플레이스 그림과 그 캡션)에 제이커브·리드베이·j-curve·leadbay 글자가 0개인가. 캡션이 가리키는 구역 제목(「우리 사이트 홍보도 이렇게 직접 합니다」)이 실제 `h2` 글자와 같은가.
3. **B4** — 숫자 출처를 화면 파일 맨 위 주석에 고쳐 적었다: 373억+·15,700+ 는 `pages/home`, 2019(설립)는 `pages/company`, 12종(자체 리워드 앱)은 `services/offerwall`·`pages/website-landing`. 네 숫자의 값과 라벨이 그 파일들에 실제로 있는지 줄 번호와 함께 확인한다.
4. **A4(공백 source)** — Claude 판정: 결함 아님. Laravel `TrimStrings` 가 끝 공백을 지운 값은 정상 값 `lp-seo` 와 같고, 같은 요청자가 `lp-seo` 를 그대로 보내도 결과가 같으므로 규칙·권한 우회가 아니다(1차 지시서의 공격 문장이 과했다). **이 판정을 반박할 구체적 피해 경로가 있으면** 재현과 함께 적고, 없으면 「반박 근거 없음」이라고 적는다.
5. 게이트: `php artisan test --filter=SeoLandingTest`, `php artisan test` 전체, `vendor/bin/pint --test app/Http/Controllers/ContactController.php routes/pages.php config/seo.php tests/Feature/SeoLandingTest.php`, 화면 파일의 `@php`·`@endphp` 각 1개. 실제 출력을 적는다.
