<?php

declare(strict_types=1);

// Halaman detail satu reward buat Volunteer (hanya reward berstatus Active yang bisa dibuka dan ditukarkan).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$rewardRepo     = new RewardRepository($pdo);
$redemptionRepo = new RewardRedemptionRepository($pdo);
$userId         = (int) $_SESSION['user_id'];
$rewardId       = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($rewardId === false) {
    abortError(404, 'Reward Tidak Ditemukan', 'Tautan reward yang Anda buka tidak valid.');
}

$reward = $rewardRepo->findByIdWithDetails((int) $rewardId);
if ($reward === null || (string) ($reward['status'] ?? '') !== 'Active') {
    abortError(404, 'Reward Tidak Tersedia', 'Reward tidak ditemukan atau sedang tidak aktif.');
}

// Proses form penukaran poin pakai pola PRG biar aman dari kirim ulang saat refresh
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $detailUrl = '/dashboard/volunteer-reward-detail.php?id=' . (int) $rewardId;

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($detailUrl);
    }

    $action   = trim((string) ($_POST['action'] ?? ''));
    $quantity = filter_var($_POST['quantity'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($action !== 'redeem' || $quantity === false) {
        setFlashError('Jumlah unit penukaran reward tidak valid.');
        redirect($detailUrl);
    }

    try {
        $redemptionRepo->redeemReward($userId, (int) $rewardId, (int) $quantity);
        setFlashSuccess("Penukaran {$quantity} unit reward berhasil! Kode voucher Anda sudah tersedia di daftar penukaran.");
        redirect('/dashboard/volunteer-redemptions.php');
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat memproses penukaran reward.');
    }

    redirect($detailUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

extract(dashboard_volunteer_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
// Jangan di-escape di sini karena header.php sudah otomatis memanggil e() untuk <title>
$pageTitle   = (string) ($reward['name'] ?? 'Detail Reward') . ' — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];

require_once __DIR__ . '/../../views/dashboard/volunteer-reward-detail.php';
