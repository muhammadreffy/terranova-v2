<?php

declare(strict_types=1);

// Repository buat ngurus Ledger & Adjustment Poin, Master Level, Kategori Badge, Badge, dan Kriteria Badge.

class GamificationRepository
{
    public const VALID_TRANSACTION_TYPES = [
        'Earn',
        'Redeem',
        'Refund',
        'Adjustment',
    ];

    public const VALID_CRITERIA_TYPES = [
        'completed_events',
        'total_earned_points',
        'completed_events_in_category',
    ];

    private const MAX_POINTS_LIMIT = 9223372036854775807;

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // =========================================================================
    // MODUL 7: LEDGER & ADJUSTMENT POIN
    // =========================================================================

    // Ambil daftar mutasi poin global untuk halaman Admin (dukung filter tipe & cari nama/email)
    public function getGlobalPointsTransactions(?string $typeFilter = null, string $search = '', int $limit = 100): array
    {
        $sql = "SELECT
                    `pt`.`id`,
                    `pt`.`user_id`,
                    `pt`.`type`,
                    `pt`.`amount`,
                    `pt`.`balance_before`,
                    `pt`.`balance_after`,
                    `pt`.`description`,
                    `pt`.`created_at`,
                    `u`.`email` AS `user_email`,
                    COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `user_name`,
                    COALESCE(NULLIF(TRIM(`aup`.`full_name`), ''), `au`.`email`) AS `adjusted_by_name`
                FROM `points_transactions` AS `pt`
                INNER JOIN `users` AS `u` ON `u`.`id` = `pt`.`user_id`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
                LEFT JOIN `users` AS `au` ON `au`.`id` = `pt`.`adjusted_by`
                LEFT JOIN `user_profiles` AS `aup` ON `aup`.`user_id` = `au`.`id`
                WHERE 1=1";

        $params = [];
        if ($typeFilter !== null && in_array($typeFilter, self::VALID_TRANSACTION_TYPES, true)) {
            $sql .= ' AND `pt`.`type` = :type';
            $params['type'] = $typeFilter;
        }

        $cleanSearch = trim($search);
        if ($cleanSearch !== '') {
            $sql .= ' AND (`u`.`email` LIKE :q1 OR `up`.`full_name` LIKE :q2 OR `pt`.`description` LIKE :q3)';
            $like = '%' . $cleanSearch . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }

        $sql .= ' ORDER BY `pt`.`id` DESC LIMIT ' . max(1, min(300, $limit));

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Ambil daftar akun Volunteer (role User) buat dropdown form Adjustment Admin
    public function getVolunteerAccountsForAdjustment(): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                `u`.`id`,
                `u`.`email`,
                `u`.`points_balance`,
                COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `display_name`
             FROM `users` AS `u`
             INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
             WHERE `r`.`name` = 'User'
               AND `u`.`account_type` = 'personal'
             ORDER BY `display_name` ASC"
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Proses penyesuaian poin manual (Adjustment) oleh Admin secara atomik (FOR UPDATE)
    public function adjustUserPoints(int $adminUserId, int $targetUserId, int $amount, string $reason): array
    {
        if ($amount === 0) {
            throw new RuntimeException('Nilai penyesuaian poin tidak boleh nol.');
        }

        $cleanReason = trim($reason);
        if ($cleanReason === '' || mb_strlen($cleanReason) < 5) {
            throw new RuntimeException('Alasan penyesuaian poin wajib diisi (minimal 5 karakter).');
        }
        $cleanReason = mb_substr($cleanReason, 0, 255);

        try {
            $this->pdo->beginTransaction();

            // Kunci baris akun user dengan FOR UPDATE biar saldo nggak bentrok kalau ada 2 transaksi barengan
            $stmtUser = $this->pdo->prepare(
                'SELECT `u`.`id`, `u`.`points_balance`, `r`.`name` AS `role_name`
                 FROM `users` AS `u`
                 INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
                 WHERE `u`.`id` = :user_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtUser->execute(['user_id' => $targetUserId]);
            $user = $stmtUser->fetch();

            if ($user === false) {
                throw new RuntimeException('Akun pengguna penerima penyesuaian tidak ditemukan.');
            }
            if ((string) $user['role_name'] !== 'User') {
                throw new RuntimeException('Penyesuaian poin hanya dapat dilakukan untuk akun Volunteer.');
            }

            $balanceBefore = (int) $user['points_balance'];
            // Cek batas maksimal sebelum dijumlahkan biar aman dari integer overflow
            if ($amount > 0 && $balanceBefore > (self::MAX_POINTS_LIMIT - $amount)) {
                throw new RuntimeException('Saldo poin akhir melebihi batas operasional sistem.');
            }

            $balanceAfter = $balanceBefore + $amount;

            if ($balanceAfter < 0) {
                throw new RuntimeException('Penyesuaian ditolak: saldo poin akhir tidak boleh bernilai negatif (saldo saat ini: ' . number_format($balanceBefore, 0, ',', '.') . ').');
            }

            $stmtInsert = $this->pdo->prepare(
                "INSERT INTO `points_transactions` (
                    `user_id`, `type`, `amount`, `balance_before`, `balance_after`,
                    `description`, `adjusted_by`, `event_registration_id`,
                    `reward_redemption_id`, `reward_redemption_item_id`
                 ) VALUES (
                    :user_id, 'Adjustment', :amount, :balance_before, :balance_after,
                    :description, :adjusted_by, NULL, NULL, NULL
                 )"
            );
            $stmtInsert->execute([
                'user_id'        => $targetUserId,
                'amount'         => $amount,
                'balance_before' => $balanceBefore,
                'balance_after'  => $balanceAfter,
                'description'    => $cleanReason,
                'adjusted_by'    => $adminUserId,
            ]);

            $stmtUpdate = $this->pdo->prepare(
                'UPDATE `users` SET `points_balance` = :balance_after WHERE `id` = :user_id'
            );
            $stmtUpdate->execute([
                'balance_after' => $balanceAfter,
                'user_id'       => $targetUserId,
            ]);

            $progression = ['leveled_up_to' => null, 'awarded_badges' => []];
            if ($amount > 0) {
                $service     = new GamificationService($this->pdo);
                $progression = $service->evaluateUserProgression($targetUserId, null);
            }

            $this->pdo->commit();

            return [
                'balance_before' => $balanceBefore,
                'balance_after'  => $balanceAfter,
                'progression'    => $progression,
            ];
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Ringkasan poin milik Volunteer untuk halaman Riwayat Poin
    public function getVolunteerPointsSummary(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                COALESCE(SUM(CASE WHEN `type` = 'Earn' THEN `amount` ELSE 0 END), 0) AS `total_earn`,
                COALESCE(SUM(CASE WHEN `type` = 'Refund' THEN `amount` ELSE 0 END), 0) AS `total_refund`,
                COALESCE(SUM(CASE WHEN `type` = 'Redeem' THEN ABS(`amount`) ELSE 0 END), 0) AS `total_redeem`,
                COALESCE(SUM(CASE WHEN `type` = 'Adjustment' THEN `amount` ELSE 0 END), 0) AS `total_adjustment`
             FROM `points_transactions`
             WHERE `user_id` = :user_id"
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch() ?: [];

        return [
            'total_earn'       => (int) ($row['total_earn'] ?? 0),
            'total_refund'     => (int) ($row['total_refund'] ?? 0),
            'total_redeem'     => (int) ($row['total_redeem'] ?? 0),
            'total_adjustment' => (int) ($row['total_adjustment'] ?? 0),
        ];
    }

    // Ambil histori mutasi poin lengkap milik Volunteer
    public function getVolunteerPointsHistory(int $userId, ?string $typeFilter = null): array
    {
        $sql = 'SELECT `id`, `type`, `amount`, `balance_before`, `balance_after`, `description`, `created_at`
                FROM `points_transactions`
                WHERE `user_id` = :user_id';

        $params = ['user_id' => $userId];
        if ($typeFilter !== null && in_array($typeFilter, self::VALID_TRANSACTION_TYPES, true)) {
            $sql .= ' AND `type` = :type';
            $params['type'] = $typeFilter;
        }

        $sql .= ' ORDER BY `id` DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // --- Bagian Master Level & Riwayat Kenaikan Level ---

    public function getAllLevelsWithUserCount(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                `l`.*,
                COUNT(`u`.`id`) AS `users_count`,
                (SELECT COUNT(*) FROM `user_level_histories` AS `ulh` WHERE `ulh`.`level_id` = `l`.`id`) AS `histories_count`
             FROM `levels` AS `l`
             LEFT JOIN `users` AS `u` ON `u`.`level_id` = `l`.`id`
             GROUP BY `l`.`id`
             ORDER BY `l`.`min_total_points` ASC, `l`.`id` ASC'
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findLevelById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `levels` WHERE `id` = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    public function createLevel(string $name, ?string $description, string $image, int $minPoints, bool $isActive): int
    {
        $this->assertUniqueLevelAttributes($name, $minPoints, $isActive, null);

        $stmt = $this->pdo->prepare(
            'INSERT INTO `levels` (`name`, `description`, `image`, `min_total_points`, `is_active`)
             VALUES (:name, :description, :image, :min_total_points, :is_active)'
        );
        $stmt->execute([
            'name'             => $name,
            'description'      => $description,
            'image'            => $image,
            'min_total_points' => $minPoints,
            'is_active'        => $isActive ? 1 : 0,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updateLevel(int $id, string $name, ?string $description, string $image, int $minPoints, bool $isActive): void
    {
        $existing = $this->findLevelById($id);
        if ($existing === null) {
            throw new RuntimeException('Data level tidak ditemukan.');
        }

        // Level 1 (batas 0 poin) wajib selalu aktif dan nilainya nggak boleh diubah dari 0
        if ((int) $existing['min_total_points'] === 0) {
            if ($minPoints !== 0) {
                throw new RuntimeException('Minimum poin untuk Level 1 wajib tetap 0.');
            }
            if (!$isActive) {
                throw new RuntimeException('Level 1 (level awal) tidak boleh dinonaktifkan.');
            }
        }

        $this->assertUniqueLevelAttributes($name, $minPoints, $isActive, $id);

        $stmt = $this->pdo->prepare(
            'UPDATE `levels`
             SET `name` = :name, `description` = :description, `image` = :image,
                 `min_total_points` = :min_total_points, `is_active` = :is_active
             WHERE `id` = :id'
        );
        $stmt->execute([
            'name'             => $name,
            'description'      => $description,
            'image'            => $image,
            'min_total_points' => $minPoints,
            'is_active'        => $isActive ? 1 : 0,
            'id'               => $id,
        ]);
    }

    public function deleteLevelIfUnused(int $id): ?string
    {
        $existing = $this->findLevelById($id);
        if ($existing === null) {
            throw new RuntimeException('Data level tidak ditemukan.');
        }
        if ((int) $existing['min_total_points'] === 0) {
            throw new RuntimeException('Level 1 (level awal sistem) tidak dapat dihapus.');
        }

        $stmtCheck = $this->pdo->prepare(
            'SELECT
                (SELECT COUNT(*) FROM `users` WHERE `level_id` = :u_lvl) AS `u_cnt`,
                (SELECT COUNT(*) FROM `user_level_histories` WHERE `level_id` = :h_lvl) AS `h_cnt`,
                (SELECT COUNT(*) FROM `rewards` WHERE `min_level_id` = :r_lvl) AS `r_cnt`'
        );
        $stmtCheck->execute(['u_lvl' => $id, 'h_lvl' => $id, 'r_lvl' => $id]);
        $counts = $stmtCheck->fetch() ?: [];

        if (((int) ($counts['u_cnt'] ?? 0)) > 0 || ((int) ($counts['h_cnt'] ?? 0)) > 0 || ((int) ($counts['r_cnt'] ?? 0)) > 0) {
            throw new RuntimeException('Level ini masih dipakai oleh pengguna, histori level, atau syarat reward sehingga tidak bisa dihapus. Nonaktifkan saja.');
        }

        $stmtDel = $this->pdo->prepare('DELETE FROM `levels` WHERE `id` = :id');
        $stmtDel->execute(['id' => $id]);

        return (string) $existing['image'];
    }

    public function getVolunteerLevelHistories(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                `ulh`.`id`,
                `ulh`.`achieved_at`,
                `l`.`name` AS `level_name`,
                `l`.`description` AS `level_description`,
                `l`.`min_total_points`,
                `pt`.`description` AS `source_description`
             FROM `user_level_histories` AS `ulh`
             INNER JOIN `levels` AS `l` ON `l`.`id` = `ulh`.`level_id`
             LEFT JOIN `points_transactions` AS `pt` ON `pt`.`id` = `ulh`.`source_points_transaction_id`
             WHERE `ulh`.`user_id` = :user_id
             ORDER BY `l`.`min_total_points` ASC, `ulh`.`id` ASC'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    // =========================================================================
    // MODUL 9: KATEGORI BADGE, BADGE & KRITERIA BADGE
    // =========================================================================

    public function getAllBadgeCategories(bool $onlyActive = false): array
    {
        $sql = 'SELECT `bc`.*, COUNT(`b`.`id`) AS `badges_count`
                FROM `badge_categories` AS `bc`
                LEFT JOIN `badges` AS `b` ON `b`.`category_id` = `bc`.`id`';
        if ($onlyActive) {
            $sql .= ' WHERE `bc`.`is_active` = 1';
        }
        $sql .= ' GROUP BY `bc`.`id` ORDER BY `bc`.`is_active` DESC, `bc`.`name` ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findBadgeCategoryById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `badge_categories` WHERE `id` = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    public function createBadgeCategory(string $name, ?string $description, bool $isActive): int
    {
        $stmtDup = $this->pdo->prepare('SELECT `id` FROM `badge_categories` WHERE LOWER(`name`) = LOWER(:name) LIMIT 1');
        $stmtDup->execute(['name' => $name]);
        if ($stmtDup->fetch() !== false) {
            throw new RuntimeException('Nama kategori badge sudah terdaftar.');
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO `badge_categories` (`name`, `description`, `is_active`) VALUES (:name, :description, :is_active)'
        );
        $stmt->execute([
            'name'        => $name,
            'description' => $description,
            'is_active'   => $isActive ? 1 : 0,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updateBadgeCategory(int $id, string $name, ?string $description, bool $isActive): void
    {
        if ($this->findBadgeCategoryById($id) === null) {
            throw new RuntimeException('Kategori badge tidak ditemukan.');
        }

        $stmtDup = $this->pdo->prepare('SELECT `id` FROM `badge_categories` WHERE LOWER(`name`) = LOWER(:name) AND `id` <> :id LIMIT 1');
        $stmtDup->execute(['name' => $name, 'id' => $id]);
        if ($stmtDup->fetch() !== false) {
            throw new RuntimeException('Nama kategori badge sudah dipakai oleh kategori lain.');
        }

        $stmt = $this->pdo->prepare(
            'UPDATE `badge_categories` SET `name` = :name, `description` = :description, `is_active` = :is_active WHERE `id` = :id'
        );
        $stmt->execute([
            'name'        => $name,
            'description' => $description,
            'is_active'   => $isActive ? 1 : 0,
            'id'          => $id,
        ]);
    }

    public function deleteBadgeCategoryIfUnused(int $id): void
    {
        if ($this->findBadgeCategoryById($id) === null) {
            throw new RuntimeException('Kategori badge tidak ditemukan.');
        }

        $stmtCount = $this->pdo->prepare('SELECT COUNT(*) AS `total` FROM `badges` WHERE `category_id` = :id');
        $stmtCount->execute(['id' => $id]);
        if ((int) (($stmtCount->fetch()['total'] ?? 0)) > 0) {
            throw new RuntimeException('Kategori ini masih dipakai oleh badge sehingga tidak bisa dihapus.');
        }

        $stmtDel = $this->pdo->prepare('DELETE FROM `badge_categories` WHERE `id` = :id');
        $stmtDel->execute(['id' => $id]);
    }

    public function getAllBadgesWithDetails(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                `b`.*,
                `bc`.`name` AS `category_name`,
                (SELECT COUNT(*) FROM `user_badges` AS `ub` WHERE `ub`.`badge_id` = `b`.`id`) AS `owners_count`
             FROM `badges` AS `b`
             INNER JOIN `badge_categories` AS `bc` ON `bc`.`id` = `b`.`category_id`
             ORDER BY `b`.`is_active` DESC, `b`.`id` DESC'
        );
        $stmt->execute();
        $badges = $stmt->fetchAll();

        if (empty($badges)) {
            return [];
        }

        $criteriaMap = $this->getCriteriaGroupedByBadge(array_map(static fn (array $b): int => (int) $b['id'], $badges));
        foreach ($badges as &$badge) {
            $badge['criteria'] = $criteriaMap[(int) $badge['id']] ?? [];
        }
        unset($badge);

        return $badges;
    }

    public function findBadgeByIdWithCriteria(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `badges` WHERE `id` = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $badge = $stmt->fetch();

        if ($badge === false) {
            return null;
        }

        $criteriaMap       = $this->getCriteriaGroupedByBadge([$id]);
        $badge['criteria'] = $criteriaMap[$id] ?? [];

        return $badge;
    }

    // Buat badge baru beserta 1 kriteria awalnya secara atomik (badge aktif wajib punya >= 1 kriteria)
    public function createBadgeWithInitialCriterion(
        int $categoryId,
        string $name,
        string $description,
        string $image,
        string $criteriaLogic,
        bool $isActive,
        string $criteriaType,
        int $threshold,
        ?int $eventCategoryId
    ): int {
        if (!in_array($criteriaLogic, ['AND', 'OR'], true)) {
            throw new RuntimeException('Logika kriteria badge harus AND atau OR.');
        }

        $this->validateCriterionInput($criteriaType, $threshold, $eventCategoryId);

        try {
            $this->pdo->beginTransaction();

            $stmtCat = $this->pdo->prepare('SELECT `id` FROM `badge_categories` WHERE `id` = :id AND `is_active` = 1 LIMIT 1');
            $stmtCat->execute(['id' => $categoryId]);
            if ($stmtCat->fetch() === false) {
                throw new RuntimeException('Kategori badge tidak ditemukan atau sudah dinonaktifkan.');
            }

            $stmtInsert = $this->pdo->prepare(
                'INSERT INTO `badges` (`category_id`, `name`, `description`, `image`, `criteria_logic`, `is_active`)
                 VALUES (:category_id, :name, :description, :image, :criteria_logic, :is_active)'
            );
            $stmtInsert->execute([
                'category_id'    => $categoryId,
                'name'           => $name,
                'description'    => $description,
                'image'          => $image,
                'criteria_logic' => $criteriaLogic,
                'is_active'      => $isActive ? 1 : 0,
            ]);
            $badgeId = (int) $this->pdo->lastInsertId();

            $stmtCrit = $this->pdo->prepare(
                'INSERT INTO `badge_criteria` (`badge_id`, `criteria_type`, `threshold`, `event_category_id`)
                 VALUES (:badge_id, :criteria_type, :threshold, :event_category_id)'
            );
            $stmtCrit->execute([
                'badge_id'          => $badgeId,
                'criteria_type'     => $criteriaType,
                'threshold'         => $threshold,
                'event_category_id' => $criteriaType === 'completed_events_in_category' ? $eventCategoryId : null,
            ]);

            $this->pdo->commit();

            return $badgeId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    public function updateBadge(
        int $badgeId,
        int $categoryId,
        string $name,
        string $description,
        string $image,
        string $criteriaLogic,
        bool $isActive
    ): void {
        $existing = $this->findBadgeByIdWithCriteria($badgeId);
        if ($existing === null) {
            throw new RuntimeException('Data badge tidak ditemukan.');
        }
        if (!in_array($criteriaLogic, ['AND', 'OR'], true)) {
            throw new RuntimeException('Logika kriteria badge harus AND atau OR.');
        }
        if ($isActive && empty($existing['criteria'])) {
            throw new RuntimeException('Badge aktif wajib memiliki minimal satu kriteria.');
        }

        if ($categoryId !== (int) $existing['category_id']) {
            $stmtCat = $this->pdo->prepare('SELECT `id` FROM `badge_categories` WHERE `id` = :id AND `is_active` = 1 LIMIT 1');
            $stmtCat->execute(['id' => $categoryId]);
            if ($stmtCat->fetch() === false) {
                throw new RuntimeException('Kategori badge tujuan tidak ditemukan atau tidak aktif.');
            }
        }

        $stmt = $this->pdo->prepare(
            'UPDATE `badges`
             SET `category_id` = :category_id, `name` = :name, `description` = :description,
                 `image` = :image, `criteria_logic` = :criteria_logic, `is_active` = :is_active
             WHERE `id` = :id'
        );
        $stmt->execute([
            'category_id'    => $categoryId,
            'name'           => $name,
            'description'    => $description,
            'image'          => $image,
            'criteria_logic' => $criteriaLogic,
            'is_active'      => $isActive ? 1 : 0,
            'id'             => $badgeId,
        ]);
    }

    public function addBadgeCriterion(int $badgeId, string $criteriaType, int $threshold, ?int $eventCategoryId): void
    {
        if ($this->findBadgeByIdWithCriteria($badgeId) === null) {
            throw new RuntimeException('Data badge tidak ditemukan.');
        }
        $this->validateCriterionInput($criteriaType, $threshold, $eventCategoryId);

        $evCatKey = $criteriaType === 'completed_events_in_category' ? (int) $eventCategoryId : 0;
        $stmtDup  = $this->pdo->prepare(
            'SELECT `id` FROM `badge_criteria`
             WHERE `badge_id` = :badge_id AND `criteria_type` = :criteria_type AND `event_category_key` = :cat_key
             LIMIT 1'
        );
        $stmtDup->execute([
            'badge_id'      => $badgeId,
            'criteria_type' => $criteriaType,
            'cat_key'       => $evCatKey,
        ]);
        if ($stmtDup->fetch() !== false) {
            throw new RuntimeException('Kriteria yang sama sudah terdaftar pada badge ini.');
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO `badge_criteria` (`badge_id`, `criteria_type`, `threshold`, `event_category_id`)
             VALUES (:badge_id, :criteria_type, :threshold, :event_category_id)'
        );
        $stmt->execute([
            'badge_id'          => $badgeId,
            'criteria_type'     => $criteriaType,
            'threshold'         => $threshold,
            'event_category_id' => $criteriaType === 'completed_events_in_category' ? $eventCategoryId : null,
        ]);
    }

    public function deleteBadgeCriterion(int $criterionId): void
    {
        $stmtCrit = $this->pdo->prepare(
            'SELECT `bc`.`id`, `bc`.`badge_id`, `b`.`is_active`
             FROM `badge_criteria` AS `bc`
             INNER JOIN `badges` AS `b` ON `b`.`id` = `bc`.`badge_id`
             WHERE `bc`.`id` = :id
             LIMIT 1'
        );
        $stmtCrit->execute(['id' => $criterionId]);
        $row = $stmtCrit->fetch();
        if ($row === false) {
            throw new RuntimeException('Kriteria badge tidak ditemukan.');
        }

        $stmtCnt = $this->pdo->prepare('SELECT COUNT(*) AS `total` FROM `badge_criteria` WHERE `badge_id` = :bid');
        $stmtCnt->execute(['bid' => (int) $row['badge_id']]);
        if (((int) $row['is_active']) === 1 && ((int) ($stmtCnt->fetch()['total'] ?? 0)) <= 1) {
            throw new RuntimeException('Badge yang aktif wajib memiliki minimal 1 kriteria.');
        }

        $stmtDel = $this->pdo->prepare('DELETE FROM `badge_criteria` WHERE `id` = :id');
        $stmtDel->execute(['id' => $criterionId]);
    }

    public function deleteBadgeIfUnused(int $badgeId): ?string
    {
        $existing = $this->findBadgeByIdWithCriteria($badgeId);
        if ($existing === null) {
            throw new RuntimeException('Data badge tidak ditemukan.');
        }

        $stmtOwners = $this->pdo->prepare('SELECT COUNT(*) AS `total` FROM `user_badges` WHERE `badge_id` = :id');
        $stmtOwners->execute(['id' => $badgeId]);
        if ((int) (($stmtOwners->fetch()['total'] ?? 0)) > 0) {
            throw new RuntimeException('Badge ini sudah diraih oleh Volunteer sehingga tidak dapat dihapus. Nonaktifkan saja.');
        }

        $stmtDel = $this->pdo->prepare('DELETE FROM `badges` WHERE `id` = :id');
        $stmtDel->execute(['id' => $badgeId]);

        return (string) $existing['image'];
    }

    // Ambil seluruh badge aktif (atau yang sudah dimiliki user) beserta kriteria untuk galeri Volunteer
    public function getVolunteerBadgesCatalog(int $userId, int $categoryId = 0): array
    {
        $sql = 'SELECT
                    `b`.*,
                    `bc`.`name` AS `category_name`,
                    `ub`.`awarded_at`
                FROM `badges` AS `b`
                INNER JOIN `badge_categories` AS `bc` ON `bc`.`id` = `b`.`category_id`
                LEFT JOIN `user_badges` AS `ub` ON `ub`.`badge_id` = `b`.`id` AND `ub`.`user_id` = :user_id
                WHERE (`b`.`is_active` = 1 OR `ub`.`id` IS NOT NULL)';

        $params = ['user_id' => $userId];
        if ($categoryId > 0) {
            $sql .= ' AND `b`.`category_id` = :category_id';
            $params['category_id'] = $categoryId;
        }

        $sql .= ' ORDER BY CASE WHEN `ub`.`id` IS NOT NULL THEN 0 ELSE 1 END ASC, `b`.`id` ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $badges = $stmt->fetchAll();

        if (empty($badges)) {
            return [];
        }

        $criteriaMap = $this->getCriteriaGroupedByBadge(array_map(static fn (array $b): int => (int) $b['id'], $badges));
        foreach ($badges as &$badge) {
            $badge['criteria'] = $criteriaMap[(int) $badge['id']] ?? [];
        }
        unset($badge);

        return $badges;
    }

    private function assertUniqueLevelAttributes(string $name, int $minPoints, bool $isActive, ?int $excludeId): void
    {
        $sqlName = 'SELECT `id` FROM `levels` WHERE LOWER(`name`) = LOWER(:name)';
        $params  = ['name' => $name];
        if ($excludeId !== null) {
            $sqlName .= ' AND `id` <> :id';
            $params['id'] = $excludeId;
        }
        $stmtName = $this->pdo->prepare($sqlName . ' LIMIT 1');
        $stmtName->execute($params);
        if ($stmtName->fetch() !== false) {
            throw new RuntimeException('Nama level sudah digunakan.');
        }

        if ($isActive) {
            $sqlPts = 'SELECT `id` FROM `levels` WHERE `is_active` = 1 AND `min_total_points` = :pts';
            $pPts   = ['pts' => $minPoints];
            if ($excludeId !== null) {
                $sqlPts .= ' AND `id` <> :id';
                $pPts['id'] = $excludeId;
            }
            $stmtPts = $this->pdo->prepare($sqlPts . ' LIMIT 1');
            $stmtPts->execute($pPts);
            if ($stmtPts->fetch() !== false) {
                throw new RuntimeException('Sudah ada level aktif lain dengan batas minimum poin yang sama.');
            }
        }
    }

    private function validateCriterionInput(string $criteriaType, int $threshold, ?int $eventCategoryId): void
    {
        if (!in_array($criteriaType, self::VALID_CRITERIA_TYPES, true)) {
            throw new RuntimeException('Jenis kriteria badge tidak valid.');
        }
        if ($threshold <= 0) {
            throw new RuntimeException('Target angka kriteria (threshold) harus lebih dari nol.');
        }
        if ($criteriaType === 'completed_events_in_category') {
            if ($eventCategoryId === null || $eventCategoryId <= 0) {
                throw new RuntimeException('Kategori kegiatan wajib dipilih untuk kriteria kategori event.');
            }
            $stmtEvCat = $this->pdo->prepare('SELECT `id` FROM `event_categories` WHERE `id` = :id AND `is_active` = 1 LIMIT 1');
            $stmtEvCat->execute(['id' => $eventCategoryId]);
            if ($stmtEvCat->fetch() === false) {
                throw new RuntimeException('Kategori kegiatan yang dipilih tidak valid atau sudah dinonaktifkan.');
            }
        }
    }

    private function getCriteriaGroupedByBadge(array $badgeIds): array
    {
        if (empty($badgeIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($badgeIds), '?'));
        $stmt         = $this->pdo->prepare(
            "SELECT
                `bc`.*,
                `ec`.`name` AS `event_category_name`
             FROM `badge_criteria` AS `bc`
             LEFT JOIN `event_categories` AS `ec` ON `ec`.`id` = `bc`.`event_category_id`
             WHERE `bc`.`badge_id` IN ({$placeholders})
             ORDER BY `bc`.`id` ASC"
        );
        $stmt->execute(array_values($badgeIds));

        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[(int) $row['badge_id']][] = $row;
        }

        return $map;
    }
}
