<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

// Arahkan user ke halaman dasbor yang sesuai dengan role dan tipe akun di sesi (atau cek ke DB jika belum lengkap)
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
