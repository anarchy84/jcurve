# SPEC-CODEX-SEO-SVC-01 — SEO 묶음 서비스 페이지 5개 · 서비스 페이지 안 문의 폼 · 유입 정보 보존 (백엔드)

- 작업 ID: **SEO-SVC-01**
- 작성: Claude, 2026-12-09 · 근거: 제스토 2026-12-09 「홈페이지에 집중해서 진행해」(hdrn.kr·위커프 벤치마크 뒤 서비스 구성 확장)
- 작업 폴더(이 폴더에서만): `/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website` · 브랜치 `wip/2026-12-09-seo-services`
- 기준 커밋: `e7474f6` (= origin/main)
- 먼저 읽을 문서: `AGENTS.md`, `docs/COLLAB.md`(파일 구역), 이 문서. 그 밖의 대화 기록은 없다.

## 0. 역할과 금지

- 너(Codex)는 **백엔드 구현만** 한다. 구현이 끝나면 멈추고 반환물을 낸다. **검증은 별도 세션이 한다 — 스스로 「합격」 판정을 내지 않는다.**
- **소유 파일(고쳐도 되는 곳)**: `app/**`, `routes/web.php`, `config/**`, `bootstrap/**`, `tests/**`
- **금지 파일(읽기만)**: `resources/views/**`, `public/**`, `docs/content/**`, `database/content/**`, `routes/pages.php`, `.env`, `design-system.md`. 화면(Blade)은 Claude 가 **같은 시간에 따로** 쓰고 있다. 화면 파일이 아직 없거나 덜 됐어도 **네가 만들거나 고치지 않는다.**
- git: `status`·`diff`·`log` 읽기만. 커밋·브랜치 변경·stash·reset 금지.
- 새 의존성·마이그레이션 추가 금지(`leads.utm` 칼럼은 이미 있다). 외부 네트워크 호출 금지.
- 자동 배포·발행 금지. 성과 수치·카피는 건드리지 않는다.

## 1. 새 페이지 라우트 5개

`routes/web.php` 에서 **와일드카드 `/services/seo/{sub}` 보다 앞**(지금 `services.seo.aeo`·`services.seo.geo` 옆)에 등록한다. 컨트롤러는 `PageController` 에 메서드 5개(기존 `seoAeo`·`seoGeo` 와 같은 모양, 뷰만 돌려준다).

| 주소 | 라우트 이름 | 뷰 (Claude 소유) |
|---|---|---|
| `/services/seo/naver` | `services.seo.naver` | `services.seo.naver` |
| `/services/seo/technical` | `services.seo.technical` | `services.seo.technical` |
| `/services/seo/migration` | `services.seo.migration` | `services.seo.migration` |
| `/services/seo/ai-visibility` | `services.seo.ai-visibility` | `services.seo.ai-visibility` |
| `/services/seo/brand-analysis` | `services.seo.brand-analysis` | `services.seo.brand-analysis` |

- 다섯 주소 모두 색인 허용(기본), 대표 주소(canonical)는 자기 주소. 옛 주소 매핑(`config/seo.php` 의 legacy)에는 넣지 않는다(새 주소라 원주소가 없다).
- `config/seo.php` 의 `services` 목록(사이트맵)에 다섯 주소를 넣는다. URL 감사·피드처럼 이 목록을 따로 들고 있는 곳이 있으면 같이 맞춘다(`rg "services/seo/geo"` 로 찾는다).
- `seoSub` 와일드카드가 이 다섯 이름을 가로채지 않는지 테스트로 고정한다.

## 2. 서비스 페이지 안 문의 폼 — 출처 표시와 되돌아가기

Claude 가 서비스 페이지 아래에 문의 폼(공용 조각 `partials/jc/svc-contact.blade.php`)을 넣는다. 폼은 기존 `contact.store` 로 보내고, 숨은 칸 `source` 로 어느 페이지에서 보냈는지 알린다. 지금 `ContactController::LANDING_SOURCES` 에는 `lp-website` 하나뿐이다. 아래 8개를 더한다.

| source 값 | 되돌아갈 곳 | 담당자가 볼 이름(label) |
|---|---|---|
| `svc-seo` | SEO 서비스 페이지(라우트 `services.show`, `slug=seo` — **공개 주소는 `/seo/`**) | SEO 서비스 페이지 |
| `svc-seo-aeo` | `services.seo.aeo` | AEO 서비스 페이지 |
| `svc-seo-geo` | `services.seo.geo` | GEO 서비스 페이지 |
| `svc-seo-naver` | `services.seo.naver` | 네이버 SEO 서비스 페이지 |
| `svc-seo-technical` | `services.seo.technical` | 구글 SEO 서비스 페이지 |
| `svc-seo-migration` | `services.seo.migration` | SEO 마이그레이션 서비스 페이지 |
| `svc-seo-ai-visibility` | `services.seo.ai-visibility` | AI 검색 노출 모니터링 서비스 페이지 |
| `svc-seo-brand-analysis` | `services.seo.brand-analysis` | 브랜드 검색 분석 서비스 페이지 |

- 되돌아가는 자리(anchor)는 8개 모두 `svc-contact`.
- 동작은 `lp-website` 와 같다: `phone` 필수, `privacy_agree` 동의 필수, 문의 내용 앞에 출처 표시 한 줄, 접수 뒤 그 페이지의 `#svc-contact` 로 되돌아가 `status = inquiry-received` 와 `lead_service_interest` 를 flash 로 넘긴다. 슬랙 알림(`LeadAlert`)의 출처 이름도 같은 규칙.
- `plan`(구성 선택)은 서비스 페이지 폼에 없다. 값이 와도 `lp-website` 가 아닌 출처에서는 버린다(지금 구현이 이미 그렇다면 테스트만 추가).
- **되돌아갈 주소는 받은 값이 아니라 이 목록으로만 정한다**(지금 원칙 그대로). 목록에 없는 `source` 는 일반 문의로 처리하고 `/contact` 쪽으로 간다.
- **함정 — flash 가 중간 이동에서 사라진다.** `route('services.show', ['slug' => 'seo'])` 가 내는 `/services/seo` 는 `PreservePublicUrls` 가 `/seo/` 로 301 보낸다. 되돌아가기가 `/services/seo#svc-contact` 로 가면 301 을 한 번 더 거치면서 flash 가 소모돼 **접수 안내가 안 보일 수 있다.** 되돌아가기 주소는 반드시 **최종 공개 주소**(이 경우 `/seo/#svc-contact`)로 만든다. 주소를 만드는 기존 도우미(`PublicUrl` 등)가 있으면 그것을 쓴다. 나머지 7개도 중간 이동 없이 한 번에 도착하는지 확인한다.

## 3. 유입 정보(utm) — 어느 페이지로 들어와도 문의까지 따라가게

지금은 `/contact`·자료실·`/lp/website` 로 **바로** 들어올 때만 `utm_*` 가 세션(`contact.utm`)에 담긴다. 광고·검색 유입이 `/services/seo/geo?utm_source=…` 로 들어와 상담신청으로 넘어가면 문의(`leads.utm`)에 유입 정보가 남지 않는다.

- `web` 묶음에 미들웨어 하나를 더해, **GET 요청**의 쿼리에 `utm_source`·`utm_medium`·`utm_campaign`·`utm_term`·`utm_content` 가 있으면 세션 키 `contact.utm` 에 합친다(같은 키는 새 값이 덮는다 — 지금 컨트롤러의 `array_replace` 와 같은 규칙).
- 값 정리 규칙은 지금 `ContactController::utmFromQuery` 와 **똑같이**(문자열만, 앞뒤 빈칸 제거, 빈 값 버림, 255자 자름). 같은 코드가 `ContactController`·`ResourceFileController` 에 따로 있으니 한 곳으로 모아도 된다(동작은 그대로).
- utm 이 하나도 없는 요청에서는 세션에 아무것도 쓰지 않는다(이미 담긴 값을 지우지도 않는다).
- 다섯 키 밖의 값(`gclid`·`fbclid` 등)은 담지 않는다. 이번 범위가 아니다.
- 관리자·API·파일 내려받기처럼 화면이 아닌 응답, 그리고 301 로 주소만 바꾸는 응답(`PreservePublicUrls`)에서도 값이 사라지지 않아야 한다 — 예: `/services/seo?utm_source=a` → 301 → `/seo/?utm_source=a` 로 들어온 뒤 `/contact-us/` 에서 보낸 문의에 `utm_source=a` 가 남는다.
- 문의·자료 받기 접수 뒤 세션 값을 비우는 지금 동작은 그대로 둔다.

## 4. 테스트 (네가 쓴다, `tests/Feature`)

기존 테스트 360개는 전부 초록을 유지한다. 새로 고정할 것:

1. 다섯 주소: 200, `<title>` 에 아래 낱말 포함, `robots` 가 `index`, canonical 이 자기 주소, `id="svc-contact"` 구역과 숨은 칸 `name="source"` 값이 표와 같음, 사이트맵(서비스 구역)에 있음.
   - naver → 「네이버 SEO」 / technical → 「구글 SEO」 / migration → 「SEO 마이그레이션」 / ai-visibility → 「AI 검색 노출」 / brand-analysis → 「브랜드 검색 분석」
   - **화면 파일은 Claude 가 쓰는 중이다.** 이 묶음(1번)은 화면이 들어온 뒤에야 통과한다. 화면이 없어서 실패하면 **화면을 만들지 말고** 「화면 대기」로 보고한다. 2~4번은 화면 없이도 통과해야 한다.
2. 출처 8개: 각각 접수 → 표의 최종 주소 `#svc-contact` 로 이동(중간 이동 없이 200), flash `status`·`lead_service_interest`, 저장된 문의 내용 첫 줄의 출처 표시, `phone`·`privacy_agree` 빠지면 거절. 목록에 없는 출처·배열로 온 출처는 일반 문의로.
3. utm: (가) 아무 공개 페이지에 utm 달고 들어온 뒤 `/contact-us/` 접수 → `leads.utm` 에 값. (나) 서비스 페이지 폼(`source=svc-seo-geo`) 접수에도 값. (다) 배열·빈 값·255자 초과 처리. (라) utm 없는 요청은 세션을 건드리지 않음. (마) POST 요청의 쿼리는 미들웨어가 담지 않음(컨트롤러의 기존 처리만). (바) 301 을 거친 주소에서도 값 유지.
4. 기존 `lp-website`·자료실 흐름이 그대로인지(회귀).

참고(함정): `php artisan test` 출력은 JSON 한 덩어리다. `contact.store` 는 `throttle:5,1` + 허니팟이 있어 한 테스트에서 여러 번 보내면 429 — `withoutMiddleware([ProtectAgainstSpam::class, ThrottleRequests::class])`. `assertSessionHasErrors()` 는 오류 정보를 소모한다. 입력값 앞뒤 빈칸은 프레임워크가 먼저 지운다.

## 5. 합격 게이트

- `php artisan test` 전체 초록(1번 묶음의 「화면 대기」만 예외로 보고).
- `./vendor/bin/pint --test` 로 네가 바꾼 PHP 파일에 지적 없음.
- 금지 파일 변경 0건(`git status --short` 로 증명).

## 6. 반환물 (`docs/SEO-SVC-01-IMPL-RESULT.md` 로 저장)

1. 바꾼 파일 목록과 파일별 한 줄 요약
2. 실행한 명령과 **실제 출력**(테스트 수·통과·실패, pint 결과, `git status --short`)
3. 「화면 대기」로 남은 테스트 이름
4. 네가 확인하지 못한 것(미검증 항목), 판단이 갈린 지점과 고른 이유
5. Claude 가 화면에서 맞춰야 할 것(이름·값) — 있으면
