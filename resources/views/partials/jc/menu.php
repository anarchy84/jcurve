<?php

/*
|--------------------------------------------------------------------------
| 사이트 메뉴 데이터 — 헤더·모바일 메뉴·푸터 공용 (한 곳에서만 고친다)
|--------------------------------------------------------------------------
| 구조 (대웅 확정 2026-10-27): 회사소개 · 마케팅 서비스▾ · 셀프마케팅(주문) · 운영 서비스▾ · 성과 · 인사이트
| - 커뮤니티는 메뉴에서 뺌(대웅 10/27). 페이지 자체는 남아 있음
| - 고객센터▾: 자주 묻는 질문(/support/faq) · 문의게시판(Codex 백엔드 대기) · 프로젝트 문의
| - 마케팅 서비스: 제이커브가 대행하는 서비스 (광고 / 검색 / 제작·지원)
| - 셀프마케팅: 이 사이트에서 바로 주문하는 페이지
| - 운영 서비스: 제이커브가 직접 운영하는 서비스 — 소개 페이지 + 실제 서비스 링크
| 사용: @php($jcMenu = require resource_path('views/partials/jc/menu.php'))
*/

// 문의게시판: Codex 백엔드(라우트 support.inquiries.index)가 붙기 전까지는 1:1 프로젝트 문의로 보낸다
$jcInquiryHref = \Illuminate\Support\Facades\Route::has('support.inquiries.index') ? route('support.inquiries.index') : route('contact');

$jcGoogleAdsHref = config('subpages.performance.items.google-ads')
    ? route('services.performance.sub', ['sub' => 'google-ads'])
    : route('services.show', ['slug' => 'performance-marketing']).'#performance-channels';

return [
    'marketing' => [
        // 묶음·항목 순서: 먼저 파는 상품(SEO·GEO·플레이스·쇼핑 → 리워드·오퍼월)이 앞 (2026-12-14 제코)
        '검색 마케팅' => [
            // SEO·GEO 하위 5쪽(2026-12-09 제스토 「홈페이지에 집중해서 진행해」 — SEO 묶음 서비스 확장). 헤더 메가메뉴·모바일 메뉴에 함께 나간다
            ['label' => 'SEO', 'icon' => 'seo', 'href' => route('services.show', ['slug' => 'seo']), 'children' => [
                ['label' => '네이버 SEO', 'href' => route('services.seo.naver')],
                ['label' => '구글 SEO', 'href' => route('services.seo.technical')],
                ['label' => 'SEO 마이그레이션', 'href' => route('services.seo.migration')],
            ]],
            ['label' => 'GEO', 'icon' => 'geo', 'href' => route('services.seo.geo'), 'children' => [
                ['label' => 'AI 검색 노출 모니터링', 'href' => route('services.seo.ai-visibility')],
                ['label' => '브랜드 검색 분석', 'href' => route('services.seo.brand-analysis')],
            ]],
            ['label' => '네이버 플레이스', 'icon' => 'place', 'href' => route('services.seo.sub', ['sub' => 'naver-place'])],
            ['label' => '네이버 쇼핑', 'icon' => 'shopping', 'href' => route('services.seo.sub', ['sub' => 'naver-shopping'])],
            ['label' => 'AEO', 'icon' => 'aeo', 'href' => route('services.seo.aeo')],
            ['label' => '쿠팡', 'icon' => 'coupang', 'href' => route('services.seo.sub', ['sub' => 'coupang'])],
            ['label' => '카카오 선물하기', 'icon' => 'gift', 'href' => route('services.seo.sub', ['sub' => 'kakao-gift'])],
            ['label' => '백링크', 'icon' => 'backlink', 'href' => route('services.seo.sub', ['sub' => 'backlinks'])],
        ],
        '광고 마케팅' => [
            ['label' => '리워드 네트워크', 'icon' => 'reward', 'href' => route('services.show', ['slug' => 'reward-network'])],
            // 오퍼월 — 제이커브가 앱에 직접 붙이고 운영(대표님 2026-11-16 JC-RELEASE-A). 헤더 메가메뉴·모바일·푸터에 함께 나간다
            ['label' => '오퍼월', 'icon' => 'apps', 'href' => route('services.show', ['slug' => 'offerwall'])],
            ['label' => '퍼포먼스 마케팅', 'icon' => 'performance', 'href' => route('services.show', ['slug' => 'performance-marketing']), 'children' => [
                ['label' => '구글애즈', 'href' => $jcGoogleAdsHref],
                ['label' => '네이버 GFA', 'href' => route('services.performance.sub', ['sub' => 'naver-gfa'])],
                ['label' => '페이스북·인스타그램', 'href' => route('services.performance.sub', ['sub' => 'facebook'])],
                ['label' => '유튜브', 'href' => route('services.performance.sub', ['sub' => 'youtube'])],
            ]],
            ['label' => 'CPA 마케팅', 'icon' => 'cpa', 'href' => route('services.show', ['slug' => 'cpa-marketing']), 'children' => [
                ['label' => '부동산 분양', 'href' => route('services.cpa.sub', ['sub' => 'real-estate'])],
                ['label' => '주식 DB', 'href' => route('services.cpa.sub', ['sub' => 'stock'])],
                ['label' => '보험디비', 'href' => route('services.cpa.sub', ['sub' => 'insurance'])],
                ['label' => '코인 DB', 'href' => route('services.cpa.sub', ['sub' => 'coin'])],
                ['label' => '퍼미션 콜 DB', 'href' => route('services.cpa.sub', ['sub' => 'permission-call'])],
            ]],
        ],
        '제작·지원' => [
            // 홈페이지 제작 랜딩(/lp/website) — 광고 랜딩을 사이트 안에서도 쓰게(제스토 2026-12-08). 헤더·모바일·푸터에 함께 나간다
            ['label' => '홈페이지 제작', 'icon' => 'layers', 'href' => route('lp.website')],
            ['label' => '워드프레스 제작·운영', 'icon' => 'wordpress', 'href' => route('services.show', ['slug' => 'wordpress'])],
            ['label' => '마케팅 지원사업', 'icon' => 'support', 'href' => route('services.marketing-support')],
        ],
    ],

    // children: 푸터에만 쓰는 하위 링크(헤더는 셀프마케팅 한 칸 그대로). 키워드 랜딩으로 가는 사이트 전체 내부 링크 — SEO-KW-02 (2026-11-04)
    'self' => ['label' => '셀프마케팅', 'icon' => 'self', 'href' => route('self-marketing'), 'children' => [
        ['label' => '플레이스 리워드', 'href' => route('self-marketing.place')],
        ['label' => '쇼핑 리워드', 'href' => route('self-marketing.shopping')],
    ]],

    // desc: 각 서비스 기존 소개 페이지 문구에서 가져온 한 줄
    'operations' => [
        ['label' => '랭크프리', 'icon' => 'rankfree', 'desc' => '네이버 순위·시장 데이터', 'href' => route('solutions.rankfree')],
        ['label' => '부스팅샵', 'icon' => 'boostingshop', 'desc' => '셀프 마케팅 상품', 'href' => route('solutions.boostingshop')],
        ['label' => '쇼피트렌드', 'icon' => 'shopitrend', 'desc' => '쇼피트렌드 마케팅 플랫폼', 'href' => route('solutions.shopitrend')],
        ['label' => '리드베이', 'icon' => 'leadbay', 'desc' => '보험 영업조직용 DB·계약 관리', 'href' => route('solutions.leadbay')],
        ['label' => '콜투세일', 'icon' => 'call2sale', 'desc' => '보험DB 콜센터 운영 CRM', 'href' => route('solutions.call2sale')],
        ['label' => '자체 리워드 앱', 'icon' => 'apps', 'desc' => '꼬꼬농장·당근캐시 등 12종', 'href' => route('home').'#apps'],
    ],

    // 고객센터▾ (대웅 확정 10/27: 자주 묻는 질문 · 문의게시판 · 프로젝트 문의)
    'support' => [
        ['label' => '자주 묻는 질문', 'icon' => 'check', 'desc' => '서비스별로 많이 받는 질문과 답변', 'href' => route('support.faq')],
        ['label' => '문의게시판', 'icon' => 'mail', 'desc' => '로그인 없이 남기는 문의·답변', 'href' => $jcInquiryHref],
        ['label' => '프로젝트 문의', 'icon' => 'megaphone', 'desc' => '1:1 상담 신청', 'href' => route('contact')],
    ],

    'company' => [
        ['label' => '회사소개', 'href' => route('company')],
        ['label' => '성과', 'href' => route('work.index')],
        ['label' => '인사이트', 'href' => route('insights.index')],
        ['label' => '문의하기', 'href' => route('contact')],
    ],
];
