<?php

declare(strict_types=1);

// Pastikan user sudah login; kalau belum, arahkan ke halaman login
if (empty($_SESSION['user_id'])) {
    setFlashError('Silakan masuk terlebih dahulu untuk mengakses halaman tersebut.');
    redirect('/login.php');
}

// Jika halaman mensyaratkan role tertentu, cek kesesuaiannya dan arahkan ke dasbor yang benar
if (isset($requiredRole) && is_string($requiredRole) && $requiredRole !== '') {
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

    if ($roleName !== $requiredRole) {
        abortError(403, 'Akses Ditolak', 'Anda tidak memiliki izin untuk mengakses halaman dasbor ini.');
    }
}
