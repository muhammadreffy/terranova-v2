<?php

declare(strict_types=1);

// Halaman Partner untuk melihat peserta terdaftar dan memverifikasi bukti kehadiran event miliknya.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Partner';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$partnerRepo = new PartnerRepository($pdo);
$regRepo     = new EventRegistrationRepository($pdo);
$userId      = (int) $_SESSION['user_id'];

$context = $partnerRepo->getOnboardingContext($userId);
if ($context['role_name'] !== 'Partner' || $context['status'] !== 'approved') {
    setFlashError('Fitur verifikasi peserta & bukti kehadiran hanya tersedia setelah pengajuan mitra disetujui Admin.');
    redirect('/dashboard/partner.php');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $returnStatus  = trim((string) ($_POST['return_status'] ?? 'all'));
    $returnEventId = filter_var($_POST['return_event_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;

    $queryParams = [];
    if ($returnEventId > 0) {
        $queryParams['event_id'] = (int) $returnEventId;
    }
    if (in_array($returnStatus, EventRegistrationRepository::VALID_SUBMISSION_STATUSES, true)) {
        $queryParams['status'] = $returnStatus;
    }
    $redirectUrl = '/dashboard/partner-attendance.php' . (!empty($queryParams) ? '?' . http_build_query($queryParams) : '');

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
        $result = $regRepo->reviewSubmission((int) $submissionId, $userId, 'Partner', $action, $reason);

        if ($result['decision'] === 'Approved') {
            $gami = $result['gamification'] ?? [];
            $msg  = sprintf(
                'Bukti kehadiran disetujui! Peserta memperoleh +%s Poin Earn.',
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
                $msg .= ' Status pendaftaran peserta otomatis menjadi Failed karena batas percobaan/tenggat telah habis.';
            }
            setFlashSuccess($msg);
        }
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat memverifikasi bukti kehadiran.');
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$ownedEvents  = $regRepo->getPartnerOwnedEventsForFilter($userId);
$ownedIds     = array_map(static fn (array $e): int => (int) $e['id'], $ownedEvents);

$requestedEventId = filter_var($_GET['event_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;
if ($requestedEventId > 0 && !in_array($requestedEventId, $ownedIds, true)) {
    abortError(403, 'Akses Ditolak', 'Anda hanya dapat melihat peserta dan bukti kehadiran dari kegiatan milik Anda sendiri.');
}

$activeTab       = trim((string) ($_GET['tab'] ?? 'submissions')) === 'participants' ? 'participants' : 'submissions';
$requestedStatus = trim((string) ($_GET['status'] ?? 'all'));
$statusFilter    = in_array($requestedStatus, EventRegistrationRepository::VALID_SUBMISSION_STATUSES, true) ? $requestedStatus : 'all';
$dbStatusFilter  = $statusFilter !== 'all' ? $statusFilter : null;

$submissionCounts = $regRepo->getSubmissionCountsForPartner($userId, $requestedEventId);
$submissions      = array_map(
    static function (array $row): array {
        $tz = (string) ($row['timezone'] ?? 'Asia/Jakarta');
        $row['submitted_at_formatted'] = event_format_local_datetime((string) ($row['submitted_at'] ?? ''), $tz);
        $row['reviewed_at_formatted']  = !empty($row['reviewed_at'])
            ? event_format_local_datetime((string) $row['reviewed_at'], $tz)
            : null;
        return $row;
    },
    $regRepo->getSubmissionsForPartner($userId, $dbStatusFilter, $requestedEventId)
);

$participants = $activeTab === 'participants'
    ? array_map(
        static function (array $row): array {
            $tz = (string) ($row['timezone'] ?? 'Asia/Jakarta');
            $row['start_at_formatted']      = event_format_local_datetime((string) ($row['start_at'] ?? ''), $tz);
            $row['registered_at_formatted'] = event_format_local_datetime((string) ($row['registered_at'] ?? ''), $tz);
            return $row;
        },
        $regRepo->getParticipantsForPartner($userId, $requestedEventId)
    )
    : [];

extract(dashboard_partner_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Peserta & Bukti Hadir — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/partner-attendance.php';
