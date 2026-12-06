<?php

declare(strict_types=1);

// Halaman detail satu reward buat Volunteer (hanya reward berstatus Active yang bisa dibuka).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$rewardRepo = new RewardRepository($pdo);
$userId     = (int) $_SESSION['user_id'];
$rewardId   = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($rewardId === false) {
    abortError(404, 'Reward Tidak Ditemukan', 'Tautan reward yang Anda buka tidak valid.');
}

$reward = $rewardRepo->findByIdWithDetails((int) $rewardId);
if ($reward === null || (string) ($reward['status'] ?? '') !== 'Active') {
    abortError(404, 'Reward Tidak Tersedia', 'Reward tidak ditemukan atau sedang tidak aktif.');
}

extract(dashboard_volunteer_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = e((string) ($reward['name'] ?? 'Detail Reward')) . ' — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];

require_once __DIR__ . '/../../views/dashboard/volunteer-reward-detail.php';
