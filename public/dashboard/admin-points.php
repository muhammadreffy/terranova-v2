<?php

declare(strict_types=1);

// Halaman Admin untuk melihat ledger transaksi poin global dan melakukan penyesuaian poin manual (Adjustment).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$gamiRepo    = new GamificationRepository($pdo);
$adminUserId = (int) $_SESSION['user_id'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $redirectUrl = '/dashboard/admin-points.php';

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $targetUserId = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $amountRaw    = trim((string) ($_POST['amount'] ?? ''));
    $amountVal    = filter_var($amountRaw, FILTER_VALIDATE_INT);
    $reason       = trim((string) ($_POST['reason'] ?? ''));

    $old = [
        'user_id' => (string) ($_POST['user_id'] ?? ''),
        'amount'  => $amountRaw,
        'reason'  => $reason,
    ];

    if ($targetUserId === false) {
        setFlashError('Pilih akun Volunteer yang valid untuk disesuaikan poinnya.', $old);
        redirect($redirectUrl);
    }
    if ($amountVal === false || (int) $amountVal === 0) {
        setFlashError('Jumlah penyesuaian poin harus berupa bilangan bulat positif atau negatif (tidak boleh 0).', $old);
        redirect($redirectUrl);
    }
    if ($reason === '' || mb_strlen($reason) < 5) {
        setFlashError('Alasan penyesuaian wajib diisi minimal 5 karakter.', $old);
        redirect($redirectUrl);
    }

    try {
        $result = $gamiRepo->adjustUserPoints($adminUserId, (int) $targetUserId, (int) $amountVal, $reason);
        $msg    = sprintf(
            'Penyesuaian poin berhasil dicatat! Saldo Volunteer berubah dari %s menjadi %s Poin.',
            number_format((int) $result['balance_before'], 0, ',', '.'),
            number_format((int) $result['balance_after'], 0, ',', '.')
        );
        if (!empty($result['progression']['awarded_badges'])) {
            $msg .= ' Badge terbuka: ' . implode(', ', $result['progression']['awarded_badges']) . '.';
        }
        setFlashSuccess($msg);
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage(), $old);
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat menyimpan penyesuaian poin.', $old);
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;
$oldInput     = is_array($flash['old'] ?? null) ? $flash['old'] : [];

$requestedType = trim((string) ($_GET['type'] ?? 'all'));
$typeFilter    = in_array($requestedType, GamificationRepository::VALID_TRANSACTION_TYPES, true) ? $requestedType : 'all';
$dbTypeFilter  = $typeFilter !== 'all' ? $typeFilter : null;
$searchQuery   = trim((string) ($_GET['q'] ?? ''));

$volunteers   = $gamiRepo->getVolunteerAccountsForAdjustment();
$transactions = $gamiRepo->getGlobalPointsTransactions($dbTypeFilter, $searchQuery, 100);

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Ledger & Adjustment Poin — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-points.php';
