@extends('layouts.app')

@php
    $faqs = [
        [
            'question' => 'SEO는 얼마나 걸리나요?',
            'answer' => '사이트의 기술 상태, 경쟁도, 기존 콘텐츠와 검색엔진의 수집 주기에 따라 달라집니다. 고정 기간이나 특정 순위 시점을 보장하지 않으며, 색인·노출·클릭·전환의 선행 지표부터 확인합니다.',
        ],
        [
            'question' => '검색광고와 SEO는 무엇이 다른가요?',
            'answer' => '검색광고는 비용을 지불해 즉시 노출을 확보하고, SEO는 검색엔진이 발견·이해할 수 있는 사이트와 콘텐츠 자산을 축적합니다. 역할이 다르므로 사업 목표에 따라 함께 운영할 수 있습니다.',
        ],
        [
            'question' => '백링크만 늘리면 순위가 오르나요?',
            'answer' => '링크만으로 해결되지 않습니다. 크롤링과 색인, 검색의도에 맞는 콘텐츠, 내부 링크, 출처의 관련성과 품질을 함께 봐야 합니다. 특정 링크 수나 순위 상승을 보장하지 않습니다.',
        ],
        [
            'question' => 'AEO와 GEO를 하면 AI 답변에 반드시 나오나요?',
            'answer' => '아닙니다. 정보 접근성, 엔티티의 명확성, 근거와 출처의 일관성을 개선해 답변 시스템이 참고할 가능성을 높이는 작업입니다. 최종 노출과 인용은 각 검색·생성 시스템이 결정합니다.',
        ],
        [
            'question' => '기존 사이트를 유지한 채 진행할 수 있나요?',
            'answer' => '가능합니다. 먼저 현재 URL과 검색 유입, 기술 문제, 콘텐츠 자산을 진단해 유지할 부분과 수정할 부분을 구분합니다. 전면 개편이 항상 필요한 것은 아닙니다.',
        ],
        // ── 2026-12-09 추가(기존 다섯 문답은 그대로). 본문에 새로 넣은 구역과 같은 말만 쓴다 ──
        [
            'question' => 'SEO 컨설팅과 SEO 대행은 무엇이 다른가요?',
            'answer' => '컨설팅은 진단과 설계를 맡고 실행은 고객사 내부에서 하는 방식이고, 대행은 콘텐츠 보완과 페이지 수정, 측정과 보고까지 운영을 맡는 방식입니다. 내부에 개발·콘텐츠 담당이 있는지에 따라 범위를 나누며, 둘을 섞는 경우도 많습니다.',
        ],
        [
            'question' => 'SEO 비용은 어떻게 정해지나요?',
            'answer' => '사이트 규모와 기술 상태, 목표로 하는 검색어의 범위, 맡기는 일의 범위와 기간에 따라 달라집니다. 그래서 견적보다 진단이 먼저이며, 범위를 정리한 뒤 상담에서 금액을 안내해 드립니다.',
        ],
        [
            'question' => '구글 SEO와 네이버 SEO를 따로 해야 하나요?',
            'answer' => '수집·색인과 콘텐츠 정비 같은 기본은 함께 적용됩니다. 다만 상태를 확인하는 도구(구글 서치 콘솔, 네이버 서치어드바이저)와 검색 결과 첫 화면의 구성이 달라서, 점검과 측정은 검색엔진마다 따로 합니다.',
        ],
        [
            'question' => 'SEO 업체는 무엇을 보고 골라야 하나요?',
            'answer' => '특정 순위나 기간을 보장한다고 말하는지, 진단의 근거가 실제 데이터인지, 작업 내용을 기록으로 주는지, 계약이 끝난 뒤 콘텐츠와 설정 문서가 고객사에 남는지를 확인하시길 권합니다. 저희와 상담하실 때도 같은 질문을 해 주세요.',
        ],
        [
            'question' => '무료 진단으로는 무엇을 알 수 있나요?',
            'answer' => '닥터SEO의 무료 진단은 홈페이지 주소와 이메일을 넣으면 지금 사이트 상태를 점검해 줍니다. 자동 점검으로 볼 수 있는 범위에는 한계가 있어서, 원인과 고칠 순서는 상담에서 서치 콘솔 같은 실제 데이터를 함께 보며 정리합니다.',
        ],
    ];
@endphp

{{-- 제목·설명문 = 운영 워드프레스 원문 그대로(SEO 보존, 제코 2026-11-03 「seo 쪽으로 되돌리는게 맞아. 퍼포먼스 마케팅 에이전시는 아니야」). 바꾸면 검색 순위가 흔들린다 --}}
@section('title', '구글 네이버 SEO 업체 | 검색엔진 최적화 전문 | 제이커브')
@section('meta')
    <meta name="description" content="10년간 1,000여 개의 SEO 프로젝트를 성공적으로 수행하며 얻은 검색엔진최적화에 대한 깊은 이해와 경험을 바탕으로, 귀사에 딱 맞는 맞춤형 SEO 전략을 제시해드립니다. 전문적인 키워드 분석과 최적화. 지속가능한 트래픽 성장을 위한 과정을 함께합니다. 무료 컨설팅을 신청하세요.">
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
                <span class="landing__eyebrow">SEO · AEO · GEO</span>
                <h1>검색과 AI 답변에서 발견될 수 있는 구조를 만듭니다</h1>
                <p class="landing__lead">키워드 몇 개를 올리는 일이 아닙니다. 검색엔진이 사이트를 읽고, 사용자의 질문과 연결하고, 믿을 만한 정보로 판단할 수 있도록 기술·콘텐츠·신뢰 근거를 함께 정비합니다.</p>
                <div class="cta-row">
                    <a class="btn-primary" href="#svc-contact">SEO 진단 요청</a>
                    <a class="btn-ghost" href="https://docseo.co.kr/" target="_blank" rel="noopener">SEO·GEO 무료 진단 ↗</a>
                    <a class="btn-ghost" href="{{ route('resources.index') }}">SEO·GEO 제안서 받기 →</a>
                </div>
                </div>
                <figure class="jc-nc-hero">@include('partials.jc.nc.hero', ['name' => 'seo'])</figure>
            </div>
        </section>

    @include('partials.jc.fig.seo')

        <nav class="landing__local-nav" aria-label="SEO·AEO·GEO 페이지 내 탐색">
            <div class="landing__local-nav-inner">
                <a href="#seo-problem">문제</a>
                <a href="#seo-diagnostic">진단</a>
                <a href="#seo-method">방법</a>
                <a href="#seo-ai">AEO·GEO</a>
                <a href="#seo-engines">구글·네이버</a>
                <a href="#free-check">무료 진단</a>
                <a href="#seo-deliverables">제공 항목</a>
                <a href="#seo-measurement">측정</a>
                <a href="#seo-areas">세부 영역</a>
                <a href="#seo-scope">컨설팅·대행</a>
                <a href="#seo-cost">비용</a>
                <a href="#seo-choose">업체 고르는 법</a>
                <a href="#seo-fit">적합성</a>
                <a href="#seo-faq">FAQ</a>
            </div>
        </nav>

        <section id="seo-problem" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">The Problem</span>
                <h2 class="landing__head">광고를 멈추면, 발견될 경로도 함께 줄어듭니다</h2>
                <div class="prose">
                    <p>광고는 원하는 시점에 빠르게 유입을 만들 수 있지만 집행을 멈추면 노출도 감소합니다. 검색 자산은 느리게 쌓이고 계속 관리해야 하지만, 사용자가 이미 답을 찾고 있는 순간에 브랜드를 만날 수 있게 합니다.</p>
                    <p>문제는 많은 SEO가 ‘키워드를 많이 넣거나 링크를 늘리는 일’로 축소된다는 데 있습니다. 검색엔진이 페이지를 수집하지 못하거나, 사용자의 의도와 문서가 맞지 않거나, 회사와 서비스 정보에 믿을 근거가 없다면 한 가지 작업만으로 해결되지 않습니다.</p>
                </div>
                <div class="landing__callout">순위는 결과입니다. 먼저 발견되고, 이해되고, 선택될 수 있는 조건을 만듭니다.</div>
            </div>
        </section>

        <section id="seo-diagnostic" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Diagnostic</span>
                <h2 class="landing__head">어느 층에서 막혔는지부터 찾습니다</h2>
                <p class="landing__body">같은 ‘검색 유입 감소’도 원인은 다릅니다. 먼저 다섯 층을 나눠 보고 가장 큰 병목부터 고칩니다.</p>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>발견</strong><span>robots, 사이트맵, 링크 구조와 URL 상태가 검색엔진의 접근을 막고 있지 않은지 봅니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>이해</strong><span>제목, 본문 계층, 구조화 데이터가 페이지의 주제와 역할을 명확히 설명하는지 확인합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>적합성</strong><span>사용자가 실제로 묻는 질문과 페이지가 제공하는 답이 맞는지 검색의도를 기준으로 봅니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>신뢰</strong><span>작성 주체, 근거, 수정 정보, 회사·인물·서비스 정보가 일관되고 확인 가능한지 살핍니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>전환</strong><span>검색 방문자가 내용을 이해한 뒤 문의·가입·구매 등 다음 행동으로 이동할 수 있는지 확인합니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>측정</strong><span>색인, 노출, 클릭, 페이지 행동과 전환을 같은 기간과 URL 기준으로 비교할 수 있게 정리합니다.</span></div>
                </div>
            </div>
        </section>

        <section id="seo-method" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner">
                <span class="landing__eyebrow">Method</span>
                <h2 class="landing__head">기술·콘텐츠·신뢰·전환을 한 흐름으로</h2>
                <div class="steps">
                    <div class="steps__item">
                        <strong>기술 SEO</strong>
                        <p>크롤링과 색인, 중복 URL, canonical, 사이트맵, 페이지 성능과 구조화 데이터를 점검합니다.</p>
                    </div>
                    <div class="steps__item">
                        <strong>콘텐츠 SEO</strong>
                        <p>검색의도를 질문과 주제로 나누고, 각 페이지가 하나의 명확한 역할을 갖도록 콘텐츠와 내부 링크를 설계합니다.</p>
                    </div>
                    <div class="steps__item">
                        <strong>엔티티와 신뢰 근거</strong>
                        <p>회사·인물·서비스 정보를 일관되게 정리하고, 주장에는 확인 가능한 근거와 출처를 연결합니다.</p>
                    </div>
                    <div class="steps__item">
                        <strong>전환 연결</strong>
                        <p>상위 노출만 보지 않습니다. 방문자가 원하는 답을 얻고 다음 행동으로 이동하도록 정보와 CTA를 배치합니다.</p>
                    </div>
                    <div class="steps__item">
                        <strong>관찰과 개선</strong>
                        <p>수집·노출·클릭·전환 변화를 기록하고, 영향이 큰 페이지부터 계속 보완합니다.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="seo-ai" class="landing__section landing__section--light">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">AEO · GEO</span>
                <h2 class="landing__head">같은 뿌리에서 출발하지만, 노출면은 다릅니다</h2>
                <p class="landing__body">생성형 AI는 웹 문서와 여러 정보원을 종합합니다. 검색 접근성만으로 충분하지 않고, 브랜드 엔티티와 근거·출처가 명확해야 합니다.</p>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>AEO — 질문에 바로 답하는 구조</h3>
                        <p>사용자의 질문을 분해하고, 결론·조건·근거·관련 문서를 읽기 쉬운 순서로 정리합니다.</p>
                        <ul>
                            <li>질문 의도와 답변 단위 설계</li>
                            <li>FAQ·본문 계층과 내부 링크</li>
                            <li>적절한 구조화 데이터</li>
                        </ul>
                        <a href="{{ route('services.seo.aeo') }}">AEO 자세히 →</a>
                    </div>
                    <div class="landing__panel">
                        <h3>GEO — 브랜드와 근거를 이해시키는 구조</h3>
                        <p>회사·인물·서비스의 관계를 일관되게 만들고, 생성 시스템이 참고할 수 있는 원본 자료와 출처를 정비합니다.</p>
                        <ul>
                            <li>브랜드 엔티티와 정보 일관성</li>
                            <li>인용 가능한 사실·근거 문서</li>
                            <li>표본 질문 기반 노출 관찰</li>
                        </ul>
                        <a href="{{ route('services.seo.geo') }}">GEO 자세히 →</a>
                    </div>
                </div>
                <p class="landing__note">AEO·GEO는 검색 결과나 생성형 AI의 특정 답변에 노출·인용되는 것을 보장하지 않습니다.</p>
            </div>
        </section>

        {{-- 구글·네이버 비교(2026-12-09 추가, 기존 구역·문장은 그대로). 도구 이름과 첫 화면 구성은 하위 두 페이지(구글 SEO·네이버 SEO)와 같은 말만 쓴다 --}}
        <section id="seo-engines" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Google · Naver</span>
                <h2 class="landing__head">구글 SEO와 네이버 SEO, 함께 봐야 하는 이유</h2>
                <p class="landing__body">검색엔진이 페이지를 찾아와 읽고, 이해하고, 검색어에 맞춰 보여 준다는 뼈대는 구글과 네이버가 같습니다. 달라지는 것은 상태를 확인하는 도구와 검색 결과 첫 화면의 구성입니다. 그래서 기본 정비는 한 번에 하고, 점검과 측정은 검색엔진마다 따로 합니다.</p>
                <div class="jf jf--in">
                    <div class="jf__in">
                        <div class="jf-scroll">
                            <table class="jf-sheet">
                                <thead><tr><th>구분</th><th>구글</th><th>네이버</th></tr></thead>
                                <tbody>
                                    <tr><td>상태를 확인하는 도구</td><td>구글 서치 콘솔</td><td>네이버 서치어드바이저</td></tr>
                                    <tr><td>첫 화면의 구성</td><td>웹 문서가 중심이고, 검색어에 따라 AI 개요가 함께 나옵니다</td><td>블로그·카페·지식iN·플레이스·쇼핑과 웹사이트, AI가 정리한 답이 한 화면에 나옵니다</td></tr>
                                    <tr><td>먼저 확인하는 것</td><td>수집·색인·렌더링이 막힌 곳</td><td>수집 현황과 검색어별 첫 화면</td></tr>
                                    <tr class="is-on"><td>자세히 보기</td><td><a href="{{ route('services.seo.technical') }}">구글 SEO · 테크니컬 SEO →</a></td><td><a href="{{ route('services.seo.naver') }}">네이버 SEO →</a></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <p class="landing__note">구글 상위노출이나 네이버 상위노출을 약속하지 않습니다. 순위는 검색엔진이 정하며, 저희는 수집·색인·콘텐츠처럼 직접 고칠 수 있는 조건을 정비합니다.</p>
            </div>
        </section>

        {{-- SEO·GEO 무료 진단 띠(2026-12-09): 닥터SEO 로 새 창 이동 --}}
        @include('partials.jc.svc-freecheck')

        <section id="seo-deliverables" class="landing__section landing__section--parchment">
            <div class="landing__inner">
                <span class="landing__eyebrow">Deliverables</span>
                <h2 class="landing__head">진단이 보고서로 끝나지 않도록</h2>
                <p class="landing__body">무엇이 문제인지뿐 아니라 어떤 순서로 바꿀지, 누가 실행할지까지 연결합니다. 구체적인 범위는 계약 단계에서 확정합니다.</p>
                <ul class="landing__evidence">
                    <li><strong>기술 진단과 우선순위</strong> — 수집·색인·URL·성능 문제를 영향도와 실행 난이도로 정리합니다.</li>
                    <li><strong>키워드·질문·검색의도 맵</strong> — 검색량 나열이 아니라 사용자의 목적과 필요한 답을 연결합니다.</li>
                    <li><strong>정보 구조와 내부 링크안</strong> — 페이지 역할과 문서 간 관계를 설계합니다.</li>
                    <li><strong>페이지별 콘텐츠 브리프</strong> — 핵심 질문, 답변 범위, 근거와 CTA를 정의합니다.</li>
                    <li><strong>구조화 데이터 적용안</strong> — 실제 화면 콘텐츠와 일치하는 마크업을 설계합니다.</li>
                    <li><strong>측정 기준과 개선 이력</strong> — 색인·유입·전환과 실행 변경 사항을 같은 기준으로 남깁니다.</li>
                </ul>
            </div>
        </section>

        <section id="seo-measurement" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Measurement</span>
                <h2 class="landing__head">순위 하나로 SEO 전체를 설명하지 않습니다</h2>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>검색 성과</h3>
                        <ul>
                            <li>수집·색인 가능한 URL 상태</li>
                            <li>검색어별 노출과 클릭 변화</li>
                            <li>주요 페이지의 유입과 행동</li>
                            <li>문의·가입·구매 등 합의한 전환</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>AI 가시성</h3>
                        <ul>
                            <li>표본 질문별 브랜드 언급 여부</li>
                            <li>답변에 연결된 출처와 문맥</li>
                            <li>회사·서비스 정보의 정확성</li>
                            <li>기간별 변화와 수정이 필요한 오류</li>
                        </ul>
                    </div>
                </div>
                <p class="landing__note">표본 질문으로 확인한 AI 답변은 전체 사용자와 모든 시점의 결과를 대표하지 않습니다. 관찰 범위와 날짜를 함께 기록합니다.</p>
            </div>
        </section>

    {{-- 그림(2026-12-09): 지금 문제 한 문장 → 맞는 하위 페이지 --}}
    @include('partials.jc.fig.seo-route')

        <section id="seo-areas" class="landing__section landing__section--light">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Specialties</span>
                <h2 class="landing__head">검색되는 플랫폼과 목적에 맞춰</h2>
                <p class="landing__body">웹 검색, 로컬 검색, 상품 검색은 같은 방식으로 움직이지 않습니다. 각 플랫폼에서 사용자가 찾고 비교하고 행동하는 흐름에 맞춰 세부 작업을 나눕니다.</p>
                <div class="subcards">
                    {{-- SEO 묶음 하위 5쪽(2026-12-09) --}}
                    <a class="subcard" href="{{ route('services.seo.naver') }}"><strong>네이버 SEO</strong><p>네이버의 수집·색인 상태와 검색어별 첫 화면을 점검합니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.technical') }}"><strong>구글 SEO</strong><p>수집·색인·렌더링을 막는 기술 문제를 진단합니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.migration') }}"><strong>SEO 마이그레이션</strong><p>리뉴얼·도메인 이전 때 검색 유입을 지킵니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.ai-visibility') }}"><strong>AI 검색 노출 모니터링</strong><p>고정한 질문으로 AI 답변 속 언급과 인용을 기록합니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.brand-analysis') }}"><strong>브랜드 검색 분석</strong><p>검색·AI 답변·운영 채널의 브랜드 정보를 한 번에 진단합니다.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.aeo') }}"><strong>AEO</strong><p>질문에 답하는 콘텐츠와 정보 구조.</p><span>답변엔진 최적화 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.geo') }}"><strong>GEO</strong><p>생성형 AI가 이해할 수 있는 엔티티·근거·출처.</p><span>생성엔진 최적화 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.sub', ['sub' => 'backlinks']) }}"><strong>백링크</strong><p>수보다 관련성과 품질을 보는 링크 프로필 관리.</p><span>월 50만원부터 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.sub', ['sub' => 'naver-place']) }}"><strong>네이버 플레이스</strong><p>검색 노출부터 전화·예약·길찾기까지.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.sub', ['sub' => 'naver-shopping']) }}"><strong>네이버 쇼핑</strong><p>상품 데이터와 검색의도, 구매 전환의 연결.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.sub', ['sub' => 'coupang']) }}"><strong>쿠팡</strong><p>찾히는 상품 정보와 구매를 돕는 상세 구성.</p><span>자세히 →</span></a>
                    <a class="subcard" href="{{ route('services.seo.sub', ['sub' => 'kakao-gift']) }}"><strong>카카오 선물하기</strong><p>관계·상황·시즌·가격대별 선물 의도 설계.</p><span>자세히 →</span></a>
                </div>
            </div>
        </section>

        {{-- 컨설팅·대행 범위(2026-12-09 추가). 「SEO 컨설팅」「SEO 대행」을 찾는 분께 맡기는 범위의 차이를 설명한다. 금액·기간·순위 약속 없음 --}}
        <section id="seo-scope" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Consulting · Agency</span>
                <h2 class="landing__head">SEO 컨설팅과 SEO 대행, 맡기는 범위가 다릅니다</h2>
                <p class="landing__body">같은 SEO 업체에 맡겨도 어디까지 직접 하고 어디부터 맡길지에 따라 일의 모양이 달라집니다. 내부에 개발·콘텐츠 담당이 있는지에 맞춰 범위를 정합니다.</p>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>SEO 컨설팅 — 진단과 설계는 맡기고, 실행은 내부에서</h3>
                        <p>무엇을 어떤 순서로 고칠지 정리해 드리고, 내부 팀이 실행한 결과를 함께 검토합니다.</p>
                        <ul>
                            <li>기술 진단과 우선순위 정리</li>
                            <li>키워드·검색의도 맵과 정보 구조 설계</li>
                            <li>개발·콘텐츠 담당자에게 전달하는 수정 요청서</li>
                            <li>적용 결과 검토와 다음 과제 정리</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>SEO 대행 — 설계부터 실행과 운영까지</h3>
                        <p>진단에 이어 콘텐츠 보완과 페이지 수정, 측정과 보고까지 운영을 맡습니다.</p>
                        <ul>
                            <li>페이지별 콘텐츠 브리프와 기존 페이지 보완</li>
                            <li>제목·설명·구조화 데이터·내부 링크 적용안</li>
                            <li>색인·노출·클릭·전환 기록과 보고</li>
                            <li>사이트 수정 권한이 없으면 개발사에 전달할 작업 문서</li>
                        </ul>
                    </div>
                </div>
                <p class="landing__note">둘을 섞는 경우가 많습니다. 기술 수정은 내부 개발팀이, 콘텐츠와 측정은 저희가 맡는 식입니다. 구체적인 범위는 진단 뒤 계약 단계에서 확정합니다.</p>
            </div>
        </section>

        {{-- SEO 비용이 정해지는 방식(2026-12-09 추가). 금액은 적지 않는다(문의 후 안내) --}}
        <section id="seo-cost" class="landing__section landing__section--light">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Cost</span>
                <h2 class="landing__head">SEO 비용은 무엇으로 정해지나요</h2>
                <p class="landing__body">SEO 비용은 정해진 가격표보다 사이트의 상태와 맡기는 범위에 따라 달라집니다. 그래서 견적보다 진단이 먼저입니다. 진단으로 범위를 정리한 뒤 상담에서 금액을 안내해 드립니다.</p>
                <div class="landing__points">
                    <div class="landing__point landing__point--light"><strong>사이트 규모</strong><span>페이지 수와 주소 구조, 언어와 도메인 수에 따라 진단하고 고칠 양이 달라집니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>기술 상태</strong><span>수집·색인·렌더링 문제가 많을수록 처음에 해야 할 일이 늘어납니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>목표 검색어의 범위</strong><span>다루려는 검색어와 주제가 넓을수록 필요한 페이지와 콘텐츠가 많아집니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>맡기는 범위</strong><span>진단과 설계만 맡길지, 콘텐츠 보완과 운영까지 맡길지에 따라 달라집니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>내부 실행 여력</strong><span>개발·콘텐츠 담당이 있으면 저희 몫이 줄고, 없으면 실행까지 범위에 넣습니다.</span></div>
                    <div class="landing__point landing__point--light"><strong>기간과 보고 방식</strong><span>한 번의 진단인지, 달마다 운영하고 보고하는지에 따라 달라집니다.</span></div>
                </div>
                <p class="landing__note">금액은 문의를 주시면 상담에서 안내합니다. 특정 순위나 유입 수치는 보장하지 않습니다.</p>
            </div>
        </section>

        {{-- 용어 정리(2026-12-09 추가). 풀이는 이 페이지와 하위 페이지의 설명과 같은 뜻으로만 쓴다 --}}
        <section id="seo-terms" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Glossary</span>
                <h2 class="landing__head">SEO·AEO·GEO, 용어부터 정리합니다</h2>
                <p class="landing__body">부르는 이름은 여럿이지만, 검색엔진과 AI가 읽을 수 있는 원본을 정비한다는 뿌리는 같습니다. 상담에서 자주 섞여 쓰이는 말을 정리했습니다.</p>
                <div class="jf jf--in">
                    <div class="jf__in">
                        <div class="jf-doc jf-doc--wide">
                            <dl>
                                <div><dt>SEO</dt><dd>검색엔진 최적화(Search Engine Optimization). 검색엔진이 사이트를 수집하고 이해하기 쉽게 만들어, 검색하는 사람에게 발견되도록 하는 일입니다.</dd></div>
                                <div><dt>테크니컬 SEO</dt><dd>수집·색인·렌더링처럼 페이지가 검색엔진에 읽히는 조건을 다루는 영역입니다. <a href="{{ route('services.seo.technical') }}">구글 SEO →</a></dd></div>
                                <div><dt>콘텐츠 SEO</dt><dd>검색하는 사람의 의도에 맞는 답을 페이지마다 하나의 역할로 담고, 내부 링크로 잇는 일입니다.</dd></div>
                                <div><dt>백링크</dt><dd>다른 사이트가 우리 페이지로 거는 링크입니다. 수보다 출처의 관련성과 품질을 봅니다. <a href="{{ route('services.seo.sub', ['sub' => 'backlinks']) }}">백링크 →</a></dd></div>
                                <div><dt>AEO</dt><dd>답변엔진 최적화(Answer Engine Optimization). 질문 바로 아래에서 답하고, 근거와 출처를 잇는 구조를 만듭니다. <a href="{{ route('services.seo.aeo') }}">AEO →</a></dd></div>
                                <div><dt>GEO</dt><dd>생성엔진 최적화(Generative Engine Optimization). 생성형 AI가 회사·서비스·근거를 혼동하지 않도록 원본 자료를 정비합니다. <a href="{{ route('services.seo.geo') }}">GEO →</a></dd></div>
                                <div><dt>AI SEO · GEO SEO</dt><dd>AI 답변까지 염두에 둔 SEO를 이렇게 부르기도 합니다. 새로운 기법이라기보다 SEO의 기본 위에 엔티티와 근거 정비를 더한 것입니다.</dd></div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 닥터SEO(Dr.Seo, docseo.co.kr) 안내 — 2026-12-08 제스토 지시. 기존 구역·문장은 그대로 두고 이 구역만 추가했다. 설명은 그 사이트 첫 화면·메뉴에 있는 내용 --}}
        <section id="seo-drseo" class="landing__section landing__section--dark has-orb">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Dr.Seo</span>
                <h2 class="landing__head">SEO·GEO 컨설팅 전문 브랜드, 닥터SEO</h2>
                <p class="landing__body">닥터SEO(Dr.Seo)는 제이커브인터렉티브가 운영하는 기업 SEO·GEO 컨설팅 전문 사이트입니다. 사이트 주소를 넣으면 현재 상태를 무료로 진단해 볼 수 있고, SEO·GEO·백링크 서비스의 진행 방식을 한곳에서 확인할 수 있습니다.</p>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>닥터SEO에서 할 수 있는 것</h3>
                        <ul>
                            <li>사이트 주소로 시작하는 무료 진단</li>
                            <li>구글·네이버 SEO 컨설팅 안내</li>
                            <li>병원·쇼핑몰 업종에 맞춘 GEO 안내</li>
                            <li>백링크·홈페이지 제작 서비스 안내</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>이럴 때 먼저 들러 보세요</h3>
                        <ul>
                            <li>상담 전에 우리 사이트 상태부터 보고 싶다.</li>
                            <li>병원·쇼핑몰처럼 업종 특성이 뚜렷하다.</li>
                            <li>AI 답변에서 브랜드가 어떻게 나오는지 궁금하다.</li>
                            <li>SEO와 GEO를 같이 진행할 곳을 찾고 있다.</li>
                        </ul>
                    </div>
                </div>
                <div class="cta-row" style="margin-top:32px;">
                    <a class="btn-primary" href="https://docseo.co.kr/" target="_blank" rel="noopener">닥터SEO 바로가기 ↗</a>
                    <a class="btn-ghost" href="https://docseo.co.kr/seo/" target="_blank" rel="noopener">닥터SEO의 SEO 서비스 ↗</a>
                </div>
                <p class="landing__note">닥터SEO는 (주)제이커브인터렉티브가 운영합니다. 새 창으로 열립니다.</p>
            </div>
        </section>

        {{-- SEO 업체 고르는 기준(2026-12-09 추가). 자세한 내용은 같은 제목의 칼럼으로 잇는다 --}}
        <section id="seo-choose" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">How to Choose</span>
                <h2 class="landing__head">SEO 업체를 고를 때 확인할 것</h2>
                <p class="landing__body">SEO 대행사마다 잘하는 일과 일하는 방식이 다릅니다. 저희를 포함해 어느 SEO 회사와 상담하시든 아래 여섯 가지를 물어보시길 권합니다.</p>
                <ul class="landing__evidence">
                    <li><strong>무엇을 보장한다고 말하는가</strong> — 특정 순위나 기간을 보장한다는 약속은 검색엔진이 정하는 결과를 대신 약속하는 것입니다.</li>
                    <li><strong>진단을 무엇으로 하는가</strong> — 서치 콘솔·서치어드바이저 같은 실제 데이터와 사이트를 수집한 결과를 근거로 설명하는지 봅니다.</li>
                    <li><strong>작업 내용을 공개하는가</strong> — 어느 페이지를 어떻게 바꿨는지, 링크는 어디에 게재됐는지 기록으로 받을 수 있어야 합니다.</li>
                    <li><strong>누가 실행하는가</strong> — 사이트 수정을 직접 하는지, 개발사에 요청서를 전달하는지에 따라 속도와 책임이 달라집니다.</li>
                    <li><strong>무엇을 보고하는가</strong> — 순위표만이 아니라 색인·노출·클릭·전환을 같은 기준으로 보여 주는지 확인합니다.</li>
                    <li><strong>계약이 끝나면 무엇이 남는가</strong> — 콘텐츠와 설정 문서, 계정 권한이 고객사에 남는지 확인합니다.</li>
                </ul>
                <div class="cta-row" style="margin-top:28px;">
                    <a class="btn-ghost" href="{{ route('insights.show', ['insight' => 'seo-업체-고르는-법-계약-전-확인할-기준']) }}">SEO 업체 고르는 법 자세히 읽기 →</a>
                </div>
            </div>
        </section>

        <section id="seo-fit" class="landing__section landing__section--parchment">
            <div class="landing__inner landing__inner--wide">
                <span class="landing__eyebrow">Fit Check</span>
                <h2 class="landing__head">SEO가 필요한 순간과, 먼저 준비할 것</h2>
                <div class="landing__split">
                    <div class="landing__panel">
                        <h3>지금 시작하기 좋은 경우</h3>
                        <ul>
                            <li>광고 외의 지속적인 발견 경로를 만들고 싶다.</li>
                            <li>사이트와 콘텐츠가 있지만 검색 유입이 약하다.</li>
                            <li>서비스 전문성을 설명할 원본 자료가 있다.</li>
                            <li>단기 순위보다 검색 자산을 꾸준히 운영할 수 있다.</li>
                        </ul>
                    </div>
                    <div class="landing__panel">
                        <h3>먼저 조건을 정리할 경우</h3>
                        <ul>
                            <li>일주일 안에 특정 키워드 1위를 보장받고 싶다.</li>
                            <li>사이트 수정 권한이나 콘텐츠 근거를 제공할 수 없다.</li>
                            <li>실제 서비스와 다른 정보를 대량 생산하려 한다.</li>
                            <li>검색 유입 이후의 문의·구매 동선이 준비되지 않았다.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section id="seo-faq" class="landing__section landing__section--light">
            <div class="landing__inner">
                <span class="landing__eyebrow">FAQ</span>
                <h2 class="landing__head">SEO를 시작하기 전에</h2>
                <div class="faq">
                    @foreach ($faqs as $faq)
                        <details class="faq__item">
                            <summary>{{ $faq['question'] }}</summary>
                            <p>{{ $faq['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
                {{-- SEO·GEO·AEO 칼럼 안내 (2026-12-08, 추가만). 글 주소는 database/content/kw02/manifest.json 과 같다 --}}
                <div class="subcards">
                    <a class="subcard" href="{{ route('insights.show', ['insight' => 'seo-업체-고르는-법-계약-전-확인할-기준']) }}"><strong>SEO 업체 고르는 법</strong><p>계약 전에 물어볼 질문과 피해야 할 약속.</p><span>글 읽기 →</span></a>
                    <a class="subcard" href="{{ route('insights.show', ['insight' => 'seo-geo-업체-같이-맡길까-따로-맡길까']) }}"><strong>SEO·GEO 업체, 같이 맡길까</strong><p>한 곳에 맡길 때와 나눠 맡길 때의 판단 기준.</p><span>글 읽기 →</span></a>
                    <a class="subcard" href="{{ route('insights.show', ['insight' => 'seo-홈페이지-제작-업체-고르는-기준']) }}"><strong>SEO에 강한 홈페이지 제작 업체</strong><p>제작 단계에서 확인해야 할 검색 기본 항목.</p><span>글 읽기 →</span></a>
                    <a class="subcard" href="{{ route('insights.category', ['slug' => 'geo']) }}"><strong>GEO 칼럼</strong><p>생성엔진 최적화의 뜻·방법·업체 고르는 법.</p><span>게시판 보기 →</span></a>
                    <a class="subcard" href="{{ route('insights.category', ['slug' => 'aeo']) }}"><strong>AEO 칼럼</strong><p>답변엔진 최적화의 뜻·방법·GEO와의 차이.</p><span>게시판 보기 →</span></a>
                </div>
            </div>
        </section>

        {{-- 운영 워드프레스 본문 원문 보존(SEO·AI 답변 인용 보존, 제코 2026-11-03) --}}
        @include('partials.jc.wp-legacy', ['wpLegacy' => 'seo', 'wpStyle' => 'landing'])

        <section class="landing__cta has-orb">
            <div class="landing__cta-inner">
                <h2>순위 약속보다, 지금 막힌 이유부터</h2>
                <p class="landing__lead" style="text-align:center;color:var(--muted-on-dark);">사이트 URL과 중요 서비스, 확보하고 싶은 검색 유입을 알려주세요. 기술·콘텐츠·신뢰 중 어디부터 볼지 정리하겠습니다.</p>
                <div class="cta-row">
                    <a class="btn-primary" href="#svc-contact">SEO 진단 요청</a>
                    <a class="btn-ghost" href="{{ route('resources.index') }}">SEO·GEO 제안서 받기 →</a>
                </div>
            </div>
        </section>

        {{-- 서비스 페이지 안 문의 폼(2026-12-09). 위 구역의 문장은 그대로 두고, 읽은 자리에서 바로 남기게 한다 --}}
        @include('partials.jc.svc-contact', [
            'source' => 'svc-seo',
            'heading' => '지금 상황을 알려주세요',
            'lead' => '사이트 주소와 확보하고 싶은 검색 유입만 적어 주셔도 됩니다. 어디부터 볼지 정리해 연락드리겠습니다.',
            'asks' => [
                '홈페이지 주소와 중요한 서비스',
                '확보하고 싶은 검색어나 검색 유입',
                '지금 가장 답답한 점',
            ],
            'hint' => '홈페이지 주소, 중요한 서비스, 확보하고 싶은 검색 유입을 아는 범위까지 적어 주세요.',
            'button' => 'SEO 진단 요청 보내기',
        ])
    </main>
@endsection
