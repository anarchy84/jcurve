<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // 구글 태그 관리자 컨테이너 ID (예: GTM-ABCD123). 비어 있으면 태그를 출력하지 않는다.
    // 공개 도메인에서만 켜진다 — resources/views/partials/jc/gtm.blade.php
    'gtm' => [
        'id' => env('GTM_ID'),
    ],

    // 클라우드플레어 Turnstile(문의 양식 봇 막기). 두 값이 다 있어야 켜진다 — 비어 있으면 예전처럼 통과.
    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
    ],

    // 새 리드 알림. 슬랙 Incoming Webhook 주소를 넣으면 켜진다 — 비어 있으면 알림 없이 DB 에만 저장.
    // 자료 받기(LeadNotifier)와 상담·랜딩 문의(LeadAlert)가 같은 주소를 쓴다.
    'lead_webhook' => [
        'url' => env('LEAD_WEBHOOK_URL'),
    ],

    // 상담·랜딩 문의 알림(app/Services/LeadAlert.php)의 선택 값.
    // include_contact 가 꺼져 있으면(기본) 이름·연락처·메일·문의 내용은 슬랙으로 보내지 않고 문의 번호·출처·유입만 보낸다.
    'lead_alert' => [
        'include_contact' => (bool) env('LEAD_ALERT_INCLUDE_CONTACT', false),
    ],

];
