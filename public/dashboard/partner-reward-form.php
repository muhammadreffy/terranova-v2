<?php

declare(strict_types=1);

// Halaman Partner buat mengajukan reward baru (otomatis Pending) atau mengedit reward miliknya sendiri.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Partner';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$partnerRepo = new PartnerRepository($pdo);
$rewardRepo  = new RewardRepository($pdo);
$catRepo     = new RewardCategoryRepository($pdo);
$userId      = (int) $_SESSION['user_id'];

$context = $partnerRepo->getOnboardingContext($userId);
if ($context['role_name'] !== 'Partner' || $context['status'] !== 'approved') {
    setFlashError('Fitur manajemen reward hanya tersedia setelah pengajuan mitra Anda disetujui Admin.');
    redirect('/dashboard/partner.php');
}

$rewardId = filter_var($_GET['id'] ?? ($_POST['reward_id'] ?? null), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$reward   = $rewardId !== false ? $rewardRepo->findByIdWithDetails((int) $rewardId) : null;

if ($rewardId !== false && ($reward === null || (int) $reward['created_by'] !== $userId)) {
    abortError(404, 'Reward Tidak Ditemukan', 'Reward tidak ditemukan atau bukan milik mitra Anda.');
}

$isEditing = $reward !== null;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $redirectUrl = '/dashboard/partner-reward-form.php' . ($isEditing ? '?id=' . (int) $reward['id'] : '');

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $validation = reward_validate_form_input($_POST, 'Partner');
    $errors     = $validation['errors'];
    $old        = $validation['old'];
    $clean      = $validation['clean'];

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
            $wasRejected = (string) $reward['status'] === 'Rejected';
            $rewardRepo->updateReward((int) $reward['id'], $userId, 'Partner', $clean);
            if ($uploadedImage !== null && !empty($reward['image'])) {
                reward_delete_uploaded_image((string) $reward['image']);
            }
            setFlashSuccess($wasRejected
                ? 'Reward berhasil diperbarui dan diajukan ulang ke antrean peninjauan Admin.'
                : 'Perubahan reward berhasil disimpan.');
            redirect('/dashboard/partner-reward-form.php?id=' . (int) $reward['id']);
        } else {
            $rewardRepo->createReward($userId, 'Partner', $clean, 'Pending');
            setFlashSuccess('Reward baru berhasil diajukan dan sedang menunggu peninjauan Admin.');
            redirect('/dashboard/partner-rewards.php');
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

extract(dashboard_partner_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = ($isEditing ? 'Edit Reward' : 'Ajukan Reward Baru') . ' — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/partner-reward-form.php';
