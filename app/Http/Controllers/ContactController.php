<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\VerifiesTurnstile;
use App\Models\Lead;
use App\Services\LeadAlert;
use App\Services\Leads\ContactUtm;
use App\Services\Seo\Publishing\PreservedPaths;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

use function Illuminate\Support\defer;

class ContactController extends Controller
{
    use VerifiesTurnstile;

    private const SERVICE_INTERESTS = [
        'performance-marketing',
        'cpa-marketing',
        'cpa-insurance',
        'reward-advertiser',
        'reward-publisher',
        'seo',
        'geo',
        'naver-place',
        'naver-shopping',
        'offerwall',
        'wordpress',
        'rankfree',
        'boostingshop',
        'leadbay',
        'call2sale',
        'marketing-support',
        'other',
    ];

    /**
     * 광고 랜딩에서 보낸 문의 표시(source). 화면이 값을 보내지만 여기 적힌 것만 인정한다.
     * 접수 뒤 되돌아갈 곳은 받은 값이 아니라 이 목록의 라우트 이름으로만 정한다(받은 값을 주소로 쓰지 않는다 — 다른 사이트로 보내기 방지).
     */
    private const LANDING_SOURCES = [
        'lp-website' => ['route' => 'lp.website', 'anchor' => 'lp-contact', 'label' => '홈페이지 제작 랜딩'],
        'lp-seo' => ['route' => 'lp.seo', 'anchor' => 'lp-contact', 'label' => 'SEO·GEO·플레이스 광고 랜딩'],
        'svc-seo' => ['route' => 'services.show', 'parameters' => ['slug' => 'seo'], 'anchor' => 'svc-contact', 'label' => 'SEO 서비스 페이지'],
        'svc-seo-aeo' => ['route' => 'services.seo.aeo', 'anchor' => 'svc-contact', 'label' => 'AEO 서비스 페이지'],
        'svc-seo-geo' => ['route' => 'services.seo.geo', 'anchor' => 'svc-contact', 'label' => 'GEO 서비스 페이지'],
        'svc-seo-naver' => ['route' => 'services.seo.naver', 'anchor' => 'svc-contact', 'label' => '네이버 SEO 서비스 페이지'],
        'svc-seo-technical' => ['route' => 'services.seo.technical', 'anchor' => 'svc-contact', 'label' => '구글 SEO 서비스 페이지'],
        'svc-seo-migration' => ['route' => 'services.seo.migration', 'anchor' => 'svc-contact', 'label' => 'SEO 마이그레이션 서비스 페이지'],
        'svc-seo-ai-visibility' => ['route' => 'services.seo.ai-visibility', 'anchor' => 'svc-contact', 'label' => 'AI 검색 노출 모니터링 서비스 페이지'],
        'svc-seo-brand-analysis' => ['route' => 'services.seo.brand-analysis', 'anchor' => 'svc-contact', 'label' => '브랜드 검색 분석 서비스 페이지'],
        // 먼저 파는 상품 4종(2026-12-14 제코) — 플레이스·쇼핑 상위노출, 리워드, 오퍼월 화면 안 문의 폼
        'svc-naver-place' => ['route' => 'services.seo.sub', 'parameters' => ['sub' => 'naver-place'], 'anchor' => 'svc-contact', 'label' => '네이버 플레이스 상위노출 페이지'],
        'svc-naver-shopping' => ['route' => 'services.seo.sub', 'parameters' => ['sub' => 'naver-shopping'], 'anchor' => 'svc-contact', 'label' => '네이버 쇼핑 상위노출 페이지'],
        'svc-reward' => ['route' => 'services.show', 'parameters' => ['slug' => 'reward-network'], 'anchor' => 'svc-contact', 'label' => '리워드 네트워크 페이지'],
        'svc-offerwall' => ['route' => 'services.show', 'parameters' => ['slug' => 'offerwall'], 'anchor' => 'svc-contact', 'label' => '오퍼월 페이지'],
    ];

    /** 랜딩의 「생각하는 구성」 선택값 → 담당자가 읽을 이름. 목록에 없는 값은 버린다. */
    private const LANDING_PLANS = [
        'intro' => '소개형',
        'sales' => '영업·문의형',
        'content' => '검색·콘텐츠형',
        'custom' => '맞춤 개발',
    ];

    /** SEO 광고 랜딩의 관심 서비스 선택값 → 담당자가 읽을 이름. */
    private const LANDING_TOPICS = [
        'google' => '구글 상위노출(SEO)',
        'geo' => 'AI 검색 노출(GEO)',
        'place' => '네이버 플레이스',
        'all' => '전부·미정',
    ];

    public function show(): View
    {
        return view('contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $landing = $this->landingSource($request);
        $isSeoLanding = $request->input('source') === 'lp-seo';

        // 랜딩 폼은 연락처와 개인정보 동의를 「필수」로 안내하므로 서버에서도 같게 본다. 일반 문의(/contact)는 예전 그대로다.
        // 입력 오류로 되돌아갈 곳도 브라우저가 보낸 Referer 를 그대로 쓰지 않고 우리가 정한 주소로만 잡는다
        // (다른 사이트로 보내기 방지 + Referer 가 없을 때 홈으로 튕겨 입력한 내용을 잃는 문제 — 검증 SEO-SVC-01 D).
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'company' => ['nullable', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'phone' => [$landing ? 'required' : 'nullable', 'string', 'max:50'],
                'service_interest' => ['required', Rule::in(self::SERVICE_INTERESTS)],
                'message' => [$isSeoLanding ? 'nullable' : 'required', 'string', 'max:2000'],
            ] + ($landing ? ['privacy_agree' => ['accepted']] : []) + ($isSeoLanding ? [
                'site' => ['nullable', 'string', 'max:255'],
                'topic' => ['nullable', Rule::in(array_keys(self::LANDING_TOPICS))],
            ] : []));

            $this->verifyTurnstile($request);
        } catch (ValidationException $e) {
            throw $e->redirectTo($this->errorReturnUrl($request, $landing));
        }

        $storedUtm = $request->session()->get(ContactUtm::SESSION_KEY, []);
        $storedUtm = is_array($storedUtm) ? $storedUtm : [];
        $utm = array_replace($storedUtm, ContactUtm::fromQuery($request));

        $lead = new Lead;
        $lead->name = $validated['name'];
        $lead->company = $validated['company'] ?? null;
        $lead->email = $validated['email'];
        $lead->phone = $validated['phone'] ?? null;
        $lead->service_interest = $validated['service_interest'];
        $message = $validated['message'] ?? '(남긴 말 없음)';
        $lead->message = $landing ? $this->landingTag($request, $landing)."\n".$message : $message;
        $lead->utm = $utm === [] ? null : $utm;
        $lead->status = 'new';
        $lead->save();

        $request->session()->forget(ContactUtm::SESSION_KEY);

        // 새 문의 슬랙 알림 — 응답을 보낸 뒤에 보내고, 실패해도 접수는 그대로 끝난다(웹훅 주소가 없으면 건너뜀)
        $alert = app(LeadAlert::class);
        if ($alert->enabled()) {
            // 출처에는 허용표의 문구만 넣는다. 사이트·매장 이름 같은 자유 입력은 슬랙으로 보내지 않는다.
            $alertSource = $landing ? trim($this->landingTag($request, $landing, false), '[]') : '일반 문의';
            defer(fn () => $alert->send($lead, $alertSource));
        }

        // 랜딩에서 보낸 문의는 그 랜딩의 폼 자리로 되돌려 접수 안내를 바로 보여 준다
        $redirect = $landing
            ? redirect()->to($this->landingUrl($landing))
            : redirect()->route('contact');

        return $redirect
            ->with('status', 'inquiry-received')
            ->with('lead_service_interest', $validated['service_interest']);
    }

    /**
     * @return array{route: string, parameters?: array<string, string>, anchor: string, label: string}|null
     */
    private function landingSource(Request $request): ?array
    {
        $source = $request->input('source');

        return is_string($source) ? (self::LANDING_SOURCES[$source] ?? null) : null;
    }

    /**
     * 랜딩·서비스 화면의 폼 자리 주소. 받은 값이 아니라 허용표의 라우트 이름으로만 만든다.
     *
     * @param  array{route: string, parameters?: array<string, string>, anchor: string, label: string}  $landing
     */
    private function landingUrl(array $landing): string
    {
        return PreservedPaths::path(route($landing['route'], $landing['parameters'] ?? [], false)).'#'.$landing['anchor'];
    }

    /**
     * 입력 오류 때 되돌아갈 주소.
     * - 랜딩·서비스 폼: 그 화면의 폼 자리(Referer 와 무관).
     * - 일반 문의: Referer 가 같은 사이트일 때만 그 화면의 경로·쿼리로(주소 전체를 믿지 않고 경로만 꺼내 우리 사이트 안에서 다시 만든다),
     *   없거나 다른 사이트면 문의 화면으로.
     *
     * @param  array{route: string, parameters?: array<string, string>, anchor: string, label: string}|null  $landing
     */
    private function errorReturnUrl(Request $request, ?array $landing): string
    {
        if ($landing) {
            return $this->landingUrl($landing);
        }

        $referer = $request->headers->get('referer');
        $parts = is_string($referer) ? parse_url($referer) : false;

        if (
            is_array($parts)
            && in_array(strtolower((string) ($parts['scheme'] ?? '')), ['http', 'https'], true)
            && strcasecmp((string) ($parts['host'] ?? ''), $request->getHost()) === 0
        ) {
            $path = (string) ($parts['path'] ?? '/');

            // 「//다른사이트」·역슬래시처럼 브라우저가 다른 사이트로 읽을 수 있는 경로는 쓰지 않는다
            if (str_starts_with($path, '/') && ! str_starts_with($path, '//') && ! str_contains($path, '\\')) {
                return $path.(isset($parts['query']) ? '?'.$parts['query'] : '');
            }
        }

        return PreservedPaths::path(route('contact', [], false));
    }

    /**
     * 담당자가 어느 랜딩·어느 구성으로 들어온 문의인지 알 수 있게 문의 내용 맨 앞에 붙이는 한 줄.
     *
     * @param  array{route: string, parameters?: array<string, string>, anchor: string, label: string}  $landing
     */
    private function landingTag(Request $request, array $landing, bool $includeSite = true): string
    {
        if ($request->input('source') === 'lp-seo') {
            $parts = [$landing['label']];
            $topic = $request->input('topic');
            $topicLabel = is_string($topic) ? (self::LANDING_TOPICS[$topic] ?? null) : null;
            if ($topicLabel !== null) {
                $parts[] = '관심: '.$topicLabel;
            }

            $site = $request->input('site');
            if ($includeSite && is_string($site)) {
                // 표시 줄은 한 줄·대괄호 한 쌍만 허용한다. 제어 문자와 유니코드 줄 구분자도 공백으로 만든다.
                $site = preg_replace('/\p{C}/u', ' ', trim($site)) ?? '';
                $site = str_replace(['[', ']'], '', $site);
                $site = trim(preg_replace('/\s+/u', ' ', $site) ?? '');
                if ($site !== '') {
                    $parts[] = '사이트: '.$site;
                }
            }

            return '['.implode(' · ', $parts).']';
        }

        $plan = $request->input('source') === 'lp-website' ? $request->input('plan') : null;
        $planLabel = is_string($plan) ? (self::LANDING_PLANS[$plan] ?? null) : null;

        return '['.$landing['label'].($planLabel ? ' · 구성: '.$planLabel : '').']';
    }
}
