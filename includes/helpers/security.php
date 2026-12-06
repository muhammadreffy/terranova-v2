<?php

declare(strict_types=1);

// Helper keamanan: cegah XSS pas cetak HTML, bikin & cek token CSRF, dan cek role yang diizinkan.

if (!function_exists('e')) {
    // Amankan teks sebelum dicetak ke HTML biar nggak kena serangan XSS
    function e(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    // Ambil token CSRF dari session, atau bikin baru kalau belum ada
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    // Bikin input hidden isi token CSRF buat ditaruh di dalam tag <form>
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf_token')) {
    // Cek token CSRF dari form apakah cocok sama yang ada di session
    function verify_csrf_token(?string $token): bool
    {
        if ($token === null || $token === '' || empty($_SESSION['_csrf_token'])) {
            return false;
        }

        return hash_equals((string) $_SESSION['_csrf_token'], $token);
    }
}

if (!function_exists('isValidRole')) {
    // Pastikan role yang dikirim termasuk daftar role yang sah (volunteer/partner atau User/Partner/Admin)
    function isValidRole(string $role, bool $systemRole = false): bool
    {
        if ($systemRole) {
            return in_array($role, ['User', 'Partner', 'Admin'], true);
        }

        return in_array(strtolower(trim($role)), ['volunteer', 'partner'], true);
    }
}
