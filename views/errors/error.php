<?php

declare(strict_types=1);

$code      = (int) ($errorCode ?? 400);
$title     = (string) ($errorTitle ?? 'Terjadi Kesalahan');
$message   = (string) ($errorMessage ?? 'Permintaan Anda tidak dapat diproses saat ini.');
$titleText = $pageTitle ?? ($code . ' ' . $title . ' — Terranova');
?>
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
    <div class="max-w-md w-full text-center bg-surface border border-black/8 rounded-3xl p-8 sm:p-10 shadow-xs">
        <div class="w-14 h-14 mx-auto mb-5 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <?php if ($code === 403): ?>
                <!-- Heroicons: lock-closed -->
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
            <?php elseif ($code === 405): ?>
                <!-- Heroicons: no-symbol -->
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
                </svg>
            <?php else: ?>
                <!-- Heroicons: exclamation-circle -->
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
            <?php endif; ?>
        </div>
        <span class="block text-5xl font-extrabold text-forest mb-3"><?= htmlspecialchars((string) $code, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
        <h1 class="text-xl font-bold text-ink"><?= htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
        <p class="mt-2 text-sm text-muted leading-relaxed">
            <?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </p>
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="/dashboard/index.php" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition-colors">
                    Kembali ke Dasbor
                </a>
                <a href="/index.php" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-bento text-forest text-sm font-semibold hover:bg-sage-bar/60 transition-colors">
                    Ke Beranda
                </a>
            <?php else: ?>
                <a href="/index.php" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition-colors">
                    Kembali ke Beranda
                </a>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
