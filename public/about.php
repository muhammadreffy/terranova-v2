<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$appName    = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle  = 'Architecture Overview — ' . $appName;
$showNavbar = true;
$showFooter = true;

require_once __DIR__ . '/../views/home/about.php';
