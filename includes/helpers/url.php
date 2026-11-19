<?php

declare(strict_types=1);

/**
 * Helper URL & navigasi: redirect halaman, URL dasar, aset publik, dan rute dasbor per role.
 */

if (!function_exists('redirect')) {
    /**
     * Arahkan browser ke path atau URL tertentu lalu hentikan eksekusi skrip.
     */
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
    /**
     * Tentukan URL halaman dasbor berdasarkan role dan tipe akun user.
     */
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
    /**
     * Bikin URL dasar otomatis sesuai domain yang lagi aktif (Herd / server asli).
     */
    function base_url(string $path = ''): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        return $protocol . $host . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    /**
     * Helper khusus buat manggil file di dalam folder public/assets/.
     */
    function asset(string $path): string
    {
        return base_url('assets/' . ltrim($path, '/'));
    }
}
