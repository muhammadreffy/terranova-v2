<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

// Logout wajib lewat POST + CSRF token biar aman dari request paksa (CSRF)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/login.php');
}

if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
    setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
    redirect(getDashboardPathByRole($_SESSION['role_name'] ?? null));
}

// Kosongkan data sesi dan putar ulang ID sesi sebelum menampilkan modal keluar
$_SESSION = [];
regenerate_session();

setAuthModal(
    'logout',
    'Anda Berhasil Keluar',
    'Sesi Anda telah berakhir dengan aman. Terima kasih telah berkontribusi menjaga kelestarian lingkungan bersama Terranova.',
    'Mengerti'
);

redirect('/login.php');
