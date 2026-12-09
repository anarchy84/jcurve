<?php

namespace Tests\Feature;

use Database\Seeders\GeoAeoInsightSeeder;
use Database\Seeders\InsightCategorySeeder;
use Database\Seeders\KeywordInsightSeeder;
use DOMDocument;
use DOMXPath;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeoServiceVisualsTest extends TestCase
{
    use RefreshDatabase;

    private const PUBLIC_URL = 'https://j-curve.co.kr';

    private const DOCSEO_URL = 'https://docseo.co.kr/';

    protected function setUp(): void
    {
        parent::setUp();
        config(['seo.public_url' => self::PUBLIC_URL]);
        Http::preventStrayRequests();
    }

    public static function pages(): array
    {
        return [
            'seo' => ['/seo/'],
            'aeo' => ['/services/seo/aeo'],
            'geo' => ['/services/seo/geo'],
            'naver' => ['/services/seo/naver'],
            'technical' => ['/services/seo/technical'],
            'migration' => ['/services/seo/migration'],
            'ai-visibility' => ['/services/seo/ai-visibility'],
            'brand-analysis' => ['/services/seo/brand-analysis'],
        ];
    }

    #[DataProvider('pages')]
    public function test_free_check_band_hero_button_and_local_navigation(string $path): void
    {
        $xpath = $this->page($path);
        $band = '//section[@id="free-check"]';
        $this->assertSame(1, $xpath->query($band)->length, $path);
        $button = $xpath->query($band.'//a[@href="'.self::DOCSEO_URL.'"]');
        $this->assertSame(1, $button->length, $path.' free check button');
        $this->assertStringContainsString('SEO·GEO 무료 진단', $button->item(0)->textContent);
        $this->assertSame(1, $xpath->query($band.'//a[@href="'.route('seo.check').'"]')->length, $path.' local check');

        $hero = '//section['.$this->hasClass('landing__hero').']';
        $this->assertSame($path === '/services/seo/geo' ? 0 : 1, $xpath->query($hero.'//a[@href="'.self::DOCSEO_URL.'"]')->length, $path.' hero button');
        $nav = '//*['.$this->hasClass('landing__local-nav').']';
        $this->assertSame(1, $xpath->query($nav)->length, $path.' local navigation');
        $this->assertSame(1, $xpath->query($nav.'//a[@href="#free-check"]')->length, $path.' free check anchor');
        $this->assertDocseoLinkAttributes($xpath);
    }

    public function test_home_keeps_the_local_check_form_and_adds_the_external_diagnostic_button(): void
    {
        $xpath = $this->page('/');
        $tool = '//*['.$this->hasClass('jc-tool').']';
        $links = $xpath->query($tool.'//a[@href="'.self::DOCSEO_URL.'"]');
        $this->assertSame(1, $links->length);
        $this->assertStringContainsString('SEO·GEO 무료 진단', $links->item(0)->textContent);
        $form = '//form['.$this->hasClass('jc-tool').' and @action="'.route('seo.check').'"]';
        $this->assertSame(1, $xpath->query($form)->length);
        $this->assertSame('get', strtolower($xpath->evaluate('string('.$form.'/@method)')));
        $this->assertSame(1, $xpath->query($form.'//input[@name="url" and @type="url" and @required]')->length);
        $this->assertSame(1, $xpath->query($form.'//button[@type="submit"]')->length);
        $this->assertDocseoLinkAttributes($xpath);
    }

    #[DataProvider('pages')]
    public function test_hero_illustration_leading_figure_and_contact_form_remain_single(string $path): void
    {
        $xpath = $this->page($path);
        $hero = '//section['.$this->hasClass('landing__hero').' and '.$this->hasClass('landing__hero--media').']';
        $this->assertSame(1, $xpath->query($hero)->length, $path.' media hero');
        $figure = $hero.'//figure['.$this->hasClass('jc-nc-hero').']';
        $this->assertSame(1, $xpath->query($figure)->length, $path.' hero figure');
        $this->assertSame(1, $xpath->query($figure.'/svg')->length, $path.' direct child svg');
        $this->assertSame(1, $xpath->query($figure.'/svg[@aria-hidden="true"]')->length, $path.' decorative svg');
        $this->assertSame(1, $xpath->query('//h1')->length, $path.' h1');

        // SEO에는 뒤쪽 seo-route 그림도 있다. 히어로와 로컬 탐색 사이의 그림만 센다.
        $leadingFigure = $hero.'/following-sibling::section[1]['.$this->hasClass('jf').']';
        $this->assertSame(1, $xpath->query($leadingFigure)->length, $path.' first section after hero');
        $this->assertSame(1, $xpath->query($leadingFigure.'/following-sibling::*['.$this->hasClass('landing__local-nav').']')->length, $path.' figure before navigation');
        $this->assertSame(1, $xpath->query('//*['.$this->hasClass('landing__local-nav').']/preceding-sibling::section['.$this->hasClass('jf').']')->length, $path.' exactly one leading figure');
        $this->assertSame(1, $xpath->query('//*[@id="svc-contact"]')->length, $path.' contact section');
        $this->assertSame(1, $xpath->query('//*[@id="svc-contact"]//form')->length, $path.' contact form');
    }

    public static function inlineFigures(): array
    {
        return [
            'technical audit' => ['/services/seo/technical', 'tc-audit'],
            'migration timeline' => ['/services/seo/migration', 'mg-timeline'],
            'AI answer record' => ['/services/seo/ai-visibility', 'av-record'],
            'SEO engines' => ['/seo/', 'seo-engines'],
            'SEO terms' => ['/seo/', 'seo-terms'],
        ];
    }

    #[DataProvider('inlineFigures')]
    public function test_inline_figures_are_inside_their_designated_sections(string $path, string $id): void
    {
        $xpath = $this->page($path);
        $section = '//section[@id="'.$id.'"]';
        $this->assertSame(1, $xpath->query($section)->length, $id);
        $this->assertSame(1, $xpath->query($section.'//div['.$this->hasClass('jf').' and '.$this->hasClass('jf--in').']')->length, $path.' #'.$id);
    }

    public function test_seo_route_figure_has_eight_internal_links_that_resolve_with_at_most_one_301(): void
    {
        $xpath = $this->page('/seo/');
        $route = '//section[@id="seo-route" and '.$this->hasClass('jf').']';
        $this->assertSame(1, $xpath->query($route)->length);
        $links = $xpath->query($route.'//a[@href]');
        $this->assertSame(8, $links->length);
        foreach ($links as $link) {
            $href = $link->getAttribute('href');
            $uri = $this->internalUri($href, '/seo/');
            $this->assertNotNull($uri, 'seo-route external link: '.$href);
            $this->assertInternalLinkResolves($uri);
        }
    }

    public function test_seo_hub_keeps_existing_sections_and_adds_all_five_new_sections(): void
    {
        $xpath = $this->page('/seo/');
        // e7474f6의 기존 section id와 SEO-SVC-02의 새 id를 고정한다.
        foreach ([
            'seo-problem', 'seo-diagnostic', 'seo-method', 'seo-ai', 'seo-deliverables',
            'seo-measurement', 'seo-areas', 'seo-drseo', 'seo-fit', 'seo-faq',
            'seo-engines', 'seo-scope', 'seo-cost', 'seo-terms', 'seo-choose',
        ] as $id) {
            $this->assertSame(1, $xpath->query('//section[@id="'.$id.'"]')->length, $id);
        }
    }

    public static function uncoveredFaqPages(): array
    {
        // GEO의 10개 FAQ 비교는 SeoKeywordViewsTest가 이미 수행한다.
        return [
            'seo' => ['/seo/', 'seo-faq', 10],
            'aeo' => ['/services/seo/aeo', 'aeo-faq', 5],
            'naver' => ['/services/seo/naver', 'nv-faq', 7],
            'technical' => ['/services/seo/technical', 'tc-faq', 7],
            'migration' => ['/services/seo/migration', 'mg-faq', 7],
            'ai-visibility' => ['/services/seo/ai-visibility', 'av-faq', 7],
            'brand-analysis' => ['/services/seo/brand-analysis', 'ba-faq', 6],
        ];
    }

    #[DataProvider('uncoveredFaqPages')]
    public function test_visible_faq_questions_match_the_schema_count_and_order(string $path, string $id, int $count): void
    {
        $xpath = $this->page($path);
        $visible = [];
        foreach ($xpath->query('//section[@id="'.$id.'"]//details/summary') as $summary) {
            $visible[] = $this->normalize($summary->textContent);
        }
        $faqs = [];
        foreach ($xpath->query('//script[@type="application/ld+json"]') as $script) {
            $data = json_decode($script->textContent, true, flags: JSON_THROW_ON_ERROR);
            foreach ($data['@graph'] ?? [$data] as $node) {
                if (in_array('FAQPage', (array) ($node['@type'] ?? []), true)) {
                    $faqs[] = $node;
                }
            }
        }
        $this->assertCount(1, $faqs, $path.' FAQPage');
        $this->assertCount($count, $visible, $path.' visible FAQ');
        $this->assertCount($count, $faqs[0]['mainEntity'], $path.' schema FAQ');
        $this->assertSame($visible, array_column($faqs[0]['mainEntity'], 'name'), $path.' FAQ order');
        if ($path === '/seo/') {
            $this->assertSame([
                'SEO는 얼마나 걸리나요?',
                '검색광고와 SEO는 무엇이 다른가요?',
                '백링크만 늘리면 순위가 오르나요?',
                'AEO와 GEO를 하면 AI 답변에 반드시 나오나요?',
                '기존 사이트를 유지한 채 진행할 수 있나요?',
            ], array_slice($visible, 0, 5), 'original five SEO questions');
        }
    }

    public function test_seo_hub_title_description_and_canonical_keep_the_baseline_values(): void
    {
        $xpath = $this->page('/seo/');
        $this->assertSame(1, $xpath->query('//head/title')->length);
        $this->assertSame(1, $xpath->query('//head/meta[@name="description"]')->length);
        // e7474f6 원문. 실행 시 현재 Blade에서 기대값을 뽑지 않는다.
        $this->assertSame('구글 네이버 SEO 업체 | 검색엔진 최적화 전문 | 제이커브', $xpath->evaluate('string(//head/title)'));
        $this->assertSame('10년간 1,000여 개의 SEO 프로젝트를 성공적으로 수행하며 얻은 검색엔진최적화에 대한 깊은 이해와 경험을 바탕으로, 귀사에 딱 맞는 맞춤형 SEO 전략을 제시해드립니다. 전문적인 키워드 분석과 최적화. 지속가능한 트래픽 성장을 위한 과정을 함께합니다. 무료 컨설팅을 신청하세요.', $xpath->evaluate('string(//head/meta[@name="description"]/@content)'));
        $this->assertSame(1, $xpath->query('//head/link[@rel="canonical"]')->length);
        $this->assertSame(self::PUBLIC_URL.'/seo/', $xpath->evaluate('string(//head/link[@rel="canonical"]/@href)'));
    }

    public function test_aeo_and_geo_canonicals_keep_their_public_paths(): void
    {
        // 신규 5쪽의 정확한 canonical 값은 SeoServicePagesTest가 이미 고정한다.
        foreach (['/services/seo/aeo', '/services/seo/geo'] as $path) {
            $xpath = $this->page($path);
            $this->assertSame(1, $xpath->query('//head/link[@rel="canonical"]')->length, $path);
            $this->assertSame(self::PUBLIC_URL.$path, $xpath->evaluate('string(//head/link[@rel="canonical"]/@href)'), $path);
        }
    }

    public function test_seo_hub_ids_fragments_and_all_internal_links_are_valid(): void
    {
        // 칼럼 링크는 실제 공개 원고를 격리된 테스트 DB에 넣고 검사한다.
        $this->seed([InsightCategorySeeder::class, KeywordInsightSeeder::class, GeoAeoInsightSeeder::class]);
        $xpath = $this->page('/seo/');
        $ids = [];
        foreach ($xpath->query('//*[@id]') as $element) {
            $id = $element->getAttribute('id');
            $this->assertNotSame('', $id);
            $this->assertArrayNotHasKey($id, $ids, 'duplicate id: '.$id);
            $ids[$id] = true;
        }
        $internalLinks = [];
        $fragmentLinks = 0;
        foreach ($xpath->query('//a[@href]') as $link) {
            $uri = $this->internalUri($link->getAttribute('href'), '/seo/');
            if ($uri === null) {
                continue;
            }
            if ($uri->getPath() === '/seo/' && $uri->getFragment() !== '') {
                $fragment = rawurldecode($uri->getFragment());
                $this->assertArrayHasKey($fragment, $ids, 'missing fragment: '.(string) $uri);
                $fragmentLinks++;
            }
            $internalLinks[(string) $uri->withFragment('')] = $uri->withFragment('');
        }
        $this->assertGreaterThan(0, $fragmentLinks);
        $this->assertNotEmpty($internalLinks);
        foreach ($internalLinks as $uri) {
            $this->assertInternalLinkResolves($uri);
        }
        Http::assertNothingSent();
    }

    public static function newSeoSections(): array
    {
        return array_map(fn ($id) => [$id], ['seo-engines', 'seo-scope', 'seo-cost', 'seo-terms', 'seo-choose']);
    }

    #[DataProvider('newSeoSections')]
    public function test_new_seo_sections_do_not_publish_prices_or_ranking_promises(string $id): void
    {
        $xpath = $this->page('/seo/');
        $section = '//section[@id="'.$id.'"]';
        $this->assertSame(1, $xpath->query($section)->length, $id);
        $text = $this->normalize($xpath->evaluate('string('.$section.')'));
        $this->assertNotSame('', $text);
        $this->assertDoesNotMatchRegularExpression('/(?:보장|약속)\s*합니다|1\s*위/u', $text, $id.' ranking promise');
        if (in_array($id, ['seo-scope', 'seo-cost'], true)) {
            $this->assertDoesNotMatchRegularExpression('/\d[\d,.]*\s*(?:만\s*원|원)/u', $text, $id.' price');
        }
    }

    private function assertDocseoLinkAttributes(DOMXPath $xpath): void
    {
        $links = $xpath->query('//a[@href="'.self::DOCSEO_URL.'"]');
        $this->assertGreaterThan(0, $links->length);
        foreach ($links as $link) {
            $this->assertSame('_blank', $link->getAttribute('target'), $link->textContent);
            $this->assertContains('noopener', preg_split('/\s+/', trim($link->getAttribute('rel'))), $link->textContent);
        }
    }

    private function internalUri(string $href, string $path): ?Uri
    {
        $uri = UriResolver::resolve(new Uri(self::PUBLIC_URL.$path), new Uri($href));

        return in_array($uri->getScheme(), ['http', 'https'], true) && $uri->getHost() === 'j-curve.co.kr' ? $uri : null;
    }

    private function assertInternalLinkResolves(Uri $uri): void
    {
        $response = $this->get((string) $uri->withFragment(''));
        if ($response->getStatusCode() === 301) {
            $location = $response->headers->get('Location');
            $this->assertNotNull($location, (string) $uri.' missing 301 Location');
            $target = $this->internalUri($location, $uri->getPath());
            $this->assertNotNull($target, (string) $uri.' redirects outside the site');
            $response = $this->get((string) $target->withFragment(''));
        }
        $this->assertSame(200, $response->getStatusCode(), (string) $uri.' must resolve to 200 with at most one 301');
    }

    private function hasClass(string $class): string
    {
        return 'contains(concat(" ", normalize-space(@class), " "), " '.$class.' ")';
    }

    private function normalize(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private function page(string $path): DOMXPath
    {
        $html = $this->get(self::PUBLIC_URL.$path)->assertOk()->getContent();
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        return new DOMXPath($document);
    }
}
