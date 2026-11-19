<?php

declare(strict_types=1);

/**
 * Helper penanganan respons error HTTP (400, 401, 403, 404, 405, 500, dll).
 */

if (!function_exists('abortError')) {
    /**
     * Hentikan eksekusi dan tampilkan halaman error HTTP sesuai kode status.
     */
    function abortError(int $statusCode, ?string $title = null, ?string $message = null): void
    {
        global $appConfig;

        if (ob_get_level() > 0) {
            ob_clean();
        }

        if (!headers_sent()) {
            http_response_code($statusCode);
        }

        $appName    = (string) ($appConfig['name'] ?? 'Terranova');
        $showNavbar = true;
        $showFooter = true;

        if ($statusCode === 404) {
            $pageTitle = ($title ?? '404 Halaman Tidak Ditemukan') . ' — ' . $appName;
            require __DIR__ . '/../../views/errors/404.php';
            exit;
        }

        if ($statusCode >= 500) {
            require __DIR__ . '/../../views/errors/500.php';
            exit;
        }

        $defaultTitles = [
            400 => 'Permintaan Tidak Valid',
            401 => 'Autentikasi Diperlukan',
            403 => 'Akses Ditolak',
            405 => 'Metode Tidak Diizinkan',
        ];

        $defaultMessages = [
            400 => 'Permintaan yang dikirim tidak dapat diproses oleh server.',
            401 => 'Silakan masuk terlebih dahulu untuk melanjutkan.',
            403 => 'Anda tidak memiliki izin untuk mengakses halaman ini.',
            405 => 'Metode HTTP yang digunakan tidak diizinkan untuk halaman ini.',
        ];

        $errorCode    = $statusCode;
        $errorTitle   = $title ?? ($defaultTitles[$statusCode] ?? 'Terjadi Kesalahan');
        $errorMessage = $message ?? ($defaultMessages[$statusCode] ?? 'Permintaan Anda tidak dapat diproses saat ini.');
        $pageTitle    = $errorCode . ' ' . $errorTitle . ' — ' . $appName;

        require __DIR__ . '/../../views/errors/error.php';
        exit;
    }
}
