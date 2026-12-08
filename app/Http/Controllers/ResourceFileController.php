<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\VerifiesTurnstile;
use App\Models\Lead;
use App\Models\ResourceFile;
use App\Services\Leads\LeadNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * PDF 자료실 (2026-11-11 회원 전용 → 2026-12-08 「연락처 남기면 받기」로 변경, 제코 지시).
 * - 비회원: 이름·회사명·이메일·연락처 + 개인정보 동의를 남기면(리드 저장) 고른 자료를 이 브라우저 세션에서 받을 수 있다.
 * - 회원(로그인): 가입 때 정보를 남겼으므로 예전처럼 바로 받는다.
 * - 파일은 비공개 폴더(storage/app/private)에 있고, 받기 주소는 세션 확인을 거쳐서만 파일을 내준다.
 *   그래서 받기 주소를 남에게 보내도, 그 사람은 연락처를 남기기 전에는 받을 수 없다.
 */
class ResourceFileController extends Controller
{
    use VerifiesTurnstile;

    /** 연락처를 남긴 뒤 이 세션에서 받을 수 있게 된 자료 번호 목록 */
    public const UNLOCK_SESSION_KEY = 'resources.unlocked';

    /** 문의 폼과 같은 UTM 세션 키를 쓴다(광고로 들어온 경로를 리드에 남기기 위해) */
    private const UTM_SESSION_KEY = 'contact.utm';

    private const UTM_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];

    public function index(Request $request): View
    {
        // 회원이 「로그인」 링크로 로그인한 뒤 이 목록으로 돌아오게 한다.
        if (! $request->user()) {
            redirect()->setIntendedUrl(route('resources.index'));
        }

        $utm = $this->utmFromQuery($request);
        if ($utm !== []) {
            $stored = $request->session()->get(self::UTM_SESSION_KEY, []);
            $request->session()->put(self::UTM_SESSION_KEY, array_replace(is_array($stored) ? $stored : [], $utm));
        }

        return view('resources.index', [
            'files' => ResourceFile::published()->orderByDesc('id')->paginate(30),
            'unlocked' => $this->unlockedIds($request),
        ]);
    }

    /**
     * 연락처 남기기 → 리드 저장 → 고른 자료를 이 세션에서 받을 수 있게 연다.
     */
    public function requestAccess(Request $request, LeadNotifier $notifier): RedirectResponse
    {
        $validated = $request->validate([
            'resource_ids' => ['required', 'array', 'min:1', 'max:20'],
            'resource_ids.*' => ['integer', Rule::exists('resource_files', 'id')->where('is_published', true)],
            'name' => ['required', 'string', 'max:100'],
            'company' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{8,30}$/'],
            'privacy_agree' => ['accepted'],
            'marketing_agree' => ['nullable', 'boolean'],
        ], [
            'resource_ids.required' => '받을 자료를 하나 이상 골라 주세요.',
            'resource_ids.min' => '받을 자료를 하나 이상 골라 주세요.',
            'resource_ids.*.exists' => '지금은 받을 수 없는 자료가 포함되어 있습니다. 목록을 새로 고친 뒤 다시 골라 주세요.',
            'resource_ids.*.integer' => '받을 자료를 다시 골라 주세요.',
            'name.required' => '이름을 입력해 주세요.',
            'name.max' => '이름은 100자 이하로 입력해 주세요.',
            'company.required' => '회사명(병원명)을 입력해 주세요.',
            'company.max' => '회사명은 150자 이하로 입력해 주세요.',
            'email.required' => '이메일을 입력해 주세요.',
            'email.email' => '이메일 주소를 확인해 주세요.',
            'email.max' => '이메일은 255자 이하로 입력해 주세요.',
            'phone.required' => '연락처를 입력해 주세요.',
            'phone.max' => '연락처를 확인해 주세요.',
            'phone.regex' => '연락처는 숫자와 하이픈(-)으로 입력해 주세요.',
            'privacy_agree.accepted' => '개인정보 수집·이용에 동의해 주세요.',
        ]);

        $this->verifyTurnstile($request);

        $ids = array_values(array_unique(array_map('intval', $validated['resource_ids'])));
        $titles = ResourceFile::published()->whereIn('id', $ids)->orderByDesc('id')->pluck('title')->all();
        $marketing = $request->boolean('marketing_agree');

        $storedUtm = $request->session()->get(self::UTM_SESSION_KEY, []);
        $storedUtm = is_array($storedUtm) ? $storedUtm : [];

        $lead = new Lead;
        $lead->name = $validated['name'];
        $lead->company = $validated['company'];
        $lead->email = $validated['email'];
        $lead->phone = $validated['phone'];
        $lead->service_interest = 'resource-download';
        $lead->message = '[PDF 자료 받기] '.implode(' / ', $titles)."\n"
            .'광고성 정보 수신: '.($marketing ? '동의' : '미동의');
        $lead->utm = $storedUtm === [] ? null : $storedUtm;
        $lead->status = 'new';
        $lead->save();

        $request->session()->forget(self::UTM_SESSION_KEY);
        $request->session()->put(
            self::UNLOCK_SESSION_KEY,
            array_values(array_unique(array_merge($this->unlockedIds($request), $ids))),
        );

        $notifier->notify($lead, '📥 새 자료 받기 리드');

        return redirect()->to(route('resources.index').'#resource-ready')
            ->with('status', 'resource-unlocked');
    }

    public function download(Request $request, ResourceFile $resourceFile): StreamedResponse|RedirectResponse
    {
        $disk = Storage::disk('local');

        abort_unless($resourceFile->is_published && $disk->exists($resourceFile->path), 404);

        // 회원이 아니고, 이 세션에서 연락처를 남기고 고른 자료도 아니면 → 자료실 폼으로 보낸다.
        if (! $request->user() && ! in_array($resourceFile->id, $this->unlockedIds($request), true)) {
            return redirect()->to(route('resources.index').'#resource-form')
                ->with('status', 'resource-locked');
        }

        // HEAD(용량만 확인하는 요청)는 받은 수에 넣지 않는다.
        if (! $request->isMethod('HEAD')) {
            ResourceFile::whereKey($resourceFile->getKey())->toBase()->increment('download_count');
        }

        return $disk->download(
            $resourceFile->path,
            ResourceFile::cleanOriginalName($resourceFile->original_name),
            ['X-Robots-Tag' => 'noindex, nofollow'],
        );
    }

    /**
     * @return list<int>
     */
    private function unlockedIds(Request $request): array
    {
        $ids = $request->session()->get(self::UNLOCK_SESSION_KEY, []);

        return is_array($ids) ? array_values(array_map('intval', $ids)) : [];
    }

    /**
     * @return array<string, string>
     */
    private function utmFromQuery(Request $request): array
    {
        $utm = [];
        foreach (self::UTM_KEYS as $key) {
            $value = $request->query($key);
            if (is_string($value) && trim($value) !== '') {
                $utm[$key] = mb_substr(trim($value), 0, 255);
            }
        }

        return $utm;
    }
}
