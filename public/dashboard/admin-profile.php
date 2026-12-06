<?php

declare(strict_types=1);

// Halaman Profil Admin: lihat ringkasan akun Admin dan perbarui data profil pribadi (nama, telepon, foto).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$userRepo    = new UserRepository($pdo);
$adminUserId = (int) $_SESSION['user_id'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $redirectUrl = '/dashboard/admin-profile.php';

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $fullName    = trim((string) ($_POST['full_name'] ?? ''));
    $phoneNumber = trim((string) ($_POST['phone_number'] ?? ''));
    $removePhoto = ($_POST['remove_photo'] ?? '') === '1';

    $oldInput = [
        'full_name'    => $fullName,
        'phone_number' => $phoneNumber,
    ];
    $fieldErrors = [];

    if ($fullName === '') {
        $fieldErrors['full_name'] = 'Nama lengkap Admin wajib diisi.';
    } elseif (mb_strlen($fullName) < 2) {
        $fieldErrors['full_name'] = 'Nama lengkap minimal 2 karakter.';
    } elseif (mb_strlen($fullName) > 150) {
        $fieldErrors['full_name'] = 'Nama lengkap maksimal 150 karakter.';
    }

    if ($phoneNumber !== '') {
        if (mb_strlen($phoneNumber) > 20) {
            $fieldErrors['phone_number'] = 'Nomor telepon maksimal 20 karakter.';
        } elseif (!preg_match('/^[0-9+\-\s()]{8,20}$/', $phoneNumber)) {
            $fieldErrors['phone_number'] = 'Format nomor telepon tidak valid (gunakan 8–20 digit angka/tanda + atau -).';
        }
    }

    if (!empty($fieldErrors)) {
        $_SESSION['_flash']['field_errors'] = $fieldErrors;
        setFlashError('Periksa kembali isian formulir profil Admin.', $oldInput);
        redirect($redirectUrl);
    }

    $uploadedPhoto = null;
    try {
        $uploadedPhoto = profile_handle_avatar_upload($_FILES['profile_photo'] ?? []);
    } catch (RuntimeException $exception) {
        $_SESSION['_flash']['field_errors'] = ['profile_photo' => $exception->getMessage()];
        setFlashError($exception->getMessage(), $oldInput);
        redirect($redirectUrl);
    }

    try {
        $result = $userRepo->updateAccountProfile(
            $adminUserId,
            $fullName,
            $phoneNumber !== '' ? $phoneNumber : null,
            $uploadedPhoto,
            $removePhoto
        );

        $oldPhoto = $result['old_photo'] ?? null;
        if ($oldPhoto !== null && ($uploadedPhoto !== null || $removePhoto)) {
            profile_delete_uploaded_avatar($oldPhoto);
        }

        $_SESSION['full_name']     = $result['full_name'];
        $_SESSION['profile_photo'] = $result['current_photo'];

        setFlashSuccess('Profil pribadi Admin berhasil diperbarui.');
    } catch (RuntimeException $exception) {
        profile_delete_uploaded_avatar($uploadedPhoto);
        if (str_contains($exception->getMessage(), 'Nomor telepon')) {
            $_SESSION['_flash']['field_errors'] = ['phone_number' => $exception->getMessage()];
        }
        setFlashError($exception->getMessage(), $oldInput);
    } catch (Throwable) {
        profile_delete_uploaded_avatar($uploadedPhoto);
        setFlashError('Terjadi kesalahan sistem saat menyimpan profil Admin.', $oldInput);
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;
$fieldErrors  = is_array($flash['field_errors'] ?? null) ? $flash['field_errors'] : [];
$oldInput     = is_array($flash['old'] ?? null) ? $flash['old'] : [];

$profile = $userRepo->getAccountProfile($adminUserId);
if ($profile === null) {
    abortError(404, 'Profil Admin Tidak Ditemukan', 'Data akun Admin tidak ditemukan.');
}

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Profil Admin — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-profile.php';
