<?php

declare(strict_types=1);

// Halaman detail satu kegiatan buat Volunteer (hanya kegiatan Published yang bisa dibuka).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$eventRepo = new EventRepository($pdo);
$eventId   = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($eventId === false) {
    abortError(404, 'Kegiatan Tidak Ditemukan', 'Tautan kegiatan yang Anda buka tidak valid.');
}

// Pastikan ID kegiatan valid dan statusnya sudah Published, kalau nggak tampilkan 404
$event = $eventRepo->findByIdWithDetails((int) $eventId);
if ($event === null || (string) ($event['status'] ?? '') !== 'Published') {
    abortError(404, 'Kegiatan Tidak Tersedia', 'Kegiatan tidak ditemukan atau belum dipublikasikan.');
}

$tz = (string) ($event['timezone'] ?? 'Asia/Jakarta');
$event['start_at_formatted']              = event_format_local_datetime((string) ($event['start_at'] ?? ''), $tz);
$event['end_at_formatted']                = event_format_local_datetime((string) ($event['end_at'] ?? ''), $tz);
$event['registration_deadline_formatted'] = event_format_local_datetime((string) ($event['registration_deadline'] ?? ''), $tz);
$event['proof_deadline_formatted']        = event_format_local_datetime((string) ($event['proof_submission_deadline'] ?? ''), $tz);
$event['timezone_label']                  = event_timezone_label($tz);

extract(dashboard_volunteer_shell_data($pdo, (int) $_SESSION['user_id']), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = e((string) ($event['title'] ?? 'Detail Kegiatan')) . ' — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];

require_once __DIR__ . '/../../views/dashboard/volunteer-event-detail.php';
