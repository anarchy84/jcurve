<?php

use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\ResourceFileController as AdminResourceFileController;
use App\Http\Controllers\Community\BoardController;
use App\Http\Controllers\Community\CommentController;
use App\Http\Controllers\Community\LikeController;
use App\Http\Controllers\Community\PostController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\LegacyMediaRedirectController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResourceFileController;
use App\Http\Controllers\SeoCheckController;
use App\Http\Controllers\SeoFeedController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;
use Spatie\Honeypot\ProtectAgainstSpam;

Route::get('/', [PageController::class, 'home'])->name('home');

// Legacy WordPress discovery URLs go straight to their current endpoints.
// Child sitemap list fetched from the public sitemap_index.xml on 2026-11-03.
foreach (['sitemap_index.xml', 'news-sitemap.xml', 'wp-sitemap.xml', 'post-sitemap.xml', 'page-sitemap.xml', 'product-sitemap.xml', 'avada_portfolio-sitemap.xml', 'category-sitemap.xml'] as $sitemap) {
    Route::permanentRedirect('/'.$sitemap, '/sitemap.xml');
}
Route::permanentRedirect('/feed', '/rss');

Route::get('/manager/data/{path}', LegacyMediaRedirectController::class)
    ->where('path', '.*')->name('legacy.media');
Route::get('/llms.txt', [SeoFeedController::class, 'llms'])->name('seo.llms');

// 무료 SEO 인스턴트 진단 (온페이지 감사) — 남용 방지 rate limit
Route::get('/seo-check', [SeoCheckController::class, 'index'])
    ->middleware('throttle:30,1')->name('seo.check');
// 리포트 PDF 다운로드 (dompdf) — PDF 렌더가 무거우니 더 타이트한 rate limit
Route::get('/seo-check/report.pdf', [SeoCheckController::class, 'pdf'])
    ->middleware('throttle:10,1')->name('seo.check.pdf');

Route::get('/services', [PageController::class, 'services'])->name('services.index');
// 구체적 경로를 {slug} 와일드카드보다 먼저 등록한다.
Route::get('/services/marketing-support', [PageController::class, 'marketingSupport'])->name('services.marketing-support');
Route::get('/services/seo/aeo', [PageController::class, 'seoAeo'])->name('services.seo.aeo');
Route::get('/services/seo/geo', [PageController::class, 'seoGeo'])->name('services.seo.geo');
Route::get('/services/seo/naver', [PageController::class, 'seoNaver'])->name('services.seo.naver');
Route::get('/services/seo/technical', [PageController::class, 'seoTechnical'])->name('services.seo.technical');
Route::get('/services/seo/migration', [PageController::class, 'seoMigration'])->name('services.seo.migration');
Route::get('/services/seo/ai-visibility', [PageController::class, 'seoAiVisibility'])->name('services.seo.ai-visibility');
Route::get('/services/seo/brand-analysis', [PageController::class, 'seoBrandAnalysis'])->name('services.seo.brand-analysis');
Route::get('/services/seo/{sub}', [PageController::class, 'seoSub'])->name('services.seo.sub');
Route::get('/services/cpa-marketing/{sub}', [PageController::class, 'cpaSub'])->name('services.cpa.sub');
Route::get('/services/performance-marketing/{sub}', [PageController::class, 'performanceSub'])->name('services.performance.sub');
Route::get('/services/{slug}', [PageController::class, 'service'])->name('services.show');
// 솔루션 허브 + 4종 (03_솔루션.md). 구체 경로를 {sub} 와일드카드보다 먼저 등록한다.
Route::get('/solutions', [PageController::class, 'solutions'])->name('solutions.index');
Route::get('/solutions/rankfree', [PageController::class, 'rankfree'])->name('solutions.rankfree');
Route::get('/solutions/leadbay', [PageController::class, 'leadbay'])->name('solutions.leadbay');
Route::get('/solutions/call2sale', [PageController::class, 'call2sale'])->name('solutions.call2sale');
Route::get('/solutions/boostingshop', [PageController::class, 'boostingshop'])->name('solutions.boostingshop');
Route::get('/solutions/boostingshop/{sub}', [PageController::class, 'boostingshopSub'])->name('solutions.boostingshop.sub');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/company', [PageController::class, 'company'])->name('company');
Route::redirect('/company/anarchy', '/about-us/', 301);

Route::get('/work', [WorkController::class, 'index'])->name('work.index');
Route::get('/work/{work:slug}', [WorkController::class, 'show'])->name('work.show');

Route::get('/insights', [InsightController::class, 'index'])->name('insights.index');
Route::get('/insights/category/{slug}', [InsightController::class, 'category'])->name('insights.category');
Route::get('/insights/{insight:slug}', [InsightController::class, 'show'])->name('insights.show');

Route::get('/community', [BoardController::class, 'index'])->name('community.index');
Route::get('/community/{board:slug}', [BoardController::class, 'show'])->name('community.board');
Route::get('/community/{board:slug}/{postSlug}', [PostController::class, 'show'])
    ->where('postSlug', '[0-9]+-.+')
    ->name('community.post');

Route::middleware('auth')->scopeBindings()->group(function () {
    Route::get('/community/{board:slug}/create', [PostController::class, 'create'])->name('community.post.create');
    Route::post('/community/{board:slug}/store', [PostController::class, 'store'])->name('community.post.store');
    Route::get('/community/{board:slug}/{post}/edit', [PostController::class, 'edit'])->name('community.post.edit');
    Route::put('/community/{board:slug}/{post}/update', [PostController::class, 'update'])->name('community.post.update');
    Route::delete('/community/{board:slug}/{post}/destroy', [PostController::class, 'destroy'])->name('community.post.destroy');

    Route::post('/community/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/community/posts/{post}/like', [LikeController::class, 'toggle'])->name('posts.like');
});

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware([ProtectAgainstSpam::class, 'throttle:5,1'])
    ->name('contact.store');

// Public WordPress addresses render the same controllers as their modern aliases.
Route::get('/about-us/', [PageController::class, 'company']);
Route::get('/contact-us/', [ContactController::class, 'show']);
Route::post('/contact-us/', [ContactController::class, 'store'])
    ->middleware([ProtectAgainstSpam::class, 'throttle:5,1']);
Route::get('/blog/', [InsightController::class, 'index']);
Route::get('/blog/seo/', [InsightController::class, 'category'])->defaults('slug', 'seo');
Route::get('/blog/link-building/', [InsightController::class, 'category'])->defaults('slug', 'link-building');
Route::get('/seo/', [PageController::class, 'service'])->defaults('slug', 'seo');
Route::get('/wordpress-agency/', [PageController::class, 'service'])->defaults('slug', 'wordpress');
foreach (['seo-backlinks' => 'backlinks', 'naver-place-marketing' => 'naver-place', 'naver-shopping-marketing' => 'naver-shopping', 'kakao-gift' => 'kakao-gift', 'coupang' => 'coupang'] as $path => $sub) {
    Route::get('/'.$path.'/', [PageController::class, 'seoSub'])->defaults('sub', $sub);
}
Route::get('/seo/{insight:slug}', [InsightController::class, 'show'])
    ->whereIn('insight', [
        'chrome-및-firefox에서-nofollow-링크를-확인하는-방법',
        '11가지-최고의-seo-실수와-이를-피하는-방법',
        '경쟁자를-압도하는-6가지-고급-링크-구축-전략',
    ]);

// PDF 자료실 — 목록은 공개. 받기는 「연락처 남기기(리드 저장)」를 한 세션 또는 로그인 회원(2026-12-08 변경).
// 올리기·삭제는 관리자(users.role = admin). 메일 발송이 꺼져 있어 'verified'는 걸지 않는다.
Route::get('/resources', [ResourceFileController::class, 'index'])->name('resources.index');
Route::post('/resources/request', [ResourceFileController::class, 'requestAccess'])
    ->middleware([ProtectAgainstSpam::class, 'throttle:5,1'])->name('resources.request');
Route::get('/resources/{resourceFile}/download', [ResourceFileController::class, 'download'])
    ->middleware(['throttle:30,1'])->name('resources.download');

Route::middleware(['auth', 'admin'])->prefix('admin/resources')->name('admin.resources.')->group(function () {
    Route::get('/', [AdminResourceFileController::class, 'index'])->name('index');
    Route::post('/', [AdminResourceFileController::class, 'store'])->name('store');
    Route::delete('/{resourceFile}', [AdminResourceFileController::class, 'destroy'])->name('destroy');
});

// 리드(문의·자료 받기) 목록·엑셀 받기 — 관리자만
Route::middleware(['auth', 'admin'])->prefix('admin/leads')->name('admin.leads.')->group(function () {
    Route::get('/', [AdminLeadController::class, 'index'])->name('index');
    Route::get('/export', [AdminLeadController::class, 'export'])->name('export');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/pages.php';
