# SPEC-CODEX-LEAD-01 — 무료 SEO·GEO 진단 리드 게이트 (백엔드)

> 2026-12-10 확인: origin main에 /admin/leads, 상담 문의 알림, 문의 완료 generate_lead, 광고 랜딩 /lp/seo가 이미 있다. 아래에서 겹치는 항목은 빼고 진행.

> 작성 2026-12-10 Claude(프론트). 제코 12/10 「ㄱㄱ」로 퍼널 기획 승인. 기획 원문: Claude Doc「무료 SEO·GEO 진단 리드 퍼널 기획서」(https://claude.ai/artifact/187QehQimN9QFo2FjYrc9x)
> 범위: 로컬 구현·테스트까지. 커밋·푸시·배포·운영 DB·광고 계정 연동은 대웅(제코) 검수 후.

## 0. 가장 먼저 — Mock 지표 노출 차단 (퍼널과 무관하게 지금 공개 중인 문제)
- `AppServiceProvider`가 `BacklinkProvider`·`KeywordProvider`·`TrafficProvider`를 `Mock*`에 바인딩 → `/seo-check` 화면·PDF가 아무 URL에나 가짜 DR·백링크·키워드·트래픽을 보여줌.
- 요청: `config('seo.check.domain_metrics')`(env `SEO_CHECK_DOMAIN_METRICS`, 기본 `false`) 플래그. false면 컨트롤러가 세 값을 `null`로 넘김. 화면·PDF는 null이면 해당 섹션을 그리지 않음(프론트에서 처리).
- 실데이터 제공자(Semrush 등)는 후속. 플래그 true + Mock 바인딩 조합은 운영 호스트에서 금지(테스트로 고정).

## 1. 리드 저장
- 라우트 제안: `POST /seo-check/lead` 이름 `seo.check.lead`, `throttle:10,1`, CSRF, Turnstile(기존 `ContactController` 검증 재사용).
- 입력: `url`(필수, 진단한 URL), `email`(필수), `phone`(필수, 숫자·하이픈, 9~13자리), `industry`(필수, enum 8: `clinic, legal, education, ecommerce, b2b-manufacturing, it-saas, franchise, other`), `budget`(필수, enum 4: `lt50, 50-150, 150-300, gte300` 단위 만원/월), `pain`(선택, enum 4: `not-found, no-inquiry, ai-visibility, renewal`), `consent_privacy`(필수 true), `consent_marketing`(선택), 숨은 클릭 ID들.
- 저장 위치: 기존 `leads` 표에 컬럼 추가(새 표 아님). 추가 컬럼:
  - `source` string nullable (`contact` | `seo-check` | `lp-seo-audit`) — 기존 행은 null=contact
  - `audit_url` string(2000) nullable, `audit_score` tinyint nullable, `audit_geo_score` tinyint nullable
  - `industry`, `budget`, `pain` string nullable
  - `grade` char(1) nullable — A: budget ∈ {150-300, gte300} 또는 pain=renewal / B: 50-150 / C: lt50
  - `click_ids` json nullable — `gclid, gbraid, wbraid, fbclid, fbp, fbc, n_keyword(네이버 파라미터)`, 최초 유입 경로 `landing_path`
  - `consent_marketing_at` timestamp nullable, `consent_version` string
  - 영업 단계: `status`(기존) 값 확장 제안 `new → contacted → consult_booked → consult_done → won | lost`, `deal_amount` unsigned int nullable(원), `won_at` nullable
- `service_interest`는 `seo`로 채움(필수 컬럼 호환). `name`이 NOT NULL이면 이메일 앞부분 등으로 채우지 말고 nullable 마이그레이션 검토.
- 점수는 클라이언트 값을 믿지 말고 서버에서 `OnPageAuditor` 결과 캐시(같은 URL 10분) 또는 재실행으로 채움.
- 클릭 ID 수집: 기존 UTM 세션 저장(`contact.utm`)과 같은 방식으로 최초 방문 시 쿼리에서 세션에 보관.

## 2. 리포트 발송
- 저장 성공 → 큐 작업으로 이메일 발송: 기존 `seo.report-pdf` 뷰 PDF 첨부 + 30분 리뷰 예약 링크(env `SEO_REVIEW_BOOKING_URL`, 없으면 /contact).
- 메일 발신 주소·예약 도구는 제코 확인 대기. 로컬은 `log` 메일러로만.
- 응답: JSON `{ok:true, grade}` (화면이 dataLayer `generate_lead`에 grade·budget을 넣음). 개인정보는 응답에 넣지 않음.

## 3. 관리자
- `/admin/leads` (auth+admin, 기존 `EnsureUserIsAdmin`) 목록: 최신순, 필터 source·grade·status, 상태·계약금액 수정.
- 상태가 `consult_done`·`won`으로 바뀔 때 오프라인 전환 업로드용 CSV 내보내기(`gclid, conversion_name, conversion_time, value, currency=KRW`). 자동 업로드는 하지 않음(광고 계정 연동은 제코 승인 후).

## 4. 화면 쪽(Claude) 계약
- `/seo-check` 결과 화면: 점수·상위 문제 3개 공개, 나머지 + AI 노출 영역은 흐림 + 폼. 폼 POST는 `route('seo.check.lead')`가 있을 때만 활성(`Route::has`).
- `/lp/seo` (routes/pages.php, noindex, 메뉴·사이트맵 제외) — 같은 진단 엔진으로 GET 제출.
- dataLayer 이벤트: `seo_check_start`, `seo_check_complete{score_band}`, `generate_lead{grade,budget,industry}`, `book_consult`. 개인정보는 dataLayer에 넣지 않음.

## 5. 테스트 기대
- 필수값 누락·잘못된 enum 422, Turnstile 실패, throttle, grade 계산 표, 클릭 ID 세션 보관, Mock 플래그 off 시 세 지표 null, PDF 메일 큐 투입, 관리자 아닌 사용자 403.
