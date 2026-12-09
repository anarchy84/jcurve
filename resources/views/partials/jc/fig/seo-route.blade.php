{{-- SEO 허브 그림: 지금 문제 한 문장 → 맞는 페이지. 주소는 페이지의 다른 링크와 같은 route() 로 만든다 --}}
@php
    $jfRoutes = [
        ['구글에 페이지가 잡히지 않는다', route('services.seo.technical'), '구글 SEO', '수집·색인·렌더링 진단'],
        ['네이버에서 홈페이지가 안 보인다', route('services.seo.naver'), '네이버 SEO', '수집 현황과 첫 화면 점검'],
        ['리뉴얼하면 검색 유입이 끊길까 걱정이다', route('services.seo.migration'), 'SEO 마이그레이션', '옛 주소와 새 주소의 이동 표'],
        ['질문에 바로 답하는 페이지가 없다', route('services.seo.aeo'), 'AEO', '답변엔진 최적화'],
        ['AI가 우리 브랜드를 다르게 설명한다', route('services.seo.geo'), 'GEO', '생성엔진 최적화'],
        ['AI 답변에 우리가 나오는지 모른다', route('services.seo.ai-visibility'), 'AI 검색 노출 모니터링', '질문별 언급·인용 기록'],
        ['채널마다 브랜드 정보가 다르다', route('services.seo.brand-analysis'), '브랜드 검색 분석', '검색·AI 답변·운영 채널 진단'],
        ['믿을 만한 링크가 부족하다', route('services.seo.sub', ['sub' => 'backlinks']), '백링크', '관련성과 품질 중심의 링크 관리'],
    ];
@endphp
<section class="jf" id="seo-route" aria-label="문제에서 맞는 서비스로">
    <div class="jf__in">
        <p class="jf__cap"><b>지금 문제를 한 문장으로</b> · 그 문장에 맞는 페이지부터 보세요</p>
        <div class="jf-route">
            @foreach ($jfRoutes as [$q, $href, $name, $sub])
            <a href="{{ $href }}"><q>{{ $q }}</q><i aria-hidden="true">→</i><span>{{ $name }}<small>{{ $sub }}</small></span></a>
            @endforeach
        </div>
    </div>
</section>
