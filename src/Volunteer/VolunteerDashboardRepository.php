<?php

declare(strict_types=1);

// Repository buat ngambil data dasbor Volunteer: profil, progres level, misi aktif, badge, voucher, dan mutasi poin.

class VolunteerDashboardRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Ambil ringkasan data volunteer: profil, saldo poin, total poin masuk, dan progres level saat ini
    public function getVolunteerOverview(int $userId): array
    {
        $stmtUser = $this->pdo->prepare(
            'SELECT
                `u`.`id`,
                `u`.`email`,
                `u`.`account_type`,
                `u`.`email_verified_at`,
                `u`.`points_balance`,
                `u`.`level_id`,
                `up`.`full_name`,
                `up`.`profile_photo`,
                `l`.`name` AS `level_name`,
                `l`.`min_total_points` AS `level_min_points`
             FROM `users` AS `u`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
             INNER JOIN `levels` AS `l` ON `l`.`id` = `u`.`level_id`
             WHERE `u`.`id` = :user_id
             LIMIT 1'
        );
        $stmtUser->execute(['user_id' => $userId]);
        $userRow = $stmtUser->fetch();

        if ($userRow === false) {
            throw new RuntimeException('Data akun volunteer tidak ditemukan.');
        }

        // Hitung total poin yang pernah didapat (Earn) buat menentukan progres level
        $stmtEarned = $this->pdo->prepare(
            "SELECT COALESCE(SUM(`amount`), 0) AS `total_earned`
             FROM `points_transactions`
             WHERE `user_id` = :user_id AND `type` = 'Earn'"
        );
        $stmtEarned->execute(['user_id' => $userId]);
        $totalEarned = (int) (($stmtEarned->fetch()['total_earned'] ?? 0));

        // Ambil semua level aktif secara urut dari poin terkecil ke terbesar
        $stmtLevels = $this->pdo->prepare(
            'SELECT `id`, `name`, `description`, `min_total_points`
             FROM `levels`
             WHERE `is_active` = 1
             ORDER BY `min_total_points` ASC, `id` ASC'
        );
        $stmtLevels->execute();
        $levels = $stmtLevels->fetchAll();

        $currentLevelId    = (int) $userRow['level_id'];
        $currentLevelIndex = 0;
        foreach ($levels as $idx => $lvl) {
            if ((int) $lvl['id'] === $currentLevelId) {
                $currentLevelIndex = $idx;
                break;
            }
        }

        $currentLevel = $levels[$currentLevelIndex] ?? [
            'id'               => $currentLevelId,
            'name'             => (string) ($userRow['level_name'] ?? 'Tunas Hijau'),
            'min_total_points' => (int) ($userRow['level_min_points'] ?? 0),
        ];
        $nextLevel = $levels[$currentLevelIndex + 1] ?? null;

        // Hitung persentase progres ke level berikutnya (jaga biar nggak error pembagian nol)
        if ($nextLevel !== null) {
            $currentMin   = (int) $currentLevel['min_total_points'];
            $nextMin      = (int) $nextLevel['min_total_points'];
            $span         = $nextMin - $currentMin;
            $progressPct  = $span > 0
                ? (int) min(100, max(0, round((($totalEarned - $currentMin) / $span) * 100)))
                : 100;
            $pointsNeeded = max(0, $nextMin - $totalEarned);
        } else {
            $progressPct  = 100;
            $pointsNeeded = 0;
        }

        // Hitung statistik singkat: misi selesai, badge terbuka, bukti ditolak, dan voucher yang masih aktif
        $stmtStats = $this->pdo->prepare(
            "SELECT
                (SELECT COUNT(*) FROM `event_registrations` WHERE `user_id` = :u1 AND `status` = 'Completed') AS `completed_missions`,
                (SELECT COUNT(*) FROM `user_badges` WHERE `user_id` = :u2) AS `unlocked_badges`,
                (SELECT COUNT(*)
                 FROM `event_attendance_submissions` AS `eas`
                 INNER JOIN `event_registrations` AS `er` ON `er`.`id` = `eas`.`registration_id`
                 WHERE `er`.`user_id` = :u3
                   AND `eas`.`status` = 'Rejected'
                   AND `er`.`status` = 'Registered'
                   AND `eas`.`id` = (
                       SELECT MAX(`eas2`.`id`)
                       FROM `event_attendance_submissions` AS `eas2`
                       WHERE `eas2`.`registration_id` = `er`.`id`
                   )) AS `rejected_submissions`,
                (SELECT COUNT(*)
                 FROM `reward_redemption_items` AS `rri`
                 INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
                 WHERE `rr`.`user_id` = :u4 AND `rri`.`status` = 'Available') AS `available_vouchers`"
        );
        $stmtStats->execute([
            'u1' => $userId,
            'u2' => $userId,
            'u3' => $userId,
            'u4' => $userId,
        ]);
        $statsRow = $stmtStats->fetch() ?: [];

        $fullName    = trim((string) ($userRow['full_name'] ?? ''));
        $email       = (string) ($userRow['email'] ?? '');
        $displayName = $fullName !== '' ? $fullName : $email;
        $firstName   = $fullName !== '' ? (explode(' ', $fullName)[0] ?: $fullName) : (explode('@', $email)[0] ?: 'Volunteer');

        return [
            'id'                     => (int) $userRow['id'],
            'email'                  => $email,
            'full_name'              => $fullName,
            'display_name'           => $displayName,
            'first_name'             => $firstName,
            'initials'               => $this->buildInitials($displayName),
            'profile_photo'          => $userRow['profile_photo'],
            'account_type'           => (string) ($userRow['account_type'] ?? 'personal'),
            'is_email_verified'      => $userRow['email_verified_at'] !== null,
            'is_profile_complete'    => $fullName !== '',
            'points_balance'         => (int) ($userRow['points_balance'] ?? 0),
            'total_earned_points'    => $totalEarned,
            'current_level_number'   => $currentLevelIndex + 1,
            'current_level_id'       => (int) $currentLevel['id'],
            'current_level_name'     => (string) $currentLevel['name'],
            'next_level_number'      => $nextLevel !== null ? ($currentLevelIndex + 2) : null,
            'next_level_name'        => $nextLevel !== null ? (string) $nextLevel['name'] : null,
            'next_level_min_points'  => $nextLevel !== null ? (int) $nextLevel['min_total_points'] : null,
            'level_progress_pct'     => $progressPct,
            'points_to_next_level'   => $pointsNeeded,
            'levels'                 => $levels,
            'completed_missions'     => (int) ($statsRow['completed_missions'] ?? 0),
            'unlocked_badges'        => (int) ($statsRow['unlocked_badges'] ?? 0),
            'rejected_submissions'   => (int) ($statsRow['rejected_submissions'] ?? 0),
            'available_vouchers'     => (int) ($statsRow['available_vouchers'] ?? 0),
        ];
    }

    // Ambil daftar kegiatan yang diikuti volunteer beserta status bukti kehadirannya yang terbaru
    public function getActiveMissions(int $userId, int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                `er`.`id` AS `registration_id`,
                `er`.`status` AS `registration_status`,
                `e`.`id` AS `event_id`,
                `e`.`title`,
                `e`.`points`,
                `e`.`start_at`,
                `e`.`timezone`,
                (
                    SELECT GROUP_CONCAT(`ec`.`name` ORDER BY `ec`.`name` SEPARATOR ', ')
                    FROM `event_category` AS `ec_rel`
                    INNER JOIN `event_categories` AS `ec` ON `ec`.`id` = `ec_rel`.`category_id`
                    WHERE `ec_rel`.`event_id` = `e`.`id`
                ) AS `category_names`,
                `eas`.`attempt_number`,
                `eas`.`status` AS `submission_status`,
                `eas`.`rejection_reason`
             FROM `event_registrations` AS `er`
             INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
             LEFT JOIN `event_attendance_submissions` AS `eas`
                 ON `eas`.`id` = (
                     SELECT MAX(`eas2`.`id`)
                     FROM `event_attendance_submissions` AS `eas2`
                     WHERE `eas2`.`registration_id` = `er`.`id`
                 )
             WHERE `er`.`user_id` = :user_id
               AND `er`.`status` IN ('Registered', 'Completed')
             ORDER BY
                CASE
                    WHEN `eas`.`status` = 'Rejected' THEN 0
                    WHEN `eas`.`status` = 'Pending' THEN 1
                    WHEN `er`.`status` = 'Registered' THEN 2
                    ELSE 3
                END ASC,
                `e`.`start_at` DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Ambil daftar badge yang sudah didapat dan target badge berikutnya yang masih terkunci
    public function getBadgeShowcase(int $userId, int $completedMissions, int $totalEarnedPoints): array
    {
        $stmtUnlocked = $this->pdo->prepare(
            'SELECT
                `b`.`id`,
                `b`.`name`,
                `b`.`description`,
                `bc`.`name` AS `category_name`,
                `ub`.`awarded_at`
             FROM `user_badges` AS `ub`
             INNER JOIN `badges` AS `b` ON `b`.`id` = `ub`.`badge_id`
             INNER JOIN `badge_categories` AS `bc` ON `bc`.`id` = `b`.`category_id`
             WHERE `ub`.`user_id` = :user_id
             ORDER BY `ub`.`awarded_at` DESC
             LIMIT 4'
        );
        $stmtUnlocked->execute(['user_id' => $userId]);
        $unlocked = $stmtUnlocked->fetchAll();

        $stmtLocked = $this->pdo->prepare(
            'SELECT
                `b`.`id`,
                `b`.`name`,
                `crit`.`criteria_type`,
                `crit`.`threshold`,
                `crit`.`event_category_id`
             FROM `badges` AS `b`
             INNER JOIN `badge_criteria` AS `crit` ON `crit`.`badge_id` = `b`.`id`
             LEFT JOIN `user_badges` AS `ub`
                 ON `ub`.`badge_id` = `b`.`id` AND `ub`.`user_id` = :user_id
             WHERE `b`.`is_active` = 1
               AND `ub`.`id` IS NULL
             GROUP BY `b`.`id`, `b`.`name`, `crit`.`criteria_type`, `crit`.`threshold`, `crit`.`event_category_id`
             ORDER BY `b`.`id` ASC
             LIMIT 2'
        );
        $stmtLocked->execute(['user_id' => $userId]);
        $lockedRows = $stmtLocked->fetchAll();

        // Hitung misi selesai per kategori hanya kalau ada target badge yang pakai kriteria kategori
        $stmtCatDone = $this->pdo->prepare(
            "SELECT COUNT(DISTINCT `er`.`id`) AS `total`
             FROM `event_registrations` AS `er`
             INNER JOIN `event_category_event` AS `ece` ON `ece`.`event_id` = `er`.`event_id`
             WHERE `er`.`user_id` = :user_id
               AND `er`.`status` = 'Completed'
               AND `ece`.`event_category_id` = :cat_id"
        );

        $lockedTargets = [];
        foreach ($lockedRows as $row) {
            $threshold = max(1, (int) ($row['threshold'] ?? 1));
            $type      = (string) ($row['criteria_type'] ?? 'completed_events');

            if ($type === 'total_earned_points') {
                $current = $totalEarnedPoints;
            } elseif ($type === 'completed_events_in_category' && !empty($row['event_category_id'])) {
                $stmtCatDone->execute([
                    'user_id' => $userId,
                    'cat_id'  => (int) $row['event_category_id'],
                ]);
                $current = (int) (($stmtCatDone->fetch()['total'] ?? 0));
            } else {
                $current = $completedMissions;
            }

            $pct = (int) min(100, max(0, round(($current / $threshold) * 100)));

            $lockedTargets[] = [
                'name'          => (string) ($row['name'] ?? '-'),
                'criteria_type' => $type,
                'current'       => min($current, $threshold),
                'threshold'     => $threshold,
                'progress_pct'  => $pct,
            ];
        }

        return [
            'unlocked'       => $unlocked,
            'locked_targets' => $lockedTargets,
        ];
    }

    // Ambil daftar voucher reward milik volunteer yang masih bisa dipakai (Available)
    public function getAvailableVouchers(int $userId, int $limit = 4): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                `rri`.`id`,
                `rri`.`code`,
                `rri`.`expires_at`,
                `rri`.`status`,
                `rr`.`reward_name_snapshot`,
                `rr`.`reward_type_snapshot`,
                `rr`.`fulfillment_method_snapshot`
             FROM `reward_redemption_items` AS `rri`
             INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
             WHERE `rr`.`user_id` = :user_id
               AND `rri`.`status` = 'Available'
             ORDER BY `rri`.`expires_at` ASC, `rri`.`id` DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Ambil riwayat keluar-masuk poin terbaru milik volunteer
    public function getRecentPointsTransactions(int $userId, int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `id`, `type`, `amount`, `balance_before`, `balance_after`, `description`, `created_at`
             FROM `points_transactions`
             WHERE `user_id` = :user_id
             ORDER BY `created_at` DESC, `id` DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    private function buildInitials(string $label): string
    {
        $clean = trim($label);
        if ($clean === '') {
            return 'VL';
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

        return $initials !== '' ? $initials : 'VL';
    }
}
