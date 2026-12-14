{{--
    서비스 페이지 안 문의 폼 (2026-12-09, 제스토 「홈페이지에 집중해서 진행해」).
    서비스 설명을 읽은 그 자리에서 문의를 남기게 한다 — 예전에는 상담신청 화면으로 넘어가야 했다.

    쓰는 법:
        @include('partials.jc.svc-contact', [
            'source'  => 'svc-seo-geo',          // ContactController 가 허용한 값만(SEO-SVC-01). 접수 뒤 이 구역으로 되돌아온다
            'heading' => '…',                    // 구역 제목
            'lead'    => '…',                    // 제목 아래 한두 문장
            'asks'    => ['…', '…'],             // 「이것만 적어 주세요」 목록
            'hint'    => '…',                    // 문의 내용 칸 안내 글
            'button'  => '…',                    // 보내기 버튼 글자(없으면 「문의 보내기」)
            'interest' => 'naver-place',         // 문의 분야(없으면 seo). ContactController::SERVICE_INTERESTS 값만
            'interests' => ['값' => '글자', …],   // 방문자가 고르게 할 때만(리워드·오퍼월: 광고주/앱 운영사). 첫 값이 기본
        ])

    - 접수는 기존 contact.store. 문의 분야 기본은 `seo`, 다른 서비스는 interest·interests 로 넘긴다.
    - 연락처·개인정보 동의는 필수(서버도 같은 기준). 동의 안내 문구는 개인정보처리방침 1·3항, 랜딩(/lp/website) 폼과 같다.
    - 검증 오류 문구는 서버 기본값이 영어라 칸마다 한국어로 직접 적는다.
    - 스타일은 빌드 없는 정적 파일 public/css/jc-svc.css.
--}}
@php
    $svcSource = $source ?? 'svc-seo';
    $svcHeading = $heading ?? '지금 상황을 알려주세요';
    $svcLead = $lead ?? '아는 범위까지만 적어 주세요. 확인이 필요한 내용은 연락드릴 때 다시 묻겠습니다.';
    $svcAsks = $asks ?? [];
    $svcHint = $hint ?? '홈페이지 주소와 지금 가장 답답한 점을 적어 주세요.';
    $svcButton = $button ?? '문의 보내기';
    $svcInterests = $interests ?? [];
    $svcInterest = $interest ?? (array_key_first($svcInterests) ?? 'seo');
    $svcTel = '02-1668-2612';
    $svcSent = session('status') === 'inquiry-received';
    $svcOld = static fn (string $key): string => is_string($value = old($key, '')) ? $value : '';
@endphp

<link rel="stylesheet" href="{{ asset('css/jc-svc.css') }}?v={{ @filemtime(public_path('css/jc-svc.css')) }}">

<section class="landing__section landing__section--parchment jc-svc" id="svc-contact">
    <div class="landing__inner landing__inner--wide jc-svc__grid">
        <div class="jc-svc__intro">
            <span class="landing__eyebrow">Contact</span>
            <h2 class="landing__head">{{ $svcHeading }}</h2>
            <p class="landing__body">{{ $svcLead }}</p>
            @if ($svcAsks !== [])
                <ul class="jc-svc__asks">
                    @foreach ($svcAsks as $ask)
                        <li>{{ $ask }}</li>
                    @endforeach
                </ul>
            @endif
            <p class="jc-svc__tel">전화 상담 <a href="tel:{{ $svcTel }}">{{ $svcTel }}</a></p>
        </div>

        <div class="jc-svc__box">
            @if ($svcSent)
                <div class="jc-svc__done" id="svc-done" role="status" aria-live="polite" tabindex="-1">
                    <h3>문의가 접수됐습니다</h3>
                    <p>내용을 확인한 뒤 남겨주신 연락처로 답변드리겠습니다. 급하시면 {{ $svcTel }}로 전화 주세요.</p>
                </div>
                {{-- GA4 문의 완료 전환(GTM 이 받음). 저장 성공 뒤 flash 로만 — 개인정보 넣지 않음 --}}
                <script>window.dataLayer = window.dataLayer || [];window.dataLayer.push({ event: 'generate_lead', service_interest: @json(session('lead_service_interest', 'unknown')), form_type: @json($svcSource) });</script>
            @else
                <form class="jc-svc__form" id="svc-form" method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    @honeypot
                    <input type="hidden" name="source" value="{{ $svcSource }}">
                    @if ($svcInterests === [])
                        <input type="hidden" name="service_interest" value="{{ $svcInterest }}">
                    @endif

                    @if ($errors->any())
                        <p class="jc-svc__err" role="alert" id="svc-form-error">입력한 내용을 다시 확인해 주세요.</p>
                    @endif

                    @if ($svcInterests !== [])
                        <div class="form-field">
                            <label for="svc-interest">문의 분야 <b>필수</b></label>
                            <select id="svc-interest" name="service_interest" required>
                                @foreach ($svcInterests as $value => $text)
                                    <option value="{{ $value }}" @selected(($svcOld('service_interest') ?: $svcInterest) === $value)>{{ $text }}</option>
                                @endforeach
                            </select>
                            @error('service_interest')<p role="alert">문의 분야를 선택해 주세요.</p>@enderror
                        </div>
                    @endif

                    <div class="jc-svc__row">
                        <div class="form-field">
                            <label for="svc-name">이름 <b>필수</b></label>
                            <input id="svc-name" name="name" type="text" value="{{ $svcOld('name') }}" autocomplete="name" required>
                            @error('name')<p role="alert">이름을 입력해 주세요.</p>@enderror
                        </div>
                        <div class="form-field">
                            <label for="svc-company">회사명</label>
                            <input id="svc-company" name="company" type="text" value="{{ $svcOld('company') }}" autocomplete="organization">
                            @error('company')<p role="alert">회사명은 255자 이내로 입력해 주세요.</p>@enderror
                        </div>
                    </div>

                    <div class="jc-svc__row">
                        <div class="form-field">
                            <label for="svc-phone">연락처 <b>필수</b></label>
                            <input id="svc-phone" name="phone" type="tel" value="{{ $svcOld('phone') }}" autocomplete="tel" inputmode="tel" required>
                            @error('phone')<p role="alert">연락처를 입력해 주세요.</p>@enderror
                        </div>
                        <div class="form-field">
                            <label for="svc-email">이메일 <b>필수</b></label>
                            <input id="svc-email" name="email" type="email" value="{{ $svcOld('email') }}" autocomplete="email" required>
                            @error('email')<p role="alert">이메일 주소를 확인해 주세요.</p>@enderror
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="svc-message">문의 내용 <b>필수</b></label>
                        <textarea id="svc-message" name="message" rows="6" maxlength="2000" placeholder="{{ $svcHint }}" required>{{ $svcOld('message') }}</textarea>
                        @error('message')<p role="alert">내용을 2,000자 이내로 입력해 주세요.</p>@enderror
                    </div>

                    @if (config('services.turnstile.site_key') && config('services.turnstile.secret_key'))
                        <div class="form-field">
                            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-language="ko"></div>
                            @error('cf-turnstile-response')<p role="alert">{{ $message }}</p>@enderror
                        </div>
                        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                    @endif

                    {{-- 동의 안내 문구는 개인정보처리방침(pages/privacy) 1·3항과 같은 내용 --}}
                    <div class="jc-svc__consent">
                        <label for="svc-agree"><input id="svc-agree" name="privacy_agree" type="checkbox" value="1" @checked($svcOld('privacy_agree') !== '') required><span>개인정보 수집·이용에 동의합니다 <b>필수</b></span></label>
                        @error('privacy_agree')<p role="alert">개인정보 수집·이용에 동의해 주세요.</p>@enderror
                        {{-- 접지 않고 그대로 보여 준다: 본문 안의 details/summary 는 이 사이트에서 「자주 묻는 질문」으로 세기 때문(SeoKeywordViewsTest) --}}
                        <dl>
                            <dt>수집 항목</dt><dd>이름, 연락처, 이메일, 회사명(선택), 문의 내용</dd>
                            <dt>이용 목적</dt><dd>상담 응대와 문의 회신</dd>
                            <dt>보유 기간</dt><dd>수집·이용 목적이 달성된 뒤 지체 없이 파기합니다. 관련 법령에 따라 보존할 필요가 있으면 그 기간 동안 보관합니다.</dd>
                            <dt>동의 거부</dt><dd>동의하지 않을 수 있으며, 이 경우 문의 접수가 제한됩니다.</dd>
                        </dl>
                        <a href="{{ route('privacy') }}">개인정보처리방침 전체 보기</a>
                    </div>

                    <button class="btn-primary jc-svc__submit" type="submit">{{ $svcButton }}</button>
                    <p class="jc-svc__fine">첫 문의에는 비밀번호·API 키·고객 개인정보를 보내지 마세요.</p>
                </form>
            @endif
        </div>
    </div>
</section>

{{-- 접수 안내나 입력 오류가 있으면 폼 자리로 화면을 옮긴다(오류로 되돌아올 때는 주소에 #svc-contact 가 없다) --}}
@if ($svcSent || $errors->any())
    <script>
        (function () {
            var target = document.getElementById('svc-done') || document.getElementById('svc-form-error') || document.getElementById('svc-contact');
            if (!target) { return; }
            var go = function () { target.scrollIntoView({ block: 'center' }); if (target.focus) { try { target.focus({ preventScroll: true }); } catch (e) {} } };
            if (document.readyState === 'complete') { go(); } else { window.addEventListener('load', go); }
        })();
    </script>
@endif
