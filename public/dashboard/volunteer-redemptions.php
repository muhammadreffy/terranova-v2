<?php

declare(strict_types=1);

// Halaman Volunteer buat lihat daftar kode voucher penukaran reward miliknya dan membatalkan item (Refund poin).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$redemptionRepo = new RewardRedemptionRepository($pdo);
$userId         = (int) $_SESSION['user_id'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $returnFilter = trim((string) ($_POST['return_filter'] ?? 'all'));
    $redirectUrl  = '/dashboard/volunteer-redemptions.php'
        . (in_array($returnFilter, RewardRedemptionRepository::VALID_ITEM_STATUSES, true)
            ? '?status=' . urlencode($returnFilter)
            : '');

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $action = trim((string) ($_POST['action'] ?? ''));
    $itemId = filter_var($_POST['item_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($action !== 'cancel_item' || $itemId === false) {
        setFlashError('Permintaan pembatalan kode voucher tidak valid.');
        redirect($redirectUrl);
    }

    try {
        $result = $redemptionRepo->cancelRedemptionItem((int) $itemId, $userId, 'User');
        setFlashSuccess(sprintf(
            'Kode %s berhasil dibatalkan. Poin sebesar +%s telah dikembalikan ke saldo Anda.',
            (string) $result['code'],
            number_format((int) $result['refund_points'], 0, ',', '.')
        ));
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat membatalkan kode voucher.');
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$requestedStatus = trim((string) ($_GET['status'] ?? 'all'));
$statusFilter    = in_array($requestedStatus, RewardRedemptionRepository::VALID_ITEM_STATUSES, true)
    ? $requestedStatus
    : 'all';
$dbStatusFilter  = $statusFilter !== 'all' ? $statusFilter : null;

$itemCounts = $redemptionRepo->getVolunteerItemCounts($userId);
$itemsList  = $redemptionRepo->getVolunteerRedemptionItems($userId, $dbStatusFilter);

extract(dashboard_volunteer_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Penukaran & Kode Saya — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];

require_once __DIR__ . '/../../views/dashboard/volunteer-redemptions.php';
