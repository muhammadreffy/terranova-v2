<?php

declare(strict_types=1);

// Pengaturan server email (SMTP) buat kirim OTP dan notifikasi, datanya diambil dari .env.

return [
    'host'         => (string) env('MAIL_HOST', '127.0.0.1'),
    'port'         => (int) env('MAIL_PORT', 2525),
    'username'     => (string) env('MAIL_USERNAME', ''),
    'password'     => (string) env('MAIL_PASSWORD', ''),
    'encryption'   => (string) env('MAIL_ENCRYPTION', 'tls'),
    'from_address' => (string) env('MAIL_FROM_ADDRESS', 'noreply@terranova.test'),
    'from_name'    => (string) env('MAIL_FROM_NAME', 'Terranova'),
];
