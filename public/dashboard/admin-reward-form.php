<?php

declare(strict_types=1);

// Halaman Admin buat bikin reward resmi baru atau mengedit reward yang sudah ada (lengkap dengan histori harga & stok).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$rewardRepo  = new RewardRepository($pdo);
$catRepo     = new RewardCategoryRepository($pdo);
$adminUserId = (int) $_SESSION['user_id'];

$rewardId = filter_var($_GET['id'] ?? ($_POST['reward_id'] ?? null), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$reward   = $rewardId !== false ? $rewardRepo->findByIdWithDetails((int) $rewardId) : null;

if ($rewardId !== false && $reward === null) {
    abortError(404, 'Reward Tidak Ditemukan', 'Data reward yang Anda cari tidak tersedia.');
}

$isEditing = $reward !== null;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $redirectUrl = '/dashboard/admin-reward-form.php' . ($isEditing ? '?id=' . (int) $reward['id'] : '');

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $validation = reward_validate_form_input($_POST, 'Admin');
    $errors     = $validation['errors'];
    $old        = $validation['old'];
    $clean      = $validation['clean'];

    $targetStatus = trim((string) ($_POST['target_status'] ?? 'Active'));
    if (!in_array($targetStatus, ['Active', 'Inactive'], true)) {
        $targetStatus = 'Active';
    }

    if (!empty($errors)) {
        $_SESSION['_flash']['field_errors'] = $errors;
        setFlashError('Periksa kembali isian formulir reward.', $old);
        redirect($redirectUrl);
    }

    $uploadedImage = null;
    $hasNewUpload  = isset($_FILES['image']) && (int) ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

    if (!$isEditing || $hasNewUpload) {
        try {
            $uploadedImage = reward_handle_image_upload($_FILES['image'] ?? []);
        } catch (RuntimeException $exception) {
            $_SESSION['_flash']['field_errors'] = ['image' => $exception->getMessage()];
            setFlashError($exception->getMessage(), $old);
            redirect($redirectUrl);
        }
    }

    $clean['image'] = $uploadedImage ?? (string) ($reward['image'] ?? '');

    try {
        if ($isEditing) {
            $rewardRepo->updateReward((int) $reward['id'], $adminUserId, 'Admin', $clean, $targetStatus);
            if ($uploadedImage !== null && !empty($reward['image'])) {
                reward_delete_uploaded_image((string) $reward['image']);
            }
            setFlashSuccess('Perubahan reward berhasil disimpan.');
            redirect('/dashboard/admin-reward-form.php?id=' . (int) $reward['id']);
        } else {
            $rewardRepo->createReward($adminUserId, 'Admin', $clean, $targetStatus);
            setFlashSuccess(
                $targetStatus === 'Active'
                    ? 'Reward resmi baru berhasil dibuat dan langsung ditampilkan di katalog.'
                    : 'Reward resmi baru berhasil dibuat dengan status Nonaktif (disembunyikan).'
            );
            redirect('/dashboard/admin-rewards.php');
        }
    } catch (RuntimeException $exception) {
        reward_delete_uploaded_image($uploadedImage);
        setFlashError($exception->getMessage(), $old);
    } catch (Throwable) {
        reward_delete_uploaded_image($uploadedImage);
        setFlashError('Terjadi kesalahan sistem saat menyimpan data reward.', $old);
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;
$fieldErrors  = is_array($flash['field_errors'] ?? null) ? $flash['field_errors'] : [];
$oldInput     = is_array($flash['old'] ?? null) ? $flash['old'] : [];

$categories = $catRepo->getAll(!$isEditing);
$levels     = $rewardRepo->getActiveLevels();

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = ($isEditing ? 'Edit Reward' : 'Buat Reward Resmi') . ' — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-reward-form.php';
