<?php

namespace Tests\Feature;

use App\Models\Lead;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Spatie\Honeypot\ProtectAgainstSpam;
use Tests\TestCase;

/**
 * 홈페이지 제작 · SEO · GEO 광고 랜딩 /lp/website (2026-12-08).
 *
 * 지키는 것
 * - 검색 노출: 색인 허용 · 대표 주소 · 사이트맵·llms 등록(제스토 12/8 「검색 되게 해야지 당연히」)
 * - 가격 비공개 · 지어낸 후기 없음(실제 후기를 넣기 전에는 후기 구역이 화면에 없다)
 * - 랜딩에서 보낸 문의는 랜딩 폼 자리로 되돌아오고, 문의 내용 앞에 표시가 붙는다
 * - 되돌아갈 주소를 화면이 보낸 값으로 정하지 않는다(다른 사이트로 보내기 불가)
 * - SEO·GEO 서비스 페이지의 닥터SEO 안내가 기존 구역·문장을 지우지 않았다
 */
class WebsiteLandingTest extends TestCase
{
    use RefreshDatabase;

    private const PUBLIC_URL = 'https://j-curve.co.kr';

    private const TAG = '[홈페이지 제작 랜딩';

    protected function setUp(): void
    {
        parent::setUp();
        config(['seo.public_url' => self::PUBLIC_URL]);
    }

    public function test_landing_is_open_to_search_and_listed_in_sitemap_and_llms(): void
    {
        $html = $this->get(self::PUBLIC_URL.'/lp/website')->assertOk()->getContent();
        $xpath = $this->xpath($html);

        $robots = $xpath->evaluate('string(//head/meta[@name="robots"]/@content)');
        $this->assertStringStartsWith('index, follow', $robots);
        $this->assertStringNotContainsString('noindex', $robots);
        $this->assertSame(self::PUBLIC_URL.'/lp/website', $xpath->evaluate('string(//head/link[@rel="canonical"]/@href)'));
        $this->assertSame('홈페이지 제작 — 검색과 AI 답변에서 발견되는 사이트 | 제이커브인터렉티브', $xpath->evaluate('string(//head/title)'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertStringContainsString('홈페이지 제작', $xpath->evaluate('string(//h1)'));

        $description = $xpath->evaluate('string(//head/meta[@name="description"]/@content)');
        $this->assertGreaterThanOrEqual(80, mb_strlen($description));
        $this->assertLessThanOrEqual(160, mb_strlen($description));
        $this->assertStringContainsString('홈페이지 제작', $description);

        $this->get('/sitemaps/services/1.xml')->assertOk()->assertSee(self::PUBLIC_URL.'/lp/website', false);
        $this->get('/llms.txt')->assertOk()->assertSee('('.self::PUBLIC_URL.'/lp/website)', false);
        // 운영 웹서버는 정적 public/llms.txt 를 라우트보다 먼저 내준다 — 그 파일에도 있어야 한다.
        $this->assertStringContainsString('(https://j-curve.co.kr/lp/website)', file_get_contents(public_path('llms.txt')));

        // 공개 도메인이 아닌 곳(개발·시험 서버)에서는 예전처럼 색인을 막는다.
        $this->assertSame('noindex, nofollow', $this->xpath($this->get('/lp/website')->getContent())->evaluate('string(//head/meta[@name="robots"]/@content)'));
    }

    public function test_landing_is_reachable_from_the_site_menu_and_services_index(): void
    {
        $url = route('lp.website');

        // 공용 메뉴(헤더 메가메뉴 · 모바일 메뉴 · 푸터)는 모든 화면에 나간다 — 첫 화면과 관련 서비스 화면에서 확인한다.
        foreach (['/', '/seo/', '/wordpress-agency/', '/contact-us/'] as $path) {
            $xpath = $this->xpath($this->get($path)->assertOk()->getContent());
            $this->assertGreaterThanOrEqual(1, $xpath->query('//header//a[@href="'.$url.'" and contains(normalize-space(.), "홈페이지 제작")]')->length, $path.' header');
            $this->assertGreaterThanOrEqual(1, $xpath->query('//footer//a[@href="'.$url.'" and normalize-space(.)="홈페이지 제작"]')->length, $path.' footer');
        }

        // 서비스 전체 보기에 카드가 있고, 기존 워드프레스 카드는 그대로다.
        $services = $this->xpath($this->get('/services')->assertOk()->getContent());
        $this->assertSame(1, $services->query('//main//a[contains(@class, "subcard") and @href="'.$url.'"]')->length);
        $this->assertSame(1, $services->query('//main//a[contains(@class, "subcard")]/strong[normalize-space(.)="워드프레스 제작·운영"]')->length);

        // 랜딩에 있을 때 헤더의 「마케팅 서비스」가 현재 위치로 표시된다.
        $landing = $this->get('/lp/website')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/aria-current="page"[^>]*>\s*마케팅 서비스|마케팅 서비스[^<]*<\/a>/u', $landing);
    }

    public function test_landing_shows_no_prices_and_no_invented_reviews(): void
    {
        $html = $this->get('/lp/website')->assertOk()->getContent();
        $xpath = $this->xpath($html);
        // 본문 전체(<main>)를 본다 — 랜딩 틀(.jc-web) 밖에 적은 글도 놓치지 않게.
        $body = $xpath->evaluate('string(//main)');

        $this->assertNotSame('', trim($body));
        // 금액 표기(예: 50만원, 1,200,000원, ₩) 가 본문에 없어야 한다. 373억+ 는 광고 집행 실적이라 대상이 아니다.
        $this->assertDoesNotMatchRegularExpression('/\d[\d,.]*\s*(만\s*원|천\s*원|원(?![가-힣])|₩)|₩/u', $body);
        $this->assertStringContainsString('견적 문의', $body);

        // 실제 후기를 넣기 전에는 후기 구역 자체가 화면에 없다. 실제 후기를 넣는 날 이 단언을 함께 고친다.
        $this->assertStringNotContainsString('jc-web-reviews', $html);
        $this->assertStringNotContainsString('<blockquote', $html);
        $this->assertSame([], $this->schemas($html, 'Review'));
        $this->assertSame([], $this->schemas($html, 'AggregateRating'));

        // 집행 실적 숫자에는 「제작 건수가 아니다」라는 고지가 붙어 있어야 한다.
        $this->assertStringContainsString('373억+', $body);
        $this->assertStringContainsString('홈페이지 제작 건수가 아닙니다', $body);
    }

    public function test_faq_schema_matches_the_visible_faq(): void
    {
        $html = $this->get('/lp/website')->assertOk()->getContent();
        $xpath = $this->xpath($html);

        $visible = [];
        foreach ($xpath->query('//*[@id="lp-faq"]//details/summary') as $summary) {
            $visible[] = trim(preg_replace('/\s+/u', ' ', $summary->textContent));
        }
        $faq = $this->schemas($html, 'FAQPage');

        $this->assertCount(1, $faq);
        $this->assertGreaterThanOrEqual(8, count($visible));
        $this->assertSame($visible, array_map(fn ($q) => $q['name'], $faq[0]['mainEntity']));
    }

    public function test_form_carries_the_landing_mark_and_ad_parameters(): void
    {
        $html = $this->get('/lp/website?utm_source=google&utm_medium=cpc&utm_campaign=web%20"><script>')->assertOk()->getContent();
        $xpath = $this->xpath($html);

        $action = $xpath->evaluate('string(//form[@id="lp-form"]/@action)');
        parse_str((string) parse_url($action, PHP_URL_QUERY), $query);
        $this->assertSame(['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'web "><script>'], $query);
        $this->assertStringNotContainsString('web "><script>', $html);

        $this->assertSame('lp-website', $xpath->evaluate('string(//form[@id="lp-form"]//input[@name="source"]/@value)'));
        $this->assertSame(1, $xpath->query('//form[@id="lp-form"]//input[@name="_token"]')->length);
        $this->assertSame(1, $xpath->query('//form[@id="lp-form"]//input[@name="phone" and @required]')->length);
        $this->assertSame(1, $xpath->query('//form[@id="lp-form"]//input[@name="privacy_agree" and @type="checkbox" and @required]')->length);

        $plans = [];
        foreach ($xpath->query('//form[@id="lp-form"]//select[@name="plan"]/option') as $option) {
            $plans[] = $option->getAttribute('value');
        }
        $this->assertSame(['', 'intro', 'sales', 'content', 'custom'], $plans);
    }

    public function test_landing_inquiry_is_tagged_and_returns_to_the_landing_form(): void
    {
        $this->withoutMiddleware(ProtectAgainstSpam::class);

        $this->post(route('contact.store', ['utm_source' => 'google', 'utm_campaign' => 'web']), $this->inquiry(['plan' => 'sales']))
            ->assertRedirect(route('lp.website').'#lp-contact')
            ->assertSessionHas('status', 'inquiry-received')
            ->assertSessionHas('lead_service_interest', 'wordpress');

        $lead = Lead::query()->sole();
        $this->assertSame("[홈페이지 제작 랜딩 · 구성: 영업·문의형]\n회사 소개 홈페이지를 새로 만들고 싶습니다.", $lead->message);
        $this->assertSame('wordpress', $lead->service_interest);
        $this->assertSame('010-0000-0000', $lead->phone);
        $this->assertSame(['utm_source' => 'google', 'utm_campaign' => 'web'], $lead->utm);

        // 되돌아온 랜딩은 폼 대신 접수 안내를 보여 준다(한 번만).
        $this->get('/lp/website')->assertOk()->assertSee('id="lp-done"', false)->assertDontSee('id="lp-form"', false);
        $this->get('/lp/website')->assertOk()->assertSee('id="lp-form"', false)->assertDontSee('id="lp-done"', false);
    }

    public function test_plan_outside_the_list_is_dropped(): void
    {
        // 여러 번 보내 보는 테스트라 접수 횟수 제한(1분 5회)만 끈다. 제한 자체는 routes/web.php 에 그대로 있다.
        $this->withoutMiddleware([ProtectAgainstSpam::class, ThrottleRequests::class]);

        foreach ([null, '', 'premium', '<script>alert(1)</script>', ['sales']] as $i => $plan) {
            $this->post(route('contact.store'), $this->inquiry(['plan' => $plan, 'email' => "plan{$i}@example.com"]))
                ->assertRedirect(route('lp.website').'#lp-contact');

            $this->assertSame(
                "[홈페이지 제작 랜딩]\n회사 소개 홈페이지를 새로 만들고 싶습니다.",
                Lead::query()->where('email', "plan{$i}@example.com")->sole()->message
            );
        }
    }

    public function test_source_value_can_never_choose_where_the_visitor_is_sent(): void
    {
        $this->withoutMiddleware([ProtectAgainstSpam::class, ThrottleRequests::class]);

        // 앞뒤 빈칸은 프레임워크가 먼저 지우므로('lp-website ' → 'lp-website') 목록에 넣지 않는다 — 그 값은 인정된 값 그대로다.
        $attempts = ['https://evil.example/', '//evil.example', 'lp.website', 'contact', 'LP-WEBSITE', 'lp-website/../evil', 'lp-website#https://evil.example', ['lp-website'], null];
        foreach ($attempts as $i => $source) {
            $response = $this->post(route('contact.store'), $this->inquiry(['source' => $source, 'plan' => 'sales', 'email' => "src{$i}@example.com"]));

            $this->assertSame(route('contact'), $response->headers->get('Location'), 'source: '.json_encode($source));
            // 인정하지 않은 값이면 일반 문의로 다룬다 — 표시도 붙지 않는다.
            $this->assertSame('회사 소개 홈페이지를 새로 만들고 싶습니다.', Lead::query()->where('email', "src{$i}@example.com")->sole()->message);
        }
    }

    public function test_landing_requires_phone_and_consent_but_the_general_form_does_not(): void
    {
        $this->withoutMiddleware(ProtectAgainstSpam::class);

        $response = $this->from('/lp/website')
            ->post(route('contact.store'), $this->inquiry(['phone' => '', 'privacy_agree' => null]));
        $response->assertStatus(302)->assertSessionHasErrors(['phone', 'privacy_agree']);
        $this->assertSame(url('/lp/website').'#lp-contact', $response->headers->get('Location'));
        $this->assertSame(0, Lead::query()->count());

        // 오류로 되돌아온 랜딩은 한국어 안내를 보여 주고, 적어 둔 내용을 지우지 않는다.
        // (assertSessionHasErrors 가 세션의 오류 정보를 꺼내 쓰므로, 화면 확인은 같은 요청을 한 번 더 보낸 뒤에 한다.)
        $response = $this->from('/lp/website')
            ->post(route('contact.store'), $this->inquiry(['phone' => '', 'privacy_agree' => null]));
        $response->assertStatus(302);
        $this->assertSame(url('/lp/website').'#lp-contact', $response->headers->get('Location'));
        $this->assertSame(0, Lead::query()->count());
        $this->get('/lp/website')->assertOk()
            ->assertSee('id="lp-form-error"', false)
            ->assertSee('연락처를 입력해 주세요.')
            ->assertSee('개인정보 수집·이용에 동의해 주세요.')
            ->assertSee('회사 소개 홈페이지를 새로 만들고 싶습니다.');

        // 일반 문의(/contact)는 예전 그대로 연락처·동의 없이 접수된다.
        $this->post(route('contact.store'), $this->inquiry(['source' => null, 'phone' => '', 'privacy_agree' => null]))
            ->assertRedirect(route('contact'))
            ->assertSessionHasNoErrors();
        $this->assertSame(1, Lead::query()->count());
        $this->assertNull(Lead::query()->sole()->phone);
    }

    public function test_landing_still_opens_after_non_text_values_are_rejected(): void
    {
        $this->withoutMiddleware(ProtectAgainstSpam::class);

        $junk = ['<script>'];
        $response = $this->from('/lp/website')
            ->post(route('contact.store'), $this->inquiry([
                'name' => $junk, 'company' => $junk, 'phone' => $junk, 'email' => $junk, 'message' => $junk,
                'service_interest' => $junk, 'plan' => $junk, 'privacy_agree' => $junk,
            ]));
        $response->assertStatus(302);
        $this->assertSame(url('/lp/website').'#lp-contact', $response->headers->get('Location'));
        $this->assertSame(0, Lead::query()->count());

        // 되돌아온 랜딩이 그 값을 찍으려다 멈추지 않고, 오류 안내와 빈 폼을 보여 준다.
        $html = $this->get('/lp/website')->assertOk()->assertSee('id="lp-form-error"', false)->getContent();
        $this->assertSame('', $this->xpath($html)->evaluate('string(//form[@id="lp-form"]//input[@name="name"]/@value)'));
        $this->assertStringNotContainsString('<script>', $this->xpath($html)->evaluate('string(//form[@id="lp-form"]//textarea[@name="message"])'));
    }

    public function test_seo_and_geo_pages_introduce_dr_seo_without_dropping_existing_copy(): void
    {
        $seo = $this->get('/seo/')->assertOk()->getContent();
        $this->assertOrder($seo, ['id="seo-areas"', 'id="seo-drseo"', 'id="seo-fit"', 'id="seo-faq"']);
        $this->assertContains('https://docseo.co.kr/', $this->hrefsIn($seo, 'seo-drseo'));
        $this->assertContains('https://docseo.co.kr/seo/', $this->hrefsIn($seo, 'seo-drseo'));
        foreach (['검색되는 플랫폼과 목적에 맞춰', 'SEO가 필요한 순간과, 먼저 준비할 것', 'SEO를 시작하기 전에', '순위 약속보다, 지금 막힌 이유부터'] as $kept) {
            $this->assertStringContainsString($kept, $seo);
        }

        $geo = $this->get('/services/seo/geo')->assertOk()->getContent();
        $this->assertOrder($geo, ['id="geo-monitoring"', 'id="geo-drseo"', 'id="geo-faq"']);
        $this->assertContains('https://docseo.co.kr/geo-services/', $this->hrefsIn($geo, 'geo-drseo'));
        $this->assertContains('https://docseo.co.kr/', $this->hrefsIn($geo, 'geo-drseo'));
        foreach (['추천 여부보다, 정확히 설명되는지부터', 'GEO를 시작하기 전에', 'AI가 지금 우리 회사를 어떻게 설명하는지부터'] as $kept) {
            $this->assertStringContainsString($kept, $geo);
        }

        // 랜딩에도 같은 안내가 있다.
        $this->assertContains('https://docseo.co.kr/', $this->hrefsIn($this->get('/lp/website')->getContent(), 'lp-geo'));
    }

    public function test_every_landing_file_the_page_points_to_exists(): void
    {
        $html = $this->get('/lp/website')->assertOk()->getContent();
        $xpath = $this->xpath($html);

        $paths = [];
        foreach ($xpath->query('//img[@src] | //link[@rel="stylesheet"][@href] | //script[@src]') as $node) {
            $url = $node->getAttribute($node->nodeName === 'link' ? 'href' : 'src');
            $path = (string) parse_url($url, PHP_URL_PATH);
            if (preg_match('#^/(images/lp/website/|css/jc-web\.css$|js/jc-web\.js$)#', $path)) {
                $paths[] = $path;
            }
        }

        $this->assertContains('/css/jc-web.css', $paths);
        $this->assertContains('/js/jc-web.js', $paths);
        $this->assertGreaterThanOrEqual(7, count(array_filter($paths, fn ($p) => str_starts_with($p, '/images/lp/website/'))));
        foreach (array_unique($paths) as $path) {
            $this->assertFileExists(public_path(ltrim($path, '/')), $path);
        }
    }

    /** @param  array<string, mixed>  $overrides */
    private function inquiry(array $overrides = []): array
    {
        return array_filter(array_replace([
            'name' => '홍길동',
            'company' => '테스트 상사',
            'email' => 'lead@example.com',
            'phone' => '010-0000-0000',
            'service_interest' => 'wordpress',
            'message' => '회사 소개 홈페이지를 새로 만들고 싶습니다.',
            'source' => 'lp-website',
            'privacy_agree' => '1',
        ], $overrides), fn ($value) => $value !== null);
    }

    /** @param  list<string>  $needles */
    private function assertOrder(string $html, array $needles): void
    {
        $last = -1;
        foreach ($needles as $needle) {
            $this->assertSame(1, substr_count($html, $needle), $needle);
            $position = strpos($html, $needle);
            $this->assertGreaterThan($last, $position, $needle);
            $last = $position;
        }
    }

    /** @return list<string> */
    private function hrefsIn(string $html, string $id): array
    {
        $hrefs = [];
        foreach ($this->xpath($html)->query('//*[@id="'.$id.'"]//a[@href]') as $a) {
            $hrefs[] = $a->getAttribute('href');
        }

        return $hrefs;
    }

    private function xpath(string $html): DOMXPath
    {
        $dom = new DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();

        return new DOMXPath($dom);
    }

    /** @return list<array<string, mixed>> */
    private function schemas(string $html, string $type): array
    {
        $found = [];
        foreach ($this->xpath($html)->query('//script[@type="application/ld+json"]') as $script) {
            $data = json_decode($script->textContent, true);
            $nodes = isset($data['@graph']) ? $data['@graph'] : [$data];
            foreach ($nodes as $node) {
                if (is_array($node) && ($node['@type'] ?? null) === $type) {
                    $found[] = $node;
                }
            }
        }

        return $found;
    }
}
