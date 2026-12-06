<?php

declare(strict_types=1);

// Halaman Jelajah Kegiatan buat Volunteer: cari dan filter kegiatan yang sudah Published.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$eventRepo    = new EventRepository($pdo);
$categoryRepo = new EventCategoryRepository($pdo);

// Ambil kata kunci pencarian & filter kategori dari URL (?q=...&category_id=...)
$search     = trim((string) ($_GET['q'] ?? ''));
$categoryId = filter_var($_GET['category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$catFilter  = $categoryId !== false ? (int) $categoryId : 0;

$categories = $categoryRepo->getAll(true);
$eventsList = array_map(
    static function (array $ev): array {
        $tz = (string) ($ev['timezone'] ?? 'Asia/Jakarta');
        $ev['start_at_formatted']  = event_format_local_datetime((string) ($ev['start_at'] ?? ''), $tz);
        $ev['reg_deadline_fmt']    = event_format_local_datetime((string) ($ev['registration_deadline'] ?? ''), $tz);

        return $ev;
    },
    $eventRepo->getPublishedEventsForVolunteer($search, $catFilter)
);

extract(dashboard_volunteer_shell_data($pdo, (int) $_SESSION['user_id']), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Jelajahi Kegiatan — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];

require_once __DIR__ . '/../../views/dashboard/volunteer-events.php';
