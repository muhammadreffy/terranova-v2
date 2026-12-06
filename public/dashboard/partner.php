<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Partner';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$partnerRepo = new PartnerRepository($pdo);
$userId      = (int) $_SESSION['user_id'];

/**
 * Format timestamp UTC dari database menjadi waktu Indonesia Barat (WIB).
 */
$formatWibDateTime = static function (?string $utcTimestamp): string {
    if ($utcTimestamp === null || trim($utcTimestamp) === '') {
        return '-';
    }

    try {
        $dt = new DateTimeImmutable($utcTimestamp, new DateTimeZone('UTC'));
        $dt = $dt->setTimezone(new DateTimeZone('Asia/Jakarta'));

        $months = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $monthName = $months[(int) $dt->format('n')] ?? $dt->format('F');

        return sprintf('%s %s %s, %s WIB', $dt->format('d'), $monthName, $dt->format('Y'), $dt->format('H:i'));
    } catch (Throwable) {
        return '-';
    }
};

// Proses pengiriman formulir pengajuan / pengajuan ulang mitra (PRG)
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan formulir tidak valid atau telah kedaluwarsa. Silakan coba lagi.');
        redirect('/dashboard/partner.php');
    }

    $context       = $partnerRepo->getOnboardingContext($userId);
    $currentStatus = $context['status'];

    // Cegah submit ganda jika pengajuan sedang ditinjau atau sudah disetujui
    if ($currentStatus === 'pending') {
        setAuthModal(
            'login',
            'Pengajuan Sedang Ditinjau',
            'Pengajuan mitra Anda saat ini masih menunggu verifikasi Admin. Mohon tunggu hingga proses peninjauan selesai.',
            'Mengerti'
        );
        redirect('/dashboard/partner.php');
    }

    if ($currentStatus === 'approved' || $context['role_name'] === 'Partner') {
        setAuthModal(
            'login',
            'Akun Sudah Terverifikasi',
            'Akun bisnis Anda sudah disetujui sebagai Partner TerraNova dan tidak memerlukan pengajuan ulang.',
            'Mengerti'
        );
        redirect('/dashboard/partner.php');
    }

    if ($context['account_type'] !== 'business' || $context['role_name'] !== 'User') {
        setFlashError('Hanya akun bisnis yang belum menjadi Partner yang dapat mengirim pengajuan mitra.');
        redirect('/dashboard/partner.php');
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

    $fieldErrors = [];

    if ($input['business_name'] === '' || mb_strlen($input['business_name']) > 150) {
        $fieldErrors['business_name'] = 'Nama organisasi atau bisnis wajib diisi (maksimal 150 karakter).';
    }

    if ($input['description'] === '' || mb_strlen($input['description']) < 30) {
        $fieldErrors['description'] = 'Deskripsi bisnis dan ide program kolaborasi minimal 30 karakter.';
    } elseif (mb_strlen($input['description']) > 5000) {
        $fieldErrors['description'] = 'Deskripsi bisnis dan ide program maksimal 5.000 karakter.';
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

    if ($input['postal_code'] !== '') {
        if (mb_strlen($input['postal_code']) > 10 || !preg_match('/^\d{5,10}$/', $input['postal_code'])) {
            $fieldErrors['postal_code'] = 'Kode pos harus berupa angka 5–10 digit.';
        }
    }

    if ($input['website_url'] !== '') {
        $isValidWebsite = filter_var($input['website_url'], FILTER_VALIDATE_URL) !== false
            && preg_match('#^https?://#i', $input['website_url']) === 1;
        if (mb_strlen($input['website_url']) > 255 || !$isValidWebsite) {
            $fieldErrors['website_url'] = 'Format URL website harus diawali https:// atau http:// (maksimal 255 karakter).';
        }
    }

    if ($input['social_media_url'] !== '') {
        $isValidSocial = filter_var($input['social_media_url'], FILTER_VALIDATE_URL) !== false
            && preg_match('#^https?://#i', $input['social_media_url']) === 1;
        if (mb_strlen($input['social_media_url']) > 255 || !$isValidSocial) {
            $fieldErrors['social_media_url'] = 'Format URL media sosial harus diawali https:// atau http:// (maksimal 255 karakter).';
        }
    }

    if (!empty($fieldErrors)) {
        $_SESSION['_flash']['field_errors'] = $fieldErrors;
        setFlashError('Periksa kembali beberapa isian formulir pengajuan mitra.', $input);
        redirect('/dashboard/partner.php');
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
        $partnerRepo->submitApplication($userId, $cleanData);
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan saat menyimpan pengajuan mitra. Silakan coba lagi.', $input);
        redirect('/dashboard/partner.php');
    }

    setAuthModal(
        'login',
        'Pengajuan Mitra Berhasil Dikirim',
        'Profil bisnis dan ide kolaborasi Anda telah kami terima dan masuk ke antrean verifikasi Admin TerraNova.',
        'Lihat Status Pengajuan'
    );
    redirect('/dashboard/partner.php');
}

// Ambil dan bersihkan seluruh flash data dari sesi untuk tampilan GET
$flash        = consumeFlash();
$authModal    = isset($flash['auth_modal']) && is_array($flash['auth_modal']) ? $flash['auth_modal'] : null;
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;
$fieldErrors  = isset($flash['field_errors']) && is_array($flash['field_errors']) ? $flash['field_errors'] : [];
$oldInput     = isset($flash['old']) && is_array($flash['old']) ? $flash['old'] : [];

$context = $partnerRepo->getOnboardingContext($userId);

// Sinkronkan role di sesi dengan database jika admin baru saja menyetujui pengajuan
$_SESSION['role_name']    = $context['role_name'];
$_SESSION['account_type'] = $context['account_type'];

$applicationStatus = $context['status'];
$profileRow        = $context['profile'] ?? [];
$applicationRow    = $context['application'] ?? [];

$partnerApplication = [
    'business_name'    => (string) ($profileRow['business_name'] ?? ''),
    'description'      => (string) ($profileRow['description'] ?? ''),
    'address'          => (string) ($profileRow['address'] ?? ''),
    'village'          => (string) ($profileRow['village'] ?? ''),
    'district'         => (string) ($profileRow['district'] ?? ''),
    'city'             => (string) ($profileRow['city'] ?? ''),
    'province'         => (string) ($profileRow['province'] ?? ''),
    'postal_code'      => (string) ($profileRow['postal_code'] ?? ''),
    'website_url'      => (string) ($profileRow['website_url'] ?? ''),
    'social_media_url' => (string) ($profileRow['social_media_url'] ?? ''),
    'submitted_at'     => $formatWibDateTime(isset($applicationRow['created_at']) ? (string) $applicationRow['created_at'] : null),
    'reviewed_at'      => $formatWibDateTime(isset($applicationRow['reviewed_at']) ? (string) $applicationRow['reviewed_at'] : null),
    'rejection_reason' => (string) ($applicationRow['rejection_reason'] ?? ''),
];

$partnerStats = [
    'total_events'              => 0,
    'published_events'          => 0,
    'pending_events'            => 0,
    'completed_events'          => 0,
    'pending_submissions_count' => 0,
    'active_rewards_count'      => 0,
    'used_reward_items_count'   => 0,
];
$pendingAttendanceSubmissions = [];
$recentVerifiedCodes          = [];
$partnerEvents                = [];
$partnerRewards               = [];

// Ambil data operasional mitra jika akun sudah disetujui (approved)
if ($applicationStatus === 'approved') {
    $partnerStats = $partnerRepo->getPartnerActiveStats($userId);

    $pendingAttendanceSubmissions = array_map(
        static function (array $row) use ($formatWibDateTime): array {
            $row['created_at_formatted'] = $formatWibDateTime(isset($row['created_at']) ? (string) $row['created_at'] : null);

            return $row;
        },
        $partnerRepo->getPendingAttendanceSubmissions($userId, 5)
    );

    $recentVerifiedCodes = array_map(
        static function (array $row) use ($formatWibDateTime): array {
            $row['updated_at_formatted'] = $formatWibDateTime(isset($row['updated_at']) ? (string) $row['updated_at'] : null);

            return $row;
        },
        $partnerRepo->getRecentVerifiedRewardCodes($userId, 5)
    );

    $partnerEvents = array_map(
        static function (array $row) use ($formatWibDateTime): array {
            $row['start_at_formatted'] = $formatWibDateTime(isset($row['start_at']) ? (string) $row['start_at'] : null);

            return $row;
        },
        $partnerRepo->getPartnerEvents($userId, 5)
    );

    $partnerRewards = $partnerRepo->getPartnerRewards($userId, 5);
}

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Dashboard — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/partner.php';
