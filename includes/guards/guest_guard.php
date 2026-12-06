<?php

declare(strict_types=1);

// Penjaga halaman tamu (login & register): kalau user sudah login, langsung lempar ke dasbornya.

if (!empty($_SESSION['user_id'])) {
    $roleName = isset($_SESSION['role_name']) && is_string($_SESSION['role_name'])
        ? $_SESSION['role_name']
        : null;
    $accountType = isset($_SESSION['account_type']) && is_string($_SESSION['account_type'])
        ? $_SESSION['account_type']
        : null;

    if (($roleName === null || $roleName === '' || $accountType === null || $accountType === '') && isset($pdo) && $pdo instanceof PDO) {
        $guardUserRepo = new UserRepository($pdo);
        $accessInfo    = $guardUserRepo->getAccessInfoByUserId((int) $_SESSION['user_id']);
        if ($accessInfo !== null) {
            $roleName                 = $accessInfo['role_name'];
            $accountType              = $accessInfo['account_type'];
            $_SESSION['role_name']    = $roleName;
            $_SESSION['account_type'] = $accountType;
        }
    }

    redirect(getDashboardPathByRole($roleName, $accountType));
}
