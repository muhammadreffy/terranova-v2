<?php

declare(strict_types=1);

// Halaman form buat atau edit kegiatan milik Partner (bisa simpan Draft atau langsung ajukan ke Admin).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Partner';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$partnerRepo  = new PartnerRepository($pdo);
$eventRepo    = new EventRepository($pdo);
$categoryRepo = new EventCategoryRepository($pdo);
$userId       = (int) $_SESSION['user_id'];

// Pastikan mitra sudah disetujui Admin sebelum boleh buat atau edit kegiatan
$context = $partnerRepo->getOnboardingContext($userId);
if ($context['role_name'] !== 'Partner' || $context['status'] !== 'approved') {
    setFlashError('Fitur manajemen kegiatan hanya tersedia setelah pengajuan mitra Anda disetujui Admin.');
    redirect('/dashboard/partner.php');
}

// Proses simpan atau update kegiatan dari form POST
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $eventId   = filter_var($_POST['event_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $isEdit    = $eventId !== false;
    $returnUrl = '/dashboard/partner-event-form.php' . ($isEdit ? '?id=' . $eventId : '');

    // Cek token CSRF dulu biar form-nya aman dan bukan kiriman palsu
    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($returnUrl);
    }

    $existingEvent = $isEdit ? $eventRepo->findByIdWithDetails((int) $eventId) : null;
    if ($isEdit && ($existingEvent === null || (int) ($existingEvent['created_by'] ?? 0) !== $userId)) {
        setFlashError('Data kegiatan tidak ditemukan atau bukan milik Anda.');
        redirect('/dashboard/partner-events.php');
    }

    $validation   = event_validate_form_input($_POST);
    $fieldErrors  = $validation['errors'];
    $oldInput     = $validation['old'];
    $cleanData    = $validation['clean'];
    $categoryIds  = $validation['category_ids'];
    $submitMode   = trim((string) ($_POST['submit_mode'] ?? 'submit'));
    $targetStatus = $submitMode === 'draft' ? 'Draft' : 'Pending';

    $uploadedImagePath = null;
    $hasNewUpload      = isset($_FILES['image']) && (int) ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

    if (!$isEdit || $hasNewUpload) {
        try {
            $uploadedImagePath = event_handle_image_upload($_FILES['image'] ?? []);
        } catch (RuntimeException $exception) {
            $fieldErrors['image'] = $exception->getMessage();
        }
    }

    // Hapus gambar yang baru di-upload kalau ternyata validasi form ada yang error
    if (!empty($fieldErrors)) {
        event_delete_uploaded_image($uploadedImagePath);
        $_SESSION['_flash']['field_errors'] = $fieldErrors;
        setFlashError('Periksa kembali beberapa isian formulir kegiatan.', $oldInput);
        redirect($returnUrl);
    }

    $cleanData['image'] = $uploadedImagePath ?? (string) ($existingEvent['image'] ?? '');

    try {
        if ($isEdit) {
            $eventRepo->updateEvent((int) $eventId, $userId, 'Partner', $cleanData, $categoryIds, $targetStatus);
            if ($uploadedImagePath !== null && !empty($existingEvent['image'])) {
                event_delete_uploaded_image((string) $existingEvent['image']);
            }
            setFlashSuccess($targetStatus === 'Pending' ? 'Kegiatan berhasil diperbarui dan diajukan untuk tinjauan Admin.' : 'Perubahan draft kegiatan berhasil disimpan.');
        } else {
            $eventRepo->createEvent($userId, 'Partner', $cleanData, $categoryIds, $targetStatus);
            setFlashSuccess($targetStatus === 'Pending' ? 'Kegiatan berhasil diajukan dan sedang menunggu tinjauan Admin.' : 'Kegiatan berhasil disimpan sebagai Draft.');
        }
        redirect('/dashboard/partner-events.php');
    } catch (RuntimeException $exception) {
        event_delete_uploaded_image($uploadedImagePath);
        setFlashError($exception->getMessage(), $oldInput);
        redirect($returnUrl);
    } catch (Throwable) {
        event_delete_uploaded_image($uploadedImagePath);
        setFlashError('Terjadi kesalahan sistem saat menyimpan kegiatan.', $oldInput);
        redirect($returnUrl);
    }
}

// Siapkan data awal form (pakai input lama kalau habis error, atau ambil dari DB pas mode edit)
$flash       = consumeFlash();
$flashError  = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$fieldErrors = isset($flash['field_errors']) && is_array($flash['field_errors']) ? $flash['field_errors'] : [];
$oldInput    = isset($flash['old']) && is_array($flash['old']) ? $flash['old'] : [];

$editId   = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$existing = $editId !== false ? $eventRepo->findByIdWithDetails((int) $editId) : null;
if ($editId !== false && ($existing === null || (int) ($existing['created_by'] ?? 0) !== $userId)) {
    setFlashError('Data kegiatan tidak ditemukan atau bukan milik Anda.');
    redirect('/dashboard/partner-events.php');
}

$isEditMode = $existing !== null;
$isLocked   = $isEditMode && !empty($existing['is_locked']);

if (!empty($oldInput)) {
    $eventData = array_merge($existing ?? [], $oldInput);
} elseif ($isEditMode) {
    $tz        = (string) ($existing['timezone'] ?? 'Asia/Jakarta');
    $eventData = $existing;
    $eventData['start_at']                  = event_utc_to_local_input((string) ($existing['start_at'] ?? ''), $tz);
    $eventData['end_at']                    = event_utc_to_local_input((string) ($existing['end_at'] ?? ''), $tz);
    $eventData['registration_deadline']     = event_utc_to_local_input((string) ($existing['registration_deadline'] ?? ''), $tz);
    $eventData['proof_submission_deadline'] = event_utc_to_local_input((string) ($existing['proof_submission_deadline'] ?? ''), $tz);
} else {
    $eventData = [];
}

$activeCategories = $categoryRepo->getAll(true);

extract(dashboard_partner_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = ($isEditMode ? 'Edit Kegiatan — ' : 'Ajukan Kegiatan Baru — ') . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/partner-event-form.php';
