<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Honeypot\ProtectAgainstSpam;
use Tests\TestCase;

class ContactErrorReturnTest extends TestCase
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

    private static function allowedSources(): array
    {
        // 계약의 공개 주소를 고정한다. 제품의 허용표에서 기대값을 가져오지 않는다.
        return [
            'lp-website' => '/lp/website#lp-contact',
            'svc-seo' => '/seo/#svc-contact',
            'svc-seo-aeo' => '/services/seo/aeo#svc-contact',
            'svc-seo-geo' => '/services/seo/geo#svc-contact',
            'svc-seo-naver' => '/services/seo/naver#svc-contact',
            'svc-seo-technical' => '/services/seo/technical#svc-contact',
            'svc-seo-migration' => '/services/seo/migration#svc-contact',
            'svc-seo-ai-visibility' => '/services/seo/ai-visibility#svc-contact',
            'svc-seo-brand-analysis' => '/services/seo/brand-analysis#svc-contact',
        ];
    }

    public static function landingErrorReturns(): array
    {
        $cases = [];
        foreach (self::allowedSources() as $source => $destination) {
            foreach ([
                'same page' => 'http://localhost'.strtok($destination, '#').'?utm_source=test',
                'different local page' => 'https://localhost/contact-us/?from=other',
                'no referer' => null,
                'external' => 'https://evil.example/x',
                'protocol relative' => '//evil.example',
                'backslash' => 'http://localhost/\\evil.example/x',
            ] as $label => $referer) {
                $cases[$source.' / '.$label] = [$source, $referer, $destination];
            }
        }

        return $cases;
    }

    #[DataProvider('landingErrorReturns')]
    public function test_allowed_sources_return_to_the_public_form_despite_the_referer(string $source, ?string $referer, string $destination): void
    {
        $payload = $this->payload(['source' => $source, 'privacy_agree' => '0']);
        unset($payload['phone']);

        $response = $this->submit($payload, $referer);

        $this->assertErrorReturn($response, $destination, ['phone', 'privacy_agree'], $payload);
        $response->assertSessionHasInput('source', $source)->assertSessionHasInput('plan', 'sales');
        Http::assertNothingSent();
    }

    public static function generalErrorReturns(): array
    {
        $referers = [
            'same host http' => ['http://localhost/resources?type=seo&name=free%20check#ignored', '/resources?type=seo&name=free%20check'],
            'same host https' => ['https://localhost/services/seo/naver?x=1', '/services/seo/naver?x=1'],
            'host case' => ['https://LOCALHOST/seo/?x=1', '/seo/?x=1'],
            // 경로 없는 origin은 Laravel URL 생성기가 후행 / 없이 정규화한다.
            'origin only' => ['https://localhost', ''],
            'absent' => [null, '/contact-us/'],
            'empty' => ['', '/contact-us/'],
            'external' => ['https://evil.example/x', '/contact-us/'],
            'protocol relative' => ['//evil.example', '/contact-us/'],
            'backslash' => ['http://localhost/\\evil.example/x', '/contact-us/'],
            'double slash path' => ['http://localhost//evil.example/x', '/contact-us/'],
            'non http' => ['ftp://localhost/resources', '/contact-us/'],
            'host suffix' => ['https://localhost.evil.example/x', '/contact-us/'],
            'userinfo' => ['https://localhost@evil.example/x', '/contact-us/'],
        ];
        $cases = [];
        foreach ([null, 'svc-seo-unknown', 'https://evil.example/x', ['svc-seo']] as $source) {
            foreach ($referers as $label => [$referer, $destination]) {
                $cases[json_encode($source).' / '.$label] = [$source, $referer, $destination];
            }
        }

        return $cases;
    }

    #[DataProvider('generalErrorReturns')]
    public function test_general_errors_use_only_same_host_http_paths_or_the_public_contact_page(mixed $source, ?string $referer, string $destination): void
    {
        $payload = $this->payload(['email' => 'invalid-email']);
        if ($source !== null) {
            $payload['source'] = $source;
        }

        $this->assertErrorReturn($this->submit($payload, $referer), $destination, ['email'], $payload);
        Http::assertNothingSent();
    }

    public static function turnstileErrorReturns(): array
    {
        $targets = [];
        foreach (self::allowedSources() as $source => $destination) {
            $targets[$source] = [$source, 'https://evil.example/x', $destination];
        }
        $targets['general local'] = [null, 'https://localhost/resources?from=check', '/resources?from=check'];
        $targets['general external'] = [null, 'https://evil.example/x', '/contact-us/'];
        $targets['general absent'] = [null, null, '/contact-us/'];
        $cases = [];
        foreach ($targets as $label => $target) {
            foreach (['rejected', 'missing token', 'unavailable'] as $failure) {
                $cases[$label.' / '.$failure] = [...$target, $failure];
            }
        }

        return $cases;
    }

    #[DataProvider('turnstileErrorReturns')]
    public function test_turnstile_errors_keep_the_same_return_and_old_input_contract(?string $source, ?string $referer, string $destination, string $failure): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false], $failure === 'unavailable' ? 503 : 200),
        ]);
        $payload = $this->payload();
        if ($source !== null) {
            $payload['source'] = $source;
        }
        if ($failure !== 'missing token') {
            $payload['cf-turnstile-response'] = 'test-rejected-token';
        }

        $this->assertErrorReturn($this->submit($payload, $referer), $destination, ['cf-turnstile-response'], $payload);

        if ($failure === 'missing token') {
            Http::assertNothingSent();
        } else {
            Http::assertSentCount(1);
            Http::assertSent(fn (HttpRequest $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify'
                && $request['response'] === 'test-rejected-token'
                && $request['secret'] === 'test-secret-key');
        }
    }

    public static function requestHosts(): array
    {
        return [
            'landing' => ['svc-seo', 'https://evil.example/x', '/seo/#svc-contact'],
            'general same request host' => [null, 'https://forms.example.test/resources?x=1', '/resources?x=1'],
            'general different configured host' => [null, 'https://j-curve.co.kr/resources', '/contact-us/'],
        ];
    }

    #[DataProvider('requestHosts')]
    public function test_error_location_keeps_the_actual_request_host(?string $source, string $referer, string $destination): void
    {
        config(['seo.public_url' => 'https://j-curve.co.kr']);
        $payload = $this->payload(['email' => 'invalid-email']);
        if ($source !== null) {
            $payload['source'] = $source;
        }

        $response = $this->submit($payload, $referer, 'https://forms.example.test/contact-us/');

        $this->assertErrorReturn($response, $destination, ['email'], $payload, 'https://forms.example.test');
    }

    private function submit(array $payload, ?string $referer, ?string $url = null): TestResponse
    {
        // Referer 없음은 정말 헤더가 없는 요청이다. from()의 기본 헤더를 재사용하지 않는다.
        return $this->post($url ?? route('contact.store'), $payload, $referer === null ? [] : ['Referer' => $referer]);
    }

    private function assertErrorReturn(TestResponse $response, string $destination, array $errors, array $payload, string $origin = 'http://localhost'): void
    {
        $response->assertStatus(302)->assertSessionHasErrors($errors);
        $location = $response->headers->get('Location');
        $this->assertSame($origin.$destination, $location);
        $this->assertSame(parse_url($origin, PHP_URL_HOST), parse_url($location, PHP_URL_HOST));
        foreach (['name', 'company', 'email', 'phone', 'service_interest', 'message', 'source', 'plan', 'privacy_agree'] as $field) {
            if (array_key_exists($field, $payload)) {
                $response->assertSessionHasInput($field, $payload[$field]);
            }
        }
        $response->assertSessionMissing('status')->assertSessionMissing('lead_service_interest');
        $this->assertDatabaseCount('leads', 0);
    }

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'name' => '오류 복귀 고객',
            'company' => '테스트 회사',
            'email' => 'return@example.com',
            'phone' => '010-1234-5678',
            'service_interest' => 'seo',
            'message' => '입력 오류가 나도 이 문의 내용을 보존해 주세요.',
            'privacy_agree' => '1',
            'plan' => 'sales',
        ], $overrides);
    }
}
