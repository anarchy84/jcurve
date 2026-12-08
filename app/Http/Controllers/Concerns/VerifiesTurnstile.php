<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

/**
 * 클라우드플레어 Turnstile 서버 확인 (문의 폼·자료 받기 폼 공용).
 * 키가 둘 다 있을 때만 확인한다(없으면 예전처럼 통과). 클라우드플레어가 응답하지 않을 때도 막는다(봇 막기가 목적).
 */
trait VerifiesTurnstile
{
    protected function verifyTurnstile(Request $request): void
    {
        $siteKey = config('services.turnstile.site_key');
        $secret = config('services.turnstile.secret_key');
        if (! $siteKey || ! $secret) {
            return;
        }

        $token = (string) $request->input('cf-turnstile-response', '');
        $ok = false;
        if ($token !== '' && strlen($token) <= 2048) {
            try {
                $ok = (bool) Http::asForm()->timeout(8)
                    ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                        'secret' => $secret,
                        'response' => $token,
                        'remoteip' => $request->ip(),
                    ])->json('success', false);
            } catch (\Throwable) {
                $ok = false;
            }
        }

        if (! $ok) {
            throw ValidationException::withMessages([
                'cf-turnstile-response' => '자동 입력 방지 확인을 마친 뒤 다시 보내 주세요.',
            ]);
        }
    }
}
