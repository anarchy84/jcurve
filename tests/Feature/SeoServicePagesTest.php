<?php

namespace Tests\Feature;

use App\Http\Controllers\PageController;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeoServicePagesTest extends TestCase
{
    use RefreshDatabase;

    private const PUBLIC_URL = 'https://j-curve.co.kr';

    protected function setUp(): void
    {
        parent::setUp();
        config(['seo.public_url' => self::PUBLIC_URL]);
    }

    public static function pages(): array
    {
        return [
            'naver' => ['naver', 'seoNaver', '네이버 SEO'],
            'technical' => ['technical', 'seoTechnical', '구글 SEO'],
            'migration' => ['migration', 'seoMigration', 'SEO 마이그레이션'],
            'ai-visibility' => ['ai-visibility', 'seoAiVisibility', 'AI 검색 노출'],
            'brand-analysis' => ['brand-analysis', 'seoBrandAnalysis', '브랜드 검색 분석'],
        ];
    }

    #[DataProvider('pages')]
    public function test_explicit_routes_precede_the_legacy_wildcard(string $slug, string $method, string $title): void
    {
        $path = '/services/seo/'.$slug;
        $route = app('router')->getRoutes()->match(Request::create($path));

        $this->assertSame('services.seo.'.$slug, $route->getName());
        $this->assertSame(PageController::class.'@'.$method, $route->getActionName());
        $this->assertSame($path, route('services.seo.'.$slug, [], false));
        $this->assertContains($path, config('seo.services'));
        $this->assertArrayNotHasKey($path, config('seo.preserved_map'));
        $this->assertNotContains($path, config('seo.preserved_map'));
    }

    // Claude 소유 화면이 없거나 미완성이면 이 묶음의 실패를 「화면 대기」로 인계한다.
    #[DataProvider('pages')]
    public function test_service_page_search_and_contact_contract(string $slug, string $method, string $title): void
    {
        $path = '/services/seo/'.$slug;
        $response = $this->get(self::PUBLIC_URL.$path)->assertOk();
        $response->assertViewIs('services.seo.'.$slug);
        $xpath = $this->xpath($response->getContent());

        $this->assertStringContainsString($title, $xpath->evaluate('string(//head/title)'));
        $robots = array_map('trim', explode(',', $xpath->evaluate('string(//head/meta[@name="robots"]/@content)')));
        $this->assertContains('index', $robots);
        $this->assertNotContains('noindex', $robots);
        $this->assertSame(self::PUBLIC_URL.$path, $xpath->evaluate('string(//head/link[@rel="canonical"]/@href)'));
        $this->assertSame(1, $xpath->query('//*[@id="svc-contact"]')->length);
        $this->assertSame(1, $xpath->query('//*[@id="svc-contact"]//form//input[@type="hidden" and @name="source" and @value="svc-seo-'.$slug.'"]')->length);
        $this->get('/sitemaps/services/1.xml')->assertOk()->assertSee(self::PUBLIC_URL.$path, false);
    }

    private function xpath(string $html): DOMXPath
    {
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
