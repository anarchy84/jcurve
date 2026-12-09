<?php

namespace Tests\Feature;

use App\Http\Controllers\PageController;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Honeypot\ProtectAgainstSpam;
use Tests\TestCase;

class SeoServiceContactTest extends TestCase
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

    public static function sources(): array
    {
        return [
            'seo' => ['svc-seo', '/seo/', 'SEO 서비스 페이지', 'service'],
            'aeo' => ['svc-seo-aeo', '/services/seo/aeo', 'AEO 서비스 페이지', 'seoAeo'],
            'geo' => ['svc-seo-geo', '/services/seo/geo', 'GEO 서비스 페이지', 'seoGeo'],
            'naver' => ['svc-seo-naver', '/services/seo/naver', '네이버 SEO 서비스 페이지', 'seoNaver'],
            'technical' => ['svc-seo-technical', '/services/seo/technical', '구글 SEO 서비스 페이지', 'seoTechnical'],
            'migration' => ['svc-seo-migration', '/services/seo/migration', 'SEO 마이그레이션 서비스 페이지', 'seoMigration'],
            'ai-visibility' => ['svc-seo-ai-visibility', '/services/seo/ai-visibility', 'AI 검색 노출 모니터링 서비스 페이지', 'seoAiVisibility'],
            'brand-analysis' => ['svc-seo-brand-analysis', '/services/seo/brand-analysis', '브랜드 검색 분석 서비스 페이지', 'seoBrandAnalysis'],
        ];
    }

    #[DataProvider('sources')]
    public function test_service_inquiries_return_directly_to_the_public_form_with_flash(string $source, string $path, string $label, string $method): void
    {
        $response = $this->post(route('contact.store'), $this->payload(['source' => $source, 'plan' => 'sales']));
        $response->assertRedirect(url($path).'#svc-contact')
            ->assertSessionHas('status', 'inquiry-received')
            ->assertSessionHas('lead_service_interest', 'seo');

        $lead = Lead::query()->sole();
        $this->assertSame('['.$label."]\n검색 상담을 요청합니다.", $lead->message);
        $this->assertSame('010-1234-5678', $lead->phone);

        // 새 화면 없이도 301 유무와 flash 수명을 확인한다. 화면 내용은 SeoServicePagesTest의 계약이다.
        $this->mock(PageController::class)->shouldReceive($method)->once()->andReturnUsing(function () {
            // flash는 이 GET을 처리할 때 읽을 수 있고, 응답 종료 때 수명이 끝난다.
            $this->assertSame('inquiry-received', session('status'));
            $this->assertSame('seo', session('lead_service_interest'));

            return view('contact');
        });
        $this->get($response->headers->get('Location'))->assertOk();
    }

    #[DataProvider('sources')]
    public function test_each_service_requires_phone_and_privacy_consent(string $source, string $path, string $label, string $method): void
    {
        foreach (['phone', 'privacy_agree'] as $field) {
            $payload = $this->payload(['source' => $source]);
            unset($payload[$field]);

            $response = $this->from($path)->post(route('contact.store'), $payload);
            $response->assertStatus(302)->assertSessionHasErrors([$field]);
            $this->assertSame(url($path).'#svc-contact', $response->headers->get('Location'));
        }

        $this->assertDatabaseCount('leads', 0);
    }

    #[DataProvider('sources')]
    public function test_service_alerts_use_the_same_source_label_and_ignore_landing_plans(string $source, string $path, string $label, string $method): void
    {
        config(['services.lead_webhook.url' => 'https://hooks.slack.com/services/TEST/TEST/not-a-real-key']);
        Http::fake(['hooks.slack.com/*' => Http::response('ok')]);

        $this->post(route('contact.store'), $this->payload(['source' => $source, 'plan' => 'sales']))
            ->assertRedirect(url($path).'#svc-contact');

        Http::assertSentCount(1);
        Http::assertSent(fn (HttpRequest $request): bool => str_contains($request['text'], '— '.$label."\n")
            && ! str_contains($request['text'], '구성:'));
    }

    public function test_unknown_and_array_sources_are_general_inquiries(): void
    {
        foreach (['svc-seo-unknown', 'https://example.com/return', '//example.com/return', ['svc-seo'], null] as $index => $source) {
            $this->post(route('contact.store'), $this->payload([
                'source' => $source,
                'phone' => null,
                'privacy_agree' => null,
                'plan' => 'sales',
                'email' => 'general'.$index.'@example.com',
            ]))->assertRedirect(route('contact'))->assertSessionHasNoErrors();
        }

        foreach (Lead::all() as $lead) {
            $this->assertSame('검색 상담을 요청합니다.', $lead->message);
            $this->assertNull($lead->phone);
        }
        $this->assertDatabaseCount('leads', 5);
    }

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'name' => '서비스 문의 고객',
            'email' => 'service@example.com',
            'phone' => '010-1234-5678',
            'service_interest' => 'seo',
            'message' => '검색 상담을 요청합니다.',
            'privacy_agree' => '1',
        ], $overrides);
    }
}
