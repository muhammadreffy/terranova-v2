<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

// Arahkan user ke halaman dasbor yang sesuai dengan role di sesi (atau cek ke DB jika belum ada)
$userRepo = new UserRepository($pdo);
$roleName = isset($_SESSION['role_name']) && is_string($_SESSION['role_name'])
    ? $_SESSION['role_name']
    : null;

if ($roleName === null || $roleName === '') {
    $roleName = $userRepo->getRoleNameByUserId((int) $_SESSION['user_id']);
    if ($roleName !== null) {
        $_SESSION['role_name'] = $roleName;
    }
}

redirect(getDashboardPathByRole($roleName));
