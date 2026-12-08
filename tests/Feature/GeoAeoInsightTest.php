<?php

namespace Tests\Feature;

use App\Models\Insight;
use App\Models\InsightCategory;
use App\Models\User;
use Database\Seeders\GeoAeoInsightSeeder;
use Database\Seeders\InsightCategorySeeder;
use Database\Seeders\KeywordInsightSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Tests\TestCase;

/**
 * GEO·AEO 게시판과 칼럼 12편(kw02).
 * 지키는 것: 원고 = 배포 사본 · 여러 번 넣어도 같음 · 빠진 원고가 있으면 아무것도 안 넣음 ·
 *           글마다 제목·설명·대표 주소·FAQ 구조화 데이터 · 게시판 제목·색인 · 글 속 내부 링크가 전부 열림.
 */
class GeoAeoInsightTest extends TestCase
{
    use RefreshDatabase;

    private const PUBLIC_URL = 'https://j-curve.co.kr';

    protected function setUp(): void
    {
        parent::setUp();
        config(['seo.public_url' => self::PUBLIC_URL]);
        $this->travelTo(Carbon::parse('2026-12-09 01:00:30', 'UTC'));
    }

    public function test_deployable_copies_are_byte_identical_to_the_manuscripts(): void
    {
        $this->assertCount(12, $this->manifest());
        foreach (['manifest.json', ...array_column($this->manifest(), 'file')] as $file) {
            $this->assertSame(
                file_get_contents(base_path('docs/content/articles/kw02/'.$file)),
                file_get_contents(database_path('content/kw02/'.$file)),
                $file,
            );
        }
        // 원고 폴더에 목록에 없는 글이 남아 있으면 안 된다
        $this->assertSame(
            collect($this->manifest())->pluck('file')->sort()->values()->all(),
            collect(File::files(database_path('content/kw02')))->map->getFilename()->reject(fn ($f) => $f === 'manifest.json')->sort()->values()->all(),
        );
    }

    public function test_seeding_adds_two_boards_and_twelve_articles_and_a_second_run_changes_nothing(): void
    {
        // 운영처럼 게시판이 아직 없는 상태에서 시작한다
        InsightCategory::query()->create(['slug' => 'seo', 'name' => 'SEO']);
        $this->seed(GeoAeoInsightSeeder::class);

        $this->assertSame(['aeo' => 'AEO', 'geo' => 'GEO', 'seo' => 'SEO'], InsightCategory::query()->orderBy('slug')->pluck('name', 'slug')->all());
        $this->assertDatabaseCount('insights', 12);
        $this->assertSame(12, Insight::query()->published()->count());
        $author = User::query()->where('email', 'jcurve19@gmail.com')->sole();

        $now = now()->startOfMinute();
        foreach ($this->manifest() as $index => $article) {
            $insight = Insight::query()->where('slug', $article['slug'])->sole();
            foreach (['title', 'excerpt', 'meta_title', 'meta_description'] as $field) {
                $this->assertSame($article[$field], $insight->{$field}, $article['file'].' '.$field);
            }
            $this->assertSame(file_get_contents(database_path('content/kw02/'.$article['file'])), $insight->getRawOriginal('content'));
            $this->assertSame($article['category_slug'], $insight->category->slug);
            $this->assertSame($author->id, $insight->user_id);
            // 목록 순서 = 원고 목록 순서: 첫 글이 가장 늦은 시각
            $this->assertTrue($insight->published_at->equalTo($now->copy()->subMinutes($index)), $article['file']);
        }
        $this->assertSame(['geo' => 6, 'aeo' => 3, 'seo' => 3], collect($this->manifest())->countBy('category_slug')->all());

        $first = Insight::query()->orderBy('id')->get()->map->getRawOriginal()->all();
        $firstAuthor = $author->getRawOriginal();
        $this->travelTo(now()->addDays(5));
        $this->artisan('db:seed', ['--class' => GeoAeoInsightSeeder::class, '--no-interaction' => true])
            ->expectsOutput('GEO·AEO insights upserted: 12 (new: 0, moved to GEO board: 0)')
            ->assertSuccessful();

        $this->assertSame($first, Insight::query()->orderBy('id')->get()->map->getRawOriginal()->all());
        $this->assertSame($firstAuthor, $author->fresh()->getRawOriginal());
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('insight_categories', 3);
    }

    public function test_the_two_older_geo_articles_move_to_the_geo_board_and_nothing_else_about_them_changes(): void
    {
        // 운영 상태를 그대로 만든다: 11월 글 9편이 있고, GEO 글 2편은 SEO 게시판에, GEO·AEO 게시판은 아직 없다
        $this->seed([InsightCategorySeeder::class, KeywordInsightSeeder::class]);
        $seo = InsightCategory::query()->where('slug', 'seo')->sole();
        $older = ['geo-성과-측정-언급률-인용률-지표', 'ai-답변-출처가-되는-페이지-만드는-법'];
        Insight::query()->whereIn('slug', $older)->toBase()->update(['category_id' => $seo->id]);
        InsightCategory::query()->whereIn('slug', ['geo', 'aeo'])->delete();
        $this->assertSame(2, Insight::query()->whereIn('slug', $older)->where('category_id', $seo->id)->count());
        $before = Insight::query()->orderBy('id')->get()->keyBy('slug')->map->getRawOriginal()->all();
        $this->assertCount(9, $before);

        $this->travelTo(now()->addDays(3));
        $this->artisan('db:seed', ['--class' => GeoAeoInsightSeeder::class, '--no-interaction' => true])
            ->expectsOutput('GEO·AEO insights upserted: 12 (new: 12, moved to GEO board: 2)')
            ->assertSuccessful();

        $geo = InsightCategory::query()->where('slug', 'geo')->sole();
        $after = Insight::query()->whereIn('slug', array_keys($before))->orderBy('id')->get()->keyBy('slug')->map->getRawOriginal()->all();
        foreach ($before as $slug => $row) {
            if (in_array($slug, $older, true)) {
                // 게시판 칸만 바뀐다 — 제목·본문·발행 시각·수정 시각은 그대로
                $this->assertSame($geo->id, $after[$slug]['category_id'], $slug);
                $this->assertSame([...$row, 'category_id' => $geo->id], $after[$slug], $slug);
            } else {
                $this->assertSame($row, $after[$slug], $slug);
            }
        }
        // 주소는 그대로 열리고, GEO 게시판 목록에 두 글이 보인다
        $board = $this->get('/insights/category/geo')->assertOk();
        foreach ($older as $slug) {
            $board->assertSee($before[$slug]['title'], false);
            $this->get('/insights/'.$slug)->assertOk();
        }

        // 다시 돌리면 옮길 글이 없다
        $again = Insight::query()->orderBy('id')->get()->map->getRawOriginal()->all();
        $this->artisan('db:seed', ['--class' => GeoAeoInsightSeeder::class, '--no-interaction' => true])
            ->expectsOutput('GEO·AEO insights upserted: 12 (new: 0, moved to GEO board: 0)')
            ->assertSuccessful();
        $this->assertSame($again, Insight::query()->orderBy('id')->get()->map->getRawOriginal()->all());
    }

    public function test_an_older_geo_article_someone_put_on_another_board_is_not_moved(): void
    {
        $this->seed([InsightCategorySeeder::class, KeywordInsightSeeder::class]);
        $seo = InsightCategory::query()->where('slug', 'seo')->sole();
        $reward = InsightCategory::query()->where('slug', 'reward')->sole();
        Insight::query()->where('slug', 'geo-성과-측정-언급률-인용률-지표')->toBase()->update(['category_id' => $seo->id]);
        Insight::query()->where('slug', 'ai-답변-출처가-되는-페이지-만드는-법')->toBase()->update(['category_id' => $reward->id]);
        $seoBoard = Insight::query()->where('category_id', $seo->id)->pluck('slug')->sort()->values()->all();

        $this->artisan('db:seed', ['--class' => GeoAeoInsightSeeder::class, '--no-interaction' => true])
            ->expectsOutput('GEO·AEO insights upserted: 12 (new: 12, moved to GEO board: 1)')
            ->assertSuccessful();

        $this->assertSame('geo', Insight::query()->where('slug', 'geo-성과-측정-언급률-인용률-지표')->sole()->category->slug);
        $this->assertSame('reward', Insight::query()->where('slug', 'ai-답변-출처가-되는-페이지-만드는-법')->sole()->category->slug);
        // SEO 게시판에 원래 있던 다른 글은 그대로 SEO 게시판에 있다
        $stillSeo = Insight::query()->where('category_id', $seo->id)->pluck('slug')->all();
        foreach (array_diff($seoBoard, ['geo-성과-측정-언급률-인용률-지표']) as $slug) {
            $this->assertContains($slug, $stillSeo);
        }
    }

    public function test_existing_boards_and_author_are_left_as_they_are(): void
    {
        $this->seed(InsightCategorySeeder::class);
        InsightCategory::query()->where('slug', 'geo')->update(['name' => '운영에서 바꾼 이름']);
        $boards = InsightCategory::query()->orderBy('id')->get()->map->getRawOriginal()->all();
        $author = User::factory()->create(['email' => 'jcurve19@gmail.com', 'name' => '기존 작성자', 'nickname' => 'existing', 'role' => 'member'])->fresh();
        $original = $author->getRawOriginal();

        $this->seed(GeoAeoInsightSeeder::class);

        $this->assertSame($boards, InsightCategory::query()->orderBy('id')->get()->map->getRawOriginal()->all());
        $this->assertSame($original, $author->fresh()->getRawOriginal());
        $this->assertSame(12, Insight::query()->where('user_id', $author->id)->count());
    }

    public function test_a_missing_manuscript_or_board_stops_before_anything_is_written(): void
    {
        $real = database_path('content/kw02');
        $broken = storage_path('framework/testing/kw02-broken-'.uniqid());

        foreach ([
            'file' => 'Cannot read keyword article: 02-geo-howto.html',
            'blank' => 'Cannot read keyword article: 04-geo-case.html',
            'board' => 'Missing insight category: no-such-board',
        ] as $case => $message) {
            File::deleteDirectory($broken);
            File::copyDirectory($real, $broken.'/content/kw02');
            if ($case === 'file') {
                File::delete($broken.'/content/kw02/02-geo-howto.html');
            } elseif ($case === 'blank') {
                // 빈칸·줄바꿈만 남은 원고도 「없는 원고」로 본다(빈 글이 발행되는 것을 막는다)
                File::put($broken.'/content/kw02/04-geo-case.html', " \n\t\n");
            } else {
                $manifest = $this->manifest();
                $manifest[5]['category_slug'] = 'no-such-board';
                File::put($broken.'/content/kw02/manifest.json', json_encode($manifest, JSON_UNESCAPED_UNICODE));
            }

            $this->app->useDatabasePath($broken);
            try {
                $this->seed(GeoAeoInsightSeeder::class);
                $this->fail('빠진 원고·게시판이 있으면 멈춰야 한다: '.$case);
            } catch (RuntimeException $exception) {
                $this->assertSame($message, $exception->getMessage());
            } finally {
                $this->app->useDatabasePath(base_path('database'));
                File::deleteDirectory($broken);
            }
            $this->assertDatabaseCount('insights', 0);
            $this->assertDatabaseCount('insight_categories', 0);
            $this->assertDatabaseCount('users', 0);
        }
    }

    public function test_each_article_page_has_its_own_title_description_canonical_and_matching_faq_data(): void
    {
        $this->seed([InsightCategorySeeder::class, GeoAeoInsightSeeder::class]);
        $sitemap = $this->get('/sitemaps/insights/1.xml')->assertOk();

        foreach ($this->manifest() as $article) {
            $url = self::PUBLIC_URL.'/insights/'.rawurlencode($article['slug']);
            $html = $this->html($this->get($url)->assertOk()->getContent());

            $this->assertSame(1, $html->query('//h1')->length, $article['file']);
            $this->assertSame($article['title'], trim($html->evaluate('string(//h1)')));
            $this->assertSame($article['meta_title'].' | 제이커브인터렉티브', $html->evaluate('string(//head/title)'));
            // 설명은 잘리지 않고 그대로 나가야 한다(160자 안)
            $this->assertLessThanOrEqual(160, mb_strlen($article['meta_description']));
            $this->assertSame($article['meta_description'], $html->evaluate('string(//head/meta[@name="description"]/@content)'));
            $this->assertSame($url, $html->evaluate('string(//head/link[@rel="canonical"]/@href)'));
            $this->assertStringStartsWith('index, follow', $html->evaluate('string(//head/meta[@name="robots"]/@content)'));
            $this->assertStringContainsString('제이커브', $html->evaluate('string(//div[contains(@class,"jc-article-meta")])'));
            $sitemap->assertSee($url, false);

            // 화면의 「자주 묻는 질문」 3개 = FAQPage 구조화 데이터 3개(질문·답 글자까지 같음)
            $onScreen = [];
            foreach ($html->query('//div[@data-jc-prose]/h2[normalize-space(.)="자주 묻는 질문"]/following-sibling::*') as $node) {
                if ($node->nodeName === 'h2') {
                    break;
                }
                if ($node->nodeName === 'h3') {
                    $onScreen[] = ['q' => trim($node->textContent), 'a' => null];
                } elseif ($node->nodeName === 'p' && $onScreen !== [] && end($onScreen)['a'] === null) {
                    $onScreen[array_key_last($onScreen)]['a'] = trim($node->textContent);
                }
            }
            $this->assertCount(3, $onScreen, $article['file']);
            $types = $this->jsonLd($html);
            $this->assertArrayHasKey('BlogPosting', $types, $article['file']);
            $this->assertArrayHasKey('BreadcrumbList', $types);
            $this->assertArrayHasKey('FAQPage', $types, $article['file']);
            $this->assertSame($onScreen, array_map(
                fn ($q) => ['q' => $q['name'], 'a' => $q['acceptedAnswer']['text']],
                $types['FAQPage']['mainEntity'],
            ), $article['file']);
            $this->assertSame('제이커브', $types['BlogPosting']['author']['name']);
        }
    }

    public function test_boards_have_their_own_title_description_heading_and_are_indexed_only_when_they_hold_articles(): void
    {
        // 글이 없는 게시판은 검색에 내지 않는다
        $this->seed(InsightCategorySeeder::class);
        foreach (['geo', 'aeo'] as $slug) {
            $empty = $this->html($this->get(self::PUBLIC_URL.'/insights/category/'.$slug)->assertOk()->getContent());
            $this->assertSame('noindex, follow', $empty->evaluate('string(//head/meta[@name="robots"]/@content)'));
        }

        $this->seed(GeoAeoInsightSeeder::class);
        $pages = $this->get('/sitemaps/pages/1.xml')->assertOk()->getContent().$this->get('/sitemaps/insights/1.xml')->assertOk()->getContent();

        foreach ([
            'geo' => ['GEO 칼럼 — GEO 최적화 뜻·방법·업체 고르는 법 | 제이커브인터렉티브', 'GEO 칼럼', 'GEO 업체를 고르는 기준', '/services/seo/geo', 6],
            'aeo' => ['AEO 칼럼 — AEO 뜻·최적화 방법·GEO와의 차이 | 제이커브인터렉티브', 'AEO 칼럼', 'AEO와 GEO·SEO의 차이', '/services/seo/aeo', 3],
        ] as $slug => [$title, $heading, $descriptionPart, $service, $count]) {
            $url = self::PUBLIC_URL.'/insights/category/'.$slug;
            $html = $this->html($this->get($url)->assertOk()->getContent());

            $this->assertSame($title, $html->evaluate('string(//head/title)'));
            $this->assertStringContainsString($descriptionPart, $html->evaluate('string(//head/meta[@name="description"]/@content)'));
            $this->assertSame($heading, trim($html->evaluate('string(//h1)')));
            $this->assertSame($url, $html->evaluate('string(//head/link[@rel="canonical"]/@href)'));
            $this->assertStringStartsWith('index, follow', $html->evaluate('string(//head/meta[@name="robots"]/@content)'));
            $this->assertSame(1, $html->query('//main//a[@href="'.url($service).'" or @href="'.$service.'" or @href="'.self::PUBLIC_URL.$service.'"]')->length);
            $this->assertSame($count, $html->query('//a[contains(@class,"insight-preview")]')->length);
            $this->assertArrayHasKey('BreadcrumbList', $this->jsonLd($html));
            $this->assertStringContainsString($url, $pages);

            // 목록 순서 = 원고 목록 순서
            $expected = collect($this->manifest())->where('category_slug', $slug)->pluck('title')->values()->all();
            $shown = [];
            foreach ($html->query('//a[contains(@class,"insight-preview")]//span[contains(@class,"insight-preview__title")]') as $node) {
                $shown[] = trim($node->textContent);
            }
            $this->assertSame($expected, $shown);
        }

        // 원주소 게시판(/blog/seo/)의 제목은 그대로다
        $seo = $this->html($this->get(self::PUBLIC_URL.'/blog/seo/')->assertOk()->getContent());
        $this->assertSame('SEO 개념 - SEO 전문 컨설팅 기업 | 제이커브인터렉티브', $seo->evaluate('string(//head/title)'));
        $this->assertSame('SEO', trim($seo->evaluate('string(//h1)')));
    }

    public function test_every_internal_link_in_the_articles_opens_and_every_article_follows_the_house_rules(): void
    {
        $this->seed([InsightCategorySeeder::class, KeywordInsightSeeder::class, GeoAeoInsightSeeder::class]);

        $checked = [];
        foreach ($this->manifest() as $article) {
            $content = file_get_contents(database_path('content/kw02/'.$article['file']));
            $text = trim(preg_replace('/\s+/u', ' ', strip_tags($content)));

            // 글의 틀: 정의로 시작하는 첫 문단, FAQ 한 구역, 참고한 자료, 확인일
            $this->assertStringStartsWith('<p>', $content, $article['file']);
            $this->assertSame(1, preg_match_all('#<h2>자주 묻는 질문</h2>#u', $content), $article['file']);
            $this->assertSame(1, preg_match_all('#<h2>참고한 자료</h2>#u', $content), $article['file']);
            $this->assertStringContainsString('2026년 12월 8일에 확인한 내용', $content, $article['file']);
            $this->assertGreaterThanOrEqual(1, preg_match_all('/<table\b/', $content), $article['file']);
            $this->assertGreaterThan(2000, mb_strlen($text), $article['file']);
            $this->assertSame(0, preg_match('#<(script|style|iframe|h1)\b#i', $content), $article['file']);

            // 보장·단정 문구가 긍정문으로 들어가면 안 된다(부정문·남의 말 인용만 허용)
            foreach (['보장합니다', '보장해 드립니다', '무조건', '반드시 노출', '확실히 노출', '1위 달성', '업계 1위', '국내 최고', '국내 1위'] as $phrase) {
                foreach (explode($phrase, $text) as $i => $before) {
                    if ($i === substr_count($text, $phrase)) {
                        break;
                    }
                    // 문구 바로 앞뒤가 따옴표(남의 말을 옮긴 것)일 때만 통과
                    $this->assertMatchesRegularExpression('/"[^"]*$/u', mb_substr($before, -40), $article['file'].' → '.$phrase);
                }
            }

            // 바깥 링크는 새 창 + noopener, 안쪽 링크는 전부 실제로 열려야 한다
            preg_match_all('#<a\s+([^>]*?)href="([^"]+)"([^>]*)>#u', $content, $links, PREG_SET_ORDER);
            $internal = 0;
            foreach ($links as [$tag, $before, $href, $after]) {
                if (preg_match('#^https?://#', $href)) {
                    $this->assertStringContainsString('target="_blank"', $tag, $href);
                    $this->assertStringContainsString('rel="noopener"', $tag, $href);

                    continue;
                }
                $this->assertStringStartsWith('/', $href, $article['file']);
                $internal++;
                if (! isset($checked[$href])) {
                    $this->get(self::PUBLIC_URL.$href)->assertOk();
                    $checked[$href] = true;
                }
            }
            $this->assertGreaterThanOrEqual(3, $internal, $article['file'].' 내부 링크');

            preg_match_all('#<img[^>]+src="(/[^"]+)"[^>]*>#u', $content, $images, PREG_SET_ORDER);
            foreach ($images as [$tag, $src]) {
                $this->assertFileExists(public_path(ltrim($src, '/')));
                $this->assertMatchesRegularExpression('/\salt="[^"]{10,}"/u', $tag);
            }
        }

        // 서비스 페이지와 랜딩으로 가는 길이 글 전체에 걸쳐 있어야 한다
        foreach (['/seo/', '/services/seo/geo', '/services/seo/aeo', '/lp/website', '/seo-check'] as $path) {
            $this->assertArrayHasKey($path, $checked, $path);
        }
    }

    public function test_service_pages_point_to_the_new_boards_and_articles_and_keep_their_own_copy(): void
    {
        $this->seed([InsightCategorySeeder::class, KeywordInsightSeeder::class, GeoAeoInsightSeeder::class]);
        $slugs = array_column($this->manifest(), 'title', 'slug');

        $pages = [
            '/services/seo/geo' => [
                'title' => 'GEO 최적화 업체 | 생성엔진 최적화 — AI가 이해하는 브랜드 정보 | 제이커브인터렉티브',
                'h1' => '생성형 AI가 브랜드를 혼동하지 않도록',
                'articles' => ['geo란-생성엔진-최적화-뜻과-seo와-다른-점', 'geo-최적화-방법-시작-순서', 'geo-업체-고르는-법-계약-전-확인할-기준', 'geo-최적화-사례-제이커브-구글-ai-개요'],
                'boards' => ['geo'],
            ],
            '/services/seo/aeo' => [
                'title' => 'AEO 최적화 업체 | 답변엔진 최적화 — 질문에 답하는 콘텐츠 구조 | 제이커브인터렉티브',
                'h1' => '질문 바로 아래, 답이 보이는 콘텐츠',
                'articles' => ['aeo란-답변엔진-최적화-뜻과-필요한-이유', 'aeo-geo-차이-seo와-함께-보는-법', 'aeo-최적화-방법-질문에-답하는-콘텐츠-구조'],
                'boards' => ['aeo'],
            ],
            '/seo/' => [
                'title' => '구글 네이버 SEO 업체 | 검색엔진 최적화 전문 | 제이커브',
                'h1' => '검색과 AI 답변에서 발견될 수 있는 구조를 만듭니다',
                'articles' => ['seo-업체-고르는-법-계약-전-확인할-기준', 'seo-geo-업체-같이-맡길까-따로-맡길까', 'seo-홈페이지-제작-업체-고르는-기준'],
                'boards' => ['geo', 'aeo'],
            ],
        ];

        foreach ($pages as $path => $expect) {
            $html = $this->html($this->get(self::PUBLIC_URL.$path)->assertOk()->getContent());
            $this->assertSame($expect['title'], $html->evaluate('string(//head/title)'), $path);
            $this->assertSame($expect['h1'], trim($html->evaluate('string(//h1)')), $path);

            foreach ($expect['articles'] as $slug) {
                $this->assertArrayHasKey($slug, $slugs, $slug);
                $href = $html->evaluate('string(//main//a[contains(@class,"subcard")][contains(@href,"/insights/'.rawurlencode($slug).'") or contains(@href,"/insights/'.$slug.'")]/@href)');
                $this->assertNotSame('', $href, $path.' → '.$slug);
                $this->get($href)->assertOk();
            }
            foreach ($expect['boards'] as $board) {
                $href = $html->evaluate('string(//main//a[contains(@class,"subcard")][contains(@href,"/insights/category/'.$board.'")]/@href)');
                $this->assertNotSame('', $href, $path.' → '.$board);
                $this->get($href)->assertOk();
            }
        }

        // GEO 페이지: 화면에 더한 질문 = 구조화 데이터의 질문
        $geo = $this->html($this->get(self::PUBLIC_URL.'/services/seo/geo')->assertOk()->getContent());
        $question = 'GEO 업체는 어떤 기준으로 골라야 하나요?';
        $this->assertSame(1, $geo->query('//section[@id="geo-faq"]//summary[normalize-space(.)="'.$question.'"]')->length);
        $this->assertContains($question, array_column($this->jsonLd($geo)['FAQPage']['mainEntity'], 'name'));
        $this->assertSame(1, $geo->query('//section[@id="geo-columns"]')->length);

        // llms 두 곳에 게시판이 올라가 있다
        $llms = $this->get('/llms.txt')->assertOk()->getContent();
        $static = file_get_contents(public_path('llms.txt'));
        foreach (['geo', 'aeo'] as $board) {
            $this->assertStringContainsString(self::PUBLIC_URL.'/insights/category/'.$board.')', $llms);
            $this->assertStringContainsString(self::PUBLIC_URL.'/insights/category/'.$board.')', $static);
        }
    }

    /**
     * @return list<array<string, string>>
     */
    private function manifest(): array
    {
        return json_decode(file_get_contents(base_path('database/content/kw02/manifest.json')), true, flags: JSON_THROW_ON_ERROR);
    }

    /**
     * 페이지의 JSON-LD 를 종류별로 모은다.
     *
     * @return array<string, array<string, mixed>>
     */
    private function jsonLd(DOMXPath $html): array
    {
        $types = [];
        foreach ($html->query('//script[@type="application/ld+json"]') as $script) {
            $data = json_decode($script->textContent, true, flags: JSON_THROW_ON_ERROR);
            foreach ($data['@graph'] ?? [$data] as $item) {
                foreach ((array) ($item['@type'] ?? []) as $type) {
                    $types[$type] = $item;
                }
            }
        }

        return $types;
    }

    private function html(string $html): DOMXPath
    {
        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $dom->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        return new DOMXPath($dom);
    }
}
