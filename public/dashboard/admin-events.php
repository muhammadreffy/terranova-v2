<?php

declare(strict_types=1);

// Halaman Admin untuk meninjau event dari Partner (setujui/tolak), membatalkan, atau mengarsipkan event.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$eventRepo   = new EventRepository($pdo);
$adminUserId = (int) $_SESSION['user_id'];

// Proses tombol aksi event (approve, reject, cancel, archive) pakai pola PRG
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $returnFilter = trim((string) ($_POST['return_filter'] ?? 'all'));
    $redirectUrl  = '/dashboard/admin-events.php'
        . (in_array($returnFilter, EventRepository::VALID_STATUSES, true) ? '?status=' . urlencode($returnFilter) : '');

    // Cek token CSRF dulu biar form-nya aman dan bukan kiriman palsu
    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.');
        redirect($redirectUrl);
    }

    $action  = trim((string) ($_POST['action'] ?? ''));
    $eventId = filter_var($_POST['event_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($eventId === false || !in_array($action, ['approve', 'reject', 'cancel', 'archive'], true)) {
        setFlashError('Permintaan aksi kegiatan tidak valid.');
        redirect($redirectUrl);
    }

    try {
        if ($action === 'approve') {
            $eventRepo->reviewEvent((int) $eventId, $adminUserId, 'Approved');
            setFlashSuccess('Kegiatan partner berhasil disetujui dan langsung berstatus Published.');
        } elseif ($action === 'reject') {
            $reason = trim((string) ($_POST['rejection_reason'] ?? ''));
            if (mb_strlen($reason) < 10 || mb_strlen($reason) > 2000) {
                $_SESSION['_flash']['modal_error']       = 'Alasan penolakan wajib diisi (10–2.000 karakter).';
                $_SESSION['_flash']['modal_type']        = 'reject';
                $_SESSION['_flash']['modal_event_id']    = (int) $eventId;
                $_SESSION['_flash']['modal_old_reason']  = $reason;
                setFlashError('Alasan penolakan wajib diisi (10–2.000 karakter).');
                redirect($redirectUrl);
            }
            $eventRepo->reviewEvent((int) $eventId, $adminUserId, 'Rejected', $reason);
            setFlashSuccess('Kegiatan partner telah ditolak beserta catatan revisi.');
        } elseif ($action === 'cancel') {
            $reason = trim((string) ($_POST['cancellation_reason'] ?? ''));
            if (mb_strlen($reason) < 10 || mb_strlen($reason) > 2000) {
                $_SESSION['_flash']['modal_error']       = 'Alasan pembatalan wajib diisi (10–2.000 karakter).';
                $_SESSION['_flash']['modal_type']        = 'cancel';
                $_SESSION['_flash']['modal_event_id']    = (int) $eventId;
                $_SESSION['_flash']['modal_old_reason']  = $reason;
                setFlashError('Alasan pembatalan wajib diisi (10–2.000 karakter).');
                redirect($redirectUrl);
            }
            $eventRepo->cancelEvent((int) $eventId, $adminUserId, $reason);
            setFlashSuccess('Kegiatan berhasil dibatalkan beserta seluruh registrasi aktifnya.');
        } elseif ($action === 'archive') {
            $eventRepo->archiveEvent((int) $eventId, $adminUserId, 'Admin');
            setFlashSuccess('Kegiatan berhasil diarsipkan.');
        }
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat memproses kegiatan.');
    }

    redirect($redirectUrl);
}

// Ambil pesan flash dan daftar event untuk ditampilkan sesuai filter status
$flash           = consumeFlash();
$flashError      = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess    = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;
$modalError      = isset($flash['modal_error']) && is_string($flash['modal_error']) ? $flash['modal_error'] : null;
$modalType       = isset($flash['modal_type']) && is_string($flash['modal_type']) ? $flash['modal_type'] : '';
$modalEventId    = isset($flash['modal_event_id']) ? (int) $flash['modal_event_id'] : 0;
$modalOldReason  = isset($flash['modal_old_reason']) && is_string($flash['modal_old_reason']) ? $flash['modal_old_reason'] : '';

$requestedStatus = trim((string) ($_GET['status'] ?? 'all'));
$statusFilter    = in_array($requestedStatus, EventRepository::VALID_STATUSES, true) ? $requestedStatus : 'all';
$dbStatusFilter  = $statusFilter !== 'all' ? $statusFilter : null;

$eventCounts = $eventRepo->getEventCounts();
$eventsList  = array_map(
    static function (array $ev): array {
        $tz = (string) ($ev['timezone'] ?? 'Asia/Jakarta');
        $ev['start_at_formatted']              = event_format_local_datetime((string) ($ev['start_at'] ?? ''), $tz);
        $ev['end_at_formatted']                = event_format_local_datetime((string) ($ev['end_at'] ?? ''), $tz);
        $ev['registration_deadline_formatted'] = event_format_local_datetime((string) ($ev['registration_deadline'] ?? ''), $tz);
        $ev['proof_deadline_formatted']        = event_format_local_datetime((string) ($ev['proof_submission_deadline'] ?? ''), $tz);

        return $ev;
    },
    $eventRepo->getEventsForAdmin($dbStatusFilter)
);

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Manajemen Kegiatan — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-events.php';
