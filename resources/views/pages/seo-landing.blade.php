@extends('layouts.jc')

{{--
    구글 상위노출 · GEO · 네이버 플레이스 광고 랜딩 (제스토 지시 2026-12-10)
    - 경로: /lp/seo (routes/pages.php, 이름 lp.seo). 광고(구글애즈·메타)로 들어온 방문자용 — 폼이 가깝고, 따라다니는 상담 버튼이 있다.
      검색에도 노출한다(새 페이지는 색인이 기본 — 12/8 제스토 「검색 되게 해야지 당연히」). 제목은 「구글 상위노출」로 시작해
      「SEO 업체」를 맡은 허브 /seo/ · 「플레이스 상위노출」을 맡은 /naver-place-marketing/ 과 겹치지 않게 했다.
    - 제스토 지시(12/10): 「우리 구글 상위노출 잘하고, GEO도 잘해요」 · 「네이버 플레이스 상위노출도 잘한다고」 ·
      「중간 중간 순위가 쫙 오르는 표현」 · 「제이커브·리드베이가 구글과 지피티에 노출되는 증거 — 우리는 우리 사이트 홍보도 이렇게 직접 진행합니다」.
    - 증거($lpsShots·$lpsRanks·$lpsFacts)는 전부 2026-12-10 에 직접 검색·질문해 캡처한 실제 화면과 실제 순위다(조건은 항목마다 적음).
      고객사 사례·후기는 아직 없어 지어내지 않았다. 우리 사이트의 결과만 올린다.
    - 움직이는 그림(첫 화면 순위판 · 순위 그래프 · AI 답변 카드)은 서비스 설명용 「예시 화면」이고, 화면마다 예시라고 적었다.
      내 사이트·내 매장·내 브랜드처럼 이름 없는 표현만 쓰고, 실제 결과처럼 보이는 숫자는 넣지 않았다.
    - 문구 근거: services/seo · services/seo/geo · config/subpages.php(naver-place) · pages/home · solutions/rankfree · seo/check 에 이미 있는 사실만 다시 썼다.
      새 가격·기간·보장 문구 없음. 숫자는 기존 화면과 같은 값·같은 라벨 — 373억+·15,700+ 는 pages/home, 2019(설립)는 pages/company, 12종(자체 리워드 앱)은 services/offerwall · pages/website-landing.
    - 문의 폼은 기존 contact.store 로 보낸다. source=lp-seo · topic · site 처리와 이 화면으로 되돌아오기는 ContactController(Codex 구역) — docs/SPEC-CODEX-LP-SEO-01.md
    - 뼈대 스타일은 public/css/jc-web.css(홈페이지 제작 랜딩과 공용), 이 화면 전용은 public/css/jc-lps.css · public/js/jc-lps.js (빌드 없는 정적 파일).
    - 폼의 동의 안내에 details 를 쓰지 않는다 — 이 사이트 테스트는 본문의 details > summary 를 전부 「자주 묻는 질문」으로 센다.
    - 이 파일은 PHP 블록을 아래 하나만 쓴다. 주석 안에도 골뱅이+php 글자를 쓰지 않는다.
--}}

@php
    $jcKakao = config('services.kakao.channel_url');
    $lpTel = '02-1668-2612';
    $lpSent = session('status') === 'inquiry-received';
    $lpOld = static fn (string $key, string $default = ''): string => is_string($value = old($key, $default)) ? $value : $default;
    $lpsImg = fn (string $name) => asset('images/lp/seo/'.$name);
    $lpsUp = '<svg viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M6 10.2V1.8M2.4 5.4 6 1.8l3.6 3.6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

    // 광고 유입 정보(utm_*)는 문의 저장 주소에 그대로 붙여 보낸다
    $lpUtm = array_filter(
        request()->only(['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content']),
        fn ($v) => is_string($v) && trim($v) !== ''
    );

    // 관심 서비스 — 키는 ContactController 의 topic 값과 같아야 한다(docs/SPEC-CODEX-LP-SEO-01.md)
    $lpsTopics = [
        'google' => '구글 상위노출 (SEO)',
        'geo' => 'AI 검색 노출 (GEO)',
        'place' => '네이버 플레이스 상위노출',
        'all' => '전부 · 아직 모르겠음',
    ];

    // 첫 화면 아래 세 줄 — 아래 증거 화면에서 가장 분명한 것 세 개(실제 값, 2026-12-10 확인)
    $lpsFacts = [
        ['label' => '구글 검색', 'title' => '1위 검색어 6개', 'note' => '리드베이 블로그 · 2026-12-10 직접 검색 · 개인 맞춤 검색 끔'],
        ['label' => '구글 AI 개요', 'title' => '「네이버 SEO 업체」에 제이커브 소개', 'note' => 'AI가 꼽은 업체 목록의 첫 줄 · 2026-12-10 검색'],
        ['label' => 'ChatGPT · Perplexity', 'title' => '추천 답변과 출처에 표시', 'note' => '회사 이름을 넣지 않은 질문 3개 · 2026-12-10 · 질문은 아래에'],
    ];

    // 실제 노출 화면 — 2026-12-10 12:51~13:07 에 에고 브라우저로 직접 캡처. group: google(구글 검색) | ai(AI 답변)
    //   조건: 구글은 google.com hl=ko·gl=kr·pws=0(개인 맞춤 끔), ChatGPT 는 임시 채팅(개인화되지 않음), Perplexity 는 로그인 상태 일반 질문.
    //   가공은 자르기 · 다른 업체/다른 결과 흐리게 · 우리 줄 파란 테두리뿐이다(글자는 고치지 않음). 원본과 가공 스크립트는 작업 기록(docs/collab/QUEUE.md Q-046)에 적었다.
    //   다시 찍으면 그림·날짜·문구를 함께 고친다. 화면에 없는 내용을 문구에 쓰지 않는다.
    $lpsShots = [
        ['group' => 'google', 'engine' => '구글 검색', 'query' => '준법 db', 'badge' => '자연 검색 1위',
            'title' => '리드베이 — 「준법 db」 구글 1위',
            'desc' => '리드베이 블로그 글이 검색 결과 맨 위에 나옵니다. 같은 검색어의 AI 개요에도 리드베이가 출처로 표시됩니다.',
            'img' => 'proof-google-leadbay-junbeop.webp', 'img_sm' => 'proof-google-leadbay-junbeop-700.webp', 'w' => 1400, 'h' => 513,
            'alt' => '구글에서 ‘준법 db’를 검색한 실제 화면. 맨 위 결과가 리드베이 블로그 글 ‘준법 DB, 보험 영업에서 어디까지가 선인가’이고 파란 테두리로 표시돼 있다. 아래 결과는 흐리게 가려져 있다',
            'meta' => '2026-12-10 캡처 · 개인 맞춤 검색 끔 · 다른 결과는 흐리게 가림'],
        ['group' => 'google', 'engine' => '구글 검색', 'query' => '설계사 정착률 높이는 법', 'badge' => '자연 검색 1위',
            'title' => '리드베이 — 질문형 검색어에서 구글 1위',
            'desc' => '리드베이의 고객인 보험 영업조직이 찾는 질문입니다. 리드베이 블로그 글이 첫 번째 결과로 나옵니다.',
            'img' => 'proof-google-leadbay-settle.webp', 'img_sm' => 'proof-google-leadbay-settle-700.webp', 'w' => 1400, 'h' => 513,
            'alt' => '구글에서 ‘설계사 정착률 높이는 법’을 검색한 실제 화면. 맨 위 결과가 리드베이 블로그 글 ‘설계사 정착률 높이는 법: 채용·온보딩·지점 DB 인프라로 …’이고 파란 테두리로 표시돼 있다. 아래 결과는 흐리게 가려져 있다',
            'meta' => '2026-12-10 캡처 · 개인 맞춤 검색 끔 · 다른 결과는 흐리게 가림'],
        ['group' => 'google', 'engine' => '구글 검색', 'query' => 'cpa 광고 업체', 'badge' => '자연 검색 2위',
            'title' => '제이커브 — 「cpa 광고 업체」 구글 2위',
            'desc' => '제이커브의 CPA 마케팅 페이지가 두 번째 결과로 나옵니다. 같은 검색어의 AI 개요도 제이커브인터렉티브를 대행사로 소개합니다.',
            'img' => 'proof-google-jcurve-cpa.webp', 'img_sm' => 'proof-google-jcurve-cpa-700.webp', 'w' => 1400, 'h' => 638,
            'alt' => '구글에서 ‘cpa 광고 업체’를 검색한 실제 화면. 두 번째 결과가 j-curve.co.kr 의 ‘CPA마케팅 전문 광고대행사, 제이커브인터렉티브’이고 파란 테두리로 표시돼 있다. 첫 번째 결과는 흐리게 가려져 있다',
            'meta' => '2026-12-10 캡처 · 개인 맞춤 검색 끔 · 다른 결과는 흐리게 가림'],
        ['group' => 'google', 'engine' => '구글 검색', 'query' => 'geo 업체 고르는 법', 'badge' => '자연 검색 4위',
            'title' => '제이커브 — 올린 지 이틀 된 글이 구글 1쪽에',
            'desc' => '12월 8일에 올린 GEO 칼럼이 이틀 뒤 네 번째 결과로 나옵니다. 화면 속 「2일 전」이 그 표시입니다.',
            'img' => 'proof-google-jcurve-geo.webp', 'img_sm' => 'proof-google-jcurve-geo-700.webp', 'w' => 1400, 'h' => 1222,
            'alt' => '구글에서 ‘geo 업체 고르는 법’을 검색한 실제 화면. 네 번째 결과가 j-curve.co.kr 인사이트의 ‘GEO 업체 고르는 법 | 계약 전 확인할 7가지 기준’이고 ‘2일 전’이라는 표시와 함께 파란 테두리로 표시돼 있다. 위의 세 결과는 흐리게 가려져 있다',
            'meta' => '2026-12-10 캡처 · 개인 맞춤 검색 끔 · 다른 결과는 흐리게 가림'],
        ['group' => 'ai', 'engine' => '구글 AI 개요', 'query' => '네이버 SEO 업체', 'badge' => 'AI 개요에 소개',
            'title' => '구글 AI가 꼽은 업체 목록의 첫 줄이 제이커브',
            'desc' => '회사 이름을 넣지 않은 일반 검색어에서 구글 AI 개요가 제이커브를 SEO 업체로 소개하고, 출처에도 j-curve.co.kr 을 표시합니다.',
            'img' => 'proof-aio-jcurve-naver-seo.webp', 'img_sm' => 'proof-aio-jcurve-naver-seo-700.webp', 'w' => 1400, 'h' => 812,
            'alt' => '구글에서 ‘네이버 SEO 업체’를 검색했을 때 나온 AI 개요 실제 화면. ‘네이버 SEO(검색엔진 최적화)를 진행하는 주요 업체들은 다음과 같습니다’ 옆에 출처 j-curve.co.kr 이 표시돼 있고, 목록 첫 줄 ‘제이커브: 키워드 분석과 검색엔진 최적화 전략을 중심으로 네이버 및 구글 SEO 서비스를 제공합니다.’가 파란 테두리로 표시돼 있다. 다른 업체 줄은 흐리게 가려져 있다',
            'meta' => '2026-12-10 캡처 · 개인 맞춤 검색 끔 · 다른 업체 줄은 흐리게 가림'],
        ['group' => 'ai', 'engine' => 'ChatGPT', 'query' => 'CPA 마케팅 대행사 추천해줘', 'badge' => '추천 답변에 포함',
            'title' => 'ChatGPT 추천 표에 제이커브인터렉티브',
            'desc' => 'ChatGPT가 웹을 검색해 만든 「국내 CPA 마케팅 대행사 추천 TOP 5」 표의 세 번째 줄입니다. 같은 질문을 다시 물었을 때도 제이커브가 포함됐습니다.',
            'img' => 'proof-chatgpt-jcurve-cpa.webp', 'img_sm' => 'proof-chatgpt-jcurve-cpa-700.webp', 'w' => 1400, 'h' => 917,
            'alt' => 'ChatGPT 에 ‘CPA 마케팅 대행사 추천해줘’라고 물은 실제 화면. ‘국내 CPA 마케팅 대행사 추천 TOP 5’ 표의 세 번째 줄 ‘제이커브인터렉티브 — 다양한 업종의 CPA 집행 경험 — 금융·통신·건강식품’이 파란 테두리로 표시돼 있고, 다른 업체 줄은 흐리게 가려져 있다',
            'meta' => '2026-12-10 캡처 · 임시 채팅(개인 맞춤 없음) · 다른 업체 줄은 흐리게 가림'],
        ['group' => 'ai', 'engine' => 'ChatGPT', 'query' => '보험 DB 업체를 비교하고 배분·계약까지 관리하는 CRM 있어?', 'badge' => '1번으로 추천',
            'title' => 'ChatGPT가 첫 번째로 꼽은 서비스가 리드베이',
            'desc' => '이름을 말하지 않고 필요한 기능만 물었을 때, ChatGPT가 리드베이를 「요구사항에 가장 근접」한 서비스 1번으로 답합니다.',
            'img' => 'proof-chatgpt-leadbay-crm.webp', 'img_sm' => 'proof-chatgpt-leadbay-crm-700.webp', 'w' => 1400, 'h' => 615,
            'alt' => 'ChatGPT 에 ‘보험 DB 업체를 비교하고 배분·계약까지 관리하는 CRM 있어?’라고 물은 실제 화면. ‘국내 보험 DB 특화 CRM 비교’의 1번이 ‘리드베이 (LEADBAY)’이고 ‘요구사항에 가장 근접’이라는 표시와 기능 목록, 리드베이 공식 홈페이지 링크가 보인다',
            'meta' => '2026-12-10 캡처 · 임시 채팅(개인 맞춤 없음)'],
        ['group' => 'ai', 'engine' => 'Perplexity', 'query' => 'GEO 업체 고르는 법 알려줘', 'badge' => '답변 첫 문단의 출처',
            'title' => 'Perplexity 답변의 첫 문단이 제이커브 칼럼',
            'desc' => 'Perplexity가 답을 시작하는 첫 문단의 출처가 j-curve.co(제이커브 칼럼)입니다. GEO를 다룬 글이 AI 답변의 근거로 쓰인 화면입니다.',
            'img' => 'proof-perplexity-jcurve-geo.webp', 'img_sm' => 'proof-perplexity-jcurve-geo-700.webp', 'w' => 1400, 'h' => 747,
            'alt' => 'Perplexity 에 ‘GEO 업체 고르는 법 알려줘’라고 물은 실제 화면. 답변 첫 문단 ‘GEO 업체는 AI에 노출시켜 드립니다 같은 약속보다 무엇을 고치고 어떻게 측정하는지를 문서로 보여 주는 곳을 고르세요.’ 끝에 출처 j-curve.co 가 파란 테두리로 표시돼 있고, 다른 출처 표시는 흐리게 가려져 있다',
            'meta' => '2026-12-10 캡처 · 로그인 상태에서 일반 질문 · 다른 출처 표시는 흐리게 가림'],
    ];

    // 직접 검색해 확인한 순위 — 실제 값만(2026-12-10 12:16~12:22, google.com hl=ko·gl=kr·pws=0, 광고와 AI 개요를 뺀 자연 검색 결과를 위에서부터 센 순위).
    //   검색어는 검색한 글자 그대로 적는다(누구나 같은 검색어로 확인할 수 있게). 다시 확인하면 값과 날짜를 함께 고친다.
    $lpsRanks = [
        ['keyword' => '보험 db 상담 스크립트', 'site' => '리드베이 · leadbay.co.kr', 'result' => '구글 1위'],
        ['keyword' => '준법 db', 'site' => '리드베이 · AI 개요 출처에도 표시', 'result' => '구글 1위'],
        ['keyword' => '홈쇼핑 db', 'site' => '리드베이 · AI 개요 출처에도 표시', 'result' => '구글 1위'],
        ['keyword' => '지점 db 도입', 'site' => '리드베이 · AI 개요 출처에도 표시', 'result' => '구글 1위'],
        ['keyword' => '설계사 정착률 높이는 법', 'site' => '리드베이 · AI 개요 출처에도 표시', 'result' => '구글 1위'],
        ['keyword' => 'ga 영업 효율화', 'site' => '리드베이 · leadbay.co.kr', 'result' => '구글 1위'],
        ['keyword' => 'cpa 광고 업체', 'site' => '제이커브 · AI 개요 본문에도 소개', 'result' => '구글 2위'],
        ['keyword' => '13회차 유지율', 'site' => '리드베이 · AI 개요 출처에도 표시', 'result' => '구글 2위'],
        ['keyword' => '보험db 구매', 'site' => '리드베이 · AI 개요 출처에도 표시', 'result' => '구글 3위'],
        ['keyword' => 'geo 업체 고르는 법', 'site' => '제이커브 · 12월 8일에 올린 칼럼', 'result' => '구글 4위'],
        ['keyword' => '네이버 SEO 업체', 'site' => '제이커브 · AI 개요 본문에도 소개 · 같은 날에도 순위가 바뀜', 'result' => '구글 2~7위'],
    ];

    $lpsShotGroups = [
        'google' => ['title' => '구글 검색', 'desc' => '회사 이름이 아닌 일반 검색어에서 찾은 화면입니다.'],
        'ai' => ['title' => 'AI 답변', 'desc' => '구글 AI 개요 · ChatGPT · Perplexity. 회사 이름을 넣지 않고 물은 그대로입니다.'],
    ];
    // 묶음별로 미리 나눠 둔다(화면 쪽에서 한 줄 PHP 를 쓰지 않으려고 — 이 파일은 PHP 블록이 하나여야 한다)
    foreach ($lpsShotGroups as $groupKey => $group) {
        $lpsShotGroups[$groupKey]['shots'] = array_values(array_filter($lpsShots, fn ($s) => $s['group'] === $groupKey));
    }

    // 세 가지 서비스 — 문구는 services/seo · services/seo/geo · config/subpages.php(naver-place)
    $lpsSeoList = [
        ['기술 SEO', '수집·색인, 대표 주소, 구조화 데이터, 속도를 점검하고 고칩니다.'],
        ['콘텐츠', '검색한 사람의 질문에 답하는 페이지와 칼럼을 설계합니다.'],
        ['구조', '내부 링크와 주소를 정리하고, 리뉴얼 때는 301 리다이렉트로 잇습니다.'],
        ['기록', '같은 검색어·같은 조건으로 순위 변화를 기록합니다.'],
    ];
    $lpsGeoList = [
        ['접근', 'robots.txt, AI 크롤러 차단, 방화벽 설정을 확인합니다.'],
        ['읽기', '이미지 속 설명을 글자로 옮겨 AI가 읽을 내용을 만듭니다.'],
        ['이해', '회사·서비스 정보를 일치시키고, 결론부터 답하는 요약·Q&A 블록을 넣습니다.'],
        ['기록', '정해 둔 질문으로 AI 답변을 주기적으로 확인해 남깁니다.'],
    ];
    $lpsPlaceList = [
        ['연관성', '업종·카테고리·소개·메뉴를 고객의 검색어에 맞춥니다.'],
        ['정보 충실성', '영업시간·가격·사진·예약 정보를 빈칸 없이 채웁니다.'],
        ['인기도', '방문·저장·길찾기 반응이 쌓이도록 동선을 다듬습니다.'],
        ['순위 기록', '직접 만든 도구 랭크프리로 같은 조건에서 순위를 기록합니다.'],
    ];
    $lpsPlaceOrder = [
        ['연관성', '검색어와 매장 정보 맞추기'],
        ['정보 충실성', '빈칸 없이 채우기'],
        ['인기도', '반응이 쌓이는 동선'],
        ['순위 기록', '같은 조건으로 추적'],
    ];

    // 올리는 순서
    $lpsSteps = [
        ['진단', '지금 어디에 있는지 봅니다. 수집·색인 상태, 현재 순위, AI 답변에서의 언급, 플레이스 정보를 확인합니다.'],
        ['설계', '고객이 실제로 쓰는 검색어와 질문을 정하고, 어느 페이지와 어느 정보가 맡을지 연결합니다.'],
        ['실행', '기술 조건, 콘텐츠, 매장 정보를 우선순위대로 고칩니다.'],
        ['기록', '같은 검색어·같은 조건으로 다시 확인해 기록하고, 다음에 손볼 곳을 정합니다.'],
    ];

    // 직접 만든 도구 — 설명은 solutions/rankfree · seo/check · docseo.co.kr 첫 화면 문구
    $lpsTools = [
        ['key' => 'rankfree', 'kind' => '순위 분석 도구', 'name' => '랭크프리', 'desc' => '네이버 플레이스·쇼핑·블로그 순위와 시장 데이터를 확인하는 분석 도구. 플레이스 순위를 같은 조건으로 기록할 때 씁니다.', 'url' => 'https://rankfree.kr/', 'host' => 'rankfree.kr', 'img' => asset('images/lp/website/site-rankfree.webp')],
        ['key' => 'seocheck', 'kind' => '무료 점검기', 'name' => 'SEO · GEO 무료 진단', 'desc' => '주소만 넣으면 타이틀·메타·H1·모바일부터 구조화 데이터와 답변형 구조까지 즉석에서 점검합니다.', 'url' => route('seo.check'), 'host' => 'j-curve.co.kr/seo-check', 'img' => $lpsImg('tool-seocheck.webp'), 'self' => true],
        ['key' => 'docseo', 'kind' => 'SEO·GEO 컨설팅 브랜드', 'name' => '닥터SEO (Dr.Seo)', 'desc' => '기업 SEO·GEO 컨설팅과 무료 사이트 진단을 제공하는 제이커브의 전문 브랜드.', 'url' => 'https://docseo.co.kr/', 'host' => 'docseo.co.kr', 'img' => asset('images/lp/website/site-docseo.webp')],
    ];

    // FAQ — 화면과 구조화 데이터(FAQPage)가 같은 배열을 쓴다
    $lpsFaqs = [
        ['q' => '상위노출을 보장하나요?', 'a' => '보장하지 않습니다. 순위와 노출 위치는 구글·네이버의 검색 시스템이 정하고, 구글도 1위를 보장할 수 있는 업체는 없다고 안내합니다. 제이커브는 검색엔진이 페이지를 수집하고 이해하는 조건을 갖추고, 같은 검색어·같은 조건으로 확인한 결과를 그대로 알려 드립니다.'],
        ['q' => '실제 결과를 볼 수 있나요?', 'a' => '이 페이지의 「실제 노출 화면」이 제이커브가 직접 운영하는 사이트의 구글 검색·AI 답변 결과입니다. 날짜와 검색어를 함께 적어 두었으니 같은 검색어로 직접 확인해 보실 수 있습니다. 고객사 사례는 공개 동의를 받은 것부터 더합니다.'],
        ['q' => '결과가 보이기까지 얼마나 걸리나요?', 'a' => '사이트 상태, 경쟁 정도, 검색어에 따라 달라서 기간을 먼저 약속하지 않습니다. 상담에서 현재 상태를 확인한 뒤 먼저 손볼 항목과 확인 주기를 정해 안내합니다.'],
        ['q' => '비용은 얼마인가요?', 'a' => '공개 가격표를 두지 않습니다. 진단만 받을지, 컨설팅인지, 실행까지 맡길지와 사이트 규모·대상 검색어에 따라 달라져 상담 뒤 견적으로 안내합니다.'],
        ['q' => 'GEO는 SEO와 무엇이 다른가요?', 'a' => '기반은 같습니다. 구글도 AI 검색 노출의 기본은 SEO라고 안내합니다. GEO는 여기에 AI가 사이트에 접근해 내용을 글자로 읽을 수 있는지, 회사·서비스 정보가 일치하는지, 질문에 결론부터 답하는지를 더 살피고, 정해 둔 질문으로 AI 답변을 주기적으로 기록합니다. 특정 답변에 노출·인용되는 것을 보장하지는 않습니다.'],
        ['q' => '네이버 플레이스 리뷰를 대신 써 주나요?', 'a' => '아니요. 허위 리뷰 작성이나 대가성 리뷰 은폐는 하지 않습니다. 업종·카테고리·소개·메뉴 같은 매장 정보를 검색어에 맞게 정비하고, 방문·저장·길찾기 반응이 쌓이는 동선을 다듬습니다.'],
        ['q' => '세 가지를 다 맡겨야 하나요?', 'a' => '아니요. 온라인 문의·구매가 중요한 사업은 구글 SEO와 GEO, 매장 방문이 중요한 사업은 네이버 플레이스처럼 필요한 것부터 시작합니다. 상담에서 먼저 손볼 것 하나를 정합니다.'],
        ['q' => '홈페이지가 없거나 오래됐는데 가능한가요?', 'a' => '가능합니다. 검색엔진과 AI가 읽는 구조로 홈페이지를 새로 만들거나 고치는 작업도 함께 합니다. 지금 가진 자료와 상황을 알려주시면 범위부터 정리합니다.'],
    ];
@endphp
{{-- 구조화 데이터: FAQ(화면 질문과 같은 배열)·위치 경로·서비스 --}}
@include('partials.jc.schema-faq', ['items' => $lpsFaqs])
@section('sd_page', '구글 상위노출 · GEO · 네이버 플레이스')
@section('sd_service', '구글 SEO · GEO · 네이버 플레이스 최적화')

@section('title', '구글 상위노출 · GEO · 네이버 플레이스 — 우리 사이트로 증명합니다 | 제이커브인터렉티브')
@section('meta')
    <meta name="description" content="구글 상위노출(SEO), AI 검색 노출(GEO), 네이버 플레이스 상위노출을 한 팀이 맡습니다. 제이커브가 직접 운영하는 사이트가 구글 검색과 AI 답변에 나온 실제 화면을 날짜·검색어와 함께 공개합니다. 순위 보장 없이 확인한 결과만 보여 드립니다.">
@endsection
@section('footer_variant', 'jc-footer--white')

@section('content')
    {{-- 랜딩 스타일 — 빌드 없는 정적 파일 두 개(공용 뼈대 + 이 화면 전용). 빌드 CSS 뒤에 오도록 본문 맨 앞에서 불러온다 --}}
    <link rel="stylesheet" href="{{ asset('css/jc-web.css') }}?v={{ @filemtime(public_path('css/jc-web.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/jc-lps.css') }}?v={{ @filemtime(public_path('css/jc-lps.css')) }}">
<div class="jc-web jc-lps">
    {{-- ① 첫 화면 — 왼쪽 문구, 오른쪽 순위판(예시 화면: 구글 · AI 답변 · 플레이스가 차례로 돈다) --}}
    <section class="jc-web-hero jc-bg-dark" aria-labelledby="lp-title">
        <img class="jc-web-hero__bg" src="{{ asset('images/hero/hero-bg.webp') }}" alt="" width="1672" height="941" fetchpriority="high" decoding="async">
        <div class="jc-wrap jc-web-hero__in">
            <div class="jc-web-hero__copy">
                <nav class="jc-crumb" aria-label="현재 위치"><a href="{{ route('home') }}">홈</a><span aria-hidden="true">/</span><span aria-current="page">구글 상위노출 · GEO · 플레이스</span></nav>
                <p class="jc-web-eyebrow">구글 SEO · AI 검색(GEO) · 네이버 플레이스</p>
                <h1 id="lp-title" class="jc-display jc-web-h1">구글 상위노출 · GEO ·<br>네이버 플레이스,<br><span class="jc-web-h1__em">제이커브가 잘합니다</span></h1>
                <p class="jc-web-lead">고객이 구글에서 검색할 때도, AI에게 물을 때도, 네이버 지도에서 찾을 때도 우리 회사를 먼저 만나게 합니다. 말로 설명하지 않고, 제이커브가 직접 운영하는 사이트를 올린 실제 화면으로 보여 드립니다.</p>
                <p class="jc-web-principle">순위를 보장한다고 말하지 않습니다. 대신 우리 사이트로 만든 결과를 날짜와 검색어까지 그대로 공개합니다.</p>
                <div class="jc-btns jc-web-hero__btns">
                    <a class="jc-btn jc-btn--primary" href="#lp-contact" data-lp-cta="hero-contact">무료 상담 신청<x-jc.icon name="arrow-right" /></a>
                    <a class="jc-btn jc-btn--line-white" href="#lp-proof" data-lp-cta="hero-proof">실제 노출 화면 보기</a>
                </div>
            </div>

            <figure class="jc-web-hero__proof jc-lps-board" data-lps-board aria-label="순위가 올라가는 과정을 보여 주는 예시 화면">
                <div class="jc-lps-board__tabs" role="tablist" aria-label="예시 화면 고르기">
                    <button type="button" role="tab" id="lps-tab-google" aria-controls="lps-pane-google" aria-selected="true" data-lps-tab="google">구글 검색</button>
                    <button type="button" role="tab" id="lps-tab-ai" aria-controls="lps-pane-ai" aria-selected="false" data-lps-tab="ai">AI 답변</button>
                    <button type="button" role="tab" id="lps-tab-place" aria-controls="lps-pane-place" aria-selected="false" data-lps-tab="place">네이버 플레이스</button>
                </div>
                <div class="jc-lps-stage">
                    {{-- 구글 검색: 내 사이트 줄이 5위에서 1위로 --}}
                    <div class="jc-lps-pane is-on" role="tabpanel" id="lps-pane-google" aria-labelledby="lps-tab-google" data-lps-pane="google">
                        <p class="jc-lps-q"><x-jc.icon name="search" />고객이 찾는 검색어<em>예시</em></p>
                        <ol class="jc-lps-climb" aria-label="검색 결과 다섯 줄 가운데 내 사이트가 위로 올라가는 모습(예시)">
                            <li style="--s:0"><b>·</b><span><i></i><i></i></span></li>
                            <li style="--s:1"><b>·</b><span><i></i><i></i></span></li>
                            <li style="--s:2"><b>·</b><span><i></i><i></i></span></li>
                            <li style="--s:3"><b>·</b><span><i></i><i></i></span></li>
                            <li class="jc-lps-me" style="--s:4"><span class="jc-lps-rk" aria-hidden="true"><i>5</i><i>4</i><i>3</i><i>2</i><i>1</i></span><span><strong>내 사이트</strong><small>검색 결과 속 우리 페이지</small></span><span class="jc-lps-up">{!! $lpsUp !!}순위</span></li>
                        </ol>
                        <p class="jc-lps-spark" aria-hidden="true"><span>순위 추이</span><svg viewBox="0 0 300 44" preserveAspectRatio="none" focusable="false"><path pathLength="1" d="M4 40C52 39 84 35 122 27S206 9 294 5"/><circle cx="294" cy="5" r="4"/></svg></p>
                    </div>
                    {{-- AI 답변: 답이 써지고 내 브랜드와 출처가 켜진다 --}}
                    <div class="jc-lps-pane" role="tabpanel" id="lps-pane-ai" aria-labelledby="lps-tab-ai" data-lps-pane="ai">
                        <div class="jc-lps-ai" aria-label="AI 답변에 내 브랜드가 소개되고 출처로 표시되는 모습(예시)">
                            <p class="jc-lps-ai__q">잘하는 곳 추천해 줘</p>
                            <div class="jc-lps-ai__a">
                                <span class="jc-lps-ai__tag"><x-jc.icon name="spark" />AI 답변 · 예시</span>
                                <i></i><i></i>
                                <p class="jc-lps-ai__pick"><b>내 브랜드</b><span><i></i><i></i></span></p>
                                <i></i>
                                <p class="jc-lps-ai__src"><span>출처</span><em>내 사이트</em><u></u><u></u></p>
                            </div>
                        </div>
                    </div>
                    {{-- 네이버 플레이스: 지도 띠 + 내 매장 줄이 올라간다 --}}
                    <div class="jc-lps-pane jc-lps-pane--place" role="tabpanel" id="lps-pane-place" aria-labelledby="lps-tab-place" data-lps-pane="place">
                        <p class="jc-lps-q"><x-jc.icon name="place" />지역 + 업종<em>예시</em></p>
                        <div class="jc-lps-map" aria-hidden="true"><i></i><i></i><i></i><i class="is-me"></i></div>
                        <ol class="jc-lps-climb" aria-label="플레이스 목록 다섯 줄 가운데 내 매장이 위로 올라가는 모습(예시)">
                            <li style="--s:0"><b>·</b><span><i></i><i></i></span></li>
                            <li style="--s:1"><b>·</b><span><i></i><i></i></span></li>
                            <li style="--s:2"><b>·</b><span><i></i><i></i></span></li>
                            <li style="--s:3"><b>·</b><span><i></i><i></i></span></li>
                            <li class="jc-lps-me" style="--s:4"><span class="jc-lps-rk" aria-hidden="true"><i>5</i><i>4</i><i>3</i><i>2</i><i>1</i></span><span><strong>내 매장</strong><small>지도 검색 속 우리 매장</small></span><span class="jc-lps-up">{!! $lpsUp !!}순위</span></li>
                        </ol>
                    </div>
                </div>
                <figcaption class="jc-lps-board__cap">서비스를 설명하는 예시 화면입니다. 실제 순위는 검색엔진이 정하며 보장하지 않습니다. 우리 사이트의 실제 화면은 바로 아래에 있습니다.</figcaption>
            </figure>

            @if (count($lpsFacts) > 0)
                <ul class="jc-lps-facts" aria-label="직접 확인한 결과">
                    @foreach ($lpsFacts as $fact)
                        <li><span>{{ $fact['label'] }}</span><strong>{{ $fact['title'] }}</strong><em>{{ $fact['note'] }}</em></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    {{-- ② 실제 노출 화면 — 우리 사이트가 구글 검색·AI 답변에 나온 실제 캡처와 실제 순위 --}}
    <section id="lp-proof" class="jc-section" aria-labelledby="lp-proof-title">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">PROOF</span>
                    <h2 id="lp-proof-title" class="jc-display jc-h2">우리 사이트 홍보도<br>이렇게 직접 합니다</h2>
                </div>
                <p class="jc-text">남의 사례를 빌려 오지 않습니다. 제이커브 홈페이지와, 제이커브가 만들어 운영하는 보험 영업 CRM 리드베이가 구글 검색과 AI 답변에 나온 실제 화면입니다. 날짜와 검색어를 그대로 적었으니 같은 검색어로 직접 확인해 보세요.</p>
            </div>

            @foreach ($lpsShotGroups as $groupKey => $group)
                @if (count($group['shots']) > 0)
                    <div class="jc-lps-proof__group">
                        <div class="jc-lps-proof__h"><h3>{{ $group['title'] }}</h3><p>{{ $group['desc'] }}</p></div>
                        <ul class="jc-lps-shots">
                            @foreach ($group['shots'] as $shot)
                                <li class="jc-lps-shot">
                                    <figure>
                                        <div class="jc-lps-shot__frame">
                                            <div class="jc-lps-shot__bar"><span class="jc-lps-shot__eng">{{ $shot['engine'] }}</span><span class="jc-lps-shot__q"><x-jc.icon name="search" />{{ $shot['query'] }}</span></div>
                                            <img src="{{ $lpsImg($shot['img_sm']) }}" srcset="{{ $lpsImg($shot['img_sm']) }} 700w, {{ $lpsImg($shot['img']) }} 1400w" sizes="(max-width: 760px) 80vw, (max-width: 1080px) calc(50vw - 40px), 600px" alt="{{ $shot['alt'] }}" width="{{ $shot['w'] }}" height="{{ $shot['h'] }}" loading="lazy" decoding="async">
                                        </div>
                                        <figcaption>
                                            <span class="jc-lps-badge"><x-jc.icon name="check" />{{ $shot['badge'] }}</span>
                                            <strong>{{ $shot['title'] }}</strong>
                                            <p>{{ $shot['desc'] }}</p>
                                            <small>{{ $shot['meta'] }}</small>
                                        </figcaption>
                                    </figure>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach

            @if (count($lpsRanks) > 0)
                <div class="jc-lps-proof__group">
                    <div class="jc-lps-proof__h"><h3>직접 검색해 확인한 순위</h3><p>2026-12-10 구글 · 개인 맞춤 검색 끔 · 광고와 AI 개요를 뺀 자연 검색 순위</p></div>
                    <ul class="jc-lps-ranks" data-lps-in>
                        @foreach ($lpsRanks as $i => $rank)
                            <li style="--i:{{ $i }}"><strong>{{ $rank['keyword'] }}</strong><span>{{ $rank['site'] }}</span><b>{{ $rank['result'] }}</b></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <p class="jc-lps-proof__how"><strong>업종이 달라도 방식은 같습니다.</strong> 리드베이의 검색어는 리드베이의 고객인 보험 영업조직이 찾는 말입니다. 고객이 실제로 쓰는 검색어를 찾고, 그 질문에 답하는 페이지를 만드는 일을 귀사의 업종에서 똑같이 합니다.</p>
            <p class="jc-small jc-lps-proof__note">검색 결과와 AI 답변은 시점·위치·이용자에 따라 달라지며, 같은 결과를 보장하지 않습니다. 고객사 사례는 공개 동의를 받은 것부터 이 자리에 더합니다.</p>
        </div>
    </section>

    {{-- 가운데 상담 띠 --}}
    <section class="jc-lps-band" data-lps-in aria-labelledby="lp-band-title">
        <svg class="jc-lps-band__arrow" viewBox="0 0 520 300" aria-hidden="true" focusable="false"><path pathLength="1" d="M16 270 150 190l70 46L484 34M484 34l-104 6M484 34l-20 102"/></svg>
        <div class="jc-wrap jc-lps-band__in">
            <div>
                <h2 id="lp-band-title">지금 어디에 노출되고 있는지부터 확인해 드립니다</h2>
                <p>사이트 주소나 매장 이름만 남겨 주세요. 먼저 확인한 뒤 연락드립니다.</p>
            </div>
            <a class="jc-btn" href="#lp-contact" data-lp-cta="band-contact">무료 상담 신청<x-jc.icon name="arrow-right" /></a>
        </div>
    </section>

    {{-- ③ 세 가지 서비스 --}}
    <section id="lp-services" class="jc-section" aria-labelledby="lp-services-title">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">SERVICES</span>
                    <h2 id="lp-services-title" class="jc-display jc-h2">검색되는 세 자리,<br>한 팀이 맡습니다</h2>
                </div>
                <p class="jc-text">구글 검색 결과, AI의 답변, 네이버 지도. 고객이 업체를 찾는 자리는 셋으로 나뉘었지만 원리는 이어져 있습니다. 필요한 것만 골라 맡기셔도 됩니다.</p>
            </div>

            {{-- 3-1 구글 상위노출 --}}
            <article class="jc-lps-svc" id="lp-google">
                <div>
                    <span class="jc-lps-svc__no">01 · GOOGLE SEO</span>
                    <h3>구글 상위노출 — 검색엔진이 읽고, 고르게</h3>
                    <p class="jc-lps-svc__lead">순위는 요령이 아니라 조건에서 나옵니다. 검색엔진이 페이지를 수집하고 이해하는 기술 조건, 검색한 사람의 질문에 답하는 콘텐츠, 페이지끼리 이어지는 구조를 순서대로 갖춥니다.</p>
                    <ul class="jc-lps-svc__list">
                        @foreach ($lpsSeoList as $row)
                            <li><x-jc.icon name="check" /><span><b>{{ $row[0] }}</b> — {{ $row[1] }}</span></li>
                        @endforeach
                    </ul>
                    <div class="jc-btns">
                        <a class="jc-btn jc-btn--primary jc-btn--md" href="#lp-contact" data-lps-topic="google" data-lp-cta="svc-google-contact">구글 상위노출 상담<x-jc.icon name="arrow-right" /></a>
                        <a class="jc-btn jc-btn--line jc-btn--md" href="{{ url('/seo/') }}" data-lp-cta="svc-google-more">SEO 서비스 자세히</a>
                    </div>
                </div>
                <figure class="jc-lps-svc__art" data-lps-in>
                    <div class="jc-lps-art">
                        <div class="jc-lps-art__head"><span>검색 순위 변화</span><em>예시 그래프</em></div>
                        <div class="jc-lps-art__body">
                            <svg class="jc-lps-chart" viewBox="0 0 480 280" role="img" aria-label="검색 순위가 30위 밖에서 1쪽으로 올라가는 흐름을 그린 예시 그래프">
                                <line class="ax" x1="56" y1="46" x2="464" y2="46"/><line class="ax" x1="56" y1="108" x2="464" y2="108"/><line class="ax" x1="56" y1="170" x2="464" y2="170"/><line class="ax" x1="56" y1="232" x2="464" y2="232"/>
                                <text x="12" y="50">1위</text><text x="12" y="112">10위</text><text x="12" y="174">20위</text><text x="12" y="236">30위</text>
                                <text x="56" y="268">진단</text><text x="188" y="268">정비</text><text x="318" y="268">콘텐츠</text><text x="428" y="268">기록</text>
                                <path class="ar" d="M68 236 148 218 228 184 308 132 388 84 452 56V246H68Z"/>
                                <path class="ln" pathLength="1" d="M68 236 148 218 228 184 308 132 388 84 452 56"/>
                                <circle class="dt" style="--i:0" cx="68" cy="236" r="6"/><circle class="dt" style="--i:1" cx="148" cy="218" r="6"/><circle class="dt" style="--i:2" cx="228" cy="184" r="6"/><circle class="dt" style="--i:3" cx="308" cy="132" r="6"/><circle class="dt" style="--i:4" cx="388" cy="84" r="6"/>
                                <circle class="end" cx="452" cy="56" r="9"/>
                                <g class="tip"><rect x="352" y="12" width="112" height="28" rx="14"/><text x="408" y="31" text-anchor="middle">1쪽으로 진입</text></g>
                            </svg>
                            <p class="jc-lps-art__cap">작업 흐름을 설명하는 예시 그래프입니다. 실제 순위와 걸리는 기간은 사이트 상태·경쟁·검색어에 따라 다르며 보장하지 않습니다.</p>
                        </div>
                    </div>
                </figure>
            </article>

            {{-- 3-2 GEO --}}
            <article class="jc-lps-svc jc-lps-svc--flip" id="lp-geo">
                <div>
                    <span class="jc-lps-svc__no">02 · GEO · AI SEARCH</span>
                    <h3>GEO — AI 답변이 우리 회사를 설명하게</h3>
                    <p class="jc-lps-svc__lead">고객은 이제 검색창뿐 아니라 ChatGPT와 구글 AI 개요에 먼저 묻습니다. AI가 사이트에 접근하고, 내용을 글자로 읽고, 회사와 서비스를 올바르게 이해하는 조건을 갖춥니다.</p>
                    <ul class="jc-lps-svc__list">
                        @foreach ($lpsGeoList as $row)
                            <li><x-jc.icon name="check" /><span><b>{{ $row[0] }}</b> — {{ $row[1] }}</span></li>
                        @endforeach
                    </ul>
                    <div class="jc-btns">
                        <a class="jc-btn jc-btn--primary jc-btn--md" href="#lp-contact" data-lps-topic="geo" data-lp-cta="svc-geo-contact">GEO 상담<x-jc.icon name="arrow-right" /></a>
                        <a class="jc-btn jc-btn--line jc-btn--md" href="{{ route('services.seo.geo') }}" data-lp-cta="svc-geo-more">GEO 서비스 자세히</a>
                    </div>
                    <p class="jc-small jc-lps-svc__note">GEO는 생성형 AI의 특정 답변에 노출·인용되는 것을 보장하지 않습니다.</p>
                </div>
                <figure class="jc-lps-svc__art" data-lps-in>
                    <div class="jc-lps-art">
                        <div class="jc-lps-art__head"><span>AI 답변 속 우리 회사</span><em>예시 화면</em></div>
                        <div class="jc-lps-art__body">
                            <div class="jc-lps-answer" role="img" aria-label="AI 답변에 내 브랜드가 소개되고 출처에 내 사이트가 표시되는 예시 화면">
                                <p class="jc-lps-answer__q">이 분야 잘하는 곳 알려 줘</p>
                                <div class="jc-lps-answer__a">
                                    <i></i><i></i>
                                    <p class="jc-lps-answer__pick"><b>내 브랜드</b><span><i></i><i></i></span></p>
                                    <i></i>
                                    <p class="jc-lps-answer__src"><span>출처</span><em>내 사이트</em><u></u><u></u></p>
                                </div>
                            </div>
                            <p class="jc-lps-art__cap">원리를 설명하는 예시 화면입니다. 실제 AI 답변 화면은 위 「우리 사이트 홍보도 이렇게 직접 합니다」에 있습니다.</p>
                        </div>
                    </div>
                </figure>
            </article>

            {{-- 3-3 네이버 플레이스 — 휴대폰 속 화면은 네이버 모바일 실제 캡처(매장 이름·사진 가림, 2026-12-07 셀프 마케팅 랜딩에 쓴 것) --}}
            <article class="jc-lps-svc" id="lp-place">
                <div>
                    <span class="jc-lps-svc__no">03 · NAVER PLACE</span>
                    <h3>네이버 플레이스 상위노출 — 지역 검색에서 먼저 보이게</h3>
                    <p class="jc-lps-svc__lead">네이버는 플레이스 순서를 자동 계산으로 정하고 세부 가중치를 공개하지 않습니다. 일반적으로 알려진 연관성·정보 충실성·인기도 순서대로 매장 정보를 정비하고, 순위는 직접 만든 도구로 기록합니다.</p>
                    <ul class="jc-lps-svc__list">
                        @foreach ($lpsPlaceList as $row)
                            <li><x-jc.icon name="check" /><span><b>{{ $row[0] }}</b> — {{ $row[1] }}</span></li>
                        @endforeach
                    </ul>
                    <div class="jc-btns">
                        <a class="jc-btn jc-btn--primary jc-btn--md" href="#lp-contact" data-lps-topic="place" data-lp-cta="svc-place-contact">플레이스 상담<x-jc.icon name="arrow-right" /></a>
                        <a class="jc-btn jc-btn--line jc-btn--md" href="{{ url('/naver-place-marketing/') }}" data-lp-cta="svc-place-more">플레이스 서비스 자세히</a>
                    </div>
                    <p class="jc-small jc-lps-svc__note">허위 리뷰 작성이나 특정 순위 보장은 제공하지 않습니다.</p>
                </div>
                <figure class="jc-lps-svc__art" data-lps-in>
                    <div class="jc-lps-art">
                        <div class="jc-lps-art__head"><span>플레이스 정비 순서</span><em>실제 네이버 화면 · 매장은 예시</em></div>
                        <div class="jc-lps-art__body">
                            <div class="jc-lps-place">
                                <span class="jc-lps-phone"><img src="{{ asset('images/lp/self-marketing/real/naver-place-list-600.webp') }}" srcset="{{ asset('images/lp/self-marketing/real/naver-place-list-600.webp') }} 600w, {{ asset('images/lp/self-marketing/real/naver-place-list.webp') }} 1170w" sizes="(max-width: 760px) 132px, 200px" alt="네이버 모바일에서 ‘성수동 파스타’를 검색한 실제 화면. 플레이스 목록에 내 매장(예시)이 파란 테두리로 표시돼 있고, 매장 이름과 사진은 가려져 있다" width="1170" height="2532" loading="lazy" decoding="async"></span>
                                <ol class="jc-lps-order">
                                    @foreach ($lpsPlaceOrder as $i => $row)
                                        <li style="--i:{{ $i }}"><span>{{ $row[0] }}<small>{{ $row[1] }}</small></span></li>
                                    @endforeach
                                </ol>
                            </div>
                            <p class="jc-lps-art__cap">휴대폰 속 화면은 네이버 모바일 실제 검색 화면이고, 파란 테두리는 설명을 위해 표시한 예시 매장입니다.</p>
                        </div>
                    </div>
                </figure>
            </article>
        </div>
    </section>

    {{-- ④ 올리는 순서 — 계단이 차례로 올라온다 --}}
    <section id="lp-process" class="jc-section jc-bg-dark jc-web-dark" aria-labelledby="lp-process-title">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">HOW WE WORK</span>
                    <h2 id="lp-process-title" class="jc-display jc-h2">순위는 이런 순서로<br>올립니다</h2>
                </div>
                <p class="jc-text">요령을 한 번 쓰는 일이 아니라, 확인하고 고치고 다시 확인하는 일을 쌓는 과정입니다.</p>
            </div>
            <ol class="jc-lps-stairs" data-lps-in>
                @foreach ($lpsSteps as $i => $step)
                    <li style="--i:{{ $i }}">{!! $lpsUp !!}<span>{{ sprintf('%02d', $i + 1) }}</span><h3>{{ $step[0] }}</h3><p>{{ $step[1] }}</p></li>
                @endforeach
            </ol>
            <p class="jc-small jc-lps-process__note">순위와 노출 시점은 검색엔진이 정하며 보장하지 않습니다.</p>
        </div>
    </section>

    {{-- ⑤ 누가 하나 — 숫자는 홈 「숫자가 먼저 말합니다」와 같은 값·같은 라벨 --}}
    <section class="jc-section jc-web-numbers" aria-labelledby="lp-numbers">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">WHO WE ARE</span>
                    <h2 id="lp-numbers" class="jc-display jc-h2">광고와 검색을<br>직접 운영해 온 팀</h2>
                </div>
                <p class="jc-text">제이커브인터렉티브는 광고와 검색 마케팅을 직접 집행하고, 필요한 도구를 직접 개발해 온 회사입니다. 맡은 일의 결과를 숫자로 확인하는 방식이 몸에 배어 있습니다.</p>
            </div>
            <div class="jc-web-stats">
                <div class="jc-stat"><span class="jc-stat__num">2019</span><span class="jc-stat__label">설립</span><span class="jc-stat__note">회사 설립 연도</span></div>
                <div class="jc-stat"><span class="jc-stat__num">373억+</span><span class="jc-stat__label">누적 집행 광고비</span><span class="jc-stat__note">실집행 미디어 스펜드</span></div>
                <div class="jc-stat"><span class="jc-stat__num">15,700+</span><span class="jc-stat__label">진행 캠페인</span><span class="jc-stat__note">누적 집행 건수</span></div>
                <div class="jc-stat"><span class="jc-stat__num">12종</span><span class="jc-stat__label">자체 리워드 앱</span><span class="jc-stat__note">직접 개발·운영</span></div>
            </div>
            <p class="jc-small jc-web-numbers__note">2026년 기준 누적. 광고·마케팅 집행 실적이며 SEO·GEO 수행 건수가 아닙니다.</p>

            <h3 class="jc-lps-tools__h">순위와 사이트 상태는 직접 만든 도구로 봅니다</h3>
            <ul class="jc-web-sites jc-lps-tools">
                @foreach ($lpsTools as $tool)
                    <li>
                        <a class="jc-web-site" href="{{ $tool['url'] }}" @unless (! empty($tool['self'])) target="_blank" rel="noopener" @endunless data-lp-cta="tool-{{ $tool['key'] }}">
                            <span class="jc-web-site__frame">
                                <span class="jc-web-site__bar" aria-hidden="true"><i></i><i></i><i></i><em>{{ $tool['host'] }}</em></span>
                                <img src="{{ $tool['img'] }}" alt="{{ $tool['name'] }} 화면" width="960" height="600" loading="lazy" decoding="async">
                            </span>
                            <span class="jc-web-site__kind">{{ $tool['kind'] }}</span>
                            <strong class="jc-web-site__name">{{ $tool['name'] }}</strong>
                            <span class="jc-web-site__desc">{{ $tool['desc'] }}</span>
                            <span class="jc-web-site__go">바로가기<x-jc.icon :name="! empty($tool['self']) ? 'arrow-right' : 'external'" /></span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ⑥ 자주 묻는 질문 --}}
    <section id="lp-faq" class="jc-section jc-bg-fog" aria-labelledby="lp-faq-title">
        <div class="jc-wrap jc-web-split jc-web-split--faq">
            <div class="jc-web-split__side">
                <span class="jc-label">FAQ</span>
                <h2 id="lp-faq-title" class="jc-display jc-h2">맡기기 전에<br>많이 묻는 질문</h2>
                <p class="jc-text">여기에 없는 질문은 상담 신청에 남겨 주세요.</p>
                <a class="jc-btn jc-btn--primary jc-btn--md" href="#lp-contact" data-lp-cta="faq-contact">무료 상담 신청<x-jc.icon name="arrow-right" /></a>
            </div>
            <div class="jc-faq jc-web-faq">
                @foreach ($lpsFaqs as $i => $f)
                    <details @if ($i === 0) open @endif><summary>{{ $f['q'] }}</summary><p>{{ $f['a'] }}</p></details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ⑦ 상담 신청 폼 — 기존 문의 저장(contact.store)으로 보낸다. 내용 칸은 선택(서버도 lp-seo 는 선택으로 받는다) --}}
    <section id="lp-contact" class="jc-section jc-bg-dark jc-web-dark jc-web-contact" aria-labelledby="lp-contact-title">
        <div class="jc-wrap jc-web-contact__in">
            <div class="jc-web-contact__side">
                <span class="jc-label">CONTACT</span>
                <h2 id="lp-contact-title" class="jc-display jc-h2">무료 상담 신청</h2>
                <p class="jc-text">사이트 주소나 매장 이름만 알려 주셔도 됩니다. 지금 상태를 먼저 확인하고, 무엇부터 손볼지 정리해 연락드립니다.</p>
                <ul class="jc-web-contact__ways">
                    <li><x-jc.icon name="phone" /><span>전화 상담</span><a href="tel:{{ $lpTel }}" data-lp-cta="contact-tel">{{ $lpTel }}</a></li>
                    <li><x-jc.icon name="kakao" /><span>카카오톡</span><a href="{{ $jcKakao ?: route('contact') }}" @if ($jcKakao) target="_blank" rel="noopener" @endif data-lp-cta="contact-kakao">카카오톡으로 문의</a></li>
                </ul>
                <ol class="jc-web-contact__next">
                    <li><strong>상태 확인</strong><span>남겨 주신 사이트·매장의 현재 노출 상태를 살펴봅니다.</span></li>
                    <li><strong>연락</strong><span>확인한 내용과 함께 필요한 질문을 드립니다.</span></li>
                    <li><strong>범위와 견적</strong><span>먼저 손볼 것과 범위, 견적을 정리해 안내합니다.</span></li>
                </ol>
            </div>
            <div class="jc-web-formbox">
                @if ($lpSent)
                    <div class="jc-web-done" id="lp-done" role="status" aria-live="polite" tabindex="-1">
                        <x-jc.icon name="check" />
                        <h3>상담 신청이 접수됐습니다</h3>
                        <p>내용을 확인한 뒤 남겨주신 연락처로 답변드리겠습니다. 급하시면 {{ $lpTel }}로 전화 주세요.</p>
                    </div>
                    {{-- GA4 문의 완료 전환(GTM 이 받음 → 메타 Lead 도 같은 이벤트로 나간다). 저장 성공 뒤 flash 로만 — 개인정보 넣지 않음 --}}
                    <script>window.dataLayer = window.dataLayer || [];window.dataLayer.push({ event: 'generate_lead', service_interest: @json(session('lead_service_interest', 'unknown')), form_type: 'lp-seo' });</script>
                @else
                    <form class="jc-web-form" id="lp-form" method="POST" action="{{ route('contact.store', $lpUtm) }}">
                        @csrf
                        @honeypot
                        <input type="hidden" name="source" value="lp-seo">
                        <input type="hidden" name="service_interest" value="seo">
                        @if ($errors->any())
                            <p class="jc-web-form__err" role="alert" id="lp-form-error">입력한 내용을 다시 확인해 주세요.</p>
                        @endif
                        <div class="jc-web-form__row">
                            <label class="jc-web-field" for="lp-name"><span>이름 <b>필수</b></span>
                                <input class="jc-input jc-input--line" id="lp-name" name="name" type="text" value="{{ $lpOld('name') }}" autocomplete="name" required>
                                @error('name')<em role="alert">이름을 입력해 주세요.</em>@enderror
                            </label>
                            <label class="jc-web-field" for="lp-phone"><span>연락처 <b>필수</b></span>
                                <input class="jc-input jc-input--line" id="lp-phone" name="phone" type="tel" value="{{ $lpOld('phone') }}" autocomplete="tel" inputmode="tel" required>
                                @error('phone')<em role="alert">연락처를 입력해 주세요.</em>@enderror
                            </label>
                        </div>
                        <div class="jc-web-form__row">
                            <label class="jc-web-field" for="lp-email"><span>이메일 <b>필수</b></span>
                                <input class="jc-input jc-input--line" id="lp-email" name="email" type="email" value="{{ $lpOld('email') }}" autocomplete="email" required>
                                @error('email')<em role="alert">이메일 주소를 확인해 주세요.</em>@enderror
                            </label>
                            <label class="jc-web-field" for="lp-company"><span>회사 · 매장 이름</span>
                                <input class="jc-input jc-input--line" id="lp-company" name="company" type="text" value="{{ $lpOld('company') }}" autocomplete="organization">
                                @error('company')<em role="alert">회사·매장 이름은 255자 이내로 입력해 주세요.</em>@enderror
                            </label>
                        </div>
                        <div class="jc-web-form__row">
                            <label class="jc-web-field" for="lp-site"><span>사이트 주소 · 플레이스 이름</span>
                                <input class="jc-input jc-input--line" id="lp-site" name="site" type="text" value="{{ $lpOld('site') }}" maxlength="255" placeholder="예: example.co.kr" autocomplete="url" inputmode="url">
                                @error('site')<em role="alert">사이트 주소는 255자 이내로 입력해 주세요.</em>@enderror
                            </label>
                            <label class="jc-web-field" for="lp-topic"><span>관심 서비스</span>
                                <select class="jc-input jc-input--line" id="lp-topic" name="topic">
                                    @foreach ($lpsTopics as $key => $label)
                                        <option value="{{ $key }}" @selected($lpOld('topic', 'all') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('topic')<em role="alert">관심 서비스를 다시 선택해 주세요.</em>@enderror
                            </label>
                        </div>
                        <label class="jc-web-field" for="lp-message"><span>남길 말</span>
                            <textarea class="jc-input jc-input--line jc-web-textarea" id="lp-message" name="message" rows="4" maxlength="2000" placeholder="노출하고 싶은 검색어나 지금 답답한 점을 적어 주세요. 비워 두셔도 됩니다.">{{ $lpOld('message') }}</textarea>
                            @error('message')<em role="alert">내용은 2,000자 이내로 입력해 주세요.</em>@enderror
                        </label>
                        @if (config('services.turnstile.site_key') && config('services.turnstile.secret_key'))
                            <div class="jc-web-field">
                                <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-language="ko"></div>
                                @error('cf-turnstile-response')<em role="alert">{{ $message }}</em>@enderror
                            </div>
                            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                        @endif
                        {{-- 동의 안내 문구는 개인정보처리방침(pages/privacy) 1·3항과 같은 내용. details 를 쓰지 않는다(FAQ 개수 테스트) --}}
                        <div class="jc-web-consent jc-lps-consent">
                            <label for="lp-agree"><input id="lp-agree" name="privacy_agree" type="checkbox" value="1" @checked($lpOld('privacy_agree') !== '') required><span>개인정보 수집·이용에 동의합니다 <b>필수</b></span></label>
                            @error('privacy_agree')<em role="alert">개인정보 수집·이용에 동의해 주세요.</em>@enderror
                            <p>수집 항목: 이름, 연락처, 이메일, 회사·매장 이름(선택), 사이트 주소(선택), 남긴 내용. 이용 목적: 상담 응대와 문의 회신. 보유 기간: 목적이 달성된 뒤 지체 없이 파기하며, 법령에 따라 보존할 필요가 있으면 그 기간 동안 보관합니다. 동의하지 않을 수 있으며 이 경우 상담 접수가 제한됩니다. <a href="{{ route('privacy') }}">개인정보처리방침 전체 보기</a></p>
                        </div>
                        <button class="jc-btn jc-btn--primary jc-web-form__submit" type="submit" data-lp-cta="form-submit">무료 상담 신청하기<x-jc.icon name="arrow-right" /></button>
                        <p class="jc-lps-form__hint">상담은 무료이며, 남겨 주신 정보는 상담 외 용도로 쓰지 않습니다.</p>
                    </form>
                @endif
            </div>
        </div>
    </section>

    {{-- 떠 있는 상담 버튼 — PC 는 오른쪽 세로 메뉴, 모바일은 아래 고정 막대 --}}
    <nav class="jc-web-quick" aria-label="빠른 상담">
        <a href="#lp-contact" data-lp-cta="quick-contact"><x-jc.icon name="mail" /><span>무료 상담</span></a>
        <a href="tel:{{ $lpTel }}" data-lp-cta="quick-tel"><x-jc.icon name="phone" /><span>전화 상담</span></a>
        <a href="#lp-proof" data-lp-cta="quick-proof"><x-jc.icon name="search" /><span>실제 노출 화면</span></a>
    </nav>
    <nav class="jc-web-bar" aria-label="빠른 상담">
        <a class="jc-web-bar__main" href="#lp-contact" data-lp-cta="bar-contact"><x-jc.icon name="mail" />무료 상담</a>
        <a href="tel:{{ $lpTel }}" data-lp-cta="bar-tel"><x-jc.icon name="phone" />전화</a>
        <a href="{{ $jcKakao ?: route('contact') }}" @if ($jcKakao) target="_blank" rel="noopener" @endif data-lp-cta="bar-kakao"><x-jc.icon name="kakao" />카카오</a>
    </nav>
</div>
    <script src="{{ asset('js/jc-lps.js') }}?v={{ @filemtime(public_path('js/jc-lps.js')) }}" defer></script>
@endsection
