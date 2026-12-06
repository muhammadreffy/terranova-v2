<?php

declare(strict_types=1);

/**
 * Helper untuk memuat data profil dan badge sidebar/topbar dasbor per role
 * agar seluruh sub-halaman menggunakan kerangka shell yang konsisten.
 */

if (!function_exists('dashboard_admin_shell_data')) {
    /**
     * @return array{
     *     adminProfile: array<string, string>,
     *     kpiSummary: array<string, int>,
     *     partnerCounts: array<string, int>
     * }
     */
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
    /**
     * @return array{
     *     applicationStatus: string,
     *     partnerApplication: array<string, mixed>,
     *     partnerStats: array<string, int>
     * }
     */
    function dashboard_partner_shell_data(PDO $pdo, int $partnerUserId): array
    {
        $partnerRepo = new PartnerRepository($pdo);
        $context     = $partnerRepo->getOnboardingContext($partnerUserId);
        $profileRow  = $context['profile'] ?? [];

        return [
            'applicationStatus'  => $context['status'],
            'partnerApplication' => [
                'business_name' => (string) ($profileRow['business_name'] ?? ''),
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

if (!function_exists('dashboard_volunteer_shell_data')) {
    /**
     * @return array{volunteerOverview: array<string, mixed>}
     */
    function dashboard_volunteer_shell_data(PDO $pdo, int $volunteerUserId): array
    {
        $volunteerRepo = new VolunteerDashboardRepository($pdo);

        return [
            'volunteerOverview' => $volunteerRepo->getVolunteerOverview($volunteerUserId),
        ];
    }
}
