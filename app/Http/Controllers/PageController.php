<?php

namespace App\Http\Controllers;

use App\Models\Insight;
use App\Models\Work;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const SERVICE_VIEWS = [
        'performance-marketing' => 'services.performance-marketing',
        'cpa-marketing' => 'services.cpa-marketing',
        'reward-network' => 'services.reward-network',
        'offerwall' => 'services.offerwall', // SEO-KW-03 (2026-11-16): 「오퍼월」 키워드 1순위 담당
        'seo' => 'services.seo',
        'wordpress' => 'services.wordpress',
    ];

    public function home(): View
    {
        // S8 대표 성과: work 데이터 없으면 뷰에서 @if로 섹션 숨김(빈 카드 금지).
        $works = Work::query()
            ->published()
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        // S10a 인사이트 프리뷰: 최신 3건. 없으면 뷰에서 섹션 숨김.
        $insights = Insight::query()
            ->with('category')
            ->published()
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        return view('pages.home', compact('works', 'insights'));
    }

    public function services(): View
    {
        return view('services.index');
    }

    public function service(string $slug): View
    {
        abort_unless(isset(self::SERVICE_VIEWS[$slug]), 404);

        return view(self::SERVICE_VIEWS[$slug]);
    }

    public function seoAeo(): View
    {
        return view('services.seo.aeo');
    }

    public function seoGeo(): View
    {
        return view('services.seo.geo');
    }

    public function seoNaver(): View
    {
        return view('services.seo.naver');
    }

    public function seoTechnical(): View
    {
        return view('services.seo.technical');
    }

    public function seoMigration(): View
    {
        return view('services.seo.migration');
    }

    public function seoAiVisibility(): View
    {
        return view('services.seo.ai-visibility');
    }

    public function seoBrandAnalysis(): View
    {
        return view('services.seo.brand-analysis');
    }

    public function solutions(): View
    {
        return view('solutions.index');
    }

    public function rankfree(): View
    {
        return view('solutions.rankfree');
    }

    public function leadbay(): View
    {
        return view('solutions.leadbay');
    }

    public function call2sale(): View
    {
        return view('solutions.call2sale');
    }

    public function boostingshop(): View
    {
        return view('solutions.boostingshop');
    }

    public function company(): View
    {
        return view('pages.company');
    }

    // ── 레거시 301 도착지 서브페이지 (config/subpages.php 데이터 주도) ──

    public function seoSub(string $sub): View
    {
        return $this->subpage('seo', $sub);
    }

    public function cpaSub(string $sub): View
    {
        return $this->subpage('cpa', $sub);
    }

    public function performanceSub(string $sub): View
    {
        return $this->subpage('performance', $sub);
    }

    public function boostingshopSub(string $sub): View
    {
        return $this->subpage('boostingshop', $sub);
    }

    public function marketingSupport(): View
    {
        return view('pages.marketing-support');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    /**
     * config/subpages.php의 그룹·서브슬러그로 서브페이지를 렌더한다.
     * 화이트리스트에 없는 slug는 404.
     */
    private function subpage(string $group, string $sub): View
    {
        $items = config("subpages.{$group}.items", []);
        abort_unless(isset($items[$sub]), 404);

        return view('pages.subpage', [
            'parent' => config("subpages.{$group}.parent"),
            'page' => $items[$sub],
        ]);
    }
}
