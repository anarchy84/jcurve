@extends('layouts.jc')

{{--
    홈페이지 제작 · SEO · GEO 광고 랜딩 (제스토 지시 2026-12-07~08)
    - 경로: /lp/website (routes/pages.php, 이름 lp.website). 광고 랜딩이지만 검색에도 노출한다(제스토 12/8 「검색 되게 해야지 당연히」) —
      색인 허용(기본값), 사이트맵(config/seo.php services)·llms 에 등록. 메뉴(제작·지원 묶음)·서비스 전체 보기에도 연결(12/8)
      — 「홈페이지 제작 업체」 검색은 /services/wordpress 가 받고 있어 서로 겹치지 않게(색인 여부는 제스토 결정 사항).
    - 참고: 182gram.com 의 구역 구성과 흐름만 가져왔다(첫 화면 바로가기·숫자·포트폴리오·서비스·후기·선택 이유·운영 지원·가격·과정·준비물·FAQ·상담 폼·떠 있는 상담 버튼).
      참고 사이트의 문장·이미지·숫자·가격은 쓰지 않았다.
    - 문구 근거: services/wordpress · services/seo · services/seo/geo · contact · pages/home · docseo.co.kr 에 이미 있는 사실만 다시 썼다.
      새 숫자·가격·기간·보장 문구 없음. 숫자(373억+·15,700+·12종·2019)는 홈·회사 정보와 같은 값·같은 라벨이다.
    - 가격 비공개(제스토 12/8 「가격은 공개하지말고 문의 남기게」) → 구성 예시 카드 + 견적 문의.
    - 고객 후기·고객사 포트폴리오는 아직 없다 → 지어내지 않는다. 후기 구역은 $lpReviews 가 비어 있으면 화면에 나오지 않고, 실제 후기를 넣으면 보인다.
      포트폴리오 자리는 제이커브가 직접 만들고 운영하는 사이트(실제 화면 2026-12-08 캡처)로 채웠다.
    - 증거 화면: public/images/lp/website/proof-google-ai-overview.webp — 2026-12-08 구글 「네이버 SEO 업체」 검색(개인 맞춤 끔) AI 개요 실제 캡처, 다른 업체 줄은 흐리게 가림.
    - 문의 폼은 기존 contact.store 로 보낸다. source=lp-website · plan 처리(이 화면으로 되돌아오기, 문의 내용 앞 표시)는 ContactController(Codex 구역) — docs/SPEC-CODEX-LP-WEBSITE-01.md
    - 스타일은 빌드 없는 정적 파일 public/css/jc-web.css, 동작은 public/js/jc-web.js (운영에서 npm run build 없이 반영되게).
    - 이 파일은 PHP 블록을 아래 하나만 쓴다. 주석 안에도 골뱅이+php 글자를 쓰지 않는다(Blade 가 블록 시작으로 읽어 데이터가 통째로 사라진다).
--}}

@php
    $jcKakao = config('services.kakao.channel_url');
    $lpTel = '02-1668-2612';
    $lpSent = session('status') === 'inquiry-received';
    // 폼에 다시 채울 값 — 글자가 아닌 값(배열 등)이 넘어오면 버린다. 그대로 찍으면 화면이 500 이 된다(12/8 독립 검증에서 재현).
    $lpOld = static fn (string $key, string $default = ''): string => is_string($value = old($key, $default)) ? $value : $default;
    $lpImg = fn (string $name) => asset('images/lp/website/'.$name);

    // 광고 유입 정보(utm_*)는 문의 저장 주소에 그대로 붙여 보낸다 — ContactController::store 가 주소의 utm 값을 읽어 리드에 남긴다
    $lpUtm = array_filter(
        request()->only(['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content']),
        fn ($v) => is_string($v) && trim($v) !== ''
    );

    // 직접 만들고 운영하는 사이트 — 설명은 메뉴(partials/jc/menu.php)·각 사이트 첫 화면 문구
    $lpSites = [
        ['key' => 'jcurve', 'name' => '제이커브인터렉티브', 'kind' => '회사 홈페이지', 'desc' => '지금 보고 계신 사이트입니다. 구글 AI 개요에 소개된 화면을 아래에서 확인할 수 있습니다.', 'url' => route('home'), 'host' => 'j-curve.co.kr', 'self' => true],
        ['key' => 'docseo', 'name' => '닥터SEO (Dr.Seo)', 'kind' => 'SEO·GEO 컨설팅', 'desc' => '기업 SEO·GEO 컨설팅과 무료 사이트 진단을 제공하는 제이커브의 전문 브랜드 사이트.', 'url' => 'https://docseo.co.kr/', 'host' => 'docseo.co.kr'],
        ['key' => 'rankfree', 'name' => '랭크프리', 'kind' => '순위 분석 서비스', 'desc' => '네이버 플레이스·쇼핑·블로그 순위와 시장 데이터를 확인하는 분석 도구.', 'url' => 'https://rankfree.kr/', 'host' => 'rankfree.kr'],
        ['key' => 'leadbay', 'name' => '리드베이', 'kind' => '영업 관리 CRM', 'desc' => '보험 영업조직용 DB·계약 관리 서비스.', 'url' => 'https://leadbay.co.kr/', 'host' => 'leadbay.co.kr'],
        ['key' => 'call2sale', 'name' => '콜투세일', 'kind' => '콜센터 운영 CRM', 'desc' => '보험DB 콜센터의 수주·납품·상담을 관리하는 운영 CRM.', 'url' => 'https://call2.sale/', 'host' => 'call2.sale'],
        ['key' => 'boostingshop', 'name' => '부스팅샵', 'kind' => '셀프 마케팅 플랫폼', 'desc' => '필요한 마케팅 상품만 골라 담는 셀프 마케팅 플랫폼.', 'url' => 'https://boostings.shop/', 'host' => 'boostings.shop'],
    ];

    // 서비스 범위 — services/wordpress 「기획 기준·적합성」, docseo.co.kr/homepage 「확장성·다국어·유지보수」
    $lpServices = [
        ['icon' => 'store', 'title' => '기업·브랜드 홈페이지', 'desc' => '회사와 서비스의 강점을 방문자가 빠르게 이해하도록 페이지 역할과 정보 순서를 설계합니다.'],
        ['icon' => 'megaphone', 'title' => '광고 랜딩페이지', 'desc' => '광고로 들어온 방문자가 하나의 메시지를 읽고 문의까지 가도록 한 페이지로 구성합니다.'],
        ['icon' => 'route', 'title' => '리뉴얼·사이트 이관', 'desc' => '기존 주소와 검색 유입을 확인하고, 바뀌는 주소는 301 리다이렉트로 연결합니다.'],
        ['icon' => 'bookmark', 'title' => '블로그·콘텐츠 허브', 'desc' => '검색 질문에 답하는 글이 쌓이도록 글 구조와 내부 링크를 함께 설계합니다.'],
        ['icon' => 'network', 'title' => '다국어 사이트', 'desc' => '언어별 주소와 페이지 구성을 나눠 해외 검색까지 고려합니다.'],
        ['icon' => 'layers', 'title' => '쇼핑몰·예약 등 기능형', 'desc' => '판매·예약·회원처럼 기능이 중심인 사이트는 필요한 범위를 먼저 검토한 뒤 안내합니다.'],
        ['icon' => 'search', 'title' => 'SEO·GEO 기본 설정', 'desc' => '검색엔진과 AI가 페이지를 발견하고 이해하는 조건을 제작 단계에서 갖춥니다.'],
        ['icon' => 'shield', 'title' => '운영·유지보수', 'desc' => '오픈 뒤 직접 관리할 항목과 지원받을 항목을 유지보수 범위표로 나눠 드립니다.'],
    ];

    // SEO 기본 탑재 — services/wordpress 「오픈 전에 확인합니다」, services/seo 「기술 SEO」
    $lpSeoItems = [
        ['title' => '의미가 분명한 주소(URL)', 'desc' => '페이지마다 뜻이 드러나고 서로 겹치지 않는 주소를 씁니다.'],
        ['title' => '페이지별 제목·설명', 'desc' => '모든 페이지에 같은 문장을 넣지 않고, 그 페이지가 답하는 내용을 적습니다.'],
        ['title' => '본문 계층 구조', 'desc' => '제목(H1)부터 소제목까지 순서를 맞춰 검색엔진이 주제를 읽게 합니다.'],
        ['title' => '사이트맵·robots·canonical', 'desc' => '수집 경로를 열어 두고, 같은 내용의 주소가 여러 개면 대표 주소를 정합니다.'],
        ['title' => '구조화 데이터', 'desc' => '회사·서비스·자주 묻는 질문·위치 경로를 화면 내용과 같은 사실로 표시합니다.'],
        ['title' => '내부 링크와 오류 페이지', 'desc' => '페이지끼리 이어지는 경로를 만들고, 없는 주소는 안내 화면으로 보냅니다.'],
        ['title' => '이미지 대체 텍스트와 속도', 'desc' => '이미지에 설명을 달고 기본 성능을 점검합니다.'],
        ['title' => '문의·전화 클릭 측정', 'desc' => '문의 제출과 전화·메일 클릭을 이벤트로 나눠 기록되는지 확인합니다.'],
    ];
    $lpSeoAfter = ['실제 운영 주소의 수집·색인 상태', '검색 유입이 생기는 페이지와 질문', '바뀌거나 지운 주소의 리다이렉트', '콘텐츠 보강과 내부 링크'];

    // GEO 기본 탑재 — services/seo/geo 「AI가 읽는 정보·기술 진단·원문 대조」
    $lpGeoSteps = [
        ['no' => '01', 'title' => '접근할 수 있는가', 'desc' => 'robots.txt, AI 크롤러 차단, 방화벽·접속 대기열 설정을 확인합니다.'],
        ['no' => '02', 'title' => '실제 내용을 읽을 수 있는가', 'desc' => '핵심 정보가 처음 받는 HTML 안에 글자로 들어 있는지 봅니다.'],
        ['no' => '03', 'title' => '올바르게 이해할 수 있는가', 'desc' => '대표 주소, 메타 정보, 구조화 데이터가 화면과 같은지 맞춥니다.'],
    ];
    $lpGeoItems = [
        ['title' => '이미지 속 글자를 글로', 'desc' => '설명·사양을 통이미지로만 올리면 AI가 읽을 글자가 없습니다. 핵심 정보는 글자로 넣습니다.'],
        ['title' => '회사·서비스 정보 일치', 'desc' => '회사명·연락처·서비스 범위를 사이트 안에서 같은 표현으로 맞춥니다.'],
        ['title' => '요약·Q&A 블록', 'desc' => '고객이 AI에게 물을 만한 질문에 결론부터 답하는 블록을 넣습니다.'],
        ['title' => '화면과 같은 구조화 데이터', 'desc' => '화면에 없는 내용을 코드에만 적지 않습니다. 보이는 사실과 같게 씁니다.'],
        ['title' => 'AI용 안내 파일(llms.txt)', 'desc' => '사이트의 주요 페이지와 회사 정보를 AI가 읽기 쉬운 글 파일로 정리합니다.'],
        ['title' => '표본 질문 기준선', 'desc' => '오픈 시점에 정한 질문으로 AI 답변을 확인해 이후 비교할 기준을 남깁니다.'],
    ];

    // 선택 이유 — 홈 「WHY」, services/wordpress 「측정·운영·인수인계」
    $lpReasons = [
        ['title' => '검색·AI 노출을 제작 단계에서', 'desc' => '오픈한 뒤 따로 맡기는 작업이 아니라 처음 구조에 넣습니다.'],
        ['title' => '마케팅을 직접 집행하는 팀', 'desc' => '광고와 검색을 운영하는 팀이 유입 뒤의 화면까지 설계합니다.'],
        ['title' => '기획·디자인·개발을 한 흐름으로', 'desc' => '디자인보다 먼저 구조를 정하고, 개발보다 먼저 운영 방식을 확인합니다.'],
        ['title' => '직접 고치는 관리 화면', 'desc' => '운영자가 글과 기본 정보를 직접 수정하도록 수정 영역을 나눕니다.'],
        ['title' => '문의가 기록되는 측정', 'desc' => '오픈 여부가 아니라 방문자가 움직였는지 볼 수 있게 이벤트를 연결합니다.'],
        ['title' => '계정·권한 인수인계', 'desc' => '도메인·호스팅·관리자 계정의 명의와 접근 권한을 체크리스트로 정리합니다.'],
        ['title' => '보장한다고 말하지 않습니다', 'desc' => '순위와 색인 시점은 검색엔진이 정합니다. 갖춘 조건과 확인한 결과를 그대로 알려 드립니다.'],
        ['title' => '오픈 뒤 운영까지', 'desc' => '검색 유입과 콘텐츠 보강이 필요하면 SEO·GEO 운영으로 이어 갑니다.'],
    ];

    // 운영 지원 — services/wordpress 「제공 항목·인수인계 체크리스트」
    $lpChips = ['반응형 화면', '관리자 화면', '문의 폼', '전환 이벤트 측정', '분석 도구 연결', '사이트맵', 'robots·canonical', '구조화 데이터', '보안 접속(SSL)', '도메인·호스팅 연결', '301 리다이렉트', '운영 가이드', '유지보수 범위표'];

    // 견적 구성(가격 비공개) — 키는 ContactController 의 plan 값과 같아야 한다(docs/SPEC-CODEX-LP-WEBSITE-01.md)
    $lpPlans = [
        'intro' => [
            'name' => '소개형', 'for' => '처음 홈페이지가 필요한 회사·매장', 'desc' => '회사와 서비스를 정확히 알리는 핵심 페이지 중심의 구성.',
            'points' => ['회사·서비스 소개 핵심 페이지', '반응형 화면', '문의 폼', 'SEO·GEO 기본 설정', '관리자 화면과 운영 가이드'],
            'details' => [
                ['사이트맵과 페이지 목록', '각 주소의 목적과 필요한 콘텐츠를 정리합니다.'],
                ['핵심 화면 설계', '방문자가 회사와 서비스를 이해하는 흐름과 반응형 화면을 설계합니다.'],
                ['문의 폼', '문의가 실제로 접수되고 기록되는지 PC와 모바일에서 확인합니다.'],
                ['SEO·GEO 기본 설정', '제목·설명, 사이트맵, canonical, 구조화 데이터를 오픈 전에 갖춥니다.'],
                ['관리자 화면과 운영 가이드', '운영자가 직접 수정할 영역과 사용법을 정리해 넘겨 드립니다.'],
            ],
        ],
        'sales' => [
            'name' => '영업·문의형', 'for' => '상담·문의가 목표인 기업·전문 업종', 'desc' => '서비스를 자세히 설명하고 문의로 이어지는 흐름을 만드는 구성.',
            'points' => ['소개형 구성 포함', '서비스별 상세 페이지와 FAQ', '문의·전화 클릭 전환 측정', '광고 랜딩페이지 연결', '서비스·FAQ 구조화 데이터'],
            'details' => [
                ['소개형 구성 포함', '소개형의 페이지·폼·기본 설정을 그대로 포함합니다.'],
                ['서비스별 상세 페이지', '서비스마다 무엇을 누구에게 어떤 범위로 제공하는지 한 페이지씩 설명합니다.'],
                ['자주 묻는 질문', '상담 전에 많이 묻는 질문과 답을 화면과 구조화 데이터에 같은 내용으로 넣습니다.'],
                ['전환 측정', '문의 제출, 전화·메일 클릭을 이벤트로 나눠 기록합니다.'],
                ['광고 랜딩 연결', '검색과 광고 랜딩을 한 사이트 안에서 연결합니다.'],
            ],
        ],
        'content' => [
            'name' => '검색·콘텐츠형', 'for' => '검색 유입을 꾸준히 키울 회사', 'desc' => '글이 쌓일수록 검색과 AI 답변에서 발견될 경로가 늘어나는 구성.',
            'points' => ['영업·문의형 구성 포함', '블로그·칼럼 구조와 내부 링크', '키워드·질문 설계', 'AI가 읽는 요약·Q&A 블록', '오픈 뒤 SEO·GEO 운영 연계'],
            'details' => [
                ['영업·문의형 구성 포함', '영업·문의형의 페이지·측정·구조화 데이터를 그대로 포함합니다.'],
                ['블로그·칼럼 구조', '글 목록·분류·작성자·수정일이 보이는 콘텐츠 구조를 만듭니다.'],
                ['키워드·질문 설계', '검색량 나열이 아니라 고객의 목적과 필요한 답을 페이지에 연결합니다.'],
                ['요약·Q&A 블록', '정의와 결론을 먼저 말하는 블록으로 AI가 인용하기 쉬운 문서를 만듭니다.'],
                ['SEO·GEO 운영 연계', '오픈 뒤 수집·노출·클릭 변화를 보며 보강할 페이지를 정합니다(별도 범위).'],
            ],
        ],
        'custom' => [
            'name' => '맞춤 개발', 'for' => '쇼핑몰·예약·다국어·외부 연동', 'desc' => '기능이 중심인 사이트는 범위를 먼저 검토하고 단계별로 진행합니다.',
            'points' => ['요구 기능 정리와 범위 검토', '다국어 구성', '외부 시스템 연동', '기존 사이트 이관·주소 보존', '단계별 일정 수립'],
            'details' => [
                ['요구 기능 정리', '필요한 기능과 운영 방식을 정리해 가능한 범위부터 확인합니다.'],
                ['다국어 구성', '언어별 주소와 페이지 구성을 나눕니다.'],
                ['외부 시스템 연동', '결제·예약·분석 도구 등 외부 서비스 연결 범위를 정합니다.'],
                ['이관·주소 보존', '기존 사이트의 주소와 검색 유입을 확인하고 리다이렉트를 준비합니다.'],
                ['단계별 일정', '한 번에 모두 만들지 않고 우선순위에 따라 단계를 나눕니다.'],
            ],
        ],
    ];
    $lpFactors = [
        ['title' => '페이지 구성', 'desc' => '만들 페이지 수와 콘텐츠의 양'],
        ['title' => '디자인 범위', 'desc' => '화면 구성의 난이도와 맞춤 디자인 정도'],
        ['title' => '개발 기능', 'desc' => '구현할 기능과 외부 연동 범위'],
        ['title' => '운영 방식', 'desc' => '직접 관리할 콘텐츠와 지원받을 항목'],
    ];

    // 제작 과정 — services/wordpress 「저희가 짓는 순서」 문구 그대로
    $lpSteps = [
        ['목표·사용자·콘텐츠 조사', '사업 자료와 고객 질문, 경쟁 환경, 기존 사이트 자산을 확인합니다.'],
        ['사이트맵과 전환 동선', '페이지 역할을 나누고 사용자가 원하는 정보에서 CTA까지 이동하는 흐름을 설계합니다.'],
        ['와이어프레임과 디자인', '정보 우선순위를 화면으로 옮기고 브랜드의 색·서체·이미지 원칙을 맞춥니다.'],
        ['콘텐츠·컴포넌트 개발', '반복되는 요소를 재사용 가능한 구조로 만들고 운영자가 수정할 영역을 구분합니다.'],
        ['SEO·속도·접근성 기본 설정', '시맨틱 구조, 메타 정보, 사이트맵, 이미지, 성능과 기본 접근성을 점검합니다.'],
        ['폼·분석·이벤트 QA', '문의와 주요 행동이 실제로 작동하고 기록되는지 데스크톱과 모바일에서 확인합니다.'],
        ['오픈과 운영 인수인계', '도메인·호스팅·관리자·백업·업데이트 책임과 운영 방법을 정리합니다.'],
    ];
    $lpPrep = [
        ['회사 기본 정보', '회사명·주소·연락처·사업자 정보'],
        ['회사·서비스 소개', '사업 영역과 제품·서비스 설명'],
        ['이미지 자료', '제품·서비스·작업 사진 등 쓸 수 있는 이미지'],
        ['로고·브랜드 자료', '로고 원본과 쓰고 있는 색·서체'],
        ['참고 사이트', '원하는 분위기나 구성이 담긴 주소'],
        ['필요한 메뉴·기능', '생각해 둔 메뉴와 문의·예약 같은 기능'],
    ];

    // FAQ — 화면과 구조화 데이터(FAQPage)가 같은 배열을 쓴다. 답은 기존 화면에 있는 사실 범위 안에서만.
    $lpFaqs = [
        ['q' => '홈페이지 제작 비용은 얼마인가요?', 'a' => '공개 가격표를 두지 않고 상담 뒤 견적서로 안내합니다. 비용은 페이지 구성, 디자인 범위, 개발 기능, 운영 방식에 따라 달라집니다. 필요한 페이지와 기능을 알려주시면 적절한 범위부터 정리해 드립니다.'],
        ['q' => '제작 기간은 얼마나 걸리나요?', 'a' => '페이지 수와 기능, 자료 준비 상태에 따라 달라서 정해진 기간을 먼저 말씀드리지 않습니다. 상담에서 범위를 정한 뒤 단계별 일정을 함께 확정합니다.'],
        ['q' => '검색 상위 노출을 보장하나요?', 'a' => '보장하지 않습니다. 색인 시점과 순위는 검색엔진이 결정합니다. 사이트 제작은 검색엔진이 페이지를 발견하고 이해할 수 있는 기반을 만드는 일이며, 실제 성과에는 콘텐츠와 지속적인 운영이 필요합니다.'],
        ['q' => 'AI 답변에 우리 회사가 나오게 할 수 있나요?', 'a' => '특정 답변에 노출·인용되는 것을 보장하지는 않습니다. AI가 사이트에 접근하고, 내용을 글자로 읽고, 회사와 서비스를 올바르게 이해할 수 있는 조건을 갖춥니다. 오픈 시점에 정한 표본 질문으로 답변을 확인해 기준을 남깁니다.'],
        ['q' => 'SEO·GEO 기본 설정에는 무엇이 들어가나요?', 'a' => '페이지별 제목·설명, 의미가 분명한 주소, 사이트맵·robots·canonical, 구조화 데이터, 내부 링크, 이미지 대체 텍스트와 기본 성능 점검이 들어갑니다. GEO 쪽은 핵심 정보의 글자화, 회사·서비스 정보 일치, 요약·Q&A 블록, AI용 안내 파일(llms.txt)을 함께 준비합니다.'],
        ['q' => '워드프레스로만 만드나요?', 'a' => '내부 담당자가 글과 기본 정보를 직접 수정해야 하고 콘텐츠와 마케팅 확장이 중요한 사이트에는 워드프레스를 우선 권합니다. 복잡한 실시간 서비스나 앱 기능이 핵심이면 별도로 검토해 맞는 방식을 안내합니다.'],
        ['q' => '제작한 뒤에 직접 수정할 수 있나요?', 'a' => '네. 운영자가 수정할 영역을 제작 단계에서 구분하고, 관리자 사용법과 업데이트·백업 같은 운영 항목을 운영 가이드로 정리해 드립니다.'],
        ['q' => '도메인·호스팅과 계정은 누구 소유가 되나요?', 'a' => '도메인과 호스팅 계정의 명의·접근 권한, 관리자와 운영자 권한, 라이선스, 백업, 분석 계정을 인수인계 체크리스트로 정리해 넘겨 드립니다. 사이트를 직접 통제할 수 있는 상태로 마무리하는 것이 기준입니다.'],
        ['q' => '기존 홈페이지를 새로 만들면 검색 유입이 사라지지 않나요?', 'a' => '리뉴얼 전에 기존 주소와 검색 유입이 생기는 페이지를 먼저 확인합니다. 주소를 유지할 수 있으면 유지하고, 바뀌거나 지우는 주소는 301 리다이렉트로 연결합니다.'],
        ['q' => '자료가 거의 없어도 시작할 수 있나요?', 'a' => '가능합니다. 지금 가진 자료와 생각하는 방향을 알려주시면 상담에서 필요한 내용을 함께 정리합니다. 다만 콘텐츠와 자료가 전혀 없는 상태에서 디자인부터 확정하는 방식은 권하지 않습니다.'],
    ];

    // 고객 후기 — 실제 후기만 넣는다(이름·내용·공개 동의). 비어 있으면 구역 전체가 화면에 나오지 않는다.
    //   모양: ['name' => '회사명', 'role' => '업종·담당', 'text' => '후기 내용']
    $lpReviews = [];
@endphp
{{-- 구조화 데이터: FAQ(화면 질문과 같은 배열)·위치 경로·서비스 --}}
@include('partials.jc.schema-faq', ['items' => $lpFaqs])
@section('sd_page', '홈페이지 제작')
@section('sd_service', '홈페이지 제작 · SEO · GEO 기본 설정')

@section('title', '홈페이지 제작 — 검색과 AI 답변에서 발견되는 사이트 | 제이커브인터렉티브')
@section('meta')
    <meta name="description" content="기획·디자인·개발에 SEO·GEO 기본 설정까지 한 팀이 만드는 홈페이지 제작. 검색엔진과 AI가 읽는 구조, 문의 전환 측정, 운영 인수인계를 제작 단계에 넣습니다. 견적은 문의 후 안내합니다.">
@endsection
@section('footer_variant', 'jc-footer--white')

@section('content')
    {{-- 랜딩 전용 스타일 — 빌드 없는 정적 파일. 빌드 CSS 뒤에 오도록 본문 맨 앞에서 불러온다(jc-lp.css 와 같은 방식) --}}
    <link rel="stylesheet" href="{{ asset('css/jc-web.css') }}?v={{ @filemtime(public_path('css/jc-web.css')) }}">
<div class="jc-web">
    {{-- ① 첫 화면 --}}
    <section class="jc-web-hero jc-bg-dark" aria-labelledby="lp-title">
        <img class="jc-web-hero__bg" src="{{ asset('images/hero/hero-bg.webp') }}" alt="" width="1672" height="941" fetchpriority="high" decoding="async">
        <div class="jc-wrap jc-web-hero__in">
            <div class="jc-web-hero__copy">
                <nav class="jc-crumb" aria-label="현재 위치"><a href="{{ route('home') }}">홈</a><span aria-hidden="true">/</span><span aria-current="page">홈페이지 제작</span></nav>
                <p class="jc-web-eyebrow">홈페이지 제작 · SEO · GEO</p>
                <h1 id="lp-title" class="jc-display jc-web-h1">홈페이지 제작,<br>검색과 AI 답변에서<br><span class="jc-web-h1__em">발견되게</span></h1>
                <p class="jc-web-lead">기획·디자인·개발에 SEO·GEO 기본 설정까지 한 팀이 합니다. 구글·네이버 검색과 AI 답변이 읽을 수 있는 구조를 제작 단계부터 넣고, 문의로 이어지는 흐름과 측정까지 연결합니다.</p>
                <p class="jc-web-principle">검색 순위와 AI 노출을 보장한다고 말하지 않습니다. 검색엔진과 AI가 읽을 수 있는 조건을 오픈 전에 갖추고, 확인한 내용을 그대로 보여 드립니다.</p>
                <div class="jc-btns jc-web-hero__btns">
                    <a class="jc-btn jc-btn--primary" href="#lp-contact" data-lp-cta="hero-contact">견적 문의하기<x-jc.icon name="arrow-right" /></a>
                    <a class="jc-btn jc-btn--line-white" href="#lp-seo" data-lp-cta="hero-included">무엇이 포함되나요</a>
                </div>
            </div>
            <figure class="jc-web-hero__proof">
                <figcaption class="jc-web-hero__cap"><span class="jc-web-tag">실제 구글 화면</span><strong>AI 개요가 소개한 업체 목록 속 제이커브</strong></figcaption>
                <div class="jc-web-serp">
                    <div class="jc-web-serp__bar" aria-hidden="true"><x-jc.icon name="search" /><span>네이버 SEO 업체</span></div>
                    <img src="{{ $lpImg('proof-google-ai-overview-700.webp') }}" srcset="{{ $lpImg('proof-google-ai-overview-700.webp') }} 700w, {{ $lpImg('proof-google-ai-overview.webp') }} 1400w" sizes="(max-width: 1080px) calc(100vw - 80px), 520px" alt="구글에서 ‘네이버 SEO 업체’를 검색한 실제 화면. AI 개요의 ‘주요 네이버 SEO·검색 최적화 업체’ 목록에 ‘제이커브: 구글·네이버 검색엔진 최적화와 키워드 분석·컨설팅을 진행하는 곳’이라는 줄이 파란 테두리로 표시돼 있고, 다른 업체 줄은 흐리게 가려져 있다" width="1400" height="700" decoding="async">
                </div>
                <p class="jc-web-note">2026-12-08 캡처 · 다른 업체 정보 가림 · 검색 결과와 AI 답변은 시점·위치·이용자에 따라 달라집니다. <a href="#lp-proof">자세히 보기 →</a></p>
            </figure>
            <nav class="jc-web-jump" aria-label="바로가기">
                <a href="#lp-services"><span>01</span><strong>서비스 범위</strong></a>
                <a href="#lp-seo"><span>02</span><strong>SEO 기본 설정</strong></a>
                <a href="#lp-geo"><span>03</span><strong>GEO 기본 설정</strong></a>
                <a href="#lp-proof"><span>04</span><strong>실제 노출 화면</strong></a>
                <a href="#lp-plans"><span>05</span><strong>견적 구성</strong></a>
                <a href="#lp-faq"><span>06</span><strong>자주 묻는 질문</strong></a>
            </nav>
        </div>
    </section>

    {{-- ② 숫자 — 홈 「숫자가 먼저 말합니다」와 같은 값·같은 라벨. 제작 건수가 아니라는 점을 밝힌다 --}}
    <section class="jc-section jc-web-numbers" aria-labelledby="lp-numbers">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">WHO WE ARE</span>
                    <h2 id="lp-numbers" class="jc-display jc-h2">마케팅을 직접 집행하는 팀이<br>홈페이지를 만듭니다</h2>
                </div>
                <p class="jc-text">제이커브인터렉티브는 광고와 검색을 직접 운영하고, 필요한 도구를 직접 개발해 온 회사입니다. 유입 뒤에 방문자가 어디서 멈추는지 아는 팀이 화면을 설계합니다.</p>
            </div>
            <div class="jc-web-stats">
                <div class="jc-stat"><span class="jc-stat__num">2019</span><span class="jc-stat__label">설립</span><span class="jc-stat__note">회사 설립 연도</span></div>
                <div class="jc-stat"><span class="jc-stat__num">373억+</span><span class="jc-stat__label">누적 집행 광고비</span><span class="jc-stat__note">실집행 미디어 스펜드</span></div>
                <div class="jc-stat"><span class="jc-stat__num">15,700+</span><span class="jc-stat__label">진행 캠페인</span><span class="jc-stat__note">누적 집행 건수</span></div>
                <div class="jc-stat"><span class="jc-stat__num">12종</span><span class="jc-stat__label">자체 리워드 앱</span><span class="jc-stat__note">직접 개발·운영</span></div>
            </div>
            <p class="jc-small jc-web-numbers__note">2026년 기준 누적. 광고·마케팅 집행 실적이며 홈페이지 제작 건수가 아닙니다.</p>
        </div>
    </section>

    {{-- ③ 직접 만들고 운영하는 사이트 — 고객사 포트폴리오 대신(아직 공개할 사례 없음). 화면은 2026-12-08 실제 캡처 --}}
    <section id="lp-sites" class="jc-section jc-bg-fog" aria-labelledby="lp-sites-title">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">OUR SITES</span>
                    <h2 id="lp-sites-title" class="jc-display jc-h2">직접 만들고<br>운영하는 사이트</h2>
                </div>
                <p class="jc-text">남의 사례를 빌려 오지 않고, 제이커브가 직접 만들어 지금 운영하고 있는 사이트를 보여 드립니다. 고객사 제작 사례는 공개 동의를 받은 것부터 이 자리에 더합니다.</p>
            </div>
            <ul class="jc-web-sites">
                @foreach ($lpSites as $site)
                    <li>
                        <a class="jc-web-site" href="{{ $site['url'] }}" @unless (! empty($site['self'])) target="_blank" rel="noopener" @endunless>
                            <span class="jc-web-site__frame">
                                <span class="jc-web-site__bar" aria-hidden="true"><i></i><i></i><i></i><em>{{ $site['host'] }}</em></span>
                                <img src="{{ $lpImg('site-'.$site['key'].'.webp') }}" alt="{{ $site['name'] }} 사이트 첫 화면 (2026-12-08 캡처)" width="960" height="600" loading="lazy" decoding="async">
                            </span>
                            <span class="jc-web-site__kind">{{ $site['kind'] }}</span>
                            <strong class="jc-web-site__name">{{ $site['name'] }}</strong>
                            <span class="jc-web-site__desc">{{ $site['desc'] }}</span>
                            <span class="jc-web-site__go">사이트 보기<x-jc.icon :name="! empty($site['self']) ? 'arrow-right' : 'external'" /></span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ④ 무엇이 다른가 — services/wordpress 「예쁜데 운영할 수 없는 사이트」 --}}
    <section class="jc-section" aria-labelledby="lp-compare">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">THE DIFFERENCE</span>
                    <h2 id="lp-compare" class="jc-display jc-h2">같은 홈페이지라도<br>오픈 뒤가 다릅니다</h2>
                </div>
                <p class="jc-text">홈페이지의 완성은 오픈이 아니라, 오픈한 뒤 검색에서 발견되고 팀이 직접 운영할 수 있는 상태입니다.</p>
            </div>
            <div class="jc-web-compare">
                <div class="jc-web-compare__col">
                    <h3>화면만 완성한 홈페이지</h3>
                    <ul>
                        <li><x-jc.icon name="minus" />검색엔진과 AI가 중요한 내용을 읽지 못합니다.</li>
                        <li><x-jc.icon name="minus" />광고를 시작한 뒤에야 전환 측정이 빠졌다는 사실을 알게 됩니다.</li>
                        <li><x-jc.icon name="minus" />새 페이지를 만들 때마다 제작사에 요청해야 합니다.</li>
                        <li><x-jc.icon name="minus" />도메인·서버·관리자 책임이 불명확해 사이트를 통제하기 어렵습니다.</li>
                    </ul>
                </div>
                <div class="jc-web-compare__col jc-web-compare__col--on">
                    <h3>제이커브가 만드는 홈페이지</h3>
                    <ul>
                        <li><x-jc.icon name="check" />제목·설명·사이트맵·구조화 데이터를 오픈 전에 갖춥니다.</li>
                        <li><x-jc.icon name="check" />문의 제출과 전화·메일 클릭을 이벤트로 기록합니다.</li>
                        <li><x-jc.icon name="check" />운영자가 글과 기본 정보를 직접 수정합니다.</li>
                        <li><x-jc.icon name="check" />계정·권한·백업을 체크리스트로 인수인계합니다.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ⑤ 서비스 범위 --}}
    <section id="lp-services" class="jc-section jc-bg-fog" aria-labelledby="lp-services-title">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">SERVICES</span>
                    <h2 id="lp-services-title" class="jc-display jc-h2">어떤 홈페이지를<br>만드나요?</h2>
                </div>
                <p class="jc-text">목적이 다르면 필요한 페이지와 기능도 달라집니다. 정해진 틀에 내용을 끼워 맞추지 않고, 사업과 운영 방식에 맞는 범위부터 정합니다.</p>
            </div>
            <ul class="jc-web-grid jc-web-grid--4">
                @foreach ($lpServices as $svc)
                    <li class="jc-web-item"><x-jc.icon :name="$svc['icon']" class="jc-web-item__ico" /><h3>{{ $svc['title'] }}</h3><p>{{ $svc['desc'] }}</p></li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ⑥ SEO 기본 설정 --}}
    <section id="lp-seo" class="jc-section jc-bg-dark jc-web-dark" aria-labelledby="lp-seo-title">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">SEO READY</span>
                    <h2 id="lp-seo-title" class="jc-display jc-h2">검색엔진이 읽는 조건을<br>오픈 전에 갖춥니다</h2>
                </div>
                <p class="jc-text">홈페이지를 만들었다고 검색에 나오지는 않습니다. 검색엔진이 페이지를 발견하고 이해할 수 있는 기술 조건을 제작 단계부터 넣습니다.</p>
            </div>
            <ol class="jc-web-checks">
                @foreach ($lpSeoItems as $i => $item)
                    <li><span class="jc-web-checks__no" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span><div><h3>{{ $item['title'] }}</h3><p>{{ $item['desc'] }}</p></div></li>
                @endforeach
            </ol>
            <div class="jc-web-after">
                <h3>오픈 뒤 계속 확인합니다</h3>
                <ul class="jc-chips">
                    @foreach ($lpSeoAfter as $a)
                        <li>{{ $a }}</li>
                    @endforeach
                </ul>
                <p class="jc-web-note">색인 시점과 순위는 검색엔진이 결정합니다. 사이트 제작은 검색 가능한 기반을 만드는 일이며, 실제 성과에는 콘텐츠와 지속적인 운영이 필요합니다.</p>
            </div>
        </div>
    </section>

    {{-- ⑦ GEO 기본 설정 --}}
    <section id="lp-geo" class="jc-section" aria-labelledby="lp-geo-title">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">GEO READY</span>
                    <h2 id="lp-geo-title" class="jc-display jc-h2">AI가 회사를 정확히<br>설명할 수 있게</h2>
                </div>
                <p class="jc-text">고객은 이제 검색창뿐 아니라 AI에게 먼저 묻습니다. 사람 눈에 잘 보이는 페이지라도 AI가 수집하는 과정에서 핵심 내용이 빠질 수 있어, 세 가지를 순서대로 확인합니다.</p>
            </div>
            <ol class="jc-web-geosteps">
                @foreach ($lpGeoSteps as $s)
                    <li><span class="jc-web-geosteps__no" aria-hidden="true">{{ $s['no'] }}</span><h3>{{ $s['title'] }}</h3><p>{{ $s['desc'] }}</p></li>
                @endforeach
            </ol>
            <ul class="jc-web-grid jc-web-grid--3">
                @foreach ($lpGeoItems as $item)
                    <li class="jc-web-item"><h3>{{ $item['title'] }}</h3><p>{{ $item['desc'] }}</p></li>
                @endforeach
            </ul>
            {{-- 닥터SEO — 제이커브가 운영하는 SEO·GEO 전문 브랜드(docseo.co.kr, 제스토 12/8 지시). 설명은 그 사이트 첫 화면·GEO 페이지 문구 --}}
            <aside class="jc-web-drseo" aria-labelledby="lp-drseo">
                <div>
                    <span class="jc-web-tag jc-web-tag--blue">SEO·GEO 전문 브랜드</span>
                    <h3 id="lp-drseo">더 깊은 SEO·GEO는 닥터SEO(Dr.Seo)에서</h3>
                    <p>닥터SEO는 제이커브인터렉티브가 운영하는 SEO·GEO 전문 컨설팅 브랜드입니다. 구글·네이버 SEO, 병원·쇼핑몰 GEO, 백링크를 다루고, 사이트 주소를 넣으면 무료 진단을 받아 볼 수 있습니다. 홈페이지를 만든 뒤 검색 유입을 본격적으로 키울 때 이어서 진행합니다.</p>
                </div>
                <a class="jc-btn jc-btn--line" href="https://docseo.co.kr/" target="_blank" rel="noopener" data-lp-cta="drseo">닥터SEO 바로가기<x-jc.icon name="external" /></a>
            </aside>
            <p class="jc-small jc-web-geo__note">GEO는 생성형 AI의 특정 답변에 노출·인용되는 것을 보장하지 않습니다.</p>
        </div>
    </section>

    {{-- ⑧ 실제 노출 화면 — 2026-12-08 구글 실제 캡처(개인 맞춤 끔). 적용 항목은 partials/jc/head · schema-faq · routes(seo.sitemap·seo.rss·seo.llms) 에 실제로 있는 것 --}}
    <section id="lp-proof" class="jc-section jc-bg-fog" aria-labelledby="lp-proof-title">
        <div class="jc-wrap jc-web-proof">
            <figure class="jc-web-proof__art">
                <div class="jc-web-serp jc-web-serp--lg">
                    <div class="jc-web-serp__bar" aria-hidden="true"><x-jc.icon name="search" /><span>네이버 SEO 업체</span></div>
                    <img src="{{ $lpImg('proof-google-ai-overview.webp') }}" srcset="{{ $lpImg('proof-google-ai-overview-700.webp') }} 700w, {{ $lpImg('proof-google-ai-overview.webp') }} 1400w" sizes="(max-width: 1080px) calc(100vw - 40px), 680px" alt="구글에서 ‘네이버 SEO 업체’를 검색한 실제 화면. AI 개요가 ‘네이버 SEO 업체를 고를 때는 웹사이트 기술 최적화와 네이버 채널 최적화 중 어디에 강한지 먼저 구분하는 것이 좋아요’라고 답하고, ‘주요 네이버 SEO·검색 최적화 업체’ 목록에서 ‘제이커브: 구글·네이버 검색엔진 최적화와 키워드 분석·컨설팅을 진행하는 곳이에요’ 줄이 파란 테두리로 표시돼 있다. 다른 업체 줄은 흐리게 가려져 있다" width="1400" height="700" loading="lazy" decoding="async">
                </div>
                <figcaption class="jc-small">실제 구글 화면 · 2026-12-08 캡처(개인 맞춤 검색 끔) · 다른 업체 정보 가림</figcaption>
            </figure>
            <div class="jc-web-proof__body">
                <span class="jc-label">PROOF</span>
                <h2 id="lp-proof-title" class="jc-display jc-h2">이 사이트부터<br>같은 방식으로 만들었습니다</h2>
                <p class="jc-text">2026년 12월 8일 구글에서 「네이버 SEO 업체」를 검색했을 때, AI 개요가 소개한 업체 목록에 제이커브가 들어 있습니다. 회사 이름이 아닌 일반 검색어에서 AI가 제이커브를 설명한 화면입니다.</p>
                <h3 class="jc-web-proof__sub">제이커브 사이트에 넣어 둔 것</h3>
                <ul class="jc-web-ticks">
                    <li><x-jc.icon name="check" />모든 페이지의 회사·사이트·페이지 구조화 데이터</li>
                    <li><x-jc.icon name="check" />서비스·자주 묻는 질문·위치 경로 구조화 데이터</li>
                    <li><x-jc.icon name="check" />페이지별 제목·설명과 대표 주소(canonical)</li>
                    <li><x-jc.icon name="check" />사이트맵·RSS와 AI용 안내 파일(llms.txt)</li>
                </ul>
                <div class="jc-btns">
                    <a class="jc-btn jc-btn--black jc-btn--md" href="https://www.google.com/search?q={{ urlencode('네이버 SEO 업체') }}" target="_blank" rel="noopener nofollow" data-lp-cta="proof-google">구글에서 직접 확인<x-jc.icon name="external" /></a>
                    <a class="jc-btn jc-btn--line jc-btn--md" href="{{ route('seo.check') }}" data-lp-cta="proof-seocheck">내 사이트 무료 진단</a>
                </div>
                <p class="jc-small">검색 결과와 AI 답변은 시점·위치·이용자에 따라 달라지며, 같은 결과를 보장하지 않습니다.</p>
            </div>
        </div>
    </section>

    {{-- ⑨ 고객 후기 — 실제 후기가 있을 때만 나온다($lpReviews) --}}
    @if (count($lpReviews) > 0)
        <section id="lp-reviews" class="jc-section" aria-labelledby="lp-reviews-title">
            <div class="jc-wrap">
                <div class="jc-head">
                    <div>
                        <span class="jc-label">CLIENT REVIEW</span>
                        <h2 id="lp-reviews-title" class="jc-display jc-h2">함께한 고객의 이야기</h2>
                    </div>
                </div>
                <ul class="jc-web-reviews">
                    @foreach ($lpReviews as $rv)
                        <li><blockquote><p>{{ $rv['text'] }}</p><footer><strong>{{ $rv['name'] }}</strong>@if (! empty($rv['role']))<span>{{ $rv['role'] }}</span>@endif</footer></blockquote></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ⑩ 선택 이유 --}}
    <section class="jc-section" aria-labelledby="lp-why">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">WHY J-CURVE</span>
                    <h2 id="lp-why" class="jc-display jc-h2">제이커브에 맡기는<br>여덟 가지 이유</h2>
                </div>
            </div>
            <ol class="jc-web-grid jc-web-grid--4 jc-web-reasons">
                @foreach ($lpReasons as $i => $r)
                    <li class="jc-web-item"><span class="jc-web-item__no" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span><h3>{{ $r['title'] }}</h3><p>{{ $r['desc'] }}</p></li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ⑪ 운영 지원 --}}
    <section class="jc-section jc-bg-fog jc-web-support" aria-labelledby="lp-support">
        <div class="jc-wrap">
            <span class="jc-label">OPERATION SUPPORT</span>
            <h2 id="lp-support" class="jc-display jc-h2">오픈과 운영에 필요한<br>기본까지 함께 준비합니다</h2>
            <ul class="jc-chips jc-web-support__chips">
                @foreach ($lpChips as $chip)
                    <li><x-jc.icon name="check" />{{ $chip }}</li>
                @endforeach
            </ul>
            <p class="jc-small">프로젝트마다 범위는 다르며, 제작물과 운영 책임은 계약 전에 구분해 안내합니다.</p>
        </div>
    </section>

    {{-- ⑫ 견적 구성 — 가격은 공개하지 않고 문의로 받는다 --}}
    <section id="lp-plans" class="jc-section" aria-labelledby="lp-plans-title">
        <div class="jc-wrap">
            <div class="jc-head">
                <div>
                    <span class="jc-label">ESTIMATE</span>
                    <h2 id="lp-plans-title" class="jc-display jc-h2">필요한 만큼만,<br>구성부터 정합니다</h2>
                </div>
                <p class="jc-text">정해진 가격표에 맞추지 않습니다. 가까운 구성을 고르고 문의를 남기면, 필요한 페이지와 기능을 확인한 뒤 견적서로 안내합니다.</p>
            </div>
            <ul class="jc-web-plans">
                @foreach ($lpPlans as $key => $plan)
                    <li class="jc-web-plan">
                        <span class="jc-web-plan__for">{{ $plan['for'] }}</span>
                        <h3>{{ $plan['name'] }}</h3>
                        <p class="jc-web-plan__price">견적 문의</p>
                        <p class="jc-web-plan__desc">{{ $plan['desc'] }}</p>
                        <ul class="jc-web-ticks">
                            @foreach ($plan['points'] as $pt)
                                <li><x-jc.icon name="check" />{{ $pt }}</li>
                            @endforeach
                        </ul>
                        <div class="jc-web-plan__btns">
                            <a class="jc-btn jc-btn--primary jc-btn--md" href="#lp-contact" data-lp-plan="{{ $key }}" data-lp-cta="plan-{{ $key }}">이 구성으로 견적 문의</a>
                            <button class="jc-web-plan__more" type="button" data-lp-plan-open="{{ $key }}" aria-haspopup="dialog">구성 자세히 보기<x-jc.icon name="plus" /></button>
                        </div>
                    </li>
                @endforeach
            </ul>
            <p class="jc-small jc-web-plans__note">구성은 범위를 가늠하기 위한 예시입니다. 실제 제작 범위와 금액은 상담 뒤 견적서로 안내합니다.</p>

            <div class="jc-web-factors">
                <h3>견적은 네 가지에 따라 달라집니다</h3>
                <ol>
                    @foreach ($lpFactors as $i => $f)
                        <li><span aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span><strong>{{ $f['title'] }}</strong><p>{{ $f['desc'] }}</p></li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ⑬ 제작 과정 + 준비물 --}}
    <section id="lp-process" class="jc-section jc-bg-fog" aria-labelledby="lp-process-title">
        <div class="jc-wrap jc-web-split">
            <div class="jc-web-split__side">
                <span class="jc-label">PROCESS</span>
                <h2 id="lp-process-title" class="jc-display jc-h2">상담부터<br>오픈·인수인계까지</h2>
                <p class="jc-text">디자인보다 먼저 구조를 정하고, 개발보다 먼저 운영 방식을 확인합니다.</p>
                <a class="jc-btn jc-btn--primary jc-btn--md" href="#lp-contact" data-lp-cta="process-contact">견적 문의하기<x-jc.icon name="arrow-right" /></a>
            </div>
            <ol class="jc-web-steps">
                @foreach ($lpSteps as $i => $s)
                    <li><span class="jc-web-steps__no" aria-hidden="true">{{ $i + 1 }}</span><div><h3>{{ $s[0] }}</h3><p>{{ $s[1] }}</p></div></li>
                @endforeach
            </ol>
        </div>
        <div class="jc-wrap jc-web-prep">
            <h3 class="jc-web-prep__title">준비하면 빨라지는 자료</h3>
            <ul class="jc-web-grid jc-web-grid--3">
                @foreach ($lpPrep as $i => $p)
                    <li class="jc-web-item jc-web-item--line"><span class="jc-web-item__no" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span><h4>{{ $p[0] }}</h4><p>{{ $p[1] }}</p></li>
                @endforeach
            </ul>
            <p class="jc-small">자료가 많지 않아도 괜찮습니다. 지금 가진 자료와 생각하는 방향부터 알려주시면 상담에서 함께 정리합니다.</p>
        </div>
    </section>

    {{-- ⑭ 자주 묻는 질문 --}}
    <section id="lp-faq" class="jc-section" aria-labelledby="lp-faq-title">
        <div class="jc-wrap jc-web-split jc-web-split--faq">
            <div class="jc-web-split__side">
                <span class="jc-label">FAQ</span>
                <h2 id="lp-faq-title" class="jc-display jc-h2">제작 전에<br>많이 묻는 질문</h2>
                <p class="jc-text">여기에 없는 질문은 문의에 남겨 주세요.</p>
            </div>
            <div class="jc-faq jc-web-faq">
                @foreach ($lpFaqs as $i => $f)
                    <details @if ($i === 0) open @endif><summary>{{ $f['q'] }}</summary><p>{{ $f['a'] }}</p></details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ⑮ 견적 문의 폼 — 기존 문의 저장(contact.store)으로 보낸다 --}}
    <section id="lp-contact" class="jc-section jc-bg-dark jc-web-dark jc-web-contact" aria-labelledby="lp-contact-title">
        <div class="jc-wrap jc-web-contact__in">
            <div class="jc-web-contact__side">
                <span class="jc-label">CONTACT</span>
                <h2 id="lp-contact-title" class="jc-display jc-h2">견적 문의</h2>
                <p class="jc-text">아이디어만 있어도 괜찮습니다. 필요한 페이지, 중요한 사용자 행동, 현재 사이트 유무를 아는 범위까지만 적어 주세요. 확인이 필요한 내용은 연락드릴 때 다시 묻겠습니다.</p>
                <ul class="jc-web-contact__ways">
                    <li><x-jc.icon name="phone" /><span>전화 상담</span><a href="tel:{{ $lpTel }}" data-lp-cta="contact-tel">{{ $lpTel }}</a></li>
                    <li><x-jc.icon name="kakao" /><span>카카오톡</span><a href="{{ $jcKakao ?: route('contact') }}" @if ($jcKakao) target="_blank" rel="noopener" @endif data-lp-cta="contact-kakao">카카오톡으로 문의</a></li>
                </ul>
                <ol class="jc-web-contact__next">
                    <li><strong>내용 확인</strong><span>목표와 필요한 범위, 확인할 자료를 검토합니다.</span></li>
                    <li><strong>추가 질문</strong><span>바로 제안하기보다 필요한 질문부터 드립니다.</span></li>
                    <li><strong>범위와 견적</strong><span>가능한 범위와 일정, 견적을 정리해 안내합니다.</span></li>
                </ol>
            </div>
            <div class="jc-web-formbox">
                @if ($lpSent)
                    <div class="jc-web-done" id="lp-done" role="status" aria-live="polite" tabindex="-1">
                        <x-jc.icon name="check" />
                        <h3>문의가 접수됐습니다</h3>
                        <p>내용을 확인한 뒤 남겨주신 연락처로 답변드리겠습니다. 급하시면 {{ $lpTel }}로 전화 주세요.</p>
                    </div>
                    {{-- GA4 문의 완료 전환(GTM 이 받음). 저장 성공 뒤 flash 로만 — 개인정보 넣지 않음 --}}
                    <script>window.dataLayer = window.dataLayer || [];window.dataLayer.push({ event: 'generate_lead', service_interest: @json(session('lead_service_interest', 'unknown')), form_type: 'lp-website' });</script>
                @else
                    <form class="jc-web-form" id="lp-form" method="POST" action="{{ route('contact.store', $lpUtm) }}">
                        @csrf
                        @honeypot
                        <input type="hidden" name="source" value="lp-website">
                        @if ($errors->any())
                            <p class="jc-web-form__err" role="alert" id="lp-form-error">입력한 내용을 다시 확인해 주세요.</p>
                        @endif
                        <div class="jc-web-form__row">
                            <label class="jc-web-field" for="lp-name"><span>이름 <b>필수</b></span>
                                <input class="jc-input jc-input--line" id="lp-name" name="name" type="text" value="{{ $lpOld('name') }}" autocomplete="name" required>
                                @error('name')<em role="alert">이름을 입력해 주세요.</em>@enderror
                            </label>
                            <label class="jc-web-field" for="lp-company"><span>회사명</span>
                                <input class="jc-input jc-input--line" id="lp-company" name="company" type="text" value="{{ $lpOld('company') }}" autocomplete="organization">
                                @error('company')<em role="alert">회사명은 255자 이내로 입력해 주세요.</em>@enderror
                            </label>
                        </div>
                        <div class="jc-web-form__row">
                            <label class="jc-web-field" for="lp-phone"><span>연락처 <b>필수</b></span>
                                <input class="jc-input jc-input--line" id="lp-phone" name="phone" type="tel" value="{{ $lpOld('phone') }}" autocomplete="tel" inputmode="tel" required>
                                @error('phone')<em role="alert">연락처를 입력해 주세요.</em>@enderror
                            </label>
                            <label class="jc-web-field" for="lp-email"><span>이메일 <b>필수</b></span>
                                <input class="jc-input jc-input--line" id="lp-email" name="email" type="email" value="{{ $lpOld('email') }}" autocomplete="email" required>
                                @error('email')<em role="alert">이메일 주소를 확인해 주세요.</em>@enderror
                            </label>
                        </div>
                        <div class="jc-web-form__row">
                            <label class="jc-web-field" for="lp-interest"><span>문의 분야</span>
                                <select class="jc-input jc-input--line" id="lp-interest" name="service_interest" required>
                                    <option value="wordpress" @selected($lpOld('service_interest', 'wordpress') === 'wordpress')>홈페이지 제작</option>
                                    <option value="seo" @selected($lpOld('service_interest') === 'seo')>SEO · GEO 최적화</option>
                                    <option value="other" @selected($lpOld('service_interest') === 'other')>둘 다 · 아직 모르겠음</option>
                                </select>
                                @error('service_interest')<em role="alert">문의 분야를 선택해 주세요.</em>@enderror
                            </label>
                            <label class="jc-web-field" for="lp-plan"><span>생각하는 구성</span>
                                <select class="jc-input jc-input--line" id="lp-plan" name="plan">
                                    <option value="">아직 모르겠음</option>
                                    @foreach ($lpPlans as $key => $plan)
                                        <option value="{{ $key }}" @selected($lpOld('plan') === $key)>{{ $plan['name'] }} — {{ $plan['for'] }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                        <label class="jc-web-field" for="lp-message"><span>내용 <b>필수</b></span>
                            <textarea class="jc-input jc-input--line jc-web-textarea" id="lp-message" name="message" rows="6" maxlength="2000" placeholder="업종, 필요한 페이지와 기능, 참고 사이트, 희망 일정 등 아는 범위까지만 적어 주세요." required>{{ $lpOld('message') }}</textarea>
                            @error('message')<em role="alert">내용을 2,000자 이내로 입력해 주세요.</em>@enderror
                        </label>
                        @if (config('services.turnstile.site_key') && config('services.turnstile.secret_key'))
                            <div class="jc-web-field">
                                <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-language="ko"></div>
                                @error('cf-turnstile-response')<em role="alert">{{ $message }}</em>@enderror
                            </div>
                            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                        @endif
                        {{-- 동의 안내 문구는 개인정보처리방침(pages/privacy) 1·3항과 같은 내용 --}}
                        <div class="jc-web-consent">
                            <label for="lp-agree"><input id="lp-agree" name="privacy_agree" type="checkbox" value="1" @checked($lpOld('privacy_agree') !== '') required><span>개인정보 수집·이용에 동의합니다 <b>필수</b></span></label>
                            @error('privacy_agree')<em role="alert">개인정보 수집·이용에 동의해 주세요.</em>@enderror
                            <details>
                                <summary>내용 보기</summary>
                                <dl>
                                    <dt>수집 항목</dt><dd>이름, 연락처, 이메일, 회사명(선택), 문의 내용</dd>
                                    <dt>이용 목적</dt><dd>상담 응대와 문의 회신</dd>
                                    <dt>보유 기간</dt><dd>수집·이용 목적이 달성된 뒤 지체 없이 파기합니다. 관련 법령에 따라 보존할 필요가 있으면 그 기간 동안 보관합니다.</dd>
                                    <dt>동의 거부</dt><dd>동의하지 않을 수 있으며, 이 경우 문의 접수가 제한됩니다.</dd>
                                </dl>
                                <a href="{{ route('privacy') }}">개인정보처리방침 전체 보기</a>
                            </details>
                        </div>
                        <button class="jc-btn jc-btn--primary jc-web-form__submit" type="submit" data-lp-cta="form-submit">견적 문의 보내기<x-jc.icon name="arrow-right" /></button>
                    </form>
                @endif
            </div>
        </div>
    </section>

    {{-- 떠 있는 상담 버튼 — PC 는 오른쪽 세로 메뉴, 모바일은 아래 고정 막대(카카오 떠 있는 버튼은 모바일에서 이 막대가 대신한다) --}}
    <nav class="jc-web-quick" aria-label="빠른 상담">
        <a href="#lp-contact" data-lp-cta="quick-contact"><x-jc.icon name="mail" /><span>견적 문의</span></a>
        <a href="tel:{{ $lpTel }}" data-lp-cta="quick-tel"><x-jc.icon name="phone" /><span>전화 상담</span></a>
        <a href="#lp-faq" data-lp-cta="quick-faq"><x-jc.icon name="info" /><span>자주 묻는 질문</span></a>
    </nav>
    <nav class="jc-web-bar" aria-label="빠른 상담">
        <a class="jc-web-bar__main" href="#lp-contact" data-lp-cta="bar-contact"><x-jc.icon name="mail" />견적 문의</a>
        <a href="tel:{{ $lpTel }}" data-lp-cta="bar-tel"><x-jc.icon name="phone" />전화</a>
        <a href="{{ $jcKakao ?: route('contact') }}" @if ($jcKakao) target="_blank" rel="noopener" @endif data-lp-cta="bar-kakao"><x-jc.icon name="kakao" />카카오</a>
    </nav>

    {{-- 구성 상세 창 — 카드의 「구성 자세히 보기」로 연다(public/js/jc-web.js) --}}
    <dialog class="jc-web-dialog" id="lp-plan-dialog" aria-labelledby="lp-plan-dialog-title">
        <div class="jc-web-dialog__head">
            <div class="jc-web-dialog__tabs" role="tablist" aria-label="구성 선택">
                @foreach ($lpPlans as $key => $plan)
                    <button type="button" role="tab" id="lp-plan-tab-{{ $key }}" aria-controls="lp-plan-panel-{{ $key }}" aria-selected="false" data-lp-plan-tab="{{ $key }}">{{ $plan['name'] }}</button>
                @endforeach
            </div>
            <button class="jc-web-dialog__close" type="button" data-lp-dialog-close aria-label="닫기"><x-jc.icon name="close" /></button>
        </div>
        <div class="jc-web-dialog__body">
            <span class="jc-label">DETAILS</span>
            <h2 id="lp-plan-dialog-title" class="jc-display">구성 상세</h2>
            @foreach ($lpPlans as $key => $plan)
                <div class="jc-web-dialog__panel" role="tabpanel" id="lp-plan-panel-{{ $key }}" aria-labelledby="lp-plan-tab-{{ $key }}" data-lp-plan-panel="{{ $key }}" data-lp-plan-name="{{ $plan['name'] }}" hidden>
                    <p class="jc-web-dialog__for">{{ $plan['for'] }} — {{ $plan['desc'] }}</p>
                    <ol>
                        @foreach ($plan['details'] as $i => $d)
                            <li><span aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span><div><h3>{{ $d[0] }}</h3><p>{{ $d[1] }}</p></div></li>
                        @endforeach
                    </ol>
                </div>
            @endforeach
            <p class="jc-small">구성은 예시이며 실제 범위와 금액은 상담 뒤 견적서로 안내합니다.</p>
        </div>
        <div class="jc-web-dialog__foot">
            <p><span>선택한 구성</span><strong data-lp-plan-current></strong><em>견적 문의</em></p>
            <a class="jc-btn jc-btn--primary jc-btn--md" href="#lp-contact" data-lp-plan-apply data-lp-cta="dialog-contact">이 구성으로 견적 문의<x-jc.icon name="arrow-right" /></a>
        </div>
    </dialog>
</div>
    <script src="{{ asset('js/jc-web.js') }}?v={{ @filemtime(public_path('js/jc-web.js')) }}" defer></script>
@endsection
