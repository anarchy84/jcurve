<?php

namespace Database\Seeders;

use App\Models\Insight;
use App\Models\InsightCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * GEO·AEO·SEO 칼럼 12편(kw02)과 「GEO」「AEO」 게시판을 넣는다.
 *
 * - 원고: docs/content/articles/kw02/ = 사본 database/content/kw02/ (바이트 동일, 테스트가 확인)
 * - DatabaseSeeder 에 등록하지 않는다. 단독 실행: php artisan db:seed --class=GeoAeoInsightSeeder --force
 * - 여러 번 돌려도 같다. 발행 시각은 글이 처음 들어간 때로 정하고, 다시 돌려도 바꾸지 않는다.
 * - 게시판은 이 두 개만 만든다(다른 게시판 이름은 건드리지 않는다).
 * - 11월에 SEO 게시판으로 넣었던 GEO 글 2편(kw01)은 GEO 게시판으로 옮긴다. 게시판 칸만 바꾸고
 *   제목·본문·주소·발행 시각·수정 시각은 그대로 둔다. 지금 SEO 게시판에 있을 때만 옮긴다.
 */
class GeoAeoInsightSeeder extends Seeder
{
    private const BOARDS = ['geo' => 'GEO', 'aeo' => 'AEO'];

    /** GEO 게시판이 생기기 전에 SEO 게시판으로 넣었던 GEO 글(kw01 의 08·09). */
    private const MOVE_TO_GEO = [
        'geo-성과-측정-언급률-인용률-지표',
        'ai-답변-출처가-되는-페이지-만드는-법',
    ];

    public function run(): void
    {
        $directory = database_path('content/kw02');
        $articles = json_decode(file_get_contents($directory.'/manifest.json'), true, flags: JSON_THROW_ON_ERROR);

        // 글을 넣기 전에 원고 파일과 게시판을 모두 확인한다 — 하나라도 없으면 아무것도 넣지 않는다.
        $known = InsightCategory::query()->pluck('slug')->all();
        foreach ($articles as &$article) {
            if (! in_array($article['category_slug'], [...$known, ...array_keys(self::BOARDS)], true)) {
                throw new RuntimeException('Missing insight category: '.$article['category_slug']);
            }

            $path = $directory.'/'.$article['file'];
            $content = is_file($path) ? file_get_contents($path) : false;
            if ($content === false || trim($content) === '') {
                throw new RuntimeException('Cannot read keyword article: '.$article['file']);
            }
            $article['content'] = $content;
        }
        unset($article);

        [$created, $moved] = DB::transaction(function () use ($articles): array {
            foreach (self::BOARDS as $slug => $name) {
                InsightCategory::query()->firstOrCreate(['slug' => $slug], ['name' => $name]);
            }
            $categories = InsightCategory::query()->pluck('id', 'slug');

            // 작성자 계정은 기존 칼럼과 같다(KeywordInsightSeeder·LegacyContentSeeder). 이미 있으면 아무 값도 바꾸지 않는다.
            $author = User::query()->firstOrCreate(
                ['email' => 'jcurve19@gmail.com'],
                [
                    'name' => '제이커브인터렉티브',
                    'nickname' => 'jcurve',
                    'password' => bcrypt(Str::random(32)),
                    'role' => 'admin',
                    'email_verified_at' => now(),
                ],
            );

            // 목록은 최신 글이 위에 온다. 원고 목록(manifest) 순서 그대로 보이도록 첫 글을 가장 늦은 시각으로 둔다.
            $now = now()->startOfMinute();
            $created = 0;
            foreach (array_values($articles) as $index => $article) {
                $insight = Insight::query()->firstOrNew(['slug' => $article['slug']]);
                if (! $insight->exists) {
                    $insight->published_at = $now->copy()->subMinutes($index);
                    $created++;
                }
                $insight->fill([
                    'title' => $article['title'],
                    'excerpt' => $article['excerpt'],
                    'content' => $article['content'],
                    'meta_title' => $article['meta_title'],
                    'meta_description' => $article['meta_description'],
                    'category_id' => $categories->get($article['category_slug']),
                    'user_id' => $author->id,
                ])->save();
            }

            // 기존 GEO 글 2편을 GEO 게시판으로. 수정 시각(화면의 수정일)이 바뀌지 않도록 게시판 칸만 직접 바꾼다.
            // (seo 게시판이 없으면 위 사전 확인에서 이미 멈추므로 이 조건은 만일을 위한 것이다)
            $moved = 0;
            if ($categories->has('seo')) {
                $moved = DB::table('insights')
                    ->whereIn('slug', self::MOVE_TO_GEO)
                    ->where('category_id', $categories->get('seo'))
                    ->update(['category_id' => $categories->get('geo')]);
            }

            return [$created, $moved];
        });

        $this->command?->info('GEO·AEO insights upserted: '.count($articles)." (new: {$created}, moved to GEO board: {$moved})");
    }
}
