<?php

declare(strict_types=1);

// Halaman Admin untuk mengedit profil bisnis Partner (karena mitra yang sudah disetujui nggak bisa ubah profil usahanya sendiri).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$partnerRepo = new PartnerRepository($pdo);
$adminUserId = (int) $_SESSION['user_id'];

$partnerUserId = filter_var($_GET['id'] ?? ($_POST['user_id'] ?? null), FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($partnerUserId === false) {
    setFlashError('ID akun mitra tidak valid.');
    redirect('/dashboard/admin-users.php');
}

$partnerProfile = $partnerRepo->findPartnerProfileForAdmin((int) $partnerUserId);
if ($partnerProfile === null) {
    setFlashError('Data profil bisnis mitra tidak ditemukan untuk pengguna tersebut.');
    redirect('/dashboard/admin-users.php');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $redirectUrl = '/dashboard/admin-partner-edit.php?id=' . (int) $partnerUserId;

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $input = [
        'business_name'    => trim((string) ($_POST['business_name'] ?? '')),
        'description'      => trim((string) ($_POST['description'] ?? '')),
        'address'          => trim((string) ($_POST['address'] ?? '')),
        'village'          => trim((string) ($_POST['village'] ?? '')),
        'district'         => trim((string) ($_POST['district'] ?? '')),
        'city'             => trim((string) ($_POST['city'] ?? '')),
        'province'         => trim((string) ($_POST['province'] ?? '')),
        'postal_code'      => trim((string) ($_POST['postal_code'] ?? '')),
        'website_url'      => trim((string) ($_POST['website_url'] ?? '')),
        'social_media_url' => trim((string) ($_POST['social_media_url'] ?? '')),
    ];
    $removeLogo = ($_POST['remove_logo'] ?? '') === '1';

    $fieldErrors = [];

    if ($input['business_name'] === '' || mb_strlen($input['business_name']) > 150) {
        $fieldErrors['business_name'] = 'Nama bisnis/organisasi wajib diisi (maksimal 150 karakter).';
    }
    if ($input['description'] === '' || mb_strlen($input['description']) < 20) {
        $fieldErrors['description'] = 'Deskripsi usaha wajib diisi (minimal 20 karakter).';
    }
    if ($input['address'] === '' || mb_strlen($input['address']) > 255) {
        $fieldErrors['address'] = 'Alamat lengkap wajib diisi (maksimal 255 karakter).';
    }
    if ($input['village'] === '' || mb_strlen($input['village']) > 100) {
        $fieldErrors['village'] = 'Kelurahan / Desa wajib diisi (maksimal 100 karakter).';
    }
    if ($input['district'] === '' || mb_strlen($input['district']) > 100) {
        $fieldErrors['district'] = 'Kecamatan wajib diisi (maksimal 100 karakter).';
    }
    if ($input['city'] === '' || mb_strlen($input['city']) > 100) {
        $fieldErrors['city'] = 'Kota / Kabupaten wajib diisi (maksimal 100 karakter).';
    }
    if ($input['province'] === '' || mb_strlen($input['province']) > 100) {
        $fieldErrors['province'] = 'Provinsi wajib diisi (maksimal 100 karakter).';
    }
    if ($input['postal_code'] !== '' && !preg_match('/^\d{5,10}$/', $input['postal_code'])) {
        $fieldErrors['postal_code'] = 'Kode pos harus berupa angka 5–10 digit.';
    }
    if ($input['website_url'] !== '' && (mb_strlen($input['website_url']) > 255 || filter_var($input['website_url'], FILTER_VALIDATE_URL) === false)) {
        $fieldErrors['website_url'] = 'Format URL situs web tidak valid (contoh: https://mitra.id).';
    }
    if ($input['social_media_url'] !== '' && (mb_strlen($input['social_media_url']) > 255 || filter_var($input['social_media_url'], FILTER_VALIDATE_URL) === false)) {
        $fieldErrors['social_media_url'] = 'Format URL media sosial tidak valid (contoh: https://instagram.com/mitra).';
    }

    if (!empty($fieldErrors)) {
        $_SESSION['_flash']['field_errors'] = $fieldErrors;
        setFlashError('Periksa kembali isian formulir profil bisnis mitra.', $input);
        redirect($redirectUrl);
    }

    $uploadedLogo = null;
    try {
        $uploadedLogo = profile_handle_partner_logo_upload($_FILES['logo'] ?? []);
    } catch (RuntimeException $exception) {
        $_SESSION['_flash']['field_errors'] = ['logo' => $exception->getMessage()];
        setFlashError($exception->getMessage(), $input);
        redirect($redirectUrl);
    }

    $cleanData = [
        'business_name'    => $input['business_name'],
        'description'      => $input['description'],
        'address'          => $input['address'],
        'village'          => $input['village'],
        'district'         => $input['district'],
        'city'             => $input['city'],
        'province'         => $input['province'],
        'postal_code'      => $input['postal_code'] !== '' ? $input['postal_code'] : null,
        'website_url'      => $input['website_url'] !== '' ? $input['website_url'] : null,
        'social_media_url' => $input['social_media_url'] !== '' ? $input['social_media_url'] : null,
    ];

    try {
        $result = $partnerRepo->updatePartnerProfileByAdmin(
            (int) $partnerUserId,
            $cleanData,
            $uploadedLogo,
            $removeLogo
        );

        $oldLogo = $result['old_logo'] ?? null;
        if ($oldLogo !== null && ($uploadedLogo !== null || $removeLogo)) {
            profile_delete_partner_logo($oldLogo);
        }

        setFlashSuccess('Profil bisnis mitra berhasil diperbarui oleh Admin.');
    } catch (RuntimeException $exception) {
        profile_delete_partner_logo($uploadedLogo);
        setFlashError($exception->getMessage(), $input);
    } catch (Throwable) {
        profile_delete_partner_logo($uploadedLogo);
        setFlashError('Terjadi kesalahan sistem saat memperbarui profil bisnis mitra.', $input);
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;
$fieldErrors  = is_array($flash['field_errors'] ?? null) ? $flash['field_errors'] : [];
$oldInput     = is_array($flash['old'] ?? null) ? $flash['old'] : [];

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Edit Profil Mitra — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-partner-edit.php';
