<?php

declare(strict_types=1);

// Penjaga halaman khusus user yang sudah login (plus cek role kalau halaman mewajibkan role tertentu).

// Pastikan user sudah login; kalau belum, balikin ke halaman login
if (empty($_SESSION['user_id'])) {
    setFlashError('Silakan masuk terlebih dahulu untuk mengakses halaman tersebut.');
    redirect('/login.php');
}

// Kalau halaman ini butuh role tertentu, cek dulu role dan tipe akun user-nya
if (isset($requiredRole) && is_string($requiredRole) && $requiredRole !== '') {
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

    // Akun bertipe business boleh masuk ke dasbor Partner (termasuk yang masih tahap daftar/onboarding)
    $hasPartnerAccess = $roleName === 'Partner' || $accountType === 'business';

    if ($requiredRole === 'Partner') {
        if (!$hasPartnerAccess) {
            abortError(403, 'Akses Ditolak', 'Anda tidak memiliki izin untuk mengakses halaman dasbor ini.');
        }
    } elseif ($requiredRole === 'User') {
        // Jaga akun bisnis tetap berada di jalur dasbor Partner
        if ($accountType === 'business' && $roleName !== 'Admin') {
            redirect('/dashboard/partner.php');
        }
        if ($roleName !== 'User') {
            abortError(403, 'Akses Ditolak', 'Anda tidak memiliki izin untuk mengakses halaman dasbor ini.');
        }
    } elseif ($roleName !== $requiredRole) {
        abortError(403, 'Akses Ditolak', 'Anda tidak memiliki izin untuk mengakses halaman dasbor ini.');
    }
}
