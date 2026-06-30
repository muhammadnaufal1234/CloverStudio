<?php

/**
 * ============================================================
 * CONFIG — queue.php
 * ============================================================
 * Konfigurasi sistem antrian (queue) Laravel.
 * Queue digunakan untuk menjalankan task secara background:
 * - Kirim email
 * - Generate PDF
 * - Proses gambar
 *
 * Driver: sync | database | redis | beanstalkd | sqs | null
 * Development: gunakan 'sync' (jalankan langsung, tanpa worker)
 * Production: gunakan 'database' atau 'redis'
 * ============================================================
 */

return [

    // Koneksi default (dari .env QUEUE_CONNECTION)
    'default' => env('QUEUE_CONNECTION', 'sync'),

    'connections' => [
        // Sync — jalankan langsung (tidak perlu worker, untuk dev)
        'sync' => [
            'driver' => 'sync',
        ],

        // Database — simpan job di tabel 'jobs'
        // Jalankan: php artisan queue:table && php artisan migrate
        // Worker:   php artisan queue:work
        'database' => [
            'driver'      => 'database',
            'connection'  => env('DB_QUEUE_CONNECTION'),
            'table'       => env('DB_QUEUE_TABLE', 'jobs'),
            'queue'       => env('DB_QUEUE', 'default'),
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 90),
            'after_commit' => false,
        ],

        // Redis — performa tinggi, direkomendasikan untuk production
        'redis' => [
            'driver'      => 'redis',
            'connection'  => env('REDIS_QUEUE_CONNECTION', 'default'),
            'queue'       => env('REDIS_QUEUE', 'default'),
            'retry_after' => (int) env('REDIS_QUEUE_RETRY_AFTER', 90),
            'block_for'   => null,
            'after_commit' => false,
        ],
    ],

    // Konfigurasi batch processing
    'batching' => [
        'database' => env('DB_CONNECTION', 'mysql'),
        'table'    => 'job_batches',
    ],

    // Konfigurasi job yang gagal (failed jobs)
    'failed' => [
        'driver'   => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'mysql'),
        'table'    => 'failed_jobs',
    ],

];
