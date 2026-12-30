@extends('layouts.jc')

{{--
    리드 목록 (2026-12-08) — 관리자(users.role = admin)만(라우트 auth + admin).
    - 상담 문의(/contact·랜딩)와 자료 받기(/resources) 리드를 한곳에서 본다. 최신순 50개씩.
    - 문의 내용은 줄이지 않고 전문을 보여 준다(2026-12-30 제코). 방문자가 쓴 글이라 반드시 글자로만 출력한다({!! !!} 금지, 링크로 바꾸지 않는다).
    - 「엑셀로 받기」는 지금 고른 구분 전체를 CSV(UTF-8 BOM)로 내려준다.
    - 받는 값: $leads = LengthAwarePaginator<Lead>, $type = all|resource|contact, $types = array<key, label>,
              $resourceCount = int, $totalCount = int
--}}

@section('title', '리드 목록 | 제이커브인터렉티브')
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="jc-support-hero" aria-labelledby="admin-leads-title">
        <div class="jc-wrap">
            <nav class="jc-crumb" aria-label="현재 위치"><a href="{{ route('home') }}">홈</a><span aria-hidden="true">/</span><span aria-current="page">리드 목록</span></nav>
            <h1 id="admin-leads-title" class="jc-display jc-h1--page">리드 목록</h1>
            <p class="jc-lead">전체 {{ number_format($totalCount) }}건 · 자료 받기 {{ number_format($resourceCount) }}건</p>
            <div class="jc-support-links">
                <a href="{{ route('admin.leads.export', ['type' => $type]) }}"><x-jc.icon name="arrow-right" />엑셀로 받기(CSV)</a>
                <a href="{{ route('admin.resources.index') }}"><x-jc.icon name="layers" />자료실 관리</a>
            </div>
        </div>
    </section>

    <section class="jc-section" aria-label="리드">
        <div class="jc-wrap">
            <nav class="jc-res-tabs" aria-label="구분">
                @foreach ($types as $key => $label)
                    <a class="jc-btn jc-btn--sm {{ $type === $key ? 'jc-btn--primary' : 'jc-btn--line' }}" href="{{ route('admin.leads.index', $key === 'all' ? [] : ['type' => $key]) }}" @if ($type === $key) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>

            @if ($leads->count())
                <table class="jc-table jc-res jc-leads">
                    <thead>
                        <tr>
                            <th scope="col">접수</th>
                            <th scope="col">이름 · 회사</th>
                            <th scope="col">연락처</th>
                            <th scope="col">내용</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($leads as $lead)
                            <tr>
                                <td>
                                    <time datetime="{{ $lead->created_at->toIso8601String() }}">{{ $lead->created_at->format('Y.m.d H:i') }}</time>
                                    <span class="jc-res__meta">{{ $lead->service_interest === 'resource-download' ? '자료 받기' : '상담 문의 · '.$lead->serviceLabel() }}</span>
                                </td>
                                <td>
                                    {{ $lead->name }}
                                    <span class="jc-res__meta">{{ $lead->company ?: '-' }}</span>
                                </td>
                                <td>
                                    {{ $lead->phone ?: '-' }}
                                    <span class="jc-res__meta">{{ $lead->email }}</span>
                                </td>
                                <td>
                                    <span class="jc-res__desc">{{ $lead->message }}</span>
                                    @if ($lead->utm)
                                        <span class="jc-res__meta">{{ http_build_query($lead->utm) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($leads->hasPages())
                    <nav class="jc-res__pager" aria-label="페이지 이동">
                        @if ($leads->onFirstPage())
                            <span></span>
                        @else
                            <a class="jc-btn jc-btn--line jc-btn--sm" href="{{ $leads->previousPageUrl() }}" rel="prev">← 이전</a>
                        @endif
                        @if ($leads->hasMorePages())
                            <a class="jc-btn jc-btn--line jc-btn--sm" href="{{ $leads->nextPageUrl() }}" rel="next">다음 →</a>
                        @endif
                    </nav>
                @endif
            @else
                <p class="jc-res__empty">아직 들어온 리드가 없습니다.</p>
            @endif
        </div>
    </section>
@endsection
