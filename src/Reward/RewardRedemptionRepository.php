<?php

declare(strict_types=1);

// Repository buat ngurus penukaran reward (Redeem), verifikasi kode voucher (Used), pembatalan & Refund poin.

class RewardRedemptionRepository
{
    public const VALID_ITEM_STATUSES = [
        'Available',
        'Used',
        'Expired',
        'Cancelled',
    ];

    private const MAX_POINTS_LIMIT = 9223372036854775807;

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Tukar poin dengan sejumlah unit reward dalam 1 transaksi atomik:
     * kunci user & reward -> validasi syarat -> buat header & item berkode unik -> catat Redeem -> kurangi stok.
     */
    public function redeemReward(int $userId, int $rewardId, int $quantity): int
    {
        if ($quantity < 1) {
            throw new RuntimeException('Jumlah unit penukaran minimal 1.');
        }

        try {
            $this->pdo->beginTransaction();

            // 1. Kunci baris user beserta level saat ini
            $stmtUser = $this->pdo->prepare(
                'SELECT `u`.`id`, `u`.`points_balance`, `u`.`level_id`, `l`.`min_total_points` AS `user_level_min`
                 FROM `users` AS `u`
                 INNER JOIN `levels` AS `l` ON `l`.`id` = `u`.`level_id`
                 WHERE `u`.`id` = :user_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtUser->execute(['user_id' => $userId]);
            $user = $stmtUser->fetch();

            if ($user === false) {
                throw new RuntimeException('Akun pengguna tidak ditemukan.');
            }

            // 2. Kunci baris reward untuk mencegah stok jebol saat ditukar bersamaan
            $stmtReward = $this->pdo->prepare(
                'SELECT `r`.*, `ml`.`min_total_points` AS `req_level_min`, `ml`.`name` AS `req_level_name`
                 FROM `rewards` AS `r`
                 LEFT JOIN `levels` AS `ml` ON `ml`.`id` = `r`.`min_level_id`
                 WHERE `r`.`id` = :reward_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtReward->execute(['reward_id' => $rewardId]);
            $reward = $stmtReward->fetch();

            if ($reward === false) {
                throw new RuntimeException('Data reward tidak ditemukan.');
            }
            if ((string) $reward['status'] !== 'Active') {
                throw new RuntimeException('Reward ini sedang tidak aktif untuk ditukarkan.');
            }

            // 3. Cek periode promosi kalau ada
            $nowUtc = $this->nowUtcString();
            if ($reward['starts_at'] !== null && $nowUtc < (string) $reward['starts_at']) {
                throw new RuntimeException('Periode penukaran reward ini belum dimulai.');
            }
            if ($reward['ends_at'] !== null && $nowUtc > (string) $reward['ends_at']) {
                throw new RuntimeException('Periode promosi reward ini sudah berakhir.');
            }

            // 4. Cek level minimum kalau disyaratkan
            if ($reward['min_level_id'] !== null && (int) $user['user_level_min'] < (int) $reward['req_level_min']) {
                throw new RuntimeException('Reward ini memerlukan minimal Level ' . (string) $reward['req_level_name'] . '.');
            }

            // 5. Cek batas maksimal unit per transaksi
            if ($reward['max_quantity_per_redemption'] !== null && $quantity > (int) $reward['max_quantity_per_redemption']) {
                throw new RuntimeException('Maksimal penukaran dalam satu transaksi adalah ' . (int) $reward['max_quantity_per_redemption'] . ' unit.');
            }

            // 6. Cek batas maksimal unit per user (unit yang dibatalkan tidak dihitung)
            if ($reward['max_redemptions_per_user'] !== null) {
                $stmtUsedByUser = $this->pdo->prepare(
                    "SELECT COUNT(*) AS `total`
                     FROM `reward_redemption_items` AS `rri`
                     INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
                     WHERE `rr`.`user_id` = :user_id
                       AND `rr`.`reward_id` = :reward_id
                       AND `rri`.`status` <> 'Cancelled'"
                );
                $stmtUsedByUser->execute([
                    'user_id'   => $userId,
                    'reward_id' => $rewardId,
                ]);
                $alreadyOwned = (int) (($stmtUsedByUser->fetch()['total'] ?? 0));
                $maxPerUser   = (int) $reward['max_redemptions_per_user'];
                if (($alreadyOwned + $quantity) > $maxPerUser) {
                    $sisa = max(0, $maxPerUser - $alreadyOwned);
                    throw new RuntimeException("Batas maksimal kepemilikan per pengguna adalah {$maxPerUser} unit (sisa kuota Anda: {$sisa} unit).");
                }
            }

            // 7. Cek stok reward jika terbatas
            $oldStock = $reward['stock_quantity'] !== null ? (int) $reward['stock_quantity'] : null;
            if ($oldStock !== null && $oldStock < $quantity) {
                throw new RuntimeException($oldStock <= 0 ? 'Maaf, stok reward ini sudah habis.' : "Stok reward tersisa {$oldStock} unit.");
            }

            // 8. Hitung total poin (cek batas dulu sebelum dikali biar aman dari integer overflow) & cek saldo user
            $unitPoints = (int) $reward['points_price'];
            if ($unitPoints <= 0 || $unitPoints > intdiv(self::MAX_POINTS_LIMIT, $quantity)) {
                throw new RuntimeException('Perhitungan total poin penukaran tidak valid.');
            }
            $totalPoints = $unitPoints * $quantity;

            $balanceBefore = (int) $user['points_balance'];
            if ($balanceBefore < $totalPoints) {
                throw new RuntimeException('Saldo poin Anda tidak mencukupi untuk penukaran ini.');
            }
            $balanceAfter = $balanceBefore - $totalPoints;

            // 9. Simpan header transaksi beserta snapshot informasi reward
            $stmtRedemption = $this->pdo->prepare(
                'INSERT INTO `reward_redemptions` (
                    `user_id`, `reward_id`,
                    `reward_name_snapshot`, `reward_type_snapshot`, `reward_image_snapshot`,
                    `unit_points_snapshot`, `terms_conditions_snapshot`,
                    `fulfillment_method_snapshot`, `fulfillment_instructions_snapshot`
                 ) VALUES (
                    :user_id, :reward_id,
                    :name, :type, :image,
                    :unit_points, :terms,
                    :method, :instructions
                 )'
            );
            $stmtRedemption->execute([
                'user_id'      => $userId,
                'reward_id'    => $rewardId,
                'name'         => (string) $reward['name'],
                'type'         => (string) $reward['reward_type'],
                'image'        => (string) $reward['image'],
                'unit_points'  => $unitPoints,
                'terms'        => (string) $reward['terms_conditions'],
                'method'       => (string) $reward['fulfillment_method'],
                'instructions' => $reward['fulfillment_instructions'],
            ]);
            $redemptionId = (int) $this->pdo->lastInsertId();

            // 10. Buat item redemption per unit dengan kode unik & catat histori awal (NULL -> Available)
            $validityDays = max(1, (int) $reward['voucher_validity_days']);
            $expiresAtUtc = (new DateTimeImmutable('now', new DateTimeZone('UTC')))
                ->modify("+{$validityDays} days")
                ->format('Y-m-d H:i:s');

            $stmtInsertItem = $this->pdo->prepare(
                "INSERT INTO `reward_redemption_items` (`redemption_id`, `code`, `expires_at`, `status`)
                 VALUES (:redemption_id, :code, :expires_at, 'Available')"
            );
            $stmtInsertHist = $this->pdo->prepare(
                "INSERT INTO `reward_redemption_item_histories` (`redemption_item_id`, `old_status`, `new_status`, `change_source`, `changed_by`, `reason`)
                 VALUES (:item_id, NULL, 'Available', 'System', NULL, NULL)"
            );

            for ($i = 0; $i < $quantity; $i++) {
                $code = $this->generateUniqueRedemptionCode();
                $stmtInsertItem->execute([
                    'redemption_id' => $redemptionId,
                    'code'          => $code,
                    'expires_at'    => $expiresAtUtc,
                ]);
                $itemId = (int) $this->pdo->lastInsertId();

                $stmtInsertHist->execute(['item_id' => $itemId]);
            }

            // 11. Kurangi saldo poin user & catat transaksi Redeem di points_transactions
            $stmtUpdateBalance = $this->pdo->prepare(
                'UPDATE `users` SET `points_balance` = :balance_after WHERE `id` = :user_id'
            );
            $stmtUpdateBalance->execute([
                'balance_after' => $balanceAfter,
                'user_id'       => $userId,
            ]);

            $desc = mb_substr(sprintf('Penukaran %dx %s', $quantity, (string) $reward['name']), 0, 255);
            $stmtPointsTx = $this->pdo->prepare(
                "INSERT INTO `points_transactions` (
                    `user_id`, `type`, `amount`, `balance_before`, `balance_after`,
                    `description`, `adjusted_by`, `event_registration_id`,
                    `reward_redemption_id`, `reward_redemption_item_id`
                 ) VALUES (
                    :user_id, 'Redeem', :amount, :balance_before, :balance_after,
                    :description, NULL, NULL, :redemption_id, NULL
                 )"
            );
            $stmtPointsTx->execute([
                'user_id'        => $userId,
                'amount'         => -$totalPoints,
                'balance_before' => $balanceBefore,
                'balance_after'  => $balanceAfter,
                'description'    => $desc,
                'redemption_id'  => $redemptionId,
            ]);

            // 12. Kurangi stok reward & catat ke reward_stock_histories kalau stoknya terbatas
            if ($oldStock !== null) {
                $newStock = $oldStock - $quantity;
                $stmtUpdateStock = $this->pdo->prepare(
                    'UPDATE `rewards` SET `stock_quantity` = :new_stock WHERE `id` = :reward_id'
                );
                $stmtUpdateStock->execute([
                    'new_stock' => $newStock,
                    'reward_id' => $rewardId,
                ]);

                $stmtStockHist = $this->pdo->prepare(
                    "INSERT INTO `reward_stock_histories` (`reward_id`, `old_quantity`, `new_quantity`, `change_source`, `changed_by`, `reason`)
                     VALUES (:reward_id, :old_qty, :new_qty, 'Redemption', NULL, :reason)"
                );
                $stmtStockHist->execute([
                    'reward_id' => $rewardId,
                    'old_qty'   => $oldStock,
                    'new_qty'   => $newStock,
                    'reason'    => "Penukaran {$quantity} unit (Redemption #{$redemptionId}).",
                ]);
            }

            $this->pdo->commit();

            return $redemptionId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Verifikasi kode redemption oleh Partner pemilik reward atau Admin (Available -> Used).
     */
    public function verifyRedemptionItem(int $itemId, int $verifierId, string $verifierRole): array
    {
        if (!in_array($verifierRole, ['Partner', 'Admin'], true)) {
            throw new RuntimeException('Anda tidak memiliki kewenangan memverifikasi kode reward.');
        }

        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT
                    `rri`.`id` AS `item_id`,
                    `rri`.`code`,
                    `rri`.`status`,
                    `rri`.`expires_at`,
                    `rr`.`reward_id`,
                    `rr`.`reward_name_snapshot`,
                    `r`.`created_by` AS `reward_creator_id`
                 FROM `reward_redemption_items` AS `rri`
                 INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
                 INNER JOIN `rewards` AS `r` ON `r`.`id` = `rr`.`reward_id`
                 WHERE `rri`.`id` = :item_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtLock->execute(['item_id' => $itemId]);
            $row = $stmtLock->fetch();

            if ($row === false) {
                throw new RuntimeException('Data kode voucher reward tidak ditemukan.');
            }

            if ($verifierRole === 'Partner' && (int) $row['reward_creator_id'] !== $verifierId) {
                throw new RuntimeException('Mitra hanya dapat memverifikasi kode untuk reward miliknya sendiri.');
            }

            if ((string) $row['status'] !== 'Available') {
                throw new RuntimeException('Kode voucher ini sudah tidak bisa dipakai (status saat ini: ' . redemption_item_status_label((string) $row['status']) . ').');
            }

            // Cek apakah kode sudah melewati expires_at; kalau ya, tandai Expired dulu lalu tolak verifikasi
            if ($this->nowUtcString() > (string) $row['expires_at']) {
                $stmtExpire = $this->pdo->prepare(
                    "UPDATE `reward_redemption_items` SET `status` = 'Expired' WHERE `id` = :id"
                );
                $stmtExpire->execute(['id' => $itemId]);

                $stmtExpHist = $this->pdo->prepare(
                    "INSERT INTO `reward_redemption_item_histories` (`redemption_item_id`, `old_status`, `new_status`, `change_source`, `changed_by`, `reason`)
                     VALUES (:item_id, 'Available', 'Expired', 'System', NULL, 'Kode melewati masa berlaku saat pemeriksaan.')"
                );
                $stmtExpHist->execute(['item_id' => $itemId]);

                $this->pdo->commit();
                throw new RuntimeException('Kode voucher ini sudah melewati masa berlaku (kedaluwarsa) dan tidak dapat digunakan.');
            }

            $stmtUse = $this->pdo->prepare(
                "UPDATE `reward_redemption_items` SET `status` = 'Used' WHERE `id` = :id"
            );
            $stmtUse->execute(['id' => $itemId]);

            // Catat riwayat perubahan status jadi terpakai (pakai sumber 'Partner' sesuai aturan tabel riwayat)
            $stmtHist = $this->pdo->prepare(
                "INSERT INTO `reward_redemption_item_histories` (`redemption_item_id`, `old_status`, `new_status`, `change_source`, `changed_by`, `reason`)
                 VALUES (:item_id, 'Available', 'Used', 'Partner', :changed_by, NULL)"
            );
            $stmtHist->execute([
                'item_id'    => $itemId,
                'changed_by' => $verifierId,
            ]);

            $this->pdo->commit();

            return [
                'code'        => (string) $row['code'],
                'reward_name' => (string) $row['reward_name_snapshot'],
            ];
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Batalkan item redemption (Available/Expired -> Cancelled) + kembalikan poin (Refund) & stok reward.
     * Hanya boleh dilakukan oleh pemilik item (User) atau Admin (wajib sertakan alasan).
     */
    public function cancelRedemptionItem(
        int $itemId,
        int $actorId,
        string $actorRole,
        ?string $reason = null
    ): array {
        if (!in_array($actorRole, ['User', 'Admin'], true)) {
            throw new RuntimeException('Hanya pemilik voucher atau Admin yang dapat membatalkan item penukaran.');
        }

        $cleanReason = trim((string) $reason);
        if ($actorRole === 'Admin') {
            if ($cleanReason === '' || mb_strlen($cleanReason) < 5) {
                throw new RuntimeException('Alasan pembatalan oleh Admin wajib diisi (minimal 5 karakter).');
            }
            $cleanReason = mb_substr($cleanReason, 0, 255);
        } else {
            $cleanReason = $cleanReason !== '' ? mb_substr($cleanReason, 0, 255) : 'Dibatalkan oleh pengguna.';
        }

        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT
                    `rri`.`id` AS `item_id`,
                    `rri`.`code`,
                    `rri`.`status` AS `item_status`,
                    `rr`.`id` AS `redemption_id`,
                    `rr`.`user_id` AS `owner_id`,
                    `rr`.`reward_id`,
                    `rr`.`reward_name_snapshot`,
                    `rr`.`unit_points_snapshot`
                 FROM `reward_redemption_items` AS `rri`
                 INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
                 WHERE `rri`.`id` = :item_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtLock->execute(['item_id' => $itemId]);
            $item = $stmtLock->fetch();

            if ($item === false) {
                throw new RuntimeException('Data item penukaran tidak ditemukan.');
            }

            $ownerId = (int) $item['owner_id'];
            if ($actorRole === 'User' && $ownerId !== $actorId) {
                throw new RuntimeException('Anda tidak memiliki izin untuk membatalkan kode voucher ini.');
            }

            $oldStatus = (string) $item['item_status'];
            if (!in_array($oldStatus, ['Available', 'Expired'], true)) {
                throw new RuntimeException('Item yang sudah berstatus ' . $oldStatus . ' tidak dapat dibatalkan.');
            }

            // Pastikan item ini belum pernah menghasilkan transaksi Refund sebelumnya
            $stmtCheckRefund = $this->pdo->prepare(
                'SELECT `id` FROM `points_transactions` WHERE `reward_redemption_item_id` = :item_id LIMIT 1'
            );
            $stmtCheckRefund->execute(['item_id' => $itemId]);
            if ($stmtCheckRefund->fetch() !== false) {
                throw new RuntimeException('Item penukaran ini sudah pernah mendapatkan pengembalian poin.');
            }

            // Kunci baris user untuk pengembalian poin (Refund)
            $stmtUser = $this->pdo->prepare(
                'SELECT `id`, `points_balance` FROM `users` WHERE `id` = :user_id LIMIT 1 FOR UPDATE'
            );
            $stmtUser->execute(['user_id' => $ownerId]);
            $userRow = $stmtUser->fetch();
            if ($userRow === false) {
                throw new RuntimeException('Data pengguna penerima refund tidak ditemukan.');
            }

            $refundAmount  = (int) $item['unit_points_snapshot'];
            $balanceBefore = (int) $userRow['points_balance'];
            if ($balanceBefore > self::MAX_POINTS_LIMIT - $refundAmount) {
                throw new RuntimeException('Saldo poin pengguna melebihi batas operasional sistem.');
            }
            $balanceAfter = $balanceBefore + $refundAmount;

            // 1. Ubah status item menjadi Cancelled & catat histori
            $stmtCancel = $this->pdo->prepare(
                "UPDATE `reward_redemption_items` SET `status` = 'Cancelled' WHERE `id` = :id"
            );
            $stmtCancel->execute(['id' => $itemId]);

            $changeSource = $actorRole === 'Admin' ? 'Admin' : 'User';
            $stmtHist     = $this->pdo->prepare(
                "INSERT INTO `reward_redemption_item_histories` (`redemption_item_id`, `old_status`, `new_status`, `change_source`, `changed_by`, `reason`)
                 VALUES (:item_id, :old_status, 'Cancelled', :change_source, :changed_by, :reason)"
            );
            $stmtHist->execute([
                'item_id'       => $itemId,
                'old_status'    => $oldStatus,
                'change_source' => $changeSource,
                'changed_by'    => $actorId,
                'reason'        => $cleanReason,
            ]);

            // 2. Kembalikan poin ke user & catat transaksi Refund di points_transactions
            $stmtUpdateBalance = $this->pdo->prepare(
                'UPDATE `users` SET `points_balance` = :balance_after WHERE `id` = :user_id'
            );
            $stmtUpdateBalance->execute([
                'balance_after' => $balanceAfter,
                'user_id'       => $ownerId,
            ]);

            $refundDesc = mb_substr('Refund pembatalan kode ' . (string) $item['code'] . ' (' . (string) $item['reward_name_snapshot'] . ')', 0, 255);
            $stmtRefund = $this->pdo->prepare(
                "INSERT INTO `points_transactions` (
                    `user_id`, `type`, `amount`, `balance_before`, `balance_after`,
                    `description`, `adjusted_by`, `event_registration_id`,
                    `reward_redemption_id`, `reward_redemption_item_id`
                 ) VALUES (
                    :user_id, 'Refund', :amount, :balance_before, :balance_after,
                    :description, NULL, NULL, NULL, :item_id
                 )"
            );
            $stmtRefund->execute([
                'user_id'        => $ownerId,
                'amount'         => $refundAmount,
                'balance_before' => $balanceBefore,
                'balance_after'  => $balanceAfter,
                'description'    => $refundDesc,
                'item_id'        => $itemId,
            ]);

            // 3. Kembalikan stok +1 jika reward memiliki stok terbatas
            $rewardId   = (int) $item['reward_id'];
            $stmtReward = $this->pdo->prepare(
                'SELECT `id`, `stock_quantity` FROM `rewards` WHERE `id` = :reward_id LIMIT 1 FOR UPDATE'
            );
            $stmtReward->execute(['reward_id' => $rewardId]);
            $rewardRow = $stmtReward->fetch();

            if ($rewardRow !== false && $rewardRow['stock_quantity'] !== null) {
                $oldStock = (int) $rewardRow['stock_quantity'];
                $newStock = $oldStock + 1;

                $stmtRestoreStock = $this->pdo->prepare(
                    'UPDATE `rewards` SET `stock_quantity` = :new_stock WHERE `id` = :reward_id'
                );
                $stmtRestoreStock->execute([
                    'new_stock' => $newStock,
                    'reward_id' => $rewardId,
                ]);

                $stmtStockHist = $this->pdo->prepare(
                    "INSERT INTO `reward_stock_histories` (`reward_id`, `old_quantity`, `new_quantity`, `change_source`, `changed_by`, `reason`)
                     VALUES (:reward_id, :old_qty, :new_qty, 'Cancellation', NULL, :reason)"
                );
                $stmtStockHist->execute([
                    'reward_id' => $rewardId,
                    'old_qty'   => $oldStock,
                    'new_qty'   => $newStock,
                    'reason'    => 'Pengembalian stok dari pembatalan kode ' . (string) $item['code'] . '.',
                ]);
            }

            $this->pdo->commit();

            return [
                'code'          => (string) $item['code'],
                'refund_points' => $refundAmount,
            ];
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Ambil jumlah item penukaran milik Volunteer per status
    public function getVolunteerItemCounts(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `rri`.`status`, COUNT(*) AS `total`
             FROM `reward_redemption_items` AS `rri`
             INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
             WHERE `rr`.`user_id` = :user_id
             GROUP BY `rri`.`status`'
        );
        $stmt->execute(['user_id' => $userId]);

        return $this->mapItemCounts($stmt->fetchAll());
    }

    // Ambil daftar voucher/item penukaran milik Volunteer
    public function getVolunteerRedemptionItems(int $userId, ?string $statusFilter = null): array
    {
        $sql = "SELECT
                    `rri`.`id` AS `item_id`,
                    `rri`.`redemption_id`,
                    `rri`.`code`,
                    `rri`.`expires_at`,
                    `rri`.`status` AS `item_status`,
                    `rri`.`created_at` AS `redeemed_at`,
                    `rr`.`reward_id`,
                    `rr`.`reward_name_snapshot`,
                    `rr`.`reward_type_snapshot`,
                    `rr`.`reward_image_snapshot`,
                    `rr`.`unit_points_snapshot`,
                    `rr`.`terms_conditions_snapshot`,
                    `rr`.`fulfillment_method_snapshot`,
                    `rr`.`fulfillment_instructions_snapshot`,
                    COALESCE(NULLIF(TRIM(`pp`.`business_name`), ''), NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `provider_name`
                FROM `reward_redemption_items` AS `rri`
                INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
                INNER JOIN `rewards` AS `r` ON `r`.`id` = `rr`.`reward_id`
                INNER JOIN `users` AS `u` ON `u`.`id` = `r`.`created_by`
                LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `r`.`created_by`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `r`.`created_by`
                WHERE `rr`.`user_id` = :user_id";

        $params = ['user_id' => $userId];
        if ($statusFilter !== null && in_array($statusFilter, self::VALID_ITEM_STATUSES, true)) {
            $sql .= ' AND `rri`.`status` = :status';
            $params['status'] = $statusFilter;
        }

        $sql .= " ORDER BY CASE WHEN `rri`.`status` = 'Available' THEN 0 ELSE 1 END ASC, `rri`.`id` DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Hitung jumlah kode penukaran untuk reward milik Partner tertentu
    public function getItemCountsForPartner(int $partnerUserId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `rri`.`status`, COUNT(*) AS `total`
             FROM `reward_redemption_items` AS `rri`
             INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
             INNER JOIN `rewards` AS `r` ON `r`.`id` = `rr`.`reward_id`
             WHERE `r`.`created_by` = :partner_id
             GROUP BY `rri`.`status`'
        );
        $stmt->execute(['partner_id' => $partnerUserId]);

        return $this->mapItemCounts($stmt->fetchAll());
    }

    // Ambil daftar kode voucher reward milik Partner (hanya reward miliknya sendiri, tanpa saldo poin user)
    public function getItemsForPartner(int $partnerUserId, ?string $statusFilter = null, string $searchCode = ''): array
    {
        $sql = "SELECT
                    `rri`.`id` AS `item_id`,
                    `rri`.`code`,
                    `rri`.`expires_at`,
                    `rri`.`status` AS `item_status`,
                    `rri`.`created_at` AS `redeemed_at`,
                    `rri`.`updated_at`,
                    `rr`.`reward_name_snapshot`,
                    `rr`.`reward_type_snapshot`,
                    `rr`.`unit_points_snapshot`,
                    COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `redeemer_name`,
                    `u`.`email` AS `redeemer_email`
                FROM `reward_redemption_items` AS `rri`
                INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
                INNER JOIN `rewards` AS `r` ON `r`.`id` = `rr`.`reward_id`
                INNER JOIN `users` AS `u` ON `u`.`id` = `rr`.`user_id`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
                WHERE `r`.`created_by` = :partner_id";

        $params = ['partner_id' => $partnerUserId];
        if ($statusFilter !== null && in_array($statusFilter, self::VALID_ITEM_STATUSES, true)) {
            $sql .= ' AND `rri`.`status` = :status';
            $params['status'] = $statusFilter;
        }

        $cleanCode = trim($searchCode);
        if ($cleanCode !== '') {
            $sql .= ' AND (`rri`.`code` LIKE :q1 OR `rr`.`reward_name_snapshot` LIKE :q2)';
            $like = '%' . $cleanCode . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
        }

        $sql .= " ORDER BY CASE WHEN `rri`.`status` = 'Available' THEN 0 ELSE 1 END ASC, `rri`.`id` DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Hitung jumlah kode penukaran untuk halaman Admin (resmi atau moderasi semua)
    public function getItemCountsForAdmin(string $scope = 'official'): array
    {
        $sql = "SELECT `rri`.`status`, COUNT(*) AS `total`
                FROM `reward_redemption_items` AS `rri`
                INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
                INNER JOIN `rewards` AS `r` ON `r`.`id` = `rr`.`reward_id`
                INNER JOIN `users` AS `cu` ON `cu`.`id` = `r`.`created_by`
                INNER JOIN `roles` AS `cr` ON `cr`.`id` = `cu`.`role_id`";

        if ($scope === 'official') {
            $sql .= " WHERE `cr`.`name` = 'Admin'";
        }
        $sql .= ' GROUP BY `rri`.`status`';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $this->mapItemCounts($stmt->fetchAll());
    }

    // Ambil daftar kode voucher untuk halaman verifikasi & moderasi Admin
    public function getItemsForAdmin(?string $statusFilter = null, string $searchCode = '', string $scope = 'official'): array
    {
        $sql = "SELECT
                    `rri`.`id` AS `item_id`,
                    `rri`.`code`,
                    `rri`.`expires_at`,
                    `rri`.`status` AS `item_status`,
                    `rri`.`created_at` AS `redeemed_at`,
                    `rri`.`updated_at`,
                    `rr`.`reward_name_snapshot`,
                    `rr`.`reward_type_snapshot`,
                    `rr`.`unit_points_snapshot`,
                    `cr`.`name` AS `provider_role`,
                    COALESCE(NULLIF(TRIM(`pp`.`business_name`), ''), NULLIF(TRIM(`cup`.`full_name`), ''), `cu`.`email`) AS `provider_name`,
                    COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `redeemer_name`,
                    `u`.`email` AS `redeemer_email`
                FROM `reward_redemption_items` AS `rri`
                INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
                INNER JOIN `rewards` AS `r` ON `r`.`id` = `rr`.`reward_id`
                INNER JOIN `users` AS `cu` ON `cu`.`id` = `r`.`created_by`
                INNER JOIN `roles` AS `cr` ON `cr`.`id` = `cu`.`role_id`
                LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `cu`.`id`
                LEFT JOIN `user_profiles` AS `cup` ON `cup`.`user_id` = `cu`.`id`
                INNER JOIN `users` AS `u` ON `u`.`id` = `rr`.`user_id`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
                WHERE 1=1";

        $params = [];
        if ($scope === 'official') {
            $sql .= " AND `cr`.`name` = 'Admin'";
        }
        if ($statusFilter !== null && in_array($statusFilter, self::VALID_ITEM_STATUSES, true)) {
            $sql .= ' AND `rri`.`status` = :status';
            $params['status'] = $statusFilter;
        }

        $cleanCode = trim($searchCode);
        if ($cleanCode !== '') {
            $sql .= ' AND (`rri`.`code` LIKE :q1 OR `rr`.`reward_name_snapshot` LIKE :q2)';
            $like = '%' . $cleanCode . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
        }

        $sql .= " ORDER BY CASE WHEN `rri`.`status` = 'Available' THEN 0 ELSE 1 END ASC, `rri`.`id` DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    private function generateUniqueRedemptionCode(): string
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $random = strtoupper(bin2hex(random_bytes(4)));
            $code   = 'TRN-' . substr($random, 0, 4) . '-' . substr($random, 4, 4);

            $stmtCheck = $this->pdo->prepare(
                'SELECT `id` FROM `reward_redemption_items` WHERE `code` = :code LIMIT 1'
            );
            $stmtCheck->execute(['code' => $code]);
            if ($stmtCheck->fetch() === false) {
                return $code;
            }
        }

        return 'TRN-' . strtoupper(bin2hex(random_bytes(6)));
    }

    private function mapItemCounts(array $rows): array
    {
        $counts = [
            'total'     => 0,
            'Available' => 0,
            'Used'      => 0,
            'Expired'   => 0,
            'Cancelled' => 0,
        ];

        foreach ($rows as $row) {
            $st = (string) $row['status'];
            if (isset($counts[$st])) {
                $counts[$st] = (int) $row['total'];
                $counts['total'] += (int) $row['total'];
            }
        }

        return $counts;
    }

    private function nowUtcString(): string
    {
        return (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
    }
}
