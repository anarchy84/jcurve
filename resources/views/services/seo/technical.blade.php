@extends('layouts.app')

{{--
    구글 SEO — 테크니컬 SEO (2026-12-09, 제스토 「홈페이지에 집중해서 진행해」 — SEO 묶음 서비스 확장).
    - 서비스 구성은 다른 대행사 사이트를 참고했지만 문장·수치·사례는 전부 새로 썼다.
    - 제목은 「구글 SEO 최적화」로 둔다 — 「SEO 업체」 검색어는 허브(/seo/)가 맡고, 이 페이지는 구글·기술 진단 쪽 검색어를 받는다(같은 검색어를 두 페이지가 다투지 않게).
    - 구글 공식 사실은 2026-12-09 에 원문으로 확인했다: 세 단계(크롤링·색인 생성·검색결과 게재), 스크립트 렌더링 대기열(영문 원문 기준 — 한국어판은 뜻이 반대로 번역돼 있다),
      생성형 AI 기능의 노출 조건 = 색인 + 스니펫 자격 + 서치 콘솔 「Google 검색 생성형 AI」 설정에서 제외하지 않았을 것(기본값 포함). 순위·기간 보장 표현 금지.
--}}
@php
    $faqs = [
        [
            'question' => '테크니컬 SEO는 무엇인가요?',
            'answer' => '검색엔진이 사이트를 찾아와 읽고 저장하는 과정을 막는 기술 문제를 찾아 고치는 일입니다. 수집 허용 설정, 응답 상태, 대표 주소, 중복 주소, 스크립트 렌더링, 구조화 데이터, 속도 같은 항목을 다룹니다. 글을 더 쓰는 일과는 다른 영역입니다.',
        ],
        [
            'question' => '콘텐츠가 좋은데도 구글에 안 나오는 이유가 무엇인가요?',
            'answer' => '구글이 그 페이지를 아직 읽지 못했거나, 읽었지만 저장하지 않았을 수 있습니다. 수집이 막혀 있거나, 색인 차단 표시가 남아 있거나, 본문이 스크립트를 실행해야만 보이거나, 같은 내용의 다른 주소가 대표로 선택된 경우가 흔합니다. 서치 콘솔의 색인 상태부터 확인합니다.',
        ],
        [
            'question' => '어떤 권한과 자료가 필요한가요?',
            'answer' => '구글 서치 콘솔의 조회 권한이 가장 중요합니다. 분석 도구, 서버 접속 기록, 사이트를 만든 도구와 배포 방식에 대한 정보가 있으면 진단이 정확해집니다. 권한은 고객사 계정에 두고 저희는 조회 권한을 받습니다.',
        ],
        [
            'question' => '수정은 누가 하나요?',
            'answer' => '저희는 문제가 있는 주소와 원인, 고치는 방법을 개발팀이 바로 쓸 수 있는 형태로 전달합니다. 코드와 서버 반영은 고객사 개발팀이나 제작사가 하며, 반영된 뒤 저희가 다시 확인합니다. 저희가 만든 사이트는 수정까지 직접 합니다.',
        ],
        [
            'question' => '아임웹·카페24·워드프레스 같은 제작 도구로 만든 사이트도 가능한가요?',
            'answer' => '가능합니다. 다만 도구마다 고칠 수 있는 범위가 다릅니다. 진단할 때 설정으로 바꿀 수 있는 것과 도구의 한계로 바꾸기 어려운 것을 구분해 알려 드립니다.',
        ],
        [
            'question' => '기술 문제를 고치면 순위가 오르나요?',
            'answer' => '기술 문제를 고치는 것은 검색에 나올 수 있는 조건을 갖추는 일입니다. 읽히지 않던 페이지가 읽히게 되면 노출 기회가 생기지만, 순위는 검색어의 경쟁과 콘텐츠, 신뢰 신호가 함께 결정합니다. 순위나 기간을 보장하지 않습니다.',
        ],
        [
            'question' => 'AI 검색 노출과도 관계가 있나요?',
            'answer' => '있습니다. 구글은 AI 개요와 AI 모드에 나오려면 페이지가 색인되어 있고 검색 결과에 발췌로 표시될 수 있어야 하며, 서치 콘솔의 생성형 AI 설정에서 사이트를 제외하지 않았어야 한다고 안내합니다. AI 전용 파일을 따로 요구하지 않습니다. 기술 기반이 막혀 있으면 그 위의 GEO 작업도 효과를 내기 어렵습니다.',
        ],
    ];
@endphp

@section('title', '구글 SEO 최적화 | 테크니컬 SEO — 수집·색인·렌더링 진단 | 제이커브인터렉티브')
@section('sd_page', '구글 SEO · 테크니컬 SEO')
@section('sd_crumbs', '서비스=/services|SEO=/seo/')
@section('sd_service', '테크니컬 SEO')
@section('meta')
    <meta name="description" content="구글이 사이트를 수집하고 색인하는 과정을 막는 기술 문제를 서치 콘솔 데이터와 실제 응답으로 진단하고, 개발팀이 바로 고칠 수 있는 수정안으로 전달하는 구글 SEO·테크니컬 SEO 서비스.">
    <script type="application/ld+json">
        {!! json_encode([
            '@'.'context' => 'https://schema.org', // 키를 쪼갠 이유: 붙여 쓰면 Blade 지시어로 컴파일됨
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
            ], $faqs),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endsection

@section('content')
    @include('partials.jc.viz.kit')
    <main class="landing">
        <section class="landing__hero landing__hero--media">
            <div class="landing__hero-inner">
                <div class="landing__hero-copy">
                <nav class="subpage__breadcrumb" aria-label="상위 서비스">
                    <a href="{{ route('services.show', ['slug' => 'seo']) }}">SEO · AEO · GEO</a>
                </nav>
                <span class="landing__eyebrow">Google SEO · Technical SEO</span>
                <h1>구글이 읽지 못한 페이지는,<br>순위 경쟁에 오르지 못합니다</h1>
                <p class="landing__lead">글을 더 쓰기 전에, 지금 있는 페이지가 수집되고 색인되는지부터 확인합니다. 서치 콘솔 데이터와 실제 응답을 대조해 막힌 지점을 찾고, 개발팀이 바로 고칠 수 있는 형태로 전달합니다.</p>
                <div class="cta-row">
                    <a class="btn-primary" href="#svc-contact">기술 진단 상담</a>
                    <a class="btn-ghost" href="https://docseo.co.kr/" target="_blank" rel="noopener">SEO·GEO 무료 진단 ↗</a>
                </div>
                </div>
                {{-- 히어로 일러스트(2026-12-09): 직접 그린 평면 SVG, 장식용이라 읽어 주지 않는다 --}}
                <figure class="jc-nc-hero">@include('partials.jc.nc.hero', ['name' => 'seo-technical'])</figure>
            </div>
        </section>

    @include('partials.jc.fig.seo-technical')

        <nav class="landing__local-nav" aria-label="구글 SEO 페이지 내 탐색">
            <div class="landing__local-nav-inner">
                <a href="#tc-stages">세 단계</a>
                <a href="#tc-audit">진단 항목</a>
                <a href="#tc-urls">대표 주소</a>
                <a href="#tc-render">렌더링</a>
                <a href="#tc-data">확인 자료</a>
                <a href="#tc-process">진행 과정</a>
                <a href="#tc-deliverables">제공 항목</a>
                <a href="#tc-ai">AI 검색</a>
                <a href="#free-check">무료 진단</a>
                <a href="#tc-faq">FAQ</a>
                <a href="#svc-contact">문의</a>
            </div>
        </nav>

        <section id="tc-stages" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">How Search Works</span>
                <h2 class="landing__head">수집, 색인, 노출 — 어디에서 멈췄는지부터</h2>
                <div class="prose">
                    <p>구글 검색은 페이지를 찾아와 읽고(수집), 내용을 분석해 저장하고(색인), 검색어에 맞는 결과로 보여 줍니다(노출). 앞 단계에서 멈춘 페이지는 뒤 단계로 가지 못합니다.</p>
                    <p>검색에 안 나온다는 문제는 같아 보여도 원인이 다릅니다. 수집이 막힌 페이지에 글을 보강해도 달라지지 않고, 색인은 됐는데 순위가 낮은 페이지에 수집 설정을 고쳐도 달라지지 않습니다. 그래서 어느 단계에서 멈췄는지를 먼저 나눕니다.</p>
                </div>
                <div class="steps">
                    <div class="steps__item"><strong>수집 — 찾아와서 읽을 수 있는가</strong><p>수집 허용 설정, 사이트맵, 내부 링크, 응답 상태와 서버 응답 속도를 봅니다.</p></div>
                    <div class="steps__item"><strong>색인 — 저장할 가치가 있는 하나의 문서인가</strong><p>색인 차단 표시, 대표 주소, 중복 주소, 본문이 실제로 문서에 들어 있는지를 봅니다.</p></div>
                    <div class="steps__item"><strong>노출 — 어떤 검색어에 어떤 모습으로 나오는가</strong><p>제목과 설명, 구조화 데이터, 검색어별 노출과 클릭을 봅니다.</p></div>
                </div>
            </div>
        </section>

        <section id="tc-audit" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Audit Scope</span>
                <h2 class="landing__head">진단하는 여덟 가지 영역</h2>
                <p class="landing__body">사이트 전체를 수집해 얻은 결과와 서치 콘솔이 알려 주는 상태를 주소 단위로 맞춰 봅니다. 문제를 나열하는 데서 끝내지 않고 영향이 큰 순서로 정리합니다.</p>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>수집 허용과 사이트맵</strong><span>수집을 막는 규칙, 사이트맵에 빠지거나 잘못 들어간 주소를 확인합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>응답 상태와 이동</strong><span>없는 페이지, 서버 오류, 여러 번 이어지는 이동, 없는 페이지인데 정상으로 응답하는 주소를 찾습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>색인 설정</strong><span>색인 차단 표시와 대표 주소 표시가 의도와 맞는지 봅니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>중복 주소</strong><span>같은 내용이 여러 주소로 열리는 경우를 찾아 대표 하나로 모읍니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>렌더링</strong><span>스크립트를 실행하기 전의 문서에 본문과 링크가 있는지 확인합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>주소 구조와 내부 링크</strong><span>중요한 페이지가 몇 번 만에 도달되는지, 어디에서도 연결되지 않은 페이지가 있는지 봅니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>구조화 데이터</strong><span>화면의 내용과 맞게 들어 있는지, 문법 오류가 없는지 검사합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>페이지 경험</strong><span>실제 사용자 기준의 로딩·반응·화면 안정성(핵심 웹 지표)과 모바일 화면을 확인합니다.</span></div>
                </div>
                {{-- 그림(2026-12-09): 주소 단위 진단표. 칸 이름은 위 여덟 영역의 말이고, 값은 형식을 보여 주는 예시다 --}}
                <div class="jf jf--in">
                    <div class="jf__in">
                        <p class="jf__cap"><b>주소 단위 진단표</b> · 영향이 큰 순서로 정리해 전달합니다</p>
                        <div class="jf-scroll">
                            <table class="jf-sheet">
                                <thead><tr><th>주소</th><th>응답 상태와 이동</th><th>색인 설정</th><th>대표 주소</th><th>렌더링</th><th>순서</th></tr></thead>
                                <tbody>
                                    <tr class="is-on"><td><span class="jf-sk" style="width:130px"></span></td><td><span class="jf-tag">정상</span></td><td><span class="jf-tag jf-tag--b">색인 차단 표시</span></td><td><span class="jf-tag">의도와 일치</span></td><td><span class="jf-tag">본문 있음</span></td><td>1</td></tr>
                                    <tr><td><span class="jf-sk" style="width:104px"></span></td><td><span class="jf-tag jf-tag--b">이동이 여러 번</span></td><td><span class="jf-tag">허용</span></td><td><span class="jf-tag">의도와 일치</span></td><td><span class="jf-tag">본문 있음</span></td><td>2</td></tr>
                                    <tr><td><span class="jf-sk" style="width:150px"></span></td><td><span class="jf-tag">정상</span></td><td><span class="jf-tag">허용</span></td><td><span class="jf-tag jf-tag--b">다른 주소를 가리킴</span></td><td><span class="jf-tag">본문 있음</span></td><td>3</td></tr>
                                    <tr><td><span class="jf-sk" style="width:118px"></span></td><td><span class="jf-tag">정상</span></td><td><span class="jf-tag">허용</span></td><td><span class="jf-tag">의도와 일치</span></td><td><span class="jf-tag jf-tag--b">스크립트 실행 전 본문 없음</span></td><td>4</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="jf__note">표의 값은 형식을 보여 주는 예시입니다. 실제 진단표에는 주소와 근거 자료를 함께 적습니다.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="tc-urls" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Canonical URLs</span>
                <h2 class="landing__head">주소가 여러 개면, 평가도 나뉩니다</h2>
                <p class="landing__body">사람에게는 같은 페이지여도 검색엔진에는 주소가 다르면 다른 문서입니다. 같은 내용이 여러 주소로 열리면 수집이 낭비되고, 어느 주소를 대표로 볼지를 검색엔진이 대신 정하게 됩니다.</p>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>주소가 늘어나는 흔한 경우</h3>
                        <ul>
                            <li>정렬·필터·검색 조건이 주소 뒤에 붙는 목록</li>
                            <li>광고·유입 표시가 붙은 주소</li>
                            <li>www 유무, 끝 슬래시, 대소문자 차이</li>
                            <li>같은 상품이 여러 분류 주소로 열리는 쇼핑몰</li>
                            <li>인쇄용·모바일용으로 따로 만든 주소</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>정리하는 방법</h3>
                        <ul>
                            <li>대표 주소를 정하고 페이지에 표시합니다</li>
                            <li>변형 주소는 대표 주소로 영구 이동시킵니다</li>
                            <li>내부 링크와 사이트맵은 대표 주소만 씁니다</li>
                            <li>색인할 필요가 없는 조합은 수집 대상에서 뺍니다</li>
                        </ul>
                    </div>
                </div>
                <p class="landing__note">대표 주소 표시는 검색엔진에 주는 요청이며, 내부 링크와 사이트맵이 다른 주소를 가리키면 따르지 않을 수 있습니다. 그래서 신호를 한 방향으로 맞춥니다.</p>
            </div>
        </section>

        <section id="tc-render" class="landing__section landing__section--light">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Rendering</span>
                <h2 class="landing__head">화면에는 보이는데, 문서에는 없는 내용</h2>
                <p class="landing__body">요즘 사이트는 브라우저가 스크립트를 실행한 뒤에야 본문을 그리는 경우가 많습니다. 구글은 스크립트를 실행해 페이지를 읽지만, 그 과정은 수집과 따로 진행되어 늦어질 수 있고, 실행에 실패하면 빈 문서로 남습니다.</p>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>처음 받은 문서</strong><span>스크립트를 실행하기 전의 문서에 제목·본문·링크가 들어 있는지 확인합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>눌러야 나오는 내용</strong><span>버튼을 누르거나 스크롤해야 불러오는 내용은 읽히지 않을 수 있습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>링크의 형태</strong><span>주소가 있는 링크가 아니라 스크립트 동작으로만 이동하는 메뉴는 따라가지 못합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>구글이 본 화면</strong><span>서치 콘솔의 주소 검사로 구글이 실제로 그린 화면과 문서를 확인합니다.</span></div>
                </div>
                <p class="landing__note">해결 방법은 사이트를 만든 방식에 따라 다릅니다. 서버에서 문서를 완성해 보내는 방식으로 바꿀지, 핵심 내용만 처음 문서에 넣을지를 개발팀과 함께 정합니다.</p>
            </div>
        </section>

        <section id="tc-data" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Evidence</span>
                <h2 class="landing__head">추측이 아니라, 자료를 맞춰 봅니다</h2>
                <p class="landing__body">도구 하나의 점수로 판단하지 않습니다. 구글이 알려 주는 상태와 사이트의 실제 응답을 같은 주소끼리 나란히 놓습니다.</p>
                <div class="compare-table-wrap">
                    <table class="compare-table">
                        <thead>
                            <tr><th scope="col">자료</th><th scope="col">알 수 있는 것</th><th scope="col">한계</th></tr>
                        </thead>
                        <tbody>
                            <tr><th scope="row">서치 콘솔 색인 보고서</th><td>색인된 주소와 제외된 주소, 제외 사유</td><td>표본이며 반영이 늦습니다</td></tr>
                            <tr><th scope="row">서치 콘솔 주소 검사</th><td>주소 하나의 수집·색인 상태와 구글이 본 화면</td><td>한 번에 한 주소씩 확인합니다</td></tr>
                            <tr><th scope="row">사이트 전체 수집 결과</th><td>모든 주소의 응답, 이동, 대표 주소, 내부 링크</td><td>구글의 판단이 아니라 사이트의 상태입니다</td></tr>
                            <tr><th scope="row">서버 접속 기록</th><td>구글 로봇이 실제로 방문한 주소와 빈도</td><td>받을 수 있는 환경에서만 봅니다</td></tr>
                            <tr><th scope="row">실사용자 속도 데이터</th><td>방문자가 겪은 로딩·반응·화면 안정성</td><td>방문이 적은 페이지는 자료가 없습니다</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- SEO·GEO 무료 진단 띠(2026-12-09): 닥터SEO 로 새 창 이동 --}}
        @include('partials.jc.svc-freecheck')

        <section id="tc-process" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">Process</span>
                <h2 class="landing__head">진단하고, 전달하고, 반영된 뒤 다시 봅니다</h2>
                <div class="steps">
                    <div class="steps__item"><strong>권한과 자료를 받습니다</strong><p>서치 콘솔 조회 권한과 사이트를 만든 방식, 배포 과정에 대한 정보를 받습니다.</p></div>
                    <div class="steps__item"><strong>사이트 전체를 수집해 대조합니다</strong><p>모든 주소의 응답과 설정을 모으고, 서치 콘솔의 색인 상태와 주소 단위로 맞춰 봅니다.</p></div>
                    <div class="steps__item"><strong>문제를 나누고 순서를 매깁니다</strong><p>수집·색인·노출 중 어느 단계의 문제인지 나누고, 영향받는 주소 수와 중요도로 우선순위를 정합니다.</p></div>
                    <div class="steps__item"><strong>수정안을 전달합니다</strong><p>문제가 있는 주소, 원인, 고치는 방법과 확인 방법을 개발팀이 바로 쓸 수 있게 적어 드립니다.</p></div>
                    <div class="steps__item"><strong>반영을 확인합니다</strong><p>고친 주소를 다시 요청해 의도대로 바뀌었는지 보고, 필요하면 재수집을 요청합니다.</p></div>
                    <div class="steps__item"><strong>색인 상태를 다시 점검합니다</strong><p>시간을 두고 색인과 노출이 어떻게 달라졌는지 확인하고 다음 과제를 정리합니다.</p></div>
                </div>
            </div>
        </section>

        <section id="tc-deliverables" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner">
                <span class="landing__eyebrow">Deliverables</span>
                <h2 class="landing__head">개발팀과 마케팅팀이 같이 보는 문서</h2>
                <div class="landing__points">
                    <div class="landing__point"><strong>기술 진단 리포트</strong><span>단계별 문제와 근거 자료, 영향받는 주소를 정리합니다.</span></div>
                    <div class="landing__point"><strong>우선순위 수정 목록</strong><span>먼저 고칠 것부터 순서를 매기고 예상되는 작업 범위를 적습니다.</span></div>
                    <div class="landing__point"><strong>주소 단위 자료</strong><span>문제가 있는 주소와 현재 상태를 표로 전달해 개발팀이 바로 확인할 수 있게 합니다.</span></div>
                    <div class="landing__point"><strong>수정 요청서</strong><span>원인, 고치는 방법, 반영 뒤 확인하는 방법을 항목마다 적습니다.</span></div>
                    <div class="landing__point"><strong>반영 확인 결과</strong><span>고친 항목을 다시 검사한 결과와 남은 항목을 알려 드립니다.</span></div>
                    <div class="landing__point"><strong>재점검 리포트</strong><span>색인과 노출의 변화, 새로 생긴 문제와 다음 과제를 정리합니다.</span></div>
                </div>
            </div>
        </section>

        <section id="tc-ai" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Foundation for AI Search</span>
                <h2 class="landing__head">AI 검색도 이 기반 위에 있습니다</h2>
                <p class="landing__body">구글은 생성형 AI 검색에 나오기 위한 최적화도 여전히 SEO라고 안내합니다. AI 개요와 AI 모드에 나오려면 페이지가 색인되어 있고 검색 결과에 발췌로 표시될 수 있어야 하며, 서치 콘솔의 생성형 AI 설정에서 사이트를 제외하지 않았어야 합니다(기본값은 포함). AI 전용 파일이나 별도의 표시를 요구하지 않습니다.</p>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>기술 기반이 먼저인 이유</h3>
                        <ul>
                            <li>색인되지 않은 페이지는 AI 답변의 근거가 될 수 없습니다</li>
                            <li>본문이 문서에 없으면 인용할 문장도 없습니다</li>
                            <li>대표 주소가 흩어져 있으면 출처 주소도 흩어집니다</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>이어서 하는 일</h3>
                        <ul>
                            <li>질문에 답하는 콘텐츠 구조 — AEO</li>
                            <li>엔티티와 근거·출처 정비 — GEO</li>
                            <li>질문별 언급과 인용 기록 — AI 검색 노출 모니터링</li>
                        </ul>
                    </div>
                </div>
                <div class="cta-row" style="margin-top:32px;">
                    <a class="btn-ghost" href="{{ route('services.seo.geo') }}">GEO 서비스 보기 →</a>
                    <a class="btn-ghost" href="{{ route('services.seo.ai-visibility') }}">AI 검색 노출 모니터링 →</a>
                </div>
            </div>
        </section>

        <section id="tc-faq" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">FAQ</span>
                <h2 class="landing__head">기술 진단을 맡기기 전에</h2>
                <div class="faq">
                    @foreach ($faqs as $faq)
                        <details class="faq__item">
                            <summary>{{ $faq['question'] }}</summary>
                            <p>{{ $faq['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
                <div class="subcards">
                    <a class="subcard" href="{{ route('services.seo.naver') }}"><strong>네이버 SEO</strong><p>네이버의 수집·색인 상태와 검색어별 노출을 점검합니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.migration') }}"><strong>SEO 마이그레이션</strong><p>리뉴얼·도메인 이전 때 검색 유입을 지킵니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('seo.check') }}"><strong>무료 SEO 자가진단</strong><p>주소 하나를 넣어 기본 항목을 바로 확인합니다.</p><span>진단하기 →</span></a>
                    <a class="subcard" href="{{ route('services.show', ['slug' => 'seo']) }}"><strong>SEO 전체 서비스</strong><p>기술·콘텐츠·신뢰·전환을 함께 보는 검색 최적화.</p><span>SEO 자세히 →</span></a>
                </div>
            </div>
        </section>

        @include('partials.jc.svc-contact', [
            'source' => 'svc-seo-technical',
            'heading' => '검색에 안 나오는 페이지가 있다면',
            'lead' => '홈페이지 주소와 증상만 알려 주세요. 어느 단계에서 멈췄는지 확인할 범위를 정리해 연락드리겠습니다.',
            'asks' => [
                '홈페이지 주소와 사이트를 만든 도구(알고 있다면)',
                '증상 — 예: 새 글이 검색에 안 나온다, 색인 수가 줄었다',
                '구글 서치 콘솔을 쓰고 있는지',
            ],
            'hint' => '홈페이지 주소, 사이트를 만든 도구, 겪고 있는 증상을 아는 범위까지 적어 주세요.',
            'button' => '기술 진단 상담 신청',
        ])
    </main>
@endsection
