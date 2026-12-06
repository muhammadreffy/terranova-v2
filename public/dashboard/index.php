<?php

declare(strict_types=1);

// Pintu masuk dasbor utama: arahkan user ke halaman dasbor sesuai role dan tipe akunnya.

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

// Ambil role dan tipe akun dari session (kalau belum lengkap, cek ulang ke database)
$userRepo = new UserRepository($pdo);
$roleName = isset($_SESSION['role_name']) && is_string($_SESSION['role_name'])
    ? $_SESSION['role_name']
    : null;
$accountType = isset($_SESSION['account_type']) && is_string($_SESSION['account_type'])
    ? $_SESSION['account_type']
    : null;

if ($roleName === null || $roleName === '' || $accountType === null || $accountType === '') {
    $accessInfo = $userRepo->getAccessInfoByUserId((int) $_SESSION['user_id']);
    if ($accessInfo !== null) {
        $roleName                 = $accessInfo['role_name'];
        $accountType              = $accessInfo['account_type'];
        $_SESSION['role_name']    = $roleName;
        $_SESSION['account_type'] = $accountType;
    }
}

redirect(getDashboardPathByRole($roleName, $accountType));
