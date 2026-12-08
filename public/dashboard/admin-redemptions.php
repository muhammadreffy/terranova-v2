<?php

declare(strict_types=1);

// Halaman Admin untuk verifikasi kode voucher resmi Terranova serta pembatalan & refund item penukaran.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$redemptionRepo = new RewardRedemptionRepository($pdo);
$adminUserId    = (int) $_SESSION['user_id'];

// Proses verifikasi kode atau pembatalan & pengembalian poin pakai pola PRG
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $returnScope  = trim((string) ($_POST['return_scope'] ?? 'official')) === 'all' ? 'all' : 'official';
    $returnFilter = trim((string) ($_POST['return_filter'] ?? 'all'));
    $returnSearch = trim((string) ($_POST['return_search'] ?? ''));

    $q = array_filter([
        'scope'  => $returnScope !== 'official' ? $returnScope : null,
        'status' => in_array($returnFilter, RewardRedemptionRepository::VALID_ITEM_STATUSES, true) ? $returnFilter : null,
        'code'   => $returnSearch !== '' ? $returnSearch : null,
    ]);
    $redirectUrl = '/dashboard/admin-redemptions.php' . (!empty($q) ? '?' . http_build_query($q) : '');

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $action = trim((string) ($_POST['action'] ?? ''));
    $itemId = filter_var($_POST['item_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($itemId === false || !in_array($action, ['verify_code', 'cancel_item'], true)) {
        setFlashError('Permintaan aksi kode penukaran tidak valid.');
        redirect($redirectUrl);
    }

    try {
        if ($action === 'verify_code') {
            $result = $redemptionRepo->verifyRedemptionItem((int) $itemId, $adminUserId, 'Admin');
            setFlashSuccess(sprintf(
                'Kode %s (%s) berhasil diverifikasi dan ditandai sudah dipakai.',
                (string) $result['code'],
                (string) $result['reward_name']
            ));
        } else {
            $reason = trim((string) ($_POST['cancellation_reason'] ?? ''));
            $result = $redemptionRepo->cancelRedemptionItem((int) $itemId, $adminUserId, 'Admin', $reason);
            setFlashSuccess(sprintf(
                'Kode %s berhasil dibatalkan oleh Admin. Poin sebesar +%s telah dikembalikan ke saldo pemiliknya.',
                (string) $result['code'],
                number_format((int) $result['refund_points'], 0, ',', '.')
            ));
        }
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat memproses kode penukaran reward.');
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$scope           = trim((string) ($_GET['scope'] ?? 'official')) === 'all' ? 'all' : 'official';
$requestedStatus = trim((string) ($_GET['status'] ?? 'all'));
$statusFilter    = in_array($requestedStatus, RewardRedemptionRepository::VALID_ITEM_STATUSES, true) ? $requestedStatus : 'all';
$dbStatusFilter  = $statusFilter !== 'all' ? $statusFilter : null;
$searchCode      = trim((string) ($_GET['code'] ?? ''));

$itemCounts = $redemptionRepo->getItemCountsForAdmin($scope);
$itemsList  = $redemptionRepo->getItemsForAdmin($dbStatusFilter, $searchCode, $scope);

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Verifikasi Kode Reward — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-redemptions.php';
