<?php

declare(strict_types=1);

// Halaman Level & Badge Volunteer: lihat progres level, histori kenaikan level, dan galeri badge beserta syaratnya.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$gamiRepo = new GamificationRepository($pdo);
$userId   = (int) $_SESSION['user_id'];

$catFilter       = filter_var($_GET['category_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;
$badgeCategories = $gamiRepo->getAllBadgeCategories(true);
$badgesCatalog   = $gamiRepo->getVolunteerBadgesCatalog($userId, (int) $catFilter);
$levelHistories  = $gamiRepo->getVolunteerLevelHistories($userId);

extract(dashboard_volunteer_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Level & Badge — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];

require_once __DIR__ . '/../../views/dashboard/volunteer-gamification.php';
