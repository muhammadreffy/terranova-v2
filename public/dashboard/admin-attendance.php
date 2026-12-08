<?php

declare(strict_types=1);

// Halaman Admin untuk verifikasi bukti kehadiran kegiatan resmi Terranova maupun moderasi lintas kegiatan.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$regRepo     = new EventRegistrationRepository($pdo);
$adminUserId = (int) $_SESSION['user_id'];

// Proses tombol Setujui atau Tolak bukti kehadiran pakai pola PRG
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $returnScope  = trim((string) ($_POST['return_scope'] ?? 'official')) === 'all' ? 'all' : 'official';
    $returnStatus = trim((string) ($_POST['return_status'] ?? 'all'));

    $queryParams = [];
    if ($returnScope !== 'official') {
        $queryParams['scope'] = $returnScope;
    }
    if (in_array($returnStatus, EventRegistrationRepository::VALID_SUBMISSION_STATUSES, true)) {
        $queryParams['status'] = $returnStatus;
    }
    $redirectUrl = '/dashboard/admin-attendance.php' . (!empty($queryParams) ? '?' . http_build_query($queryParams) : '');

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $action       = trim((string) ($_POST['action'] ?? ''));
    $submissionId = filter_var($_POST['submission_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($submissionId === false || !in_array($action, ['approve', 'reject'], true)) {
        setFlashError('Permintaan verifikasi bukti kehadiran tidak valid.');
        redirect($redirectUrl);
    }

    $reason = trim((string) ($_POST['rejection_reason'] ?? ''));

    try {
        $result = $regRepo->reviewSubmission((int) $submissionId, $adminUserId, 'Admin', $action, $reason);

        if ($result['decision'] === 'Approved') {
            $gami = $result['gamification'] ?? [];
            $msg  = sprintf(
                'Bukti kehadiran resmi disetujui! Peserta memperoleh +%s Poin.',
                number_format((int) ($gami['points_awarded'] ?? 0), 0, ',', '.')
            );
            if (!empty($gami['leveled_up_to'])) {
                $msg .= ' Naik level ke ' . $gami['leveled_up_to'] . '.';
            }
            if (!empty($gami['awarded_badges'])) {
                $msg .= ' Badge terbuka: ' . implode(', ', $gami['awarded_badges']) . '.';
            }
            setFlashSuccess($msg);
        } else {
            $msg = 'Bukti kehadiran telah ditolak dengan catatan perbaikan.';
            if (!empty($result['marked_failed'])) {
                $msg .= ' Status pendaftaran peserta otomatis menjadi Gagal karena batas percobaan atau tenggat waktu telah habis.';
            }
            setFlashSuccess($msg);
        }
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat memproses verifikasi bukti kehadiran.');
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$scope           = trim((string) ($_GET['scope'] ?? 'official')) === 'all' ? 'all' : 'official';
$requestedStatus = trim((string) ($_GET['status'] ?? 'all'));
$statusFilter    = in_array($requestedStatus, EventRegistrationRepository::VALID_SUBMISSION_STATUSES, true) ? $requestedStatus : 'all';
$dbStatusFilter  = $statusFilter !== 'all' ? $statusFilter : null;

$submissionCounts = $regRepo->getSubmissionCountsForAdmin($scope);
$submissions      = array_map(
    static function (array $row): array {
        $tz = (string) ($row['timezone'] ?? 'Asia/Jakarta');
        $row['submitted_at_formatted'] = event_format_local_datetime((string) ($row['submitted_at'] ?? ''), $tz);
        $row['reviewed_at_formatted']  = !empty($row['reviewed_at'])
            ? event_format_local_datetime((string) $row['reviewed_at'], $tz)
            : null;
        return $row;
    },
    $regRepo->getSubmissionsForAdmin($dbStatusFilter, $scope)
);

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Verifikasi Bukti Resmi — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-attendance.php';
