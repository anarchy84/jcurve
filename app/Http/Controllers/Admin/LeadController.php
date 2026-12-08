<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * 리드(문의·자료 받기) 관리 화면 — 관리자(users.role = admin)만. 2026-12-08.
 * - 목록: 최신순 50개씩. ?type=resource 면 자료 받기 리드만.
 * - 엑셀 받기: 같은 조건 전체를 CSV(UTF-8 BOM, 엑셀에서 한글 안 깨짐)로 내려준다.
 */
class LeadController extends Controller
{
    public const TYPES = [
        'all' => '전체',
        'resource' => '자료 받기',
        'contact' => '상담 문의',
    ];

    public function index(Request $request): View
    {
        $type = $this->type($request);

        return view('admin.leads.index', [
            'leads' => $this->query($type)->paginate(50)->withQueryString(),
            'type' => $type,
            'types' => self::TYPES,
            'resourceCount' => Lead::where('service_interest', 'resource-download')->count(),
            'totalCount' => Lead::count(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $type = $this->type($request);
        $filename = 'jcurve-leads-'.$type.'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($type) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['번호', '접수 시각', '구분', '이름', '회사', '연락처', '이메일', '내용', 'UTM', '상태']);

            $this->query($type)->chunk(500, function ($leads) use ($out) {
                foreach ($leads as $lead) {
                    fputcsv($out, [
                        $lead->id,
                        $lead->created_at?->format('Y-m-d H:i'),
                        $lead->service_interest === 'resource-download' ? '자료 받기' : '상담 문의('.$lead->service_interest.')',
                        self::safeCell($lead->name),
                        self::safeCell($lead->company),
                        self::safeCell($lead->phone),
                        self::safeCell($lead->email),
                        self::safeCell($lead->message),
                        $lead->utm ? http_build_query($lead->utm) : '',
                        $lead->status,
                    ]);
                }
            });

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }

    private function type(Request $request): string
    {
        $type = $request->query('type');

        return is_string($type) && array_key_exists($type, self::TYPES) ? $type : 'all';
    }

    private function query(string $type)
    {
        $query = Lead::query()->orderByDesc('id');

        return match ($type) {
            'resource' => $query->where('service_interest', 'resource-download'),
            'contact' => $query->where('service_interest', '!=', 'resource-download'),
            default => $query,
        };
    }

    /**
     * 엑셀이 = + - @ 로 시작하는 칸을 수식으로 실행하지 않게 앞에 ' 를 붙인다(CSV 수식 주입 막기).
     * 연락처의 + 국가번호(+82…)도 이 규칙에 걸리지만, 엑셀에서 숫자로 바뀌어 0이 사라지는 것도 함께 막아 준다.
     */
    public static function safeCell(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
