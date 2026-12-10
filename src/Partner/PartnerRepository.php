<?php

declare(strict_types=1);

// Repository buat ngurus data mitra (Partner): pendaftaran mitra, persetujuan admin, dan statistik dasbor Partner.

class PartnerRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Ambil data profil usaha milik user dari tabel partner_profiles
    public function findProfileByUserId(int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `user_id`, `business_name`, `description`, `logo`, `address`,
                    `village`, `district`, `city`, `province`, `postal_code`,
                    `website_url`, `social_media_url`, `created_at`, `updated_at`
             FROM `partner_profiles`
             WHERE `user_id` = :user_id
             LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    // Ambil pengajuan mitra paling baru milik user dari tabel partner_applications
    public function findLatestApplicationByUserId(int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `id`, `user_id`, `status`, `reviewed_by`, `reviewed_at`,
                    `rejection_reason`, `created_at`, `updated_at`
             FROM `partner_applications`
             WHERE `user_id` = :user_id
             ORDER BY `id` DESC
             LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    // Cek status pendaftaran mitra user (belum daftar, pending, ditolak, atau sudah disetujui)
    public function getOnboardingContext(int $userId): array
    {
        $stmtUser = $this->pdo->prepare(
            'SELECT `u`.`account_type`, `r`.`name` AS `role_name`
             FROM `users` AS `u`
             INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
             WHERE `u`.`id` = :user_id
             LIMIT 1'
        );
        $stmtUser->execute(['user_id' => $userId]);
        $userRow = $stmtUser->fetch();

        if ($userRow === false) {
            throw new RuntimeException('Data akun pengguna tidak ditemukan.');
        }

        $roleName    = (string) $userRow['role_name'];
        $accountType = (string) $userRow['account_type'];
        $profile     = $this->findProfileByUserId($userId);
        $application = $this->findLatestApplicationByUserId($userId);

        // Kalau role user sudah berubah jadi Partner, statusnya langsung dianggap disetujui
        if ($roleName === 'Partner') {
            $status = 'approved';
        } elseif ($application !== null) {
            $status = match ((string) $application['status']) {
                'Pending'  => 'pending',
                'Rejected' => 'rejected',
                'Approved' => 'approved',
                default    => 'not_submitted',
            };
        } else {
            $status = 'not_submitted';
        }

        return [
            'status'       => $status,
            'role_name'    => $roleName,
            'account_type' => $accountType,
            'profile'      => $profile,
            'application'  => $application,
        ];
    }

    // Simpan profil usaha dan buat pengajuan mitra baru berstatus Pending dalam satu transaksi
    public function submitApplication(int $userId, array $profileData): int
    {
        try {
            // Mulai transaksi database biar kalau ada yang gagal, profil dan pengajuan nggak tersimpan setengah
            $this->pdo->beginTransaction();

            // Kunci baris user dulu buat mastiin cuma akun business ber-role User yang bisa daftar mitra
            $stmtUser = $this->pdo->prepare(
                'SELECT `u`.`account_type`, `r`.`name` AS `role_name`
                 FROM `users` AS `u`
                 INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
                 WHERE `u`.`id` = :user_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtUser->execute(['user_id' => $userId]);
            $userRow = $stmtUser->fetch();

            if ($userRow === false) {
                throw new RuntimeException('Akun pengguna tidak ditemukan.');
            }

            if ((string) $userRow['account_type'] !== 'business' || (string) $userRow['role_name'] !== 'User') {
                throw new RuntimeException('Hanya akun bisnis dengan role User yang dapat mengajukan permohonan mitra.');
            }

            // Tolak kalau masih ada pengajuan mitra sebelumnya yang belum diperiksa admin
            $stmtPending = $this->pdo->prepare(
                'SELECT `id` FROM `partner_applications`
                 WHERE `user_id` = :user_id AND `status` = :status
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtPending->execute([
                'user_id' => $userId,
                'status'  => 'Pending',
            ]);

            if ($stmtPending->fetch() !== false) {
                throw new RuntimeException('Anda masih memiliki pengajuan mitra yang sedang menunggu peninjauan.');
            }

            // Simpan atau perbarui profil usaha (logo lama tetap dipertahankan kalau sudah ada)
            $stmtProfile = $this->pdo->prepare(
                'INSERT INTO `partner_profiles` (
                    `user_id`, `business_name`, `description`, `address`, `village`,
                    `district`, `city`, `province`, `postal_code`, `website_url`, `social_media_url`
                 ) VALUES (
                    :user_id, :business_name, :description, :address, :village,
                    :district, :city, :province, :postal_code, :website_url, :social_media_url
                 )
                 ON DUPLICATE KEY UPDATE
                    `business_name`    = VALUES(`business_name`),
                    `description`      = VALUES(`description`),
                    `address`          = VALUES(`address`),
                    `village`          = VALUES(`village`),
                    `district`         = VALUES(`district`),
                    `city`             = VALUES(`city`),
                    `province`         = VALUES(`province`),
                    `postal_code`      = VALUES(`postal_code`),
                    `website_url`      = VALUES(`website_url`),
                    `social_media_url` = VALUES(`social_media_url`)'
            );
            $stmtProfile->execute([
                'user_id'          => $userId,
                'business_name'    => $profileData['business_name'],
                'description'      => $profileData['description'],
                'address'          => $profileData['address'],
                'village'          => $profileData['village'],
                'district'         => $profileData['district'],
                'city'             => $profileData['city'],
                'province'         => $profileData['province'],
                'postal_code'      => $profileData['postal_code'],
                'website_url'      => $profileData['website_url'],
                'social_media_url' => $profileData['social_media_url'],
            ]);

            // Kalau daftar ulang setelah ditolak, tetap bikin baris baru biar riwayat pengajuannya tersimpan
            $stmtApplication = $this->pdo->prepare(
                'INSERT INTO `partner_applications` (`user_id`, `status`)
                 VALUES (:user_id, :status)'
            );
            $stmtApplication->execute([
                'user_id' => $userId,
                'status'  => 'Pending',
            ]);

            $applicationId = (int) $this->pdo->lastInsertId();

            $this->pdo->commit();

            return $applicationId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Ambil daftar pengajuan mitra buat halaman Admin (yang Pending ditaruh paling atas)
    public function getAllApplicationsForAdmin(?string $statusFilter = null): array
    {
        $sql = 'SELECT
                    `pa`.`id`,
                    `pa`.`user_id`,
                    `pa`.`status`,
                    `pa`.`reviewed_by`,
                    `pa`.`reviewed_at`,
                    `pa`.`rejection_reason`,
                    `pa`.`created_at`,
                    `pa`.`updated_at`,
                    `u`.`email` AS `applicant_email`,
                    `u`.`account_type` AS `applicant_account_type`,
                    `up`.`full_name` AS `applicant_name`,
                    `pp`.`business_name`,
                    `pp`.`description`,
                    `pp`.`logo`,
                    `pp`.`address`,
                    `pp`.`village`,
                    `pp`.`district`,
                    `pp`.`city`,
                    `pp`.`province`,
                    `pp`.`postal_code`,
                    `pp`.`website_url`,
                    `pp`.`social_media_url`,
                    `ru`.`email` AS `reviewer_email`,
                    `rp`.`full_name` AS `reviewer_name`
                FROM `partner_applications` AS `pa`
                INNER JOIN `users` AS `u` ON `u`.`id` = `pa`.`user_id`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `pa`.`user_id`
                LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `pa`.`user_id`
                LEFT JOIN `users` AS `ru` ON `ru`.`id` = `pa`.`reviewed_by`
                LEFT JOIN `user_profiles` AS `rp` ON `rp`.`user_id` = `pa`.`reviewed_by`';

        $params        = [];
        $allowedStatus = ['Pending', 'Approved', 'Rejected'];
        if ($statusFilter !== null && in_array($statusFilter, $allowedStatus, true)) {
            $sql .= ' WHERE `pa`.`status` = :status';
            $params['status'] = $statusFilter;
        }

        $sql .= " ORDER BY CASE WHEN `pa`.`status` = 'Pending' THEN 0 ELSE 1 END ASC, `pa`.`created_at` DESC, `pa`.`id` DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Hitung jumlah pengajuan mitra per status (Pending, Approved, Rejected, dan Total)
    public function getApplicationCountsForAdmin(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `status`, COUNT(*) AS `total` FROM `partner_applications` GROUP BY `status`'
        );
        $stmt->execute();

        $counts = [
            'pending'  => 0,
            'approved' => 0,
            'rejected' => 0,
            'total'    => 0,
        ];

        foreach ($stmt->fetchAll() as $row) {
            $total = (int) $row['total'];
            $counts['total'] += $total;

            match ((string) $row['status']) {
                'Pending'  => $counts['pending'] = $total,
                'Approved' => $counts['approved'] = $total,
                'Rejected' => $counts['rejected'] = $total,
                default    => null,
            };
        }

        return $counts;
    }

    // Setujui pengajuan mitra dan langsung naikkan role pendaftar jadi Partner
    public function approveApplication(int $applicationId, int $adminUserId): void
    {
        try {
            // Mulai transaksi biar status pengajuan dan perubahan role user berubah barengan
            $this->pdo->beginTransaction();

            // Kunci baris pengajuan dengan FOR UPDATE biar nggak bentrok kalau 2 admin proses bersamaan
            $stmtApp = $this->pdo->prepare(
                'SELECT `id`, `user_id`, `status`
                 FROM `partner_applications`
                 WHERE `id` = :id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtApp->execute(['id' => $applicationId]);
            $appRow = $stmtApp->fetch();

            if ($appRow === false) {
                throw new RuntimeException('Data pengajuan mitra tidak ditemukan.');
            }

            if ((string) $appRow['status'] !== 'Pending') {
                throw new RuntimeException('Pengajuan mitra ini sudah diproses sebelumnya dan tidak dapat diubah lagi.');
            }

            $applicantUserId = (int) $appRow['user_id'];

            // Pastikan akun pendaftar masih bertipe business sebelum dinaikkan jadi Partner
            $stmtUserCheck = $this->pdo->prepare(
                'SELECT `account_type` FROM `users` WHERE `id` = :user_id LIMIT 1 FOR UPDATE'
            );
            $stmtUserCheck->execute(['user_id' => $applicantUserId]);
            $userRow = $stmtUserCheck->fetch();

            if ($userRow === false || (string) $userRow['account_type'] !== 'business') {
                throw new RuntimeException('Akun pendaftar tidak valid atau bukan akun bisnis.');
            }

            $stmtRole = $this->pdo->prepare('SELECT `id` FROM `roles` WHERE `name` = :name LIMIT 1');
            $stmtRole->execute(['name' => 'Partner']);
            $roleRow = $stmtRole->fetch();

            if ($roleRow === false) {
                throw new RuntimeException('Role Partner belum tersedia di database.');
            }

            $partnerRoleId = (int) $roleRow['id'];

            $stmtUpdateApp = $this->pdo->prepare(
                'UPDATE `partner_applications`
                 SET `status` = :status,
                     `reviewed_by` = :reviewed_by,
                     `reviewed_at` = UTC_TIMESTAMP(),
                     `rejection_reason` = NULL
                 WHERE `id` = :id'
            );
            $stmtUpdateApp->execute([
                'status'      => 'Approved',
                'reviewed_by' => $adminUserId,
                'id'          => $applicationId,
            ]);

            $stmtUpdateUser = $this->pdo->prepare(
                'UPDATE `users` SET `role_id` = :role_id WHERE `id` = :user_id'
            );
            $stmtUpdateUser->execute([
                'role_id' => $partnerRoleId,
                'user_id' => $applicantUserId,
            ]);

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Tolak pengajuan mitra sambil menyimpan alasan penolakannya dari Admin
    public function rejectApplication(int $applicationId, int $adminUserId, string $rejectionReason): void
    {
        try {
            // Mulai transaksi biar data penolakan tersimpan rapi
            $this->pdo->beginTransaction();

            // Kunci baris pengajuan dengan FOR UPDATE biar nggak bentrok kalau 2 admin proses bersamaan
            $stmtApp = $this->pdo->prepare(
                'SELECT `id`, `user_id`, `status`
                 FROM `partner_applications`
                 WHERE `id` = :id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtApp->execute(['id' => $applicationId]);
            $appRow = $stmtApp->fetch();

            if ($appRow === false) {
                throw new RuntimeException('Data pengajuan mitra tidak ditemukan.');
            }

            if ((string) $appRow['status'] !== 'Pending') {
                throw new RuntimeException('Pengajuan mitra ini sudah diproses sebelumnya dan tidak dapat diubah lagi.');
            }

            $stmtUpdateApp = $this->pdo->prepare(
                'UPDATE `partner_applications`
                 SET `status` = :status,
                     `reviewed_by` = :reviewed_by,
                     `reviewed_at` = UTC_TIMESTAMP(),
                     `rejection_reason` = :rejection_reason
                 WHERE `id` = :id'
            );
            $stmtUpdateApp->execute([
                'status'           => 'Rejected',
                'reviewed_by'      => $adminUserId,
                'rejection_reason' => $rejectionReason,
                'id'               => $applicationId,
            ]);

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Ambil angka statistik utama buat dasbor Partner yang sudah aktif
    public function getPartnerActiveStats(int $userId): array
    {
        $stmtEvents = $this->pdo->prepare(
            "SELECT
                COUNT(*) AS `total_events`,
                COALESCE(SUM(CASE WHEN `status` = 'Published' THEN 1 ELSE 0 END), 0) AS `published_events`,
                COALESCE(SUM(CASE WHEN `status` = 'Pending' THEN 1 ELSE 0 END), 0) AS `pending_events`,
                COALESCE(SUM(CASE WHEN `status` = 'Completed' THEN 1 ELSE 0 END), 0) AS `completed_events`
             FROM `events`
             WHERE `created_by` = :user_id"
        );
        $stmtEvents->execute(['user_id' => $userId]);
        $eventStats = $stmtEvents->fetch() ?: [];

        $stmtSubmissions = $this->pdo->prepare(
            "SELECT COUNT(*) AS `total`
             FROM `event_attendance_submissions` AS `eas`
             INNER JOIN `event_registrations` AS `er` ON `er`.`id` = `eas`.`registration_id`
             INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
             WHERE `e`.`created_by` = :user_id AND `eas`.`status` = 'Pending'"
        );
        $stmtSubmissions->execute(['user_id' => $userId]);
        $pendingSubmissions = (int) (($stmtSubmissions->fetch()['total'] ?? 0));

        $stmtRewards = $this->pdo->prepare(
            "SELECT
                (SELECT COUNT(*) FROM `rewards` WHERE `created_by` = :u1 AND `status` = 'Active') AS `active_rewards`,
                (SELECT COUNT(*)
                 FROM `reward_redemption_items` AS `rri`
                 INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
                 INNER JOIN `rewards` AS `r` ON `r`.`id` = `rr`.`reward_id`
                 WHERE `r`.`created_by` = :u2 AND `rri`.`status` = 'Used') AS `used_items`"
        );
        $stmtRewards->execute(['u1' => $userId, 'u2' => $userId]);
        $rewardStats = $stmtRewards->fetch() ?: [];

        return [
            'total_events'              => (int) ($eventStats['total_events'] ?? 0),
            'published_events'          => (int) ($eventStats['published_events'] ?? 0),
            'pending_events'            => (int) ($eventStats['pending_events'] ?? 0),
            'completed_events'          => (int) ($eventStats['completed_events'] ?? 0),
            'pending_submissions_count' => $pendingSubmissions,
            'active_rewards_count'      => (int) ($rewardStats['active_rewards'] ?? 0),
            'used_reward_items_count'   => (int) ($rewardStats['used_items'] ?? 0),
        ];
    }

    // Ambil daftar bukti kehadiran peserta yang masih menunggu diperiksa mitra
    public function getPendingAttendanceSubmissions(int $userId, int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                `eas`.`id`,
                `eas`.`attempt_number`,
                `eas`.`proof_image`,
                `eas`.`status`,
                `eas`.`created_at`,
                `e`.`title` AS `event_title`,
                COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `participant_name`
             FROM `event_attendance_submissions` AS `eas`
             INNER JOIN `event_registrations` AS `er` ON `er`.`id` = `eas`.`registration_id`
             INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
             INNER JOIN `users` AS `u` ON `u`.`id` = `er`.`user_id`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
             WHERE `e`.`created_by` = :user_id
               AND `eas`.`status` = 'Pending'
             ORDER BY `eas`.`created_at` ASC, `eas`.`id` ASC
             LIMIT :limit"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Ambil riwayat kode reward milik mitra yang sudah dipakai peserta
    public function getRecentVerifiedRewardCodes(int $userId, int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                `rri`.`id`,
                `rri`.`code`,
                `rri`.`status`,
                `rri`.`updated_at`,
                `rr`.`reward_name_snapshot`
             FROM `reward_redemption_items` AS `rri`
             INNER JOIN `reward_redemptions` AS `rr` ON `rr`.`id` = `rri`.`redemption_id`
             INNER JOIN `rewards` AS `r` ON `r`.`id` = `rr`.`reward_id`
             WHERE `r`.`created_by` = :user_id
               AND `rri`.`status` = 'Used'
             ORDER BY `rri`.`updated_at` DESC, `rri`.`id` DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Ambil daftar event terbaru milik mitra beserta jumlah pesertanya
    public function getPartnerEvents(int $userId, int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                `e`.`id`,
                `e`.`title`,
                `e`.`start_at`,
                `e`.`timezone`,
                `e`.`quota`,
                `e`.`status`,
                (
                    SELECT COUNT(*)
                    FROM `event_registrations` AS `er`
                    WHERE `er`.`event_id` = `e`.`id`
                      AND `er`.`status` IN ('Registered', 'Completed')
                ) AS `participants_count`,
                (
                    SELECT `evr`.`rejection_reason`
                    FROM `event_reviews` AS `evr`
                    WHERE `evr`.`event_id` = `e`.`id` AND `evr`.`status` = 'Rejected'
                    ORDER BY `evr`.`id` DESC
                    LIMIT 1
                ) AS `rejection_reason`
             FROM `events` AS `e`
             WHERE `e`.`created_by` = :user_id
             ORDER BY `e`.`created_at` DESC, `e`.`id` DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Ambil daftar reward terbaru yang dibuat oleh mitra
    public function getPartnerRewards(int $userId, int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                `id`,
                `name`,
                `reward_type`,
                `points_price`,
                `stock_quantity`,
                `status`
             FROM `rewards`
             WHERE `created_by` = :user_id
             ORDER BY `created_at` DESC, `id` DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Ambil data lengkap profil usaha mitra buat halaman Edit Profil Mitra oleh Admin
    public function findPartnerProfileForAdmin(int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                `u`.`id` AS `user_id`,
                `u`.`email`,
                `u`.`phone_number`,
                `u`.`account_type`,
                `r`.`name` AS `role_name`,
                `up`.`full_name` AS `owner_name`,
                `pp`.`business_name`,
                `pp`.`description`,
                `pp`.`logo`,
                `pp`.`address`,
                `pp`.`village`,
                `pp`.`district`,
                `pp`.`city`,
                `pp`.`province`,
                `pp`.`postal_code`,
                `pp`.`website_url`,
                `pp`.`social_media_url`,
                `pp`.`updated_at`
             FROM `partner_profiles` AS `pp`
             INNER JOIN `users` AS `u` ON `u`.`id` = `pp`.`user_id`
             INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
             WHERE `pp`.`user_id` = :user_id
             LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    // Perbarui data profil bisnis mitra oleh Admin (karena mitra yang sudah Approved nggak boleh edit sendiri)
    public function updatePartnerProfileByAdmin(
        int $userId,
        array $data,
        ?string $newLogo = null,
        bool $removeLogo = false
    ): array {
        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT `user_id`, `logo` FROM `partner_profiles` WHERE `user_id` = :user_id LIMIT 1 FOR UPDATE'
            );
            $stmtLock->execute(['user_id' => $userId]);
            $current = $stmtLock->fetch();

            if ($current === false) {
                throw new RuntimeException('Data profil mitra tidak ditemukan.');
            }

            $oldLogo   = $current['logo'] !== null ? (string) $current['logo'] : null;
            $finalLogo = $oldLogo;
            if ($newLogo !== null) {
                $finalLogo = $newLogo;
            } elseif ($removeLogo) {
                $finalLogo = null;
            }

            $stmtUpdate = $this->pdo->prepare(
                'UPDATE `partner_profiles`
                 SET `business_name`    = :business_name,
                     `description`      = :description,
                     `logo`             = :logo,
                     `address`          = :address,
                     `village`          = :village,
                     `district`         = :district,
                     `city`             = :city,
                     `province`         = :province,
                     `postal_code`      = :postal_code,
                     `website_url`      = :website_url,
                     `social_media_url` = :social_media_url
                 WHERE `user_id` = :user_id'
            );
            $stmtUpdate->execute([
                'business_name'    => $data['business_name'],
                'description'      => $data['description'],
                'logo'             => $finalLogo,
                'address'          => $data['address'],
                'village'          => $data['village'],
                'district'         => $data['district'],
                'city'             => $data['city'],
                'province'         => $data['province'],
                'postal_code'      => $data['postal_code'],
                'website_url'      => $data['website_url'],
                'social_media_url' => $data['social_media_url'],
                'user_id'          => $userId,
            ]);

            $this->pdo->commit();

            return [
                'old_logo'     => $oldLogo,
                'current_logo' => $finalLogo,
            ];
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }
}
