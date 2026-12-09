@extends('layouts.app')

{{--
    네이버 SEO (2026-12-09, 제스토 「홈페이지에 집중해서 진행해」 — SEO 묶음 서비스 확장).
    - 서비스 구성은 다른 대행사 사이트를 참고했지만 문장·수치·사례는 전부 새로 썼다.
    - 제목은 「네이버 SEO 최적화」로 둔다 — 「SEO 업체」 검색어는 허브(/seo/)가 맡는다(같은 검색어를 두 페이지가 다투지 않게).
    - 네이버 공식 사실은 2026-12-09 에 원문으로 확인했다: 서치어드바이저 메뉴(요청 > 사이트맵 제출·RSS 제출·웹 페이지 수집, 검증 > robots.txt, 리포트 > 사이트 진단·수집 현황·콘텐츠 노출/클릭),
      「AI 브리핑」(2025-03 출시)·「AI탭」(붙여 쓴다, 2026-06-26 정식), AI 브리핑용 기술 설정 안내는 없음, 검색 공식 블로그의 「현재 검색 결과에 잘 노출되는 글은 AI 브리핑에 인용될 확률이 높다」.
      수집 요청은 반영·노출을 보장하지 않는다고 가이드에 적혀 있다. 순위·노출 보장 표현 금지.
    - 블로그·카페 글을 대신 써서 상위에 올린다는 식의 약속은 하지 않는다. 홈페이지와 공식 자산의 정비가 이 페이지의 범위다.
--}}
@php
    $faqs = [
        [
            'question' => '네이버 SEO는 구글 SEO와 무엇이 다른가요?',
            'answer' => '수집과 색인이라는 원리는 같지만 확인하는 도구와 검색 결과의 구성이 다릅니다. 네이버는 서치어드바이저로 수집·색인 상태를 확인하고, 검색 결과에는 블로그·카페·플레이스·쇼핑 같은 네이버 서비스와 웹사이트가 함께 나옵니다. 그래서 홈페이지 정비와 함께, 검색어마다 어떤 영역에 무엇이 나오는지를 따로 확인합니다.',
        ],
        [
            'question' => '홈페이지를 만들었는데 네이버에서 검색되지 않습니다. 왜 그런가요?',
            'answer' => '서치어드바이저에 사이트를 등록하지 않았거나, 수집을 막는 설정이 남아 있거나, 사이트맵을 제출하지 않은 경우가 많습니다. 수집은 됐지만 다른 영역에 밀려 첫 화면에 보이지 않는 경우도 있습니다. 수집·색인 상태와 실제 검색 화면을 나눠서 확인합니다.',
        ],
        [
            'question' => '네이버 블로그를 운영해야 하나요?',
            'answer' => '검색어에 따라 다릅니다. 정보를 찾는 검색어는 블로그와 카페 글이 많이 나오고, 브랜드나 서비스를 직접 찾는 검색어는 홈페이지와 플레이스가 중요합니다. 검색어별로 첫 화면을 기록한 뒤, 홈페이지로 충분한 검색어와 다른 자산이 필요한 검색어를 구분해 알려 드립니다.',
        ],
        [
            'question' => '서치어드바이저 권한이 없어도 진단할 수 있나요?',
            'answer' => '공개된 검색 결과와 사이트의 응답만으로도 기본 진단은 가능합니다. 다만 수집·색인 현황과 검색 유입은 서치어드바이저에서만 확인할 수 있어, 사이트 소유 확인을 먼저 하시도록 안내합니다. 계정과 권한은 고객사에 둡니다.',
        ],
        [
            'question' => '네이버 AI 브리핑에 나오려면 따로 해야 할 일이 있나요?',
            'answer' => '네이버가 사이트 운영자에게 AI 브리핑용 기술 설정을 공식으로 안내한 것은 없습니다. 네이버 검색 공식 블로그는 지금 검색 결과에 잘 노출되는 글이 AI 브리핑에도 인용될 가능성이 높다고 설명합니다. 그래서 수집·색인이 정상인지, 질문에 답하는 내용이 글자로 들어 있는지 같은 기본 조건을 정비하고, 실제 답변에 어떻게 나오는지는 질문을 정해 기록합니다. 노출을 보장하지 않습니다.',
        ],
        [
            'question' => '네이버 검색 순위를 보장하나요?',
            'answer' => '보장하지 않습니다. 저희가 하는 일은 홈페이지가 정상적으로 수집·색인되고 검색어에 맞는 정보를 갖추도록 고치는 것입니다. 검색 결과의 구성과 순위는 네이버가 결정하며, 검색어와 시점에 따라 달라집니다.',
        ],
        [
            'question' => '플레이스나 쇼핑 최적화도 함께 맡길 수 있나요?',
            'answer' => '가능합니다. 지역과 업종을 함께 찾는 검색어는 플레이스가, 상품을 찾는 검색어는 쇼핑이 첫 화면을 차지하는 경우가 많습니다. 진단에서 필요한 영역이 확인되면 네이버 플레이스·네이버 쇼핑 서비스와 범위를 묶어 제안합니다.',
        ],
    ];
@endphp

@section('title', '네이버 SEO 최적화 | 서치어드바이저 수집·색인·노출 점검 | 제이커브인터렉티브')
@section('sd_page', '네이버 SEO')
@section('sd_crumbs', '서비스=/services|SEO=/seo/')
@section('sd_service', '네이버 SEO')
@section('meta')
    <meta name="description" content="홈페이지가 네이버에 수집·색인되는지 서치어드바이저로 확인하고, 검색어마다 첫 화면에 어떤 영역이 나오는지 기록해 고칠 순서를 정하는 네이버 SEO. 검색어별 진단표와 페이지별 수정 내역을 드립니다.">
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
                <span class="landing__eyebrow">Naver SEO</span>
                <h1>네이버에서 홈페이지가 안 보인다면,<br>수집부터 확인합니다</h1>
                <p class="landing__lead">네이버 검색에는 블로그·카페·플레이스 같은 네이버 서비스와 웹사이트가 한 화면에 함께 나옵니다. 홈페이지가 수집·색인되는지 확인하고, 검색어마다 첫 화면에 무엇이 나오는지 기록해 고칠 순서를 정합니다.</p>
                <div class="cta-row">
                    <a class="btn-primary" href="#svc-contact">네이버 SEO 상담</a>
                    <a class="btn-ghost" href="https://docseo.co.kr/" target="_blank" rel="noopener">SEO·GEO 무료 진단 ↗</a>
                </div>
                </div>
                {{-- 히어로 일러스트(2026-12-09): 직접 그린 평면 SVG, 장식용이라 읽어 주지 않는다 --}}
                <figure class="jc-nc-hero">@include('partials.jc.nc.hero', ['name' => 'seo-naver'])</figure>
            </div>
        </section>

    @include('partials.jc.fig.seo-naver')

        <nav class="landing__local-nav" aria-label="네이버 SEO 페이지 내 탐색">
            <div class="landing__local-nav-inner">
                <a href="#nv-diff">네이버 검색의 특징</a>
                <a href="#nv-collect">수집·색인</a>
                <a href="#nv-serp">검색어별 기록</a>
                <a href="#nv-onpage">페이지 개선</a>
                <a href="#nv-assets">함께 보는 자산</a>
                <a href="#nv-ai">AI 브리핑</a>
                <a href="#nv-process">진행 과정</a>
                <a href="#nv-deliverables">제공 항목</a>
                <a href="#free-check">무료 진단</a>
                <a href="#nv-faq">FAQ</a>
                <a href="#svc-contact">문의</a>
            </div>
        </nav>

        <section id="nv-diff" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">How Naver Search Differs</span>
                <h2 class="landing__head">한 화면에, 여러 종류의 결과가 함께 나옵니다</h2>
                <div class="prose">
                    <p>네이버에서 검색하면 웹사이트만 나열되지 않습니다. 블로그와 카페 글, 지식iN 답변, 플레이스, 쇼핑, 뉴스, 그리고 AI가 정리한 답이 검색어에 따라 다른 순서로 묶여 나옵니다.</p>
                    <p>그래서 홈페이지를 아무리 잘 만들어도 첫 화면에 웹사이트 영역이 거의 없는 검색어가 있고, 반대로 브랜드 이름을 찾는 검색어처럼 홈페이지가 가장 먼저 보여야 하는 검색어가 있습니다. 네이버 SEO는 홈페이지가 정상적으로 수집되게 하는 일과, 검색어마다 어떤 자산이 필요한지 판단하는 일을 함께 합니다.</p>
                </div>
                <div class="landing__callout">홈페이지를 고치기 전에, 그 검색어의 첫 화면에 무엇이 나오는지부터 봅니다.</div>
            </div>
        </section>

        <section id="nv-collect" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Crawling &amp; Indexing</span>
                <h2 class="landing__head">네이버가 홈페이지를 읽고 있는지 확인합니다</h2>
                <p class="landing__body">네이버 서치어드바이저는 사이트 운영자가 수집과 색인 상태를 확인하고 요청할 수 있는 공식 도구입니다. 사이트를 등록하지 않았거나 설정이 빠져 있으면 좋은 페이지도 검색에 나오지 않습니다.</p>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>사이트 등록과 소유 확인</strong><span>서치어드바이저에 사이트가 등록되어 있고 소유 확인이 유지되는지 봅니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>수집 허용 설정</strong><span>네이버 검색 로봇의 수집을 막는 규칙이 있는지, 막을 필요가 없는 주소까지 막고 있지 않은지 확인합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>사이트맵과 RSS</strong><span>제출되어 있는지, 들어 있는 주소가 지금 사이트와 맞는지 대조합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>수집 요청</strong><span>새로 만들거나 고친 페이지를 네이버에 알려 수집을 요청합니다. 요청해도 반영까지 시간이 걸리며 노출이 보장되지는 않습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>수집·색인 현황</strong><span>서치어드바이저의 사이트 진단과 수집 현황에서 색인된 주소, 제외된 주소, 수집 오류를 확인하고 원인을 찾습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>읽히는 본문</strong><span>스크립트를 실행하기 전의 문서에 제목과 본문이 글자로 들어 있는지 봅니다.</span></div>
                </div>
                <p class="landing__note">서치어드바이저 계정과 사이트 소유 권한은 고객사에 둡니다. 저희는 조회와 요청에 필요한 권한만 받아 진행합니다.</p>
            </div>
        </section>

        <section id="nv-serp" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Search Results Record</span>
                <h2 class="landing__head">검색어마다 첫 화면을 기록합니다</h2>
                <p class="landing__body">고객이 쓸 검색어를 목적별로 모으고, 각 검색어를 실제로 조회해 첫 화면의 구성을 남깁니다. 이 기록이 홈페이지로 풀 검색어와 다른 자산이 필요한 검색어를 나누는 기준입니다.</p>
                <div class="compare-table-wrap">
                    <table class="compare-table">
                        <thead>
                            <tr><th scope="col">검색어의 성격</th><th scope="col">예시</th><th scope="col">기록에서 확인하는 것</th></tr>
                        </thead>
                        <tbody>
                            <tr><th scope="row">브랜드를 직접 찾음</th><td>회사 이름, 회사 이름과 서비스</td><td>공식 홈페이지가 가장 먼저 보이는지, 정보가 정확한지</td></tr>
                            <tr><th scope="row">지역과 업종을 함께 찾음</th><td>지역 이름과 업종</td><td>플레이스 영역의 비중과 우리 매장의 표시 상태</td></tr>
                            <tr><th scope="row">방법·정보를 찾음</th><td>고르는 법, 비용, 차이</td><td>블로그·카페·지식iN과 웹사이트 가운데 무엇이 나오는지</td></tr>
                            <tr><th scope="row">상품을 찾음</th><td>상품 이름, 상품 종류</td><td>쇼핑 영역의 비중과 상품 정보의 표시</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="landing__note">검색 결과의 구성은 검색어와 시점, 기기에 따라 달라집니다. 위 표는 확인하는 관점을 보여 주는 것이며, 실제 구성은 조회한 날짜·기기와 함께 기록합니다.</p>
            </div>
        </section>

        <section id="nv-onpage" class="landing__section landing__section--light">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">On-page</span>
                <h2 class="landing__head">페이지마다 고칠 것을 정리합니다</h2>
                <p class="landing__body">검색어 기록에서 홈페이지가 답해야 할 검색어가 정해지면, 그 검색어를 받을 페이지를 하나씩 정하고 부족한 것을 채웁니다.</p>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>제목과 설명</strong><span>페이지마다 내용에 맞는 제목과 설명이 따로 있는지, 여러 페이지가 같은 문구를 쓰고 있지 않은지 봅니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>검색어와 페이지의 짝</strong><span>검색어 하나를 여러 페이지가 나눠 받거나, 받을 페이지가 아예 없는 경우를 찾습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>글자로 된 본문</strong><span>핵심 설명과 가격·조건이 이미지 안에만 있지 않은지 확인하고 글자로 옮깁니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>공유 정보와 대표 주소</strong><span>공유할 때 보이는 제목·이미지와 대표 주소 표시가 페이지와 맞는지 봅니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>모바일 화면</strong><span>모바일에서 본문과 버튼이 제대로 보이고 눌리는지 확인합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>구조화 데이터</strong><span>회사·서비스·위치 경로 같은 정보가 화면의 내용과 맞게 들어 있는지 검사합니다.</span></div>
                </div>
            </div>
        </section>

        <section id="nv-assets" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Beyond the Website</span>
                <h2 class="landing__head">홈페이지 밖의 네이버 자산도 함께 봅니다</h2>
                <p class="landing__body">검색어 기록에서 플레이스나 쇼핑이 첫 화면을 차지하는 것으로 확인되면, 홈페이지만 고쳐서는 닿지 않습니다. 필요한 영역을 구분해 범위를 정합니다.</p>
                <div class="subcards">
                    <a class="subcard" href="{{ route('services.seo.sub', ['sub' => 'naver-place']) }}"><strong>네이버 플레이스</strong><p>지역과 업종을 함께 찾는 검색어. 검색 노출부터 전화·예약·길찾기까지.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.sub', ['sub' => 'naver-shopping']) }}"><strong>네이버 쇼핑</strong><p>상품을 찾는 검색어. 상품 데이터와 검색의도, 구매 전환의 연결.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.brand-analysis') }}"><strong>브랜드 검색 분석</strong><p>채널마다 다른 정보를 한 번에 모아 어긋난 곳을 찾습니다.</p><span>자세히 →</span></a>
                </div>
                <p class="landing__note">블로그·카페 글을 대량으로 만들어 검색 결과를 채우는 방식은 진행하지 않습니다. 공식 홈페이지와 고객사가 직접 운영하는 자산을 정비합니다.</p>
            </div>
        </section>

        <section id="nv-ai" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">AI Briefing</span>
                <h2 class="landing__head">네이버의 AI 답변은 어떻게 대응하는가</h2>
                <p class="landing__body">네이버는 검색 결과에 AI가 정리한 답을 보여 주는 AI 브리핑을 2025년 3월에 시작했고, 대화형으로 검색하는 AI탭을 2026년 6월에 정식으로 열었습니다. 사이트 운영자가 여기에 나오기 위해 넣어야 할 기술 설정을 네이버가 공식으로 안내한 것은 없습니다. 네이버 검색 공식 블로그는 지금 검색 결과에 잘 노출되는 글이 AI 브리핑에도 인용될 가능성이 높다고 설명합니다.</p>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>지금 할 수 있는 것</h3>
                        <ul>
                            <li>수집과 색인이 정상인지 확인합니다</li>
                            <li>질문에 답하는 내용을 글자로, 페이지 앞쪽에 둡니다</li>
                            <li>회사·서비스 정보가 채널마다 같은지 맞춥니다</li>
                            <li>질문을 정해 실제 답변을 기록합니다</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>하지 않는 것</h3>
                        <ul>
                            <li>AI 브리핑 노출을 보장한다는 약속</li>
                            <li>공식 근거 없는 전용 설정 판매</li>
                            <li>화면에 없는 내용을 코드에만 넣는 방식</li>
                        </ul>
                    </div>
                </div>
                <div class="cta-row" style="margin-top:32px;">
                    <a class="btn-ghost" href="{{ route('services.seo.geo') }}">GEO 서비스 보기 →</a>
                    <a class="btn-ghost" href="{{ route('services.seo.ai-visibility') }}">AI 검색 노출 모니터링 →</a>
                </div>
            </div>
        </section>

        {{-- SEO·GEO 무료 진단 띠(2026-12-09): 닥터SEO 로 새 창 이동 --}}
        @include('partials.jc.svc-freecheck')

        <section id="nv-process" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">Process</span>
                <h2 class="landing__head">수집 상태, 검색 화면, 페이지 순서로 진행합니다</h2>
                <div class="steps">
                    <div class="steps__item"><strong>수집·색인 상태를 확인합니다</strong><p>서치어드바이저의 등록·제출·현황과 사이트의 수집 허용 설정을 점검합니다.</p></div>
                    <div class="steps__item"><strong>검색어를 모으고 첫 화면을 기록합니다</strong><p>고객이 쓸 검색어를 목적별로 정리하고, 실제로 조회해 구성과 우리 자산의 위치를 남깁니다.</p></div>
                    <div class="steps__item"><strong>검색어와 자산을 짝짓습니다</strong><p>홈페이지가 받을 검색어, 플레이스·쇼핑이 받을 검색어, 지금은 대응하지 않을 검색어를 나눕니다.</p></div>
                    <div class="steps__item"><strong>페이지를 고칩니다</strong><p>제목·설명·본문·구조화 데이터를 페이지별로 수정하고 수집을 요청합니다.</p></div>
                    <div class="steps__item"><strong>같은 검색어로 다시 봅니다</strong><p>정한 주기로 같은 검색어를 조회해 변화를 기록하고, 서치어드바이저의 노출과 클릭을 함께 봅니다.</p></div>
                </div>
            </div>
        </section>

        <section id="nv-deliverables" class="landing__section landing__section--parchment">
            <div class="landing__inner">
                <span class="landing__eyebrow">Deliverables</span>
                <h2 class="landing__head">무엇을 확인했고 무엇을 고쳤는지 남깁니다</h2>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>수집·색인 점검표</strong><span>등록, 제출, 수집 허용 설정과 현황을 항목별로 정리합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>검색어별 진단표</strong><span>검색어마다 첫 화면의 구성, 우리 자산의 위치, 필요한 대응을 적습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>검색어·페이지 짝 목록</strong><span>어떤 검색어를 어떤 페이지가 받는지 정하고 빈 곳을 표시합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>페이지별 수정 내역</strong><span>고친 항목과 고치기 전후의 내용, 반영한 날짜를 기록합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>재점검 리포트</strong><span>같은 검색어의 변화와 노출·클릭, 다음에 할 일을 정리합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>조회 기록</strong><span>검색 화면을 조회한 날짜·기기와 함께 남겨 나중에 비교할 수 있게 합니다.</span></div>
                </div>
            </div>
        </section>

        <section id="nv-faq" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">FAQ</span>
                <h2 class="landing__head">네이버 SEO를 시작하기 전에</h2>
                <div class="faq">
                    @foreach ($faqs as $faq)
                        <details class="faq__item">
                            <summary>{{ $faq['question'] }}</summary>
                            <p>{{ $faq['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
                <div class="subcards">
                    <a class="subcard" href="{{ route('services.seo.technical') }}"><strong>구글 SEO</strong><p>수집·색인·렌더링을 막는 기술 문제를 진단합니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.migration') }}"><strong>SEO 마이그레이션</strong><p>리뉴얼·도메인 이전 때 검색 유입을 지킵니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('insights.show', ['insight' => 'seo-업체-고르는-법-계약-전-확인할-기준']) }}"><strong>SEO 업체 고르는 법</strong><p>계약 전에 물어볼 질문과 피해야 할 약속.</p><span>글 읽기 →</span></a>
                    <a class="subcard" href="{{ route('services.show', ['slug' => 'seo']) }}"><strong>SEO 전체 서비스</strong><p>기술·콘텐츠·신뢰·전환을 함께 보는 검색 최적화.</p><span>SEO 자세히 →</span></a>
                </div>
            </div>
        </section>

        @include('partials.jc.svc-contact', [
            'source' => 'svc-seo-naver',
            'heading' => '네이버에서 어떻게 보이는지부터 확인하겠습니다',
            'lead' => '홈페이지 주소와 중요한 검색어 몇 개만 알려 주세요. 확인할 범위와 진행 순서를 정리해 연락드리겠습니다.',
            'asks' => [
                '홈페이지 주소',
                '고객이 검색할 것 같은 검색어 서너 개',
                '서치어드바이저에 사이트를 등록했는지(모르셔도 됩니다)',
            ],
            'hint' => '홈페이지 주소, 중요한 검색어, 지금 네이버에서 겪는 문제를 아는 범위까지 적어 주세요.',
            'button' => '네이버 SEO 상담 신청',
        ])
    </main>
@endsection
