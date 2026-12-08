<?php

declare(strict_types=1);

// Halaman detail satu kegiatan buat Volunteer: lihat info lengkap, daftar kegiatan, atau batalkan pendaftaran.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$eventRepo = new EventRepository($pdo);
$regRepo   = new EventRegistrationRepository($pdo);
$userId    = (int) $_SESSION['user_id'];
$eventId   = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($eventId === false) {
    abortError(404, 'Kegiatan Tidak Ditemukan', 'Tautan kegiatan yang Anda buka tidak valid.');
}

// Pastikan ID kegiatan valid dan statusnya sudah Published, kalau nggak tampilkan 404
$event = $eventRepo->findByIdWithDetails((int) $eventId);
if ($event === null || (string) ($event['status'] ?? '') !== 'Published') {
    abortError(404, 'Kegiatan Tidak Tersedia', 'Kegiatan tidak ditemukan atau belum dipublikasikan.');
}

// Proses tombol Daftar Kegiatan atau Batalkan Pendaftaran pakai pola PRG
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $redirectUrl = '/dashboard/volunteer-event-detail.php?id=' . (int) $eventId;

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $action = trim((string) ($_POST['action'] ?? ''));

    try {
        if ($action === 'register') {
            $regRepo->registerForEvent($userId, (int) $eventId);
            setFlashSuccess('Pendaftaran kegiatan berhasil! Jangan lupa unggah bukti kehadiran setelah kegiatan dimulai.');
        } elseif ($action === 'cancel') {
            $regId = filter_var($_POST['registration_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($regId === false) {
                throw new RuntimeException('ID pendaftaran yang akan dibatalkan tidak valid.');
            }
            $regRepo->cancelRegistrationByUser((int) $regId, $userId);
            setFlashSuccess('Pendaftaran kegiatan berhasil dibatalkan.');
        } else {
            throw new RuntimeException('Permintaan aksi pendaftaran tidak valid.');
        }
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat memproses pendaftaran kegiatan.');
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$tz = (string) ($event['timezone'] ?? 'Asia/Jakarta');
$event['start_at_formatted']              = event_format_local_datetime((string) ($event['start_at'] ?? ''), $tz);
$event['end_at_formatted']                = event_format_local_datetime((string) ($event['end_at'] ?? ''), $tz);
$event['registration_deadline_formatted'] = event_format_local_datetime((string) ($event['registration_deadline'] ?? ''), $tz);
$event['proof_deadline_formatted']        = event_format_local_datetime((string) ($event['proof_submission_deadline'] ?? ''), $tz);
$event['timezone_label']                  = event_timezone_label($tz);

$regContext = $regRepo->getVolunteerEventRegistrationContext($userId, (int) $eventId);

extract(dashboard_volunteer_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
// Jangan di-escape di sini karena header.php sudah otomatis memanggil e() untuk <title>
$pageTitle   = (string) ($event['title'] ?? 'Detail Kegiatan') . ' — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];

require_once __DIR__ . '/../../views/dashboard/volunteer-event-detail.php';
