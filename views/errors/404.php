<?php

declare(strict_types=1);

$titleText = $pageTitle ?? '404 Halaman Tidak Ditemukan — Terranova';
?>
<!-- Halaman error 404 kalau halaman yang dicari nggak ketemu -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) $titleText, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="bg-canvas text-ink font-sans antialiased selection:bg-lime-accent selection:text-ink min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full text-center bg-white border border-slate-200 rounded-3xl p-8 sm:p-10 shadow-xs">
        <div class="w-14 h-14 mx-auto mb-5 rounded-2xl bg-bento text-forest flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
        </div>
        <span class="block text-5xl font-extrabold text-forest mb-3">404</span>
        <h1 class="text-xl font-bold text-ink">Halaman Tidak Ditemukan</h1>
        <p class="mt-2 text-sm text-muted leading-relaxed">
            Halaman yang Anda cari tidak tersedia, salah alamat, atau telah dipindahkan.
        </p>
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="/index.php" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition-colors">
                Kembali ke Beranda
            </a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="/dashboard/index.php" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white border border-slate-200 text-ink text-sm font-semibold hover:bg-bento transition-colors">
                    Ke Dasbor
                </a>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
