<?php

namespace Tests\Feature;

use App\Http\Middleware\CaptureContactUtm;
use App\Models\Lead;
use App\Models\ResourceFile;
use App\Services\Leads\ContactUtm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Honeypot\ProtectAgainstSpam;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class ContactUtmCaptureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware([ProtectAgainstSpam::class, ThrottleRequests::class]);
        Http::preventStrayRequests();
        config([
            'services.lead_webhook.url' => null,
            'services.turnstile.site_key' => null,
            'services.turnstile.secret_key' => null,
        ]);
    }

    public static function publicPages(): array
    {
        return [['/services'], ['/privacy'], ['/services/seo/geo'], ['/lp/website'], ['/resources']];
    }

    #[DataProvider('publicPages')]
    public function test_public_entry_utm_reaches_a_later_contact_submission(string $path): void
    {
        $this->get($path.'?utm_source=naver&utm_medium=organic&utm_campaign=seo')
            ->assertOk()->assertSessionHas(ContactUtm::SESSION_KEY, [
                'utm_source' => 'naver', 'utm_medium' => 'organic', 'utm_campaign' => 'seo',
            ]);
        $this->get('/contact-us/')->assertOk();
        $this->post('/contact-us/', $this->payload())->assertRedirect(route('contact'))
            ->assertSessionMissing(ContactUtm::SESSION_KEY);

        $this->assertSame([
            'utm_source' => 'naver', 'utm_medium' => 'organic', 'utm_campaign' => 'seo',
        ], Lead::query()->sole()->utm);
    }

    public function test_service_form_submission_uses_previously_captured_utm(): void
    {
        $this->get('/services/seo/geo?utm_source=google&utm_content=geo')->assertOk();
        $this->post(route('contact.store'), $this->payload([
            'source' => 'svc-seo-geo', 'privacy_agree' => '1',
        ]))->assertRedirect(url('/services/seo/geo').'#svc-contact')
            ->assertSessionMissing(ContactUtm::SESSION_KEY);

        $this->assertSame(['utm_source' => 'google', 'utm_content' => 'geo'], Lead::query()->sole()->utm);
    }

    public function test_capture_merges_sanitized_values_and_ignores_other_query_keys(): void
    {
        $this->withSession([ContactUtm::SESSION_KEY => ['utm_source' => 'old', 'utm_medium' => 'organic', 'utm_term' => 'retained']]);
        $query = http_build_query([
            'utm_source' => ' google ',
            'utm_medium' => ['invalid'],
            'utm_campaign' => ' '.str_repeat('가', 300).' ',
            'utm_term' => '   ',
            'utm_content' => ' card ',
            'gclid' => 'ignored',
            'fbclid' => 'ignored',
        ]);

        $this->get('/services?'.$query)->assertOk()
            ->assertSessionHas(ContactUtm::SESSION_KEY, [
                'utm_source' => 'google',
                'utm_medium' => 'organic',
                'utm_term' => 'retained',
                'utm_campaign' => str_repeat('가', 255),
                'utm_content' => 'card',
            ]);

        $this->post('/contact-us/', $this->payload())->assertRedirect();
        $this->assertSame([
            'utm_source' => 'google',
            'utm_medium' => 'organic',
            'utm_term' => 'retained',
            'utm_campaign' => str_repeat('가', 255),
            'utm_content' => 'card',
        ], Lead::query()->sole()->utm);
    }

    public function test_non_array_stored_utm_is_replaced_only_when_new_utm_exists(): void
    {
        $this->withSession([ContactUtm::SESSION_KEY => 'unchanged']);
        $this->get('/privacy')->assertOk()->assertSessionHas(ContactUtm::SESSION_KEY, 'unchanged');
        $this->get('/privacy?utm_source=naver')->assertOk()
            ->assertSessionHas(ContactUtm::SESSION_KEY, ['utm_source' => 'naver']);
    }

    public static function uncapturedRequests(): array
    {
        return [
            'no utm' => ['GET', []],
            'only tracking ids' => ['GET', ['gclid' => 'ignored', 'fbclid' => 'ignored']],
            'empty and non-text values' => ['GET', [
                'utm_source' => ['invalid'], 'utm_medium' => '', 'utm_campaign' => '  ',
                'utm_term' => null, 'utm_content' => ['invalid'],
            ]],
            'post' => ['POST', ['utm_source' => 'ignored']],
            'head' => ['HEAD', ['utm_source' => 'ignored']],
        ];
    }

    #[DataProvider('uncapturedRequests')]
    public function test_middleware_never_reads_or_writes_utm_session_for_uncaptured_requests(string $method, array $query): void
    {
        $session = Mockery::mock(Store::class);
        $session->shouldNotReceive('get');
        $session->shouldNotReceive('put');
        $request = Request::create('/services?'.http_build_query($query), $method);
        $request->setLaravelSession($session);

        $response = (new CaptureContactUtm)->handle($request, fn () => new Response('', 204));

        $this->assertSame(204, $response->getStatusCode());
    }

    public function test_a_request_without_utm_preserves_the_previous_capture(): void
    {
        $this->get('/services?utm_source=google')->assertOk();
        $this->get('/privacy?gclid=ignored')->assertOk()
            ->assertSessionHas(ContactUtm::SESSION_KEY, ['utm_source' => 'google']);
    }

    /**
     * 공개 주소 301 은 전역 맨 앞(세션 시작 전)에서 나간다 — 이동 응답에서는 세션을 열지 않는다.
     * 이동이 쿼리를 그대로 들고 가므로 utm 은 도착한 주소의 GET 에서 담긴다(Claude 최종 검수 2026-12-09).
     */
    public function test_public_url_redirect_keeps_query_and_utm_is_captured_on_arrival_through_contact(): void
    {
        $this->get('/services/seo?utm_source=a&utm_campaign=seo')
            ->assertStatus(301)->assertRedirect('/seo/?utm_source=a&utm_campaign=seo')
            ->assertSessionMissing(ContactUtm::SESSION_KEY);
        $this->get('/seo/?utm_source=a&utm_campaign=seo')->assertOk()
            ->assertSessionHas(ContactUtm::SESSION_KEY, ['utm_source' => 'a', 'utm_campaign' => 'seo']);
        $this->get('/contact-us/')->assertOk();
        $this->post('/contact-us/', $this->payload())->assertRedirect()
            ->assertSessionMissing(ContactUtm::SESSION_KEY);

        $this->assertSame(['utm_source' => 'a', 'utm_campaign' => 'seo'], Lead::query()->sole()->utm);
    }

    public function test_admin_and_api_responses_keep_previously_captured_utm(): void
    {
        $this->get('/privacy?utm_source=google')->assertOk();
        $this->get('/admin/leads')->assertRedirect(route('login'))
            ->assertSessionHas(ContactUtm::SESSION_KEY, ['utm_source' => 'google']);
        $this->getJson('/api/account/rankfree-connection')->assertUnauthorized()
            ->assertSessionHas(ContactUtm::SESSION_KEY, ['utm_source' => 'google']);
    }

    public function test_download_redirect_keeps_utm_for_a_later_contact_submission(): void
    {
        Storage::fake('local');
        $file = $this->resource();

        $this->get(route('resources.download', $file).'?utm_source=download')
            ->assertRedirect(route('resources.index').'#resource-form')
            ->assertSessionHas(ContactUtm::SESSION_KEY, ['utm_source' => 'download']);
        $this->post('/contact-us/', $this->payload())->assertRedirect();

        $this->assertSame(['utm_source' => 'download'], Lead::query()->sole()->utm);
    }

    public function test_contact_post_query_keeps_its_existing_merge_and_sanitization_behavior(): void
    {
        $this->withSession([ContactUtm::SESSION_KEY => ['utm_source' => 'old', 'utm_medium' => 'organic']]);
        $query = http_build_query([
            'utm_source' => ' new ', 'utm_campaign' => str_repeat('나', 260),
            'utm_term' => ['invalid'], 'utm_content' => '   ', 'gclid' => 'ignored',
        ]);
        $this->post('/contact-us/?'.$query, $this->payload())->assertRedirect()
            ->assertSessionMissing(ContactUtm::SESSION_KEY);

        $this->assertSame([
            'utm_source' => 'new', 'utm_medium' => 'organic', 'utm_campaign' => str_repeat('나', 255),
        ], Lead::query()->sole()->utm);
    }

    public function test_website_landing_keeps_its_source_plan_utm_and_session_cleanup(): void
    {
        $this->get('/lp/website?utm_source=google')->assertOk();
        $this->post(route('contact.store'), $this->payload([
            'source' => 'lp-website', 'plan' => 'sales', 'privacy_agree' => '1',
        ]))->assertRedirect(route('lp.website').'#lp-contact')
            ->assertSessionHas('status', 'inquiry-received')
            ->assertSessionHas('lead_service_interest', 'seo')
            ->assertSessionMissing(ContactUtm::SESSION_KEY);

        $lead = Lead::query()->sole();
        $this->assertSame("[홈페이지 제작 랜딩 · 구성: 영업·문의형]\n검색 상담을 요청합니다.", $lead->message);
        $this->assertSame(['utm_source' => 'google'], $lead->utm);
    }

    public function test_resource_request_keeps_utm_unlock_and_cleanup_without_capturing_post_query(): void
    {
        Storage::fake('local');
        $file = $this->resource();
        $this->get('/resources?utm_source=naver&utm_content=pdf')->assertOk();

        $this->post(route('resources.request').'?utm_source=ignored-post', [
            'resource_ids' => [$file->id],
            'name' => '자료 고객',
            'company' => '테스트 회사',
            'email' => 'resource@example.com',
            'phone' => '010-1234-5678',
            'privacy_agree' => '1',
        ])->assertRedirect(route('resources.index').'#resource-ready')
            ->assertSessionHas('status', 'resource-unlocked')
            ->assertSessionHas('resources.unlocked', [$file->id])
            ->assertSessionMissing(ContactUtm::SESSION_KEY);

        $lead = Lead::query()->sole();
        $this->assertSame('resource-download', $lead->service_interest);
        $this->assertSame(['utm_source' => 'naver', 'utm_content' => 'pdf'], $lead->utm);
        $this->get(route('resources.download', $file))->assertOk();
    }

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'name' => '문의 고객',
            'email' => 'contact@example.com',
            'phone' => '010-1234-5678',
            'service_interest' => 'seo',
            'message' => '검색 상담을 요청합니다.',
        ], $overrides);
    }

    private function resource(): ResourceFile
    {
        $bytes = "%PDF-1.4\n%%EOF\n";
        Storage::disk('local')->put('resources/seo-svc-test.pdf', $bytes);

        return ResourceFile::create([
            'title' => 'SEO 서비스 제안서',
            'original_name' => 'seo-service.pdf',
            'path' => 'resources/seo-svc-test.pdf',
            'mime' => 'application/pdf',
            'size' => strlen($bytes),
            'is_published' => true,
        ]);
    }
}
