{{-- 11/06 히어로 일러스트 (ncloud 배치 참고: 왼쪽 글 · 오른쪽 큰 그림). 직접 그린 평면 SVG, 그라데이션 없음. 색은 사이트 파랑 계열 + 먹색 + 상승 빨강.
     사용: <figure class="jc-nc-hero">@include('partials.jc.nc.hero', ['name' => 'performance'])</figure> --}}
@php($name = $name ?? 'services')
<svg class="jc-nc-hero__svg" viewBox="0 0 560 440" role="img" aria-hidden="true" focusable="false">
    {{-- 바탕 덩어리 --}}
    <path d="M70 120C96 52 190 24 282 34c96 10 190 40 222 118 30 74-6 160-70 210-66 52-170 62-262 40C82 380 26 318 30 248c3-48 22-86 40-128Z" fill="#EEF1FF"/>
    <ellipse cx="280" cy="402" rx="190" ry="14" fill="#DDE3FF"/>
    @switch($name)
    @case('performance')
        {{-- 모니터 + 막대 + 오르는 선 + 매체 칸 3개에서 예산이 흘러 들어감 --}}
        <rect x="150" y="76" width="300" height="214" rx="14" fill="#1A1C20"/>
        <rect x="162" y="88" width="276" height="178" rx="6" fill="#fff"/>
        <rect x="176" y="102" width="90" height="10" rx="5" fill="#DDE3FF"/>
        <rect x="176" y="120" width="56" height="8" rx="4" fill="#AEBBFF"/>
        <path d="M184 246v-30M226 246v-52M268 246v-40M310 246v-72M352 246v-60M394 246v-102" stroke="#DDE3FF" stroke-width="22" stroke-linecap="round"/>
        <path d="M184 246v-12M226 246v-30M268 246v-22M310 246v-46M352 246v-38M394 246v-78" stroke="#1E3AFF" stroke-width="22" stroke-linecap="round"/>
        <path d="M184 206l42-24 42 12 42-40 42 10 42-52" fill="none" stroke="#D4200F" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="394" cy="112" r="8" fill="#D4200F"/><circle cx="394" cy="112" r="3.5" fill="#fff"/>
        <rect x="270" y="290" width="60" height="34" fill="#1A1C20"/><rect x="226" y="322" width="148" height="12" rx="6" fill="#1A1C20"/>
        <g>
            <rect x="52" y="120" width="76" height="52" rx="10" fill="#fff" stroke="#AEBBFF" stroke-width="2"/><circle cx="74" cy="146" r="11" fill="#1E3AFF"/><rect x="92" y="138" width="26" height="6" rx="3" fill="#AEBBFF"/><rect x="92" y="150" width="18" height="6" rx="3" fill="#DDE3FF"/>
            <rect x="40" y="192" width="76" height="52" rx="10" fill="#fff" stroke="#AEBBFF" stroke-width="2"/><rect x="52" y="206" width="22" height="22" rx="6" fill="#5B73FF"/><rect x="82" y="210" width="24" height="6" rx="3" fill="#AEBBFF"/><rect x="82" y="222" width="16" height="6" rx="3" fill="#DDE3FF"/>
            <rect x="56" y="264" width="76" height="52" rx="10" fill="#fff" stroke="#AEBBFF" stroke-width="2"/><path d="M70 278l18 12-18 12Z" fill="#1A1C20"/><rect x="98" y="282" width="24" height="6" rx="3" fill="#AEBBFF"/><rect x="98" y="294" width="16" height="6" rx="3" fill="#DDE3FF"/>
            <path d="M128 146c14 0 14 34 22 40M116 218h34M132 290c12 0 12-40 18-46" fill="none" stroke="#5B73FF" stroke-width="2.5" stroke-dasharray="5 6"/>
        </g>
        {{-- 사람: 가리키는 손 --}}
        <g>
            <circle cx="488" cy="244" r="15" fill="#1A1C20"/>
            <path d="M470 270c0-10 8-16 18-16s18 6 18 16v62h-36Z" fill="#1E3AFF"/>
            <path d="M474 280l-30-38" stroke="#1E3AFF" stroke-width="10" stroke-linecap="round"/>
            <path d="M474 332v54M500 332v54" stroke="#1A1C20" stroke-width="10" stroke-linecap="round"/>
        </g>
        <g><circle cx="470" cy="70" r="26" fill="#1E3AFF"/><path d="M458 76l10-12 10 8 10-14" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/></g>
        @break

    @case('cpa')
        {{-- 깔때기: 여러 행동이 들어와 승인된 것만 정산서로 --}}
        <g fill="#fff" stroke="#AEBBFF" stroke-width="2">
            <rect x="86" y="62" width="80" height="40" rx="20"/><rect x="186" y="46" width="80" height="40" rx="20"/><rect x="290" y="46" width="80" height="40" rx="20"/><rect x="392" y="62" width="80" height="40" rx="20"/>
        </g>
        <g fill="#5B73FF"><circle cx="106" cy="82" r="9"/><circle cx="206" cy="66" r="9"/><circle cx="310" cy="66" r="9"/><circle cx="412" cy="82" r="9"/></g>
        <g fill="#DDE3FF"><rect x="122" y="77" width="32" height="10" rx="5"/><rect x="222" y="61" width="32" height="10" rx="5"/><rect x="326" y="61" width="32" height="10" rx="5"/><rect x="428" y="77" width="32" height="10" rx="5"/></g>
        <path d="M120 128h320l-104 116v58l-52 26v-84Z" fill="#1E3AFF"/>
        <path d="M120 128h320l-18 20H138Z" fill="#5B73FF"/>
        <path d="M180 160h200" stroke="#fff" stroke-opacity=".35" stroke-width="3"/><path d="M216 196h128" stroke="#fff" stroke-opacity=".35" stroke-width="3"/>
        {{-- 걸러진 것 --}}
        <g><circle cx="96" cy="200" r="16" fill="#fff" stroke="#D5D7DC" stroke-width="2"/><path d="M89 193l14 14M103 193l-14 14" stroke="#9AA0AA" stroke-width="3" stroke-linecap="round"/></g>
        <g><circle cx="468" cy="214" r="16" fill="#fff" stroke="#D5D7DC" stroke-width="2"/><path d="M461 207l14 14M475 207l-14 14" stroke="#9AA0AA" stroke-width="3" stroke-linecap="round"/></g>
        {{-- 정산서 --}}
        <rect x="214" y="306" width="132" height="84" rx="10" fill="#fff" stroke="#1A1C20" stroke-width="3"/>
        <circle cx="240" cy="332" r="12" fill="#1E3AFF"/><path d="M234 332l5 5 8-9" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="260" y="326" width="70" height="8" rx="4" fill="#AEBBFF"/>
        <rect x="230" y="352" width="100" height="7" rx="3.5" fill="#DDE3FF"/><rect x="230" y="368" width="64" height="7" rx="3.5" fill="#DDE3FF"/>
        <g><circle cx="376" cy="350" r="20" fill="#1A1C20"/><circle cx="376" cy="350" r="12" fill="none" stroke="#fff" stroke-width="2.5"/><circle cx="398" cy="372" r="16" fill="#1E3AFF"/><circle cx="398" cy="372" r="9" fill="none" stroke="#fff" stroke-width="2.5"/></g>
        @break

    @case('reward')
        {{-- 광고주 → 폰 미션 → 보상 → 매체 수익 --}}
        <rect x="200" y="58" width="164" height="300" rx="26" fill="#1A1C20"/>
        <rect x="212" y="78" width="140" height="262" rx="14" fill="#fff"/>
        <rect x="256" y="66" width="52" height="6" rx="3" fill="#3A3D44"/>
        <rect x="226" y="94" width="72" height="10" rx="5" fill="#1A1C20"/>
        <g>
            <rect x="224" y="118" width="116" height="48" rx="10" fill="#EEF1FF"/><rect x="234" y="128" width="28" height="28" rx="8" fill="#1E3AFF"/><rect x="270" y="132" width="52" height="7" rx="3.5" fill="#AEBBFF"/><rect x="270" y="145" width="34" height="7" rx="3.5" fill="#DDE3FF"/>
            <rect x="224" y="174" width="116" height="48" rx="10" fill="#EEF1FF"/><rect x="234" y="184" width="28" height="28" rx="8" fill="#5B73FF"/><rect x="270" y="188" width="52" height="7" rx="3.5" fill="#AEBBFF"/><rect x="270" y="201" width="34" height="7" rx="3.5" fill="#DDE3FF"/>
            <rect x="224" y="230" width="116" height="48" rx="10" fill="#1E3AFF"/><rect x="234" y="240" width="28" height="28" rx="8" fill="#fff"/><path d="M241 254l5 5 9-10" fill="none" stroke="#1E3AFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="270" y="244" width="52" height="7" rx="3.5" fill="#fff"/><rect x="270" y="257" width="34" height="7" rx="3.5" fill="#AEBBFF"/>
            <rect x="224" y="292" width="116" height="34" rx="8" fill="#1A1C20"/><rect x="258" y="305" width="48" height="8" rx="4" fill="#fff"/>
        </g>
        {{-- 광고주 건물 --}}
        <g><rect x="52" y="168" width="96" height="136" rx="6" fill="#fff" stroke="#AEBBFF" stroke-width="2"/><rect x="52" y="168" width="96" height="22" rx="6" fill="#1E3AFF"/>
            <g fill="#DDE3FF"><rect x="68" y="204" width="20" height="18" rx="3"/><rect x="112" y="204" width="20" height="18" rx="3"/><rect x="68" y="236" width="20" height="18" rx="3"/><rect x="112" y="236" width="20" height="18" rx="3"/></g><rect x="88" y="270" width="24" height="34" rx="3" fill="#1A1C20"/></g>
        <path d="M152 216c22 0 26-30 44-30" fill="none" stroke="#5B73FF" stroke-width="3" stroke-dasharray="6 7" stroke-linecap="round"/><path d="M190 180l10 6-10 8" fill="none" stroke="#5B73FF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        {{-- 선물 상자 + 동전 --}}
        <g><rect x="400" y="190" width="96" height="74" rx="8" fill="#1E3AFF"/><rect x="392" y="172" width="112" height="28" rx="6" fill="#5B73FF"/><rect x="440" y="172" width="16" height="92" fill="#fff"/><path d="M448 172c-14-24-40-16-30 0M448 172c14-24 40-16 30 0" fill="none" stroke="#1A1C20" stroke-width="4" stroke-linecap="round"/></g>
        <g><circle cx="430" cy="316" r="22" fill="#1A1C20"/><circle cx="430" cy="316" r="13" fill="none" stroke="#fff" stroke-width="3"/><circle cx="472" cy="334" r="18" fill="#D4200F"/><circle cx="472" cy="334" r="10" fill="none" stroke="#fff" stroke-width="2.5"/></g>
        <path d="M368 150c26 0 30 12 36 20" fill="none" stroke="#5B73FF" stroke-width="3" stroke-dasharray="6 7" stroke-linecap="round"/>
        @break

    @case('seo')
        {{-- 브라우저 검색 결과 + 돋보기 + AI 답변 말풍선 --}}
        <rect x="70" y="70" width="350" height="270" rx="14" fill="#fff" stroke="#1A1C20" stroke-width="3"/>
        <path d="M70 84a14 14 0 0 1 14-14h322a14 14 0 0 1 14 14v18H70Z" fill="#1A1C20"/>
        <g fill="#fff"><circle cx="90" cy="87" r="4.5"/><circle cx="106" cy="87" r="4.5"/><circle cx="122" cy="87" r="4.5"/></g>
        <rect x="94" y="120" width="300" height="34" rx="17" fill="#EEF1FF" stroke="#AEBBFF" stroke-width="2"/>
        <circle cx="114" cy="137" r="7" fill="none" stroke="#1E3AFF" stroke-width="3"/><path d="M119 142l5 5" stroke="#1E3AFF" stroke-width="3" stroke-linecap="round"/>
        <rect x="132" y="132" width="120" height="10" rx="5" fill="#AEBBFF"/>
        <rect x="88" y="170" width="314" height="62" rx="10" fill="#1E3AFF"/>
        <rect x="104" y="184" width="26" height="8" rx="4" fill="#fff" fill-opacity=".6"/><rect x="104" y="198" width="168" height="10" rx="5" fill="#fff"/><rect x="104" y="214" width="120" height="7" rx="3.5" fill="#AEBBFF"/>
        <g><circle cx="370" cy="200" r="14" fill="#fff"/><path d="M370 207v-14M364 199l6-6 6 6" fill="none" stroke="#D4200F" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></g>
        <g fill="#DDE3FF"><rect x="104" y="248" width="150" height="10" rx="5"/><rect x="104" y="264" width="220" height="7" rx="3.5"/><rect x="104" y="290" width="130" height="10" rx="5"/><rect x="104" y="306" width="200" height="7" rx="3.5"/></g>
        {{-- 돋보기 --}}
        <g><circle cx="448" cy="296" r="44" fill="#fff" stroke="#1A1C20" stroke-width="10"/><circle cx="448" cy="296" r="28" fill="#DDE3FF"/><path d="M480 330l34 36" stroke="#1A1C20" stroke-width="16" stroke-linecap="round"/><path d="M436 282a18 18 0 0 1 18-6" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round"/></g>
        {{-- AI 답변 말풍선 --}}
        <g><path d="M404 38h112a14 14 0 0 1 14 14v52a14 14 0 0 1-14 14h-70l-20 18v-18h-22a14 14 0 0 1-14-14V52a14 14 0 0 1 14-14Z" fill="#1A1C20"/>
            <path d="M420 60l6 12 12 6-12 6-6 12-6-12-12-6 12-6Z" fill="#fff"/><rect x="446" y="62" width="64" height="8" rx="4" fill="#AEBBFF"/><rect x="446" y="78" width="46" height="8" rx="4" fill="#5B73FF"/></g>
        @break

    @case('solutions')
        {{-- 직접 만든 도구들: 순위 대시보드 · 상품 진열 · CRM 폰 · 헤드셋 --}}
        <rect x="64" y="66" width="270" height="182" rx="12" fill="#fff" stroke="#1A1C20" stroke-width="3"/>
        <path d="M64 78a12 12 0 0 1 12-12h246a12 12 0 0 1 12 12v14H64Z" fill="#1A1C20"/>
        <g><rect x="82" y="108" width="74" height="122" rx="8" fill="#EEF1FF"/><g fill="#AEBBFF"><rect x="92" y="122" width="54" height="8" rx="4"/><rect x="92" y="140" width="40" height="8" rx="4"/><rect x="92" y="158" width="48" height="8" rx="4"/></g><rect x="92" y="196" width="54" height="22" rx="6" fill="#1E3AFF"/></g>
        <g><rect x="170" y="108" width="146" height="54" rx="8" fill="#1E3AFF"/><path d="M182 148l24-14 22 6 24-20 22 4 30-16" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/></g>
        <g><rect x="170" y="174" width="68" height="56" rx="8" fill="#EEF1FF"/><text x="184" y="214" font-family="Archivo, sans-serif" font-weight="800" font-size="26" fill="#1A1C20">1</text><path d="M210 206l8-12 8 12Z" fill="#D4200F"/></g>
        <g><rect x="248" y="174" width="68" height="56" rx="8" fill="#EEF1FF"/><rect x="260" y="188" width="44" height="7" rx="3.5" fill="#AEBBFF"/><rect x="260" y="202" width="30" height="7" rx="3.5" fill="#DDE3FF"/><rect x="260" y="216" width="38" height="7" rx="3.5" fill="#DDE3FF"/></g>
        {{-- 상품 진열 칸 --}}
        <g><rect x="96" y="272" width="196" height="96" rx="12" fill="#1A1C20"/>
            <g><rect x="112" y="288" width="48" height="64" rx="6" fill="#fff"/><rect x="120" y="296" width="32" height="26" rx="4" fill="#5B73FF"/><rect x="120" y="330" width="26" height="6" rx="3" fill="#AEBBFF"/></g>
            <g><rect x="170" y="288" width="48" height="64" rx="6" fill="#fff"/><rect x="178" y="296" width="32" height="26" rx="4" fill="#1E3AFF"/><rect x="178" y="330" width="26" height="6" rx="3" fill="#AEBBFF"/></g>
            <g><rect x="228" y="288" width="48" height="64" rx="6" fill="#fff"/><rect x="236" y="296" width="32" height="26" rx="4" fill="#AEBBFF"/><rect x="236" y="330" width="26" height="6" rx="3" fill="#AEBBFF"/></g></g>
        {{-- CRM 폰 --}}
        <g><rect x="360" y="110" width="118" height="226" rx="20" fill="#1A1C20"/><rect x="370" y="126" width="98" height="196" rx="10" fill="#fff"/>
            <g><circle cx="388" cy="150" r="10" fill="#5B73FF"/><rect x="404" y="144" width="48" height="7" rx="3.5" fill="#AEBBFF"/><rect x="404" y="155" width="30" height="6" rx="3" fill="#DDE3FF"/></g>
            <g><circle cx="388" cy="186" r="10" fill="#1E3AFF"/><rect x="404" y="180" width="48" height="7" rx="3.5" fill="#AEBBFF"/><rect x="404" y="191" width="30" height="6" rx="3" fill="#DDE3FF"/></g>
            <g><circle cx="388" cy="222" r="10" fill="#AEBBFF"/><rect x="404" y="216" width="48" height="7" rx="3.5" fill="#AEBBFF"/><rect x="404" y="227" width="30" height="6" rx="3" fill="#DDE3FF"/></g>
            <rect x="380" y="282" width="78" height="26" rx="8" fill="#1E3AFF"/></g>
        {{-- 헤드셋 --}}
        <g><path d="M440 380a40 40 0 0 1 80 0" fill="none" stroke="#1A1C20" stroke-width="9" stroke-linecap="round" transform="translate(-6 -30)"/><rect x="424" y="340" width="20" height="34" rx="8" fill="#1E3AFF"/><rect x="510" y="340" width="20" height="34" rx="8" fill="#1E3AFF"/><path d="M434 374c0 16 14 22 32 22" fill="none" stroke="#1A1C20" stroke-width="4" stroke-linecap="round"/><circle cx="470" cy="396" r="6" fill="#1A1C20"/></g>
        @break

    {{-- ── SEO 묶음 하위 페이지 일러스트 (2026-12-09). 같은 팔레트·같은 그리기 방식, 글자 없음 ── --}}
    @case('seo-naver')
        {{-- 네이버 첫 화면: 검색창 아래 종류가 다른 결과 칸(AI 답·플레이스·블로그·웹사이트) + 검색어별 기록지 --}}
        <rect x="76" y="52" width="320" height="334" rx="16" fill="#fff" stroke="#1A1C20" stroke-width="3"/>
        <rect x="94" y="70" width="284" height="34" rx="17" fill="#EEF1FF" stroke="#AEBBFF" stroke-width="2"/>
        <circle cx="114" cy="87" r="7" fill="none" stroke="#1E3AFF" stroke-width="3"/><path d="M119 92l5 5" stroke="#1E3AFF" stroke-width="3" stroke-linecap="round"/>
        <rect x="132" y="82" width="110" height="10" rx="5" fill="#AEBBFF"/>
        <rect x="94" y="118" width="284" height="56" rx="10" fill="#1A1C20"/>
        <path d="M116 132l4 10 10 4-10 4-4 10-4-10-10-4 10-4Z" fill="#fff"/>
        <rect x="140" y="134" width="150" height="8" rx="4" fill="#fff"/><rect x="140" y="150" width="104" height="7" rx="3.5" fill="#AEBBFF"/>
        <rect x="94" y="186" width="136" height="88" rx="10" fill="#EEF1FF" stroke="#AEBBFF" stroke-width="2"/>
        <path d="M104 252l34-22 28 14 36-30 20 14" fill="none" stroke="#AEBBFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M162 198c-10 0-17 7-17 16 0 13 17 27 17 27s17-14 17-27c0-9-7-16-17-16Z" fill="#1E3AFF"/><circle cx="162" cy="214" r="6" fill="#fff"/>
        <rect x="242" y="186" width="136" height="88" rx="10" fill="#fff" stroke="#AEBBFF" stroke-width="2"/>
        <rect x="254" y="198" width="40" height="40" rx="6" fill="#DDE3FF"/><rect x="304" y="200" width="62" height="8" rx="4" fill="#AEBBFF"/><rect x="304" y="216" width="46" height="7" rx="3.5" fill="#DDE3FF"/><rect x="254" y="250" width="112" height="7" rx="3.5" fill="#DDE3FF"/>
        <rect x="94" y="286" width="284" height="58" rx="10" fill="#1E3AFF"/>
        <rect x="110" y="299" width="26" height="8" rx="4" fill="#fff" fill-opacity=".6"/><rect x="110" y="313" width="160" height="10" rx="5" fill="#fff"/><rect x="110" y="329" width="112" height="7" rx="3.5" fill="#AEBBFF"/>
        <g><circle cx="348" cy="315" r="14" fill="#fff"/><path d="M341 315l5 5 9-10" fill="none" stroke="#1E3AFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></g>
        <g fill="#DDE3FF"><rect x="94" y="358" width="150" height="8" rx="4"/><rect x="254" y="358" width="80" height="8" rx="4"/></g>
        <path d="M396 220h24" fill="none" stroke="#5B73FF" stroke-width="2.5" stroke-dasharray="5 6"/>
        <g><rect x="420" y="150" width="104" height="140" rx="10" fill="#fff" stroke="#1A1C20" stroke-width="3"/><rect x="448" y="138" width="48" height="22" rx="8" fill="#1A1C20"/>
            <g fill="#1E3AFF"><circle cx="440" cy="186" r="6"/><circle cx="440" cy="214" r="6"/></g>
            <g fill="#fff" stroke="#AEBBFF" stroke-width="2"><circle cx="440" cy="242" r="6"/><circle cx="440" cy="268" r="6"/></g>
            <g fill="#DDE3FF"><rect x="454" y="182" width="56" height="8" rx="4"/><rect x="454" y="210" width="44" height="8" rx="4"/><rect x="454" y="238" width="52" height="8" rx="4"/><rect x="454" y="264" width="36" height="8" rx="4"/></g></g>
        <g><circle cx="472" cy="84" r="26" fill="#1E3AFF"/><circle cx="469" cy="81" r="9" fill="none" stroke="#fff" stroke-width="3.5"/><path d="M476 88l7 7" stroke="#fff" stroke-width="3.5" stroke-linecap="round"/></g>
        @break

    @case('seo-technical')
        {{-- 모니터 속 주소별 상태 줄(막힌 줄 하나) + 수집 로봇 + 톱니 --}}
        <rect x="128" y="64" width="320" height="226" rx="14" fill="#1A1C20"/>
        <rect x="140" y="76" width="296" height="190" rx="6" fill="#fff"/>
        <rect x="156" y="90" width="92" height="10" rx="5" fill="#DDE3FF"/>
        <g fill="#1E3AFF"><circle cx="168" cy="128" r="11"/><circle cx="168" cy="166" r="11"/><circle cx="168" cy="243" r="11"/></g>
        <g fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M162 128l4.5 4.5 7.5-9"/><path d="M162 166l4.5 4.5 7.5-9"/><path d="M162 243l4.5 4.5 7.5-9"/></g>
        <g fill="#AEBBFF"><rect x="190" y="123" width="140" height="10" rx="5"/><rect x="190" y="161" width="112" height="10" rx="5"/><rect x="190" y="238" width="96" height="10" rx="5"/></g>
        <g fill="#EEF1FF"><rect x="356" y="118" width="64" height="20" rx="10"/><rect x="356" y="156" width="64" height="20" rx="10"/><rect x="356" y="233" width="64" height="20" rx="10"/></g>
        <rect x="150" y="188" width="276" height="34" rx="8" fill="#fff" stroke="#D4200F" stroke-width="2"/>
        <circle cx="168" cy="205" r="11" fill="#D4200F"/><path d="M163 200l10 10M173 200l-10 10" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
        <rect x="190" y="200" width="128" height="10" rx="5" fill="#DDE3FF"/><rect x="356" y="195" width="64" height="20" rx="10" fill="none" stroke="#D4200F" stroke-width="2"/>
        <rect x="258" y="290" width="60" height="34" fill="#1A1C20"/><rect x="214" y="322" width="148" height="12" rx="6" fill="#1A1C20"/>
        <path d="M118 288c6-20 2-46 10-68" fill="none" stroke="#5B73FF" stroke-width="2.5" stroke-dasharray="5 6"/>
        <g><path d="M82 264v-18" stroke="#1A1C20" stroke-width="4" stroke-linecap="round"/><circle cx="82" cy="242" r="6" fill="#D4200F"/>
            <rect x="44" y="264" width="76" height="62" rx="16" fill="#1E3AFF"/>
            <circle cx="68" cy="290" r="8" fill="#fff"/><circle cx="96" cy="290" r="8" fill="#fff"/><circle cx="70" cy="291" r="3.5" fill="#1A1C20"/><circle cx="98" cy="291" r="3.5" fill="#1A1C20"/>
            <rect x="66" y="308" width="32" height="6" rx="3" fill="#AEBBFF"/>
            <path d="M60 326v26M104 326v26" stroke="#1A1C20" stroke-width="8" stroke-linecap="round"/></g>
        <g><circle cx="476" cy="318" r="34" fill="none" stroke="#1A1C20" stroke-width="12" stroke-dasharray="13.35 13.35"/><circle cx="476" cy="318" r="27" fill="#1A1C20"/><circle cx="476" cy="318" r="10" fill="#fff"/></g>
        <g><circle cx="482" cy="96" r="26" fill="#1E3AFF"/><path d="M474 86l-10 10 10 10M490 86l10 10-10 10" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/></g>
        @break

    @case('seo-migration')
        {{-- 옛 사이트(왼쪽·점선) → 새 사이트(오른쪽): 주소마다 화살표 하나씩, 없어진 주소는 따로 표시 --}}
        <rect x="42" y="112" width="184" height="226" rx="14" fill="#fff" stroke="#9AA0AA" stroke-width="3" stroke-dasharray="8 7"/>
        <rect x="58" y="128" width="96" height="12" rx="6" fill="#D5D7DC"/>
        <g fill="#F2F3F5"><rect x="58" y="156" width="152" height="30" rx="8"/><rect x="58" y="198" width="152" height="30" rx="8"/><rect x="58" y="240" width="152" height="30" rx="8"/><rect x="58" y="282" width="152" height="30" rx="8"/></g>
        <g fill="#9AA0AA"><circle cx="74" cy="171" r="5.5"/><circle cx="74" cy="213" r="5.5"/><circle cx="74" cy="255" r="5.5"/><circle cx="74" cy="297" r="5.5"/></g>
        <g fill="#D5D7DC"><rect x="88" y="167" width="96" height="8" rx="4"/><rect x="88" y="209" width="74" height="8" rx="4"/><rect x="88" y="251" width="104" height="8" rx="4"/><rect x="88" y="293" width="66" height="8" rx="4"/></g>
        <rect x="334" y="84" width="190" height="246" rx="14" fill="#fff" stroke="#1A1C20" stroke-width="3"/>
        <path d="M334 98a14 14 0 0 1 14-14h162a14 14 0 0 1 14 14v18H334Z" fill="#1A1C20"/>
        <g fill="#fff"><circle cx="352" cy="100" r="4"/><circle cx="366" cy="100" r="4"/><circle cx="380" cy="100" r="4"/></g>
        <g fill="#EEF1FF" stroke="#AEBBFF" stroke-width="2"><rect x="350" y="134" width="158" height="32" rx="8"/><rect x="350" y="180" width="158" height="32" rx="8"/><rect x="350" y="226" width="158" height="32" rx="8"/></g>
        <g fill="#1E3AFF"><circle cx="368" cy="150" r="6"/><circle cx="368" cy="196" r="6"/><circle cx="368" cy="242" r="6"/></g>
        <g fill="#AEBBFF"><rect x="384" y="146" width="98" height="8" rx="4"/><rect x="384" y="192" width="76" height="8" rx="4"/><rect x="384" y="238" width="106" height="8" rx="4"/></g>
        <g fill="#DDE3FF"><rect x="350" y="276" width="120" height="8" rx="4"/><rect x="350" y="294" width="84" height="8" rx="4"/></g>
        <g fill="none" stroke="#1E3AFF" stroke-width="3.5" stroke-linecap="round"><path d="M214 171C264 171 286 150 336 150"/><path d="M214 213C264 213 286 196 336 196"/><path d="M214 255C264 255 286 242 336 242"/></g>
        <g fill="#1E3AFF"><path d="M348 150l-13-7v14Z"/><path d="M348 196l-13-7v14Z"/><path d="M348 242l-13-7v14Z"/></g>
        <path d="M214 297c24 0 36 16 50 32" fill="none" stroke="#9AA0AA" stroke-width="3" stroke-linecap="round" stroke-dasharray="5 6"/>
        <g><circle cx="280" cy="348" r="17" fill="#fff" stroke="#9AA0AA" stroke-width="2.5"/><path d="M273 341l14 14M287 341l-14 14" stroke="#9AA0AA" stroke-width="3" stroke-linecap="round"/></g>
        <g><circle cx="496" cy="352" r="24" fill="#1E3AFF"/><path d="M485 352l8 8 14-16" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></g>
        @break

    @case('seo-ai')
        {{-- AI 답변 창(브랜드가 언급된 줄·출처 칩) + 질문별 기록표 + 같은 조건으로 반복 측정하는 시계 --}}
        <rect x="60" y="60" width="300" height="262" rx="16" fill="#fff" stroke="#1A1C20" stroke-width="3"/>
        <rect x="186" y="78" width="156" height="34" rx="17" fill="#1A1C20"/><rect x="204" y="90" width="112" height="10" rx="5" fill="#fff" fill-opacity=".85"/>
        <path d="M90 134l5 12 12 5-12 5-5 12-5-12-12-5 12-5Z" fill="#1E3AFF"/>
        <rect x="116" y="138" width="216" height="10" rx="5" fill="#DDE3FF"/>
        <rect x="116" y="158" width="92" height="14" rx="7" fill="#1E3AFF"/><rect x="216" y="160" width="100" height="10" rx="5" fill="#DDE3FF"/>
        <rect x="116" y="182" width="170" height="10" rx="5" fill="#DDE3FF"/>
        <rect x="116" y="210" width="72" height="28" rx="14" fill="#1E3AFF"/><circle cx="132" cy="224" r="5" fill="#fff"/><rect x="142" y="220" width="34" height="8" rx="4" fill="#fff" fill-opacity=".8"/>
        <g fill="#fff" stroke="#AEBBFF" stroke-width="2"><rect x="196" y="210" width="64" height="28" rx="14"/><rect x="268" y="210" width="60" height="28" rx="14"/></g>
        <g fill="#AEBBFF"><circle cx="212" cy="224" r="5"/><circle cx="284" cy="224" r="5"/></g>
        <g fill="#DDE3FF"><rect x="222" y="220" width="26" height="8" rx="4"/><rect x="294" y="220" width="22" height="8" rx="4"/></g>
        <rect x="80" y="272" width="236" height="32" rx="16" fill="#EEF1FF" stroke="#AEBBFF" stroke-width="2"/><rect x="98" y="284" width="90" height="8" rx="4" fill="#AEBBFF"/>
        <g><rect x="336" y="196" width="186" height="178" rx="12" fill="#fff" stroke="#1A1C20" stroke-width="3"/>
            <path d="M336 208a12 12 0 0 1 12-12h162a12 12 0 0 1 12 12v20H336Z" fill="#1A1C20"/><rect x="352" y="208" width="60" height="8" rx="4" fill="#fff" fill-opacity=".8"/>
            <path d="M348 265h162M348 295h162M348 325h162" stroke="#E6E7EA" stroke-width="1.5"/>
            <g fill="#DDE3FF"><rect x="352" y="246" width="84" height="8" rx="4"/><rect x="352" y="276" width="66" height="8" rx="4"/><rect x="352" y="306" width="92" height="8" rx="4"/><rect x="352" y="336" width="58" height="8" rx="4"/></g>
            <g fill="#1E3AFF"><circle cx="470" cy="250" r="8"/><circle cx="496" cy="250" r="8"/><circle cx="470" cy="280" r="8"/><circle cx="470" cy="340" r="8"/></g>
            <g fill="#fff" stroke="#AEBBFF" stroke-width="2"><circle cx="496" cy="280" r="8"/><circle cx="470" cy="310" r="8"/><circle cx="496" cy="310" r="8"/></g>
            <circle cx="496" cy="340" r="8" fill="#fff" stroke="#D4200F" stroke-width="2"/></g>
        <g><circle cx="456" cy="108" r="40" fill="#1E3AFF"/><circle cx="456" cy="108" r="26" fill="#fff"/><path d="M456 92v17l11 8" fill="none" stroke="#1A1C20" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/></g>
        @break

    @case('seo-brand')
        {{-- 가운데 브랜드에서 여섯 채널로: 검색·AI 답변·지도·쇼핑·동영상·후기. 한 곳은 정보가 어긋나 있음 --}}
        <g fill="none" stroke="#5B73FF" stroke-width="2.5" stroke-dasharray="5 6"><path d="M280 216L116 112M280 216V72M280 216L444 112M280 216L460 308M280 216V356M280 216L100 308"/></g>
        <circle cx="280" cy="216" r="64" fill="#1E3AFF"/>
        <path d="M244 202l9-24h54l9 24Z" fill="#fff" fill-opacity=".75"/><rect x="250" y="202" width="60" height="42" rx="3" fill="#fff"/><rect x="272" y="220" width="16" height="24" fill="#1E3AFF"/><rect x="256" y="212" width="10" height="10" fill="#AEBBFF"/><rect x="294" y="212" width="10" height="10" fill="#AEBBFF"/>
        <g fill="#fff" stroke="#1A1C20" stroke-width="3"><circle cx="116" cy="112" r="36"/><circle cx="280" cy="72" r="36"/><circle cx="444" cy="112" r="36"/><circle cx="460" cy="308" r="36"/><circle cx="280" cy="356" r="36"/><circle cx="100" cy="308" r="36"/></g>
        <circle cx="112" cy="108" r="11" fill="none" stroke="#1E3AFF" stroke-width="4.5"/><path d="M121 117l9 9" stroke="#1E3AFF" stroke-width="4.5" stroke-linecap="round"/>
        <path d="M280 52l6 14 14 6-14 6-6 14-6-14-14-6 14-6Z" fill="#1A1C20"/>
        <path d="M444 92c-10 0-17 7-17 16 0 12 17 26 17 26s17-14 17-26c0-9-7-16-17-16Z" fill="#1E3AFF"/><circle cx="444" cy="108" r="6" fill="#fff"/>
        <path d="M444 300h32l3 26h-38Z" fill="#1A1C20"/><path d="M452 300v-5a8 8 0 0 1 16 0v5" fill="none" stroke="#1A1C20" stroke-width="3.5"/>
        <rect x="262" y="343" width="36" height="26" rx="7" fill="#1A1C20"/><path d="M275 349l12 7-12 7Z" fill="#fff"/>
        <path d="M100 290l5.5 11 12 1.8-8.7 8.5 2 12-10.8-5.6-10.8 5.6 2-12-8.7-8.5 12-1.8Z" fill="#5B73FF"/>
        <g><circle cx="144" cy="86" r="12" fill="#1E3AFF"/><path d="M138.5 86l4 4 7-8" fill="none" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></g>
        <g><circle cx="488" cy="282" r="12" fill="#1E3AFF"/><path d="M482.5 282l4 4 7-8" fill="none" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></g>
        <g><circle cx="472" cy="86" r="12" fill="#D4200F"/><path d="M472 79.5v8" stroke="#fff" stroke-width="3" stroke-linecap="round"/><circle cx="472" cy="92.5" r="1.9" fill="#fff"/></g>
        @break

    @case('aeo')
        {{-- 질문 말풍선 → 바로 아래 답 카드(핵심 답 한 줄 강조·근거 줄·출처 칩) --}}
        <path d="M92 58h214a16 16 0 0 1 16 16v44a16 16 0 0 1-16 16H150l-26 22v-22H92a16 16 0 0 1-16-16V74a16 16 0 0 1 16-16Z" fill="#1A1C20"/>
        <circle cx="106" cy="96" r="15" fill="#fff"/><path d="M100.5 91.5a5.5 5.5 0 1 1 8.5 4.6c-2 1.3-3 2.3-3 4.4" fill="none" stroke="#1A1C20" stroke-width="3" stroke-linecap="round"/><circle cx="106" cy="105.5" r="1.9" fill="#1A1C20"/>
        <rect x="134" y="84" width="150" height="10" rx="5" fill="#fff"/><rect x="134" y="102" width="96" height="8" rx="4" fill="#AEBBFF"/>
        <path d="M96 142v88c0 14 10 22 24 22h18" fill="none" stroke="#5B73FF" stroke-width="2.5" stroke-dasharray="5 6"/><path d="M150 252l-11-6.5v13Z" fill="#5B73FF"/>
        <rect x="150" y="170" width="330" height="200" rx="16" fill="#fff" stroke="#1A1C20" stroke-width="3"/>
        <rect x="166" y="186" width="298" height="50" rx="10" fill="#1E3AFF"/><rect x="182" y="199" width="34" height="8" rx="4" fill="#fff" fill-opacity=".6"/><rect x="182" y="215" width="200" height="10" rx="5" fill="#fff"/>
        <g fill="#DDE3FF"><rect x="166" y="252" width="270" height="9" rx="4.5"/><rect x="166" y="270" width="230" height="9" rx="4.5"/><rect x="166" y="288" width="252" height="9" rx="4.5"/></g>
        <g fill="#fff" stroke="#AEBBFF" stroke-width="2"><rect x="166" y="318" width="76" height="30" rx="15"/><rect x="252" y="318" width="76" height="30" rx="15"/></g>
        <g fill="#AEBBFF"><circle cx="182" cy="333" r="5"/><circle cx="268" cy="333" r="5"/></g>
        <g fill="#DDE3FF"><rect x="192" y="329" width="38" height="8" rx="4"/><rect x="278" y="329" width="38" height="8" rx="4"/></g>
        <rect x="364" y="318" width="100" height="30" rx="15" fill="#1A1C20"/><rect x="388" y="329" width="52" height="8" rx="4" fill="#fff"/>
        <g><circle cx="452" cy="104" r="34" fill="#1E3AFF"/><path d="M452 84l6 14 14 6-14 6-6 14-6-14-14-6 14-6Z" fill="#fff"/></g>
        @break

    @case('geo')
        {{-- 브랜드 정보 한 장(조직·인물·서비스·제품이 이어진 관계) → AI 가 읽고 답하는 말풍선 --}}
        <rect x="64" y="78" width="250" height="286" rx="16" fill="#fff" stroke="#1A1C20" stroke-width="3"/>
        <rect x="82" y="96" width="110" height="12" rx="6" fill="#1A1C20"/><rect x="82" y="116" width="70" height="8" rx="4" fill="#DDE3FF"/>
        <path d="M188 176L116 250M188 176L262 250M188 176V292M116 250L188 292M262 250L188 292" fill="none" stroke="#AEBBFF" stroke-width="3"/>
        <circle cx="188" cy="176" r="24" fill="#1E3AFF"/><rect x="179" y="165" width="18" height="22" rx="2" fill="#fff"/><g fill="#1E3AFF"><rect x="183" y="169" width="4" height="4"/><rect x="189" y="169" width="4" height="4"/><rect x="183" y="176" width="4" height="4"/><rect x="189" y="176" width="4" height="4"/></g>
        <circle cx="116" cy="250" r="19" fill="#1A1C20"/><circle cx="116" cy="244" r="5.5" fill="#fff"/><path d="M106 260c0-6 4.5-9.5 10-9.5s10 3.5 10 9.5Z" fill="#fff"/>
        <circle cx="262" cy="250" r="19" fill="#fff" stroke="#1E3AFF" stroke-width="3"/><rect x="254" y="242" width="16" height="16" rx="3" fill="#1E3AFF"/>
        <circle cx="188" cy="292" r="19" fill="#5B73FF"/><path d="M180 292l5.5 5.5 10-11.5" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
        <g fill="#DDE3FF"><rect x="82" y="328" width="150" height="8" rx="4"/><rect x="82" y="344" width="104" height="8" rx="4"/></g>
        <path d="M314 190c12 0 18-6 30-6" fill="none" stroke="#5B73FF" stroke-width="2.5" stroke-dasharray="5 6"/>
        <path d="M360 120h140a16 16 0 0 1 16 16v96a16 16 0 0 1-16 16h-84l-26 24v-24h-30a16 16 0 0 1-16-16v-96a16 16 0 0 1 16-16Z" fill="#1A1C20"/>
        <path d="M378 144l6 13 13 6-13 6-6 13-6-13-13-6 13-6Z" fill="#fff"/>
        <rect x="406" y="150" width="92" height="9" rx="4.5" fill="#fff"/><rect x="406" y="168" width="70" height="8" rx="4" fill="#AEBBFF"/>
        <rect x="362" y="196" width="136" height="9" rx="4.5" fill="#5B73FF"/>
        <rect x="362" y="216" width="64" height="20" rx="10" fill="#1E3AFF"/><rect x="434" y="216" width="56" height="20" rx="10" fill="none" stroke="#AEBBFF" stroke-width="2"/>
        <g><circle cx="462" cy="334" r="30" fill="#1E3AFF"/><path d="M448 334l10 10 18-20" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/></g>
        @break

    @default
        {{-- 서비스 전체: 가운데 성장 막대를 둘러싼 다섯 채널 칸이 한 흐름으로 이어짐 --}}
        <g fill="none" stroke="#AEBBFF" stroke-width="3" stroke-dasharray="6 8"><path d="M280 220L130 110M280 220L430 110M280 220L106 300M280 220L454 300M280 220V378"/></g>
        <rect x="200" y="140" width="160" height="160" rx="22" fill="#1E3AFF"/>
        <path d="M232 268v-26M262 268v-44M292 268v-36M322 268v-74" stroke="#fff" stroke-width="16" stroke-linecap="round"/>
        <path d="M230 206l30-20 30 10 32-34" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="322" cy="162" r="7" fill="#D4200F"/>
        {{-- 광고 --}}
        <g><rect x="76" y="70" width="108" height="76" rx="14" fill="#fff" stroke="#1A1C20" stroke-width="3"/><path d="M100 92v32l16-8V100Z" fill="#1E3AFF"/><path d="M116 100h22l18-10v52l-18-10h-22Z" fill="#5B73FF"/><path d="M164 104c6 6 6 14 0 20" fill="none" stroke="#1A1C20" stroke-width="3" stroke-linecap="round"/></g>
        {{-- 리드 --}}
        <g><rect x="376" y="70" width="108" height="76" rx="14" fill="#fff" stroke="#1A1C20" stroke-width="3"/><circle cx="414" cy="98" r="10" fill="#1E3AFF"/><path d="M398 128c0-10 7-16 16-16s16 6 16 16" fill="#1E3AFF"/><rect x="440" y="92" width="30" height="7" rx="3.5" fill="#AEBBFF"/><rect x="440" y="106" width="22" height="7" rx="3.5" fill="#DDE3FF"/><rect x="440" y="120" width="26" height="7" rx="3.5" fill="#DDE3FF"/></g>
        {{-- 리워드 --}}
        <g><rect x="52" y="262" width="108" height="76" rx="14" fill="#fff" stroke="#1A1C20" stroke-width="3"/><rect x="82" y="290" width="48" height="34" rx="5" fill="#1E3AFF"/><rect x="76" y="280" width="60" height="14" rx="4" fill="#5B73FF"/><rect x="102" y="280" width="8" height="44" fill="#fff"/></g>
        {{-- 검색 --}}
        <g><rect x="400" y="262" width="108" height="76" rx="14" fill="#fff" stroke="#1A1C20" stroke-width="3"/><circle cx="446" cy="296" r="16" fill="none" stroke="#1E3AFF" stroke-width="6"/><path d="M458 308l14 14" stroke="#1E3AFF" stroke-width="7" stroke-linecap="round"/></g>
        {{-- 웹사이트 --}}
        <g><rect x="226" y="330" width="108" height="62" rx="12" fill="#1A1C20"/><g fill="#fff"><circle cx="242" cy="344" r="3.5"/><circle cx="254" cy="344" r="3.5"/></g><rect x="238" y="356" width="84" height="26" rx="5" fill="#fff"/><rect x="246" y="364" width="40" height="7" rx="3.5" fill="#1E3AFF"/></g>
    @endswitch
</svg>
