<?php

declare(strict_types=1);

// Halaman Katalog Reward buat Volunteer: lihat saldo poin, cari hadiah, dan filter kategori.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$rewardRepo = new RewardRepository($pdo);
$catRepo    = new RewardCategoryRepository($pdo);
$userId     = (int) $_SESSION['user_id'];

$search    = trim((string) ($_GET['q'] ?? ''));
$catFilter = filter_var($_GET['category_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;

$categories  = $catRepo->getAll(true);
$rewardsList = $rewardRepo->getActiveRewardsForVolunteer($search, (int) $catFilter);

extract(dashboard_volunteer_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Katalog Reward — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];

require_once __DIR__ . '/../../views/dashboard/volunteer-rewards.php';
