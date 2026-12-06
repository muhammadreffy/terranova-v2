<?php

declare(strict_types=1);

// Repository buat urusan data user: cari user, cek role/level, verifikasi email, dan daftar akun baru.

class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Cari data user berdasarkan alamat email
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `users` WHERE `email` = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    // Cari data user sekalian ambil nama role-nya dari tabel roles
    public function findByEmailWithRole(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `u`.*, `r`.`name` AS `role_name`
             FROM `users` AS `u`
             INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
             WHERE `u`.`email` = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    // Ambil ID role dari nama rolenya (misalnya 'User' atau 'Partner')
    public function getRoleIdByName(string $roleName): int
    {
        $stmt = $this->pdo->prepare('SELECT `id` FROM `roles` WHERE `name` = :name LIMIT 1');
        $stmt->execute(['name' => $roleName]);
        $row = $stmt->fetch();

        if ($row === false) {
            throw new RuntimeException("Role [{$roleName}] belum tersedia di database. Jalankan seeder roles terlebih dahulu.");
        }

        return (int) $row['id'];
    }

    // Ambil ID Level 1 awal buat user yang baru daftar
    public function getInitialLevelId(): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT `id` FROM `levels` WHERE `min_total_points` = 0 AND `is_active` = 1 ORDER BY `id` ASC LIMIT 1'
        );
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row === false) {
            throw new RuntimeException('Level 1 aktif dengan min_total_points = 0 belum tersedia di database. Jalankan seeder levels terlebih dahulu.');
        }

        return (int) $row['id'];
    }

    // Ambil nama role user berdasarkan ID-nya
    public function getRoleNameByUserId(int $userId): ?string
    {
        $info = $this->getAccessInfoByUserId($userId);

        return $info !== null ? $info['role_name'] : null;
    }

    // Ambil nama role dan tipe akun user buat keperluan cek hak akses halaman
    public function getAccessInfoByUserId(int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `r`.`name` AS `role_name`, `art`.`account_type` AS `account_type`
             FROM `users` AS `u`
             INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
             INNER JOIN `account_role_types` AS `art`
                 ON `art`.`account_type` = `u`.`account_type`
                 AND `art`.`role_id` = `u`.`role_id`
             WHERE `u`.`id` = :user_id
             LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return [
            'role_name'    => (string) $row['role_name'],
            'account_type' => (string) $row['account_type'],
        ];
    }

    // Simpan waktu verifikasi email user kalau sebelumnya belum terverifikasi
    public function markEmailVerified(int $userId, string $verifiedAtUtc): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE `users` SET `email_verified_at` = :verified_at WHERE `id` = :id AND `email_verified_at` IS NULL'
        );
        $stmt->execute([
            'verified_at' => $verifiedAtUtc,
            'id'          => $userId,
        ]);

        return $stmt->rowCount() > 0;
    }

    // Daftarkan user baru sekaligus bikin profil awal, catatan level 1, dan tandai OTP sudah terpakai
    public function registerUser(string $email, string $accountType, int $otpId): array
    {
        $nowUtc = gmdate('Y-m-d H:i:s');

        try {
            // Mulai transaksi database biar kalau ada yang gagal di tengah jalan, semua data pendaftaran dibatalkan
            $this->pdo->beginTransaction();

            $roleId   = $this->getRoleIdByName('User');
            $level1Id = $this->getInitialLevelId();

            $stmtUser = $this->pdo->prepare(
                'INSERT INTO `users` (`email`, `role_id`, `account_type`, `email_verified_at`, `points_balance`, `level_id`)
                 VALUES (:email, :role_id, :account_type, :email_verified_at, :points_balance, :level_id)'
            );
            $stmtUser->execute([
                'email'             => $email,
                'role_id'           => $roleId,
                'account_type'      => $accountType,
                'email_verified_at' => $nowUtc,
                'points_balance'    => 0,
                'level_id'          => $level1Id,
            ]);
            $newUserId = (int) $this->pdo->lastInsertId();

            $stmtProfile = $this->pdo->prepare(
                'INSERT INTO `user_profiles` (`user_id`, `full_name`, `profile_photo`)
                 VALUES (:user_id, :full_name, :profile_photo)'
            );
            $stmtProfile->execute([
                'user_id'       => $newUserId,
                'full_name'     => null,
                'profile_photo' => null,
            ]);

            $stmtHistory = $this->pdo->prepare(
                'INSERT INTO `user_level_histories` (`user_id`, `level_id`, `source_points_transaction_id`, `achieved_at`)
                 VALUES (:user_id, :level_id, :source_points_transaction_id, :achieved_at)'
            );
            $stmtHistory->execute([
                'user_id'                      => $newUserId,
                'level_id'                     => $level1Id,
                'source_points_transaction_id' => null,
                'achieved_at'                  => $nowUtc,
            ]);

            $stmtOtp = $this->pdo->prepare(
                'UPDATE `email_otps` SET `used_at` = NOW() WHERE `id` = :id AND `used_at` IS NULL'
            );
            $stmtOtp->execute(['id' => $otpId]);

            $this->pdo->commit();

            return [
                'user_id'      => $newUserId,
                'role_id'      => $roleId,
                'role_name'    => 'User',
                'account_type' => $accountType,
            ];
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Ambil data profil akun (dipakai bersama oleh Volunteer dan Admin)
    public function getAccountProfile(int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                `u`.`id`,
                `u`.`email`,
                `u`.`phone_number`,
                `u`.`account_type`,
                `u`.`email_verified_at`,
                `u`.`points_balance`,
                `u`.`created_at`,
                `r`.`name` AS `role_name`,
                `l`.`name` AS `level_name`,
                `up`.`full_name`,
                `up`.`profile_photo`,
                `up`.`updated_at` AS `profile_updated_at`
             FROM `users` AS `u`
             INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
             INNER JOIN `levels` AS `l` ON `l`.`id` = `u`.`level_id`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
             WHERE `u`.`id` = :user_id
             LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        // Kriteria profil lengkap harus 100% sama dengan syarat daftar event (full_name terisi)
        $fullName                   = trim((string) ($row['full_name'] ?? ''));
        $row['full_name']           = $fullName !== '' ? $fullName : null;
        $row['is_profile_complete'] = $fullName !== '';

        return $row;
    }

    public function getVolunteerProfile(int $userId): ?array
    {
        return $this->getAccountProfile($userId);
    }

    // Perbarui data nomor telepon (users) dan nama/foto (user_profiles) secara atomik dalam satu transaksi
    public function updateAccountProfile(
        int $userId,
        string $fullName,
        ?string $phoneNumber,
        ?string $newProfilePhoto = null,
        bool $removePhoto = false
    ): array {
        $cleanName  = trim($fullName);
        $cleanPhone = $phoneNumber !== null && trim($phoneNumber) !== '' ? trim($phoneNumber) : null;

        try {
            $this->pdo->beginTransaction();

            // Kunci baris user & ambil foto profil lama sebelum diubah
            $stmtLock = $this->pdo->prepare(
                'SELECT `u`.`id`, `up`.`profile_photo`
                 FROM `users` AS `u`
                 LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
                 WHERE `u`.`id` = :user_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtLock->execute(['user_id' => $userId]);
            $current = $stmtLock->fetch();

            if ($current === false) {
                throw new RuntimeException('Data akun pengguna tidak ditemukan.');
            }

            $oldPhoto = $current['profile_photo'] !== null ? (string) $current['profile_photo'] : null;

            // Pastikan nomor telepon tidak dipakai oleh akun lain kalau diisi
            if ($cleanPhone !== null) {
                $stmtCheckPhone = $this->pdo->prepare(
                    'SELECT `id` FROM `users` WHERE `phone_number` = :phone AND `id` <> :user_id LIMIT 1'
                );
                $stmtCheckPhone->execute([
                    'phone'   => $cleanPhone,
                    'user_id' => $userId,
                ]);
                if ($stmtCheckPhone->fetch() !== false) {
                    throw new RuntimeException('Nomor telepon tersebut sudah digunakan oleh akun lain.');
                }
            }

            $stmtUpdateUser = $this->pdo->prepare(
                'UPDATE `users` SET `phone_number` = :phone_number WHERE `id` = :user_id'
            );
            $stmtUpdateUser->execute([
                'phone_number' => $cleanPhone,
                'user_id'      => $userId,
            ]);

            $finalPhoto = $oldPhoto;
            if ($newProfilePhoto !== null) {
                $finalPhoto = $newProfilePhoto;
            } elseif ($removePhoto) {
                $finalPhoto = null;
            }

            $stmtUpsertProfile = $this->pdo->prepare(
                'INSERT INTO `user_profiles` (`user_id`, `full_name`, `profile_photo`)
                 VALUES (:user_id, :full_name, :profile_photo)
                 ON DUPLICATE KEY UPDATE
                    `full_name`     = VALUES(`full_name`),
                    `profile_photo` = VALUES(`profile_photo`)'
            );
            $stmtUpsertProfile->execute([
                'user_id'       => $userId,
                'full_name'     => $cleanName,
                'profile_photo' => $finalPhoto,
            ]);

            $this->pdo->commit();

            return [
                'old_photo'     => $oldPhoto,
                'current_photo' => $finalPhoto,
                'full_name'     => $cleanName,
            ];
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    public function updateVolunteerProfile(
        int $userId,
        string $fullName,
        ?string $phoneNumber,
        ?string $newProfilePhoto = null,
        bool $removePhoto = false
    ): array {
        return $this->updateAccountProfile($userId, $fullName, $phoneNumber, $newProfilePhoto, $removePhoto);
    }

    // Hitung jumlah akun Volunteer dan Partner untuk tab filter halaman Pengguna & Partner Admin
    public function getUserCountsByRoleForAdmin(): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT `r`.`name` AS `role_name`, COUNT(*) AS `total`
             FROM `users` AS `u`
             INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
             WHERE `r`.`name` IN ('User', 'Partner')
             GROUP BY `r`.`name`"
        );
        $stmt->execute();

        $counts = [
            'total'   => 0,
            'User'    => 0,
            'Partner' => 0,
        ];

        foreach ($stmt->fetchAll() as $row) {
            $role = (string) $row['role_name'];
            if (isset($counts[$role])) {
                $counts[$role] = (int) $row['total'];
                $counts['total'] += (int) $row['total'];
            }
        }

        return $counts;
    }

    // Ambil daftar akun Volunteer & Partner beserta profil pribadi/mitranya untuk halaman Admin
    public function getUsersForAdmin(?string $roleFilter = null, string $search = ''): array
    {
        $sql = "SELECT
                    `u`.`id`,
                    `u`.`email`,
                    `u`.`phone_number`,
                    `u`.`account_type`,
                    `u`.`points_balance`,
                    `u`.`email_verified_at`,
                    `u`.`created_at`,
                    `r`.`name` AS `role_name`,
                    `l`.`name` AS `level_name`,
                    `up`.`full_name`,
                    `up`.`profile_photo`,
                    `pp`.`business_name`,
                    `pp`.`city` AS `partner_city`,
                    `pp`.`province` AS `partner_province`,
                    `pp`.`logo` AS `partner_logo`,
                    (
                        SELECT `pa`.`status`
                        FROM `partner_applications` AS `pa`
                        WHERE `pa`.`user_id` = `u`.`id`
                        ORDER BY `pa`.`id` DESC
                        LIMIT 1
                    ) AS `partner_application_status`
                FROM `users` AS `u`
                INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
                INNER JOIN `account_role_types` AS `art`
                    ON `art`.`account_type` = `u`.`account_type`
                    AND `art`.`role_id` = `u`.`role_id`
                INNER JOIN `levels` AS `l` ON `l`.`id` = `u`.`level_id`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
                LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `u`.`id`
                WHERE `r`.`name` IN ('User', 'Partner')";

        $params = [];
        if ($roleFilter !== null && in_array($roleFilter, ['User', 'Partner'], true)) {
            $sql .= ' AND `r`.`name` = :role_name';
            $params['role_name'] = $roleFilter;
        }

        $cleanSearch = trim($search);
        if ($cleanSearch !== '') {
            $sql .= ' AND (`u`.`email` LIKE :q1 OR `up`.`full_name` LIKE :q2 OR `pp`.`business_name` LIKE :q3)';
            $like = '%' . $cleanSearch . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }

        $sql .= ' ORDER BY `u`.`id` DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
