<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

http_response_code(404);

$pageTitle  = '404 Halaman Tidak Ditemukan — ' . ($appConfig['name'] ?? 'Terranova');
$showNavbar = true;
$showFooter = true;

require_once __DIR__ . '/../views/errors/404.php';
