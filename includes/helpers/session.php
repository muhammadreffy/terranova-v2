<?php

declare(strict_types=1);

// Helper buat ngatur session: ganti ID session, simpan pesan flash, dan modal status login/register.

if (!function_exists('regenerate_session')) {
    // Ganti ID session baru dan reset token CSRF (dipakai pas login/logout biar aman)
    function regenerate_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
            session_regenerate_id(true);
        }

        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
}

if (!function_exists('setAuthModal')) {
    // Simpan pesan modal status login/daftar ke flash session biar muncul sekali setelah redirect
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
    // Ambil data modal status dari flash session lalu langsung hapus biar nggak muncul lagi
    function getAuthModal(): ?array
    {
        $modal = $_SESSION['_flash']['auth_modal'] ?? null;
        unset($_SESSION['_flash']['auth_modal']);

        return is_array($modal) ? $modal : null;
    }
}

if (!function_exists('setFlashError')) {
    // Simpan pesan error (plus isian form lama kalau ada) ke flash session
    function setFlashError(string $message, array $old = []): void
    {
        $_SESSION['_flash']['error'] = $message;
        if (!empty($old)) {
            $_SESSION['_flash']['old'] = $old;
        }
    }
}

if (!function_exists('setFlashSuccess')) {
    // Simpan pesan sukses ke flash session
    function setFlashSuccess(string $message): void
    {
        $_SESSION['_flash']['success'] = $message;
    }
}

if (!function_exists('consumeFlash')) {
    // Ambil semua pesan flash (error, success, old, auth_modal) lalu bersihkan dari session
    function consumeFlash(): array
    {
        $flash = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);

        return is_array($flash) ? $flash : [];
    }
}
