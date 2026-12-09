{{--
    SEO·GEO 무료 진단 띠 (2026-12-09 제스토 지시: 「SEO GEO 무료 진단 버튼 만들고 누르면 docseo 사이트로」)
    - 버튼은 닥터SEO(https://docseo.co.kr/) 첫 화면으로 새 창 이동한다. 그 화면에 홈페이지 주소·이메일을 넣는 무료 진단 칸이 있다(12/9 확인).
    - 닥터SEO 는 (주)제이커브인터렉티브가 운영한다(SEO 허브의 닥터SEO 구역과 같은 설명).
    - 스타일은 빌드 없는 정적 파일 public/css/jc-svc.css.
    인자: lead(설명 한 문단, 선택)
--}}
@php
    $freeLead = $lead ?? '홈페이지 주소와 이메일만 넣으면 닥터SEO가 지금 사이트 상태를 무료로 진단합니다. 상담을 신청하기 전에 우리 사이트가 어디쯤 와 있는지부터 확인해 보세요.';
@endphp
<link rel="stylesheet" href="{{ asset('css/jc-svc.css') }}?v={{ @filemtime(public_path('css/jc-svc.css')) }}">
<section class="jc-free" id="free-check" aria-labelledby="free-check-title">
    <div class="jc-free__in">
        <svg class="jc-free__art" viewBox="0 0 200 150" aria-hidden="true" focusable="false">
            <ellipse cx="100" cy="138" rx="78" ry="7" fill="#DDE3FF"/>
            <rect x="18" y="16" width="128" height="104" rx="10" fill="#fff" stroke="#1A1C20" stroke-width="3"/>
            <path d="M18 28a12 12 0 0 1 12-12h104a12 12 0 0 1 12 12v10H18Z" fill="#1A1C20"/>
            <g fill="#fff"><circle cx="31" cy="27" r="3"/><circle cx="42" cy="27" r="3"/><circle cx="53" cy="27" r="3"/></g>
            <rect x="30" y="50" width="104" height="18" rx="9" fill="#EEF1FF" stroke="#AEBBFF" stroke-width="2"/>
            <rect x="40" y="56" width="52" height="6" rx="3" fill="#AEBBFF"/>
            <g fill="#DDE3FF"><rect x="30" y="80" width="70" height="7" rx="3.5"/><rect x="30" y="94" width="92" height="7" rx="3.5"/></g>
            <rect x="112" y="58" width="72" height="84" rx="9" fill="#fff" stroke="#1A1C20" stroke-width="3"/>
            <rect x="124" y="70" width="34" height="7" rx="3.5" fill="#AEBBFF"/>
            <g><circle cx="130" cy="94" r="6.5" fill="#1E3AFF"/><path d="M127 94l2.4 2.4 3.8-4.4" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><rect x="142" y="91" width="32" height="6" rx="3" fill="#DDE3FF"/></g>
            <g><circle cx="130" cy="111" r="6.5" fill="#1E3AFF"/><path d="M127 111l2.4 2.4 3.8-4.4" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><rect x="142" y="108" width="24" height="6" rx="3" fill="#DDE3FF"/></g>
            <g><circle cx="130" cy="128" r="6.5" fill="#fff" stroke="#D4200F" stroke-width="2"/><path d="M130 124.5v4" stroke="#D4200F" stroke-width="2" stroke-linecap="round"/><circle cx="130" cy="131" r="1" fill="#D4200F"/><rect x="142" y="125" width="28" height="6" rx="3" fill="#DDE3FF"/></g>
        </svg>
        <div class="jc-free__copy">
            <span class="jc-free__eyebrow">Free Check</span>
            <h2 id="free-check-title">내 사이트, SEO·GEO 상태부터 무료로 확인하세요</h2>
            <p>{{ $freeLead }}</p>
        </div>
        <div class="jc-free__act">
            <a class="jc-free__btn" href="https://docseo.co.kr/" target="_blank" rel="noopener">SEO·GEO 무료 진단 <span aria-hidden="true">↗</span></a>
            <small>닥터SEO(docseo.co.kr)가 새 창으로 열립니다. 닥터SEO는 (주)제이커브인터렉티브가 운영합니다.</small>
            <a class="jc-free__sub" href="{{ route('seo.check') }}">이 사이트에서 바로 보는 자가진단 도구 →</a>
        </div>
    </div>
</section>
