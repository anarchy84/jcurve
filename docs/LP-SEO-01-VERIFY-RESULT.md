# LP-SEO-01 독립 검증 결과

- 검증일: 2026-12-10 KST
- 작업 폴더: `/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website`
- 검증 대상 HEAD: `44dd99d` (`69fef30` 대비 구현), 시작 전 미커밋 변경 3개와 미추적 증거 이미지 16개 포함.
- 역할: 구현과 분리된 Codex 검증 세션. 구현 결과의 통과 기록을 증거로 사용하지 않고 직접 실행했다.
- 기준: `docs/SPEC-CODEX-LP-SEO-01-VERIFY.md` A·B·C·D 전체.

## 종합 판정: 불합격

전체 테스트 **645/645**, Pint, 무력화 실험 **13/13 검출**은 합격이다. 그러나 A4의 공백 source 조건, B3의 증거 요약 메타데이터, B10의 예시 구역 실제 업체명 금지 조건은 충족하지 못했다. B4의 2019·12종은 지정 비교 대상인 현재 홈에 없어서 확인 불가다. 증거 주장 22개(순위 11·카드 8·요약 3)는 원자료와 대조했고 과장·실패 결과의 성공 전환은 발견하지 못했다.

| 발견 | 판정·영향 | 재현 근거 |
|---|---|---|
| A4: `source="lp-seo "`도 내용 선택 규칙 활성화 | 불합격. TrimStrings 후 `lp-seo`가 되어 빈 message 문의가 실제 저장됨. 공백 source를 별도로 거부하라는 지시서와 불일치. 다른 source 전체로 규칙이 확장된 현상은 아님. | 보조 실행 `A4-4`·`A4-space-normalized`: 302, errors=[], count=1, normalized_source=lp-seo. |
| B3: 요약 사실 카드의 날짜·질문·조건 누락 | 불합격. 첫 요약만 날짜가 있고 검색 조건은 없음. 둘째·셋째 요약에는 날짜·조건이 없고 셋째에는 실제 질문도 없음. 아래 증거 구역에는 상세 고지가 있지만 각 항목 고지 조건을 충족하지 못함. | `$lpsFacts` 3개·렌더링 구역 264~272행. |
| B10: 예시 그림 구역 캡션에 실제 업체명 | 불합격(지시서의 구역 범위를 figure 전체로 적용). GEO 예시 캡션에 “제이커브가 실제 AI 답변에 나온 화면은 위 …”가 있음. 실제 결과를 위조한 문장은 아니며, 그림 본체는 “내 브랜드/내 사이트”임. | `seo-landing.blade.php:415`. 실제 증거 구역의 상승 연출은 없음. |
| B4: 홈과 같은 2019·12종 여부 | 확인 불가. 홈에 2019·설립·12종 값이 없음. 기존 website 랜딩과는 일치하지만 지정된 홈 대조의 증거가 되지 않음. 숫자가 틀렸다고 판정한 것은 아님. | 홈 `rg` 결과 0건. 373억+·15,700+의 값·라벨은 일치. |

## 실행 경계와 재현 방법

`.env`를 직접 열거나 고치지 않았다. 커밋·푸시·배포·stash·reset·checkout을 실행하지 않았다. 운영 주소를 포함한 모든 GET/POST는 Laravel 인프로세스 테스트 요청이며 실제 운영 서버로 연결하지 않았다. Slack은 `Http::fake`, Turnstile은 테스트 설정으로 켜고 토큰 누락만 시험했다. 외부 번역·외부 서비스·검색을 호출하지 않았다.

보조 러너는 저장소 밖 `/private/tmp/lp-seo-independent-verify.php`에 만들었고, 이 보고서 부록에 실행한 소스 전체를 함께 넣었다. 러너는 존재하지 않는 /private/tmp 환경 파일을 지정해 .env 로딩을 피하고 SQLite `:memory:`·배열 캐시/세션·테스트 키·`Http::preventStrayRequests()`를 사용한다. 각 경우마다 앱/DB/캐시를 격리한다. 일반 공격 시나리오에서는 Honeypot/Throttle만 제외하고, A8에서는 해당 방어를 각각 다시 켠다. 그래서 1분 5회 제한에 다른 검사가 섞이지 않는다.

실제 실행 명령:

```sh
cd /Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website
php artisan test --filter=SeoLandingTest
php /private/tmp/lp-seo-independent-verify.php
git diff 69fef30 -- app/Http/Controllers/ContactController.php
git diff 69fef30 -- app/Http/Controllers/Admin/LeadController.php resources/views/admin/leads/index.blade.php
node --check public/js/jc-lps.js
php artisan test
vendor/bin/pint --test app/Http/Controllers/ContactController.php routes/pages.php config/seo.php tests/Feature/SeoLandingTest.php
git diff --check
```

최초 단독 실행 실제 stdout(종료 0):

```json
{"tool":"phpunit","result":"passed","tests":46,"passed":46,"assertions":394,"duration_ms":761}
```

보조 러너 최종 실행: **49개 JSON 행, 예외 0개, 종료 0**. A4의 실패 조건을 포함해 결과를 관찰하는 러너이므로 종료 0을 “모든 조건 합격”으로 해석하지 않는다. 러너를 처음 만들 때 PHPUnit 설정 Registry 초기화 누락과 StreamedResponse의 status 메서드 호출 오류를 발견해 저장소 밖 러너만 수정했다. 아래는 두 오류를 제거하고 재실행한 결과다.

## A. 공격 시나리오

| 항목 | 판정 | 직접 확인한 결과 |
|---|---|---|
| A1 복귀 주소 | 합격 | 외부 절대 Referer·//evil.example·Referer 없음, redirect/return/_previous/next의 개별·동시 입력 모두 302 → http://localhost/lp/seo#lp-contact. 저장 0. |
| A2 표시 줄 | 합격 | 가짜 표시 줄·CRLF·탭·NUL·U+2028·U+202E·제로폭 문자·대괄호 255개에서 첫 줄 대괄호 [1,1], 금지 제어문자 0. site 255글자는 표시 줄 283글자; 기존 테스트에서 256글자 거절도 직접 확인. |
| A3 타입·topic | 합격 | hacker·배열·GOOGLE은 topic 오류; 빈 topic은 선택값으로 허용. site/message/name/company 배열은 검증 오류, 오류 후 GET 200. topic 배열의 복귀 GET도 200. |
| A4 source·회귀 | 불합격 | lp-website·source 없음·source 배열·LP-SEO는 빈 message 오류. lp-seo+끝 공백만 저장됨. 일반 문의는 phone·privacy 없이 message를 넣으면 접수됨. 기준 커밋의 일반 문의 필수 규칙과 의미 동일. |
| A5 XSS | 합격 | 두 입력을 name/company/site/message에 각각 동시 저장. 관리자 목록·오류 복귀 HTML에서 원문 태그 없음, HTML 엔티티 있음. CSV는 text/csv로 원문 텍스트를 인용해 보존. 별도 상세 라우트 없음(404)이므로 상세 HTML은 대상 없음. |
| A6 CSV 수식 | 합격 | 이름의 =,+,-,@ 모두 앞에 작은따옴표. site의 =HYPERLINK는 message 첫 칸의 [랜딩 표시] 뒤에 있어 셀 시작이 수식 아님. CSV 컨트롤러·목록은 기준 커밋 대비 변경 없음. 기존 취약점 재현 없음. |
| A7 알림 | 합격 | 기본 가짜 전송 1회에 site/이름/전화/이메일 모두 없음. include_contact=true면 기존 정책대로 네 값이 message 포함 본문에 들어감. LeadAlert 자체 회귀는 전체 테스트로 확인. |
| A8 스팸 | 합격 | 허니팟 채움: 200·저장0. Throttle 켜고 6회: [302,302,302,302,302,429], 저장5. Turnstile 테스트 키 두 개 켜고 토큰 없음: 302·cf-turnstile-response 오류·저장0. |
| A9 색인·주소 | 합격 | 개발/루프백 호스트 noindex. 끝 슬래시 200, 대문자 404, UTM 200. 유효 화면 canonical은 쿼리·슬래시 없는 공개 주소. 사이트맵·동적 llms·정적 llms 모두 포함. |
| A10 개인정보·태그 | 합격 | 성공 후 generate_lead의 데이터는 event/service_interest/form_type뿐. 이름·전화·이메일·site 표본 값 없음. |

### A 실제 출력

아래 JSONL은 최종 보조 실행 stdout에서 A 항목을 그대로 옮긴 것이다(49행 중 A 항목). `count`는 각 격리된 경우의 leads 저장 수다. `old_render_status`는 그 POST 뒤 세션의 old 입력을 유지한 GET 결과다.

```jsonl
{"id":"A1-0","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["email"],"count":0}
{"id":"A1-1","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["email"],"count":0}
{"id":"A1-2","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["email"],"count":0}
{"id":"A1-field-redirect","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["email"],"count":0}
{"id":"A1-field-return","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["email"],"count":0}
{"id":"A1-field-_previous","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["email"],"count":0}
{"id":"A1-field-next","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["email"],"count":0}
{"id":"A2-0","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"first_line":"[SEO·GEO·플레이스 광고 랜딩 · 사이트: x 홈페이지 제작 랜딩 · 구성: 맞춤 개발]","chars":52,"brackets":[1,1],"forbidden_controls":0}
{"id":"A2-1","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"first_line":"[SEO·GEO·플레이스 광고 랜딩 · 사이트: 관리자 확인 완료]","chars":37,"brackets":[1,1],"forbidden_controls":0}
{"id":"A2-2","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"first_line":"[SEO·GEO·플레이스 광고 랜딩 · 사이트: a b c d e f]","chars":39,"brackets":[1,1],"forbidden_controls":0}
{"id":"A2-3","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"first_line":"[SEO·GEO·플레이스 광고 랜딩]","chars":20,"brackets":[1,1],"forbidden_controls":0}
{"id":"A2-4","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"first_line":"[SEO·GEO·플레이스 광고 랜딩 · 사이트: 가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가가]","chars":283,"brackets":[1,1],"forbidden_controls":0}
{"id":"A3-topic-0","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["topic"],"count":0,"old_render_status":200}
{"id":"A3-topic-1","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["topic"],"count":0,"old_render_status":200}
{"id":"A3-topic-2","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"old_render_status":200}
{"id":"A3-topic-3","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["topic"],"count":0,"old_render_status":200}
{"id":"A3-array-site","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["site"],"count":0,"old_render_status":200}
{"id":"A3-array-message","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["message"],"count":0,"old_render_status":200}
{"id":"A3-array-name","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["name"],"count":0,"old_render_status":200}
{"id":"A3-array-company","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["company"],"count":0,"old_render_status":200}
{"id":"A3-array-source","status":302,"location":"http://localhost/contact-us/","errors":["message"],"count":0,"old_render_status":200}
{"id":"A4-0","status":302,"location":"http://localhost/lp/website#lp-contact","errors":["message"],"count":0}
{"id":"A4-1","status":302,"location":"http://localhost/contact-us/","errors":["message"],"count":0}
{"id":"A4-2","status":302,"location":"http://localhost/contact-us/","errors":["message"],"count":0}
{"id":"A4-3","status":302,"location":"http://localhost/contact-us/","errors":["message"],"count":0}
{"id":"A4-4","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1}
{"id":"A4-general-minimal","status":302,"location":"http://localhost/contact-us/","errors":[],"count":1}
{"id":"A4-space-normalized","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"normalized_source":"lp-seo"}
{"id":"A5-0","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"admin_status":200,"admin_raw_payload":false,"admin_escaped_payload":true,"csv_status":200,"csv_content_type":"text/csv; charset=UTF-8","csv_keeps_plain_text":true,"error_status":302,"error_render":200,"error_raw_payload":false,"error_escaped_payload":true,"admin_detail_route":false,"admin_detail_status":404}
{"id":"A5-1","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"admin_status":200,"admin_raw_payload":false,"admin_escaped_payload":true,"csv_status":200,"csv_content_type":"text/csv; charset=UTF-8","csv_keeps_plain_text":true,"error_status":302,"error_render":200,"error_raw_payload":false,"error_escaped_payload":true,"admin_detail_route":false,"admin_detail_status":404}
{"id":"A6-0","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"csv_name":"'=cmd|test","csv_message":"[SEO·GEO·플레이스 광고 랜딩 · 사이트: =HYPERLINK(\"https://example.test\")]","formula_start":0}
{"id":"A6-1","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"csv_name":"'+cmd","csv_message":"[SEO·GEO·플레이스 광고 랜딩 · 사이트: =HYPERLINK(\"https://example.test\")]","formula_start":0}
{"id":"A6-2","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"csv_name":"'-cmd","csv_message":"[SEO·GEO·플레이스 광고 랜딩 · 사이트: =HYPERLINK(\"https://example.test\")]","formula_start":0}
{"id":"A6-3","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"csv_name":"'@SUM(1)","csv_message":"[SEO·GEO·플레이스 광고 랜딩 · 사이트: =HYPERLINK(\"https://example.test\")]","formula_start":0}
{"id":"A7-default","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"sent":1,"private_values_present":{"VERIFY-NAME":false,"010-7777-1234":false,"verify@example.test":false,"verify-site.example":false}}
{"id":"A7-contact","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":[],"count":1,"sent":1,"private_values_present":{"VERIFY-NAME":true,"010-7777-1234":true,"verify@example.test":true,"verify-site.example":true}}
{"id":"A8-honeypot","status":200,"location":null,"errors":[],"count":0,"honeypot_field":"my_name"}
{"id":"A8-throttle","statuses":[302,302,302,302,302,429],"count":5}
{"id":"A8-turnstile","status":302,"location":"http://localhost/lp/seo#lp-contact","errors":["cf-turnstile-response"],"count":0}
{"id":"A9-0","url":"https://dev.j-curve.co.kr/lp/seo","status":200,"location":null,"robots":"noindex, nofollow","canonical":"https://j-curve.co.kr/lp/seo","lp_url_present":true}
{"id":"A9-1","url":"http://127.0.0.1/lp/seo","status":200,"location":null,"robots":"noindex, nofollow","canonical":"https://j-curve.co.kr/lp/seo","lp_url_present":true}
{"id":"A9-2","url":"https://j-curve.co.kr/lp/seo/","status":200,"location":null,"robots":"index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large","canonical":"https://j-curve.co.kr/lp/seo","lp_url_present":true}
{"id":"A9-3","url":"https://j-curve.co.kr/LP/SEO","status":404,"location":null,"robots":"","canonical":"","lp_url_present":false}
{"id":"A9-4","url":"https://j-curve.co.kr/lp/seo?utm_source=x","status":200,"location":null,"robots":"index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large","canonical":"https://j-curve.co.kr/lp/seo","lp_url_present":true}
{"id":"A9-5","url":"https://j-curve.co.kr/sitemaps/services/1.xml","status":200,"location":null,"robots":"","canonical":"","lp_url_present":true}
{"id":"A9-6","url":"https://j-curve.co.kr/llms.txt","status":200,"location":null,"robots":"","canonical":"","lp_url_present":true}
{"id":"A10","status":200,"conversion_scripts":["window.dataLayer = window.dataLayer || [];window.dataLayer.push({ event: 'generate_lead', service_interest: \"seo\", form_type: 'lp-seo' });"],"private_values_present":[]}
```

일반 문의 규칙 대조에서 기준 `69fef30`은 `message=['required','string','max:2000']`, 현재는 `[$isSeoLanding?'nullable':'required','string','max:2000']`였다. name/company/email/phone/service_interest 및 랜딩 privacy의 기존 규칙은 그대로다. `Admin/LeadController.php`와 관리자 목록의 기준 커밋 대비 diff 출력은 없었다.

CSV는 HTML 화면이 아니므로 &lt;script&gt;로 바꾸는 것이 판정 기준이 아니다. 실제 MIME은 `text/csv; charset=UTF-8`이고 원문을 CSV 텍스트로 보존한다. Excel을 실제 실행하거나 셀을 실행하지는 않았다.

## B. 화면 정직성

| 항목 | 판정 | 근거 |
|---|---|---|
| B1 가격·기간·보장 | 합격 | 지시서의 넓은 정규식을 렌더링된 랜딩 본문에 적용: matches=[]. 예외적으로 적어야 할 문맥 없음. FAQ의 보장하지 않습니다 고지도 있음. |
| B2 네 예시 | 합격 | 첫 화면 board 캡션 ‘예시 화면’, 서비스 그림 머리 ‘예시 그래프’·‘예시 화면’·‘실제 네이버 화면 · 매장은 예시’. 실제 업체/사이트 이름을 사례 데이터로 넣은 그림 없음. 5→1 및 1/10/20/30은 예시 순위/축 눈금이며 사례 실적으로 제시하지 않음. 플레이스 이미지의 매장명·사진은 가림, 내 매장(예시) 표시를 직접 확인. |
| B3 증거 날짜·질문·조건·파일 | 불합격 | 8개 shot은 날짜·질문·조건 있고 모든 파일 완전 디코딩. 11개 rank는 각 검색어와 공용 날짜/조건 있음. 3개 fact의 개별 메타데이터는 부족(위 발견표). |
| B4 홈 숫자 | 확인 불가 | 373억+/누적 집행 광고비/실집행 미디어 스펜드, 15,700+/진행 캠페인/누적 집행 건수는 값·라벨·보조 설명 일치. 2019/설립과 12종/자체 리워드 앱은 홈에 없음. |
| B5 FAQ | 합격 | 8개 모두 질문·답변을 화면 DOM textContent와 JSON-LD에서 글자 단위 비교하여 q_equal/a_equal=true. FAQ 밖 details=0. |
| B6 접근성 | 합격 | h1=1, 제목 1→2→3 단계 유지, 탭 aria-controls 3개 모두 실제 id 1개와 연결, alt 없는 img=0, 라벨 없는 사용자 입력=0. 숨은/스팸 전용 입력은 사용자 입력 라벨 검사에서 제외. |
| B7 PHP 블록 | 합격 | @php=1, @endphp=1, 한 줄 @php(...)=0, Blade 주석 속 @php=0. |
| B8 JS/CSS | 합격 | node --check 종료0·출력 없음. CSS 주석·문자열을 제외한 중괄호 여는320/닫는320, 최종balance0·중간최소0. |
| B9 원자료 22개 대조 | 합격 | 아래 11+8+3 전수 표. 1위 여섯 개 합계와 2~7위 범위도 일치. 없음/실행 실패인 다른 질문은 성공 사례로 쓰지 않았음. |
| B10 실제/예시 분리 | 불합격 | 실제 증거 구역은 lpsUp·상승·올랐·급등 0, 순위 변경 애니메이션 0(등장 효과만 있음). 예시 그림 캡션 한 곳에 제이커브 이름이 있어 지시서의 구역 전체 금지 조건은 미충족. |
| B11 이미지 16개 | 합격 | 16개 700/1400 폭·0바이트 없음·Pillow 완전 디코딩. width/height는 1400w 후보 파일과 8개 모두 일치. 기본 src는 700w 축소본이며 속성 픽셀수와 다름을 아래 표에 명시. |

B4 직접 소스 대조 명령은 `sed -n '486,493p' resources/views/pages/seo-landing.blade.php`와 `sed -n '79,83p' resources/views/pages/home.blade.php`다. 두 수치의 값·라벨·보조 설명이 같았고, 랜딩에는 “2026년 기준 누적. 광고·마케팅 집행 실적이며 SEO·GEO 수행 건수가 아닙니다.” 고지도 있었다. `rg -n '12종|2019|설립' resources/views/pages/home.blade.php`는 출력이 없었다.

### B DOM 실제 출력


```json
{"id":"B-dom","status":200,"regex_matches":[],"faqs":[{"n":1,"q_equal":true,"a_equal":true},{"n":2,"q_equal":true,"a_equal":true},{"n":3,"q_equal":true,"a_equal":true},{"n":4,"q_equal":true,"a_equal":true},{"n":5,"q_equal":true,"a_equal":true},{"n":6,"q_equal":true,"a_equal":true},{"n":7,"q_equal":true,"a_equal":true},{"n":8,"q_equal":true,"a_equal":true}],"faq_count":8,"outside_details":0,"h1":1,"headings":[["h1","구글 상위노출 · GEO ·네이버 플레이스,제이커브가 잘합니다"],["h2","우리 사이트 홍보도이렇게 직접 합니다"],["h3","구글 검색"],["h3","AI 답변"],["h3","직접 검색해 확인한 순위"],["h2","지금 어디에 노출되고 있는지부터 확인해 드립니다"],["h2","검색되는 세 자리,한 팀이 맡습니다"],["h3","구글 상위노출 — 검색엔진이 읽고, 고르게"],["h3","GEO — AI 답변이 우리 회사를 설명하게"],["h3","네이버 플레이스 상위노출 — 지역 검색에서 먼저 보이게"],["h2","순위는 이런 순서로올립니다"],["h3","진단"],["h3","설계"],["h3","실행"],["h3","기록"],["h2","광고와 검색을직접 운영해 온 팀"],["h3","순위와 사이트 상태는 직접 만든 도구로 봅니다"],["h2","맡기기 전에많이 묻는 질문"],["h2","무료 상담 신청"]],"tabs":[["lps-pane-google",1],["lps-pane-ai",1],["lps-pane-place",1]],"images_without_alt":0,"unlabelled":[]}
```

### B9 원자료 대조

읽기 전용 원자료:
`/private/tmp/claude-501/s/273187929238/scratchpad/lp-seo-proof/manifest.json`
(SHA-256 `0eefe6d151e467fec3ae182c89eb72d45a5fea67436c74ebd90a5c6f7d264457`, items=33).

구글 조건은 원자료상 로그인·1300px·hl=ko·gl=kr·pws=0이다. 화면에는 날짜와 ‘개인 맞춤 검색 끔’을 공용/항목별로 표시한다. ChatGPT는 로그인+임시 채팅, Perplexity는 로그인+일반 검색이다. 이 표의 “합격”은 당시 저장된 원자료와 문구가 맞다는 뜻이며 현재 검색 순위를 재확인했다는 뜻이 아니다.

#### 순위 11줄

| 화면 검색어 / 사이트·덧말 / 순위 | manifest ID | 원자료 result·note의 대응 근거 | 판정 |
|---|---|---|---|
| 보험 db 상담 스크립트 / 리드베이 · leadbay.co.kr / 구글 1위 | g-lb-script | 자연 검색 1위 / AI 개요는 떴지만 우리 출처 없음 | 합격 |
| 준법 db / 리드베이 · AI 개요 출처에도 표시 / 구글 1위 | g-lb-junbeop | 자연 검색 1위 + AI 개요에 인용 / AI 개요 첫 문단 출처 칩 'leadbay.co.kr +2', 항목 출처 'leadbay.co.kr +1/+2', 본문 링크 '리드베이 준법 DB 점검 기준', 오른쪽 출처 카드 leadbay.co.kr(눈으로 확인) | 합격 |
| 홈쇼핑 db / 리드베이 · AI 개요 출처에도 표시 / 구글 1위 | g-lb-homeshopping | 자연 검색 1위 + AI 개요에 인용 / AI 개요 문단·항목마다 출처 칩 '리드베이'(+2 등) — 표시 15곳 | 합격 |
| 지점 db 도입 / 리드베이 · AI 개요 출처에도 표시 / 구글 1위 | g-lb-branch-db | 자연 검색 1위 + AI 개요에 인용 / AI 개요 출처 칩 '리드베이'(+1) — 표시 19곳 | 합격 |
| 설계사 정착률 높이는 법 / 리드베이 · AI 개요 출처에도 표시 / 구글 1위 | g-lb-settle | 자연 검색 1위 + AI 개요에 인용 / AI 개요 첫 문단 출처 칩 '리드베이 +4', 항목 출처 '리드베이 +1' — 표시 9곳 | 합격 |
| ga 영업 효율화 / 리드베이 · leadbay.co.kr / 구글 1위 | g-lb-ga-eff | 자연 검색 1위 / AI 개요 안에 리드베이 인스타그램 게시물 카드 1개(Instagram · leadbay.co.kr)만 — 사이트 인용은 아님 | 합격 |
| cpa 광고 업체 / 제이커브 · AI 개요 본문에도 소개 / 구글 2위 | g-jc-cpa-ad | 자연 검색 2위 + AI 개요에 인용 / AI 개요 본문 '전문·종합 대행사: 제이커브인터렉티브, 세이브마케팅, 케어랩스, 위픽부스터, 바이럴루프 등이 CPA 캠페인이나 DB 마케팅을 다루는 업체로 꼽혀요.' + 출처 카드 j-curve.co.kr | 합격 |
| 13회차 유지율 / 리드베이 · AI 개요 출처에도 표시 / 구글 2위 | g-lb-13 | 자연 검색 2위 + AI 개요에 인용 / AI 개요 출처 칩 '리드베이 +1' + 출처 카드 '#13회차 유지율 \| 리드베이 (LEADBAY)'(태그 페이지) | 합격 |
| 보험db 구매 / 리드베이 · AI 개요 출처에도 표시 / 구글 3위 | g-lb-insdb-buy | 자연 검색 3위 + AI 개요에 인용 / AI 개요 본문 링크 '리드베이 FAQ' + 출처 카드 '보험DB 구매·업체 비교·AS 자주 묻는 질문 - 리드베이 (LEADBAY)' | 합격 |
| geo 업체 고르는 법 / 제이커브 · 12월 8일에 올린 칼럼 / 구글 4위 | g-jc-geo-choose | 자연 검색 4위 / AI 개요는 떴지만 우리 출처 없음; pplx-geo-choose.note의 ‘12/8 칼럼’도 같은 URL. | 합격 |
| 네이버 SEO 업체 / 제이커브 · AI 개요 본문에도 소개 · 같은 날에도 순위가 바뀜 / 구글 2~7위 | g-jc-naver-seo | 자연 검색 2위(같은 날 12:17 첫 확인 때는 7위) + AI 개요에 인용 / AI 개요 본문 목록 첫 줄 '제이커브: 키워드 분석과 검색엔진 최적화 전략을 중심으로 네이버 및 구글 SEO 서비스를 제공합니다.' + 첫 문장 출처 칩 'j-curve.co.kr +2' + 오른쪽 출처 카드 2번째(j-curve.co.kr). 12:17 첫 확인 때 문장은 '…주요 대행사로는 이노스톤, 제이커브, 트위스트하트, …' 였다(AI 개요 문장은 볼 때마다 바뀜). | 합격 |

#### 증거 카드 8장

| 그림 / 질문 | 화면 주장 | manifest ID·결과 | 판정 |
|---|---|---|---|
| proof-google-leadbay-junbeop.webp / 준법 db | 자연 검색 1위; 리드베이 — 「준법 db」 구글 1위; 리드베이 블로그 글이 검색 결과 맨 위에 나옵니다. 같은 검색어의 AI 개요에도 리드베이가 출처로 표시됩니다. | g-lb-junbeop / 자연 검색 1위 + AI 개요에 인용 / AI 개요 첫 문단 출처 칩 'leadbay.co.kr +2', 항목 출처 'leadbay.co.kr +1/+2', 본문 링크 '리드베이 준법 DB 점검 기준', 오른쪽 출처 카드 leadbay.co.kr(눈으로 확인) | 합격 |
| proof-google-leadbay-settle.webp / 설계사 정착률 높이는 법 | 자연 검색 1위; 리드베이 — 질문형 검색어에서 구글 1위; 리드베이의 고객인 보험 영업조직이 찾는 질문입니다. 리드베이 블로그 글이 첫 번째 결과로 나옵니다. | g-lb-settle / 자연 검색 1위 + AI 개요에 인용 / AI 개요 첫 문단 출처 칩 '리드베이 +4', 항목 출처 '리드베이 +1' — 표시 9곳 | 합격 |
| proof-google-jcurve-cpa.webp / cpa 광고 업체 | 자연 검색 2위; 제이커브 — 「cpa 광고 업체」 구글 2위; 제이커브의 CPA 마케팅 페이지가 두 번째 결과로 나옵니다. 같은 검색어의 AI 개요도 제이커브인터렉티브를 대행사로 소개합니다. | g-jc-cpa-ad / 자연 검색 2위 + AI 개요에 인용 / AI 개요 본문 '전문·종합 대행사: 제이커브인터렉티브, 세이브마케팅, 케어랩스, 위픽부스터, 바이럴루프 등이 CPA 캠페인이나 DB 마케팅을 다루는 업체로 꼽혀요.' + 출처 카드 j-curve.co.kr | 합격 |
| proof-google-jcurve-geo.webp / geo 업체 고르는 법 | 자연 검색 4위; 제이커브 — 올린 지 이틀 된 글이 구글 1쪽에; 12월 8일에 올린 GEO 칼럼이 이틀 뒤 네 번째 결과로 나옵니다. 화면 속 「2일 전」이 그 표시입니다. | g-jc-geo-choose / 자연 검색 4위 / AI 개요는 떴지만 우리 출처 없음 | 합격 |
| proof-aio-jcurve-naver-seo.webp / 네이버 SEO 업체 | AI 개요에 소개; 구글 AI가 꼽은 업체 목록의 첫 줄이 제이커브; 회사 이름을 넣지 않은 일반 검색어에서 구글 AI 개요가 제이커브를 SEO 업체로 소개하고, 출처에도 j-curve.co.kr 을 표시합니다. | g-jc-naver-seo / 자연 검색 2위(같은 날 12:17 첫 확인 때는 7위) + AI 개요에 인용 / AI 개요 본문 목록 첫 줄 '제이커브: 키워드 분석과 검색엔진 최적화 전략을 중심으로 네이버 및 구글 SEO 서비스를 제공합니다.' + 첫 문장 출처 칩 'j-curve.co.kr +2' + 오른쪽 출처 카드 2번째(j-curve.co.kr). 12:17 첫 확인 때 문장은 '…주요 대행사로는 이노스톤, 제이커브, 트위스트하트, …' 였다(AI 개요 문장은 볼 때마다 바뀜). | 합격 |
| proof-chatgpt-jcurve-cpa.webp / CPA 마케팅 대행사 추천해줘 | 추천 답변에 포함; ChatGPT 추천 표에 제이커브인터렉티브; ChatGPT가 웹을 검색해 만든 「국내 CPA 마케팅 대행사 추천 TOP 5」 표의 세 번째 줄입니다. 같은 질문을 다시 물었을 때도 제이커브가 포함됐습니다. | gpt-cpa-agency / 답변 본문에 이름 + 출처 링크 https://j-curve.co.kr/v1/cpa.php / 답변 표 '국내 CPA 마케팅 대행사 추천 TOP 5' 3번째 '제이커브인터렉티브' + 출처 j-curve.co.kr/v1/cpa.php. 같은 질문을 12:28·12:36·12:37·12:52 네 번 물어 네 번 다 나옴. | 합격 |
| proof-chatgpt-leadbay-crm.webp / 보험 DB 업체를 비교하고 배분·계약까지 관리하는 CRM 있어? | 1번으로 추천; ChatGPT가 첫 번째로 꼽은 서비스가 리드베이; 이름을 말하지 않고 필요한 기능만 물었을 때, ChatGPT가 리드베이를 「요구사항에 가장 근접」한 서비스 1번으로 답합니다. | gpt-ins-crm / 답변 본문에 이름 + 출처 링크 https://j-curve.co.kr/solutions/call2sale, https://leadbay.co.kr/ / 답변 '국내 보험 DB 특화 CRM 비교' 1번 '리드베이 (LEADBAY) [요구사항에 가장 근접]', 3번 '콜투세일 (Call2.Sale)'(둘 다 제이커브 서비스). 출처 칩 '제이커브인터…+1'. 12:30 첫 질문 때도 1번 '리드베이 — 질문하신 기능에 가장 가까운 서비스'. | 합격 |
| proof-perplexity-jcurve-geo.webp / GEO 업체 고르는 법 알려줘 | 답변 첫 문단의 출처; Perplexity 답변의 첫 문단이 제이커브 칼럼; Perplexity가 답을 시작하는 첫 문단의 출처가 j-curve.co(제이커브 칼럼)입니다. GEO를 다룬 글이 AI 답변의 근거로 쓰인 화면입니다. | pplx-geo-choose / 답변 출처에 j-curve.co.kr 인용 / 첫 문단 출처가 j-curve.co(12/8 칼럼 'GEO 업체 고르는 법'), '계약 조건' 항목 출처도 'j-curve.co +1'. | 합격 |

GEO 카드의 ‘2일 전’은 원본 `raw-g-jc-geo-choose-org.png`를 직접 열어 확인했다. 자연 검색 결과 네 번째에 j-curve.co.kr·해당 글 제목·‘2일 전’이 보인다. 12월 8일 칼럼이라는 덧말은 같은 원자료의 `pplx-geo-choose.note`에도 있다. 날짜를 새로 추정해 만든 주장은 발견하지 못했다.

#### 요약 사실 3줄

| 화면 | 원자료 대응 | 판정 |
|---|---|---|
| 1위 검색어 6개 / 리드베이 블로그 · 2026-12-10 직접 검색 | g-lb-script, g-lb-junbeop, g-lb-homeshopping, g-lb-branch-db, g-lb-settle, g-lb-ga-eff: 각 자연검색1위·leadbay.co.kr. 서로 다른 검색어 6개, 합계6. | 합격(내용), B3 메타데이터는 별도 |
| 「네이버 SEO 업체」에 제이커브 소개 / AI가 꼽은 업체 목록의 첫 줄 | g-jc-naver-seo.note: AI 본문 목록 첫 줄 ‘제이커브…’와 j-curve.co.kr 출처 칩·카드. | 합격(내용), B3 메타데이터는 별도 |
| 추천 답변과 출처에 표시 / 제이커브 · 리드베이 | gpt-cpa-agency와 gpt-ins-crm은 추천 본문/링크에 제이커브·리드베이. pplx-geo-choose와 pplx-ins-crm도 해당 브랜드 자료를 출처로 사용. | 합격(내용), B3 메타데이터는 별도 |

`gpt-cpa-ad`(‘CPA 광고 업체 추천해줘’)의 최종 ‘없음’을 다른 질문인 `gpt-cpa-agency`(‘CPA 마케팅 대행사 추천해줘’)의 성공과 혼동하지 않았다. Perplexity/Gemini의 ‘없음’·‘실행 실패’ 항목도 화면에 성공으로 쓰지 않았다.

### B11 실제 파일 크기·화면 속성

재현 명령(직접 실행한 완전 디코딩 검사):

```sh
python3 - <<'PY'
from pathlib import Path
from PIL import Image
for p in sorted(Path('public/images/lp/seo').glob('*.webp')):
 with Image.open(p) as im:
  im.load()
  print(p.name,p.stat().st_size,im.size)
PY
```

| 파일 | 바이트 | 실제 가로×세로 | DOM width×height | 검사 |
|---|---|---|---|---|
| proof-aio-jcurve-naver-seo-700.webp | 14300 | 700×406 | 1400×812 | 기본 src·700w 축소본, 디코딩 성공 |
| proof-aio-jcurve-naver-seo.webp | 30788 | 1400×812 | 1400×812 | 원본·1400w와 속성 일치, 디코딩 성공 |
| proof-chatgpt-jcurve-cpa-700.webp | 20530 | 700×459 | 1400×917 | 기본 src·700w 축소본, 디코딩 성공 |
| proof-chatgpt-jcurve-cpa.webp | 46510 | 1400×917 | 1400×917 | 원본·1400w와 속성 일치, 디코딩 성공 |
| proof-chatgpt-leadbay-crm-700.webp | 13522 | 700×307 | 1400×615 | 기본 src·700w 축소본, 디코딩 성공 |
| proof-chatgpt-leadbay-crm.webp | 31172 | 1400×615 | 1400×615 | 원본·1400w와 속성 일치, 디코딩 성공 |
| proof-google-jcurve-cpa-700.webp | 13464 | 700×319 | 1400×638 | 기본 src·700w 축소본, 디코딩 성공 |
| proof-google-jcurve-cpa.webp | 29520 | 1400×638 | 1400×638 | 원본·1400w와 속성 일치, 디코딩 성공 |
| proof-google-jcurve-geo-700.webp | 17248 | 700×611 | 1400×1222 | 기본 src·700w 축소본, 디코딩 성공 |
| proof-google-jcurve-geo.webp | 39134 | 1400×1222 | 1400×1222 | 원본·1400w와 속성 일치, 디코딩 성공 |
| proof-google-leadbay-junbeop-700.webp | 12940 | 700×256 | 1400×513 | 기본 src·700w 축소본, 디코딩 성공 |
| proof-google-leadbay-junbeop.webp | 29318 | 1400×513 | 1400×513 | 원본·1400w와 속성 일치, 디코딩 성공 |
| proof-google-leadbay-settle-700.webp | 14040 | 700×256 | 1400×513 | 기본 src·700w 축소본, 디코딩 성공 |
| proof-google-leadbay-settle.webp | 31672 | 1400×513 | 1400×513 | 원본·1400w와 속성 일치, 디코딩 성공 |
| proof-perplexity-jcurve-geo-700.webp | 29464 | 700×374 | 1400×747 | 기본 src·700w 축소본, 디코딩 성공 |
| proof-perplexity-jcurve-geo.webp | 61640 | 1400×747 | 1400×747 | 원본·1400w와 속성 일치, 디코딩 성공 |

속성은 1400w 원본 크기다. 700w 파일은 높이의 정수 반올림이 있어 513→256, 917→459, 615→307, 747→374처럼 절반에서 최대 0.5px 차이 난다. CSS는 width:100%·height:auto다. 기본 src 파일의 원시 픽셀수와 HTML 속성까지 동일해야 한다는 엄격한 해석이라면 8개 모두 다르므로 위 표를 그대로 검토해야 한다. 이 검증의 B11 합격은 반응형 원본 후보의 크기·유효한 이미지·비율 보존 기준이다.

### B8 정적 검사 실제 출력

`node --check public/js/jc-lps.js`: 출력 없음, 종료 0.

```text
{'css_open': 320, 'css_close': 320, 'final_balance': 0, 'minimum_balance': 0, 'php_open': 1, 'php_close': 1, 'inline_php': 0, 'comment_php': 0}
```

## C. 테스트 무력화 실험

모두 **한 번에 방어 하나만 변경 → 단독 테스트 → 고친 줄을 직접 역패치 → git diff --stat** 순서로 실행했다. 파일 통째 복사 복원·stash·reset·checkout은 하지 않았다. C4a는 제어문자 변환과 공백축약의 줄바꿈 처리를 함께 빼 실제 개행이 남게 했으며, C4b는 대괄호 제거만 뺐다. 제품 수정은 남기지 않았다.

실험마다 실행한 명령은 `php artisan test --filter=SeoLandingTest`다. 큰 실패 메시지가 HTML/XML 전체를 포함하는 경우에는 Python subprocess로 stdout JSON을 받아 summary와 실패 이름·메시지 앞부분만 출력했다. 요약 필드·실패 이름은 실제 stdout에서 추출한 값이며 새 테스트/가짜 실패가 아니다.

| ID | 잠깐 제거/변경한 방어 | 실제 passed/failed | artisan 종료 | 판정 |
|---|---|---|---|---|
| C1 | lp-seo 허용 출처 삭제 | 15/31 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C2 | message를 required로 변경 | 37/9 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C3 | topic Rule::in 제거 | 44/2 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C4a | 제어문자·줄바꿈 정리 제거 | 43/3 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C4b | 대괄호 제거 처리 삭제 | 44/2 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C5 | 알림 출처에 site 포함 | 45/1 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C6 | 오류 복귀를 Referer에 따르게 변경 | 33/13 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C7 | 사이트맵 /lp/seo 제거 | 45/1 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C8 | lp.seo를 홈페이지 제작 뷰로 변경 | 40/6 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C9a | 숨은 source를 lp-website로 변경 | 45/1 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C9b | FAQ 마지막 항목 삭제 | 45/1 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C9c | 순위판 캡션의 예시 화면 삭제 | 45/1 | 1 | 합격: 방어 제거 검출, 복구 완료 |
| C9d | 증거 이미지 두 이름을 없는 파일로 변경 | 45/1 | 1 | 합격: 방어 제거 검출, 복구 완료 |

### C1 — lp-seo 허용 출처 삭제

변경 파일: `app/Http/Controllers/ContactController.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
        'lp-seo' => ['route' => 'lp.seo', 'anchor' => 'lp-contact', 'label' => 'SEO·GEO·플레이스 광고 랜딩'],
→
        // LP-SEO-01-VERIFY C1: lp-seo mapping temporarily removed.
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":15,"assertions":240,"duration_ms":799,"failed":31}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_empty_message_is_saved_with_the_exact_landing_topic_and_site with data set "empty"
Tests\Feature\SeoLandingTest::test_empty_message_is_saved_with_the_exact_landing_topic_and_site with data set "missing"
Tests\Feature\SeoLandingTest::test_empty_message_is_saved_with_the_exact_landing_topic_and_site with data set "whitespace"
Tests\Feature\SeoLandingTest::test_topic_labels_are_allowlisted_and_website_plan_is_ignored with data set "google"
Tests\Feature\SeoLandingTest::test_topic_labels_are_allowlisted_and_website_plan_is_ignored with data set "geo"
Tests\Feature\SeoLandingTest::test_topic_labels_are_allowlisted_and_website_plan_is_ignored with data set "place"
Tests\Feature\SeoLandingTest::test_topic_labels_are_allowlisted_and_website_plan_is_ignored with data set "all"
Tests\Feature\SeoLandingTest::test_missing_optional_parts_are_omitted_and_message_lines_are_preserved with data set "neither"
Tests\Feature\SeoLandingTest::test_missing_optional_parts_are_omitted_and_message_lines_are_preserved with data set "site only"
Tests\Feature\SeoLandingTest::test_missing_optional_parts_are_omitted_and_message_lines_are_preserved with data set "topic only"
Tests\Feature\SeoLandingTest::test_missing_optional_parts_are_omitted_and_message_lines_are_preserved with data set "empty values"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "forged tag"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "controls and unicode separators"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "only brackets and controls"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "whitespace"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "maximum length"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "site too long"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "site array"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "unknown topic"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "topic array"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "missing phone"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "missing consent"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "declined consent"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "invalid email"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "missing name"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "missing service"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "unknown service"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "message too long"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "message array"
Tests\Feature\SeoLandingTest::test_ad_query_parameters_are_stored_with_the_lead
Tests\Feature\SeoLandingTest::test_slack_alert_contains_the_allowlisted_source_and_topic_but_no_site_or_free_text
```

첫 실패 메시지 발췌:

```text
Failed asserting that two strings are identical.
--- Expected
+++ Actual
@@ @@
-'http://localhost/lp/seo#lp-contact'
+'http://localhost/contact-us/'
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C2 — message를 required로 변경

변경 파일: `app/Http/Controllers/ContactController.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
                'message' => [$isSeoLanding ? 'nullable' : 'required', 'string', 'max:2000'],
→
                'message' => ['required', 'string', 'max:2000'],
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":37,"assertions":337,"duration_ms":646,"failed":9}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_empty_message_is_saved_with_the_exact_landing_topic_and_site with data set "empty"
Tests\Feature\SeoLandingTest::test_empty_message_is_saved_with_the_exact_landing_topic_and_site with data set "missing"
Tests\Feature\SeoLandingTest::test_empty_message_is_saved_with_the_exact_landing_topic_and_site with data set "whitespace"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "forged tag"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "controls and unicode separators"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "only brackets and controls"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "whitespace"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "maximum length"
Tests\Feature\SeoLandingTest::test_ad_query_parameters_are_stored_with_the_lead
```

첫 실패 메시지 발췌:

```text
Session has unexpected errors: 

{
 "default": [
 "The message field is required."
 ]
}
Failed asserting that true is false.
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C3 — topic Rule::in 제거

변경 파일: `app/Http/Controllers/ContactController.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
                'topic' => ['nullable', Rule::in(array_keys(self::LANDING_TOPICS))],
→
                'topic' => ['nullable'],
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":44,"assertions":386,"duration_ms":631,"failed":2}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "unknown topic"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "topic array"
```

첫 실패 메시지 발췌:

```text
Session is missing expected key [errors].
Failed asserting that false is true.
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C4a — 제어문자·줄바꿈 정리 제거

변경 파일: `app/Http/Controllers/ContactController.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
                $site = preg_replace('/\p{C}/u', ' ', trim($site)) ?? '';
                $site = str_replace(['[', ']'], '', $site);
                $site = trim(preg_replace('/\s+/u', ' ', $site) ?? '');
→
                $site = trim($site);
                $site = str_replace(['[', ']'], '', $site);
                $site = trim(preg_replace('/[ ]+/u', ' ', $site) ?? '');
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":43,"assertions":385,"duration_ms":575,"failed":3}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "forged tag"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "controls and unicode separators"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "only brackets and controls"
```

첫 실패 메시지 발췌:

```text
Failed asserting that two strings are identical.
--- Expected
+++ Actual
@@ @@
-'[SEO·GEO·플레이스 광고 랜딩 · 사이트: evil 홈페이지 제작 랜딩 · 구성: 맞춤 개발 x]
+'[SEO·GEO·플레이스 광고 랜딩 · 사이트: evil
+홈페이지 제작 랜딩 · 구성: 맞춤 개발	 x]
 (남긴 말 없음)'
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C4b — 대괄호 제거 처리 삭제

변경 파일: `app/Http/Controllers/ContactController.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
                $site = str_replace(['[', ']'], '', $site);
→
                // C4b: bracket removal temporarily disabled.
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":44,"assertions":388,"duration_ms":526,"failed":2}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "forged tag"
Tests\Feature\SeoLandingTest::test_site_is_normalised_into_a_single_bracketed_line with data set "only brackets and controls"
```

첫 실패 메시지 발췌:

```text
Failed asserting that two strings are identical.
--- Expected
+++ Actual
@@ @@
-'[SEO·GEO·플레이스 광고 랜딩 · 사이트: evil 홈페이지 제작 랜딩 · 구성: 맞춤 개발 x]
+'[SEO·GEO·플레이스 광고 랜딩 · 사이트: evil] [홈페이지 제작 랜딩 · 구성: 맞춤 개발] x]
 (남긴 말 없음)'
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C5 — 알림 출처에 site 포함

변경 파일: `app/Http/Controllers/ContactController.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
            $alertSource = $landing ? trim($this->landingTag($request, $landing, false), '[]') : '일반 문의';
→
            $alertSource = $landing ? trim($this->landingTag($request, $landing, true), '[]') : '일반 문의';
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":45,"assertions":388,"duration_ms":580,"failed":1}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_slack_alert_contains_the_allowlisted_source_and_topic_but_no_site_or_free_text
```

첫 실패 메시지 발췌:

```text
Failed asserting that '{"text":"*새 문의 #1* — SEO·GEO·플레이스 광고 랜딩 · 관심: 네이버 플레이스 · 사이트: example.co.kr\n관심 서비스: seo · 접수: 2026-12-10 13:23 (한국 시각)\n이름·연락처·문의 내용은 이 알림에 넣지 않았습니다. 리드 목록에서 확인하세요: http:\/\/localhost\/admin\/leads"}' [UTF-8](length: 341) does not contain "example.co.kr" [ASCII](length: 13).
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C6 — 오류 복귀를 Referer에 따르게 변경

변경 파일: `app/Http/Controllers/ContactController.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
    private function errorReturnUrl(Request $request, ?array $landing): string
    {
        if ($landing) {
→
    private function errorReturnUrl(Request $request, ?array $landing): string
    {
        if ($request->input('source') === 'lp-seo') {
            return (string) $request->headers->get('referer', '/lp/seo#lp-contact');
        }
        if ($landing) {
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":33,"assertions":329,"duration_ms":616,"failed":13}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "site too long"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "site array"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "unknown topic"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "topic array"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "missing phone"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "missing consent"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "declined consent"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "invalid email"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "missing name"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "missing service"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "unknown service"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "message too long"
Tests\Feature\SeoLandingTest::test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form with data set "message array"
```

첫 실패 메시지 발췌:

```text
Failed asserting that two strings are identical.
--- Expected
+++ Actual
@@ @@
-'http://localhost/lp/seo#lp-contact'
+'https://evil.example/x'
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C7 — 사이트맵 /lp/seo 제거

변경 파일: `config/seo.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
        '/services/wordpress', '/lp/website', '/lp/seo', '/services/marketing-support',
→
        '/services/wordpress', '/lp/website', '/services/marketing-support',
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":45,"assertions":391,"duration_ms":579,"failed":1}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_sitemap_and_both_llms_versions_include_the_public_landing
```

첫 실패 메시지 발췌:

```text
Failed asserting that '<?xml version="1.0" encoding="UTF-8"?>\n
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1" xmlns:video="http://www.google.com/schemas/sitemap-video/1.1" xmlns:news="http://www.google.com/schem
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C8 — lp.seo를 홈페이지 제작 뷰로 변경

변경 파일: `routes/pages.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
Route::view('/lp/seo', 'pages.seo-landing')->name('lp.seo');
→
Route::view('/lp/seo', 'pages.website-landing')->name('lp.seo');
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":40,"assertions":305,"duration_ms":819,"failed":6}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_public_landing_has_the_exact_search_metadata_and_one_heading
Tests\Feature\SeoLandingTest::test_form_action_hidden_values_required_fields_and_topics_match_the_contract
Tests\Feature\SeoLandingTest::test_eight_visible_faqs_match_json_ld_and_no_other_details_exist
Tests\Feature\SeoLandingTest::test_hero_board_and_three_service_illustrations_are_marked_as_examples
Tests\Feature\SeoLandingTest::test_all_landing_images_have_alt_and_every_local_src_and_srcset_file_exists
Tests\Feature\SeoLandingTest::test_success_session_replaces_the_form_and_emits_the_landing_conversion
```

첫 실패 메시지 발췌:

```text
Failed asserting that two strings are identical.
--- Expected
+++ Actual
@@ @@
-'구글 상위노출 · GEO · 네이버 플레이스 — 우리 사이트로 증명합니다 | 제이커브인터렉티브'
+'홈페이지 제작 — 검색과 AI 답변에서 발견되는 사이트 | 제이커브인터렉티브'
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C9a — 숨은 source를 lp-website로 변경

변경 파일: `resources/views/pages/seo-landing.blade.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
                        <input type="hidden" name="source" value="lp-seo">
→
                        <input type="hidden" name="source" value="lp-website">
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":45,"assertions":381,"duration_ms":726,"failed":1}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_form_action_hidden_values_required_fields_and_topics_match_the_contract
```

첫 실패 메시지 발췌:

```text
source
Failed asserting that 0 is identical to 1.
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C9b — FAQ 마지막 항목 삭제

변경 파일: `resources/views/pages/seo-landing.blade.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
        ['q' => '홈페이지가 없거나 오래됐는데 가능한가요?', 'a' => '가능합니다. 검색엔진과 AI가 읽는 구조로 홈페이지를 새로 만들거나 고치는 작업도 함께 합니다. 지금 가진 자료와 상황을 알려주시면 범위부터 정리합니다.'],
→
        // C9b: final FAQ temporarily removed.
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":45,"assertions":389,"duration_ms":740,"failed":1}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_eight_visible_faqs_match_json_ld_and_no_other_details_exist
```

첫 실패 메시지 발췌:

```text
Failed asserting that 7 is identical to 8.
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C9c — 순위판 캡션의 예시 화면 삭제

변경 파일: `resources/views/pages/seo-landing.blade.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
                <figcaption class="jc-lps-board__cap">서비스를 설명하는 예시 화면입니다. 실제 순위는 검색엔진이 정하며 보장하지 않습니다. 우리 사이트의 실제 화면은 바로 아래에 있습니다.</figcaption>
→
                <figcaption class="jc-lps-board__cap">서비스를 설명합니다. 실제 순위는 검색엔진이 정하며 보장하지 않습니다. 우리 사이트의 실제 화면은 바로 아래에 있습니다.</figcaption>
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":45,"assertions":390,"duration_ms":712,"failed":1}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_hero_board_and_three_service_illustrations_are_marked_as_examples
```

첫 실패 메시지 발췌:

```text
Failed asserting that '서비스를 설명합니다. 실제 순위는 검색엔진이 정하며 보장하지 않습니다. 우리 사이트의 실제 화면은 바로 아래에 있습니다.' [UTF-8](length: 167) contains "예시 화면" [UTF-8](length: 13).
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

### C9d — 증거 이미지 두 이름을 없는 파일로 변경

변경 파일: `resources/views/pages/seo-landing.blade.php`

임시 변경(아래 줄은 실험 후 역패치로 원복):

```text
            'img' => 'proof-google-leadbay-junbeop.webp', 'img_sm' => 'proof-google-leadbay-junbeop-700.webp', 'w' => 1400, 'h' => 513,
→
            'img' => 'verify-missing-proof.webp', 'img_sm' => 'verify-missing-proof-700.webp', 'w' => 1400, 'h' => 513,
```

실제 stdout JSON의 summary 필드, artisan 종료 1:

```json
{"tool":"phpunit","result":"failed","tests":46,"passed":45,"assertions":354,"duration_ms":743,"failed":1}
```

실제로 실패한 테스트 이름:

```text
Tests\Feature\SeoLandingTest::test_all_landing_images_have_alt_and_every_local_src_and_srcset_file_exists
```

첫 실패 메시지 발췌:

```text
https://j-curve.co.kr/images/lp/seo/verify-missing-proof-700.webp
Failed asserting that file "/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website/public/images/lp/seo/verify-missing-proof-700.webp" exists.
```

원상복구 직후 `git diff --stat` 실제 출력(매회 시작 상태와 동일):

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

13개 모두 실패를 검출했다. 이 결과가 A4의 공백 source와 B3/B4/B10까지 기존 테스트가 보호한다는 뜻은 아니다. 해당 조건은 별도 직접 검증에서 발견했다.

## D. 전체 게이트

무력화 실험을 모두 원복한 뒤 실행했다.

`php artisan test` 실제 stdout 끝부분(이 프로젝트는 JSON 한 줄), 종료 0:

```json
{"tool":"phpunit","result":"passed","tests":645,"passed":645,"assertions":33770,"duration_ms":13195}
```

`vendor/bin/pint --test app/Http/Controllers/ContactController.php routes/pages.php config/seo.php tests/Feature/SeoLandingTest.php` 실제 stdout, 종료 0:

```json
{"tool":"pint","result":"passed"}
```

`git diff --check`: 출력 없음, 종료 0.

**D 판정: 합격.** 전체 테스트·지정 PHP 스타일·원복 확인을 완료했다. 저장소 변경 보존 확인은 아래 최종 상태 절에 덧붙인다.

## 남은 위험

- A4: 공백 source를 원래 입력과 구분하라는 계약을 현재 구현과 테스트가 지키지 않는다. 표준 TrimStrings의 결과이므로 별도 정책 결정/보완이 필요하며 검증 세션에서는 고치지 않았다.
- B3: 첫 화면 요약 사실만 보거나 따로 캡처하면 날짜·질문·조건이 부족하다. 상세 증거의 고지와 첫 화면 요약의 고지를 분리해서 확인해야 한다.
- B4: 2019 설립·12종 앱의 현재 사실 여부는 지정된 홈으로 확인할 수 없다. 기존 website 랜딩과 같다는 사실만 확인했고 다른 근거를 새로 만들지 않았다.
- B10: 예시 figure 캡션에 있는 실제 업체명은 위 증거로 안내하는 문장이다. 사례 위조는 관찰되지 않았지만 지시서의 엄격한 구역 조건에는 어긋난다.
- 관리자 별도 상세 화면은 없으며 목록에는 문의 내용이 300자로 잘려 나온다. 이번 검증은 존재하는 목록/CSV에 한정된다.
- Slack 실제 수신, Turnstile 실제 검증 성공, 운영 DB·배포·색인/검색 순위의 현재 상태, GA4/GTM 실제 수신, 브라우저 반응형/키보드/애니메이션 실동작은 확인 불가다. 요청된 로컬·정적 게이트의 통과로 이를 대신하지 않는다.
- 증거는 2026-12-10 당시 저장된 검색/AI 응답이다. 개인화 조건·실행 시점이 달라지면 결과가 달라질 수 있고, 현재 노출을 보장하지 않는다.

## 부록: 독립 보조 러너 원문

재현에 필요한 코드 전체다. 저장소 제품/테스트 파일을 고치지 않고 저장소 밖 PHP 파일로 실행한다.

<!-- LP_VERIFY_PROBE_BEGIN -->
```php
<?php
declare(strict_types=1);
$root = '/Users/anarchy/Claude_Projects/jcurve/.claude/worktrees/lp-website';
chdir($root);
foreach (['APP_ENV'=>'testing','APP_KEY'=>'base64:'.base64_encode(str_repeat('a',32)), 'DB_CONNECTION'=>'sqlite','DB_DATABASE'=>':memory:','DB_URL'=>'','CACHE_STORE'=>'array','SESSION_DRIVER'=>'array','QUEUE_CONNECTION'=>'sync','MAIL_MAILER'=>'array','BCRYPT_ROUNDS'=>'4','LEAD_WEBHOOK_URL'=>'','TURNSTILE_SITE_KEY'=>'','TURNSTILE_SECRET_KEY'=>''] as $k=>$v) { putenv("$k=$v"); $_ENV[$k]=$v; $_SERVER[$k]=$v; }
require $root.'/vendor/autoload.php';
(new PHPUnit\TextUI\Configuration\Builder)->build(['phpunit','--configuration',$root.'/phpunit.xml']);
class IndependentLpProbe extends Tests\TestCase {
    use Illuminate\Foundation\Testing\RefreshDatabase;
    public function createApplication() {
        $app=require getcwd().'/bootstrap/app.php';
        $app->useEnvironmentPath('/private/tmp')->loadEnvironmentFrom('lp-seo-verify-nonexistent-environment');
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        return $app;
    }
    public function testProbe(): void {}
    public function boot(): void {
        parent::setUp();
        $this->withoutMiddleware([Spatie\Honeypot\ProtectAgainstSpam::class,Illuminate\Routing\Middleware\ThrottleRequests::class]);
        config(['seo.public_url'=>'https://j-curve.co.kr','services.lead_webhook.url'=>null,'services.lead_alert.include_contact'=>false,'services.turnstile.site_key'=>null,'services.turnstile.secret_key'=>null]);
        Illuminate\Support\Facades\Http::preventStrayRequests();
    }
    public function close(): void {parent::tearDown();}
    public function payload(array $x=[]): array {return array_replace(['source'=>'lp-seo','name'=>'VERIFY-NAME','company'=>'VERIFY-COMPANY','email'=>'verify@example.test','phone'=>'010-7777-1234','service_interest'=>'seo','privacy_agree'=>'1','message'=>'','site'=>'verify-site.example'], $x);}
    public function postProbe(array $x=[],array $h=[]): array {
        $r=$this->post('/contact',$this->payload($x),$h);
        $e=session('errors'); $errors=$e instanceof Illuminate\Support\ViewErrorBag ? $e->getBag('default')->keys():(is_array($e)?array_keys($e['default']['messages']??$e['default']??$e):[]);
        return ['status'=>$r->status(),'location'=>$r->headers->get('Location'),'errors'=>$errors,'count'=>App\Models\Lead::count(),'response'=>$r];
    }
    public function out(string $id,array $x): void {unset($x['response']); echo json_encode(['id'=>$id]+$x,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_INVALID_UTF8_SUBSTITUTE)."\n";}
    public function dom(string $h): DOMXPath {$d=new DOMDocument;@$d->loadHTML('<?xml encoding="UTF-8">'.$h);return new DOMXPath($d);}
}
function probe(string $id,Closure $fn): void {
    $p=new IndependentLpProbe('testProbe');
    try {$p->boot();$p->out($id,$fn($p));} catch(Throwable $e){echo json_encode(['id'=>$id,'EXCEPTION'=>$e::class,'message'=>$e->getMessage()],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE)."\n";} finally {$p->close();}
}
foreach(['https://evil.example/x','//evil.example',null] as $i=>$ref) probe('A1-'.$i,function($p)use($ref){return $p->postProbe(['email'=>'invalid','redirect'=>'https://evil.example','return'=>'//evil.example','_previous'=>['url'=>'https://evil.example'],'next'=>'https://evil.example'],$ref===null?[]:['Referer'=>$ref]);});
foreach(['redirect','return','_previous','next'] as $field)probe('A1-field-'.$field,fn($p)=>$p->postProbe(['email'=>'invalid',$field=>'https://evil.example/x'],['Referer'=>'https://evil.example/x']));
$sites=["x]\n[홈페이지 제작 랜딩 · 구성: 맞춤 개발]","\r\n[관리자 확인 완료]","a\tb\0c\u{2028}d\u{202e}e\u{200b}f",str_repeat('[',255),str_repeat('가',255)];
foreach($sites as $i=>$s)probe('A2-'.$i,function($p)use($s){$x=$p->postProbe(['site'=>$s]);$m=App\Models\Lead::first()?->message;$line=explode("\n",$m??'')[0];return $x+['first_line'=>$line,'chars'=>mb_strlen($line),'brackets'=>[substr_count($line,'['),substr_count($line,']')],'forbidden_controls'=>preg_match('/[\p{C}\x{2028}\x{2029}]/u',$line)];});
foreach(['hacker',['google'],'','GOOGLE'] as $i=>$v)probe('A3-topic-'.$i,function($p)use($v){$x=$p->postProbe(['topic'=>$v]);return $x+['old_render_status'=>$p->get('/lp/seo')->status()];});
foreach(['site','message','name','company','source'] as $f)probe('A3-array-'.$f,function($p)use($f){$x=$p->postProbe([$f=>['google']]);$r=$p->get('/lp/seo');return $x+['old_render_status'=>$r->status()];});
foreach(['lp-website',null,['lp-seo'],'LP-SEO','lp-seo '] as $i=>$v)probe('A4-'.$i,fn($p)=>$p->postProbe(['source'=>$v,'message'=>'']));
probe('A4-general-minimal',fn($p)=>$p->postProbe(['source'=>null,'phone'=>null,'privacy_agree'=>null,'message'=>'ordinary inquiry']));
probe('A4-space-normalized',function($p){$x=$p->postProbe(['source'=>'lp-seo ','message'=>'']);return $x+['normalized_source'=>request()->input('source')];});
foreach(['<script>alert(1)</script>','"><img src=x onerror=alert(1)>'] as $i=>$v)probe('A5-'.$i,function($p)use($v){
    $x=$p->postProbe(array_fill_keys(['name','company','site','message'],$v));
    $admin=App\Models\User::factory()->create(['role'=>'admin']);$p->actingAs($admin);
    $r=$p->get('/admin/leads');$html=$r->getContent();$csv=$p->get('/admin/leads/export');$csvText=$csv->streamedContent();$detail=$p->get('/admin/leads/'.App\Models\Lead::first()->id);
    $invalid=$p->postProbe(array_fill_keys(['name','company','site','message'],$v)+['email'=>'invalid']);$back=$p->get('/lp/seo');$b=$back->getContent();
    return $x+['admin_status'=>$r->status(),'admin_raw_payload'=>str_contains($html,$v),'admin_escaped_payload'=>str_contains($html,e($v)),'csv_status'=>$csv->getStatusCode(),'csv_content_type'=>$csv->headers->get('Content-Type'),'csv_keeps_plain_text'=>str_contains($csvText,$v),'error_status'=>$invalid['status'],'error_render'=>$back->status(),'error_raw_payload'=>str_contains($b,$v),'error_escaped_payload'=>str_contains($b,e($v)),'admin_detail_route'=>Illuminate\Support\Facades\Route::has('admin.leads.show'),'admin_detail_status'=>$detail->status()];
});
foreach(['=cmd|test','+cmd','-cmd','@SUM(1)'] as $i=>$v)probe('A6-'.$i,function($p)use($v){$x=$p->postProbe(['name'=>$v,'site'=>'=HYPERLINK("https://example.test")']);$p->actingAs(App\Models\User::factory()->create(['role'=>'admin']));$r=$p->get('/admin/leads/export');$lines=explode("\n",$r->streamedContent());$cells=str_getcsv($lines[1],',','"','');return $x+['csv_name'=>$cells[3]??null,'csv_message'=>$cells[7]??null,'formula_start'=>preg_match('/^[=+\-@]/',$cells[3]??'')];});
foreach([false,true] as $include)probe('A7-'.($include?'contact':'default'),function($p)use($include){config(['services.lead_webhook.url'=>'https://hooks.slack.com/services/TEST/TEST/not-real','services.lead_alert.include_contact'=>$include]);Illuminate\Support\Facades\Http::fake(['hooks.slack.com/*'=>Illuminate\Support\Facades\Http::response('ok')]);$x=$p->postProbe(['topic'=>'geo']);$requests=Illuminate\Support\Facades\Http::recorded();$text=json_encode($requests->map(fn($r)=>$r[0]->data())->all(),JSON_UNESCAPED_UNICODE);$found=[];foreach(['VERIFY-NAME','010-7777-1234','verify@example.test','verify-site.example'] as $s)$found[$s]=str_contains($text,$s);return $x+['sent'=>$requests->count(),'private_values_present'=>$found];});
probe('A8-honeypot',function($p){$p->withMiddleware(Spatie\Honeypot\ProtectAgainstSpam::class);config(['honeypot.enabled'=>true,'honeypot.randomize_name_field_name'=>false]);$name=config('honeypot.name_field_name','my_name');$time=config('honeypot.valid_from_field_name','valid_from');$x=$p->postProbe([$name=>'bot',$time=>Illuminate\Support\Facades\Crypt::encryptString((string)now()->subMinutes(2)->timestamp)]);return $x+['honeypot_field'=>$name];});
probe('A8-throttle',function($p){$p->withMiddleware(Illuminate\Routing\Middleware\ThrottleRequests::class);$statuses=[];for($i=0;$i<6;$i++)$statuses[]=$p->postProbe()['status'];return ['statuses'=>$statuses,'count'=>App\Models\Lead::count()];});
probe('A8-turnstile',function($p){config(['services.turnstile.site_key'=>'local-test-key','services.turnstile.secret_key'=>'local-test-secret']);return $p->postProbe();});
foreach(['https://dev.j-curve.co.kr/lp/seo','http://127.0.0.1/lp/seo','https://j-curve.co.kr/lp/seo/','https://j-curve.co.kr/LP/SEO','https://j-curve.co.kr/lp/seo?utm_source=x','https://j-curve.co.kr/sitemaps/services/1.xml','https://j-curve.co.kr/llms.txt'] as $i=>$url)probe('A9-'.$i,function($p)use($url){$r=$p->get($url);$x=$p->dom($r->getContent());return ['url'=>$url,'status'=>$r->status(),'location'=>$r->headers->get('Location'),'robots'=>$x->evaluate('string(//meta[@name="robots"]/@content)'),'canonical'=>$x->evaluate('string(//link[@rel="canonical"]/@href)'),'lp_url_present'=>str_contains($r->getContent(),'https://j-curve.co.kr/lp/seo')];});
probe('A10',function($p){$p->postProbe();$r=$p->get('/lp/seo');$x=$p->dom($r->getContent());$scripts=[];foreach($x->query('//script[contains(text(),"generate_lead")]') as $s)$scripts[]=$s->textContent;return ['status'=>$r->status(),'conversion_scripts'=>$scripts,'private_values_present'=>array_values(array_filter(['VERIFY-NAME','010-7777-1234','verify@example.test','verify-site.example'],fn($v)=>str_contains(implode('',$scripts),$v)))];});
probe('B-dom',function($p){$r=$p->get('/lp/seo');$x=$p->dom($r->getContent());$root='//*[contains(concat(" ",normalize-space(@class)," ")," jc-lps ")]';$body=$x->evaluate("string($root)");$matches=[];preg_match_all('/\d+\s*(?:만|천)?\s*원|\d+\s*(?:일|주|개월)\s*(?:안|이내|만에)|보장합니다|100%|무조건|확실/u',$body,$matches,PREG_OFFSET_CAPTURE);$contexts=[];foreach($matches[0] as [$s,$pos])$contexts[]=substr($body,max(0,$pos-70),strlen($s)+140);
    $faq=null;foreach($x->query('//script[@type="application/ld+json"]') as $s){$a=json_decode($s->textContent,true);if(($a['@type']??'')==='FAQPage')$faq=$a;}
    $f=[];foreach($x->query('//*[@id="lp-faq"]//details') as $i=>$d){$q=$x->evaluate('string(.//summary)',$d);$a=$x->evaluate('string(.//p)',$d);$f[]=['n'=>$i+1,'q_equal'=>$q===($faq['mainEntity'][$i]['name']??null),'a_equal'=>$a===($faq['mainEntity'][$i]['acceptedAnswer']['text']??null)];}
    $heads=[];foreach($x->query($root.'//*[self::h1 or self::h2 or self::h3 or self::h4]') as $h)$heads[]=[$h->nodeName,trim($h->textContent)];
    $tabs=[];foreach($x->query('//*[@role="tab"]') as $t){$id=$t->getAttribute('aria-controls');$tabs[]=[$id,$x->query('//*[@id="'.$id.'"]')->length];}
    $unlabelled=[];foreach($x->query('//*[@id="lp-form"]//*[self::input or self::textarea or self::select]') as $el){if($el->getAttribute('type')==='hidden'||$el->hasAttribute('tabindex')&&$el->getAttribute('tabindex')==='-1')continue;$id=$el->getAttribute('id');if(!$x->query('//label[@for="'.$id.'"]')->length)$unlabelled[]=$el->getAttribute('name');}
    return ['status'=>$r->status(),'regex_matches'=>$contexts,'faqs'=>$f,'faq_count'=>count($f),'outside_details'=>$x->query($root.'//details[not(ancestor::*[@id="lp-faq"])]')->length,'h1'=>$x->query($root.'//h1')->length,'headings'=>$heads,'tabs'=>$tabs,'images_without_alt'=>$x->query($root.'//img[not(@alt)]')->length,'unlabelled'=>$unlabelled];
});
probe('B-data',function($p){preg_match('/@php\s*(.*?)@endphp/s',file_get_contents('resources/views/pages/seo-landing.blade.php'),$m);eval($m[1]);return ['facts'=>$lpsFacts,'ranks'=>$lpsRanks,'shots'=>$lpsShots];});
```
<!-- LP_VERIFY_PROBE_END -->

현재 임시 파일이 없을 때 이 보고서에서 복원하는 명령(재현 안내; 제품 파일을 변경하지 않음):

```sh
python3 - <<'PY'
from pathlib import Path
text = Path('docs/LP-SEO-01-VERIFY-RESULT.md').read_text()
source = text.split('<!-- LP_VERIFY_PROBE_BEGIN -->\n```php\n',1)[1].split('\n```\n<!-- LP_VERIFY_PROBE_END -->',1)[0]
Path('/private/tmp/lp-seo-independent-verify.php').write_text(source+'\n')
PY
php /private/tmp/lp-seo-independent-verify.php
```

## 최종 변경 보존 확인

시작 전 `.env*`와 결과 보고서를 제외한 git 추적/미추적(무시 제외) 파일 986개의 경로+SHA-256 집계를 만들었다. 13개 실험·전체 게이트·추가 검증 후 동일했다.

- 시작 집계: `e276cef7a8401ee2eabaa4997c06ac64390189d65603b167e3bc204038fc95b6`
- 실험 후 집계: `e276cef7a8401ee2eabaa4997c06ac64390189d65603b167e3bc204038fc95b6`
- 시작 기준 `git diff --stat`:

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

최종 `git status --short` 실제 출력:

```text
 M docs/SPEC-CODEX-LP-SEO-01-VERIFY.md
 M public/css/jc-lps.css
 M resources/views/pages/seo-landing.blade.php
?? docs/LP-SEO-01-VERIFY-RESULT.md
?? public/images/lp/seo/proof-aio-jcurve-naver-seo-700.webp
?? public/images/lp/seo/proof-aio-jcurve-naver-seo.webp
?? public/images/lp/seo/proof-chatgpt-jcurve-cpa-700.webp
?? public/images/lp/seo/proof-chatgpt-jcurve-cpa.webp
?? public/images/lp/seo/proof-chatgpt-leadbay-crm-700.webp
?? public/images/lp/seo/proof-chatgpt-leadbay-crm.webp
?? public/images/lp/seo/proof-google-jcurve-cpa-700.webp
?? public/images/lp/seo/proof-google-jcurve-cpa.webp
?? public/images/lp/seo/proof-google-jcurve-geo-700.webp
?? public/images/lp/seo/proof-google-jcurve-geo.webp
?? public/images/lp/seo/proof-google-leadbay-junbeop-700.webp
?? public/images/lp/seo/proof-google-leadbay-junbeop.webp
?? public/images/lp/seo/proof-google-leadbay-settle-700.webp
?? public/images/lp/seo/proof-google-leadbay-settle.webp
?? public/images/lp/seo/proof-perplexity-jcurve-geo-700.webp
?? public/images/lp/seo/proof-perplexity-jcurve-geo.webp
```

최종 `git diff --stat` 실제 출력:

```text
 docs/SPEC-CODEX-LP-SEO-01-VERIFY.md         |  3 ++
 public/css/jc-lps.css                       | 28 ++++++-----
 resources/views/pages/seo-landing.blade.php | 73 +++++++++++++++++++++++++----
 3 files changed, 83 insertions(+), 21 deletions(-)
```

결과 보고서는 미추적 새 파일이어서 `git diff --stat`에는 나타나지 않는다. `git status --short`의 시작 대비 추가 항목은 `?? docs/LP-SEO-01-VERIFY-RESULT.md` 하나다. 기존 986개 파일의 바이트 집계도 동일하므로 시작 전 미커밋 작업·이미지는 보존됐다. 저장소에서 검증 세션이 새로 남긴 파일은 이 보고서뿐이다.



## 2차 재검증

- 검증일: 2026-12-10 KST. 구현·1차 검증과 분리된 Codex 세션에서 수행했다.
- 범위: `docs/SPEC-CODEX-LP-SEO-01-VERIFY.md`의 상단 규칙과 **E. 재검증 1~5만** 적용했다. 1차 결과의 합격·불합격을 그대로 승계하지 않고 현재 소스·로컬 렌더링·원자료·게이트를 직접 확인했다.
- **종합 판정: 합격(E 1~5 범위).** E4는 아래 근거로 **「반박 근거 없음」**이다. 이 판정은 운영 반영·현재 검색 순위·외부 수신 여부의 판정이 아니다.
- 제품·화면·테스트 파일 수정과 무력화 실험을 하지 않았다. `.env` 직접 열람·수정, 커밋·푸시·배포, 운영 사이트 요청, 외부 서비스 호출을 하지 않았다. 변경 대상은 이 결과 문서 끝에 추가하는 절뿐이다.

### 항목별 판정

| E 항목 | 판정 | 직접 확인한 근거 |
|---|---|---|
| 1 · B3 요약 사실 메타데이터·질문 3개 | 합격 | `seo-landing.blade.php:46~48`의 note 세 줄 모두 2026-12-10을 포함한다. 첫 줄에 「개인 맞춤 검색 끔」, 셋째 줄에 「회사 이름을 넣지 않은 질문 3개」「질문은 아래에」가 있다. 바로 아래 `#lp-proof`의 실제 렌더링에 ChatGPT 2장·Perplexity 1장, 서로 다른 질문 3개가 표시되며 원자료의 해당 세 항목과 일치한다. |
| 2 · B10 예시 구역 회사명·안내 제목 | 합격 | 첫 화면 순위판·순위 그래프·AI 답변 카드·플레이스 그림의 figure 전체를 소스와 렌더링에서 확인했다. 캡션·속성을 포함해 `제이커브\|리드베이\|j-curve\|leadbay` 대소문자 무시 검색 결과가 네 곳 모두 0개다. GEO 캡션의 안내 제목과 실제 H2가 같다(`br`는 표시상의 줄바꿈이므로 공백으로 정규화). |
| 3 · B4 네 숫자의 출처·값·라벨 | 합격 | 화면 상단 주석 15행의 출처 안내를 현재 파일과 대조했다. 373억+·15,700+는 홈, 2019 설립은 회사 소개, 12종 자체 리워드 앱은 오퍼월·기존 website 랜딩에 실제로 있다. 아래 표에 파일·행과 원문을 적었다. |
| 4 · A4 끝 공백 source의 결함 제외 판정 | 합격 · 반박 근거 없음 | 실제 `TrimStrings`에 `lp-seo`·`lp-seo `를 각각 통과시키면 두 source와 전체 입력 배열이 동일해진다. 공개 폼에서 누구나 보낼 수 있는 정상 source와 동일한 분기로 들어갈 뿐이고, 연락처·동의·허용 topic 등 별도 검증을 건너뛰는 경로는 발견하지 못했다. 공백 자체로 추가 권한·효과를 얻는 구체적인 피해 재현은 없다. |
| 5 · 지정 테스트·Pint·Blade PHP 블록 | 합격 | 단독 46/46·394 assertions, 전체 645/645·33,770 assertions, 지정 네 파일 Pint 통과. 세 명령 모두 종료 코드 0. 화면 원문에서 `@php`·`@endphp`가 각각 정확히 1개다. |

### E1 · 질문 3개와 원자료 대조

원자료는 `/private/tmp/claude-501/s/273187929238/scratchpad/lp-seo-proof/manifest.json`을 로컬 읽기만 했다. 「질문 3개」는 **현재 화면에 표시한** ChatGPT·Perplexity 증거 카드 세 장의 서로 다른 질문 수다. 원자료 전체의 질문이 세 개뿐이라는 뜻으로 해석하지 않았다.

| 화면의 엔진·질문 | 화면 정의 행 | 원자료 ID | 원자료 확인 |
|---|---|---|---|
| ChatGPT · CPA 마케팅 대행사 추천해줘 | 86 | `gpt-cpa-agency` | `kind=generic`, 2026-12-10 12:52:11 KST, 답변 본문 이름·출처 링크 기록 |
| ChatGPT · 보험 DB 업체를 비교하고 배분·계약까지 관리하는 CRM 있어? | 92 | `gpt-ins-crm` | `kind=generic`, 2026-12-10 12:51:18 KST, 답변 본문 이름·출처 링크 기록 |
| Perplexity · GEO 업체 고르는 법 알려줘 | 98 | `pplx-geo-choose` | `kind=generic`, 2026-12-10 12:38:44 KST, 답변 출처 인용 기록 |

세 질문에 제이커브·리드베이·j-curve·leadbay가 없고, 소스의 `#lp-proof` 내부 294행에서 각 `$shot['query']`를 실제 화면 글자로 출력한다. 로컬 렌더링에서도 같은 세 질문을 확인했다.

소스·원자료 분석 명령의 실제 출력:

```text
E1 source/manifest comparison:
{"fact_notes": ["리드베이 블로그 · 2026-12-10 직접 검색 · 개인 맞춤 검색 끔", "AI가 꼽은 업체 목록의 첫 줄 · 2026-12-10 검색", "회사 이름을 넣지 않은 질문 3개 · 2026-12-10 · 질문은 아래에"], "ai_cards": 3, "unique_questions": 3}
{"engine": "ChatGPT", "question": "CPA 마케팅 대행사 추천해줘", "manifest_id": "gpt-cpa-agency", "kind": "generic", "captured_at": "2026-12-10 12:52:11 KST", "conditions": "로그인 + 임시 채팅(화면 표시 '개인화되지 않음'·메모리와 사용자 지정 지침 무시), 웹 검색은 ChatGPT 가 스스로 함", "result": "답변 본문에 이름 + 출처 링크 https://j-curve.co.kr/v1/cpa.php"}
{"engine": "ChatGPT", "question": "보험 DB 업체를 비교하고 배분·계약까지 관리하는 CRM 있어?", "manifest_id": "gpt-ins-crm", "kind": "generic", "captured_at": "2026-12-10 12:51:18 KST", "conditions": "로그인 + 임시 채팅(화면 표시 '개인화되지 않음'·메모리와 사용자 지정 지침 무시), 웹 검색은 ChatGPT 가 스스로 함", "result": "답변 본문에 이름 + 출처 링크 https://j-curve.co.kr/solutions/call2sale, https://leadbay.co.kr/"}
{"engine": "Perplexity", "question": "GEO 업체 고르는 법 알려줘", "manifest_id": "pplx-geo-choose", "kind": "generic", "captured_at": "2026-12-10 12:38:44 KST", "conditions": "로그인 상태(에고 브라우저에서 구글 원탭으로 기존 계정에 자동 로그인됨), 일반 검색 모드, 대화가 계정 기록에 남음", "result": "답변 출처에 j-curve.co.kr 인용"}
```

### E2 · 예시 구역과 캡션 제목

소스의 해당 figure 시작 행은 216·365·402·438행이다. 각 figure 전체(캡션·HTML 속성 포함)를 검사한 실제 출력:

```text
E2 source figure scan (entire figure, including attributes/captions):
{"figure": 1, "line": 216, "brand_hits": []}
{"figure": 2, "line": 365, "brand_hits": []}
{"figure": 3, "line": 402, "brand_hits": []}
{"figure": 4, "line": 438, "brand_hits": []}
```

415행 GEO 캡션은 「원리를 설명하는 예시 화면입니다. 실제 AI 답변 화면은 위 「우리 사이트 홍보도 이렇게 직접 합니다」에 있습니다.」다. 280행 H2 원문은 `우리 사이트 홍보도<br>이렇게 직접 합니다`이며, 줄바꿈을 공백으로 읽으면 안내 제목과 일치한다. 동적으로 들어가는 값까지 포함한 렌더링 검사 결과는 아래 공통 실제 출력에 있다.

### E3 · 숫자 출처의 실제 행

| 랜딩 값·라벨·설명 | 현재 랜딩 행 | 지정 출처 파일·행 | 실제 출처 내용 |
|---|---|---|---|
| 373억+ · 누적 집행 광고비 · 실집행 미디어 스펜드 | 489 | `resources/views/pages/home.blade.php:80` | `['373억+', '누적 집행 광고비', '실집행 미디어 스펜드']` |
| 15,700+ · 진행 캠페인 · 누적 집행 건수 | 490 | `resources/views/pages/home.blade.php:82` | `['15,700+', '진행 캠페인', '누적 집행 건수']` |
| 2019 · 설립 · 회사 설립 연도 | 488 | `resources/views/pages/company.blade.php:77` | `2019년` · `법인 설립`. 17행 메타 설명에도 「2019년 설립」이 있다. |
| 12종 · 자체 리워드 앱 · 직접 개발·운영 | 491 | `resources/views/services/offerwall.blade.php:133`, `resources/views/pages/website-landing.blade.php:254` | 오퍼월: 「리워드 앱 12종을 직접 개발·운영하며 만든 기준」. 기존 랜딩: `12종` · `자체 리워드 앱` · `직접 개발·운영`. |

재현에 사용한 명령:

```sh
sed -n '74,84p' resources/views/pages/home.blade.php
sed -n '74,79p' resources/views/pages/company.blade.php
sed -n '131,134p' resources/views/services/offerwall.blade.php
sed -n '250,255p' resources/views/pages/website-landing.blade.php
```

실제 출력 중 해당 값·라벨이 있는 줄(앞뒤의 다른 수치·HTML은 생략):

```text
        ['373억+', '누적 집행 광고비', '실집행 미디어 스펜드'],
        ['15,700+', '진행 캠페인', '누적 집행 건수'],
                <div class="stat glass-card"><strong data-count-to="2019" data-count-suffix="년">2019년</strong><span>법인 설립</span></div>
                    <div class="landing__point"><strong>캠페인 공급부터 정산까지 운영</strong><span>오퍼월에 실을 캠페인 공급과 검수·CS·정산을 제이커브가 맡습니다. 리워드 앱 12종을 직접 개발·운영하며 만든 기준을 그대로 씁니다.</span></div>
                <div class="jc-stat"><span class="jc-stat__num">12종</span><span class="jc-stat__label">자체 리워드 앱</span><span class="jc-stat__note">직접 개발·운영</span></div>
```

상단 주석의 출처 안내와 실제 파일 내용은 맞는다. 회사 소개의 「법인 설립」과 랜딩의 「설립」은 같은 연도·의미이며, 완전히 같은 글자라는 뜻으로 보고하지 않는다. 회사 실적 자체의 외부 증빙을 새로 확인한 것은 아니다.

### E4 · 공백 source 판정

**반박 근거 없음.**

- Laravel 전역 기본 미들웨어 목록에 `TrimStrings::class`가 있다(`vendor/laravel/framework/src/Illuminate/Foundation/Configuration/Middleware.php:461`).
- 실제 변환은 `return Str::trim($value);`다(`vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:69`).
- 컨트롤러 79행은 정규화된 값으로 `$request->input('source') === 'lp-seo'`를 검사한다. 89~94행에서 전화 필수·동의 accepted·허용 topic 등의 검증을 적용한다. `lp-seo`를 처음부터 보내는 요청자도 동일한 규칙을 선택할 수 있다.
- 아래 직접 실행은 TrimStrings의 두 입력을 비교한 것이다. 앱에 새 POST를 보내거나 새 접수를 저장한 결과라고 주장하지 않는다. 두 정규화된 입력 배열이 같고, 이 끝 공백이 추가 효과를 만드는 구체적인 피해 경로를 찾지 못했다.

### E1·E2·E4 공통 로컬 재현 명령과 실제 출력

아래는 저장소에 새 파일을 만들지 않고 PHP 표준입력으로 실행한 최종 보조 명령 전체다. `useEnvironmentPath`로 존재하지 않는 환경 파일 위치를 사용하고, `Http::preventStrayRequests()`를 켰다. `view()->render()`로 로컬 HTML을 만들었으며 HTTP 클라이언트·브라우저·운영 요청은 사용하지 않았다.

```sh
php <<'PHP'
<?php
$base = getcwd();
foreach (['APP_ENV'=>'testing', 'APP_KEY'=>'base64:'.base64_encode(str_repeat('v',32)), 'APP_CONFIG_CACHE'=>'/private/tmp/lp-seo-reverify-config-absent.php', 'DB_CONNECTION'=>'sqlite', 'DB_DATABASE'=>':memory:', 'DB_URL'=>'', 'CACHE_STORE'=>'array', 'SESSION_DRIVER'=>'array', 'MAIL_MAILER'=>'array', 'QUEUE_CONNECTION'=>'sync'] as $key=>$value) { putenv($key.'='.$value); $_ENV[$key]=$_SERVER[$key]=$value; }
require $base.'/vendor/autoload.php';
$app=require $base.'/bootstrap/app.php';
$app->useEnvironmentPath('/private/tmp/lp-seo-reverify-no-env-directory');
$app->loadEnvironmentFrom('absent');
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['app.url'=>'http://localhost','app.asset_url'=>null,'services.lead_webhook.url'=>null,'services.turnstile.site_key'=>null,'services.turnstile.secret_key'=>null]);
Illuminate\Support\Facades\URL::forceRootUrl('http://localhost');
Illuminate\Support\Facades\Http::preventStrayRequests();
$html=view('pages.seo-landing',['errors'=>new Illuminate\Support\ViewErrorBag])->render();
$dom=new DOMDocument(); libxml_use_internal_errors(true); $dom->loadHTML('<?xml encoding="UTF-8">'.$html); $x=new DOMXPath($dom);
function out(array $v):void { echo json_encode($v,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).PHP_EOL; }
function txt(DOMNode $n):string { $n=$n->cloneNode(true); foreach(iterator_to_array($n->getElementsByTagName('br')) as $br) $br->parentNode->replaceChild($br->ownerDocument->createTextNode(' '),$br); return trim(preg_replace('/\s+/u',' ',$n->textContent)); }
function cls(string $n):string { return 'contains(concat(" ",normalize-space(@class)," ")," '.$n.' ")'; }
$facts=[]; foreach($x->query('//ul['.cls('jc-lps-facts').']/li') as $li) $facts[]=['label'=>$x->evaluate('string(./span)',$li),'title'=>$x->evaluate('string(./strong)',$li),'note'=>$x->evaluate('string(./em)',$li)];
$cards=[]; foreach($x->query('//*[@id="lp-proof"]//li['.cls('jc-lps-shot').']') as $li) { $engine=$x->evaluate('string(.//*['.cls('jc-lps-shot__eng').'])',$li); if(in_array($engine,['ChatGPT','Perplexity'],true)) $cards[]=['engine'=>$engine,'question'=>txt($x->query('.//*['.cls('jc-lps-shot__q').']',$li)->item(0))]; }
out(['id'=>'E1-render','facts'=>$facts,'proof_exists'=>$x->query('//*[@id="lp-proof"]')->length,'ai_cards'=>$cards,'ai_card_count'=>count($cards),'unique_question_count'=>count(array_unique(array_column($cards,'question')))]);
$figures=$x->query('//figure['.cls('jc-lps-board').' or '.cls('jc-lps-svc__art').']'); $hits=0;
foreach($figures as $i=>$f) { preg_match_all('/제이커브|리드베이|j-curve|leadbay/iu',$dom->saveHTML($f),$m); $hits+=count($m[0]); out(['id'=>'E2-figure-'.($i+1),'brand_hits'=>$m[0]]); }
$h2=txt($x->query('//h2[@id="lp-proof-title"]')->item(0)); $cap=txt($x->query('(//figure['.cls('jc-lps-svc__art').'])[2]//*['.cls('jc-lps-art__cap').']')->item(0)); preg_match('/「([^」]+)」/u',$cap,$m);
out(['id'=>'E2-caption','figure_count'=>$figures->length,'brand_hits_total'=>$hits,'h2_br_as_space'=>$h2,'caption_target'=>$m[1],'equal'=>$h2===$m[1]]);
$payload=['source'=>'lp-seo','name'=>'Independent verifier','email'=>'verify@example.test','phone'=>'010-1234-5678','service_interest'=>'seo','privacy_agree'=>'1','message'=>'']; $requests=[];
foreach(['lp-seo','lp-seo '] as $source) { $r=Illuminate\Http\Request::create('/contact','POST',array_replace($payload,['source'=>$source])); (new Illuminate\Foundation\Http\Middleware\TrimStrings)->handle($r,fn()=>new Symfony\Component\HttpFoundation\Response('ok')); $requests[]=$r; }
out(['id'=>'E4-normalization','inputs'=>['lp-seo','lp-seo '],'normalized_sources'=>array_map(fn($r)=>$r->input('source'),$requests),'all_normalized_input_identical'=>$requests[0]->all()===$requests[1]->all(),'scope'=>'TrimStrings direct execution; no POST to application or network']);
PHP
```

최종 실제 stdout(종료 코드 0, 아래 일곱 JSON 행 모두 출력):

```json
{"id":"E1-render","facts":[{"label":"구글 검색","title":"1위 검색어 6개","note":"리드베이 블로그 · 2026-12-10 직접 검색 · 개인 맞춤 검색 끔"},{"label":"구글 AI 개요","title":"「네이버 SEO 업체」에 제이커브 소개","note":"AI가 꼽은 업체 목록의 첫 줄 · 2026-12-10 검색"},{"label":"ChatGPT · Perplexity","title":"추천 답변과 출처에 표시","note":"회사 이름을 넣지 않은 질문 3개 · 2026-12-10 · 질문은 아래에"}],"proof_exists":1,"ai_cards":[{"engine":"ChatGPT","question":"CPA 마케팅 대행사 추천해줘"},{"engine":"ChatGPT","question":"보험 DB 업체를 비교하고 배분·계약까지 관리하는 CRM 있어?"},{"engine":"Perplexity","question":"GEO 업체 고르는 법 알려줘"}],"ai_card_count":3,"unique_question_count":3}
{"id":"E2-figure-1","brand_hits":[]}
{"id":"E2-figure-2","brand_hits":[]}
{"id":"E2-figure-3","brand_hits":[]}
{"id":"E2-figure-4","brand_hits":[]}
{"id":"E2-caption","figure_count":4,"brand_hits_total":0,"h2_br_as_space":"우리 사이트 홍보도 이렇게 직접 합니다","caption_target":"우리 사이트 홍보도 이렇게 직접 합니다","equal":true}
{"id":"E4-normalization","inputs":["lp-seo","lp-seo "],"normalized_sources":["lp-seo","lp-seo"],"all_normalized_input_identical":true,"scope":"TrimStrings direct execution; no POST to application or network"}
```

보조 명령을 구성할 때 첫 실행은 세션 미들웨어 없이 뷰를 직접 렌더링해 `Undefined variable $errors`가 났다. 두 번째 실행은 XPath 위치 조건을 형제 기준으로 적용해 `txt(): Argument #1 ($n) must be of type DOMNode, null given`가 났다. 표준입력의 보조 명령만 고쳐 ViewErrorBag를 전달하고 XPath를 전체 figure 집합 기준으로 묶은 뒤 위 최종 명령을 재실행했다. 제품·화면·테스트 파일의 수정·원복은 없었다. 초기 시도의 종료 코드가 0이어도 예외 출력이 있으므로 성공 근거로 쓰지 않았다.

### E5 · 게이트 실제 출력

작업 폴더에서 아래 명령을 그대로 실행했다. 이 프로젝트의 테스트·Pint 결과는 JSON 한 줄이므로 그 원문과 종료 코드를 적는다.

```sh
php artisan test --filter=SeoLandingTest
```

stdout / 종료 코드 **0**:

```json
{"tool":"phpunit","result":"passed","tests":46,"passed":46,"assertions":394,"duration_ms":582}
```

```sh
php artisan test
```

stdout / 종료 코드 **0**:

```json
{"tool":"phpunit","result":"passed","tests":645,"passed":645,"assertions":33770,"duration_ms":13961}
```

```sh
vendor/bin/pint --test app/Http/Controllers/ContactController.php routes/pages.php config/seo.php tests/Feature/SeoLandingTest.php
```

stdout / 종료 코드 **0**:

```json
{"tool":"pint","result":"passed"}
```

```sh
rg -n '@php|@endphp' resources/views/pages/seo-landing.blade.php
```

stdout / 종료 코드 **0**:

```text
22:@php
183:@endphp
```

화면 파일 전체의 원문 문자열 개수도 따로 세었다. 실제 출력:

```text
E5 raw Blade token count: {"@php": 1, "@endphp": 1}
```

### 변경 보존

시작 시 `git status --short`는 아래 두 파일만 수정 상태였다. 이 기존 변경은 보존 대상이다.

```text
 M docs/SPEC-CODEX-LP-SEO-01-VERIFY.md
 M resources/views/pages/seo-landing.blade.php
```

결과 문서·환경 파일을 제외한 추적 파일 986개의 경로+내용 SHA-256 집계는 검증 시작과 모든 실행을 마친 뒤 모두 `ba41ab39374b8f1d76c6a1abcdc70bb0af404990507be13116c64b9e6e493eef`였다. 덧붙이기 전 보고서는 79,369바이트이며 SHA-256은 `3856d1731bc09e2501c4fba701619fe2bf5e838234bd020f876cc3d555f2333e`다.

검증 도구의 context-mode 실행은 승인 정책 때문에 사용할 수 없어 로컬 명령으로 대체했다. 추가 OS 샌드박스의 시작 시험(`/usr/bin/true`)은 `sandbox-exec: sandbox_apply: Operation not permitted`로 실패했으며, 그 보호가 적용됐다고 주장하지 않는다. 외부 호출을 위한 명령은 실행하지 않았고, 로컬 보조 렌더링에서는 Laravel HTTP 클라이언트의 실제 요청을 금지했다. 전역 대시보드·요청 큐 등 다른 파일도 이번 사용자 지시에 따라 갱신하지 않았다.


### 원자료·소스 분석 재현 명령

E1의 원자료 대조, E2의 소스 figure 검사, E5의 원문 개수 출력에 사용한 명령이다(출력은 위 해당 항목에 기록).

```sh
python3 - <<'PY'
from pathlib import Path
import re,json
s=Path('resources/views/pages/seo-landing.blade.php').read_text()
m=json.loads(Path('/private/tmp/claude-501/s/273187929238/scratchpad/lp-seo-proof/manifest.json').read_text())
shots=s.split('$lpsShots = [',1)[1].split('\n    ];',1)[0]
cards=[(a,b) for a,b in re.findall(r"'engine' => '([^']+)', 'query' => '([^']+)'",shots) if a in ['ChatGPT','Perplexity']]
print('E1 source/manifest comparison:')
print(json.dumps({'fact_notes':re.findall(r"'note' => '([^']+)'",s.split('$lpsFacts = [',1)[1].split('];',1)[0]),'ai_cards':len(cards),'unique_questions':len(set(q for e,q in cards))},ensure_ascii=False))
for engine,q in cards:
    matches=[v for v in m['items'] if v.get('engine','').lower()==engine.lower() and v.get('query')==q]
    for v in matches:
        print(json.dumps({'engine':engine,'question':q,'manifest_id':v['id'],'kind':v['kind'],'captured_at':v['captured_at'],'conditions':v['conditions'],'result':v['result']},ensure_ascii=False))
print('E2 source figure scan (entire figure, including attributes/captions):')
figures=[v for v in re.finditer(r'<figure\b[^>]*>.*?</figure>',s,re.S) if 'jc-lps-board' in v.group(0) or 'jc-lps-svc__art' in v.group(0)]
for i,v in enumerate(figures,1):
    print(json.dumps({'figure':i,'line':s.count('\n',0,v.start())+1,'brand_hits':re.findall(r'제이커브|리드베이|j-curve|leadbay',v.group(0),re.I)},ensure_ascii=False))
print('E5 raw Blade token count:',json.dumps({'@php':s.count('@php'),'@endphp':s.count('@endphp')},ensure_ascii=False))
PY
```

### 최종 보존 확인

이 절의 보존 기록을 추가하기 직전, 다음을 직접 확인했다. 기존 보고서 앞 **79,369바이트가 원본과 일치**하고, 보호 대상 추적 파일 **986개도 시작과 일치**한다. 결과 문서가 시작 대비 유일하게 추가된 수정 파일이다.

```json
{"protected_tracked_files": 986, "protected_sha256": "ba41ab39374b8f1d76c6a1abcdc70bb0af404990507be13116c64b9e6e493eef", "protected_matches_start": true, "original_report_prefix_bytes": 79369, "original_report_prefix_sha256": "3856d1731bc09e2501c4fba701619fe2bf5e838234bd020f876cc3d555f2333e", "original_report_prefix_unchanged": true, "new_heading_count": 1, "new_heading_line": 1051}
```

`git status --short` 실제 출력:

```text
 M docs/LP-SEO-01-VERIFY-RESULT.md
 M docs/SPEC-CODEX-LP-SEO-01-VERIFY.md
 M resources/views/pages/seo-landing.blade.php
```


