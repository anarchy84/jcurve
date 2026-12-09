# SEO-SVC-02 독립 검증 결과

**불합격 — 전체 테스트 599/599는 통과했지만 변경 PHP Pint 실패, CSS 정의 누락, /company 직접 200 조건 미충족이 있고, 보안 시나리오 독립 전수 재현·무력화 1~4는 미실행이다.**

- 검증일: 2026-12-09. 담당: 구현 세션과 분리된 Codex 독립 검증관.
- 실제 HEAD `9078b18`, 비교 기준 `e7474f6`, PHP 변경 범위 기준 `3a12021`.
- 시작 status는 깨끗하지 않았다: `?? docs/SPEC-CODEX-SEO-SVC-02-VERIFY.md` 1개. 시작부터 있던 파일을 보존했다.
- 제품·기존 테스트 영구 수정 없음. 임시 검증 테스트와 기준 메뉴 복사본은 제거했다. 이 세션이 남긴 산출물은 본 문서 하나다.
- 외부 요청·배포·커밋·브랜치 변경·폴더 밖 수정·.env 직접 열람 없음. 요청은 Laravel 테스트 커널, DB는 SQLite 메모리, 외부 HTTP는 fake/preventStrayRequests로 제한했다.
- `tri-agent-orchestration/SKILL.md`의 구현/검증 분리를 적용했다. 사용자 지시에 따라 큐·외부 대시보드는 수정하지 않았다.
- 영수증 판정 관련 새 코드: 비교 diff의 app/tests/routes/database 추가분에서 receipt/영수증 관련 추가 없음.

## 1. 게이트 실제 출력

`php artisan test` — exit 0, 임시 검증 테스트 추가 전 실행:

```json
{"tool":"phpunit","result":"passed","tests":599,"passed":599,"assertions":33374,"duration_ms":15470}
```

`git diff --name-only -z 3a12021 -- '*.php' | xargs -0 ./vendor/bin/pint --test` — exit 1:

```json
{"tool":"pint","result":"fail","files":[{"path":"resources/views/partials/jc/menu.php","fixers":["fully_qualified_strict_types","single_line_after_imports"]}]}
```

기준 커밋의 같은 파일을 `docs/.verify-baseline-menu.php`에 임시 복사해 동일 Pint 실행 후 제거. exit 1, 같은 두 fixer이므로 **기존 문제**:

```json
{"tool":"pint","result":"fail","files":[{"path":"docs/.verify-baseline-menu.php","fixers":["fully_qualified_strict_types","single_line_after_imports"]}]}
```

독립 임시 검증 `php artisan test --filter=IndependentSeoSvc02Test` — exit 0:

```json
{"tool":"phpunit","result":"passed","tests":2,"passed":2,"assertions":184,"duration_ms":267}
```

무력화 전부 복구·임시 테스트 삭제 후 `php artisan test --filter=SeoServiceVisualsTest` — exit 0:

```json
{"tool":"phpunit","result":"passed","tests":39,"passed":39,"assertions":554,"duration_ms":785}
```

전체 599개는 최초 실행 결과이며, 마지막에는 영향을 받은 화면 테스트 39개를 재실행했다.

## 2. 시나리오 판정

| 항목 | 판정 | 실행 근거와 한계 |
|---|---|---|
| R1 허용 source 9 × Referer 9 | 확인 필요 | 독립 검증은 9개 × 헤더 없음/정상 화면 = 18건 통과. 기존 ContactErrorReturnTest의 54건도 전체 게이트에서 통과. 지정 공격 입력을 포함한 81건 전수 독립 재현은 하지 않았으므로 완전 통과로 보지 않는다. |
| R2 일반 문의 | 확인 필요 | source 없음/unknown/배열 × 헤더 없음/동일 호스트 경로+쿼리 = 6건 독립 통과. 지정 비정상 Referer·응답 헤더 증가 전수 독립 실험은 미실행. 기존 일반 복귀 테스트 52건 통과는 별도 근거다. |
| R3 세션·미저장·성공 회귀 | 통과 | 독립 오류 요청에서 errors·old name·leads=0 단언. 기존 ContactErrorReturnTest가 제출한 각 old input과 성공 flash 부재를 검사. 성공 Location·세션·알림·UTM은 기존 SeoServiceContactTest, WebsiteLandingTest, ContactUtmCaptureTest, LeadAlertTest를 포함한 전체 599개 통과로 갈음. |
| R4 Turnstile 실패 | 확인 필요 | 독립 fake success=false(HTTP 200), HTTP 503 × source 9개 = 18건 통과. 기존 36건도 통과. R1·R2 전체 공격 입력 조합을 독립 재실행한 것은 아니다. |
| R5 요청 Host 변경·기준 비교 | 확인 필요 | 지정 Host의 동적 기준 비교 미실행. 기존 실제 요청 호스트 테스트 3건은 통과. 이것만으로 요청한 evil Host의 기존/신규 동작을 확정하지 않는다. |
| V1 무료 진단 | 통과 | 기존 계약 B 테스트 통과. 별도 렌더링에서 홈+8쪽의 모든 docseo 포함 href를 검사: HTTPS 정확한 도메인, target=_blank, noopener, 읽을 글자 모두 충족. 8쪽 free-check id 각 1개. |
| V2 그림·CSS | 실패 | 계약 C 테스트 통과. 실제 렌더링한 히어로 SVG 8개를 XML 파싱: 오류 0. 관련 클래스 44종 중 jc-free__copy만 두 지정 CSS에 정의 없음. CSS 중괄호 최종 깊이 각 0, 중간 음수 없음. |
| V3 원문·메타 보존 | 통과 | e7474f6 소스에서 주석·스크립트·스타일·PHP 블록 제외 후 태그 사이 보이는 12자 이상 문자열 비교: SEO 104, AEO 77, GEO 174, 홈 63개, 누락 0. 네 파일 title/meta_description 선언 동일. PHP 배열·Blade 지시문까지 포함한 단순 정규식 추출의 차이는 FAQ 항목 추가로 인한 배열 끝 문맥 변화이며 기존 문장 삭제가 아니다. |
| V4 허브 | 통과 | 기존 Visuals 테스트에서 새/기존 section, FAQ 10=JSON-LD 10·순서·앞 5개 문자열, title/meta/canonical, 중복 id, 조각 대상, 내부 링크 200 검사 통과. 내부 글 링크는 격리 DB에 기존 시더를 넣어 검사한 결과다. |
| V5 표현·예시 | 통과 | 새 다섯 구역·FAQ·띠·그림의 문구 검토 및 추가 diff 검색에서 금액·긍정 보장·타사 지정 이름 없음. 보장하지 않음 및 업체의 보장 약속을 경계하는 설명은 허용 문맥. 지정 예시 5종 모두 눈에 보이는 예시 고지 확인. |
| V6 기존 그림 페이지 | 실패(직접 200 기준) | /services·/solutions·/work·/services/performance-marketing은 200+section.jf 1개. /company는 301 → /about-us/ 200+section.jf 1개. 기준 config/seo.php에도 같은 매핑 존재하고 PreservePublicUrls 파일은 기준과 동일하여 기존 동작. 이동 후 200을 허용한다면 이 부분은 통과. |
| V7 접근성 기본 | 통과(검사 범위) | 무료 띠 aria-labelledby 대상 각 1개, 장식 SVG aria-hidden=true, 새 그림/허브 표 thead th 존재. 진단 링크에 읽을 글자 존재. 실제 스크린리더·키보드 조작은 미검증. |

독립 요청 출력 발췌:

```json
{"landing":18,"general":6,"turnstile":18,"sample":["lp-website",null,"http://localhost/lp/website#lp-contact"]}
```

독립 DOM 결과:

| 페이지 | 상태 | docseo 링크 | XML 히어로 SVG |
|---|---:|---:|---:|
| /seo/ | 200 | 4 | 1 |
| /services/seo/aeo | 200 | 2 | 1 |
| /services/seo/geo | 200 | 3 | 1 |
| /services/seo/naver | 200 | 2 | 1 |
| /services/seo/technical | 200 | 2 | 1 |
| /services/seo/migration | 200 | 2 | 1 |
| /services/seo/ai-visibility | 200 | 2 | 1 |
| /services/seo/brand-analysis | 200 | 2 | 1 |
| / | 200 | 1 | — |

출력의 `issues: []`는 임시 DOM 검사의 결과이며, 별도 CSS 정의·직접 200 판정까지 통과했다는 뜻이 아니다.

V5 예시 고지 위치: `fig/seo-brand-analysis.blade.php:29`, `fig/seo-naver.blade.php:26`, `services/seo/technical.blade.php:148`, `migration.blade.php:218`, `ai-visibility.blade.php:191`.

V6 CSS 추가 선택자 전수(기준 파일 내용은 접두부로 그대로 유지, 동일 선택자 재정의 충돌 0):

```css
.jf-gate__flow span.off
.jf.jf--in
.jf.jf--in .jf__in
.jf-doc--wide
.jf-doc--wide dl > div
.jf-doc--wide dd a
.jf-doc--wide dd a:hover
.jf-sheet td a
.jf-sheet td a:hover
.jf[id]
```

새 modifier 외에 `.jf-sheet td a`와 `.jf[id]`는 기존 요소에도 적용 가능한 범용 규칙이다. 동일 선택자의 덮어쓰기는 없지만 실브라우저 computed style·시각 회귀까지 증명한 것은 아니다.

## 3. 무력화 실험과 복구

1~4는 보안 방어를 제거해 취약 동작을 재현하는 실험이므로 수행하지 않았다. 기존 보안 회귀 테스트 실행과 방어 코드 정적 검토로 범위를 제한했다. **미실행을 빨강 또는 통과로 계산하지 않는다.**

5~15 각각 지정 요소만 일시 제거/변경 → `php artisan test --filter=SeoServiceVisualsTest` → 종료까지 기다림 → 원상복구 → status 및 전체 diff SHA-1 비교. 삭제 자리에는 실험 표식 주석만 남겼다가 복구했다.

모든 행의 **H = `da39a3ee5e6b4b0d3255bfef95601890afd80709`** (`git diff | shasum`, 빈 diff). 각 실험 전후 status는 다음 두 줄로 동일했다:

```text
?? docs/SPEC-CODEX-SEO-SVC-02-VERIFY.md
?? tests/Feature/IndependentSeoSvc02Test.php
```

| 번호 | 결과 | 실제 요약 | 실패 메시지 발췌 | 복구 비교 |
|---|---|---|---|---|
| 1 | 미실행 | — | 예외 복귀 방어 제거 제외 | 수정 없음 |
| 2 | 미실행 | — | 호스트 비교 제거 제외 | 수정 없음 |
| 3 | 미실행 | — | 이중 슬래시 경로 차단 제거 제외 | 수정 없음 |
| 4 | 미실행 | — | 랜딩 고정 복귀 제거 제외 | 수정 없음 |
| 5 | 빨강 | 38/39, 실패 1, exit 1 | /services/seo/naver | H → H, status 동일 |
| 6 | 빨강 | 31/39, 실패 8, exit 1 | /seo/ free check button | H → H, status 동일 |
| 7 | 빨강 | 31/39, 실패 8, exit 1 | SEO·GEO 무료 진단 ↗ | H → H, status 동일 |
| 8 | 빨강 | 38/39, 실패 1, exit 1 | /services/seo/technical hero figure | H → H, status 동일 |
| 9 | 빨강 | 38/39, 실패 1, exit 1 | /services/seo/migration first section after hero | H → H, status 동일 |
| 10 | 빨강 | 38/39, 실패 1, exit 1 | /seo/ visible FAQ | H → H, status 동일 |
| 11 | 빨강 | 38/39, 실패 1, exit 1 | original five SEO questions | H → H, status 동일 |
| 12 | 빨강 | 36/39, 실패 3, exit 1 | seo-cost | H → H, status 동일 |
| 13 | 빨강 | 38/39, 실패 1, exit 1 | seo-cost price | H → H, status 동일 |
| 14 | 빨강 | 38/39, 실패 1, exit 1 | Failed asserting that 0 is identical to 1. | H → H, status 동일 |
| 15 | 빨강 | 38/39, 실패 1, exit 1 | /services/seo/aeo free check anchor | H → H, status 동일 |

10번 최초 시도는 PHP 블록 안에 Blade 주석을 삽입해 구문 오류(500)가 났다. 해당 시도는 유효한 FAQ 검증 증거에서 제외하고 복구했다. PHP 주석으로 올바르게 마지막 항목만 제거하여 다시 실행한 결과가 표의 **9개 vs 기대 10개** 실패다. 재실행 후에도 H와 status 일치를 확인했다.

실행한 11종은 모두 빨강이며, 초록으로 남은 실험은 없다. 미실행 4종의 방어를 테스트가 실제 지키는지는 이번 실험으로 입증하지 못했다.

## 4. 결함·미충족 항목

| 심각도 | 항목 | 재현 절차·근거 | 이번 변경과 관계 |
|---|---|---|---|
| P3 | 변경 PHP Pint 실패 | 1절 명령 실행 → menu.php의 두 fixer. 기준 복사본에서도 동일 | 기존 문제, 이번 게이트는 여전히 실패 |
| P3 | CSS 클래스 정의 누락 | svc-freecheck.blade.php의 class=jc-free__copy 확인 후 jc-viz.css·jc-svc.css에서 해당 클래스 선택자 검색 → 없음 | 신규 띠에서 도입. 정의 존재 요구 위반이며 육안 레이아웃 손상까지 확인한 것은 아님 |
| 기준 충돌 | /company 직접 200 아님 | 로컬 GET /company → 301, Location 따라 GET → 200·section.jf 1 | 기존 공개 URL 보존 정책. 지시서가 직접 200을 요구하면 실패 |
| 검증 공백 | R1·R2·R4 전체 독립 공격 조합, R5 동적 기준 비교, 무력화 1~4 | 위 판정표의 실제 실행 범위와 미실행 구분 참조 | 제품 취약점 판정이 아니라 검증 증거 부족 |

## 5. 미검증과 최종 보존

- 독립 공격 입력 전수 재현 및 보안 방어 제거 실험은 이 세션의 안전 범위에서 제외했다. 기존 테스트 통과를 이 독립 재현의 대체 합격으로 표기하지 않았다.
- 운영·실제 외부 서비스·실제 Slack·Turnstile·배포·실기기·모바일 시각 품질·키보드/스크린리더는 미검증.
- 모든 새 링크의 접근 가능한 이름을 계산하는 전수 접근성 검사까지 수행하지 않았다. V7은 진단 링크 텍스트 및 지정 DOM 구조의 기본 검사다.
- context-mode 분석 도구는 승인 정책 때문에 호출이 거절되어, 읽기 전용 로컬 명령으로 대체했다.
- 임시 테스트·임시 기준 메뉴 파일 제거 후 `git status --short`는 시작 시 존재한 지시서 1개만 표시했고, `git diff | shasum`은 H였다. `git diff --check` exit 0.
- 결과 파일 저장 후 예상 추가분은 본 문서 하나이며, 제품·기존 테스트 diff는 없음.
