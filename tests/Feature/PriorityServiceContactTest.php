<?php

namespace Tests\Feature;

use App\Http\Controllers\ContactController;
use App\Models\Lead;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClass;
use Spatie\Honeypot\ProtectAgainstSpam;
use Tests\TestCase;

/** 먼저 파는 상품(플레이스·쇼핑 상위노출, 리워드, 오퍼월, GEO) 화면의 문의 폼 → 저장 → 슬랙 알림 (2026-12-14). */
class PriorityServiceContactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware([ProtectAgainstSpam::class, ThrottleRequests::class]);
        Http::preventStrayRequests();
        Http::fake(['hooks.slack.com/*' => Http::response('ok')]);
        config([
            'services.lead_webhook.url' => 'https://hooks.slack.com/services/TEST/TEST/not-a-real-key',
            'services.lead_alert.include_contact' => false,
            'services.turnstile.site_key' => null,
            'services.turnstile.secret_key' => null,
        ]);
    }

    public static function pages(): array
    {
        return [
            'place' => ['/naver-place-marketing/', 'svc-naver-place', ['naver-place'], '네이버 플레이스 상위노출 페이지'],
            'shopping' => ['/naver-shopping-marketing/', 'svc-naver-shopping', ['naver-shopping'], '네이버 쇼핑 상위노출 페이지'],
            'reward' => ['/services/reward-network', 'svc-reward', ['reward-advertiser', 'reward-publisher'], '리워드 네트워크 페이지'],
            'offerwall' => ['/services/offerwall', 'svc-offerwall', ['reward-publisher', 'offerwall'], '오퍼월 페이지'],
            'geo' => ['/services/seo/geo', 'svc-seo-geo', ['geo'], 'GEO 서비스 페이지'],
        ];
    }

    /** @param list<string> $interests */
    #[DataProvider('pages')]
    public function test_the_form_on_the_page_saves_the_lead_returns_to_the_page_and_alerts_slack(string $path, string $source, array $interests, string $label): void
    {
        $xpath = $this->xpath($path);
        $form = '//form[@id="svc-form"]';
        $this->assertSame(1, $xpath->query($form)->length);
        $this->assertSame($source, $xpath->evaluate('string('.$form.'//input[@name="source"]/@value)'));

        // 화면이 실제로 보내는 값만 쓴다: 숨은 칸 하나이거나 고르는 칸 하나
        $offered = [];
        foreach ($xpath->query($form.'//input[@name="service_interest"]/@value | '.$form.'//select[@name="service_interest"]/option/@value') as $node) {
            $offered[] = $node->nodeValue;
        }
        $this->assertSame($interests, $offered);
        $this->assertSame(1, $xpath->query($form.'//*[@name="service_interest"]')->length);

        foreach ($interests as $interest) {
            $this->post(route('contact.store').'?utm_source=google&utm_medium=cpc&utm_campaign=dec', $this->payload($source, $interest))
                ->assertRedirect(url($path).'#svc-contact')
                ->assertSessionHas('lead_service_interest', $interest);

            $lead = Lead::query()->latest('id')->firstOrFail();
            $this->assertSame($interest, $lead->service_interest);
            $this->assertStringStartsWith('['.$label.']', $lead->message);

            Http::assertSent(fn (HttpRequest $request): bool => str_contains($request['text'], '새 문의 #'.$lead->id.'* — '.$label."\n")
                && str_contains($request['text'], '관심 서비스: '.Lead::SERVICE_LABELS[$interest].' ·')
                && str_contains($request['text'], '유입: google / cpc / dec')
                && ! str_contains($request['text'], '010-1234-5678'));
        }
        Http::assertSentCount(count($interests));
    }

    /** @param list<string> $interests */
    #[DataProvider('pages')]
    public function test_the_page_shows_the_result_and_fires_one_conversion(string $path, string $source, array $interests, string $label): void
    {
        $html = $this->withSession(['status' => 'inquiry-received', 'lead_service_interest' => $interests[0]])->get($path)->assertOk()->getContent();

        $this->assertStringContainsString('문의가 접수됐습니다', $html);
        $this->assertSame(1, substr_count($html, "event: 'generate_lead'"));
        $this->assertStringNotContainsString('id="svc-form"', $html);
    }

    public function test_a_failed_submission_keeps_the_chosen_interest(): void
    {
        $this->post(route('contact.store'), ['phone' => ''] + $this->payload('svc-offerwall', 'offerwall'))
            ->assertRedirect(url('/services/offerwall').'#svc-contact');

        $this->assertSame('offerwall', $this->xpath('/services/offerwall')->evaluate('string(//select[@id="svc-interest"]/option[@selected]/@value)'));
        $this->assertDatabaseCount('leads', 0);
    }

    public function test_place_and_shopping_buttons_lead_to_the_form_on_the_same_page(): void
    {
        foreach (['/naver-place-marketing/', '/naver-shopping-marketing/'] as $path) {
            $this->assertSame(2, $this->xpath($path)->query('//main//a[contains(@class,"btn-primary")][@href="#svc-contact"]')->length, $path);
        }
        // 다른 하위 페이지는 예전처럼 상담신청 화면으로 간다
        $this->assertSame(0, $this->xpath('/coupang/')->query('//*[@id="svc-contact"] | //main//a[@href="#svc-contact"]')->length);
    }

    public function test_every_option_on_the_contact_page_is_accepted_and_has_a_readable_name(): void
    {
        $options = [];
        foreach ($this->xpath('/contact-us/')->query('//select[@name="service_interest"]//option[@value!=""]/@value') as $node) {
            $options[] = $node->nodeValue;
        }
        $accepted = (new ReflectionClass(ContactController::class))->getConstant('SERVICE_INTERESTS');

        $this->assertEqualsCanonicalizing($accepted, $options);
        $this->assertEqualsCanonicalizing($accepted, array_keys(Lead::SERVICE_LABELS));
        $this->assertSame(['seo', 'geo', 'naver-place', 'naver-shopping', 'reward-advertiser', 'offerwall'], array_slice($options, 0, 6));
    }

    private function xpath(string $path): DOMXPath
    {
        $dom = new DOMDocument;
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$this->get($path)->assertOk()->getContent());

        return new DOMXPath($dom);
    }

    /** @return array<string, string> */
    private function payload(string $source, string $interest): array
    {
        return [
            'source' => $source, 'service_interest' => $interest, 'name' => '시험 고객', 'email' => 'lead@example.com',
            'phone' => '010-1234-5678', 'message' => '상담을 요청합니다.', 'privacy_agree' => '1',
        ];
    }
}
