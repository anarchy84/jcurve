<?php

namespace Tests\Feature;

use App\Models\Lead;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Honeypot\ProtectAgainstSpam;
use Tests\TestCase;

/** LP-SEO-01 §4: 화면·검색 노출·문의 저장·기존 문의 회귀 계약. */
class SeoLandingTest extends TestCase
{
    use RefreshDatabase;

    private const PUBLIC_URL = 'https://j-curve.co.kr';

    private const LABEL = 'SEO·GEO·플레이스 광고 랜딩';

    private const ROOT = '//*[contains(concat(" ", normalize-space(@class), " "), " jc-lps ")]';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware([ProtectAgainstSpam::class, ThrottleRequests::class]);
        config([
            'seo.public_url' => self::PUBLIC_URL,
            'services.lead_webhook.url' => null,
            'services.lead_alert.include_contact' => false,
            'services.turnstile.site_key' => null,
            'services.turnstile.secret_key' => null,
        ]);
        Http::preventStrayRequests();
    }

    public function test_public_landing_has_the_exact_search_metadata_and_one_heading(): void
    {
        $xpath = $this->xpath($this->get(self::PUBLIC_URL.'/lp/seo')->assertOk()->getContent());

        $robots = $xpath->evaluate('string(//head/meta[@name="robots"]/@content)');
        $this->assertStringStartsWith('index, follow', $robots);
        $this->assertStringNotContainsString('noindex', $robots);
        $this->assertSame(self::PUBLIC_URL.'/lp/seo', $xpath->evaluate('string(//head/link[@rel="canonical"]/@href)'));
        $this->assertSame('구글 상위노출 · GEO · 네이버 플레이스 — 우리 사이트로 증명합니다 | 제이커브인터렉티브', $xpath->evaluate('string(//head/title)'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        foreach (['구글 상위노출', 'GEO', '네이버 플레이스'] as $term) {
            $this->assertStringContainsString($term, $xpath->evaluate('string(//h1)'));
        }

        $description = $xpath->evaluate('string(//head/meta[@name="description"]/@content)');
        $this->assertGreaterThanOrEqual(80, mb_strlen($description));
        $this->assertLessThanOrEqual(160, mb_strlen($description));
    }

    public function test_non_public_hosts_are_not_indexable(): void
    {
        foreach (['http://localhost', 'https://dev.j-curve.co.kr', 'https://preview.example.test'] as $origin) {
            $xpath = $this->xpath($this->get($origin.'/lp/seo')->assertOk()->getContent());
            $this->assertStringContainsString('noindex', $xpath->evaluate('string(//head/meta[@name="robots"]/@content)'), $origin);
        }
    }

    public function test_sitemap_and_both_llms_versions_include_the_public_landing(): void
    {
        $this->get('/sitemaps/services/1.xml')->assertOk()->assertSee(self::PUBLIC_URL.'/lp/seo', false);
        $this->get('/llms.txt')->assertOk()->assertSee('('.self::PUBLIC_URL.'/lp/seo)', false);
        $this->assertStringContainsString('('.self::PUBLIC_URL.'/lp/seo)', file_get_contents(public_path('llms.txt')));
    }

    public function test_form_action_hidden_values_required_fields_and_topics_match_the_contract(): void
    {
        $xpath = $this->xpath($this->get('/lp/seo')->assertOk()->getContent());
        $form = '//form[@id="lp-form"]';

        $this->assertSame(1, $xpath->query($form)->length);
        $this->assertSame(route('contact.store'), $xpath->evaluate('string('.$form.'/@action)'));
        $this->assertSame('POST', strtoupper($xpath->evaluate('string('.$form.'/@method)')));
        $this->assertSame(1, $xpath->query($form.'//input[@name="_token"]')->length);
        foreach (['source' => 'lp-seo', 'service_interest' => 'seo'] as $name => $value) {
            $this->assertSame(1, $xpath->query($form.'//input[@type="hidden" and @name="'.$name.'" and @value="'.$value.'"]')->length, $name);
        }
        foreach (['name', 'phone', 'email', 'privacy_agree'] as $name) {
            $this->assertSame(1, $xpath->query($form.'//input[@name="'.$name.'" and @required]')->length, $name);
        }
        foreach (['message', 'site', 'company'] as $name) {
            $nodes = $xpath->query($form.'//*[@name="'.$name.'"]');
            $this->assertSame(1, $nodes->length, $name);
            $this->assertFalse($nodes->item(0)->hasAttribute('required'), $name);
        }

        $this->assertSame(1, $xpath->query($form.'//select[@name="topic"]')->length);
        $topics = [];
        foreach ($xpath->query($form.'//select[@name="topic"]/option') as $option) {
            $topics[] = $option->getAttribute('value');
        }
        $this->assertSame(['google', 'geo', 'place', 'all'], $topics);
    }

    public function test_form_action_preserves_all_ad_query_parameters(): void
    {
        $utm = [
            'utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'seo geo',
            'utm_term' => '구글 상위노출', 'utm_content' => 'banner "><script>',
        ];
        $html = $this->get('/lp/seo?'.http_build_query($utm))->assertOk()->getContent();
        $action = $this->xpath($html)->evaluate('string(//form[@id="lp-form"]/@action)');
        parse_str((string) parse_url($action, PHP_URL_QUERY), $query);

        $this->assertSame($utm, $query);
        $this->assertSame(route('contact.store'), strtok($action, '?'));
        $this->assertStringNotContainsString('banner "><script>', $html);
    }

    public function test_eight_visible_faqs_match_json_ld_and_no_other_details_exist(): void
    {
        $html = $this->get('/lp/seo')->assertOk()->getContent();
        $xpath = $this->xpath($html);
        $this->assertSame(1, $xpath->query('//*[@id="lp-faq"]')->length);
        $this->assertSame(8, $xpath->query('//*[@id="lp-faq"]//details')->length);

        $questions = [];
        foreach ($xpath->query('//*[@id="lp-faq"]//details/summary') as $summary) {
            $questions[] = trim(preg_replace('/\s+/u', ' ', $summary->textContent));
        }
        $this->assertCount(8, $questions);
        $faq = $this->schemas($html, 'FAQPage');
        $this->assertCount(1, $faq);
        $this->assertCount(8, $faq[0]['mainEntity']);
        $this->assertSame($questions, array_column($faq[0]['mainEntity'], 'name'));
        $this->assertSame(0, $xpath->query(self::ROOT.'//details[not(ancestor::*[@id="lp-faq"])]')->length);
    }

    public function test_hero_board_and_three_service_illustrations_are_marked_as_examples(): void
    {
        $xpath = $this->xpath($this->get('/lp/seo')->assertOk()->getContent());
        $captions = $xpath->query(self::ROOT.'//*[contains(concat(" ", normalize-space(@class), " "), " jc-lps-board__cap ")]');
        $this->assertSame(1, $captions->length);
        $this->assertStringContainsString('예시 화면', $captions->item(0)->textContent);

        $labels = $xpath->query(self::ROOT.'//*[contains(concat(" ", normalize-space(@class), " "), " jc-lps-art__head ")]/em');
        $this->assertSame(3, $labels->length);
        foreach ($labels as $label) {
            $this->assertStringContainsString('예시', $label->textContent);
        }
    }

    public function test_body_has_no_prices_or_ranking_guarantees_and_keeps_the_disclaimer(): void
    {
        $body = $this->xpath($this->get('/lp/seo')->assertOk()->getContent())->evaluate('string(//main)');

        $this->assertNotSame('', trim($body));
        $this->assertDoesNotMatchRegularExpression('/\d[\d,]*\s*만\s*원/u', $body);
        foreach (['100%', '1위 보장', '상위노출 보장합니다', '순위 보장합니다'] as $claim) {
            $this->assertStringNotContainsString($claim, $body);
        }
        $this->assertStringContainsString('보장하지 않습니다', $body);
    }

    public function test_all_landing_images_have_alt_and_every_local_src_and_srcset_file_exists(): void
    {
        $xpath = $this->xpath($this->get(self::PUBLIC_URL.'/lp/seo')->assertOk()->getContent());
        $this->assertSame(1, $xpath->query(self::ROOT)->length);

        // 증거 카드 개수는 고정하지 않는다. 현재 렌더링한 이미지의 모든 파일만 검사한다.
        foreach ($xpath->query(self::ROOT.'//img') as $img) {
            $this->assertTrue($img->hasAttribute('alt'), $img->getAttribute('src'));
            $this->assertLocalImageExists($img->getAttribute('src'));
            if ($img->hasAttribute('srcset')) {
                foreach (explode(',', $img->getAttribute('srcset')) as $candidate) {
                    $url = preg_split('/\s+/', trim($candidate))[0];
                    $this->assertLocalImageExists($url);
                }
            }
        }
    }

    public function test_every_proof_figure_has_a_dated_caption_even_when_cards_are_added_later(): void
    {
        $xpath = $this->xpath($this->get('/lp/seo')->assertOk()->getContent());
        $this->assertSame(1, $xpath->query('//*[@id="lp-proof"]')->length);

        foreach ($xpath->query('//*[@id="lp-proof"]//figure') as $figure) {
            $this->assertSame(1, $xpath->query('.//figcaption', $figure)->length);
            $this->assertMatchesRegularExpression('/20\d\d-\d\d-\d\d/', $xpath->evaluate('string(.//figcaption)', $figure));
        }
    }

    public function test_success_session_replaces_the_form_and_emits_the_landing_conversion(): void
    {
        $html = $this->withSession(['status' => 'inquiry-received', 'lead_service_interest' => 'seo'])
            ->get('/lp/seo')->assertOk()->getContent();
        $xpath = $this->xpath($html);

        $this->assertSame(1, $xpath->query('//*[@id="lp-done"]')->length);
        $this->assertSame(0, $xpath->query('//form[@id="lp-form"]')->length);
        $this->assertStringContainsString('generate_lead', $html);
        $this->assertStringContainsString("form_type: 'lp-seo'", $html);
    }

    public static function emptyMessages(): array
    {
        return ['empty' => [''], 'missing' => [null], 'whitespace' => [" \t\n "]];
    }

    #[DataProvider('emptyMessages')]
    public function test_empty_message_is_saved_with_the_exact_landing_topic_and_site(?string $message): void
    {
        $response = $this->post(route('contact.store'), $this->inquiry([
            'message' => $message, 'topic' => 'place', 'site' => 'example.co.kr',
        ]), ['Referer' => 'https://evil.example/x']);

        $this->assertAccepted($response);
        $this->assertDatabaseCount('leads', 1);
        $lead = Lead::query()->sole();
        $this->assertSame("[SEO·GEO·플레이스 광고 랜딩 · 관심: 네이버 플레이스 · 사이트: example.co.kr]\n(남긴 말 없음)", $lead->message);
        $this->assertSame('seo', $lead->service_interest);
    }

    public static function topicLabels(): array
    {
        return [
            'google' => ['google', '구글 상위노출(SEO)'],
            'geo' => ['geo', 'AI 검색 노출(GEO)'],
            'place' => ['place', '네이버 플레이스'],
            'all' => ['all', '전부·미정'],
        ];
    }

    #[DataProvider('topicLabels')]
    public function test_topic_labels_are_allowlisted_and_website_plan_is_ignored(string $topic, string $label): void
    {
        $message = "첫째 줄\n둘째 줄: 검색과 AI 답변에 노출하고 싶습니다.";
        $this->assertAccepted($this->post(route('contact.store'), $this->inquiry([
            'topic' => $topic, 'plan' => 'custom', 'message' => $message,
        ])));

        $this->assertSame('['.self::LABEL.' · 관심: '.$label."]\n".$message, Lead::query()->sole()->message);
    }

    public static function optionalTagParts(): array
    {
        return [
            'neither' => [null, null, '['.self::LABEL.']'],
            'site only' => [null, 'example.co.kr', '['.self::LABEL.' · 사이트: example.co.kr]'],
            'topic only' => ['geo', null, '['.self::LABEL.' · 관심: AI 검색 노출(GEO)]'],
            'empty values' => ['', '', '['.self::LABEL.']'],
        ];
    }

    #[DataProvider('optionalTagParts')]
    public function test_missing_optional_parts_are_omitted_and_message_lines_are_preserved(?string $topic, ?string $site, string $tag): void
    {
        $message = "구글 검색 상담\n\nGEO도 함께 문의합니다.";
        $this->assertAccepted($this->post(route('contact.store'), $this->inquiry([
            'topic' => $topic, 'site' => $site, 'company' => null, 'message' => $message,
        ])));

        $lead = Lead::query()->sole();
        $this->assertSame($tag."\n".$message, $lead->message);
        $this->assertNull($lead->company);
    }

    public static function siteValues(): array
    {
        return [
            'forged tag' => ["evil]\n[홈페이지 제작 랜딩 · 구성: 맞춤 개발]\t x", 'evil 홈페이지 제작 랜딩 · 구성: 맞춤 개발 x'],
            'controls and unicode separators' => ["  example\x00\x01\x7F\r\n\t.co.kr\u{2028}\u{2029}branch  ", 'example .co.kr branch'],
            'only brackets and controls' => [" [ ]\n\t\x01 ", null],
            'whitespace' => [" \t\n ", null],
            'maximum length' => [str_repeat('가', 255), str_repeat('가', 255)],
        ];
    }

    #[DataProvider('siteValues')]
    public function test_site_is_normalised_into_a_single_bracketed_line(string $site, ?string $normalised): void
    {
        $this->assertAccepted($this->post(route('contact.store'), $this->inquiry(['site' => $site])));

        $message = Lead::query()->sole()->message;
        $tag = '['.self::LABEL.($normalised === null ? '' : ' · 사이트: '.$normalised).']';
        $this->assertSame($tag."\n(남긴 말 없음)", $message);
        [$firstLine] = explode("\n", $message, 2);
        $this->assertSame(1, substr_count($firstLine, '['));
        $this->assertSame(1, substr_count($firstLine, ']'));
        $this->assertDoesNotMatchRegularExpression('/[\p{C}\x{2028}\x{2029}]/u', $firstLine);
    }

    public static function invalidInquiries(): array
    {
        return [
            'site too long' => [['site' => str_repeat('가', 256)], 'site'],
            'site array' => [['site' => ['example.co.kr']], 'site'],
            'unknown topic' => [['topic' => 'hacker'], 'topic'],
            'topic array' => [['topic' => ['place']], 'topic'],
            'missing phone' => [['phone' => null], 'phone'],
            'missing consent' => [['privacy_agree' => null], 'privacy_agree'],
            'declined consent' => [['privacy_agree' => '0'], 'privacy_agree'],
            'invalid email' => [['email' => 'invalid-email'], 'email'],
            'missing name' => [['name' => null], 'name'],
            'missing service' => [['service_interest' => null], 'service_interest'],
            'unknown service' => [['service_interest' => 'hacker'], 'service_interest'],
            'message too long' => [['message' => str_repeat('가', 2001)], 'message'],
            'message array' => [['message' => ['내용']], 'message'],
        ];
    }

    #[DataProvider('invalidInquiries')]
    public function test_invalid_inquiries_save_nothing_and_return_to_the_allowlisted_form(array $overrides, string $field): void
    {
        $response = $this->post(route('contact.store'), $this->inquiry($overrides), ['Referer' => 'https://evil.example/x']);

        $response->assertStatus(302);
        $this->assertSame(url('/lp/seo').'#lp-contact', $response->headers->get('Location'));
        $response->assertSessionHasErrors([$field])->assertSessionMissing('status');
        $this->assertDatabaseCount('leads', 0);
        Http::assertNothingSent();
    }

    public static function existingSources(): array
    {
        return [
            'website' => ['lp-website', '/lp/website#lp-contact'],
            'general' => [null, '/contact-us/'],
            'service' => ['svc-seo', '/seo/#svc-contact'],
        ];
    }

    #[DataProvider('existingSources')]
    public function test_other_forms_still_require_a_message(?string $source, string $destination): void
    {
        $response = $this->post(route('contact.store'), $this->inquiry(['source' => $source, 'message' => '']));

        $response->assertStatus(302);
        $this->assertSame(url($destination), $response->headers->get('Location'));
        $response->assertSessionHasErrors(['message']);
        $this->assertDatabaseCount('leads', 0);
    }

    public function test_website_form_ignores_seo_topic_and_site_and_keeps_its_plan(): void
    {
        $response = $this->post(route('contact.store'), $this->inquiry([
            'source' => 'lp-website', 'service_interest' => 'wordpress', 'plan' => 'custom',
            'topic' => 'hacker', 'site' => ['ignored'], 'message' => '홈페이지를 만들고 싶습니다.',
        ]));

        $response->assertStatus(302)->assertSessionHasNoErrors();
        $this->assertSame(url('/lp/website').'#lp-contact', $response->headers->get('Location'));
        $message = Lead::query()->sole()->message;
        $this->assertSame("[홈페이지 제작 랜딩 · 구성: 맞춤 개발]\n홈페이지를 만들고 싶습니다.", $message);
        $this->assertStringNotContainsString('관심:', $message);
        $this->assertStringNotContainsString('사이트:', $message);
    }

    public function test_ad_query_parameters_are_stored_with_the_lead(): void
    {
        $utm = ['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'seo-geo'];
        $this->assertAccepted($this->post(route('contact.store', $utm), $this->inquiry()));

        $this->assertSame($utm, Lead::query()->sole()->utm);
    }

    public function test_slack_alert_contains_the_allowlisted_source_and_topic_but_no_site_or_free_text(): void
    {
        $webhook = 'https://hooks.slack.com/services/TEST/TEST/not-a-real-key';
        config(['services.lead_webhook.url' => $webhook]);
        Http::fake(['hooks.slack.com/*' => Http::response('ok')]);

        $this->assertAccepted($this->post(route('contact.store'), $this->inquiry([
            'topic' => 'place', 'site' => 'example.co.kr', 'message' => '상담 전용 비공개 문장',
        ])));

        Http::assertSentCount(1);
        Http::assertSent(function (HttpRequest $request) use ($webhook): bool {
            $this->assertSame($webhook, $request->url());
            $this->assertSame('POST', $request->method());
            // text 이외 필드로 자유 입력이 나가도 잡도록 본문 전체를 검사한다.
            $body = json_encode($request->data(), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $this->assertStringContainsString(self::LABEL.' · 관심: 네이버 플레이스', $request['text']);
            foreach (['example.co.kr', '상담 전용 비공개 문장', 'SEO 상담 고객', '테스트 회사', 'visitor@example.com', '010-1234-5678'] as $privateValue) {
                $this->assertStringNotContainsString($privateValue, $body);
            }

            return true;
        });
    }

    private function assertAccepted(TestResponse $response): void
    {
        // assertRedirect 불일치 때 Laravel 진단 출력이 예외를 내므로 Location을 직접 비교한다.
        $response->assertStatus(302)->assertSessionHasNoErrors();
        $this->assertSame(url('/lp/seo').'#lp-contact', $response->headers->get('Location'));
        $response->assertSessionHas('status', 'inquiry-received')->assertSessionHas('lead_service_interest', 'seo');
    }

    /** @param  array<string, mixed>  $overrides */
    private function inquiry(array $overrides = []): array
    {
        return array_filter(array_replace([
            'name' => 'SEO 상담 고객', 'company' => '테스트 회사', 'email' => 'visitor@example.com',
            'phone' => '010-1234-5678', 'service_interest' => 'seo', 'source' => 'lp-seo',
            'privacy_agree' => '1', 'message' => '',
        ], $overrides), fn ($value) => $value !== null);
    }

    private function assertLocalImageExists(string $url): void
    {
        $path = (string) parse_url($url, PHP_URL_PATH);
        $host = parse_url($url, PHP_URL_HOST);
        if (str_starts_with($path, '/images/') && ($host === null || in_array($host, ['j-curve.co.kr', 'localhost'], true))) {
            $this->assertFileExists(public_path(ltrim(rawurldecode($path), '/')), $url);
        }
    }

    private function xpath(string $html): DOMXPath
    {
        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($dom);
    }

    /** @return list<array<string, mixed>> */
    private function schemas(string $html, string $type): array
    {
        $found = [];
        foreach ($this->xpath($html)->query('//script[@type="application/ld+json"]') as $script) {
            $data = json_decode($script->textContent, true, 512, JSON_THROW_ON_ERROR);
            foreach ($data['@graph'] ?? [$data] as $node) {
                if (is_array($node) && in_array($type, (array) ($node['@type'] ?? []), true)) {
                    $found[] = $node;
                }
            }
        }

        return $found;
    }
}
