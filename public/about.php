<?php

declare(strict_types=1);

// Halaman tentang Terranova (visi, alur ekosistem, dan cara kerja platform).

require_once __DIR__ . '/../includes/bootstrap.php';

$appName    = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle  = 'Tentang Kami — ' . $appName;
$showNavbar = true;
$showFooter = true;

require_once __DIR__ . '/../views/home/about.php';
