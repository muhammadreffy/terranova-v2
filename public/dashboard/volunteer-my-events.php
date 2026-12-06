<?php

declare(strict_types=1);

// Halaman Volunteer untuk melihat daftar kegiatan yang diikuti, membatalkan pendaftaran, dan unggah bukti kehadiran.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$regRepo = new EventRegistrationRepository($pdo);
$userId  = (int) $_SESSION['user_id'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $returnFilter = trim((string) ($_POST['return_filter'] ?? 'all'));
    $redirectUrl  = '/dashboard/volunteer-my-events.php'
        . (in_array($returnFilter, EventRegistrationRepository::VALID_REGISTRATION_STATUSES, true)
            ? '?status=' . urlencode($returnFilter)
            : '');

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $action = trim((string) ($_POST['action'] ?? ''));
    $regId  = filter_var($_POST['registration_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($regId === false) {
        setFlashError('ID pendaftaran kegiatan tidak valid.');
        redirect($redirectUrl);
    }

    if ($action === 'cancel') {
        try {
            $regRepo->cancelRegistrationByUser((int) $regId, $userId);
            setFlashSuccess('Pendaftaran kegiatan berhasil dibatalkan.');
        } catch (RuntimeException $exception) {
            setFlashError($exception->getMessage());
        } catch (Throwable) {
            setFlashError('Terjadi kesalahan sistem saat membatalkan pendaftaran.');
        }
        redirect($redirectUrl);
    }

    if ($action === 'upload_proof') {
        $uploadedPath = null;
        try {
            $uploadedPath = attendance_handle_proof_upload($_FILES['proof_file'] ?? []);
            $regRepo->submitAttendanceProof((int) $regId, $userId, $uploadedPath);
            setFlashSuccess('Bukti partisipasi berhasil diunggah dan sedang menunggu verifikasi penyelenggara.');
        } catch (RuntimeException $exception) {
            attendance_delete_uploaded_proof($uploadedPath);
            setFlashError($exception->getMessage());
        } catch (Throwable) {
            attendance_delete_uploaded_proof($uploadedPath);
            setFlashError('Terjadi kesalahan sistem saat mengunggah bukti partisipasi.');
        }
        redirect($redirectUrl);
    }

    setFlashError('Permintaan aksi tidak valid.');
    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$requestedStatus = trim((string) ($_GET['status'] ?? 'all'));
$statusFilter    = in_array($requestedStatus, EventRegistrationRepository::VALID_REGISTRATION_STATUSES, true)
    ? $requestedStatus
    : 'all';
$dbStatusFilter  = $statusFilter !== 'all' ? $statusFilter : null;

$regCounts = $regRepo->getVolunteerRegistrationCounts($userId);
$registrations = array_map(
    static function (array $row): array {
        $tz = (string) ($row['timezone'] ?? 'Asia/Jakarta');
        $row['start_at_formatted']       = event_format_local_datetime((string) ($row['start_at'] ?? ''), $tz);
        $row['end_at_formatted']         = event_format_local_datetime((string) ($row['end_at'] ?? ''), $tz);
        $row['proof_deadline_formatted'] = event_format_local_datetime((string) ($row['proof_submission_deadline'] ?? ''), $tz);
        $row['timezone_label']           = event_timezone_label($tz);

        return $row;
    },
    $regRepo->getVolunteerRegistrations($userId, $dbStatusFilter)
);

extract(dashboard_volunteer_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Kegiatan Saya & Bukti Partisipasi — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];

require_once __DIR__ . '/../../views/dashboard/volunteer-my-events.php';
