@extends('layouts.jc')

{{--
    PDF 자료실 — 2026-11-11 회원 전용으로 시작, 2026-12-08 「연락처 남기면 받기」로 변경(제코 지시).
    - 비회원: 자료를 고르고 이름·회사명·이메일·연락처 + 개인정보 동의를 남기면(resources.request → leads 저장)
      이 브라우저 세션에서 고른 자료를 받을 수 있다. 받기 주소만으로는 파일이 안 나온다(세션 확인).
    - 회원(로그인): 예전처럼 바로 받는다.
    - 저장 위치·파일 주소는 화면에 내지 않는다. 검색 노출 안 함(noindex). 사이트맵·RSS·llms 에 넣지 않는다.
    - 받는 값: $files = LengthAwarePaginator<ResourceFile>(공개 자료만, 최신순 30개),
              $unlocked = list<int>(이 세션에서 연락처를 남기고 연 자료 번호)
--}}

@php
    $member = auth()->check();
    $canDownload = fn ($file) => $member || in_array($file->id, $unlocked, true);
    $readyFiles = $files->getCollection()->filter($canDownload);
    $lockedFiles = $files->getCollection()->reject($canDownload);
    $oldIds = array_map('intval', (array) old('resource_ids', $lockedFiles->pluck('id')->all()));
@endphp

@section('title', '제안서·자료 받기 | 제이커브인터렉티브')
@section('robots', 'noindex, nofollow')
@section('meta')
    <meta name="description" content="제이커브인터렉티브 SEO·GEO·백링크 제안서를 PDF로 받으실 수 있습니다. 연락처를 남기시면 바로 내려받기가 열립니다.">
@endsection

@section('content')
    <section class="jc-support-hero" aria-labelledby="resources-title">
        <div class="jc-wrap">
            <nav class="jc-crumb" aria-label="현재 위치"><a href="{{ route('home') }}">홈</a><span aria-hidden="true">/</span><span aria-current="page">자료실</span></nav>
            <h1 id="resources-title" class="jc-display jc-h1--page">제안서·자료 받기</h1>
            <p class="jc-lead">제이커브의 SEO·GEO·백링크 제안서를 PDF로 받아 보실 수 있습니다. 연락처를 남기시면 고르신 자료를 바로 내려받으실 수 있습니다.</p>
            @guest
                <p class="jc-res__note">이미 회원이시면 <a href="{{ route('login') }}">로그인</a>하신 뒤 바로 받으실 수 있습니다.</p>
            @endguest
            @if (auth()->user()?->role === 'admin')
                <div class="jc-support-links">
                    <a href="{{ route('admin.resources.index') }}"><x-jc.icon name="layers" />자료 올리기·관리</a>
                    <a href="{{ route('admin.leads.index') }}"><x-jc.icon name="mail" />리드 목록</a>
                </div>
            @endif
        </div>
    </section>

    <section class="jc-section" aria-label="자료 목록">
        <div class="jc-wrap">
            @if (session('status') === 'resource-locked')
                <p class="jc-res-msg" role="status">자료를 받으시려면 아래에 연락처를 먼저 남겨 주세요.</p>
            @endif

            @if ($files->count() === 0)
                <p class="jc-res__empty">아직 올라온 자료가 없습니다.</p>
            @else
                {{-- 받을 수 있는 자료(회원이거나 연락처를 남긴 자료) --}}
                @if ($readyFiles->isNotEmpty())
                    <div id="resource-ready" class="jc-res-ready">
                        @if (session('status') === 'resource-unlocked')
                            <p class="jc-res-ready__title" role="status">감사합니다. 아래 버튼으로 자료를 받으실 수 있습니다.</p>
                            <p class="jc-res-ready__sub">담당자가 남겨 주신 연락처로 필요하신 내용을 안내드리겠습니다.</p>
                        @else
                            <p class="jc-res-ready__title">바로 받으실 수 있는 자료</p>
                        @endif
                        <ul class="jc-res-list">
                            @foreach ($readyFiles as $file)
                                <li class="jc-res-item">
                                    <div class="jc-res-item__body">
                                        <strong>{{ $file->title }}</strong>
                                        @if ($file->description)
                                            <span class="jc-res__desc">{{ $file->description }}</span>
                                        @endif
                                        <span class="jc-res__meta">PDF · {{ $file->humanSize() }}</span>
                                    </div>
                                    <a class="jc-btn jc-btn--primary jc-btn--sm" href="{{ route('resources.download', $file) }}" rel="nofollow" data-res-download="{{ $file->id }}">PDF 받기<span class="jc-sr"> — {{ $file->title }}</span></a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- 아직 열지 않은 자료 → 고르고 연락처 남기기 --}}
                @if ($lockedFiles->isNotEmpty())
                    <form id="resource-form" class="jc-res-gate" method="POST" action="{{ route('resources.request') }}" novalidate>
                        @csrf
                        @honeypot

                        <fieldset class="jc-res-gate__files">
                            <legend class="jc-display jc-h3">받으실 자료</legend>
                            <p class="jc-small">여러 개를 한 번에 고르실 수 있습니다.</p>
                            @error('resource_ids')<p class="jc-res-err" role="alert">{{ $message }}</p>@enderror
                            @error('resource_ids.*')<p class="jc-res-err" role="alert">{{ $message }}</p>@enderror
                            <ul class="jc-res-list">
                                @foreach ($lockedFiles as $file)
                                    <li>
                                        <label class="jc-res-item jc-res-item--pick" for="res-{{ $file->id }}">
                                            <input id="res-{{ $file->id }}" type="checkbox" name="resource_ids[]" value="{{ $file->id }}" @checked(in_array($file->id, $oldIds, true))>
                                            <span class="jc-res-item__body">
                                                <strong>{{ $file->title }}</strong>
                                                @if ($file->description)
                                                    <span class="jc-res__desc">{{ $file->description }}</span>
                                                @endif
                                                <span class="jc-res__meta">PDF · {{ $file->humanSize() }}</span>
                                            </span>
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                        </fieldset>

                        <div class="jc-res-gate__form">
                            <h2 class="jc-display jc-h3">연락처 남기기</h2>
                            <p class="jc-small">남겨 주신 정보는 자료 제공과 상담 안내에만 사용합니다.</p>

                            @if ($errors->any())
                                <p class="jc-res-msg jc-res-msg--error" role="alert">입력하신 내용을 다시 확인해 주세요.</p>
                            @endif

                            <label class="jc-field jc-field--light" for="res-name"><span>이름 <b class="jc-res-req">필수</b></span>
                                <input class="jc-input jc-input--line" id="res-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="100" required>
                                @error('name')<span class="jc-res-err" role="alert">{{ $message }}</span>@enderror
                            </label>
                            <label class="jc-field jc-field--light" for="res-company"><span>회사명(병원명) <b class="jc-res-req">필수</b></span>
                                <input class="jc-input jc-input--line" id="res-company" name="company" type="text" value="{{ old('company') }}" autocomplete="organization" maxlength="150" required>
                                @error('company')<span class="jc-res-err" role="alert">{{ $message }}</span>@enderror
                            </label>
                            <label class="jc-field jc-field--light" for="res-email"><span>이메일 <b class="jc-res-req">필수</b></span>
                                <input class="jc-input jc-input--line" id="res-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                                @error('email')<span class="jc-res-err" role="alert">{{ $message }}</span>@enderror
                            </label>
                            <label class="jc-field jc-field--light" for="res-phone"><span>연락처 <b class="jc-res-req">필수</b></span>
                                <input class="jc-input jc-input--line" id="res-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" maxlength="30" placeholder="010-0000-0000" required>
                                @error('phone')<span class="jc-res-err" role="alert">{{ $message }}</span>@enderror
                            </label>

                            @if (config('services.turnstile.site_key') && config('services.turnstile.secret_key'))
                                <div>
                                    <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-language="ko"></div>
                                    @error('cf-turnstile-response')<span class="jc-res-err" role="alert">{{ $message }}</span>@enderror
                                </div>
                                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                            @endif

                            {{-- 동의 문구는 개인정보처리방침(pages/privacy) 1~3항과 같은 범위. 광고성 정보 수신은 정보통신망법상 별도 선택 동의로 받는다. --}}
                            <div class="jc-res-consent">
                                <label for="res-agree"><input id="res-agree" name="privacy_agree" type="checkbox" value="1" @checked(old('privacy_agree')) required><span>개인정보 수집·이용에 동의합니다 <b class="jc-res-req">필수</b></span></label>
                                @error('privacy_agree')<span class="jc-res-err" role="alert">{{ $message }}</span>@enderror
                                <details>
                                    <summary>내용 보기</summary>
                                    <dl>
                                        <dt>수집 항목</dt><dd>이름, 회사명(병원명), 이메일, 연락처</dd>
                                        <dt>이용 목적</dt><dd>요청하신 자료 제공, 자료 관련 상담 응대와 문의 회신</dd>
                                        <dt>보유 기간</dt><dd>수집·이용 목적이 달성된 뒤 지체 없이 파기합니다. 관련 법령에 따라 보존할 필요가 있으면 그 기간 동안 보관합니다.</dd>
                                        <dt>동의 거부</dt><dd>동의하지 않으실 수 있으며, 이 경우 자료 받기가 제한됩니다.</dd>
                                    </dl>
                                    <a href="{{ route('privacy') }}">개인정보처리방침 전체 보기</a>
                                </details>
                                <label for="res-marketing"><input id="res-marketing" name="marketing_agree" type="checkbox" value="1" @checked(old('marketing_agree'))><span>새 자료·세미나·이벤트 소식 받기(광고성 정보 수신) <i>선택</i></span></label>
                            </div>

                            <button class="jc-btn jc-btn--primary jc-res-gate__submit" type="submit" data-res-cta="request">자료 받기<x-jc.icon name="arrow-right" /></button>
                        </div>
                    </form>
                @endif

                @if ($files->hasPages())
                    <nav class="jc-res__pager" aria-label="페이지 이동">
                        @if ($files->onFirstPage())
                            <span></span>
                        @else
                            <a class="jc-btn jc-btn--line jc-btn--sm" href="{{ $files->previousPageUrl() }}" rel="prev">← 이전</a>
                        @endif
                        @if ($files->hasMorePages())
                            <a class="jc-btn jc-btn--line jc-btn--sm" href="{{ $files->nextPageUrl() }}" rel="next">다음 →</a>
                        @endif
                    </nav>
                @endif
            @endif
        </div>
    </section>
@endsection
