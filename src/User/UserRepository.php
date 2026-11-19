<?php

declare(strict_types=1);

class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Cari data user berdasarkan email.
     *
     * @return array<string, mixed>|null
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `users` WHERE `email` = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Cari data user beserta nama rolenya (JOIN ke tabel roles) berdasarkan email.
     *
     * @return array<string, mixed>|null
     */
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

    /**
     * Ambil ID role berdasarkan nama rolenya.
     */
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

    /**
     * Ambil ID Level 1 awal (min_total_points = 0 dan masih aktif) untuk user baru.
     */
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

    /**
     * Ambil nama role milik user berdasarkan user ID.
     */
    public function getRoleNameByUserId(int $userId): ?string
    {
        $info = $this->getAccessInfoByUserId($userId);

        return $info !== null ? $info['role_name'] : null;
    }

    /**
     * Ambil nama role dan tipe akun milik user berdasarkan user ID.
     *
     * @return array{role_name: string, account_type: string}|null
     */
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

    /**
     * Catat waktu verifikasi email user kalau sebelumnya belum terverifikasi.
     */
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

    /**
     * Daftarkan user baru secara atomik dalam satu transaksi PDO:
     * insert ke users, user_profiles, user_level_histories, dan tandai OTP sudah dipakai.
     *
     * @return array{user_id: int, role_id: int, role_name: string, account_type: string}
     */
    public function registerUser(string $email, string $accountType, int $otpId): array
    {
        $nowUtc = gmdate('Y-m-d H:i:s');

        try {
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
}
