@extends('layouts.app')

{{-- 게시판별 문구 (2026-12-08). GEO·AEO 는 새 게시판이라 제목·설명·머리글을 따로 둔다. 여기 없는 게시판은 예전 형식 그대로 --}}
@php
    $boardCopy = [
        'geo' => [
            'title' => 'GEO 칼럼 — GEO 최적화 뜻·방법·업체 고르는 법 | 제이커브인터렉티브',
            'description' => 'GEO(생성엔진 최적화)가 무엇이고 SEO와 어떻게 다른지, GEO 최적화를 시작하는 순서와 GEO 업체를 고르는 기준, AI 검색 최적화와 llms.txt까지 제이커브가 정리한 칼럼 모음입니다.',
            'heading' => 'GEO 칼럼',
            'lead' => 'GEO(생성엔진 최적화)는 생성형 AI가 회사와 서비스를 정확히 이해하고 답변의 근거로 참고할 수 있게 정보를 정비하는 일입니다. 뜻부터 시작 순서, 업체를 고르는 기준까지 모았습니다.',
            'service' => ['label' => 'GEO 서비스 보기 →', 'href' => route('services.seo.geo')],
        ],
        'aeo' => [
            'title' => 'AEO 칼럼 — AEO 뜻·최적화 방법·GEO와의 차이 | 제이커브인터렉티브',
            'description' => 'AEO(답변엔진 최적화)의 뜻과 필요한 이유, AEO와 GEO·SEO의 차이, 질문에 바로 답하는 콘텐츠 구조를 만드는 AEO 최적화 방법을 제이커브가 정리한 칼럼 모음입니다.',
            'heading' => 'AEO 칼럼',
            'lead' => 'AEO(답변엔진 최적화)는 사용자의 질문에 바로 답하는 콘텐츠 구조를 만드는 일입니다. 뜻과 필요한 이유, GEO와의 차이, 시작하는 방법을 모았습니다.',
            'service' => ['label' => 'AEO 서비스 보기 →', 'href' => route('services.seo.aeo')],
        ],
    ][$category->slug] ?? null;
@endphp

{{-- 원주소 카테고리(/blog/seo/, /blog/link-building/)는 운영 워드프레스 제목 그대로(SEO 보존, 제코 2026-11-03). 나머지 카테고리는 기존 형식 --}}
@section('title', [
    'seo' => 'SEO 개념 - SEO 전문 컨설팅 기업 | 제이커브인터렉티브',
    'link-building' => '링크빌딩 - SEO 전문 컨설팅 기업 | 제이커브인터렉티브',
][$category->slug] ?? ($boardCopy['title'] ?? $category->name.' 인사이트 | 제이커브인터렉티브'))
@section('meta')
    <meta name="description" content="{{ $boardCopy['description'] ?? $category->name.' 관련 마케팅 인사이트 — 제이커브인터렉티브가 현장에서 검증한 콘텐츠입니다.' }}">
@endsection
@if ($boardCopy)
    {{-- 위치 경로 구조화 데이터: 홈 › 인사이트 › 게시판 --}}
    @section('sd_page', $boardCopy['heading'])
    @section('sd_crumbs', '인사이트='.(parse_url(route('insights.index'), PHP_URL_PATH) ?: '/insights'))
@endif
{{-- 글이 한 편도 없는 카테고리는 빈 페이지라 검색에 내지 않는다(SEO-KW-01, 2026-11-04 운영 확인: 9개 카테고리 0편). 원주소 두 곳(/blog/seo/·/blog/link-building/)은 보존 대상이라 제외 --}}
@if ($insights->total() === 0 && ! in_array($category->slug, ['seo', 'link-building'], true))
    @section('robots', 'noindex, follow')
@endif

@section('content')
    @include('partials.jc.viz.kit')
    <main class="listing">
        {{-- 페이지 헤더 [파치먼트] + 카테고리 탭 --}}
        <section class="landing__hero">
            <div class="landing__hero-inner">
                <span class="landing__eyebrow">Insights</span>
                <h1>{{ $boardCopy['heading'] ?? $category->name }}</h1>
                <p class="landing__lead">{{ $boardCopy['lead'] ?? $category->name.' 관련 인사이트입니다.' }}</p>
                @if ($boardCopy)
                    <p style="margin-top:16px"><a class="btn-ghost" href="{{ $boardCopy['service']['href'] }}">{{ $boardCopy['service']['label'] }}</a></p>
                @endif
                @include('insights.partials.tabs', ['activeSlug' => $category->slug])
            </div>
        </section>
        @include('partials.jc.viz.insight-cats', ['activeSlug' => $category->slug])

        {{-- 아티클 카드 그리드 [라이트] --}}
        <section class="listing__body">
            @if ($insights->count())
                <div class="listing__grid">
                    @foreach ($insights as $insight)
                        <a class="insight-preview" href="{{ route('insights.show', $insight) }}">
                            @if ($insight->category)
                                <span class="insight-preview__cat">{{ $insight->category->name }}</span>
                            @endif
                            <span class="insight-preview__title">{{ $insight->title }}</span>
                            @if ($insight->excerpt)
                                <span class="insight-preview__excerpt">{{ Str::limit($insight->excerpt, 90) }}</span>
                            @endif
                            @if ($insight->published_at)
                                <time class="insight-preview__date" datetime="{{ $insight->published_at->toDateString() }}">{{ $insight->published_at->format('Y.m.d') }}</time>
                            @endif
                        </a>
                    @endforeach
                </div>
                <div class="listing__pagination">{{ $insights->links('partials.pagination') }}</div>
            @else
                {{-- 카테고리별 0건 — 전체 보기로 유도 --}}
                <div class="listing__empty">
                    <h2 class="landing__head">이 카테고리의 글을 준비 중입니다</h2>
                    <div class="cta-row">
                        <a class="btn-primary" href="{{ route('insights.index') }}">전체 인사이트 보기 →</a>
                    </div>
                </div>
            @endif
        </section>
    </main>
@endsection
