<?php

declare(strict_types=1);

if (!function_exists('e')) {
    /**
     * Amankan teks sebelum dicetak ke HTML untuk mencegah XSS.
     */
    function e(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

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

if (!function_exists('csrf_token')) {
    /**
     * Ambil token CSRF dari sesi aktif, atau buat baru kalau belum ada.
     */
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Buat input hidden HTML berisi token CSRF untuk disisipkan di dalam <form>.
     */
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf_token')) {
    /**
     * Cocokkan token CSRF dari form dengan token di sesi secara aman (timing-safe).
     */
    function verify_csrf_token(?string $token): bool
    {
        if ($token === null || $token === '' || empty($_SESSION['_csrf_token'])) {
            return false;
        }

        return hash_equals((string) $_SESSION['_csrf_token'], $token);
    }
}

if (!function_exists('regenerate_session')) {
    /**
     * Ganti ID sesi dan putar ulang token CSRF (dipakai saat login/logout).
     */
    function regenerate_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
            session_regenerate_id(true);
        }

        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
}

if (!function_exists('setAuthModal')) {
    /**
     * Simpan data modal status autentikasi sekali tampil ke session flash.
     */
    function setAuthModal(string $type, string $title, string $message, string $buttonText = 'Mengerti'): void
    {
        $_SESSION['_flash']['auth_modal'] = [
            'type'        => $type,
            'title'       => $title,
            'message'     => $message,
            'button_text' => $buttonText,
        ];
    }
}

if (!function_exists('getAuthModal')) {
    /**
     * Ambil lalu hapus data modal status autentikasi dari session flash.
     *
     * @return array<string, string>|null
     */
    function getAuthModal(): ?array
    {
        $modal = $_SESSION['_flash']['auth_modal'] ?? null;
        unset($_SESSION['_flash']['auth_modal']);

        return is_array($modal) ? $modal : null;
    }
}

if (!function_exists('setFlashError')) {
    /**
     * Simpan pesan error (dan input lama kalau ada) ke session flash.
     *
     * @param array<string, mixed> $old
     */
    function setFlashError(string $message, array $old = []): void
    {
        $_SESSION['_flash']['error'] = $message;
        if (!empty($old)) {
            $_SESSION['_flash']['old'] = $old;
        }
    }
}

if (!function_exists('setFlashSuccess')) {
    /**
     * Simpan pesan sukses ke session flash.
     */
    function setFlashSuccess(string $message): void
    {
        $_SESSION['_flash']['success'] = $message;
    }
}

if (!function_exists('consumeFlash')) {
    /**
     * Ambil semua flash message (error, success, old, auth_modal) lalu bersihkan dari sesi.
     *
     * @return array<string, mixed>
     */
    function consumeFlash(): array
    {
        $flash = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);

        return is_array($flash) ? $flash : [];
    }
}

if (!function_exists('isValidRole')) {
    /**
     * Cek whitelist peran registrasi (volunteer/partner) atau nama role sistem.
     */
    function isValidRole(string $role, bool $systemRole = false): bool
    {
        if ($systemRole) {
            return in_array($role, ['User', 'Partner', 'Admin'], true);
        }

        return in_array(strtolower(trim($role)), ['volunteer', 'partner'], true);
    }
}

if (!function_exists('getDashboardPathByRole')) {
    /**
     * Tentukan URL halaman dasbor berdasarkan role user.
     */
    function getDashboardPathByRole(?string $roleName): string
    {
        return match ($roleName) {
            'Admin'   => '/dashboard/admin.php',
            'Partner' => '/dashboard/partner.php',
            default   => '/dashboard/volunteer.php',
        };
    }
}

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
            require __DIR__ . '/../views/errors/404.php';
            exit;
        }

        if ($statusCode >= 500) {
            require __DIR__ . '/../views/errors/500.php';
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

        require __DIR__ . '/../views/errors/error.php';
        exit;
    }
}

// Bikin URL dasar otomatis sesuai domain yang lagi aktif (Herd / server asli)
if (!function_exists('base_url')) {
    function base_url(string $path = ''): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        return $protocol . $host . '/' . ltrim($path, '/');
    }
}

// Helper khusus buat manggil file di dalam folder public/assets/
if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return base_url('assets/' . ltrim($path, '/'));
    }
}
