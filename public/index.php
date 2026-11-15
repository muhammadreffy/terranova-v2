<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

// Landing page pakai navbar custom di dalam hero, jadi navbar default dimatikan
$appName    = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle  = $appName . ' — Environmental Action Gamification Platform';
$showNavbar = false;
$showFooter = true;

require_once __DIR__ . '/../views/home/index.php';
