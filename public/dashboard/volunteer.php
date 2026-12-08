<?php

declare(strict_types=1);

// Halaman dasbor utama Volunteer: tampilkan profil, progres level, saldo poin, dan misi yang lagi diikuti.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$volunteerRepo = new VolunteerDashboardRepository($pdo);
$userId        = (int) $_SESSION['user_id'];

$volunteerOverview = $volunteerRepo->getVolunteerOverview($userId);

// Format jam mulai tiap misi sesuai zona waktu lokal kegiatannya (WIB/WITA/WIT)
$activeMissions = array_map(
    static function (array $mission): array {
        $mission['start_at_formatted'] = event_format_local_datetime(
            isset($mission['start_at']) ? (string) $mission['start_at'] : null,
            (string) ($mission['timezone'] ?? 'Asia/Jakarta')
        );

        return $mission;
    },
    $volunteerRepo->getActiveMissions($userId, 5)
);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Dasbor Volunteer — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];
$authModal   = getAuthModal();

require_once __DIR__ . '/../../views/dashboard/volunteer.php';
