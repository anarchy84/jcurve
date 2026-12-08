<?php

namespace App\Services;

use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * 새 상담·랜딩 문의가 저장되면 슬랙 채널로 알린다(Incoming Webhook).
 *
 * - 웹훅 주소는 자료 받기 알림(App\Services\Leads\LeadNotifier)과 같은 값을 쓴다: services.lead_webhook.url(.env 의 LEAD_WEBHOOK_URL).
 *   비어 있으면 아무것도 보내지 않는다.
 * - 슬랙 웹훅 주소(https://hooks.slack.com/services/…)가 아니면 보내지 않는다 — 설정 실수로 문의가 엉뚱한 곳에 가는 일을 막는다.
 * - 기본은 이름·연락처·메일·문의 내용을 보내지 않는다(접수 번호·시각·출처·관심 서비스·유입 경로만).
 *   개인정보 처리방침에 슬랙 보관이 적혀 있지 않기 때문이다. 대신 관리자 리드 목록(/admin/leads) 주소를 함께 보낸다.
 *   넣으려면 services.lead_alert.include_contact(.env 의 LEAD_ALERT_INCLUDE_CONTACT=true)를 켠다.
 * - 알림이 실패해도 문의 접수는 그대로 끝난다. 실패 기록에는 웹훅 주소와 개인정보를 남기지 않는다.
 */
class LeadAlert
{
    private const WEBHOOK_PREFIX = 'https://hooks.slack.com/services/';

    private const UTM_KEYS = ['utm_source', 'utm_medium', 'utm_campaign'];

    public function enabled(): bool
    {
        return $this->webhook() !== null;
    }

    /**
     * @param  string  $source  문의가 들어온 곳. 우리 코드가 정한 글자만 넘긴다(방문자 입력 금지).
     */
    public function send(Lead $lead, string $source): bool
    {
        $webhook = $this->webhook();
        if ($webhook === null) {
            return false;
        }

        try {
            $response = Http::connectTimeout(2)->timeout(4)->asJson()->post($webhook, [
                'text' => $this->text($lead, $source),
            ]);
        } catch (\Throwable $e) {
            Log::warning('lead alert failed', ['lead_id' => $lead->id, 'reason' => $e::class]);

            return false;
        }

        if (! $response->successful()) {
            Log::warning('lead alert failed', ['lead_id' => $lead->id, 'reason' => 'http '.$response->status()]);

            return false;
        }

        return true;
    }

    public function text(Lead $lead, string $source): string
    {
        $received = ($lead->created_at ?? now())->copy()->timezone('Asia/Seoul')->format('Y-m-d H:i');

        $lines = [
            '*새 문의 #'.$lead->id.'* — '.$this->line($source, 80),
            '관심 서비스: '.$this->line((string) $lead->service_interest, 60).' · 접수: '.$received.' (한국 시각)',
        ];

        $utm = is_array($lead->utm) ? $lead->utm : [];
        $inflow = [];
        foreach (self::UTM_KEYS as $key) {
            if (isset($utm[$key]) && is_string($utm[$key]) && trim($utm[$key]) !== '') {
                $inflow[] = $this->line($utm[$key], 80);
            }
        }
        if ($inflow !== []) {
            $lines[] = '유입: '.implode(' / ', $inflow);
        }

        if (config('services.lead_alert.include_contact') === true) {
            $lines[] = '이름: '.$this->line((string) $lead->name, 80)
                .($lead->company ? ' · 회사: '.$this->line((string) $lead->company, 80) : '');
            $lines[] = '연락처: '.($lead->phone ? $this->line((string) $lead->phone, 50) : '없음')
                .' · 메일: '.$this->line((string) $lead->email, 120);
            $lines[] = '내용: '.$this->escape($this->cut(trim($this->scrub((string) $lead->message)), 500));
        } else {
            $lines[] = '이름·연락처·문의 내용은 이 알림에 넣지 않았습니다. 리드 목록에서 확인하세요: '.route('admin.leads.index');
        }

        return implode("\n", $lines);
    }

    private function webhook(): ?string
    {
        $webhook = config('services.lead_webhook.url');

        return is_string($webhook) && str_starts_with($webhook, self::WEBHOOK_PREFIX) ? $webhook : null;
    }

    /** 한 줄짜리 값: 줄바꿈·연속 빈칸을 한 칸으로 줄이고 길이를 자른 뒤 슬랙 특수 글자를 바꾼다. */
    private function line(string $value, int $limit): string
    {
        return $this->escape($this->cut(trim((string) preg_replace('/\s+/u', ' ', $this->scrub($value))), $limit));
    }

    /** 깨진 글자(UTF-8 이 아닌 바이트)가 섞이면 슬랙으로 보낼 JSON 을 만들 수 없다. 그런 바이트만 ? 로 바꾼다. */
    private function scrub(string $value): string
    {
        return mb_scrub($value, 'UTF-8');
    }

    private function cut(string $value, int $limit): string
    {
        return mb_strlen($value) > $limit ? mb_substr($value, 0, $limit - 1).'…' : $value;
    }

    /**
     * 슬랙은 <…> 안의 글자를 멘션(<!channel>)·링크(<주소|글자>)로 읽는다.
     * 방문자가 쓴 글자가 그렇게 해석되지 않도록 슬랙 안내대로 &, <, > 세 글자만 바꾼다.
     */
    private function escape(string $value): string
    {
        return str_replace(['&', '<', '>'], ['&amp;', '&lt;', '&gt;'], $value);
    }
}
