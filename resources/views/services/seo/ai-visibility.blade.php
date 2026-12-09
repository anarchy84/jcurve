@extends('layouts.app')

{{--
    AI 검색 노출 모니터링 (2026-12-09, 제스토 「홈페이지에 집중해서 진행해」 — SEO 묶음 서비스 확장).
    - 서비스 구성은 다른 대행사 사이트를 참고했지만 문장·수치·사례는 전부 새로 썼다. 남의 고객 성과·도구 이름은 쓰지 않는다.
    - 특정 AI 의 언급·추천을 보장한다는 표현 금지(GEO 페이지와 같은 기준). 자동 대시보드가 있는 것처럼 쓰지 않는다 — 측정 도구는 설계 단계다(docs/SPEC-GEO-LLM-ANALYZER.md).
--}}
@php
    $faqs = [
        [
            'question' => 'AI 검색 노출 모니터링은 무엇을 하는 서비스인가요?',
            'answer' => '고객이 실제로 묻는 질문을 정해 두고, 같은 조건으로 여러 AI 서비스에 반복해 물어 답변을 기록하는 일입니다. 답변에 브랜드가 언급되는지, 우리 사이트 주소가 출처로 붙는지, 설명이 정확한지를 날짜별로 남겨 변화를 비교합니다.',
        ],
        [
            'question' => '직접 ChatGPT에 물어보는 것과 무엇이 다른가요?',
            'answer' => 'AI 답변은 물을 때마다, 그리고 계정·지역·시점에 따라 달라집니다. 한 번 물어본 화면으로는 평소에 어떻게 답하는지 알 수 없습니다. 질문 문장과 조건을 고정하고 반복해 기록해야 달라졌는지를 비교할 수 있습니다.',
        ],
        [
            'question' => '어떤 AI 서비스를 측정하나요?',
            'answer' => '고객이 실제로 쓰는 서비스를 기준으로 함께 정합니다. ChatGPT, 구글 AI 개요와 AI 모드, 네이버 AI 브리핑, Perplexity 같은 서비스가 대상이 될 수 있고, 서비스마다 측정 조건을 따로 적습니다.',
        ],
        [
            'question' => '질문은 몇 개나, 얼마나 자주 측정하나요?',
            'answer' => '사업 영역과 범위에 따라 다릅니다. 처음에는 구매·비교·브랜드 확인처럼 목적이 다른 질문을 고르게 담아 작게 시작하고, 주 단위로 같은 질문을 반복합니다. 질문 수와 주기는 상담에서 범위를 정할 때 함께 확정합니다.',
        ],
        [
            'question' => '실시간 대시보드를 제공하나요?',
            'answer' => '아닙니다. 정해진 형식의 리포트 문서로 전달하며, 답변 원문과 인용된 주소를 함께 남깁니다. 숫자만 보여 주는 화면보다, 왜 그렇게 판정했는지 다시 확인할 수 있는 기록을 우선합니다.',
        ],
        [
            'question' => '모니터링만으로 AI 노출이 늘어나나요?',
            'answer' => '모니터링은 측정입니다. 기록에서 드러난 문제, 예를 들어 답변이 틀리거나 다른 사이트가 출처로 붙는 질문을 GEO·AEO·SEO 작업으로 고쳐야 결과가 달라집니다. 무엇을 먼저 고칠지 정하는 근거가 모니터링입니다.',
        ],
        [
            'question' => '특정 AI에 우리 브랜드가 나오도록 보장하나요?',
            'answer' => '보장하지 않습니다. 최종 답변은 각 AI 서비스가 결정합니다. 저희가 약속하는 것은 같은 조건으로 반복해 기록하고, 변화가 없을 때도 그대로 보고하는 것입니다.',
        ],
    ];
@endphp

@section('title', 'AI 검색 노출 모니터링 | 질문별 브랜드 언급·인용 추적 | 제이커브인터렉티브')
@section('sd_page', 'AI 검색 노출 모니터링')
@section('sd_crumbs', '서비스=/services|SEO=/seo/')
@section('sd_service', 'AI 검색 노출 모니터링')
@section('meta')
    <meta name="description" content="AI 답변에서 우리 브랜드가 어떤 질문에 언급되고 어느 페이지가 출처로 인용되는지, 고정한 질문을 같은 조건으로 반복해 기록하고 변화를 비교하는 AI 검색 노출 모니터링. 답변 원문과 인용 주소를 함께 남깁니다.">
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
                <span class="landing__eyebrow">AI Visibility Monitoring</span>
                <h1>AI 답변 속 우리 브랜드,<br>기록해야 달라진 걸 압니다</h1>
                <p class="landing__lead">고객이 실제로 묻는 질문을 고정해 두고, 같은 조건으로 반복해 물어 언급·인용·정확성을 기록합니다. 한 번 본 답변이 아니라 몇 주의 흐름으로 판단합니다.</p>
                <div class="cta-row">
                    <a class="btn-primary" href="#svc-contact">모니터링 범위 상담</a>
                    <a class="btn-ghost" href="https://docseo.co.kr/" target="_blank" rel="noopener">SEO·GEO 무료 진단 ↗</a>
                    <a class="btn-ghost" href="{{ route('services.seo.geo') }}">GEO 서비스 보기 →</a>
                </div>
                </div>
                {{-- 히어로 일러스트(2026-12-09): 직접 그린 평면 SVG, 장식용이라 읽어 주지 않는다 --}}
                <figure class="jc-nc-hero">@include('partials.jc.nc.hero', ['name' => 'seo-ai'])</figure>
            </div>
        </section>

    @include('partials.jc.fig.seo-ai-visibility')

        <nav class="landing__local-nav" aria-label="AI 검색 노출 모니터링 페이지 내 탐색">
            <div class="landing__local-nav-inner">
                <a href="#av-why">왜 기록인가</a>
                <a href="#av-what">기록 항목</a>
                <a href="#av-questions">질문 정하기</a>
                <a href="#av-record">기록 형식</a>
                <a href="#av-process">진행 과정</a>
                <a href="#av-deliverables">제공 항목</a>
                <a href="#av-official">공식 도구</a>
                <a href="#av-limits">한계</a>
                <a href="#free-check">무료 진단</a>
                <a href="#av-faq">FAQ</a>
                <a href="#svc-contact">문의</a>
            </div>
        </nav>

        <section id="av-why" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">Why Records</span>
                <h2 class="landing__head">한 번 물어본 답변으로는 알 수 없습니다</h2>
                <div class="prose">
                    <p>AI에게 우리 회사를 물어보고 화면을 저장해 두는 것으로는 부족합니다. 같은 질문이라도 물을 때마다 문장이 달라지고, 로그인한 계정과 지역, 묻는 시점에 따라 언급되는 브랜드와 붙는 출처가 바뀝니다.</p>
                    <p>그래서 「나온다」와 「안 나온다」를 한 번의 결과로 말할 수 없습니다. 질문 문장과 측정 조건을 고정하고, 같은 질문을 여러 번 반복해 얻은 기록이 쌓여야 평소의 답변과 변화의 방향이 보입니다.</p>
                </div>
                <div class="landing__callout">측정의 단위는 화면 한 장이 아니라, 같은 질문을 반복해 얻은 기록입니다.</div>
            </div>
        </section>

        <section id="av-what" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">What We Record</span>
                <h2 class="landing__head">답변 하나에서 여섯 가지를 따로 봅니다</h2>
                <p class="landing__body">이름이 나왔는지만 세면 중요한 차이를 놓칩니다. 브랜드는 언급됐지만 출처는 다른 사이트일 수 있고, 언급은 됐는데 설명이 틀렸을 수도 있습니다.</p>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>브랜드 언급</strong><span>답변 본문에 브랜드나 서비스 이름이 나오는지, 어떤 맥락과 순서로 나오는지 기록합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>자사 주소 인용</strong><span>답변의 출처로 우리 도메인이 붙는지, 붙는다면 어느 페이지인지 주소까지 남깁니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>설명의 정확성</strong><span>회사 소개, 서비스 범위, 가격·조건처럼 사실로 확인할 수 있는 내용이 실제와 맞는지 대조합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>대신 인용된 출처</strong><span>우리 대신 어떤 사이트가 출처로 쓰였는지 기록합니다. 다음에 무엇을 보강할지 정하는 단서입니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>답변의 변동 폭</strong><span>같은 질문을 반복했을 때 결과가 얼마나 흔들리는지 봅니다. 흔들림이 큰 질문은 한두 번의 결과로 판단하지 않습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>유입과 문의</strong><span>AI 서비스에서 넘어온 방문과 문의는 고객사의 분석 도구에서 함께 확인합니다. 답변 기록과는 따로 표시합니다.</span></div>
                </div>
            </div>
        </section>

        <section id="av-questions" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Question Set</span>
                <h2 class="landing__head">무엇을 물을지부터 정합니다</h2>
                <p class="landing__body">측정 결과는 질문을 어떻게 골랐는지에 따라 달라집니다. 유리한 질문만 고르면 숫자는 좋아 보이지만 판단에 쓸 수 없습니다.</p>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>질문을 고르는 기준</h3>
                        <ul>
                            <li>고객이 실제로 쓰는 표현인가 — 상담 기록, 검색어, 후기에서 가져옵니다</li>
                            <li>목적이 고르게 담겼는가 — 정보 탐색, 비교, 브랜드 확인, 구매 직전</li>
                            <li>사업에 중요한 서비스와 지역을 포함하는가</li>
                            <li>지금 답변이 틀리거나 비어 있는 질문이 들어 있는가</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>측정 전에 고정하는 조건</h3>
                        <ul>
                            <li>질문 문장 — 낱말 하나도 바꾸지 않습니다</li>
                            <li>AI 서비스와 사용 방식(검색 연결 여부 등)</li>
                            <li>언어와 지역, 로그인 상태</li>
                            <li>측정 주기와 질문마다 반복하는 횟수</li>
                        </ul>
                    </div>
                </div>
                <p class="landing__note">질문은 초안을 만들어 고객사 검토를 거친 뒤 확정합니다. 중간에 질문을 바꾸거나 더하면, 바꾼 시점부터 따로 비교합니다.</p>
            </div>
        </section>

        <section id="av-record" class="landing__section landing__section--light">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Record Format</span>
                <h2 class="landing__head">기록 한 줄에 담는 것</h2>
                <p class="landing__body">리포트의 숫자는 아래 기록에서 계산합니다. 숫자가 이상하면 기록으로 돌아가 다시 확인할 수 있어야 합니다.</p>
                <div class="compare-table-wrap">
                    <table class="compare-table">
                        <thead>
                            <tr><th scope="col">항목</th><th scope="col">적는 내용</th><th scope="col">필요한 이유</th></tr>
                        </thead>
                        <tbody>
                            <tr><th scope="row">질문과 조건</th><td>질문 문장, AI 서비스, 언어·지역, 측정한 날짜와 시각</td><td>같은 조건끼리만 비교하기 위해</td></tr>
                            <tr><th scope="row">답변 원문</th><td>AI가 내놓은 답변 전체</td><td>판정을 나중에 다시 확인하기 위해</td></tr>
                            <tr><th scope="row">언급</th><td>브랜드·서비스가 언급됐는지, 어떤 문맥인지</td><td>후보에 오르는 질문과 그렇지 않은 질문을 나누기 위해</td></tr>
                            <tr><th scope="row">인용 주소</th><td>출처로 붙은 주소 전부(우리 것과 다른 곳 모두)</td><td>어느 페이지가 근거로 쓰이는지 알기 위해</td></tr>
                            <tr><th scope="row">정확성 메모</th><td>사실과 다른 설명, 오래된 정보, 다른 회사와 혼동한 내용</td><td>고칠 원본 페이지를 찾기 위해</td></tr>
                        </tbody>
                    </table>
                </div>
                {{-- 그림(2026-12-09): 기록표 한 장의 모양. 칸 이름은 위 표의 항목 그대로, 값은 형식을 보여 주는 예시다 --}}
                <div class="jf jf--in">
                    <div class="jf__in">
                        <p class="jf__cap"><b>기록표 한 장</b> · 같은 질문을 같은 조건으로 쌓아 갑니다</p>
                        <div class="jf-scroll">
                            <table class="jf-sheet">
                                <thead><tr><th>질문과 조건</th><th>측정한 날짜</th><th>언급</th><th>인용 주소</th><th>정확성 메모</th></tr></thead>
                                <tbody>
                                    <tr><td><span class="jf-sk" style="width:150px"></span></td><td><span class="jf-sk" style="width:64px"></span></td><td><span class="jf-tag jf-tag--b">언급됨</span></td><td><span class="jf-tag jf-tag--b">자사 주소</span> <span class="jf-tag">다른 사이트</span></td><td><span class="jf-sk" style="width:90px"></span></td></tr>
                                    <tr class="is-on"><td><span class="jf-sk" style="width:128px"></span></td><td><span class="jf-sk" style="width:64px"></span></td><td><span class="jf-tag jf-tag--b">언급됨</span></td><td><span class="jf-tag">다른 사이트</span></td><td><span class="jf-tag jf-tag--b">옛 정보</span></td></tr>
                                    <tr><td><span class="jf-sk" style="width:164px"></span></td><td><span class="jf-sk" style="width:64px"></span></td><td><span class="jf-tag">언급 없음</span></td><td><span class="jf-tag">다른 사이트</span> <span class="jf-tag">다른 사이트</span></td><td><span class="jf-sk" style="width:60px"></span></td></tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="jf__note">표의 값은 형식을 보여 주는 예시입니다. 실제 기록에는 답변 원문을 함께 보관합니다.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- SEO·GEO 무료 진단 띠(2026-12-09): 닥터SEO 로 새 창 이동 --}}
        @include('partials.jc.svc-freecheck')

        <section id="av-process" class="landing__section landing__section--parchment">
            <div class="landing__inner">
                <span class="landing__eyebrow">Process</span>
                <h2 class="landing__head">기준선을 먼저 남기고, 같은 질문으로 다시 봅니다</h2>
                <div class="steps">
                    <div class="steps__item"><strong>범위와 질문 세트를 확정합니다</strong><p>브랜드·서비스·지역과 측정할 AI 서비스를 정하고, 질문 초안을 검토받아 확정합니다.</p></div>
                    <div class="steps__item"><strong>기준선을 기록합니다</strong><p>아무것도 고치기 전의 답변을 같은 형식으로 남깁니다. 이후의 모든 비교가 이 기록에서 출발합니다.</p></div>
                    <div class="steps__item"><strong>정해진 주기로 반복 측정합니다</strong><p>같은 질문을 같은 조건으로 다시 묻고, 답변 원문과 인용 주소를 기록에 더합니다.</p></div>
                    <div class="steps__item"><strong>변화와 문제를 정리해 보고합니다</strong><p>언급과 인용이 어떻게 달라졌는지, 답변이 틀린 질문과 다른 사이트가 출처로 붙는 질문이 무엇인지 정리합니다.</p></div>
                    <div class="steps__item"><strong>고칠 일을 실행 과제로 넘깁니다</strong><p>원본 페이지 보강, 정보 불일치 수정, 기술 접근성 개선처럼 GEO·AEO·SEO 작업으로 이어질 과제를 우선순위와 함께 제시합니다.</p></div>
                    <div class="steps__item"><strong>질문 세트를 주기적으로 점검합니다</strong><p>사업과 고객의 질문이 달라지면 질문을 더하거나 뺍니다. 바꾼 내역과 시점을 기록에 남깁니다.</p></div>
                </div>
            </div>
        </section>

        <section id="av-deliverables" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner">
                <span class="landing__eyebrow">Deliverables</span>
                <h2 class="landing__head">리포트와 함께, 근거 기록을 드립니다</h2>
                <div class="landing__points">
                    <div class="landing__point"><strong>질문 세트 문서</strong><span>확정한 질문과 고른 이유, 측정 조건을 한 문서로 정리합니다.</span></div>
                    <div class="landing__point"><strong>기준선 기록</strong><span>작업 전 답변의 언급·인용·정확성 상태를 남겨 비교 기준으로 씁니다.</span></div>
                    <div class="landing__point"><strong>정기 리포트</strong><span>언급과 인용의 변화, 밀리는 질문과 대신 인용된 출처를 정리합니다.</span></div>
                    <div class="landing__point"><strong>답변 원문과 인용 주소</strong><span>판정의 근거가 된 답변 전체와 출처 주소를 측정 날짜와 함께 전달합니다.</span></div>
                    <div class="landing__point"><strong>잘못된 설명 목록</strong><span>사실과 다르게 답한 내용과, 그 원인으로 보이는 원본 페이지를 짝지어 정리합니다.</span></div>
                    <div class="landing__point"><strong>다음 개선 과제</strong><span>무엇을 먼저 고치면 좋을지 페이지 단위로 제안합니다.</span></div>
                </div>
            </div>
        </section>

        <section id="av-official" class="landing__section landing__section--light">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Official Reports</span>
                <h2 class="landing__head">검색엔진이 직접 주는 숫자도 함께 봅니다</h2>
                <p class="landing__body">질문을 직접 물어 기록하는 방식은 표본입니다. 검색엔진이 제공하는 공식 보고서와 고객사의 분석 도구를 함께 봐야 전체 그림에 가까워집니다.</p>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>공식 보고서</h3>
                        <ul>
                            <li>구글 서치 콘솔의 생성형 AI 실적 보고서 — AI 개요와 AI 모드에서의 노출·클릭</li>
                            <li>Bing 웹마스터 도구의 AI 실적 보고서</li>
                            <li>서치 콘솔·서치어드바이저의 검색 실적과 색인 상태</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>고객사 분석 도구</h3>
                        <ul>
                            <li>AI 서비스에서 넘어온 방문(유입 경로 기준)</li>
                            <li>그 방문이 도착한 페이지와 머문 뒤의 행동</li>
                            <li>문의·예약·구매 같은 전환</li>
                        </ul>
                    </div>
                </div>
                <p class="landing__note">도구의 소유와 권한은 고객사에 있어야 합니다. 저희는 조회 권한을 받아 함께 확인하며, 표본 기록과 공식 보고서의 숫자는 성격이 달라 섞어서 계산하지 않습니다.</p>
            </div>
        </section>

        <section id="av-limits" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Limits</span>
                <h2 class="landing__head">약속하는 것과 약속하지 않는 것</h2>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>약속하는 것</h3>
                        <ul>
                            <li>정한 질문을 같은 조건으로 반복해 기록합니다</li>
                            <li>답변 원문과 인용 주소를 지우지 않고 보존합니다</li>
                            <li>변화가 없거나 나빠졌을 때도 그대로 보고합니다</li>
                            <li>판정 기준과 계산 방법을 문서로 공개합니다</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>약속하지 않는 것</h3>
                        <ul>
                            <li>특정 AI 서비스의 언급·추천·순위</li>
                            <li>정해진 기간 안의 변화</li>
                            <li>측정하지 않은 질문과 다른 사용자 환경의 결과</li>
                            <li>노출이 매출로 이어진다는 보장</li>
                        </ul>
                    </div>
                </div>
                <p class="landing__note">표본 답변은 계정, 위치, 언어, 질문 표현과 시점에 따라 달라질 수 있습니다. 관찰 조건을 함께 기록하며 전체 결과로 일반화하지 않습니다.</p>
            </div>
        </section>

        <section id="av-faq" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">FAQ</span>
                <h2 class="landing__head">모니터링을 시작하기 전에</h2>
                <div class="faq">
                    @foreach ($faqs as $faq)
                        <details class="faq__item">
                            <summary>{{ $faq['question'] }}</summary>
                            <p>{{ $faq['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
                <div class="subcards">
                    <a class="subcard" href="{{ route('services.seo.geo') }}"><strong>GEO</strong><p>기록에서 드러난 문제를 엔티티·근거·출처 정비로 고칩니다.</p><span>GEO 자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.aeo') }}"><strong>AEO</strong><p>질문에 바로 답하는 콘텐츠 구조를 설계합니다.</p><span>AEO 자세히 →</span></a>
                    <a class="subcard" href="{{ route('insights.show', ['insight' => 'geo-성과-측정-언급률-인용률-지표']) }}"><strong>GEO 성과 측정 방법</strong><p>언급률보다 인용률을 보는 이유와 지표의 계산 기준.</p><span>글 읽기 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.brand-analysis') }}"><strong>브랜드 검색 분석</strong><p>검색·AI 답변·운영 채널을 한 번에 진단합니다.</p><span>자세히 →</span></a>
                </div>
            </div>
        </section>

        @include('partials.jc.svc-contact', [
            'source' => 'svc-seo-ai-visibility',
            'heading' => '어떤 질문에서 확인하고 싶으신가요',
            'lead' => '홈페이지 주소와 궁금한 질문 몇 개만 알려 주세요. 측정 범위와 진행 방식을 정리해 연락드리겠습니다.',
            'asks' => [
                '홈페이지 주소와 브랜드·서비스 이름',
                '고객이 AI에게 물을 것 같은 질문 두세 개',
                '함께 비교하고 싶은 경쟁사(있다면)',
            ],
            'hint' => '홈페이지 주소, 확인하고 싶은 질문, 비교하고 싶은 경쟁사를 아는 범위까지 적어 주세요.',
            'button' => '모니터링 상담 신청',
        ])
    </main>
@endsection
