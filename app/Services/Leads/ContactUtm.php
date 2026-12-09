<?php

namespace App\Services\Leads;

use Illuminate\Http\Request;

class ContactUtm
{
    public const SESSION_KEY = 'contact.utm';

    private const KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];

    /**
     * @return array<string, string>
     */
    public static function fromQuery(Request $request): array
    {
        $utm = [];

        foreach (self::KEYS as $key) {
            $value = $request->query($key);

            if (is_string($value) && trim($value) !== '') {
                $utm[$key] = mb_substr(trim($value), 0, 255);
            }
        }

        return $utm;
    }

    public static function capture(Request $request): void
    {
        $utm = self::fromQuery($request);

        if ($utm !== []) {
            $stored = $request->session()->get(self::SESSION_KEY, []);
            $request->session()->put(self::SESSION_KEY, array_replace(is_array($stored) ? $stored : [], $utm));
        }
    }
}
