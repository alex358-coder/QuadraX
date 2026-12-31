<?php
return [
    'DB_HOST' => 'localhost',
    'DB_NAME' => 'dail_loksetudb',
    'DB_USER' => 'dail_loksetudb',
    'DB_PASS' => 'loksetu',
    'DB_CHARSET' => 'utf8mb4',

    'FIREBASE_PROJECT_ID' => 'loksetu-d210f',
    'FIREBASE_SERVICE_ACCOUNT_PATH' => __DIR__ . '/firebase_service_account.json',

    'UPLOAD_BASE_PATH' => dirname(__DIR__) . '/public_html/loksetuappbackendbyprashik/uploads',
    'UPLOAD_BASE_URL' => 'https://dailydesknews.online/loksetuappbackendbyprashik/uploads',

    'MAX_IMAGE_SIZE_BYTES' => 5242880,
    'MAX_VIDEO_SIZE_BYTES' => 52428800,

    'ALLOWED_IMAGE_MIME' => ['image/jpeg', 'image/png', 'image/webp'],
    'ALLOWED_VIDEO_MIME' => ['video/mp4', 'video/3gpp', 'video/quicktime'],

    'DEEPSEEK_API_KEY' => 'sk-89c61e95fa884137a7051892b4d3586b',
    'DEEPSEEK_API_URL' => 'https://api.deepseek.com/chat/completions',
    'DEEPSEEK_MODEL' => 'deepseek-chat',
    'DEEPSEEK_TIMEOUT_SECONDS' => 20,
    'DEEPSEEK_MAX_RETRIES' => 2,

    'AI_CONFIDENCE_REVIEW_THRESHOLD' => 0.65,
    'AI_PREVIEW_TTL_MINUTES' => 30,
];