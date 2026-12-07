<?php

declare(strict_types=1);

// Halaman Partner buat mencari dan memverifikasi kode voucher reward milik bisnisnya sendiri.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Partner';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$partnerRepo    = new PartnerRepository($pdo);
$redemptionRepo = new RewardRedemptionRepository($pdo);
$userId         = (int) $_SESSION['user_id'];

$context = $partnerRepo->getOnboardingContext($userId);
if ($context['role_name'] !== 'Partner' || $context['status'] !== 'approved') {
    setFlashError('Fitur verifikasi kode reward hanya tersedia setelah pengajuan mitra Anda disetujui Admin.');
    redirect('/dashboard/partner.php');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $returnFilter = trim((string) ($_POST['return_filter'] ?? 'all'));
    $returnSearch = trim((string) ($_POST['return_search'] ?? ''));

    $q = array_filter([
        'status' => in_array($returnFilter, RewardRedemptionRepository::VALID_ITEM_STATUSES, true) ? $returnFilter : null,
        'code'   => $returnSearch !== '' ? $returnSearch : null,
    ]);
    $redirectUrl = '/dashboard/partner-redemptions.php' . (!empty($q) ? '?' . http_build_query($q) : '');

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $action = trim((string) ($_POST['action'] ?? ''));
    $itemId = filter_var($_POST['item_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($action !== 'verify_code' || $itemId === false) {
        setFlashError('Permintaan verifikasi kode reward tidak valid.');
        redirect($redirectUrl);
    }

    try {
        $result = $redemptionRepo->verifyRedemptionItem((int) $itemId, $userId, 'Partner');
        setFlashSuccess(sprintf(
            'Kode %s (%s) berhasil diverifikasi dan ditandai terpakai (Used).',
            (string) $result['code'],
            (string) $result['reward_name']
        ));
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat memverifikasi kode reward.');
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$requestedStatus = trim((string) ($_GET['status'] ?? 'all'));
$statusFilter    = in_array($requestedStatus, RewardRedemptionRepository::VALID_ITEM_STATUSES, true) ? $requestedStatus : 'all';
$dbStatusFilter  = $statusFilter !== 'all' ? $statusFilter : null;
$searchCode      = trim((string) ($_GET['code'] ?? ''));

$itemCounts = $redemptionRepo->getItemCountsForPartner($userId);
$itemsList  = $redemptionRepo->getItemsForPartner($userId, $dbStatusFilter, $searchCode);

extract(dashboard_partner_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Verifikasi Kode Reward — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/partner-redemptions.php';
