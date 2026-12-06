<?php

declare(strict_types=1);

// Repository buat ngurus seluruh siklus reward: buat, edit, catat histori harga/stok, review Admin, dan katalog Volunteer.

class RewardRepository
{
    public const VALID_TYPES = [
        'Physical',
        'Discount',
        'Free_Product_Service',
    ];

    public const VALID_STATUSES = [
        'Pending',
        'Active',
        'Rejected',
        'Inactive',
    ];

    public const VALID_FULFILLMENT_METHODS = [
        'partner_location',
        'digital_voucher',
        'pickup_point',
        'delivery',
    ];

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Ambil daftar level aktif buat pilihan syarat minimum level reward
    public function getActiveLevels(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `id`, `name`, `min_total_points`
             FROM `levels`
             WHERE `is_active` = 1
             ORDER BY `min_total_points` ASC, `id` ASC'
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Buat reward baru + catat stok awal ke reward_stock_histories (jika stok terbatas) dalam 1 transaksi atomik
    public function createReward(int $userId, string $roleName, array $data, string $targetStatus): int
    {
        $allowedStatuses = $roleName === 'Admin' ? ['Active', 'Inactive'] : ['Pending'];
        if (!in_array($targetStatus, $allowedStatuses, true)) {
            throw new RuntimeException('Status awal reward tidak diizinkan untuk role Anda.');
        }

        $fulfillmentMethod = $roleName === 'Admin'
            ? (string) $data['fulfillment_method']
            : 'partner_location';
        $isFeatured = $roleName === 'Admin' ? (int) ($data['is_featured'] ?? 0) : 0;

        try {
            $this->pdo->beginTransaction();

            $this->assertActiveCategory((int) $data['category_id']);
            if ($data['min_level_id'] !== null) {
                $this->assertValidLevel((int) $data['min_level_id']);
            }

            $stmt = $this->pdo->prepare(
                'INSERT INTO `rewards` (
                    `created_by`, `category_id`, `name`, `description`, `image`, `terms_conditions`,
                    `reward_type`, `fulfillment_method`, `fulfillment_instructions`,
                    `points_price`, `stock_quantity`, `max_redemptions_per_user`, `max_quantity_per_redemption`,
                    `min_level_id`, `voucher_validity_days`, `starts_at`, `ends_at`, `is_featured`, `status`
                 ) VALUES (
                    :created_by, :category_id, :name, :description, :image, :terms_conditions,
                    :reward_type, :fulfillment_method, :fulfillment_instructions,
                    :points_price, :stock_quantity, :max_redemptions_per_user, :max_quantity_per_redemption,
                    :min_level_id, :voucher_validity_days, :starts_at, :ends_at, :is_featured, :status
                 )'
            );
            $stmt->execute([
                'created_by'                  => $userId,
                'category_id'                 => (int) $data['category_id'],
                'name'                        => $data['name'],
                'description'                 => $data['description'],
                'image'                       => $data['image'],
                'terms_conditions'            => $data['terms_conditions'],
                'reward_type'                 => $data['reward_type'],
                'fulfillment_method'          => $fulfillmentMethod,
                'fulfillment_instructions'    => $data['fulfillment_instructions'],
                'points_price'                => (int) $data['points_price'],
                'stock_quantity'              => $data['stock_quantity'],
                'max_redemptions_per_user'    => $data['max_redemptions_per_user'],
                'max_quantity_per_redemption' => $data['max_quantity_per_redemption'],
                'min_level_id'                => $data['min_level_id'],
                'voucher_validity_days'       => (int) $data['voucher_validity_days'],
                'starts_at'                   => $data['starts_at'],
                'ends_at'                     => $data['ends_at'],
                'is_featured'                 => $isFeatured,
                'status'                      => $targetStatus,
            ]);

            $rewardId = (int) $this->pdo->lastInsertId();

            // Catat stok awal ke histori hanya kalau stok terbatas (NULL <=> NULL melanggar constraint)
            if ($data['stock_quantity'] !== null) {
                $stmtStock = $this->pdo->prepare(
                    "INSERT INTO `reward_stock_histories` (`reward_id`, `old_quantity`, `new_quantity`, `change_source`, `changed_by`, `reason`)
                     VALUES (:reward_id, NULL, :new_quantity, 'Initial', :changed_by, :reason)"
                );
                $stmtStock->execute([
                    'reward_id'    => $rewardId,
                    'new_quantity' => (int) $data['stock_quantity'],
                    'changed_by'   => $userId,
                    'reason'       => 'Stok awal saat reward dibuat.',
                ]);
            }

            $this->pdo->commit();

            return $rewardId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Perbarui reward + otomatis catat perubahan harga/stok ke tabel histori secara atomik
    public function updateReward(
        int $rewardId,
        int $userId,
        string $roleName,
        array $data,
        ?string $targetStatus = null
    ): void {
        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT `id`, `created_by`, `category_id`, `points_price`, `stock_quantity`, `status`, `is_featured`
                 FROM `rewards`
                 WHERE `id` = :id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtLock->execute(['id' => $rewardId]);
            $current = $stmtLock->fetch();

            if ($current === false) {
                throw new RuntimeException('Data reward tidak ditemukan.');
            }

            if ($roleName !== 'Admin' && (int) $current['created_by'] !== $userId) {
                throw new RuntimeException('Anda tidak memiliki izin untuk mengubah reward ini.');
            }

            // Cek kategori: kategori nonaktif boleh dipertahankan jika tidak diganti, tapi kalau diganti harus aktif
            $newCategoryId = (int) $data['category_id'];
            if ($newCategoryId !== (int) $current['category_id']) {
                $this->assertActiveCategory($newCategoryId);
            }
            if ($data['min_level_id'] !== null) {
                $this->assertValidLevel((int) $data['min_level_id']);
            }

            $currentStatus = (string) $current['status'];
            $finalStatus   = $currentStatus;

            if ($roleName === 'Admin') {
                if ($targetStatus !== null && in_array($targetStatus, ['Active', 'Inactive'], true)) {
                    $finalStatus = $targetStatus;
                }
            } else {
                // Jika reward Partner sebelumnya ditolak, setelah direvisi otomatis diajukan ulang ke Pending
                if ($currentStatus === 'Rejected') {
                    $finalStatus = 'Pending';
                } elseif ($targetStatus !== null && in_array($currentStatus, ['Active', 'Inactive'], true) && in_array($targetStatus, ['Active', 'Inactive'], true)) {
                    $finalStatus = $targetStatus;
                }
            }

            $fulfillmentMethod = $roleName === 'Admin'
                ? (string) $data['fulfillment_method']
                : 'partner_location';
            $isFeatured = $roleName === 'Admin'
                ? (int) ($data['is_featured'] ?? 0)
                : (int) $current['is_featured'];

            $stmtUpdate = $this->pdo->prepare(
                'UPDATE `rewards`
                 SET `category_id` = :category_id,
                     `name` = :name,
                     `description` = :description,
                     `image` = :image,
                     `terms_conditions` = :terms_conditions,
                     `reward_type` = :reward_type,
                     `fulfillment_method` = :fulfillment_method,
                     `fulfillment_instructions` = :fulfillment_instructions,
                     `points_price` = :points_price,
                     `stock_quantity` = :stock_quantity,
                     `max_redemptions_per_user` = :max_redemptions_per_user,
                     `max_quantity_per_redemption` = :max_quantity_per_redemption,
                     `min_level_id` = :min_level_id,
                     `voucher_validity_days` = :voucher_validity_days,
                     `starts_at` = :starts_at,
                     `ends_at` = :ends_at,
                     `is_featured` = :is_featured,
                     `status` = :status
                 WHERE `id` = :id'
            );
            $stmtUpdate->execute([
                'category_id'                 => $newCategoryId,
                'name'                        => $data['name'],
                'description'                 => $data['description'],
                'image'                       => $data['image'],
                'terms_conditions'            => $data['terms_conditions'],
                'reward_type'                 => $data['reward_type'],
                'fulfillment_method'          => $fulfillmentMethod,
                'fulfillment_instructions'    => $data['fulfillment_instructions'],
                'points_price'                => (int) $data['points_price'],
                'stock_quantity'              => $data['stock_quantity'],
                'max_redemptions_per_user'    => $data['max_redemptions_per_user'],
                'max_quantity_per_redemption' => $data['max_quantity_per_redemption'],
                'min_level_id'                => $data['min_level_id'],
                'voucher_validity_days'       => (int) $data['voucher_validity_days'],
                'starts_at'                   => $data['starts_at'],
                'ends_at'                     => $data['ends_at'],
                'is_featured'                 => $isFeatured,
                'status'                      => $finalStatus,
                'id'                          => $rewardId,
            ]);

            $reason = $data['change_reason'] ?? 'Pembaruan data reward oleh ' . ($roleName === 'Admin' ? 'Admin' : 'Partner');

            // Catat perubahan harga poin ke reward_price_histories kalau harganya berubah
            $oldPrice = (int) $current['points_price'];
            $newPrice = (int) $data['points_price'];
            if ($oldPrice !== $newPrice) {
                $stmtPriceHist = $this->pdo->prepare(
                    'INSERT INTO `reward_price_histories` (`reward_id`, `old_price`, `new_price`, `changed_by`, `reason`)
                     VALUES (:reward_id, :old_price, :new_price, :changed_by, :reason)'
                );
                $stmtPriceHist->execute([
                    'reward_id'  => $rewardId,
                    'old_price'  => $oldPrice,
                    'new_price'  => $newPrice,
                    'changed_by' => $userId,
                    'reason'     => $reason,
                ]);
            }

            // Catat perubahan stok ke reward_stock_histories kalau nilai stok berubah (termasuk NULL <-> angka)
            $oldStock = $current['stock_quantity'] !== null ? (int) $current['stock_quantity'] : null;
            $newStock = $data['stock_quantity'] !== null ? (int) $data['stock_quantity'] : null;
            if ($oldStock !== $newStock) {
                $stmtStockHist = $this->pdo->prepare(
                    "INSERT INTO `reward_stock_histories` (`reward_id`, `old_quantity`, `new_quantity`, `change_source`, `changed_by`, `reason`)
                     VALUES (:reward_id, :old_quantity, :new_quantity, 'Manual_Adjustment', :changed_by, :reason)"
                );
                $stmtStockHist->execute([
                    'reward_id'    => $rewardId,
                    'old_quantity' => $oldStock,
                    'new_quantity' => $newStock,
                    'changed_by'   => $userId,
                    'reason'       => $reason,
                ]);
            }

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Ubah status reward antara Active dan Inactive (oleh Admin atau Partner pemiliknya)
    public function toggleActiveStatus(int $rewardId, int $userId, string $roleName): string
    {
        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT `id`, `created_by`, `status` FROM `rewards` WHERE `id` = :id LIMIT 1 FOR UPDATE'
            );
            $stmtLock->execute(['id' => $rewardId]);
            $row = $stmtLock->fetch();

            if ($row === false) {
                throw new RuntimeException('Data reward tidak ditemukan.');
            }
            if ($roleName !== 'Admin' && (int) $row['created_by'] !== $userId) {
                throw new RuntimeException('Anda tidak memiliki izin mengubah status reward ini.');
            }

            $currentStatus = (string) $row['status'];
            if (!in_array($currentStatus, ['Active', 'Inactive'], true)) {
                throw new RuntimeException('Hanya reward berstatus Active atau Inactive yang dapat diubah status aktifnya.');
            }

            $nextStatus = $currentStatus === 'Active' ? 'Inactive' : 'Active';

            $stmtUpdate = $this->pdo->prepare('UPDATE `rewards` SET `status` = :status WHERE `id` = :id');
            $stmtUpdate->execute(['status' => $nextStatus, 'id' => $rewardId]);

            $this->pdo->commit();

            return $nextStatus;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Proses persetujuan atau penolakan reward Pending oleh Admin + catat ke reward_reviews
    public function reviewReward(int $rewardId, int $adminUserId, string $decision, ?string $rejectionReason = null): void
    {
        if (!in_array($decision, ['approve', 'reject'], true)) {
            throw new RuntimeException('Keputusan peninjauan reward tidak valid.');
        }

        $cleanReason = trim((string) $rejectionReason);
        if ($decision === 'reject') {
            if ($cleanReason === '') {
                throw new RuntimeException('Alasan penolakan wajib diisi agar Partner mengetahui bagian yang harus diperbaiki.');
            }
            if (mb_strlen($cleanReason) < 10) {
                throw new RuntimeException('Alasan penolakan minimal 10 karakter.');
            }
            if (mb_strlen($cleanReason) > 2000) {
                throw new RuntimeException('Alasan penolakan maksimal 2.000 karakter.');
            }
        }

        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT `id`, `status` FROM `rewards` WHERE `id` = :id LIMIT 1 FOR UPDATE'
            );
            $stmtLock->execute(['id' => $rewardId]);
            $row = $stmtLock->fetch();

            if ($row === false) {
                throw new RuntimeException('Data reward tidak ditemukan.');
            }
            if ((string) $row['status'] !== 'Pending') {
                throw new RuntimeException('Hanya reward berstatus Pending yang dapat ditinjau oleh Admin.');
            }

            $targetRewardStatus = $decision === 'approve' ? 'Active' : 'Rejected';
            $reviewStatus       = $decision === 'approve' ? 'Approved' : 'Rejected';

            $stmtUpdate = $this->pdo->prepare('UPDATE `rewards` SET `status` = :status WHERE `id` = :id');
            $stmtUpdate->execute([
                'status' => $targetRewardStatus,
                'id'     => $rewardId,
            ]);

            $stmtReview = $this->pdo->prepare(
                'INSERT INTO `reward_reviews` (`reward_id`, `reviewed_by`, `status`, `rejection_reason`)
                 VALUES (:reward_id, :reviewed_by, :status, :rejection_reason)'
            );
            $stmtReview->execute([
                'reward_id'        => $rewardId,
                'reviewed_by'      => $adminUserId,
                'status'           => $reviewStatus,
                'rejection_reason' => $decision === 'reject' ? $cleanReason : null,
            ]);

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Ambil detail lengkap satu reward termasuk kategori, level minimum, penyedia, review, histori harga & stok
    public function findByIdWithDetails(int $rewardId): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                `r`.*,
                `rc`.`name` AS `category_name`,
                `l`.`name` AS `min_level_name`,
                `u`.`email` AS `provider_email`,
                `rl`.`name` AS `provider_role`,
                COALESCE(NULLIF(TRIM(`pp`.`business_name`), ''), NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `provider_name`,
                `pp`.`city` AS `provider_city`,
                `pp`.`province` AS `provider_province`,
                `pp`.`address` AS `provider_address`
             FROM `rewards` AS `r`
             INNER JOIN `reward_categories` AS `rc` ON `rc`.`id` = `r`.`category_id`
             LEFT JOIN `levels` AS `l` ON `l`.`id` = `r`.`min_level_id`
             INNER JOIN `users` AS `u` ON `u`.`id` = `r`.`created_by`
             INNER JOIN `roles` AS `rl` ON `rl`.`id` = `u`.`role_id`
             LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `r`.`created_by`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `r`.`created_by`
             WHERE `r`.`id` = :id
             LIMIT 1"
        );
        $stmt->execute(['id' => $rewardId]);
        $reward = $stmt->fetch();

        if ($reward === false) {
            return null;
        }

        $stmtReviews = $this->pdo->prepare(
            "SELECT
                `rr`.`id`,
                `rr`.`status`,
                `rr`.`rejection_reason`,
                `rr`.`created_at`,
                COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `reviewer_name`
             FROM `reward_reviews` AS `rr`
             INNER JOIN `users` AS `u` ON `u`.`id` = `rr`.`reviewed_by`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `rr`.`reviewed_by`
             WHERE `rr`.`reward_id` = :reward_id
             ORDER BY `rr`.`id` DESC"
        );
        $stmtReviews->execute(['reward_id' => $rewardId]);

        $stmtPriceHist = $this->pdo->prepare(
            "SELECT
                `rph`.*,
                COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `changer_name`
             FROM `reward_price_histories` AS `rph`
             INNER JOIN `users` AS `u` ON `u`.`id` = `rph`.`changed_by`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `rph`.`changed_by`
             WHERE `rph`.`reward_id` = :reward_id
             ORDER BY `rph`.`id` DESC
             LIMIT 10"
        );
        $stmtPriceHist->execute(['reward_id' => $rewardId]);

        $stmtStockHist = $this->pdo->prepare(
            "SELECT
                `rsh`.*,
                COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`, 'Sistem') AS `changer_name`
             FROM `reward_stock_histories` AS `rsh`
             LEFT JOIN `users` AS `u` ON `u`.`id` = `rsh`.`changed_by`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `rsh`.`changed_by`
             WHERE `rsh`.`reward_id` = :reward_id
             ORDER BY `rsh`.`id` DESC
             LIMIT 10"
        );
        $stmtStockHist->execute(['reward_id' => $rewardId]);

        $reward['reviews']         = $stmtReviews->fetchAll();
        $reward['price_histories'] = $stmtPriceHist->fetchAll();
        $reward['stock_histories'] = $stmtStockHist->fetchAll();

        return $reward;
    }

    // Hitung jumlah reward per status (kalau $createdByUserId diisi, khusus milik Partner tsb)
    public function getRewardCounts(?int $createdByUserId = null): array
    {
        $sql    = 'SELECT `status`, COUNT(*) AS `total` FROM `rewards`';
        $params = [];

        if ($createdByUserId !== null) {
            $sql .= ' WHERE `created_by` = :created_by';
            $params['created_by'] = $createdByUserId;
        }
        $sql .= ' GROUP BY `status`';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $counts = [
            'total'    => 0,
            'Pending'  => 0,
            'Active'   => 0,
            'Rejected' => 0,
            'Inactive' => 0,
        ];

        foreach ($stmt->fetchAll() as $row) {
            $st = (string) $row['status'];
            if (isset($counts[$st])) {
                $counts[$st] = (int) $row['total'];
                $counts['total'] += (int) $row['total'];
            }
        }

        return $counts;
    }

    // Ambil daftar reward untuk halaman Partner
    public function getRewardsForPartner(int $partnerUserId, ?string $statusFilter = null): array
    {
        $sql = "SELECT
                    `r`.*,
                    `rc`.`name` AS `category_name`,
                    (
                        SELECT `rr`.`rejection_reason`
                        FROM `reward_reviews` AS `rr`
                        WHERE `rr`.`reward_id` = `r`.`id` AND `rr`.`status` = 'Rejected'
                        ORDER BY `rr`.`id` DESC
                        LIMIT 1
                    ) AS `latest_rejection_reason`
                FROM `rewards` AS `r`
                INNER JOIN `reward_categories` AS `rc` ON `rc`.`id` = `r`.`category_id`
                WHERE `r`.`created_by` = :created_by";

        $params = ['created_by' => $partnerUserId];
        if ($statusFilter !== null && in_array($statusFilter, self::VALID_STATUSES, true)) {
            $sql .= ' AND `r`.`status` = :status';
            $params['status'] = $statusFilter;
        }

        $sql .= " ORDER BY CASE WHEN `r`.`status` = 'Rejected' THEN 0 WHEN `r`.`status` = 'Pending' THEN 1 ELSE 2 END ASC, `r`.`id` DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Ambil seluruh reward untuk halaman manajemen Admin (antrean Pending ditaruh paling atas)
    public function getRewardsForAdmin(?string $statusFilter = null): array
    {
        $sql = "SELECT
                    `r`.*,
                    `rc`.`name` AS `category_name`,
                    `rl`.`name` AS `provider_role`,
                    COALESCE(NULLIF(TRIM(`pp`.`business_name`), ''), NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `provider_name`,
                    (
                        SELECT `rr`.`rejection_reason`
                        FROM `reward_reviews` AS `rr`
                        WHERE `rr`.`reward_id` = `r`.`id` AND `rr`.`status` = 'Rejected'
                        ORDER BY `rr`.`id` DESC
                        LIMIT 1
                    ) AS `latest_rejection_reason`
                FROM `rewards` AS `r`
                INNER JOIN `reward_categories` AS `rc` ON `rc`.`id` = `r`.`category_id`
                INNER JOIN `users` AS `u` ON `u`.`id` = `r`.`created_by`
                INNER JOIN `roles` AS `rl` ON `rl`.`id` = `u`.`role_id`
                LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `r`.`created_by`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `r`.`created_by`";

        $params = [];
        if ($statusFilter !== null && in_array($statusFilter, self::VALID_STATUSES, true)) {
            $sql .= ' WHERE `r`.`status` = :status';
            $params['status'] = $statusFilter;
        }

        $sql .= " ORDER BY CASE WHEN `r`.`status` = 'Pending' THEN 0 ELSE 1 END ASC, `r`.`id` DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Ambil katalog reward berstatus Active untuk halaman Volunteer (dukung cari kata kunci & filter kategori)
    public function getActiveRewardsForVolunteer(string $search = '', int $categoryId = 0): array
    {
        $sql = "SELECT
                    `r`.*,
                    `rc`.`name` AS `category_name`,
                    `l`.`name` AS `min_level_name`,
                    COALESCE(NULLIF(TRIM(`pp`.`business_name`), ''), NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `provider_name`
                FROM `rewards` AS `r`
                INNER JOIN `reward_categories` AS `rc` ON `rc`.`id` = `r`.`category_id`
                LEFT JOIN `levels` AS `l` ON `l`.`id` = `r`.`min_level_id`
                INNER JOIN `users` AS `u` ON `u`.`id` = `r`.`created_by`
                LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `r`.`created_by`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `r`.`created_by`
                WHERE `r`.`status` = 'Active'";

        $params = [];
        $cleanQ = trim($search);
        if ($cleanQ !== '') {
            $sql .= ' AND (`r`.`name` LIKE :q1 OR `r`.`description` LIKE :q2 OR `pp`.`business_name` LIKE :q3)';
            $like = '%' . $cleanQ . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }

        if ($categoryId > 0) {
            $sql .= ' AND `r`.`category_id` = :category_id';
            $params['category_id'] = $categoryId;
        }

        $sql .= ' ORDER BY `r`.`is_featured` DESC, `r`.`points_price` ASC, `r`.`id` DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    private function assertActiveCategory(int $categoryId): void
    {
        $stmt = $this->pdo->prepare(
            'SELECT `id` FROM `reward_categories` WHERE `id` = :id AND `is_active` = 1 LIMIT 1'
        );
        $stmt->execute(['id' => $categoryId]);
        if ($stmt->fetch() === false) {
            throw new RuntimeException('Kategori reward yang dipilih tidak ditemukan atau sudah dinonaktifkan.');
        }
    }

    private function assertValidLevel(int $levelId): void
    {
        $stmt = $this->pdo->prepare('SELECT `id` FROM `levels` WHERE `id` = :id LIMIT 1');
        $stmt->execute(['id' => $levelId]);
        if ($stmt->fetch() === false) {
            throw new RuntimeException('Level minimum yang dipilih tidak valid.');
        }
    }
}
