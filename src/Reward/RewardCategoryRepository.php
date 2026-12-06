<?php

declare(strict_types=1);

// Repository buat ngurus master data kategori reward (tampil, tambah, ubah, aktif/nonaktif, dan hapus).

class RewardCategoryRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Ambil semua kategori reward sekalian hitung berapa reward yang memakai kategori ini
    public function getAll(bool $onlyActive = false): array
    {
        $sql = 'SELECT
                    `rc`.`id`,
                    `rc`.`name`,
                    `rc`.`description`,
                    `rc`.`is_active`,
                    `rc`.`created_at`,
                    `rc`.`updated_at`,
                    COUNT(`r`.`id`) AS `rewards_count`
                FROM `reward_categories` AS `rc`
                LEFT JOIN `rewards` AS `r` ON `r`.`category_id` = `rc`.`id`';

        if ($onlyActive) {
            $sql .= ' WHERE `rc`.`is_active` = 1';
        }

        $sql .= ' GROUP BY `rc`.`id`, `rc`.`name`, `rc`.`description`, `rc`.`is_active`, `rc`.`created_at`, `rc`.`updated_at`
                  ORDER BY `rc`.`is_active` DESC, `rc`.`name` ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Cari satu kategori reward berdasarkan ID-nya
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `id`, `name`, `description`, `is_active`, `created_at`, `updated_at`
             FROM `reward_categories`
             WHERE `id` = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    // Tambah kategori reward baru setelah memastikan namanya belum dipakai
    public function create(string $name, ?string $description, bool $isActive = true): int
    {
        $stmtDup = $this->pdo->prepare(
            'SELECT `id` FROM `reward_categories` WHERE LOWER(`name`) = LOWER(:name) LIMIT 1'
        );
        $stmtDup->execute(['name' => $name]);
        if ($stmtDup->fetch() !== false) {
            throw new RuntimeException('Nama kategori reward sudah terdaftar.');
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO `reward_categories` (`name`, `description`, `is_active`)
             VALUES (:name, :description, :is_active)'
        );
        $stmt->execute([
            'name'        => $name,
            'description' => $description,
            'is_active'   => $isActive ? 1 : 0,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // Ubah nama, deskripsi, atau status aktif kategori reward
    public function update(int $id, string $name, ?string $description, bool $isActive): void
    {
        $existing = $this->findById($id);
        if ($existing === null) {
            throw new RuntimeException('Kategori reward tidak ditemukan.');
        }

        $stmtDup = $this->pdo->prepare(
            'SELECT `id` FROM `reward_categories` WHERE LOWER(`name`) = LOWER(:name) AND `id` <> :id LIMIT 1'
        );
        $stmtDup->execute([
            'name' => $name,
            'id'   => $id,
        ]);
        if ($stmtDup->fetch() !== false) {
            throw new RuntimeException('Nama kategori reward sudah digunakan oleh kategori lain.');
        }

        $stmt = $this->pdo->prepare(
            'UPDATE `reward_categories`
             SET `name` = :name, `description` = :description, `is_active` = :is_active
             WHERE `id` = :id'
        );
        $stmt->execute([
            'name'        => $name,
            'description' => $description,
            'is_active'   => $isActive ? 1 : 0,
            'id'          => $id,
        ]);
    }

    // Balik status kategori antara aktif dan nonaktif
    public function toggleActive(int $id): bool
    {
        $existing = $this->findById($id);
        if ($existing === null) {
            throw new RuntimeException('Kategori reward tidak ditemukan.');
        }

        $newStatus = ((int) $existing['is_active']) === 1 ? 0 : 1;

        $stmt = $this->pdo->prepare(
            'UPDATE `reward_categories` SET `is_active` = :is_active WHERE `id` = :id'
        );
        $stmt->execute([
            'is_active' => $newStatus,
            'id'        => $id,
        ]);

        return $newStatus === 1;
    }

    // Hapus kategori hanya kalau belum dipakai oleh reward mana pun
    public function deleteIfUnused(int $id): void
    {
        $existing = $this->findById($id);
        if ($existing === null) {
            throw new RuntimeException('Kategori reward tidak ditemukan.');
        }

        $stmtCount = $this->pdo->prepare(
            'SELECT COUNT(*) AS `total` FROM `rewards` WHERE `category_id` = :id'
        );
        $stmtCount->execute(['id' => $id]);
        $usedCount = (int) (($stmtCount->fetch()['total'] ?? 0));

        if ($usedCount > 0) {
            throw new RuntimeException('Kategori ini sudah digunakan oleh reward sehingga tidak dapat dihapus. Nonaktifkan saja bila tidak ingin dipakai lagi.');
        }

        $stmtDel = $this->pdo->prepare('DELETE FROM `reward_categories` WHERE `id` = :id');
        $stmtDel->execute(['id' => $id]);
    }
}
