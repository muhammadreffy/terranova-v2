<?php

declare(strict_types=1);

// File inisialisasi awal aplikasi: muat semua helper, tangkap error global, dan siapkan koneksi database + repository.

// Aktifkan output buffering biar HTML yang baru setengah jalan bisa dibersihkan kalau tiba-tiba error
if (ob_get_level() === 0) {
    ob_start();
}

$autoloadFile = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($autoloadFile)) {
    require_once $autoloadFile;
}

$appConfig = require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/helpers/security.php';
require_once __DIR__ . '/helpers/url.php';
require_once __DIR__ . '/helpers/session.php';
require_once __DIR__ . '/helpers/http.php';
require_once __DIR__ . '/helpers/event.php';
require_once __DIR__ . '/helpers/reward.php';
require_once __DIR__ . '/helpers/profile.php';
require_once __DIR__ . '/helpers/dashboard_shell.php';

// Catat detail error ke storage/logs/app.log dan tampilkan halaman 500 (atau detail error kalau APP_DEBUG nyala)
$handleAppError = static function (
    string $type,
    string $message,
    string $file,
    int $line,
    string $trace = ''
) use ($appConfig): void {
    $logDir  = dirname(__DIR__) . '/storage/logs';
    $logFile = $logDir . '/app.log';

    if (!is_dir($logDir)) {
        @mkdir($logDir, 0775, true);
    }

    $timestamp = date('Y-m-d H:i:s');
    $logEntry  = sprintf("[%s] [%s] %s in %s:%d\n", $timestamp, $type, $message, $file, $line);
    if ($trace !== '') {
        $logEntry .= $trace . "\n";
    }

    @file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);

    if (ob_get_level() > 0) {
        ob_clean();
    }

    if (!headers_sent()) {
        http_response_code(500);
    }

    $isDebug = (bool) ($appConfig['debug'] ?? false);

    if ($isDebug) {
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
            . '<title>Debug Error — ' . e((string) ($appConfig['name'] ?? 'Terranova')) . '</title>'
            . '<style>body{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;background:#111a17;color:#f8f9f7;padding:24px;line-height:1.6;}'
            . '.box{max-width:900px;margin:0 auto;background:#182c25;border:1px solid rgba(255,255,255,.12);border-radius:16px;padding:24px;}'
            . '.badge{display:inline-block;background:#d4f34a;color:#111a17;font-weight:700;padding:2px 10px;border-radius:999px;font-size:12px;}'
            . 'pre{background:#0c1411;padding:16px;border-radius:12px;overflow-x:auto;font-size:13px;color:#d7dfda;}</style></head><body>'
            . '<div class="box">'
            . '<span class="badge">' . e($type) . '</span>'
            . '<h1 style="margin:12px 0 8px;font-size:20px;">' . e($message) . '</h1>'
            . '<p style="color:#d7dfda;font-size:14px;">File: <strong>' . e($file) . '</strong> pada baris <strong>' . $line . '</strong></p>';
        if ($trace !== '') {
            echo '<pre>' . e($trace) . '</pre>';
        }
        echo '</div></body></html>';
        return;
    }

    require dirname(__DIR__) . '/views/errors/500.php';
};

// Tangkap semua error/exception yang lupa di-try-catch biar nggak muncul layar putih atau bocor ke user
set_exception_handler(static function (Throwable $exception) use ($handleAppError): void {
    $handleAppError(
        $exception::class,
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine(),
        $exception->getTraceAsString()
    );
    exit(1);
});

// Tangkap fatal error PHP yang nggak sempat ketangkap exception handler
register_shutdown_function(static function () use ($handleAppError): void {
    $lastError = error_get_last();
    if ($lastError === null) {
        return;
    }

    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];
    if (!in_array($lastError['type'], $fatalTypes, true)) {
        return;
    }

    $handleAppError(
        'FatalError',
        (string) $lastError['message'],
        (string) $lastError['file'],
        (int) $lastError['line']
    );
});

$pdo        = require_once __DIR__ . '/../config/database.php';
$mailConfig = require_once __DIR__ . '/../config/mail.php';

require_once __DIR__ . '/../src/User/UserRepository.php';
require_once __DIR__ . '/../src/Auth/OtpRepository.php';
require_once __DIR__ . '/../src/Mail/MailerService.php';
require_once __DIR__ . '/../src/Partner/PartnerRepository.php';
require_once __DIR__ . '/../src/Admin/AdminDashboardRepository.php';
require_once __DIR__ . '/../src/Volunteer/VolunteerDashboardRepository.php';
require_once __DIR__ . '/../src/Event/EventCategoryRepository.php';
require_once __DIR__ . '/../src/Event/EventRepository.php';
require_once __DIR__ . '/../src/Gamification/GamificationService.php';
require_once __DIR__ . '/../src/Gamification/GamificationRepository.php';
require_once __DIR__ . '/../src/Event/EventRegistrationRepository.php';
require_once __DIR__ . '/../src/Reward/RewardCategoryRepository.php';
require_once __DIR__ . '/../src/Reward/RewardRepository.php';
require_once __DIR__ . '/../src/Reward/RewardRedemptionRepository.php';
