<?php

namespace Tests\Feature;

use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Spatie\Honeypot\ProtectAgainstSpam;
use Tests\TestCase;

/**
 * 새 문의 슬랙 알림(app/Services/LeadAlert.php).
 * 지키는 것: 주소가 없으면 안 보냄 · 기본은 개인정보 없음 · 슬랙 문법 무력화 · 실패해도 접수는 끝남 · 기록에 주소·개인정보 없음.
 */
class LeadAlertTest extends TestCase
{
    use RefreshDatabase;

    // 시험용 가짜 주소(실제 열쇠 아님)
    private const WEBHOOK = 'https://hooks.slack.com/services/TEST/TEST/not-a-real-key';

    private const NAME = '홍길동';

    private const PHONE = '010-1234-5678';

    private const EMAIL = 'visitor@example.com';

    private const MESSAGE = '견적이 궁금합니다. 내부 검토용 문장.';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware([ProtectAgainstSpam::class, ThrottleRequests::class]);
        config(['services.lead_webhook.url' => null, 'services.lead_alert.include_contact' => false]);
    }

    public function test_nothing_is_sent_when_the_webhook_is_not_set(): void
    {
        Http::fake();

        $this->post('/contact', $this->payload())->assertRedirect(route('contact'))->assertSessionHas('status', 'inquiry-received');

        Http::assertNothingSent();
        $this->assertDatabaseCount('leads', 1);
    }

    public function test_a_new_inquiry_sends_one_alert_without_personal_details_by_default(): void
    {
        config(['services.lead_webhook.url' => self::WEBHOOK]);
        Http::fake(['hooks.slack.com/*' => Http::response('ok')]);

        $this->post('/contact?utm_source=google&utm_medium=cpc&utm_campaign=winter', $this->payload())
            ->assertRedirect(route('contact'));

        $lead = Lead::query()->sole();
        Http::assertSentCount(1);
        Http::assertSent(function (HttpRequest $request) use ($lead): bool {
            $text = $request['text'];

            return $request->url() === self::WEBHOOK
                && $request->method() === 'POST'
                && str_contains($text, '새 문의 #'.$lead->id)
                && str_contains($text, '일반 문의')
                && str_contains($text, '관심 서비스: SEO')
                && str_contains($text, '유입: google / cpc / winter')
                && str_contains($text, '리드 목록에서 확인하세요: '.route('admin.leads.index'))
                && ! str_contains($text, self::NAME)
                && ! str_contains($text, self::PHONE)
                && ! str_contains($text, self::EMAIL)
                && ! str_contains($text, '주식회사 예시')
                && ! str_contains($text, '견적이 궁금합니다');
        });
    }

    public function test_landing_inquiries_carry_the_landing_name_and_plan_but_not_the_message(): void
    {
        config(['services.lead_webhook.url' => self::WEBHOOK]);
        Http::fake(['hooks.slack.com/*' => Http::response('ok')]);

        $this->post('/contact', $this->payload([
            'source' => 'lp-website', 'plan' => 'sales', 'service_interest' => 'wordpress', 'privacy_agree' => '1',
        ]))->assertRedirect(route('lp.website').'#lp-contact');

        Http::assertSentCount(1);
        Http::assertSent(fn (HttpRequest $request): bool => str_contains($request['text'], '— 홈페이지 제작 랜딩 · 구성: 영업·문의형')
            && str_contains($request['text'], '관심 서비스: 홈페이지·워드프레스 제작')
            && ! str_contains($request['text'], '견적이 궁금합니다')
            && ! str_contains($request['text'], self::PHONE));
    }

    public function test_contact_details_are_sent_only_when_switched_on_and_slack_markup_is_neutralised(): void
    {
        config(['services.lead_webhook.url' => self::WEBHOOK, 'services.lead_alert.include_contact' => true]);
        Http::fake(['hooks.slack.com/*' => Http::response('ok')]);

        $this->post('/contact?utm_source='.rawurlencode('<!here>'), $this->payload([
            'name' => '<!channel> 홍길동',
            'company' => '<https://evil.example|회사 소개>',
            'message' => "첫 줄 & 둘째\n<@U000> 확인 부탁",
        ]))->assertRedirect(route('contact'));

        Http::assertSentCount(1);
        Http::assertSent(function (HttpRequest $request): bool {
            $text = $request['text'];

            return str_contains($text, '이름: &lt;!channel&gt; 홍길동')
                && str_contains($text, '회사: &lt;https://evil.example|회사 소개&gt;')
                && str_contains($text, '연락처: '.self::PHONE.' · 메일: '.self::EMAIL)
                && str_contains($text, "내용: 첫 줄 &amp; 둘째\n&lt;@U000&gt; 확인 부탁")
                && str_contains($text, '유입: &lt;!here&gt;')
                // 방문자가 쓴 글자에서 온 < > 가 하나도 남지 않아야 멘션·링크로 읽히지 않는다
                && ! str_contains($text, '<')
                && ! str_contains($text, '>');
        });
    }

    public function test_long_values_are_cut_before_they_reach_slack(): void
    {
        config(['services.lead_webhook.url' => self::WEBHOOK, 'services.lead_alert.include_contact' => true]);
        Http::fake(['hooks.slack.com/*' => Http::response('ok')]);

        $this->post('/contact', $this->payload(['message' => str_repeat('가', 1900)]))->assertRedirect(route('contact'));

        Http::assertSent(fn (HttpRequest $request): bool => mb_strlen($request['text']) < 900
            && str_contains($request['text'], str_repeat('가', 499).'…'));
    }

    public function test_broken_bytes_in_the_inquiry_do_not_stop_the_alert(): void
    {
        config(['services.lead_webhook.url' => self::WEBHOOK, 'services.lead_alert.include_contact' => true]);
        Http::fake(['hooks.slack.com/*' => Http::response('ok')]);
        Log::spy();

        // UTF-8 이 아닌 바이트가 섞이면 JSON 을 만들 수 없어 알림이 통째로 빠졌다(독립 검증에서 발견, 2026-12-08)
        $this->post('/contact?utm_source='.rawurlencode("goo\xFFgle"), $this->payload([
            'name' => "홍\xFF길동",
            'company' => "회사\xC3\x28",
            'message' => "깨진 \xE3\x81 글자가 섞인 문의",
        ]))->assertRedirect(route('contact'));

        Http::assertSentCount(1);
        Http::assertSent(fn (HttpRequest $request): bool => mb_check_encoding($request['text'], 'UTF-8')
            && str_contains($request['text'], '이름: 홍?길동')
            && str_contains($request['text'], '글자가 섞인 문의')
            && str_contains($request['text'], '유입: goo?gle'));
        Log::shouldNotHaveReceived('warning');
    }

    public function test_the_inquiry_is_still_accepted_when_slack_answers_with_an_error(): void
    {
        config(['services.lead_webhook.url' => self::WEBHOOK]);
        Http::fake(['hooks.slack.com/*' => Http::response('no_service', 500)]);

        $this->post('/contact', $this->payload())
            ->assertRedirect(route('contact'))
            ->assertSessionHas('status', 'inquiry-received');

        $this->assertDatabaseCount('leads', 1);
        Http::assertSentCount(1);
    }

    public function test_the_inquiry_is_still_accepted_when_slack_cannot_be_reached_and_the_log_has_no_address_or_personal_details(): void
    {
        config(['services.lead_webhook.url' => self::WEBHOOK, 'services.lead_alert.include_contact' => true]);
        Http::fake(fn () => throw new ConnectionException('cURL error 28: timed out for '.self::WEBHOOK));
        Log::spy();

        $this->post('/contact', $this->payload())
            ->assertRedirect(route('contact'))
            ->assertSessionHas('status', 'inquiry-received');

        $lead = Lead::query()->sole();
        Log::shouldHaveReceived('warning')->once()->withArgs(function (string $message, array $context) use ($lead): bool {
            $logged = $message.' '.json_encode($context, JSON_UNESCAPED_UNICODE);

            return $message === 'lead alert failed'
                && $context === ['lead_id' => $lead->id, 'reason' => ConnectionException::class]
                && ! str_contains($logged, 'hooks.slack.com')
                && ! str_contains($logged, self::NAME)
                && ! str_contains($logged, self::PHONE)
                && ! str_contains($logged, self::EMAIL);
        });
    }

    public function test_addresses_other_than_slack_webhooks_are_ignored(): void
    {
        Http::fake();

        foreach (['https://evil.example/hook', 'http://hooks.slack.com/services/T/B/x', 'https://hooks.slack.com.evil.example/services/T/B/x', ['array'], ''] as $address) {
            config(['services.lead_webhook.url' => $address]);
            $this->post('/contact', $this->payload())->assertRedirect(route('contact'));
        }

        Http::assertNothingSent();
        $this->assertDatabaseCount('leads', 5);
    }

    /**
     * @param  array<string, string>  $override
     * @return array<string, string>
     */
    private function payload(array $override = []): array
    {
        return $override + [
            'name' => self::NAME,
            'company' => '주식회사 예시',
            'email' => self::EMAIL,
            'phone' => self::PHONE,
            'service_interest' => 'seo',
            'message' => self::MESSAGE,
        ];
    }
}
