<?php

declare(strict_types=1);

// Halaman Riwayat Poin Volunteer: lihat ringkasan saldo dan seluruh mutasi poin (Earn, Redeem, Refund, Adjustment).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$gamiRepo = new GamificationRepository($pdo);
$userId   = (int) $_SESSION['user_id'];

$requestedType = trim((string) ($_GET['type'] ?? 'all'));
$typeFilter    = in_array($requestedType, GamificationRepository::VALID_TRANSACTION_TYPES, true) ? $requestedType : 'all';
$dbTypeFilter  = $typeFilter !== 'all' ? $typeFilter : null;

$pointsSummary = $gamiRepo->getVolunteerPointsSummary($userId);
$transactions  = $gamiRepo->getVolunteerPointsHistory($userId, $dbTypeFilter);

extract(dashboard_volunteer_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Riwayat Poin — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];

require_once __DIR__ . '/../../views/dashboard/volunteer-points.php';
