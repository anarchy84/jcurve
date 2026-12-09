@extends('layouts.app')

{{--
    SEO 마이그레이션 (2026-12-09, 제스토 「홈페이지에 집중해서 진행해」 — SEO 묶음 서비스 확장).
    - 서비스 구성은 다른 대행사 사이트를 참고했지만 문장·수치·사례는 전부 새로 썼다.
    - 「우리 사이트부터」 구역의 사실은 2026-12-09 운영(j-curve.co.kr)에서 직접 확인한 것만 적었다:
      기존 주소 12개가 그대로 200, 새 경로 10개가 기존 주소로 한 번에 301, 쿼리 보존. 숫자를 바꾸려면 다시 확인한다.
    - 공식 안내를 옮긴 문장은 2026-12-09 에 원문으로 확인했다: 구글 「URL 변경이 포함된 사이트 이전」(서버 측 영구 리디렉션 권장, 「일반적으로 최소 1년」 유지, 관련 없는 단일 주소로 몰아 보내면 soft 404, 주소 변경 알림 도구는 도메인이 바뀔 때만),
      네이버 「사이트 이전」 가이드(301 을 주소 기준 1:1 로, 전용 이전 도구는 없고 새 사이트 등록 → 사이트맵 제출 → 웹 페이지 수집). 네이버 근거로 「1년」을 쓰지 않는다.
--}}
@php
    $faqs = [
        [
            'question' => 'SEO 마이그레이션은 언제 필요한가요?',
            'answer' => '홈페이지를 새로 만들거나, 도메인을 바꾸거나, 제작 도구를 옮기거나, 주소 구조를 정리할 때 필요합니다. 페이지 주소가 하나라도 바뀌면 검색엔진이 알고 있던 주소와 새 주소를 이어 주는 작업이 있어야 검색 유입이 이어집니다.',
        ],
        [
            'question' => '리뉴얼 일정이 이미 잡혔는데 지금 맡겨도 되나요?',
            'answer' => '가능하지만 빠를수록 좋습니다. 지켜야 할 주소를 모으고 새 주소와 짝짓는 일은 오픈 전에 끝나야 합니다. 오픈 뒤에 시작하면 이미 사라진 페이지의 평가를 되찾는 일이 되어 시간이 더 걸립니다.',
        ],
        [
            'question' => '개발은 기존 제작사가 하는데 검색 쪽만 맡길 수 있나요?',
            'answer' => '네. 저희가 주소 목록과 이동 표, 오픈 전 검사 결과와 수정 요청서를 만들고, 서버 설정과 코드 반영은 제작사나 내부 개발팀이 합니다. 역할을 처음에 문서로 나눕니다.',
        ],
        [
            'question' => '옛 주소를 전부 첫 화면으로 보내면 안 되나요?',
            'answer' => '권하지 않습니다. 구글은 여러 옛 주소를 관련 없는 페이지 하나로 보내면 없는 페이지처럼 처리할 수 있다고 안내합니다. 옛 주소마다 같은 내용을 담은 새 페이지로 이어야 하고, 대신할 페이지가 없으면 없어졌다고 정확히 알리는 편이 낫습니다.',
        ],
        [
            'question' => '이전하면 검색 순위가 떨어지나요?',
            'answer' => '주소가 바뀌는 이전에서는 검색엔진이 새 주소를 다시 수집하고 평가를 옮기는 동안 순위가 일시적으로 흔들릴 수 있습니다. 저희가 하는 일은 그 폭을 줄이고 빠진 주소를 빨리 찾아 보완하는 것이며, 순위 유지를 보장하지는 않습니다.',
        ],
        [
            'question' => '이동 설정은 언제까지 유지해야 하나요?',
            'answer' => '가능한 한 오래 유지합니다. 구글은 일반적으로 1년 이상 유지하라고 안내하며, 다른 사이트의 링크나 저장된 즐겨찾기로 옛 주소에 들어오는 사람은 그 뒤에도 있습니다. 서버 이전이나 제작사 교체 때 이동 설정이 사라지지 않도록 문서로 넘겨 드립니다.',
        ],
        [
            'question' => '이미 리뉴얼한 뒤 유입이 줄었는데 복구할 수 있나요?',
            'answer' => '확인해 볼 수 있습니다. 예전 주소 목록을 검색 도구와 분석 도구, 보존된 사이트맵에서 다시 모아 지금 응답과 대조하고, 끊긴 주소에 이동을 걸고 빠진 내용을 보강합니다. 얼마나 돌아올지는 지난 기간과 남아 있는 자료에 따라 달라집니다.',
        ],
    ];
@endphp

@section('title', 'SEO 마이그레이션 | 사이트 리뉴얼·도메인 이전의 검색 유입 보존 | 제이커브인터렉티브')
@section('sd_page', 'SEO 마이그레이션')
@section('sd_crumbs', '서비스=/services|SEO=/seo/')
@section('sd_service', 'SEO 마이그레이션')
@section('meta')
    <meta name="description" content="홈페이지 리뉴얼·도메인 이전·제작 도구 변경 때 검색 유입이 끊기지 않도록, 지켜야 할 주소를 모아 새 주소와 하나씩 짝짓고 오픈 전 검사와 오픈 뒤 색인 확인까지 진행하는 SEO 마이그레이션.">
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
                <span class="landing__eyebrow">SEO Migration</span>
                <h1>사이트를 바꿔도,<br>검색 유입은 이어지게</h1>
                <p class="landing__lead">주소가 바뀌면 검색엔진이 알던 페이지는 사라진 것으로 보입니다. 옛 주소와 새 주소를 하나씩 짝지어 두고, 오픈 전에 검사하고, 오픈 뒤 색인이 옮겨 가는지 확인합니다.</p>
                <div class="cta-row">
                    <a class="btn-primary" href="#svc-contact">이전 계획 상담</a>
                    <a class="btn-ghost" href="https://docseo.co.kr/" target="_blank" rel="noopener">SEO·GEO 무료 진단 ↗</a>
                    <a class="btn-ghost" href="{{ route('lp.website') }}">홈페이지 제작 안내 →</a>
                </div>
                </div>
                {{-- 히어로 일러스트(2026-12-09): 직접 그린 평면 SVG, 장식용이라 읽어 주지 않는다 --}}
                <figure class="jc-nc-hero">@include('partials.jc.nc.hero', ['name' => 'seo-migration'])</figure>
            </div>
        </section>

    @include('partials.jc.fig.seo-migration')

        <nav class="landing__local-nav" aria-label="SEO 마이그레이션 페이지 내 탐색">
            <div class="landing__local-nav-inner">
                <a href="#mg-risk">유입이 줄어드는 이유</a>
                <a href="#mg-inventory">주소 목록</a>
                <a href="#mg-map">이동 표</a>
                <a href="#mg-checks">오픈 전 검사</a>
                <a href="#mg-timeline">진행 과정</a>
                <a href="#mg-own">우리 사이트</a>
                <a href="#mg-deliverables">제공 항목</a>
                <a href="#mg-roles">역할</a>
                <a href="#free-check">무료 진단</a>
                <a href="#mg-faq">FAQ</a>
                <a href="#svc-contact">문의</a>
            </div>
        </nav>

        <section id="mg-risk" class="landing__section landing__section--light">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">The Risk</span>
                <h2 class="landing__head">리뉴얼 뒤에 검색 유입이 줄어드는 이유</h2>
                <p class="landing__body">디자인과 기능은 좋아졌는데 검색 유입이 줄었다면, 대개 새 사이트의 품질이 아니라 옮기는 과정에서 빠진 것이 원인입니다.</p>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>이동 설정이 없는 옛 주소</strong><span>주소가 바뀌었는데 새 주소로 이어 주지 않아, 검색 결과를 누른 사람이 없는 페이지를 봅니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>전부 첫 화면으로 보낸 이동</strong><span>옛 주소를 내용이 다른 페이지 하나로 몰아 보내면 검색엔진이 없는 페이지처럼 처리할 수 있습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>옮기다 빠진 본문</strong><span>검색에 걸리던 글과 제목·설명이 새 디자인에 맞추는 과정에서 줄거나 사라집니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>옛 주소를 가리키는 내부 정보</strong><span>내부 링크, 사이트맵, 대표 주소 표시가 옛 주소로 남아 검색엔진에 엇갈린 신호를 줍니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>읽히지 않는 새 화면</strong><span>새 사이트가 내용을 스크립트로만 그려, 검색엔진이 받은 문서에는 본문이 없습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>개발용 설정이 남은 오픈</strong><span>개발 서버에서 쓰던 색인 차단 설정이 그대로 운영에 올라갑니다.</span></div>
                </div>
            </div>
        </section>

        <section id="mg-inventory" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">URL Inventory</span>
                <h2 class="landing__head">먼저, 지켜야 할 주소를 전부 적습니다</h2>
                <p class="landing__body">메뉴에 보이는 페이지만 옮기면 빠지는 주소가 생깁니다. 검색엔진과 사람이 실제로 찾아오던 주소를 여러 자료에서 모아 한 목록으로 만듭니다.</p>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>주소를 모으는 곳</h3>
                        <ul>
                            <li>지금 사이트의 사이트맵과 전체 수집 결과</li>
                            <li>구글 서치 콘솔·네이버 서치어드바이저의 검색 유입 페이지</li>
                            <li>분석 도구에 기록된 도착 페이지</li>
                            <li>다른 사이트에서 링크가 걸린 주소</li>
                            <li>서버 접속 기록(받을 수 있는 경우)</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>주소마다 적어 두는 것</h3>
                        <ul>
                            <li>지금 응답 상태와 대표 주소</li>
                            <li>제목·설명과 본문의 핵심 내용</li>
                            <li>검색 유입과 링크가 있는지</li>
                            <li>새 사이트에서의 처리 — 유지, 이동, 합치기, 없애기</li>
                        </ul>
                    </div>
                </div>
                <p class="landing__note">끝에 붙는 슬래시, 대소문자, 주소 뒤 값처럼 같은 페이지의 변형 주소도 목록에 넣습니다. 여기서 빠진 주소가 오픈 뒤의 오류가 됩니다.</p>
            </div>
        </section>

        <section id="mg-map" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Redirect Map</span>
                <h2 class="landing__head">옛 주소마다 갈 곳을 하나씩 정합니다</h2>
                <p class="landing__body">가장 안전한 방법은 주소를 바꾸지 않는 것입니다. 바꿔야 한다면 옛 주소마다 같은 질문에 답하는 새 페이지를 정하고, 한 번에 도착하도록 잇습니다.</p>
                <div class="compare-table-wrap">
                    <table class="compare-table">
                        <thead>
                            <tr><th scope="col">상황</th><th scope="col">처리</th><th scope="col">이유</th></tr>
                        </thead>
                        <tbody>
                            <tr><th scope="row">주소를 그대로 둘 수 있음</th><td>유지</td><td>평가를 옮길 필요가 없어 가장 안전합니다</td></tr>
                            <tr><th scope="row">같은 내용의 새 페이지가 있음</th><td>새 주소로 영구 이동, 한 번에 도착</td><td>검색엔진이 옛 주소의 평가를 새 주소로 옮깁니다</td></tr>
                            <tr><th scope="row">여러 글이 하나로 합쳐짐</th><td>가장 가까운 페이지로 이동하고 빠진 내용 보강</td><td>도착한 페이지에 찾던 답이 있어야 합니다</td></tr>
                            <tr><th scope="row">대신할 페이지가 없음</th><td>없어졌다고 정확히 응답</td><td>관련 없는 페이지로 보내면 없는 페이지처럼 처리될 수 있습니다</td></tr>
                            <tr><th scope="row">같은 페이지의 변형 주소</th><td>대표 주소 하나로 정리한 뒤 이동</td><td>이동이 여러 번 이어지는 것을 막습니다</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section id="mg-checks" class="landing__section landing__section--light">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Pre-launch Checks</span>
                <h2 class="landing__head">오픈 전에, 목록 전체를 검사합니다</h2>
                <p class="landing__body">몇 개만 눌러 보는 확인으로는 부족합니다. 주소 목록 전체를 새 사이트에 요청해 응답을 기록하고, 통과하지 못한 항목은 오픈 전에 고칩니다.</p>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>이동 검사</strong><span>옛 주소마다 응답 상태, 도착한 주소, 거친 이동 횟수를 확인합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>내용 대조</strong><span>옛 페이지의 제목·설명·본문 핵심이 도착한 새 페이지에 있는지 비교합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>내부 정보</strong><span>대표 주소 표시, 사이트맵, 내부 링크, 구조화 데이터의 주소가 새 주소인지 봅니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>색인 설정</strong><span>수집 허용 파일과 색인 차단 표시가 운영 기준으로 되어 있는지 확인합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>읽히는 본문</strong><span>스크립트를 실행하지 않은 상태의 문서에 본문과 링크가 들어 있는지 봅니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>측정 연결</strong><span>분석 도구와 전환 측정이 새 사이트에서 이어지는지 확인합니다.</span></div>
                </div>
            </div>
        </section>

        {{-- SEO·GEO 무료 진단 띠(2026-12-09): 닥터SEO 로 새 창 이동 --}}
        @include('partials.jc.svc-freecheck')

        <section id="mg-timeline" class="landing__section landing__section--parchment">
            <div class="landing__inner">
                <span class="landing__eyebrow">Process</span>
                <h2 class="landing__head">오픈 전, 오픈 날, 오픈 뒤</h2>
                <div class="steps">
                    <div class="steps__item"><strong>지금 상태를 기록합니다</strong><p>주소 목록과 검색 유입, 색인 상태를 남깁니다. 오픈 뒤 무엇이 달라졌는지 비교할 기준입니다.</p></div>
                    <div class="steps__item"><strong>이동 표를 만들고 합의합니다</strong><p>옛 주소마다 처리 방법을 정하고, 주소 구조를 정하는 개발 단계에 맞춰 전달합니다.</p></div>
                    <div class="steps__item"><strong>오픈 전 환경에서 검사합니다</strong><p>목록 전체를 요청해 이동과 내용, 색인 설정을 확인하고 수정 요청을 정리합니다.</p></div>
                    <div class="steps__item"><strong>오픈 날 적용을 확인합니다</strong><p>운영 주소에서 같은 검사를 다시 돌리고, 새 사이트맵을 제출합니다. 도메인이 바뀌면 구글 서치 콘솔의 주소 변경 알림과 네이버 서치어드바이저의 새 사이트 등록을 함께 진행합니다.</p></div>
                    <div class="steps__item"><strong>오픈 뒤 색인과 유입을 지켜봅니다</strong><p>없는 페이지로 들어온 요청과 색인 상태를 확인해, 빠진 주소를 찾는 대로 보완합니다.</p></div>
                    <div class="steps__item"><strong>이동 설정을 넘겨 드립니다</strong><p>이동 표와 설정 위치를 문서로 남겨, 서버나 제작사가 바뀌어도 사라지지 않게 합니다.</p></div>
                </div>
                {{-- 그림(2026-12-09): 오픈 날을 기준으로 놓은 일정. 단계 이름은 위 여섯 단계 그대로, 칸의 길이는 예시(날짜·기간 없음) --}}
                <div class="jf jf--in">
                    <div class="jf__in">
                        <p class="jf__cap"><b>오픈 날을 기준으로 놓은 일정</b> · 검사는 오픈 전에, 확인은 오픈 뒤까지</p>
                        <div class="jf-scroll">
                            <div class="jf-gantt" data-jf-anim>
                                <div class="jf-gantt__h"><span></span><span>오픈 전</span><span></span><span></span><span></span><span></span><span></span><span></span><span style="color:var(--b);font-weight:800">오픈 날</span><span>오픈 뒤</span><span></span><span></span><span></span></div>
                                <div class="jf-gantt__r"><b>지금 상태를 기록합니다</b><i class="jf-gantt__bar" style="--s:2;--e:4;--i:5"></i></div>
                                <div class="jf-gantt__r"><b>이동 표를 만들고 합의합니다</b><i class="jf-gantt__bar" style="--s:3;--e:7;--i:4"></i></div>
                                <div class="jf-gantt__r"><b>오픈 전 환경에서 검사합니다</b><i class="jf-gantt__bar" style="--s:6;--e:9;--i:3"></i></div>
                                <div class="jf-gantt__r"><b>오픈 날 적용을 확인합니다</b><i class="jf-gantt__bar jf-gantt__bar--ok" style="--s:9;--e:10;--i:2"></i></div>
                                <div class="jf-gantt__r"><b>오픈 뒤 색인과 유입을 지켜봅니다</b><i class="jf-gantt__bar" style="--s:10;--e:14;--i:1"></i></div>
                                <div class="jf-gantt__r"><b>이동 설정을 넘겨 드립니다</b><i class="jf-gantt__bar" style="--s:12;--e:14;--i:0"></i></div>
                            </div>
                        </div>
                        <div class="jf-gantt__legend"><span><i></i>진행</span><span><i class="b"></i>오픈 날 확인</span><span>칸의 길이는 예시이며 사이트 규모에 따라 달라집니다</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="mg-own" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Our Own Site</span>
                <h2 class="landing__head">이 사이트부터 그렇게 옮겼습니다</h2>
                <p class="landing__body">지금 보고 계신 제이커브 홈페이지는 워드프레스에서 새 시스템으로 옮긴 사이트입니다. 옮기면서 저희가 고객사에 권하는 순서를 그대로 적용했습니다.</p>
                <div class="landing__points">
                    <div class="landing__point"><strong>기존 주소 12개를 그대로 유지</strong><span>서비스 소개, 회사 소개, 상담 신청, 블로그 목록처럼 검색에 잡혀 있던 주소를 바꾸지 않았습니다.</span></div>
                    <div class="landing__point"><strong>새 경로는 기존 주소로 한 번에 이동</strong><span>내부에서 쓰는 새 경로로 들어와도 한 번의 영구 이동으로 기존 주소에 도착합니다. 직접 요청해 본 10개 경로가 모두 그랬습니다.</span></div>
                    <div class="landing__point"><strong>주소 뒤 값 보존</strong><span>광고·유입 표시처럼 주소 뒤에 붙은 값은 이동한 뒤에도 그대로 남습니다.</span></div>
                    <div class="landing__point"><strong>제목과 본문 원문 보존</strong><span>기존 페이지의 제목·설명과 본문을 새 화면 안에 그대로 옮겨 두었습니다.</span></div>
                </div>
                <p class="landing__note">위 내용은 2026년 12월 9일 운영 사이트에 직접 요청해 확인한 결과입니다. 검색 순위나 유입 수치의 변화를 뜻하지 않습니다.</p>
            </div>
        </section>

        <section id="mg-deliverables" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">Deliverables</span>
                <h2 class="landing__head">개발팀이 바로 쓸 수 있는 문서로 드립니다</h2>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>보존 대상 주소 목록</strong><span>지켜야 할 주소와 각 주소의 현재 상태, 검색 유입 여부를 정리합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>이동 표</strong><span>옛 주소와 새 주소, 처리 방법과 이유를 한 줄씩 적습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>오픈 전 검사 결과</strong><span>통과한 항목과 고쳐야 할 항목을 주소 단위로 전달합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>오픈 날 체크리스트</strong><span>적용 순서와 확인할 항목, 문제가 생겼을 때 되돌리는 기준을 정리합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>오픈 뒤 점검 리포트</strong><span>색인 상태, 없는 페이지 요청, 보완한 주소를 기록합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>인수인계 문서</strong><span>이동 설정의 위치와 유지 기준을 남겨 다음 담당자에게 넘깁니다.</span></div>
                </div>
            </div>
        </section>

        <section id="mg-roles" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Roles</span>
                <h2 class="landing__head">제작사가 따로 있어도 함께 진행합니다</h2>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>저희가 하는 일</h3>
                        <ul>
                            <li>주소 목록 수집과 이동 표 작성</li>
                            <li>오픈 전·오픈 날·오픈 뒤 검사</li>
                            <li>개발팀에 전달할 수정 요청서</li>
                            <li>검색 도구에서의 색인·유입 확인</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>제작사·개발팀이 하는 일</h3>
                        <ul>
                            <li>서버와 사이트에 이동 규칙 적용</li>
                            <li>새 페이지에 제목·본문 반영</li>
                            <li>색인 설정과 사이트맵 반영</li>
                            <li>오픈 일정과 되돌리기 준비</li>
                        </ul>
                    </div>
                </div>
                <p class="landing__note">홈페이지 제작부터 저희가 맡는 경우에는 이 과정이 제작 단계 안에 들어갑니다.</p>
            </div>
        </section>

        <section id="mg-faq" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">FAQ</span>
                <h2 class="landing__head">이전을 준비하기 전에</h2>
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
                    <a class="subcard" href="{{ route('services.seo.naver') }}"><strong>네이버 SEO</strong><p>네이버의 수집·색인 상태와 검색어별 노출을 점검합니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('lp.website') }}"><strong>홈페이지 제작</strong><p>검색과 AI 답변에서 발견되는 구조로 만듭니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.show', ['slug' => 'seo']) }}"><strong>SEO 전체 서비스</strong><p>기술·콘텐츠·신뢰·전환을 함께 보는 검색 최적화.</p><span>SEO 자세히 →</span></a>
                </div>
            </div>
        </section>

        @include('partials.jc.svc-contact', [
            'source' => 'svc-seo-migration',
            'heading' => '오픈 일정이 잡혔다면, 지금 알려 주세요',
            'lead' => '지금 홈페이지 주소와 리뉴얼 일정만 알려 주셔도 됩니다. 지켜야 할 주소의 규모와 진행 순서를 정리해 연락드리겠습니다.',
            'asks' => [
                '지금 홈페이지 주소와 새 사이트의 오픈 예정일',
                '바뀌는 것 — 도메인, 제작 도구, 주소 구조',
                '제작을 맡은 곳(내부 개발팀 또는 제작사)',
            ],
            'hint' => '지금 홈페이지 주소, 오픈 예정일, 무엇이 바뀌는지(도메인·제작 도구·주소 구조)를 적어 주세요.',
            'button' => '이전 상담 신청',
        ])
    </main>
@endsection
