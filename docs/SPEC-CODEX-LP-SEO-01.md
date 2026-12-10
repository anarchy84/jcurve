# SPEC-CODEX-LP-SEO-01 — 광고 랜딩 `/lp/seo` 백엔드 (구현 세션)

- 작업 ID: **LP-SEO-01**
- 작성: Claude(설계) · 2026-12-10 · 제스토 지시 「구글 상위노출·GEO·네이버 플레이스 광고 랜딩」
- 작업 폴더: `/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website` (브랜치 `wip/2026-12-09-seo-services`, 기준 커밋 `69fef30` + 아직 커밋하지 않은 작업 파일)
- 먼저 읽을 것: `docs/COLLAB.md`, `resources/views/pages/seo-landing.blade.php`(화면 — Claude 가 만듦, 읽기만), `app/Http/Controllers/ContactController.php`, `tests/Feature/WebsiteLandingTest.php`(같은 성격의 기존 테스트), `tests/Feature/ContactErrorReturnTest.php`, `tests/Feature/LeadAlertTest.php`

## 목표
새 광고 랜딩 `/lp/seo` 를 열고, 이 랜딩의 상담 폼(`source=lp-seo`)이 기존 문의 저장(`contact.store`)으로 안전하게 들어오게 한다.

## 소유 파일 (이 파일만 고친다)
- `routes/pages.php`
- `app/Http/Controllers/ContactController.php`
- `config/seo.php`
- `tests/Feature/SeoLandingTest.php` (새 파일)
- `docs/LP-SEO-01-IMPL-RESULT.md` (새 파일 — 반환물)

## 금지 파일
- `resources/views/**`, `public/**`, `resources/css/**`, `resources/js/**` — Claude 구역. 화면이 계약과 다르면 고치지 말고 결과 문서에 적는다.
- 그 밖의 기존 테스트 파일은 **기존 단언을 약하게 만들지 않는다**(새 랜딩 때문에 꼭 바꿔야 하는 목록·개수 단언만, 이유를 결과 문서에 적고 고친다).
- `.env` 열람·수정 금지. 커밋·푸시·배포 금지. `git stash`·`git reset`·`git checkout -- <파일>` 금지.

## 계약

### 1. 경로
`routes/pages.php` 의 `lp.website` 바로 아래:
```php
Route::view('/lp/seo', 'pages.seo-landing')->name('lp.seo');
```

### 2. 사이트맵
`config/seo.php` 의 services 목록에서 `'/lp/website'` 바로 뒤에 `'/lp/seo'` 를 넣는다. (llms 두 곳은 Claude 가 이미 넣었다.)

### 3. 문의 저장 — `ContactController`
화면이 보내는 값: `source=lp-seo`, `service_interest=seo`(숨은 칸), `name`·`phone`·`email`(필수), `company`·`site`·`topic`·`message`(선택), `privacy_agree`(필수), 그리고 주소 쿼리의 `utm_*`.

- `LANDING_SOURCES` 에 추가: `'lp-seo' => ['route' => 'lp.seo', 'anchor' => 'lp-contact', 'label' => 'SEO·GEO·플레이스 광고 랜딩']`
- 새 상수 `LANDING_TOPICS`(lp-seo 전용): `'google' => '구글 상위노출(SEO)'`, `'geo' => 'AI 검색 노출(GEO)'`, `'place' => '네이버 플레이스'`, `'all' => '전부·미정'`
- **검증 규칙 — `source` 가 `lp-seo` 일 때만 달라진다.** 다른 source·일반 문의는 지금 그대로(특히 `message` 는 계속 필수).
  - `message`: `nullable|string|max:2000`
  - `site`: `nullable|string|max:255`
  - `topic`: `nullable` + `Rule::in(LANDING_TOPICS 의 키)`
  - 나머지(name·company·email·phone 필수·service_interest·privacy_agree accepted)는 다른 랜딩과 같다.
- **저장하는 문의 내용(`leads.message`)** — lp-seo 일 때:
  - 첫 줄(표시): `[SEO·GEO·플레이스 광고 랜딩 · 관심: {topic 라벨} · 사이트: {site}]`. topic 이 없으면 `관심:` 토막을, site 가 비면 `사이트:` 토막을 뺀다.
  - 둘째 줄부터: 사용자가 남긴 `message`. 비어 있으면 `(남긴 말 없음)`.
  - `leads.message` 는 NOT NULL 이다 — 마이그레이션은 만들지 않는다.
- **`site` 값 다듬기**(표시 줄에 넣기 전에): 앞뒤 공백 제거 → 줄바꿈·탭·제어 문자(`\p{C}`)를 공백으로 → 연속 공백 한 칸으로 → `[` `]` 제거. 다듬은 뒤 빈 문자열이면 없는 것으로 본다. 표시 줄이 반드시 **한 줄**이고 대괄호 한 쌍으로만 닫혀야 한다(담당자가 보는 목록·CSV 에서 표시 줄을 위조할 수 없게).
- **슬랙 알림(`LeadAlert`)에 넘기는 출처 글자에는 `site` 를 넣지 않는다.** 알림 출처는 `SEO·GEO·플레이스 광고 랜딩 · 관심: {topic 라벨}` 까지만(기본 알림은 이름·연락처를 빼는 정책이라, 사용자가 적은 자유 입력도 슬랙으로 내보내지 않는다).
- 접수 뒤·입력 오류 뒤 되돌아갈 곳은 기존 방식 그대로 허용표의 라우트로만 만든다 → `/lp/seo#lp-contact`. Referer·화면이 보낸 값으로 정하지 않는다.
- `plan` 처리(lp-website 전용)는 건드리지 않는다. lp-seo 에 `plan` 이 와도 무시, lp-website 에 `topic`·`site` 가 와도 무시.

### 4. 테스트 — `tests/Feature/SeoLandingTest.php`
`WebsiteLandingTest` 와 같은 방식(DOMXPath, `RefreshDatabase`, 문의 POST 는 `ThrottleRequests`·`ProtectAgainstSpam` 미들웨어를 빼고). 최소한 아래를 지킨다.

화면
1. 공개 도메인에서 200, `robots` 가 `index, follow` 로 시작, canonical `https://j-curve.co.kr/lp/seo`, 제목이 정확히 `구글 상위노출 · GEO · 네이버 플레이스 — 우리 사이트로 증명합니다 | 제이커브인터렉티브`, `h1` 1개이고 「구글 상위노출」「GEO」「네이버 플레이스」를 모두 포함, 설명 80~160자.
2. 공개 도메인이 아닌 호스트에서는 `noindex`.
3. `/sitemaps/services/1.xml` 에 `https://j-curve.co.kr/lp/seo`, `/llms.txt` 응답과 `public/llms.txt` 파일에 `(https://j-curve.co.kr/lp/seo)`.
4. 폼: `#lp-form` 의 action 이 문의 저장 주소, 숨은 칸 `source=lp-seo`·`service_interest=seo`, `name`·`phone`·`email`·`privacy_agree` 는 `required`, `message`·`site`·`company` 는 `required` 가 아님, `select[name=topic]` 의 값이 정확히 `google, geo, place, all`.
5. 주소에 `utm_source` 등을 붙여 열면 폼 action 에 그대로 붙는다.
6. 자주 묻는 질문: `#lp-faq` 의 `details` 개수 = JSON-LD `FAQPage.mainEntity` 개수 = 8, 질문 글자가 서로 같다. 화면 전체(`.jc-lps`)에 `#lp-faq` 밖의 `details` 는 0개.
7. 예시 표시: 첫 화면 순위판 설명(`.jc-lps-board__cap`)에 「예시 화면」, 서비스 그림 머리(`.jc-lps-art__head em`) 3개에 각각 「예시」가 들어 있다.
8. 가격·보장 문구 없음: 본문에 `/\d[\d,]*\s*만\s*원/u`, `100%`, `1위 보장`, `상위노출 보장합니다`, `순위 보장합니다` 가 없다. (「보장하지 않습니다」는 있어야 한다 — 1회 이상.)
9. 그림 파일: `.jc-lps` 안의 모든 `img` 는 `alt` 속성이 있고, `src` 가 우리 사이트의 `/images/…` 이면 `public/` 아래에 그 파일이 실제로 있다. `srcset` 의 파일도 같다. (증거 화면은 Claude 가 채우는 중이라 개수는 단언하지 않는다. 없는 파일을 가리키면 실패해야 한다.)
10. 증거 화면 구역(`#lp-proof`)의 `figure` 마다 `figcaption` 에 날짜(`/20\d\d-\d\d-\d\d/`)가 들어 있다(카드가 0개면 통과).
11. 접수 뒤 화면: 세션 `status=inquiry-received` 로 열면 `#lp-done` 이 있고 `#lp-form` 이 없으며, `generate_lead` 와 `form_type: 'lp-seo'` 가 들어 있다.

문의 저장
12. 정상 접수(내용 비움, `topic=place`, `site=example.co.kr`) → `/lp/seo#lp-contact` 로 이동, 세션 `status`, `leads` 1건, `message` 가 정확히 `"[SEO·GEO·플레이스 광고 랜딩 · 관심: 네이버 플레이스 · 사이트: example.co.kr]\n(남긴 말 없음)"`, `service_interest=seo`.
13. 내용을 적으면 둘째 줄부터 그대로. topic 없음·site 없음이면 그 토막이 빠진다(`[SEO·GEO·플레이스 광고 랜딩]`).
14. `site` 다듬기: `"evil]\n[홈페이지 제작 랜딩 · 구성: 맞춤 개발]\t x"` 같은 값이 한 줄·대괄호 한 쌍으로 저장된다. 256자는 검증 오류.
15. `topic=hacker` → 검증 오류, `/lp/seo#lp-contact` 로 되돌아가고 저장 0건. 이때 Referer 를 `https://evil.example/x` 로 줘도 되돌아가는 곳은 같다.
16. `phone` 없음·`privacy_agree` 없음·`email` 형식 오류 → 각각 오류, 저장 0건.
17. 회귀: `source=lp-website` 는 `message` 가 비면 여전히 오류. `source` 없는 일반 문의도 `message` 필수. `source=lp-website` 에 `topic`·`site` 를 보내도 `message` 에 「관심:」「사이트:」가 붙지 않는다.
18. 주소 쿼리의 `utm_source=google&utm_medium=cpc&utm_campaign=seo-geo` 가 `leads.utm` 에 저장된다.
19. 슬랙 알림: `services.lead_webhook.url` 을 가짜로 두고(`Http::fake`) 접수했을 때 나간 본문에 `site` 값(`example.co.kr`)이 **없고**, `SEO·GEO·플레이스 광고 랜딩` 은 있다. (기존 `LeadAlertTest` 의 방식을 따른다.)

이 프로젝트의 함정: `assertRedirect` 가 틀리면 「Call to a member function all() on array」 로 보인다(제품 오류가 아님). `assertSessionHasErrors` 는 오류를 소모한다. 문의 POST 는 1분 5회 제한이 있다(미들웨어를 빼고 시험).

## 합격 게이트
- `php artisan test` 전체 초록(지금 599개 통과). 실패가 `public/images/lp/seo/` 의 **아직 없는 그림 파일** 때문이면(9번) 고치려 하지 말고 그대로 결과 문서에 적는다 — Claude 가 채운다.
- `vendor/bin/pint --test` 로 고친 PHP 파일이 깨끗하다.

## 반환물 — `docs/LP-SEO-01-IMPL-RESULT.md`
변경 파일 목록, 파일별 diff 요약, 실행한 명령과 **실제 출력 끝부분**, 검증하지 못한 항목, 화면(Claude 구역)이 계약과 어긋난 점. 「됐다」는 말이 아니라 출력으로.
