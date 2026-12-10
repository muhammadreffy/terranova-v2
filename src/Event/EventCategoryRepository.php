<?php

declare(strict_types=1);

// Repository buat ngurus master data kategori kegiatan (tampil, tambah, ubah, aktif/nonaktif, dan hapus).

class EventCategoryRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Ambil semua kategori kegiatan sekalian hitung berapa event yang pakai kategori itu
    public function getAll(bool $onlyActive = false): array
    {
        $sql = 'SELECT
                    `ec`.`id`,
                    `ec`.`name`,
                    `ec`.`description`,
                    `ec`.`is_active`,
                    `ec`.`created_at`,
                    `ec`.`updated_at`,
                    COUNT(`rel`.`event_id`) AS `events_count`
                FROM `event_categories` AS `ec`
                LEFT JOIN `event_category` AS `rel` ON `rel`.`category_id` = `ec`.`id`';

        if ($onlyActive) {
            $sql .= ' WHERE `ec`.`is_active` = 1';
        }

        $sql .= ' GROUP BY `ec`.`id`, `ec`.`name`, `ec`.`description`, `ec`.`is_active`, `ec`.`created_at`, `ec`.`updated_at`
                  ORDER BY `ec`.`is_active` DESC, `ec`.`name` ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Cari satu kategori kegiatan berdasarkan ID-nya
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `id`, `name`, `description`, `is_active`, `created_at`, `updated_at`
             FROM `event_categories`
             WHERE `id` = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    // Tambah kategori baru setelah dipastikan namanya belum ada yang kembar
    public function create(string $name, ?string $description, bool $isActive = true): int
    {
        $stmtDup = $this->pdo->prepare(
            'SELECT `id` FROM `event_categories` WHERE LOWER(`name`) = LOWER(:name) LIMIT 1'
        );
        $stmtDup->execute(['name' => $name]);
        if ($stmtDup->fetch() !== false) {
            throw new RuntimeException('Nama kategori kegiatan sudah terdaftar.');
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO `event_categories` (`name`, `description`, `is_active`)
             VALUES (:name, :description, :is_active)'
        );
        $stmt->execute([
            'name'        => $name,
            'description' => $description,
            'is_active'   => $isActive ? 1 : 0,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // Ubah nama, deskripsi, atau status aktif kategori (tetap cek biar namanya nggak kembar)
    public function update(int $id, string $name, ?string $description, bool $isActive): void
    {
        $existing = $this->findById($id);
        if ($existing === null) {
            throw new RuntimeException('Kategori kegiatan tidak ditemukan.');
        }

        $stmtDup = $this->pdo->prepare(
            'SELECT `id` FROM `event_categories` WHERE LOWER(`name`) = LOWER(:name) AND `id` <> :id LIMIT 1'
        );
        $stmtDup->execute([
            'name' => $name,
            'id'   => $id,
        ]);
        if ($stmtDup->fetch() !== false) {
            throw new RuntimeException('Nama kategori kegiatan sudah digunakan oleh kategori lain.');
        }

        $stmt = $this->pdo->prepare(
            'UPDATE `event_categories`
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
            throw new RuntimeException('Kategori kegiatan tidak ditemukan.');
        }

        $newStatus = ((int) $existing['is_active']) === 1 ? 0 : 1;

        $stmt = $this->pdo->prepare(
            'UPDATE `event_categories` SET `is_active` = :is_active WHERE `id` = :id'
        );
        $stmt->execute([
            'is_active' => $newStatus,
            'id'        => $id,
        ]);

        return $newStatus === 1;
    }

    // Hapus kategori cuma kalau belum pernah dipakai oleh event mana pun
    public function deleteIfUnused(int $id): void
    {
        $existing = $this->findById($id);
        if ($existing === null) {
            throw new RuntimeException('Kategori kegiatan tidak ditemukan.');
        }

        $stmtCount = $this->pdo->prepare(
            'SELECT COUNT(*) AS `total` FROM `event_category` WHERE `category_id` = :id'
        );
        $stmtCount->execute(['id' => $id]);
        $usedCount = (int) (($stmtCount->fetch()['total'] ?? 0));

        if ($usedCount > 0) {
            throw new RuntimeException('Kategori ini sudah terhubung ke kegiatan sehingga tidak dapat dihapus. Nonaktifkan saja bila tidak ingin dipakai lagi.');
        }

        // Cek juga apakah kategori ini masih dipakai sebagai syarat badge biar nggak kena error foreign key
        $stmtBadgeCrit = $this->pdo->prepare(
            'SELECT COUNT(*) AS `total` FROM `badge_criteria` WHERE `event_category_id` = :id'
        );
        $stmtBadgeCrit->execute(['id' => $id]);
        $usedByBadgeCount = (int) (($stmtBadgeCrit->fetch()['total'] ?? 0));

        if ($usedByBadgeCount > 0) {
            throw new RuntimeException('Kategori ini masih dipakai sebagai kriteria badge sehingga tidak dapat dihapus. Nonaktifkan saja bila tidak ingin dipakai lagi.');
        }

        $stmtDel = $this->pdo->prepare('DELETE FROM `event_categories` WHERE `id` = :id');
        $stmtDel->execute(['id' => $id]);
    }
}
