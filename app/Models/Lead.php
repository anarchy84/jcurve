<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'company',
        'phone',
        'email',
        'service_interest',
        'message',
        'utm',
        'status',
    ];

    /** 담당자가 읽을 관심 서비스 이름(슬랙 알림·관리자 목록). 여기 없는 값은 저장된 글자 그대로 보여 준다. */
    public const SERVICE_LABELS = [
        'seo' => 'SEO',
        'geo' => 'GEO · AEO',
        'naver-place' => '네이버 플레이스 상위노출',
        'naver-shopping' => '네이버 쇼핑 상위노출',
        'offerwall' => '오퍼월',
        'reward-advertiser' => '리워드 광고 집행',
        'reward-publisher' => '리워드·오퍼월 앱 매체 제휴',
        'performance-marketing' => '퍼포먼스 마케팅',
        'cpa-marketing' => 'CPA 마케팅',
        'cpa-insurance' => '보험 CPA · 퍼미션 DB',
        'wordpress' => '홈페이지·워드프레스 제작',
        'marketing-support' => '마케팅 지원사업',
        'rankfree' => '랭크프리',
        'boostingshop' => '부스팅샵',
        'leadbay' => '리드베이',
        'call2sale' => '콜투세일',
        'other' => '기타 · 미정',
    ];

    public function serviceLabel(): string
    {
        return self::SERVICE_LABELS[$this->service_interest] ?? (string) $this->service_interest;
    }

    protected function casts(): array
    {
        return [
            'utm' => 'array',
        ];
    }
}
