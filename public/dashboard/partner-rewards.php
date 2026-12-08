<?php

declare(strict_types=1);

// Halaman Partner untuk melihat daftar reward miliknya, melihat alasan penolakan, atau aktif/nonaktifkan reward.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Partner';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$rewardRepo = new RewardRepository($pdo);
$userId     = (int) $_SESSION['user_id'];

// Pastikan akun mitra sudah disetujui Admin
dashboard_partner_require_approved($pdo, $userId, 'Fitur manajemen reward hanya tersedia setelah pengajuan mitra Anda disetujui Admin.');

// Proses tombol aktifkan/nonaktifkan reward pakai pola PRG
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $returnFilter = trim((string) ($_POST['return_filter'] ?? 'all'));
    $redirectUrl  = '/dashboard/partner-rewards.php'
        . (in_array($returnFilter, RewardRepository::VALID_STATUSES, true) ? '?status=' . urlencode($returnFilter) : '');

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $action   = trim((string) ($_POST['action'] ?? ''));
    $rewardId = filter_var($_POST['reward_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($rewardId === false || $action !== 'toggle_active') {
        setFlashError('Permintaan aksi reward tidak valid.');
        redirect($redirectUrl);
    }

    try {
        $nextStatus = $rewardRepo->toggleActiveStatus((int) $rewardId, $userId, 'Partner');
        setFlashSuccess('Status reward berhasil diubah menjadi ' . reward_status_label($nextStatus) . '.');
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat mengubah status reward.');
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$requestedStatus = trim((string) ($_GET['status'] ?? 'all'));
$statusFilter    = in_array($requestedStatus, RewardRepository::VALID_STATUSES, true) ? $requestedStatus : 'all';
$dbStatusFilter  = $statusFilter !== 'all' ? $statusFilter : null;

$rewardCounts = $rewardRepo->getRewardCounts($userId);
$rewardsList  = $rewardRepo->getRewardsForPartner($userId, $dbStatusFilter);

extract(dashboard_partner_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Reward Saya — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/partner-rewards.php';
