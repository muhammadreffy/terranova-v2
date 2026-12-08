<?php

declare(strict_types=1);

// Service buat ngurus otomatisasi poin Earn, naik level, dan pembukaan badge saat bukti hadir disetujui.

class GamificationService
{
    private const MAX_POINTS_LIMIT = 9223372036854775807;

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Berikan poin Earn dari penyelesaian event, lalu evaluasi kenaikan level & badge.
     * Wajib dipanggil di dalam transaksi PDO yang sudah aktif.
     */
    public function awardEventCompletion(
        int $userId,
        int $registrationId,
        int $eventPoints,
        string $eventTitle
    ): array {
        if ($eventPoints <= 0 || $eventPoints > self::MAX_POINTS_LIMIT) {
            throw new RuntimeException('Nilai poin kegiatan tidak valid untuk dicatat.');
        }

        // Pastikan pendaftaran memang sudah berstatus Completed sebelum catat Earn
        $stmtReg = $this->pdo->prepare(
            'SELECT `id`, `user_id`, `status` FROM `event_registrations` WHERE `id` = :id LIMIT 1 FOR UPDATE'
        );
        $stmtReg->execute(['id' => $registrationId]);
        $regRow = $stmtReg->fetch();

        if ($regRow === false || (int) $regRow['user_id'] !== $userId || (string) $regRow['status'] !== 'Completed') {
            throw new RuntimeException('Status pendaftaran belum Completed sehingga poin Earn tidak dapat diberikan.');
        }

        // Pastikan satu registrasi belum pernah punya transaksi Earn sebelumnya
        $stmtCheckEarn = $this->pdo->prepare(
            'SELECT `id` FROM `points_transactions` WHERE `event_registration_id` = :reg_id LIMIT 1'
        );
        $stmtCheckEarn->execute(['reg_id' => $registrationId]);
        if ($stmtCheckEarn->fetch() !== false) {
            throw new RuntimeException('Transaksi poin Earn untuk pendaftaran ini sudah pernah dicatat.');
        }

        // Kunci baris user supaya saldo poin dan level nggak bentrok kalau ada proses bersamaan
        $stmtUser = $this->pdo->prepare(
            'SELECT `u`.`id`, `u`.`points_balance`, `u`.`level_id`, `l`.`min_total_points` AS `current_level_min`
             FROM `users` AS `u`
             INNER JOIN `levels` AS `l` ON `l`.`id` = `u`.`level_id`
             WHERE `u`.`id` = :user_id
             LIMIT 1
             FOR UPDATE'
        );
        $stmtUser->execute(['user_id' => $userId]);
        $userRow = $stmtUser->fetch();

        if ($userRow === false) {
            throw new RuntimeException('Data pengguna penerima poin tidak ditemukan.');
        }

        $balanceBefore = (int) $userRow['points_balance'];
        if ($balanceBefore > self::MAX_POINTS_LIMIT - $eventPoints) {
            throw new RuntimeException('Saldo poin pengguna melebihi batas operasional sistem.');
        }
        $balanceAfter = $balanceBefore + $eventPoints;

        $cleanTitle  = trim($eventTitle) !== '' ? trim($eventTitle) : 'Kegiatan Lingkungan';
        $description = mb_substr('Menyelesaikan kegiatan: ' . $cleanTitle, 0, 255);

        $stmtInsertPt = $this->pdo->prepare(
            "INSERT INTO `points_transactions` (
                `user_id`, `type`, `amount`, `balance_before`, `balance_after`,
                `description`, `adjusted_by`, `event_registration_id`,
                `reward_redemption_id`, `reward_redemption_item_id`
             ) VALUES (
                :user_id, 'Earn', :amount, :balance_before, :balance_after,
                :description, NULL, :event_registration_id, NULL, NULL
             )"
        );
        $stmtInsertPt->execute([
            'user_id'               => $userId,
            'amount'                => $eventPoints,
            'balance_before'        => $balanceBefore,
            'balance_after'         => $balanceAfter,
            'description'           => $description,
            'event_registration_id' => $registrationId,
        ]);
        $transactionId = (int) $this->pdo->lastInsertId();

        // Update saldo poin terkini di tabel users
        $stmtUpdateBalance = $this->pdo->prepare(
            'UPDATE `users` SET `points_balance` = :balance_after WHERE `id` = :user_id'
        );
        $stmtUpdateBalance->execute([
            'balance_after' => $balanceAfter,
            'user_id'       => $userId,
        ]);

        // Hitung ulang lifetime earned points khusus dari transaksi Earn
        $stmtLifetime = $this->pdo->prepare(
            "SELECT COALESCE(SUM(`amount`), 0) AS `total_earned`
             FROM `points_transactions`
             WHERE `user_id` = :user_id AND `type` = 'Earn'"
        );
        $stmtLifetime->execute(['user_id' => $userId]);
        $lifetimeEarned = (int) (($stmtLifetime->fetch()['total_earned'] ?? 0));

        $newLevelName  = $this->evaluateLevels($userId, (int) $userRow['level_id'], (int) $userRow['current_level_min'], $lifetimeEarned, $transactionId);
        $awardedBadges = $this->evaluateBadges($userId, $lifetimeEarned);

        return [
            'points_awarded'  => $eventPoints,
            'balance_after'   => $balanceAfter,
            'lifetime_earned' => $lifetimeEarned,
            'leveled_up_to'   => $newLevelName,
            'awarded_badges'  => $awardedBadges,
        ];
    }

    /**
     * Evaluasi ulang level dan badge user (dipakai saat Earn atau setelah Adjustment positif oleh Admin).
     */
    public function evaluateUserProgression(int $userId, ?int $sourceTransactionId = null): array
    {
        $stmtUser = $this->pdo->prepare(
            'SELECT `u`.`level_id`, `l`.`min_total_points` AS `current_level_min`
             FROM `users` AS `u`
             INNER JOIN `levels` AS `l` ON `l`.`id` = `u`.`level_id`
             WHERE `u`.`id` = :user_id
             LIMIT 1'
        );
        $stmtUser->execute(['user_id' => $userId]);
        $userRow = $stmtUser->fetch();

        if ($userRow === false) {
            return ['leveled_up_to' => null, 'awarded_badges' => []];
        }

        $stmtLifetime = $this->pdo->prepare(
            "SELECT COALESCE(SUM(`amount`), 0) AS `total_earned`
             FROM `points_transactions`
             WHERE `user_id` = :user_id AND `type` = 'Earn'"
        );
        $stmtLifetime->execute(['user_id' => $userId]);
        $lifetimeEarned = (int) (($stmtLifetime->fetch()['total_earned'] ?? 0));

        // Kalau bukan dari perolehan poin kegiatan (mis. penyesuaian Admin), cukup cek badge saja karena naik level butuh poin kegiatan
        $newLevelName = $sourceTransactionId !== null
            ? $this->evaluateLevels($userId, (int) $userRow['level_id'], (int) $userRow['current_level_min'], $lifetimeEarned, $sourceTransactionId)
            : null;
        $awardedBadges = $this->evaluateBadges($userId, $lifetimeEarned);

        return [
            'leveled_up_to'  => $newLevelName,
            'awarded_badges' => $awardedBadges,
        ];
    }

    // Evaluasi kenaikan level berdasarkan total Earn dan catat seluruh level aktif yang dilewati ke histori
    private function evaluateLevels(
        int $userId,
        int $currentLevelId,
        int $currentLevelMinPoints,
        int $lifetimeEarned,
        int $sourceTransactionId
    ): ?string {
        $stmtLevels = $this->pdo->prepare(
            'SELECT `id`, `name`, `min_total_points`
             FROM `levels`
             WHERE `is_active` = 1
               AND `min_total_points` <= :lifetime_earned
             ORDER BY `min_total_points` ASC, `id` ASC'
        );
        $stmtLevels->execute(['lifetime_earned' => $lifetimeEarned]);
        $eligibleLevels = $stmtLevels->fetchAll();

        if (empty($eligibleLevels)) {
            return null;
        }

        // Catat semua level aktif yang memenuhi syarat (kalau belum ada di user_level_histories)
        $stmtInsertHist = $this->pdo->prepare(
            'INSERT IGNORE INTO `user_level_histories` (`user_id`, `level_id`, `source_points_transaction_id`)
             VALUES (:user_id, :level_id, :source_pt_id)'
        );
        foreach ($eligibleLevels as $lvl) {
            $stmtInsertHist->execute([
                'user_id'      => $userId,
                'level_id'     => (int) $lvl['id'],
                'source_pt_id' => $sourceTransactionId,
            ]);
        }

        $highestLevel = $eligibleLevels[count($eligibleLevels) - 1];
        $highestId    = (int) $highestLevel['id'];
        $highestMin   = (int) $highestLevel['min_total_points'];

        // Level user tidak boleh turun: hanya update kalau threshold level baru lebih tinggi dari level saat ini
        if ($highestId !== $currentLevelId && $highestMin > $currentLevelMinPoints) {
            $stmtUpdateUserLevel = $this->pdo->prepare(
                'UPDATE `users` SET `level_id` = :level_id WHERE `id` = :user_id'
            );
            $stmtUpdateUserLevel->execute([
                'level_id' => $highestId,
                'user_id'  => $userId,
            ]);

            return (string) $highestLevel['name'];
        }

        return null;
    }

    // Evaluasi seluruh badge aktif yang belum dimiliki user sesuai logika AND / OR
    private function evaluateBadges(int $userId, int $lifetimeEarned): array
    {
        $stmtBadges = $this->pdo->prepare(
            'SELECT `b`.`id`, `b`.`name`, `b`.`criteria_logic`
             FROM `badges` AS `b`
             LEFT JOIN `user_badges` AS `ub`
                 ON `ub`.`badge_id` = `b`.`id` AND `ub`.`user_id` = :user_id
             WHERE `b`.`is_active` = 1
               AND `ub`.`id` IS NULL
             ORDER BY `b`.`id` ASC'
        );
        $stmtBadges->execute(['user_id' => $userId]);
        $candidateBadges = $stmtBadges->fetchAll();

        if (empty($candidateBadges)) {
            return [];
        }

        // Hitung metrik user sekali aja buat dipakai mengecek semua kriteria badge
        $stmtCompletedCount = $this->pdo->prepare(
            "SELECT COUNT(*) AS `total`
             FROM `event_registrations`
             WHERE `user_id` = :user_id AND `status` = 'Completed'"
        );
        $stmtCompletedCount->execute(['user_id' => $userId]);
        $completedEvents = (int) (($stmtCompletedCount->fetch()['total'] ?? 0));

        $stmtCatCounts = $this->pdo->prepare(
            "SELECT `ec`.`category_id`, COUNT(DISTINCT `er`.`id`) AS `total`
             FROM `event_registrations` AS `er`
             INNER JOIN `event_category` AS `ec` ON `ec`.`event_id` = `er`.`event_id`
             WHERE `er`.`user_id` = :user_id AND `er`.`status` = 'Completed'
             GROUP BY `ec`.`category_id`"
        );
        $stmtCatCounts->execute(['user_id' => $userId]);
        $categoryCompletedMap = [];
        foreach ($stmtCatCounts->fetchAll() as $row) {
            $categoryCompletedMap[(int) $row['category_id']] = (int) $row['total'];
        }

        $stmtCriteria = $this->pdo->prepare(
            'SELECT `criteria_type`, `threshold`, `event_category_id`
             FROM `badge_criteria`
             WHERE `badge_id` = :badge_id'
        );

        $stmtInsertBadge = $this->pdo->prepare(
            'INSERT IGNORE INTO `user_badges` (`user_id`, `badge_id`) VALUES (:user_id, :badge_id)'
        );

        $awarded = [];
        foreach ($candidateBadges as $badge) {
            $badgeId = (int) $badge['id'];
            $logic   = strtoupper((string) ($badge['criteria_logic'] ?? 'AND'));

            $stmtCriteria->execute(['badge_id' => $badgeId]);
            $criteriaList = $stmtCriteria->fetchAll();

            // Badge aktif wajib punya minimal satu kriteria sebelum bisa diberikan
            if (empty($criteriaList)) {
                continue;
            }

            // Kalau logikanya OR mulai dari false (cukup 1 kriteria lolos), kalau AND mulai dari true (semua harus lolos)
            $isEarned = $logic !== 'OR';

            foreach ($criteriaList as $crit) {
                $type      = (string) $crit['criteria_type'];
                $threshold = (int) $crit['threshold'];
                $catId     = $crit['event_category_id'] !== null ? (int) $crit['event_category_id'] : 0;

                $currentValue = match ($type) {
                    'completed_events'             => $completedEvents,
                    'total_earned_points'          => $lifetimeEarned,
                    'completed_events_in_category' => $categoryCompletedMap[$catId] ?? 0,
                    default                        => 0,
                };

                $met = $currentValue >= $threshold;

                if ($logic === 'OR') {
                    if ($met) {
                        $isEarned = true;
                        break;
                    }
                } elseif (!$met) {
                    $isEarned = false;
                    break;
                }
            }

            if ($isEarned) {
                $stmtInsertBadge->execute([
                    'user_id'  => $userId,
                    'badge_id' => $badgeId,
                ]);
                if ($stmtInsertBadge->rowCount() > 0) {
                    $awarded[] = (string) $badge['name'];
                }
            }
        }

        return $awarded;
    }
}
