<?php

declare(strict_types=1);

// Halaman Admin buat melihat semua reward, meninjau pengajuan reward Partner (Approve/Reject), dan aktif/nonaktifkan reward.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$rewardRepo  = new RewardRepository($pdo);
$adminUserId = (int) $_SESSION['user_id'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $returnFilter = trim((string) ($_POST['return_filter'] ?? 'all'));
    $redirectUrl  = '/dashboard/admin-rewards.php'
        . (in_array($returnFilter, RewardRepository::VALID_STATUSES, true) ? '?status=' . urlencode($returnFilter) : '');

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $action   = trim((string) ($_POST['action'] ?? ''));
    $rewardId = filter_var($_POST['reward_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($rewardId === false || !in_array($action, ['approve', 'reject', 'toggle_active'], true)) {
        setFlashError('Permintaan aksi reward tidak valid.');
        redirect($redirectUrl);
    }

    try {
        if ($action === 'approve') {
            $rewardRepo->reviewReward((int) $rewardId, $adminUserId, 'approve');
            setFlashSuccess('Reward disetujui dan kini berstatus Active di katalog Volunteer.');
        } elseif ($action === 'reject') {
            $reason = trim((string) ($_POST['rejection_reason'] ?? ''));
            $rewardRepo->reviewReward((int) $rewardId, $adminUserId, 'reject', $reason);
            setFlashSuccess('Reward telah ditolak beserta catatan perbaikan untuk Partner.');
        } else {
            $nextStatus = $rewardRepo->toggleActiveStatus((int) $rewardId, $adminUserId, 'Admin');
            setFlashSuccess("Status reward berhasil diubah menjadi {$nextStatus}.");
        }
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat memproses aksi reward.');
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$requestedStatus = trim((string) ($_GET['status'] ?? 'all'));
$statusFilter    = in_array($requestedStatus, RewardRepository::VALID_STATUSES, true) ? $requestedStatus : 'all';
$dbStatusFilter  = $statusFilter !== 'all' ? $statusFilter : null;

$rewardCounts = $rewardRepo->getRewardCounts(null);
$rewardsList  = $rewardRepo->getRewardsForAdmin($dbStatusFilter);

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Manajemen Reward — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-rewards.php';
