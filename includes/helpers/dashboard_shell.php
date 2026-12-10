<?php

declare(strict_types=1);

// Helper buat ngambil data profil dan angka badge sidebar/topbar dasbor tiap role biar tampilannya seragam.

if (!function_exists('dashboard_admin_shell_data')) {
    // Ambil data profil, ringkasan KPI, dan jumlah pengajuan partner buat tampilan dasbor Admin
    function dashboard_admin_shell_data(PDO $pdo, int $adminUserId): array
    {
        $adminRepo   = new AdminDashboardRepository($pdo);
        $partnerRepo = new PartnerRepository($pdo);

        return [
            'adminProfile'  => $adminRepo->getAdminProfile($adminUserId),
            'kpiSummary'    => $adminRepo->getKpiSummary(),
            'partnerCounts' => $partnerRepo->getApplicationCountsForAdmin(),
        ];
    }
}

if (!function_exists('dashboard_partner_shell_data')) {
    // Ambil status pendaftaran dan statistik kegiatan buat tampilan dasbor Partner
    function dashboard_partner_shell_data(PDO $pdo, int $partnerUserId): array
    {
        $partnerRepo = new PartnerRepository($pdo);
        $context     = $partnerRepo->getOnboardingContext($partnerUserId);
        $profileRow  = $context['profile'] ?? [];

        return [
            'applicationStatus'  => $context['status'],
            'partnerApplication' => [
                'business_name' => (string) ($profileRow['business_name'] ?? ''),
                'logo'          => (string) ($profileRow['logo'] ?? ''),
            ],
            'partnerStats'       => $context['status'] === 'approved'
                ? $partnerRepo->getPartnerActiveStats($partnerUserId)
                : [
                    'total_events'              => 0,
                    'published_events'          => 0,
                    'pending_events'            => 0,
                    'completed_events'          => 0,
                    'pending_submissions_count' => 0,
                    'active_rewards_count'      => 0,
                    'used_reward_items_count'   => 0,
                ],
        ];
    }
}

if (!function_exists('dashboard_partner_require_approved')) {
    // Cek apakah akun Mitra sudah disetujui Admin; kalau belum, lempar balik ke halaman onboarding Mitra
    function dashboard_partner_require_approved(PDO $pdo, int $partnerUserId, string $message = 'Fitur ini hanya tersedia setelah pengajuan mitra Anda disetujui oleh Admin.'): array
    {
        $partnerRepo = new PartnerRepository($pdo);
        $context     = $partnerRepo->getOnboardingContext($partnerUserId);

        if (($context['status'] ?? '') !== 'approved') {
            setFlashError($message);
            redirect('/dashboard/partner.php');
        }

        return $context;
    }
}

if (!function_exists('dashboard_volunteer_shell_data')) {
    // Ambil ringkasan data volunteer buat tampilan dasbor Volunteer
    function dashboard_volunteer_shell_data(PDO $pdo, int $volunteerUserId): array
    {
        $volunteerRepo = new VolunteerDashboardRepository($pdo);

        return [
            'volunteerOverview' => $volunteerRepo->getVolunteerOverview($volunteerUserId),
        ];
    }
}
