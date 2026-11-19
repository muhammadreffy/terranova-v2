<?php

declare(strict_types=1);

// Kalau user sudah login, langsung arahkan ke dasbor sesuai rolenya agar tidak masuk halaman login/register lagi
if (!empty($_SESSION['user_id'])) {
    $roleName = isset($_SESSION['role_name']) && is_string($_SESSION['role_name'])
        ? $_SESSION['role_name']
        : null;

    if (($roleName === null || $roleName === '') && isset($pdo) && $pdo instanceof PDO) {
        $guardUserRepo = new UserRepository($pdo);
        $roleName      = $guardUserRepo->getRoleNameByUserId((int) $_SESSION['user_id']);
        if ($roleName !== null) {
            $_SESSION['role_name'] = $roleName;
        }
    }

    redirect(getDashboardPathByRole($roleName));
}
