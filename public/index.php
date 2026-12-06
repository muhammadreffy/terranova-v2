<?php

declare(strict_types=1);

// Halaman utama (landing page) sekaligus gerbang awal aplikasi Terranova.

require_once __DIR__ . '/../includes/bootstrap.php';

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$requestPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
if (!is_string($requestPath) || $requestPath === '') {
    $requestPath = '/';
}

// Kalau URL yang diakses nggak dikenal (hasil fallback server), langsung tampilkan halaman 404
if ($requestPath !== '/' && $requestPath !== '/index.php') {
    $pageTitle  = '404 Halaman Tidak Ditemukan — ' . $appName;
    $showNavbar = true;
    $showFooter = true;

    http_response_code(404);
    require __DIR__ . '/../views/errors/404.php';
    exit;
}

// Landing page pakai navbar khusus di dalam hero, jadi navbar bawaan dimatikan
$pageTitle  = $appName . ' — Environmental Action Gamification Platform';
$showNavbar = false;
$showFooter = true;

require_once __DIR__ . '/../views/home/index.php';
