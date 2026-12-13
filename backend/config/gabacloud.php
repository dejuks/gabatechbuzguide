<?php

return [
    // Content languages. English is the default and the fallback.
    'locales' => [
        'en' => ['name' => 'English', 'direction' => 'ltr'],
        'om' => ['name' => 'Afaan Oromoo', 'direction' => 'ltr'],
        'am' => ['name' => 'አማርኛ', 'direction' => 'ltr'],
        'ar' => ['name' => 'العربية', 'direction' => 'rtl'],
        'zh' => ['name' => '中文', 'direction' => 'ltr'],
    ],
    'default_locale' => 'en',

    // Addresses of the servers allowed to report a visitor's IP (the Next.js server).
    'trusted_proxies' => explode(',', env('TRUSTED_PROXIES', '127.0.0.1,::1')),

    // Optional password for DemoUsersSeeder (local only).
    'seed_password' => env('SEED_PASSWORD'),

    'uploads' => [
        'product_file_max_kb' => (int) env('PRODUCT_FILE_MAX_KB', 51200),
        'product_file_types' => 'zip,pdf,docx,xlsx,pptx',
    ],
];
