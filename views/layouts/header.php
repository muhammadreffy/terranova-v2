<?php

declare(strict_types=1);

// Template bagian atas halaman (head, font, CSS utama, dan navbar opsional).

$titleText = $pageTitle ?? ($appConfig['name'] ?? 'Terranova');
$shouldShowNavbar = isset($showNavbar) ? (bool) $showNavbar : empty($hideNavbar);
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!empty($pageDescription)): ?>
        <!-- Deskripsi singkat halaman buat SEO dan preview link -->
        <meta name="description" content="<?= e((string) $pageDescription) ?>">
    <?php endif; ?>
    <title><?= e($titleText) ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
</head>

<body class="bg-surface text-ink font-sans antialiased selection:bg-lime-accent selection:text-ink overflow-x-hidden">
    <?php if ($shouldShowNavbar): ?>
        <?php require __DIR__ . '/../partials/navbar.php'; ?>
    <?php endif; ?>

    <main class="main-container">
