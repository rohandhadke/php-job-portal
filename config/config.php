<?php
/**
 * Application Configuration
 * 
 * Central configuration for database, app settings, uploads,
 * payment gateway, and mail. All values are read from the .env
 * file via env() with sensible development defaults.
 */

return [
    // ── Application ──────────────────────────────────────────
    'app' => [
        'name'  => env('APP_NAME', 'Job Portal'),
        'url'   => env('APP_URL', 'http://localhost:8000'),
        'env'   => env('APP_ENV', 'development'),   // development | production
        'debug' => env('APP_DEBUG', true),
    ],

    // ── Database (MySQL via PDO) ─────────────────────────────
    'db' => [
        'host'     => env('DB_HOST', '127.0.0.1'),
        'port'     => (int) env('DB_PORT', 3306),
        'database' => env('DB_DATABASE', 'job_portal'),
        'username' => env('DB_USERNAME', 'root'),
        'password' => env('DB_PASSWORD', ''),
        'charset'  => 'utf8mb4',
    ],

    // ── Session ──────────────────────────────────────────────
    'session' => [
        'name'     => env('SESSION_NAME', 'job_portal_sid'),
        'lifetime' => (int) env('SESSION_LIFETIME', 7200),  // 2 hours
    ],

    // ── File Uploads ─────────────────────────────────────────
    'uploads' => [
        'path'     => __DIR__ . '/../public/uploads',
        'url_base' => '/uploads',
        'max_size' => 5 * 1024 * 1024,  // 5 MB

        'allowed_resume_ext'   => ['pdf', 'doc', 'docx'],
        'allowed_image_ext'    => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'allowed_resume_mimes' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ],
        'allowed_image_mimes' => [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
        ],
    ],

    // ── Razorpay ─────────────────────────────────────────────
    'razorpay' => [
        'key_id'         => env('RAZORPAY_KEY_ID', ''),
        'key_secret'     => env('RAZORPAY_KEY_SECRET', ''),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', ''),
    ],

    // ── Mail (PHPMailer) ─────────────────────────────────────
    'mail' => [
        'driver'     => env('MAIL_DRIVER', 'log'),       // smtp | log
        'host'       => env('MAIL_HOST', 'smtp.gmail.com'),
        'port'       => (int) env('MAIL_PORT', 587),
        'username'   => env('MAIL_USERNAME', ''),
        'password'   => env('MAIL_PASSWORD', ''),
        'encryption' => env('MAIL_ENCRYPTION', 'tls'),
        'from_email' => env('MAIL_FROM_EMAIL', 'noreply@jobportal.com'),
        'from_name'  => env('MAIL_FROM_NAME', 'Job Portal'),
    ],
];
