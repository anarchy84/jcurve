@extends('layouts.app')

{{--
    브랜드 검색 분석 (2026-12-09, 제스토 「홈페이지에 집중해서 진행해」 — SEO 묶음 서비스 확장).
    - 서비스 구성은 다른 대행사 사이트를 참고했지만 문장·수치·사례는 전부 새로 썼다. 남의 고객 성과·방법론 이름은 쓰지 않는다.
    - 후기 조작·삭제, 매출 원인 단정처럼 할 수 없는 일은 「다루지 않는 것」에 적어 둔다.
--}}
@php
    $faqs = [
        [
            'question' => '브랜드 검색 분석은 SEO 진단과 무엇이 다른가요?',
            'answer' => 'SEO 진단은 홈페이지가 검색엔진에 수집·색인되고 노출되는지를 봅니다. 브랜드 검색 분석은 범위를 넓혀, 고객이 브랜드를 찾고 비교하는 동안 검색 결과·AI 답변·지도·쇼핑·SNS에서 보게 되는 정보 전체를 모아 어디에서 끊기는지 찾습니다.',
        ],
        [
            'question' => '어떤 회사에 필요한가요?',
            'answer' => '검색에는 보이는데 문의나 예약으로 이어지지 않을 때, 채널마다 담당이 달라 정보가 따로 고쳐질 때, 광고·SEO·콘텐츠 중 무엇부터 손댈지 정하지 못했을 때 도움이 됩니다.',
        ],
        [
            'question' => '경쟁사도 함께 분석하나요?',
            'answer' => '네. 같은 질문과 검색어에서 경쟁사가 어떻게 보이는지를 공개된 검색 결과와 AI 답변으로 비교합니다. 경쟁사의 내부 데이터나 광고비처럼 공개되지 않은 정보는 다루지 않습니다.',
        ],
        [
            'question' => '어떤 자료를 준비해야 하나요?',
            'answer' => '홈페이지 주소와 운영 중인 채널 목록, 비교하고 싶은 경쟁사만 있어도 시작할 수 있습니다. 서치 콘솔·서치어드바이저·분석 도구의 조회 권한과 상담 기록이 있으면 진단이 더 정확해집니다.',
        ],
        [
            'question' => '분석 뒤 실행까지 맡길 수 있나요?',
            'answer' => '가능합니다. 진단 결과는 우선순위가 붙은 실행 계획으로 정리하며, SEO·GEO·AEO, 플레이스·쇼핑 최적화, 홈페이지 개선처럼 저희가 맡을 수 있는 일과 내부에서 처리할 일을 구분해 제안합니다. 분석만 받고 실행은 내부에서 하셔도 됩니다.',
        ],
        [
            'question' => '분석하면 매출이 왜 줄었는지 알 수 있나요?',
            'answer' => '매출의 원인을 단정하지는 않습니다. 이 분석이 보여 주는 것은 고객이 정보를 찾는 길에서 빠져 있거나 서로 다른 내용입니다. 확인된 문제와 추정을 구분해 적고, 고객사의 판매·상담 데이터와 함께 해석합니다.',
        ],
    ];
@endphp

@section('title', '브랜드 검색 분석 | 검색·AI 답변·운영 채널 통합 진단 | 제이커브인터렉티브')
@section('sd_page', '브랜드 검색 분석')
@section('sd_crumbs', '서비스=/services|SEO=/seo/')
@section('sd_service', '브랜드 검색 분석')
@section('meta')
    <meta name="description" content="고객이 브랜드를 찾고 비교하는 동안 검색 결과·AI 답변·지도·쇼핑·SNS에서 보게 되는 정보를 한 번에 모아, 어디에서 끊기는지 찾는 브랜드 검색 분석. 채널별 진단표와 우선순위 실행 계획을 드립니다.">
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
                <span class="landing__eyebrow">Brand Search Analysis</span>
                <h1>보이는 것과 선택되는 것,<br>그 사이를 진단합니다</h1>
                <p class="landing__lead">검색 결과와 AI 답변, 지도·쇼핑·SNS 같은 운영 채널에서 고객이 우리 브랜드에 대해 보게 되는 정보를 한 번에 모읍니다. 어디에서 정보가 비거나 어긋나 고객을 놓치는지 찾습니다.</p>
                <div class="cta-row">
                    <a class="btn-primary" href="#svc-contact">분석 범위 상담</a>
                    <a class="btn-ghost" href="https://docseo.co.kr/" target="_blank" rel="noopener">SEO·GEO 무료 진단 ↗</a>
                </div>
                </div>
                {{-- 히어로 일러스트(2026-12-09): 직접 그린 평면 SVG, 장식용이라 읽어 주지 않는다 --}}
                <figure class="jc-nc-hero">@include('partials.jc.nc.hero', ['name' => 'seo-brand'])</figure>
            </div>
        </section>

    @include('partials.jc.fig.seo-brand-analysis')

        <nav class="landing__local-nav" aria-label="브랜드 검색 분석 페이지 내 탐색">
            <div class="landing__local-nav-inner">
                <a href="#ba-problem">문제</a>
                <a href="#ba-scope">분석 범위</a>
                <a href="#ba-questions">고객 질문</a>
                <a href="#ba-channels">채널별 점검</a>
                <a href="#ba-process">진행 과정</a>
                <a href="#ba-deliverables">제공 항목</a>
                <a href="#ba-limits">한계</a>
                <a href="#free-check">무료 진단</a>
                <a href="#ba-faq">FAQ</a>
                <a href="#svc-contact">문의</a>
            </div>
        </nav>

        <section id="ba-problem" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">The Problem</span>
                <h2 class="landing__head">채널마다 성적표는 있는데, 전체는 아무도 보지 않습니다</h2>
                <div class="prose">
                    <p>홈페이지는 제작사가, 플레이스는 매장 담당자가, 광고는 대행사가, SNS는 마케팅 담당자가 따로 관리합니다. 채널마다 보고서는 나오지만, 고객이 그 채널들을 차례로 지나며 무엇을 보게 되는지는 누구의 보고서에도 없습니다.</p>
                    <p>그 사이에서 영업시간과 가격, 서비스 범위가 채널마다 달라지고, 검색에서 들어온 고객이 도착한 페이지에는 찾던 답이 없습니다. 노출은 되는데 문의가 늘지 않는 이유는 대개 이 틈에 있습니다.</p>
                </div>
                <div class="landing__callout">채널 하나의 성적표가 아니라, 고객이 지나가는 길 전체를 봅니다.</div>
            </div>
        </section>

        <section id="ba-scope" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Scope</span>
                <h2 class="landing__head">여섯 방향에서 자료를 모읍니다</h2>
                <p class="landing__body">공개된 검색 결과와 답변을 직접 조회해 기록하고, 고객사가 제공하는 데이터와 맞춰 봅니다. 수집한 날짜와 조건을 함께 남깁니다.</p>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>브랜드 검색 결과</strong><span>브랜드명, 브랜드명과 서비스를 함께 검색했을 때 첫 화면에 무엇이 뜨는지 확인합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>비교·추천 검색</strong><span>업종·지역·상황을 묻는 검색에서 우리와 경쟁사가 각각 어떻게 보이는지 기록합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>AI 답변</strong><span>AI가 브랜드를 정확히 설명하는지, 어느 사이트를 근거로 삼는지 봅니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>운영 채널의 기본 정보</strong><span>홈페이지·지도·쇼핑·SNS에 적힌 이름, 연락처, 영업시간, 가격과 서비스 범위가 서로 맞는지 대조합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>공개 후기와 언급</strong><span>고객이 공개된 곳에 남긴 글이 무엇을 칭찬하고 무엇을 걱정하는지 읽습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>도착 페이지</strong><span>검색에서 들어온 고객이 처음 보는 페이지가 그 질문에 답하고 다음 행동으로 이어지는지 봅니다.</span></div>
                </div>
            </div>
        </section>

        <section id="ba-questions" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Customer Questions</span>
                <h2 class="landing__head">채널이 아니라, 고객의 질문을 기준으로 봅니다</h2>
                <p class="landing__body">고객은 채널을 구분하지 않습니다. 궁금한 것이 생기면 가장 편한 곳에서 묻고, 답이 없으면 다른 곳으로 넘어갑니다. 그래서 질문을 단계별로 세우고 각 질문에서 우리 정보가 어떻게 보이는지 확인합니다.</p>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>고객이 단계마다 묻는 것</h3>
                        <ul>
                            <li>처음 찾을 때 — 이런 상황에는 어디에 맡겨야 하지?</li>
                            <li>비교할 때 — 무엇이 다르고, 비용은 어느 정도지?</li>
                            <li>결정 직전 — 믿을 만한가, 다른 사람은 어땠지?</li>
                            <li>이용한 뒤 — 다시 연락하려면, 문제가 생기면 어디로?</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>질문마다 확인하는 것</h3>
                        <ul>
                            <li>우리 정보가 보이는가, 보인다면 어느 채널인가</li>
                            <li>내용이 정확하고 최신인가</li>
                            <li>경쟁사에는 있고 우리에게는 없는 정보가 무엇인가</li>
                            <li>전화·예약·문의 같은 다음 행동으로 이어지는가</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section id="ba-channels" class="landing__section landing__section--light">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Channel Review</span>
                <h2 class="landing__head">채널별로 무엇을 확인하는가</h2>
                <p class="landing__body">업종에 따라 중요한 채널이 다릅니다. 아래에서 실제로 운영 중이거나 고객이 많이 찾는 채널을 골라 범위를 정합니다.</p>
                <div class="compare-table-wrap">
                    <table class="compare-table">
                        <thead>
                            <tr><th scope="col">채널</th><th scope="col">확인하는 것</th><th scope="col">자주 발견되는 문제</th></tr>
                        </thead>
                        <tbody>
                            <tr><th scope="row">공식 홈페이지</th><td>수집·색인 상태, 서비스·가격·연락처 페이지, 도착 페이지의 답변</td><td>핵심 정보가 이미지 안에만 있음, 오래된 안내</td></tr>
                            <tr><th scope="row">네이버 검색·플레이스</th><td>브랜드 검색 첫 화면, 플레이스 기본 정보와 사진·메뉴·예약</td><td>홈페이지와 다른 영업시간·전화번호</td></tr>
                            <tr><th scope="row">구글 검색·지도</th><td>브랜드 검색 결과, 비즈니스 프로필 정보</td><td>등록되지 않았거나 관리되지 않는 프로필</td></tr>
                            <tr><th scope="row">쇼핑·마켓</th><td>상품명·옵션·가격, 상세 설명의 글자 정보</td><td>판매처마다 다른 상품 정보</td></tr>
                            <tr><th scope="row">SNS·동영상</th><td>프로필의 소개와 링크, 최근 게시 상태</td><td>끊긴 링크, 멈춘 계정이 검색에 노출</td></tr>
                            <tr><th scope="row">AI 답변</th><td>브랜드 설명의 정확성, 인용된 출처</td><td>다른 회사와 혼동, 옛 정보를 근거로 한 설명</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- SEO·GEO 무료 진단 띠(2026-12-09): 닥터SEO 로 새 창 이동 --}}
        @include('partials.jc.svc-freecheck')

        <section id="ba-process" class="landing__section landing__section--parchment">
            <div class="landing__inner">
                <span class="landing__eyebrow">Process</span>
                <h2 class="landing__head">범위를 정하고, 모으고, 순서를 매깁니다</h2>
                <div class="steps">
                    <div class="steps__item"><strong>범위를 합의합니다</strong><p>분석할 브랜드와 서비스, 비교할 경쟁사, 확인할 채널과 고객 질문을 정합니다.</p></div>
                    <div class="steps__item"><strong>자료를 모읍니다</strong><p>검색 결과와 AI 답변을 직접 조회해 기록하고, 고객사가 주신 검색·분석 데이터와 상담 기록을 받습니다.</p></div>
                    <div class="steps__item"><strong>빈 곳과 어긋난 곳을 정리합니다</strong><p>질문마다 우리 정보가 없는 곳, 채널끼리 다른 내용, 경쟁사와의 차이를 표로 만듭니다.</p></div>
                    <div class="steps__item"><strong>우선순위를 매깁니다</strong><p>고객이 많이 지나가는 길과 고치기 쉬운 정도를 기준으로 먼저 할 일을 정합니다.</p></div>
                    <div class="steps__item"><strong>결과를 설명하고 실행 계획을 드립니다</strong><p>확인된 사실과 추정을 구분해 설명하고, 누가 무엇을 고칠지 나눈 계획을 전달합니다.</p></div>
                </div>
            </div>
        </section>

        <section id="ba-deliverables" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner">
                <span class="landing__eyebrow">Deliverables</span>
                <h2 class="landing__head">진단이 끝나면 받는 것</h2>
                <div class="landing__points">
                    <div class="landing__point"><strong>채널별 진단표</strong><span>채널마다 확인한 항목과 상태, 문제의 근거를 정리합니다.</span></div>
                    <div class="landing__point"><strong>정보 불일치 목록</strong><span>채널끼리 서로 다른 이름·연락처·가격·조건을 찾아 기준 원본을 제안합니다.</span></div>
                    <div class="landing__point"><strong>경쟁사 비교표</strong><span>같은 질문과 검색어에서 경쟁사가 어떻게 보이는지 나란히 놓습니다.</span></div>
                    <div class="landing__point"><strong>고객 질문 지도</strong><span>단계별 질문과, 각 질문에서 고객이 보게 되는 우리 정보를 한 장으로 그립니다.</span></div>
                    <div class="landing__point"><strong>우선순위 실행 계획</strong><span>먼저 할 일부터 순서를 매기고 담당과 예상 범위를 적습니다.</span></div>
                    <div class="landing__point"><strong>원자료 묶음</strong><span>검색 결과 화면과 답변 원문을 수집 날짜·조건과 함께 전달합니다.</span></div>
                </div>
            </div>
        </section>

        <section id="ba-limits" class="landing__section landing__section--light">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Limits</span>
                <h2 class="landing__head">이 분석이 하는 일과 하지 않는 일</h2>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>함께 받으면 정확해지는 자료</h3>
                        <ul>
                            <li>구글 서치 콘솔·네이버 서치어드바이저 조회 권한</li>
                            <li>분석 도구의 유입·전환 데이터</li>
                            <li>광고 리포트와 검색어 자료</li>
                            <li>상담·문의 기록(개인정보를 뺀 형태)</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>다루지 않는 것</h3>
                        <ul>
                            <li>공개되지 않은 경쟁사 내부 데이터</li>
                            <li>후기 작성·삭제 대행이나 평판 조작</li>
                            <li>매출 변화의 원인을 하나로 단정하는 일</li>
                            <li>검색 순위나 AI 추천의 보장</li>
                        </ul>
                    </div>
                </div>
                <p class="landing__note">검색 결과와 AI 답변은 조회하는 시점·위치·계정에 따라 달라집니다. 수집 조건을 함께 적고, 조회한 범위 밖으로 일반화하지 않습니다.</p>
            </div>
        </section>

        <section id="ba-faq" class="landing__section landing__section--parchment">
            <div class="landing__inner">
                <span class="landing__eyebrow">FAQ</span>
                <h2 class="landing__head">분석을 맡기기 전에</h2>
                <div class="faq">
                    @foreach ($faqs as $faq)
                        <details class="faq__item">
                            <summary>{{ $faq['question'] }}</summary>
                            <p>{{ $faq['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
                <div class="subcards">
                    <a class="subcard" href="{{ route('services.seo.ai-visibility') }}"><strong>AI 검색 노출 모니터링</strong><p>고정한 질문으로 언급과 인용을 반복해 기록합니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.geo') }}"><strong>GEO</strong><p>AI가 브랜드를 혼동하지 않도록 엔티티와 근거를 정비합니다.</p><span>GEO 자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.sub', ['sub' => 'naver-place']) }}"><strong>네이버 플레이스</strong><p>검색 노출부터 전화·예약·길찾기까지.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.show', ['slug' => 'seo']) }}"><strong>SEO 전체 서비스</strong><p>기술·콘텐츠·신뢰·전환을 함께 보는 검색 최적화.</p><span>SEO 자세히 →</span></a>
                </div>
            </div>
        </section>

        @include('partials.jc.svc-contact', [
            'source' => 'svc-seo-brand-analysis',
            'heading' => '어디에서 고객을 놓치는지 함께 찾겠습니다',
            'lead' => '홈페이지 주소와 운영 중인 채널만 알려 주세요. 분석 범위와 진행 방식을 정리해 연락드리겠습니다.',
            'asks' => [
                '홈페이지 주소와 운영 중인 채널(플레이스·쇼핑·SNS 등)',
                '비교하고 싶은 경쟁사',
                '지금 가장 답답한 점 — 예: 노출은 되는데 문의가 없다',
            ],
            'hint' => '홈페이지 주소, 운영 중인 채널, 비교하고 싶은 경쟁사, 지금 가장 답답한 점을 적어 주세요.',
            'button' => '분석 상담 신청',
        ])
    </main>
@endsection
