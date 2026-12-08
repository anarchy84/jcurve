<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ContactController extends Controller
{
    private const SERVICE_INTERESTS = [
        'performance-marketing',
        'cpa-marketing',
        'cpa-insurance',
        'reward-advertiser',
        'reward-publisher',
        'seo',
        'wordpress',
        'rankfree',
        'boostingshop',
        'leadbay',
        'call2sale',
        'marketing-support',
        'other',
    ];

    private const UTM_KEYS = [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
    ];

    private const UTM_SESSION_KEY = 'contact.utm';

    /**
     * 광고 랜딩에서 보낸 문의 표시(source). 화면이 값을 보내지만 여기 적힌 것만 인정한다.
     * 접수 뒤 되돌아갈 곳은 받은 값이 아니라 이 목록의 라우트 이름으로만 정한다(받은 값을 주소로 쓰지 않는다 — 다른 사이트로 보내기 방지).
     */
    private const LANDING_SOURCES = [
        'lp-website' => ['route' => 'lp.website', 'anchor' => 'lp-contact', 'label' => '홈페이지 제작 랜딩'],
    ];

    /** 랜딩의 「생각하는 구성」 선택값 → 담당자가 읽을 이름. 목록에 없는 값은 버린다. */
    private const LANDING_PLANS = [
        'intro' => '소개형',
        'sales' => '영업·문의형',
        'content' => '검색·콘텐츠형',
        'custom' => '맞춤 개발',
    ];

    public function show(Request $request): View
    {
        $utm = $this->utmFromQuery($request);

        if ($utm !== []) {
            $storedUtm = $request->session()->get(self::UTM_SESSION_KEY, []);
            $storedUtm = is_array($storedUtm) ? $storedUtm : [];

            $request->session()->put(self::UTM_SESSION_KEY, array_replace($storedUtm, $utm));
        }

        return view('contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $landing = $this->landingSource($request);

        // 랜딩 폼은 연락처와 개인정보 동의를 「필수」로 안내하므로 서버에서도 같게 본다. 일반 문의(/contact)는 예전 그대로다.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => [$landing ? 'required' : 'nullable', 'string', 'max:50'],
            'service_interest' => ['required', Rule::in(self::SERVICE_INTERESTS)],
            'message' => ['required', 'string', 'max:2000'],
        ] + ($landing ? ['privacy_agree' => ['accepted']] : []));

        $this->verifyTurnstile($request);

        $storedUtm = $request->session()->get(self::UTM_SESSION_KEY, []);
        $storedUtm = is_array($storedUtm) ? $storedUtm : [];
        $utm = array_replace($storedUtm, $this->utmFromQuery($request));

        $lead = new Lead;
        $lead->name = $validated['name'];
        $lead->company = $validated['company'] ?? null;
        $lead->email = $validated['email'];
        $lead->phone = $validated['phone'] ?? null;
        $lead->service_interest = $validated['service_interest'];
        $lead->message = $landing ? $this->landingTag($request, $landing)."\n".$validated['message'] : $validated['message'];
        $lead->utm = $utm === [] ? null : $utm;
        $lead->status = 'new';
        $lead->save();

        $request->session()->forget(self::UTM_SESSION_KEY);

        // 랜딩에서 보낸 문의는 그 랜딩의 폼 자리로 되돌려 접수 안내를 바로 보여 준다
        $redirect = $landing
            ? redirect()->to(route($landing['route']).'#'.$landing['anchor'])
            : redirect()->route('contact');

        return $redirect
            ->with('status', 'inquiry-received')
            ->with('lead_service_interest', $validated['service_interest']);
    }

    /**
     * @return array{route: string, anchor: string, label: string}|null
     */
    private function landingSource(Request $request): ?array
    {
        $source = $request->input('source');

        return is_string($source) ? (self::LANDING_SOURCES[$source] ?? null) : null;
    }

    /**
     * 담당자가 어느 랜딩·어느 구성으로 들어온 문의인지 알 수 있게 문의 내용 맨 앞에 붙이는 한 줄.
     *
     * @param  array{route: string, anchor: string, label: string}  $landing
     */
    private function landingTag(Request $request, array $landing): string
    {
        $plan = $request->input('plan');
        $planLabel = is_string($plan) ? (self::LANDING_PLANS[$plan] ?? null) : null;

        return '['.$landing['label'].($planLabel ? ' · 구성: '.$planLabel : '').']';
    }

    /**
     * 클라우드플레어 Turnstile 서버 확인. 키가 둘 다 있을 때만 확인한다(없으면 예전처럼 통과).
     * 클라우드플레어가 응답하지 않을 때도 막는다(봇 막기가 목적).
     */
    private function verifyTurnstile(Request $request): void
    {
        $siteKey = config('services.turnstile.site_key');
        $secret = config('services.turnstile.secret_key');
        if (! $siteKey || ! $secret) {
            return;
        }

        $token = (string) $request->input('cf-turnstile-response', '');
        $ok = false;
        if ($token !== '' && strlen($token) <= 2048) {
            try {
                $ok = (bool) Http::asForm()->timeout(8)
                    ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                        'secret' => $secret,
                        'response' => $token,
                        'remoteip' => $request->ip(),
                    ])->json('success', false);
            } catch (\Throwable) {
                $ok = false;
            }
        }

        if (! $ok) {
            throw ValidationException::withMessages([
                'cf-turnstile-response' => '자동 입력 방지 확인을 마친 뒤 다시 보내 주세요.',
            ]);
        }
    }

    /**
     * @return array<string, string>
     */
    private function utmFromQuery(Request $request): array
    {
        $utm = [];

        foreach (self::UTM_KEYS as $key) {
            $value = $request->query($key);

            if (! is_string($value) || trim($value) === '') {
                continue;
            }

            $utm[$key] = mb_substr(trim($value), 0, 255);
        }

        return $utm;
    }
}
