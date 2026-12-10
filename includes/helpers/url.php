<?php

declare(strict_types=1);

// Helper URL & navigasi: pindah halaman (redirect), bikin URL dasar, link aset, dan rute dasbor tiap role.

if (!function_exists('redirect')) {
    // Arahkan browser ke halaman tujuan lalu hentikan skrip
    function redirect(string $path, int $status = 302): never
    {
        $target = preg_match('#^https?://#i', $path)
            ? $path
            : '/' . ltrim($path, '/');

        if (!headers_sent()) {
            http_response_code($status);
            header("Location: {$target}");
        }
        exit;
    }
}

if (!function_exists('getDashboardPathByRole')) {
    // Tentukan halaman dasbor yang pas berdasarkan role dan tipe akun user
    function getDashboardPathByRole(?string $roleName, ?string $accountType = null): string
    {
        if ($roleName === 'Admin') {
            return '/dashboard/admin.php';
        }

        // Akun bertipe business tetap diarahkan ke dasbor Partner (termasuk saat mode onboarding)
        if ($roleName === 'Partner' || $accountType === 'business') {
            return '/dashboard/partner.php';
        }

        return '/dashboard/volunteer.php';
    }
}

if (!function_exists('base_url')) {
    // Bikin URL dasar otomatis sesuai domain yang lagi aktif (Herd / server asli)
    function base_url(string $path = ''): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        return $protocol . $host . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    // Helper buat manggil file di folder public/assets/, kalau link eksternal (http/https) langsung balikin aja
    function asset(string $path): string
    {
        $clean = trim($path);
        if (preg_match('#^https?://#i', $clean)) {
            return $clean;
        }

        return base_url('assets/' . ltrim($clean, '/'));
    }
}
