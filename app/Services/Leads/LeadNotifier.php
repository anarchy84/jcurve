<?php

namespace App\Services\Leads;

use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * 새 리드가 들어오면 담당자 메신저로 한 줄 알림을 보낸다.
 * - 보낼 곳: .env 의 LEAD_WEBHOOK_URL (슬랙 Incoming Webhook 형식: {"text": "..."}). 비어 있으면 아무것도 안 보낸다.
 * - 알림이 실패해도 리드 저장·자료 받기는 막지 않는다(로그만 남김). 리드 원본은 항상 DB(leads)에 있다.
 */
class LeadNotifier
{
    public function notify(Lead $lead, string $headline): void
    {
        $url = config('services.lead_webhook.url');
        if (! is_string($url) || $url === '') {
            return;
        }

        $lines = [
            $headline,
            '이름: '.$lead->name,
            '회사: '.($lead->company ?: '-'),
            '연락처: '.($lead->phone ?: '-'),
            '이메일: '.$lead->email,
            $lead->message,
        ];

        try {
            Http::timeout(5)->asJson()->post($url, ['text' => implode("\n", $lines)]);
        } catch (\Throwable $e) {
            Log::warning('리드 알림 전송 실패', ['lead_id' => $lead->id, 'error' => $e->getMessage()]);
        }
    }
}
