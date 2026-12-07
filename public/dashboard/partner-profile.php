<?php

declare(strict_types=1);

// Halaman Profil Bisnis Partner (hanya lihat; perubahan data usaha setelah disetujui dilakukan melalui Admin).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Partner';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$partnerRepo = new PartnerRepository($pdo);
$userId      = (int) $_SESSION['user_id'];

$context = $partnerRepo->getOnboardingContext($userId);
if ($context['role_name'] !== 'Partner' || $context['status'] !== 'approved') {
    redirect('/dashboard/partner.php');
}

$partnerProfile = $partnerRepo->findPartnerProfileForAdmin($userId);
if ($partnerProfile === null) {
    abortError(404, 'Profil Bisnis Tidak Ditemukan', 'Data profil bisnis mitra Anda tidak ditemukan.');
}

extract(dashboard_partner_shell_data($pdo, $userId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Profil Bisnis — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/partner-profile.php';
