<?php

namespace Tests\Feature;

use App\Models\Work;
use Database\Seeders\EyeClinicWorkSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EyeClinicWorkSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_case_is_published_once_with_its_basis_and_images(): void
    {
        Carbon::setTestNow('2026-12-14 03:00:00'); // 앱 시각은 UTC — 올린 당일에도 바로 보여야 한다
        $this->seed(EyeClinicWorkSeeder::class);
        $this->seed(EyeClinicWorkSeeder::class);

        $work = Work::query()->sole();
        $this->assertFileExists(public_path($work->cover_image));
        $this->assertFileExists(public_path('images/work/eye-clinic-seo-gsc.webp'));

        $this->get('/work')->assertOk()->assertSee($work->title)->assertDontSee('현재 공개 승인된 개별 사례가 없습니다');
        $this->get('/')->assertOk()->assertSee($work->title);
        $this->get('/work/'.EyeClinicWorkSeeder::SLUG)->assertOk()
            ->assertSee('강남 A안과')
            ->assertSee('홈페이지 전체 개편과 외부 백링크 배포')
            ->assertSee('직전 30일 대비')
            ->assertSee('예약이나 내원 수가 아닙니다')
            // 누가 했는지와 해외 문의 증가의 출처를 함께 밝힌다
            ->assertSee('제이커브의 협력사가 직접 진행한 프로젝트')
            ->assertSee('협력사가 전해 준 내용');
    }
}
