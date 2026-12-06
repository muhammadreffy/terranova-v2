<?php

declare(strict_types=1);

// Halaman dasbor utama Volunteer: tampilkan profil, progres level, saldo poin, dan misi yang lagi diikuti.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'User';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$volunteerRepo = new VolunteerDashboardRepository($pdo);
$userId        = (int) $_SESSION['user_id'];

// Ubah jam UTC dari database jadi jadwal lokal Indonesia (WIB/WITA/WIT)
$formatLocalDateTime = static function (?string $utcTimestamp, string $timezone = 'Asia/Jakarta'): string {
    if ($utcTimestamp === null || trim($utcTimestamp) === '') {
        return '-';
    }

    try {
        $tzAbbr = match ($timezone) {
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default         => 'WIB',
        };
        $targetTz = new DateTimeZone(in_array($timezone, ['Asia/Jakarta', 'Asia/Makassar', 'Asia/Jayapura'], true) ? $timezone : 'Asia/Jakarta');
        $dt       = (new DateTimeImmutable($utcTimestamp, new DateTimeZone('UTC')))->setTimezone($targetTz);

        $months = [
            1  => 'Jan',
            2  => 'Feb',
            3  => 'Mar',
            4  => 'Apr',
            5  => 'Mei',
            6  => 'Jun',
            7  => 'Jul',
            8  => 'Agu',
            9  => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        $monthName = $months[(int) $dt->format('n')] ?? $dt->format('M');

        return sprintf('%s %s %s, %s %s', $dt->format('d'), $monthName, $dt->format('Y'), $dt->format('H:i'), $tzAbbr);
    } catch (Throwable) {
        return '-';
    }
};

$volunteerOverview = $volunteerRepo->getVolunteerOverview($userId);

$activeMissions = array_map(
    static function (array $mission) use ($formatLocalDateTime): array {
        $mission['start_at_formatted'] = $formatLocalDateTime(
            isset($mission['start_at']) ? (string) $mission['start_at'] : null,
            (string) ($mission['timezone'] ?? 'Asia/Jakarta')
        );

        return $mission;
    },
    $volunteerRepo->getActiveMissions($userId, 5)
);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Dashboard — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/volunteer/index.js'];
$authModal   = getAuthModal();

require_once __DIR__ . '/../../views/dashboard/volunteer.php';
