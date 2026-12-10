<?php

declare(strict_types=1);

// Repository buat ngambil data statistik, antrean persetujuan, dan ringkasan gamifikasi di dasbor Admin.

class AdminDashboardRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Ambil profil admin yang lagi login (nama tampilan, email, role, foto, dan inisial)
    public function getAdminProfile(int $adminUserId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `u`.`email`, `r`.`name` AS `role_name`, `up`.`full_name`, `up`.`profile_photo`
             FROM `users` AS `u`
             INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
             WHERE `u`.`id` = :user_id
             LIMIT 1'
        );
        $stmt->execute(['user_id' => $adminUserId]);
        $row = $stmt->fetch();

        $email       = $row !== false ? (string) ($row['email'] ?? '') : '';
        $fullName    = $row !== false ? trim((string) ($row['full_name'] ?? '')) : '';
        $roleName    = $row !== false ? (string) ($row['role_name'] ?? 'Admin') : 'Admin';
        $displayName = $fullName !== '' ? $fullName : ($email !== '' ? $email : 'Admin Terranova');

        return [
            'display_name'  => $displayName,
            'email'         => $email !== '' ? $email : 'admin@terranova.id',
            'role_name'     => $roleName,
            'profile_photo' => $row !== false ? $row['profile_photo'] : null,
            'initials'      => $this->buildInitials($displayName),
        ];
    }

    // Ambil angka statistik utama (jumlah user, event, dan reward) buat kartu ringkasan Admin
    public function getKpiSummary(): array
    {
        $stmtUsers = $this->pdo->prepare(
            "SELECT
                COUNT(*) AS `total_users`,
                COALESCE(SUM(CASE WHEN `r`.`name` = 'User' THEN 1 ELSE 0 END), 0) AS `volunteer_count`,
                COALESCE(SUM(CASE WHEN `r`.`name` = 'Partner' THEN 1 ELSE 0 END), 0) AS `partner_count`,
                COALESCE(SUM(CASE WHEN `r`.`name` = 'Admin' THEN 1 ELSE 0 END), 0) AS `admin_count`,
                COALESCE(SUM(`u`.`points_balance`), 0) AS `total_points_balance`
             FROM `users` AS `u`
             INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`"
        );
        $stmtUsers->execute();
        $userStats = $stmtUsers->fetch() ?: [];

        $stmtEvents = $this->pdo->prepare(
            "SELECT
                COUNT(*) AS `total_events`,
                COALESCE(SUM(CASE WHEN `status` = 'Pending' THEN 1 ELSE 0 END), 0) AS `pending_events`,
                COALESCE(SUM(CASE WHEN `status` = 'Published' THEN 1 ELSE 0 END), 0) AS `published_events`
             FROM `events`"
        );
        $stmtEvents->execute();
        $eventStats = $stmtEvents->fetch() ?: [];

        $stmtRewards = $this->pdo->prepare(
            "SELECT
                COALESCE(SUM(CASE WHEN `status` = 'Pending' THEN 1 ELSE 0 END), 0) AS `pending_rewards`,
                COALESCE(SUM(CASE WHEN `status` = 'Active' THEN 1 ELSE 0 END), 0) AS `active_rewards`
             FROM `rewards`"
        );
        $stmtRewards->execute();
        $rewardStats = $stmtRewards->fetch() ?: [];

        $stmtSubmissions = $this->pdo->prepare(
            "SELECT
                COUNT(*) AS `pending_submissions`,
                COALESCE(SUM(CASE WHEN `cr`.`name` = 'Admin' THEN 1 ELSE 0 END), 0) AS `pending_official_submissions`
             FROM `event_attendance_submissions` AS `eas`
             INNER JOIN `event_registrations` AS `er` ON `er`.`id` = `eas`.`registration_id`
             INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
             INNER JOIN `users` AS `cu` ON `cu`.`id` = `e`.`created_by`
             INNER JOIN `roles` AS `cr` ON `cr`.`id` = `cu`.`role_id`
             WHERE `eas`.`status` = 'Pending'"
        );
        $stmtSubmissions->execute();
        $submissionStats = $stmtSubmissions->fetch() ?: [];

        return [
            'total_users'                  => (int) ($userStats['total_users'] ?? 0),
            'volunteer_count'              => (int) ($userStats['volunteer_count'] ?? 0),
            'partner_count'                => (int) ($userStats['partner_count'] ?? 0),
            'admin_count'                  => (int) ($userStats['admin_count'] ?? 0),
            'total_points_balance'         => (int) ($userStats['total_points_balance'] ?? 0),
            'pending_events'               => (int) ($eventStats['pending_events'] ?? 0),
            'published_events'             => (int) ($eventStats['published_events'] ?? 0),
            'total_events'                 => (int) ($eventStats['total_events'] ?? 0),
            'pending_rewards'              => (int) ($rewardStats['pending_rewards'] ?? 0),
            'active_rewards'               => (int) ($rewardStats['active_rewards'] ?? 0),
            'pending_submissions'          => (int) ($submissionStats['pending_submissions'] ?? 0),
            'pending_official_submissions' => (int) ($submissionStats['pending_official_submissions'] ?? 0),
        ];
    }

    // Ambil daftar event yang masih Pending untuk ditinjau Admin
    public function getPendingEvents(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                `e`.`id`,
                `e`.`title`,
                `e`.`points`,
                `e`.`quota`,
                `e`.`start_at`,
                `e`.`timezone`,
                `e`.`status`,
                `e`.`created_at`,
                COALESCE(NULLIF(TRIM(`pp`.`business_name`), \'\'), NULLIF(TRIM(`up`.`full_name`), \'\'), `u`.`email`) AS `organizer_name`
             FROM `events` AS `e`
             INNER JOIN `users` AS `u` ON `u`.`id` = `e`.`created_by`
             LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `e`.`created_by`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `e`.`created_by`
             WHERE `e`.`status` = :status
             ORDER BY `e`.`created_at` DESC, `e`.`id` DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':status', 'Pending', PDO::PARAM_STR);
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Ambil daftar reward yang masih Pending untuk ditinjau Admin
    public function getPendingRewards(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                `r`.`id`,
                `r`.`name`,
                `r`.`reward_type`,
                `r`.`fulfillment_method`,
                `r`.`points_price`,
                `r`.`status`,
                `r`.`created_at`,
                COALESCE(NULLIF(TRIM(`pp`.`business_name`), \'\'), NULLIF(TRIM(`up`.`full_name`), \'\'), `u`.`email`) AS `provider_name`
             FROM `rewards` AS `r`
             INNER JOIN `users` AS `u` ON `u`.`id` = `r`.`created_by`
             LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `r`.`created_by`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `r`.`created_by`
             WHERE `r`.`status` = :status
             ORDER BY `r`.`created_at` DESC, `r`.`id` DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':status', 'Pending', PDO::PARAM_STR);
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Ambil catatan transaksi poin terbaru dari seluruh user
    public function getRecentPointsTransactions(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                `pt`.`id`,
                `pt`.`type`,
                `pt`.`amount`,
                `pt`.`balance_before`,
                `pt`.`balance_after`,
                `pt`.`description`,
                `pt`.`created_at`,
                COALESCE(NULLIF(TRIM(`up`.`full_name`), \'\'), `u`.`email`) AS `user_display_name`
             FROM `points_transactions` AS `pt`
             INNER JOIN `users` AS `u` ON `u`.`id` = `pt`.`user_id`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `pt`.`user_id`
             ORDER BY `pt`.`created_at` DESC, `pt`.`id` DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Ambil ringkasan pengaturan gamifikasi (level, badge, kategori event, dan kategori reward)
    public function getGamificationSummary(): array
    {
        $stmtLevels = $this->pdo->prepare(
            'SELECT `name`, `min_total_points`
             FROM `levels`
             WHERE `is_active` = 1
             ORDER BY `min_total_points` ASC, `id` ASC'
        );
        $stmtLevels->execute();
        $levels = $stmtLevels->fetchAll();

        $baseLevelLabel = !empty($levels)
            ? sprintf('%s min %s Poin • Permanen', (string) $levels[0]['name'], number_format((int) $levels[0]['min_total_points'], 0, ',', '.'))
            : 'Belum ada level aktif';

        $stmtBadges = $this->pdo->prepare(
            'SELECT COUNT(*) AS `total` FROM `badges` WHERE `is_active` = 1'
        );
        $stmtBadges->execute();
        $activeBadgesCount = (int) (($stmtBadges->fetch()['total'] ?? 0));

        $stmtEventCats = $this->pdo->prepare(
            'SELECT `name` FROM `event_categories` WHERE `is_active` = 1 ORDER BY `id` ASC'
        );
        $stmtEventCats->execute();
        $eventCats = $stmtEventCats->fetchAll();
        $eventCatNames = array_map(static fn (array $r): string => (string) $r['name'], $eventCats);
        $eventCatPreview = !empty($eventCatNames)
            ? implode(', ', array_slice($eventCatNames, 0, 3)) . (count($eventCatNames) > 3 ? ', dll.' : '')
            : 'Belum ada kategori kegiatan aktif';

        $stmtRewardCats = $this->pdo->prepare(
            'SELECT `name` FROM `reward_categories` WHERE `is_active` = 1 ORDER BY `id` ASC'
        );
        $stmtRewardCats->execute();
        $rewardCats = $stmtRewardCats->fetchAll();
        $rewardCatNames = array_map(static fn (array $r): string => (string) $r['name'], $rewardCats);
        $rewardCatPreview = !empty($rewardCatNames)
            ? implode(', ', array_slice($rewardCatNames, 0, 3)) . (count($rewardCatNames) > 3 ? ', dll.' : '')
            : 'Belum ada kategori reward aktif';

        return [
            'active_levels_count'            => count($levels),
            'base_level_label'               => $baseLevelLabel,
            'active_badges_count'            => $activeBadgesCount,
            'active_event_categories_count'  => count($eventCatNames),
            'event_categories_preview'       => $eventCatPreview,
            'active_reward_categories_count' => count($rewardCatNames),
            'reward_categories_preview'      => $rewardCatPreview,
        ];
    }

    // Bikin inisial 1-2 huruf dari nama atau email admin buat avatar
    private function buildInitials(string $label): string
    {
        $clean = trim($label);
        if ($clean === '') {
            return 'AD';
        }

        $parts    = preg_split('/[\s@._-]+/', $clean) ?: [];
        $initials = '';
        foreach ($parts as $part) {
            if ($part !== '') {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1));
                if (mb_strlen($initials) >= 2) {
                    break;
                }
            }
        }

        return $initials !== '' ? $initials : 'AD';
    }
}
