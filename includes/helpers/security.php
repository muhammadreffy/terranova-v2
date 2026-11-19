<?php

declare(strict_types=1);

/**
 * Helper keamanan: sanitasi output HTML (anti-XSS), token CSRF, dan whitelist role.
 */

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
