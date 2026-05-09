<?php

/**
 * ============================================================
 * CONFIG — mail.php
 * ============================================================
 * Konfigurasi pengiriman email Laravel.
 * Mendukung: SMTP, Mailgun, Postmark, SES, Sendmail, Log, Array
 *
 * Untuk development, gunakan MAIL_MAILER=log
 * (email tidak dikirim, hanya dicatat di log)
 * ============================================================
 */

return [

    // Mailer default (dari .env MAIL_MAILER)
    'default' => env('MAIL_MAILER', 'log'),

    'mailers' => [
        // SMTP (untuk server sendiri)
        'smtp' => [
            'transport'  => 'smtp',
            'scheme'     => env('MAIL_SCHEME', 'smtp'),
            'url'        => env('MAIL_URL'),
            'host'       => env('MAIL_HOST', '127.0.0.1'),
            'port'       => env('MAIL_PORT', 2525),
            'username'   => env('MAIL_USERNAME'),
            'password'   => env('MAIL_PASSWORD'),
            'timeout'    => null,
        ],

        // Log (development — tulis ke storage/logs/laravel.log)
        'log' => [
            'transport' => 'log',
            'channel'   => env('MAIL_LOG_CHANNEL'),
        ],

        // Array (untuk testing — tidak dikirim, disimpan di memori)
        'array' => [
            'transport' => 'array',
        ],

        // Mailgun
        'mailgun' => [
            'transport' => 'mailgun',
            'client'    => [
                'timeout' => 5,
            ],
        ],
    ],

    // Pengirim email default
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'noreply@clovera.studio'),
        'name'    => env('MAIL_FROM_NAME', 'CloveraStudio'),
    ],

];
