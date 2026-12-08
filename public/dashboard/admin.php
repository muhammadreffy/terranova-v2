<?php

declare(strict_types=1);

// Halaman dasbor utama Admin: tampilkan ringkasan KPI ekosistem dan pintasan modul operasional.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$adminUserId = (int) $_SESSION['user_id'];

$flash        = consumeFlash();
$authModal    = isset($flash['auth_modal']) && is_array($flash['auth_modal']) ? $flash['auth_modal'] : null;
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Dasbor Admin — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin.php';
