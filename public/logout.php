<?php

declare(strict_types=1);

// Proses keluar akun (logout): hapus session lalu tampilkan modal berhasil keluar di halaman login.

require_once __DIR__ . '/../includes/bootstrap.php';

// Logout wajib lewat POST + token CSRF biar orang lain nggak bisa maksa user logout
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/login.php');
}

if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
    setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
    redirect(getDashboardPathByRole($_SESSION['role_name'] ?? null, $_SESSION['account_type'] ?? null));
}

// Kosongkan session dan ganti ID session baru sebelum nampilin modal keluar
$_SESSION = [];
regenerate_session();

setAuthModal(
    'logout',
    'Anda Berhasil Keluar',
    'Sesi Anda telah berakhir dengan aman. Terima kasih telah berkontribusi menjaga kelestarian lingkungan bersama Terranova.',
    'Mengerti'
);

redirect('/login.php');
