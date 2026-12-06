<?php

declare(strict_types=1);

// Halaman Partner untuk lihat daftar kegiatan miliknya, ajukan review ke Admin, atau arsipkan kegiatan.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Partner';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$partnerRepo = new PartnerRepository($pdo);
$eventRepo   = new EventRepository($pdo);
$userId      = (int) $_SESSION['user_id'];

// Pastikan mitra sudah disetujui Admin sebelum boleh kelola kegiatan
$context = $partnerRepo->getOnboardingContext($userId);
if ($context['role_name'] !== 'Partner' || $context['status'] !== 'approved') {
    setFlashError('Fitur manajemen kegiatan hanya tersedia setelah pengajuan mitra Anda disetujui Admin.');
    redirect('/dashboard/partner.php');
}

// Proses tombol ajukan review atau arsipkan kegiatan pakai pola PRG
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $returnFilter = trim((string) ($_POST['return_filter'] ?? 'all'));
    $redirectUrl  = '/dashboard/partner-events.php'
        . (in_array($returnFilter, EventRepository::VALID_STATUSES, true) ? '?status=' . urlencode($returnFilter) : '');

    // Cek token CSRF dulu biar form-nya aman dan bukan kiriman palsu
    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $action  = trim((string) ($_POST['action'] ?? ''));
    $eventId = filter_var($_POST['event_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($eventId === false || !in_array($action, ['submit_review', 'archive'], true)) {
        setFlashError('Permintaan aksi kegiatan tidak valid.');
        redirect($redirectUrl);
    }

    try {
        if ($action === 'submit_review') {
            $eventRepo->submitForReview((int) $eventId, $userId);
            setFlashSuccess('Kegiatan berhasil diajukan ke antrean peninjauan Admin.');
        } else {
            $eventRepo->archiveEvent((int) $eventId, $userId, 'Partner');
            setFlashSuccess('Kegiatan berhasil diarsipkan.');
        }
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat memproses kegiatan.');
    }

    redirect($redirectUrl);
}

// Ambil pesan flash dan daftar kegiatan milik Partner sesuai filter status
$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$requestedStatus = trim((string) ($_GET['status'] ?? 'all'));
$statusFilter    = in_array($requestedStatus, EventRepository::VALID_STATUSES, true) ? $requestedStatus : 'all';
$dbStatusFilter  = $statusFilter !== 'all' ? $statusFilter : null;

$eventCounts = $eventRepo->getEventCounts($userId);
$eventsList  = array_map(
    static function (array $ev): array {
        $tz = (string) ($ev['timezone'] ?? 'Asia/Jakarta');
        $ev['start_at_formatted']              = event_format_local_datetime((string) ($ev['start_at'] ?? ''), $tz);
        $ev['end_at_formatted']                = event_format_local_datetime((string) ($ev['end_at'] ?? ''), $tz);
        $ev['registration_deadline_formatted'] = event_format_local_datetime((string) ($ev['registration_deadline'] ?? ''), $tz);

        return $ev;
    },
    $eventRepo->getEventsForPartner($userId, $dbStatusFilter)
);

extract(dashboard_partner_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Kegiatan Saya — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/partner-events.php';
