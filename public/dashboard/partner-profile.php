<?php

declare(strict_types=1);

// Halaman Profil Bisnis Partner (hanya lihat; perubahan data usaha setelah disetujui dilakukan melalui Admin).

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Partner';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$partnerRepo = new PartnerRepository($pdo);
$userId      = (int) $_SESSION['user_id'];

// Pastikan akun mitra sudah disetujui sebelum lihat profil bisnis
dashboard_partner_require_approved($pdo, $userId);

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
