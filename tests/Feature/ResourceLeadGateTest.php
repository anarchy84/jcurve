<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\LeadController;
use App\Models\Lead;
use App\Models\ResourceFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Honeypot\ProtectAgainstSpam;
use Tests\TestCase;

/**
 * 자료실 「연락처 남기면 받기」(2026-12-08) — 리드 저장 · 세션 잠금 해제 · 관리자 리드 목록·CSV.
 */
class ResourceLeadGateTest extends TestCase
{
    use RefreshDatabase;

    private const PDF_BYTES = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF\n";

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->withoutMiddleware([ProtectAgainstSpam::class, ThrottleRequests::class]);
        config(['services.turnstile.site_key' => null, 'services.turnstile.secret_key' => null]);
    }

    public function test_guest_sees_form_with_all_files_checked_and_no_download_links(): void
    {
        $a = $this->storedFile(['title' => '기업 SEO·GEO 제안서']);
        $b = $this->storedFile(['title' => '병원 SEO·GEO 제안서']);

        $this->get(route('resources.index'))
            ->assertOk()
            ->assertSee('기업 SEO·GEO 제안서')
            ->assertSee('병원 SEO·GEO 제안서')
            ->assertSee('action="'.route('resources.request').'"', false)
            ->assertSee('name="privacy_agree"', false)
            ->assertSee('name="marketing_agree"', false)
            ->assertSee('id="res-'.$a->id.'" type="checkbox" name="resource_ids[]" value="'.$a->id.'" checked', false)
            ->assertDontSee(route('resources.download', $a), false)
            ->assertDontSee(route('resources.download', $b), false)
            ->assertDontSee($a->path, false);
    }

    public function test_submitting_contact_saves_lead_and_unlocks_only_chosen_files(): void
    {
        $chosen = $this->storedFile(['title' => '기업 제안서']);
        $other = $this->storedFile(['title' => '백링크 제안서']);

        $this->get(route('resources.index', ['utm_source' => 'naver', 'utm_campaign' => 'geo']))->assertOk();

        $this->post(route('resources.request'), $this->contact(['resource_ids' => [$chosen->id], 'marketing_agree' => '1']))
            ->assertRedirect(route('resources.index').'#resource-ready')
            ->assertSessionHas('status', 'resource-unlocked');

        $lead = Lead::sole();
        $this->assertSame('홍길동', $lead->name);
        $this->assertSame('제이병원', $lead->company);
        $this->assertSame('010-1234-5678', $lead->phone);
        $this->assertSame('lead@example.com', $lead->email);
        $this->assertSame('resource-download', $lead->service_interest);
        $this->assertStringContainsString('[PDF 자료 받기] 기업 제안서', $lead->message);
        $this->assertStringNotContainsString('백링크 제안서', $lead->message);
        $this->assertStringContainsString('광고성 정보 수신: 동의', $lead->message);
        $this->assertSame(['utm_source' => 'naver', 'utm_campaign' => 'geo'], $lead->utm);

        $this->get(route('resources.index'))
            ->assertOk()
            ->assertSee('href="'.route('resources.download', $chosen).'"', false)
            ->assertDontSee('href="'.route('resources.download', $other).'"', false);

        $response = $this->get(route('resources.download', $chosen));
        $response->assertOk();
        $this->assertSame(self::PDF_BYTES, $response->streamedContent());
        $this->assertSame(1, $chosen->fresh()->download_count);

        $this->get(route('resources.download', $other))->assertRedirect(route('resources.index').'#resource-form');
        $this->assertSame(0, $other->fresh()->download_count);
    }

    public function test_download_link_does_not_work_in_another_browser_session(): void
    {
        $file = $this->storedFile();

        $this->post(route('resources.request'), $this->contact(['resource_ids' => [$file->id]]))->assertRedirect();

        // 다른 사람(새 세션)이 같은 받기 주소를 열면 폼으로 간다.
        $this->flushSession();
        $this->get(route('resources.download', $file))->assertRedirect(route('resources.index').'#resource-form');
    }

    public function test_marketing_consent_defaults_to_not_agreed(): void
    {
        $file = $this->storedFile();

        $this->post(route('resources.request'), $this->contact(['resource_ids' => [$file->id]]))->assertRedirect();

        $this->assertStringContainsString('광고성 정보 수신: 미동의', Lead::sole()->message);
    }

    public function test_required_fields_and_privacy_consent_are_enforced_in_korean(): void
    {
        $file = $this->storedFile();

        $this->from(route('resources.index'))
            ->post(route('resources.request'), [
                'resource_ids' => [$file->id],
                'name' => '',
                'company' => '',
                'email' => 'not-an-email',
                'phone' => 'abc',
            ])
            ->assertRedirect(route('resources.index'))
            ->assertSessionHasErrors([
                'name' => '이름을 입력해 주세요.',
                'company' => '회사명(병원명)을 입력해 주세요.',
                'email' => '이메일 주소를 확인해 주세요.',
                'phone' => '연락처는 숫자와 하이픈(-)으로 입력해 주세요.',
                'privacy_agree' => '개인정보 수집·이용에 동의해 주세요.',
            ]);

        $this->assertSame(0, Lead::count());
        $this->get(route('resources.download', $file))->assertRedirect(route('resources.index').'#resource-form');
    }

    public function test_unpublished_or_unknown_file_cannot_be_requested(): void
    {
        $hidden = $this->storedFile(['is_published' => false]);

        $this->post(route('resources.request'), $this->contact(['resource_ids' => [$hidden->id]]))
            ->assertSessionHasErrors('resource_ids.0');
        $this->post(route('resources.request'), $this->contact(['resource_ids' => [999999]]))
            ->assertSessionHasErrors('resource_ids.0');
        $this->post(route('resources.request'), $this->contact(['resource_ids' => []]))
            ->assertSessionHasErrors('resource_ids');

        $this->assertSame(0, Lead::count());
    }

    public function test_member_still_downloads_without_form(): void
    {
        $file = $this->storedFile();

        $this->actingAs(User::factory()->create())
            ->get(route('resources.download', $file))
            ->assertOk();
    }

    public function test_request_route_is_spam_protected_and_throttled(): void
    {
        $middleware = app('router')->getRoutes()->getByName('resources.request')->gatherMiddleware();

        $this->assertContains(ProtectAgainstSpam::class, $middleware);
        $this->assertContains('throttle:5,1', $middleware);
    }

    public function test_webhook_is_sent_when_configured_and_failure_does_not_block(): void
    {
        $file = $this->storedFile(['title' => '병원 제안서']);

        config(['services.lead_webhook.url' => 'https://hooks.slack.com/services/T000/B000/XXXX']);
        Http::fake(['hooks.slack.com/*' => Http::response('ok', 200)]);

        $this->post(route('resources.request'), $this->contact(['resource_ids' => [$file->id]]))->assertRedirect();

        Http::assertSent(fn ($request) => str_contains($request['text'], '홍길동')
            && str_contains($request['text'], '병원 제안서')
            && str_contains($request['text'], '010-1234-5678'));

        // 알림 서버가 죽어도 리드 저장·잠금 해제는 그대로 된다.
        Http::fake(fn () => throw new \RuntimeException('down'));
        $this->post(route('resources.request'), $this->contact(['resource_ids' => [$file->id], 'email' => 'second@example.com']))
            ->assertRedirect(route('resources.index').'#resource-ready');
        $this->assertSame(2, Lead::count());
    }

    public function test_no_webhook_call_when_not_configured(): void
    {
        $file = $this->storedFile();
        config(['services.lead_webhook.url' => null]);
        Http::fake();

        $this->post(route('resources.request'), $this->contact(['resource_ids' => [$file->id]]))->assertRedirect();

        Http::assertNothingSent();
    }

    public function test_admin_leads_list_and_csv_export(): void
    {
        $file = $this->storedFile(['title' => '기업 제안서']);
        $this->post(route('resources.request'), $this->contact(['resource_ids' => [$file->id], 'name' => '=HYPERLINK("x")']))->assertRedirect();
        Lead::create([
            'name' => '문의 고객', 'email' => 'c@example.com', 'service_interest' => 'seo',
            'message' => '상담 원합니다', 'status' => 'new',
        ]);

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)->get(route('admin.leads.index'))
            ->assertOk()
            ->assertSee('문의 고객')
            ->assertSee('기업 제안서')
            ->assertSee('noindex', false);

        $this->actingAs($admin)->get(route('admin.leads.index', ['type' => 'resource']))
            ->assertOk()
            ->assertSee('기업 제안서')
            ->assertDontSee('문의 고객');

        $response = $this->actingAs($admin)->get(route('admin.leads.export', ['type' => 'resource']));
        $response->assertOk();
        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('자료 받기', $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString('문의 고객', $csv);
    }

    public function test_admin_leads_list_shows_the_full_message_as_plain_text(): void
    {
        $message = str_repeat('가', 1900).' 끝문장 <script>alert(1)</script>';
        Lead::create([
            'name' => '문의 고객', 'email' => 'c@example.com', 'service_interest' => 'seo',
            'message' => $message, 'status' => 'new',
        ]);

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)->get(route('admin.leads.index'))
            ->assertOk()
            ->assertSee($message)
            ->assertDontSee('<script>alert(1)</script>', false);

        $csv = $this->actingAs($admin)->get(route('admin.leads.export'))->streamedContent();
        $this->assertStringContainsString($message, $csv);
    }

    public function test_leads_screens_are_admin_only(): void
    {
        $this->get(route('admin.leads.index'))->assertRedirect(route('login'));
        $this->get(route('admin.leads.export'))->assertRedirect(route('login'));

        $member = User::factory()->create();
        $this->actingAs($member)->get(route('admin.leads.index'))->assertForbidden();
        $this->actingAs($member)->get(route('admin.leads.export'))->assertForbidden();
    }

    public function test_safe_cell_prefixes_formula_characters(): void
    {
        $this->assertSame("'=1+1", LeadController::safeCell('=1+1'));
        $this->assertSame("'+82 10", LeadController::safeCell('+82 10'));
        $this->assertSame('홍길동', LeadController::safeCell('홍길동'));
        $this->assertSame('', LeadController::safeCell(null));
    }

    private function contact(array $overrides = []): array
    {
        return array_merge([
            'resource_ids' => [],
            'name' => '홍길동',
            'company' => '제이병원',
            'email' => 'lead@example.com',
            'phone' => '010-1234-5678',
            'privacy_agree' => '1',
        ], $overrides);
    }

    private function storedFile(array $attributes = []): ResourceFile
    {
        $path = 'resources/'.Str::random(40).'.pdf';
        Storage::disk('local')->put($path, self::PDF_BYTES);

        return ResourceFile::create(array_merge([
            'title' => '자료 '.Str::random(6),
            'original_name' => '자료.pdf',
            'path' => $path,
            'mime' => 'application/pdf',
            'size' => strlen(self::PDF_BYTES),
            'is_published' => true,
        ], $attributes));
    }
}
