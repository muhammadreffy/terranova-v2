<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Partner';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Dashboard — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];
$authModal   = getAuthModal();

// State sementara berbasis query parameter URL untuk preview 4 mode onboarding Partner
$allowedStatuses   = ['not_submitted', 'pending', 'rejected', 'approved'];
$requestedStatus   = (string) ($_GET['status'] ?? 'not_submitted');
$applicationStatus = in_array($requestedStatus, $allowedStatuses, true)
    ? $requestedStatus
    : 'not_submitted';

// Data dummy pengajuan mitra yang selaras dengan skema partner_profiles & partner_applications
$partnerApplication = [
    'business_name'    => 'EcoMart Nusantara',
    'description'      => 'Ritel ramah lingkungan yang berfokus pada produk isi ulang rumah tangga dan pengurangan kemasan plastik sekali pakai melalui program tukar poin aksi hijau bersama komunitas lokal.',
    'address'          => 'Jl. Jenderal Sudirman No. 48, Komplek Ruko Hijau Blok B2',
    'village'          => 'Babura',
    'district'         => 'Medan Baru',
    'city'             => 'Kota Medan',
    'province'         => 'Sumatera Utara',
    'postal_code'      => '20154',
    'website_url'      => 'https://ecomart-nusantara.example.id',
    'social_media_url' => 'https://instagram.com/ecomart.nusantara',
    'submitted_at'     => '18 November 2026, 14:20 WIB',
    'reviewed_at'      => '19 November 2026, 09:45 WIB',
    'rejection_reason' => 'Deskripsi program kolaborasi lingkungan masih terlalu umum dan alamat lokasi penukaran reward belum mencantumkan patokan atau jam operasional mitra. Mohon lengkapi detail rencana kegiatan atau mekanisme penukaran reward sebelum mengirim ulang.',
];

// Contoh error validasi per field (bisa dipicu via ?preview_error=1 saat mode not_submitted/rejected)
$fieldErrors = [];
if (($_GET['preview_error'] ?? '') === '1') {
    $fieldErrors = [
        'business_name' => 'Nama organisasi atau bisnis wajib diisi (maksimal 150 karakter).',
        'description'   => 'Deskripsi bisnis dan ide program kolaborasi minimal 30 karakter.',
        'website_url'   => 'Format URL website harus diawali https:// atau http://.',
    ];
}

require_once __DIR__ . '/../../views/dashboard/partner.php';
