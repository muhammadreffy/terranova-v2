<?php

declare(strict_types=1);

// Halaman dasbor utama Admin: tampilkan ringkasan KPI dan proses persetujuan/penolakan pengajuan mitra.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$partnerRepo = new PartnerRepository($pdo);
$adminRepo   = new AdminDashboardRepository($pdo);
$adminUserId = (int) $_SESSION['user_id'];

// Ubah jam UTC dari database jadi format tanggal WIB yang gampang dibaca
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

// Proses tombol Setujui atau Tolak pengajuan mitra pakai pola Post-Redirect-Get (PRG)
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $redirectTarget = '/dashboard/admin.php';
    $returnFilter   = (string) ($_POST['return_filter'] ?? '');
    if (in_array($returnFilter, ['all', 'pending', 'approved', 'rejected'], true) && $returnFilter !== 'all') {
        $redirectTarget .= '?partner_status=' . $returnFilter;
    }

    // Cek token CSRF dulu biar form-nya aman dan bukan kiriman palsu
    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan formulir tidak valid atau telah kedaluwarsa. Silakan coba lagi.');
        redirect($redirectTarget);
    }

    $action        = trim((string) ($_POST['action'] ?? ''));
    $applicationId = filter_var($_POST['application_id'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if ($applicationId === false || !in_array($action, ['approve', 'reject'], true)) {
        setFlashError('Permintaan aksi peninjauan mitra tidak valid.');
        redirect($redirectTarget);
    }

    if ($action === 'approve') {
        try {
            $partnerRepo->approveApplication((int) $applicationId, $adminUserId);
            setAuthModal(
                'login',
                'Pengajuan Mitra Disetujui',
                'Akun pendaftar kini resmi memiliki role Partner dan dapat mulai mengelola kegiatan serta reward.',
                'Mengerti'
            );
        } catch (RuntimeException $exception) {
            setFlashError($exception->getMessage());
        } catch (Throwable) {
            setFlashError('Terjadi kesalahan sistem saat menyetujui pengajuan mitra. Silakan coba lagi.');
        }

        redirect($redirectTarget);
    }

    // Cek alasan penolakan dari form sebelum proses reject dijalankan
    $rejectionReason = trim((string) ($_POST['rejection_reason'] ?? ''));
    $rejectError     = null;

    if ($rejectionReason === '') {
        $rejectError = 'Alasan penolakan wajib diisi agar calon mitra mengetahui bagian yang harus diperbaiki.';
    } elseif (mb_strlen($rejectionReason) < 10) {
        $rejectError = 'Alasan penolakan minimal 10 karakter agar cukup jelas bagi calon mitra.';
    } elseif (mb_strlen($rejectionReason) > 2000) {
        $rejectError = 'Alasan penolakan maksimal 2.000 karakter.';
    }

    if ($rejectError !== null) {
        $_SESSION['_flash']['reject_error']          = $rejectError;
        $_SESSION['_flash']['reject_application_id'] = (int) $applicationId;
        $_SESSION['_flash']['old_rejection_reason']  = $rejectionReason;
        setFlashError($rejectError);
        redirect($redirectTarget);
    }

    try {
        $partnerRepo->rejectApplication((int) $applicationId, $adminUserId, $rejectionReason);
        setAuthModal(
            'login',
            'Pengajuan Mitra Ditolak',
            'Status pengajuan telah diubah menjadi Rejected. Calon mitra dapat melihat catatan revisi dan mengajukan ulang.',
            'Mengerti'
        );
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat menolak pengajuan mitra. Silakan coba lagi.');
    }

    redirect($redirectTarget);
}

// Ambil semua pesan flash dari session lalu bersihkan sebelum halaman ditampilkan
$flash                = consumeFlash();
$authModal            = isset($flash['auth_modal']) && is_array($flash['auth_modal']) ? $flash['auth_modal'] : null;
$flashError           = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess         = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;
$rejectError          = isset($flash['reject_error']) && is_string($flash['reject_error']) ? $flash['reject_error'] : null;
$rejectApplicationId  = isset($flash['reject_application_id']) ? (int) $flash['reject_application_id'] : 0;
$oldRejectionReason   = isset($flash['old_rejection_reason']) && is_string($flash['old_rejection_reason']) ? $flash['old_rejection_reason'] : '';

$requestedFilter = strtolower(trim((string) ($_GET['partner_status'] ?? 'all')));
$partnerStatusFilter = in_array($requestedFilter, ['all', 'pending', 'approved', 'rejected'], true)
    ? $requestedFilter
    : 'all';

$dbStatusMap = [
    'pending'  => 'Pending',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
];
$dbStatusFilter = $dbStatusMap[$partnerStatusFilter] ?? null;

$partnerCounts   = $partnerRepo->getApplicationCountsForAdmin();
$rawApplications = $partnerRepo->getAllApplicationsForAdmin($dbStatusFilter);

$adminProfile = $adminRepo->getAdminProfile($adminUserId);
$kpiSummary   = $adminRepo->getKpiSummary();

$partnerApplications = array_map(
    static function (array $row) use ($formatWibDateTime): array {
        $row['submitted_at_formatted'] = $formatWibDateTime(isset($row['created_at']) ? (string) $row['created_at'] : null);
        $row['reviewed_at_formatted']  = $formatWibDateTime(isset($row['reviewed_at']) ? (string) $row['reviewed_at'] : null);

        return $row;
    },
    $rawApplications
);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Dashboard — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin.php';
