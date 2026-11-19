<?php

declare(strict_types=1);

/**
 * Helper manajemen sesi: regenerasi session ID, flash message, dan modal status autentikasi.
 */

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
