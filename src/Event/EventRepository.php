<?php

declare(strict_types=1);

class EventRepository
{
    public const VALID_STATUSES = [
        'Draft',
        'Pending',
        'Rejected',
        'Published',
        'Completed',
        'Cancelled',
        'Archived',
    ];

    public const VALID_TIMEZONES = [
        'Asia/Jakarta',
        'Asia/Makassar',
        'Asia/Jayapura',
    ];

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Cek apakah event sudah memiliki pendaftar (untuk aturan penguncian edit).
     */
    public function hasRegistrations(int $eventId): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT 1 FROM `event_registrations` WHERE `event_id` = :event_id LIMIT 1'
        );
        $stmt->execute(['event_id' => $eventId]);

        return $stmt->fetchColumn() !== false;
    }

    /**
     * Buat event baru beserta relasi kategorinya dalam satu transaksi PDO atomik.
     *
     * @param array<string, mixed> $data
     * @param array<int, int>      $categoryIds
     */
    public function createEvent(int $userId, string $roleName, array $data, array $categoryIds, string $targetStatus): int
    {
        $allowedTargets = $roleName === 'Admin' ? ['Draft', 'Published'] : ['Draft', 'Pending'];
        if (!in_array($targetStatus, $allowedTargets, true)) {
            throw new RuntimeException('Status awal kegiatan tidak diizinkan untuk role Anda.');
        }

        $cleanCategoryIds = $this->normalizeCategoryIds($categoryIds);
        if (empty($cleanCategoryIds)) {
            throw new RuntimeException('Pilih minimal satu kategori kegiatan yang aktif.');
        }

        try {
            $this->pdo->beginTransaction();

            $this->assertActiveCategories($cleanCategoryIds);

            $publishedAtSql = $targetStatus === 'Published' ? 'UTC_TIMESTAMP()' : 'NULL';

            $stmt = $this->pdo->prepare(
                "INSERT INTO `events` (
                    `created_by`, `title`, `description`, `image`,
                    `address`, `village`, `district`, `city`, `province`, `postal_code`,
                    `timezone`, `quota`, `points`,
                    `start_at`, `end_at`, `registration_deadline`, `proof_submission_deadline`,
                    `published_at`, `status`
                 ) VALUES (
                    :created_by, :title, :description, :image,
                    :address, :village, :district, :city, :province, :postal_code,
                    :timezone, :quota, :points,
                    :start_at, :end_at, :registration_deadline, :proof_submission_deadline,
                    {$publishedAtSql}, :status
                 )"
            );
            $stmt->execute([
                'created_by'                => $userId,
                'title'                     => $data['title'],
                'description'               => $data['description'],
                'image'                     => $data['image'],
                'address'                   => $data['address'],
                'village'                   => $data['village'],
                'district'                  => $data['district'],
                'city'                      => $data['city'],
                'province'                  => $data['province'],
                'postal_code'               => $data['postal_code'],
                'timezone'                  => $data['timezone'],
                'quota'                     => $data['quota'],
                'points'                    => $data['points'],
                'start_at'                  => $data['start_at'],
                'end_at'                    => $data['end_at'],
                'registration_deadline'     => $data['registration_deadline'],
                'proof_submission_deadline' => $data['proof_submission_deadline'],
                'status'                    => $targetStatus,
            ]);

            $eventId = (int) $this->pdo->lastInsertId();
            $this->syncEventCategories($eventId, $cleanCategoryIds);

            $this->pdo->commit();

            return $eventId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Perbarui informasi event & kategorinya (terkunci otomatis jika sudah ada registrasi).
     *
     * @param array<string, mixed> $data
     * @param array<int, int>      $categoryIds
     */
    public function updateEvent(int $eventId, int $userId, string $roleName, array $data, array $categoryIds, string $targetStatus): void
    {
        $allowedTargets = $roleName === 'Admin' ? ['Draft', 'Published'] : ['Draft', 'Pending'];
        if (!in_array($targetStatus, $allowedTargets, true)) {
            throw new RuntimeException('Status tujuan kegiatan tidak diizinkan untuk role Anda.');
        }

        $cleanCategoryIds = $this->normalizeCategoryIds($categoryIds);
        if (empty($cleanCategoryIds)) {
            throw new RuntimeException('Pilih minimal satu kategori kegiatan yang aktif.');
        }

        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT `id`, `created_by`, `status`, `published_at`
                 FROM `events`
                 WHERE `id` = :id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtLock->execute(['id' => $eventId]);
            $eventRow = $stmtLock->fetch();

            if ($eventRow === false) {
                throw new RuntimeException('Data kegiatan tidak ditemukan.');
            }

            if ($roleName !== 'Admin' && (int) $eventRow['created_by'] !== $userId) {
                throw new RuntimeException('Anda tidak memiliki izin untuk mengubah kegiatan ini.');
            }

            $currentStatus = (string) $eventRow['status'];
            $editableStatuses = $roleName === 'Admin'
                ? ['Draft', 'Rejected', 'Pending', 'Published']
                : ['Draft', 'Rejected', 'Pending'];

            if (!in_array($currentStatus, $editableStatuses, true)) {
                throw new RuntimeException("Kegiatan dengan status {$currentStatus} tidak dapat diubah lagi.");
            }

            if ($this->hasRegistrations($eventId)) {
                throw new RuntimeException('Informasi dan kategori kegiatan dikunci karena sudah terdapat peserta yang mendaftar.');
            }

            $this->assertActiveCategories($cleanCategoryIds);

            $setPublishedAt = $targetStatus === 'Published' && $eventRow['published_at'] === null;
            $publishedSql   = $setPublishedAt ? '`published_at` = UTC_TIMESTAMP(),' : '';

            $stmtUpdate = $this->pdo->prepare(
                "UPDATE `events`
                 SET `title` = :title,
                     `description` = :description,
                     `image` = :image,
                     `address` = :address,
                     `village` = :village,
                     `district` = :district,
                     `city` = :city,
                     `province` = :province,
                     `postal_code` = :postal_code,
                     `timezone` = :timezone,
                     `quota` = :quota,
                     `points` = :points,
                     `start_at` = :start_at,
                     `end_at` = :end_at,
                     `registration_deadline` = :registration_deadline,
                     `proof_submission_deadline` = :proof_submission_deadline,
                     {$publishedSql}
                     `status` = :status
                 WHERE `id` = :id"
            );
            $stmtUpdate->execute([
                'title'                     => $data['title'],
                'description'               => $data['description'],
                'image'                     => $data['image'],
                'address'                   => $data['address'],
                'village'                   => $data['village'],
                'district'                  => $data['district'],
                'city'                      => $data['city'],
                'province'                  => $data['province'],
                'postal_code'               => $data['postal_code'],
                'timezone'                  => $data['timezone'],
                'quota'                     => $data['quota'],
                'points'                    => $data['points'],
                'start_at'                  => $data['start_at'],
                'end_at'                    => $data['end_at'],
                'registration_deadline'     => $data['registration_deadline'],
                'proof_submission_deadline' => $data['proof_submission_deadline'],
                'status'                    => $targetStatus,
                'id'                        => $eventId,
            ]);

            $stmtDelCat = $this->pdo->prepare('DELETE FROM `event_category` WHERE `event_id` = :event_id');
            $stmtDelCat->execute(['event_id' => $eventId]);

            $this->syncEventCategories($eventId, $cleanCategoryIds);

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Ajukan kegiatan berstatus Draft/Rejected milik Partner ke antrean review Admin (Pending).
     */
    public function submitForReview(int $eventId, int $partnerUserId): void
    {
        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT `id`, `created_by`, `status` FROM `events` WHERE `id` = :id LIMIT 1 FOR UPDATE'
            );
            $stmtLock->execute(['id' => $eventId]);
            $row = $stmtLock->fetch();

            if ($row === false) {
                throw new RuntimeException('Data kegiatan tidak ditemukan.');
            }

            if ((int) $row['created_by'] !== $partnerUserId) {
                throw new RuntimeException('Anda tidak memiliki izin untuk mengajukan kegiatan ini.');
            }

            if (!in_array((string) $row['status'], ['Draft', 'Rejected'], true)) {
                throw new RuntimeException('Hanya kegiatan berstatus Draft atau Rejected yang dapat diajukan ke peninjauan Admin.');
            }

            $stmtUpdate = $this->pdo->prepare(
                "UPDATE `events` SET `status` = 'Pending' WHERE `id` = :id"
            );
            $stmtUpdate->execute(['id' => $eventId]);

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Setujui atau tolak pengajuan kegiatan Partner secara atomik dan catat ke event_reviews.
     */
    public function reviewEvent(int $eventId, int $adminUserId, string $decision, ?string $rejectionReason = null): void
    {
        if (!in_array($decision, ['Approved', 'Rejected'], true)) {
            throw new RuntimeException('Keputusan peninjauan kegiatan tidak valid.');
        }

        if ($decision === 'Rejected' && ($rejectionReason === null || trim($rejectionReason) === '')) {
            throw new RuntimeException('Alasan penolakan wajib diisi.');
        }

        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT `id`, `status`, `published_at` FROM `events` WHERE `id` = :id LIMIT 1 FOR UPDATE'
            );
            $stmtLock->execute(['id' => $eventId]);
            $eventRow = $stmtLock->fetch();

            if ($eventRow === false) {
                throw new RuntimeException('Data kegiatan tidak ditemukan.');
            }

            if ((string) $eventRow['status'] !== 'Pending') {
                throw new RuntimeException('Kegiatan ini sudah diproses sebelumnya dan tidak lagi berstatus Pending.');
            }

            if ($decision === 'Approved') {
                $publishedSql = $eventRow['published_at'] === null ? '`published_at` = UTC_TIMESTAMP(),' : '';
                $stmtUpdate   = $this->pdo->prepare(
                    "UPDATE `events` SET {$publishedSql} `status` = 'Published' WHERE `id` = :id"
                );
                $stmtUpdate->execute(['id' => $eventId]);
                $reasonToSave = null;
            } else {
                $stmtUpdate = $this->pdo->prepare(
                    "UPDATE `events` SET `status` = 'Rejected' WHERE `id` = :id"
                );
                $stmtUpdate->execute(['id' => $eventId]);
                $reasonToSave = trim((string) $rejectionReason);
            }

            $stmtReview = $this->pdo->prepare(
                'INSERT INTO `event_reviews` (`event_id`, `reviewed_by`, `status`, `rejection_reason`)
                 VALUES (:event_id, :reviewed_by, :status, :rejection_reason)'
            );
            $stmtReview->execute([
                'event_id'         => $eventId,
                'reviewed_by'      => $adminUserId,
                'status'           => $decision,
                'rejection_reason' => $reasonToSave,
            ]);

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Arsipkan kegiatan sesuai aturan status di docs/database/03-event-management.md.
     */
    public function archiveEvent(int $eventId, int $userId, string $roleName): void
    {
        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT `id`, `created_by`, `status` FROM `events` WHERE `id` = :id LIMIT 1 FOR UPDATE'
            );
            $stmtLock->execute(['id' => $eventId]);
            $row = $stmtLock->fetch();

            if ($row === false) {
                throw new RuntimeException('Data kegiatan tidak ditemukan.');
            }

            $status    = (string) $row['status'];
            $isCreator = (int) $row['created_by'] === $userId;

            if ($roleName === 'Admin') {
                $canArchive = in_array($status, ['Draft', 'Rejected', 'Completed'], true);
            } else {
                $canArchive = $isCreator && in_array($status, ['Draft', 'Rejected'], true);
            }

            if (!$canArchive) {
                throw new RuntimeException("Kegiatan berstatus {$status} tidak dapat diarsipkan.");
            }

            if ($status === 'Draft' && $this->hasRegistrations($eventId)) {
                throw new RuntimeException('Kegiatan yang sudah memiliki histori registrasi tidak dapat diarsipkan dari status Draft.');
            }

            $stmtUpdate = $this->pdo->prepare("UPDATE `events` SET `status` = 'Archived' WHERE `id` = :id");
            $stmtUpdate->execute(['id' => $eventId]);

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Batalkan event Published oleh Admin beserta seluruh registrasi aktif & submission Pending.
     */
    public function cancelEvent(int $eventId, int $adminUserId, string $reason): void
    {
        $cleanReason = trim($reason);
        if ($cleanReason === '') {
            throw new RuntimeException('Alasan pembatalan kegiatan wajib diisi.');
        }

        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT `id`, `status` FROM `events` WHERE `id` = :id LIMIT 1 FOR UPDATE'
            );
            $stmtLock->execute(['id' => $eventId]);
            $row = $stmtLock->fetch();

            if ($row === false) {
                throw new RuntimeException('Data kegiatan tidak ditemukan.');
            }

            if ((string) $row['status'] !== 'Published') {
                throw new RuntimeException('Hanya kegiatan berstatus Published yang dapat dibatalkan oleh Admin.');
            }

            $stmtCancel = $this->pdo->prepare(
                "UPDATE `events`
                 SET `status` = 'Cancelled',
                     `cancelled_by` = :cancelled_by,
                     `cancelled_at` = UTC_TIMESTAMP(),
                     `cancellation_reason` = :cancellation_reason
                 WHERE `id` = :id"
            );
            $stmtCancel->execute([
                'cancelled_by'        => $adminUserId,
                'cancellation_reason' => $cleanReason,
                'id'                  => $eventId,
            ]);

            // Batalkan seluruh registrasi aktif dengan sumber pembatalan System
            $stmtCancelReg = $this->pdo->prepare(
                "UPDATE `event_registrations`
                 SET `status` = 'Cancelled',
                     `cancellation_source` = 'System',
                     `cancelled_by` = NULL,
                     `cancelled_at` = UTC_TIMESTAMP(),
                     `cancellation_reason` = :reason
                 WHERE `event_id` = :event_id AND `status` = 'Registered'"
            );
            $stmtCancelReg->execute([
                'reason'   => $cleanReason,
                'event_id' => $eventId,
            ]);

            // Batalkan submission bukti kehadiran yang masih Pending
            $stmtCancelSub = $this->pdo->prepare(
                "UPDATE `event_attendance_submissions` AS `eas`
                 INNER JOIN `event_registrations` AS `er` ON `er`.`id` = `eas`.`registration_id`
                 SET `eas`.`status` = 'Cancelled'
                 WHERE `er`.`event_id` = :event_id AND `eas`.`status` = 'Pending'"
            );
            $stmtCancelSub->execute(['event_id' => $eventId]);

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Ambil detail lengkap event beserta kategori, jumlah peserta aktif, dan histori review.
     *
     * @return array<string, mixed>|null
     */
    public function findByIdWithDetails(int $eventId): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                `e`.*,
                `u`.`email` AS `organizer_email`,
                `r`.`name` AS `organizer_role`,
                COALESCE(NULLIF(TRIM(`pp`.`business_name`), ''), NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `organizer_name`,
                (
                    SELECT COUNT(*)
                    FROM `event_registrations` AS `er`
                    WHERE `er`.`event_id` = `e`.`id` AND `er`.`status` IN ('Registered', 'Completed')
                ) AS `participants_count`,
                (
                    SELECT COUNT(*)
                    FROM `event_registrations` AS `er2`
                    WHERE `er2`.`event_id` = `e`.`id`
                ) AS `total_registrations_count`
             FROM `events` AS `e`
             INNER JOIN `users` AS `u` ON `u`.`id` = `e`.`created_by`
             INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
             LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `e`.`created_by`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `e`.`created_by`
             WHERE `e`.`id` = :id
             LIMIT 1"
        );
        $stmt->execute(['id' => $eventId]);
        $event = $stmt->fetch();

        if ($event === false) {
            return null;
        }

        $stmtCats = $this->pdo->prepare(
            'SELECT `ec`.`id`, `ec`.`name`
             FROM `event_category` AS `rel`
             INNER JOIN `event_categories` AS `ec` ON `ec`.`id` = `rel`.`category_id`
             WHERE `rel`.`event_id` = :event_id
             ORDER BY `ec`.`name` ASC'
        );
        $stmtCats->execute(['event_id' => $eventId]);
        $categories = $stmtCats->fetchAll();

        $stmtReviews = $this->pdo->prepare(
            "SELECT
                `evr`.`id`,
                `evr`.`status`,
                `evr`.`rejection_reason`,
                `evr`.`created_at`,
                COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `reviewer_name`
             FROM `event_reviews` AS `evr`
             INNER JOIN `users` AS `u` ON `u`.`id` = `evr`.`reviewed_by`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `evr`.`reviewed_by`
             WHERE `evr`.`event_id` = :event_id
             ORDER BY `evr`.`id` DESC"
        );
        $stmtReviews->execute(['event_id' => $eventId]);
        $reviews = $stmtReviews->fetchAll();

        $event['categories']    = $categories;
        $event['category_ids']  = array_map(static fn (array $c): int => (int) $c['id'], $categories);
        $event['reviews']       = $reviews;
        $event['is_locked']     = ((int) ($event['total_registrations_count'] ?? 0)) > 0;

        return $event;
    }

    /**
     * Ambil daftar event milik Partner tertentu beserta kategori dan catatan review terbaru.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getEventsForPartner(int $partnerUserId, ?string $statusFilter = null): array
    {
        $sql = "SELECT
                    `e`.*,
                    (
                        SELECT GROUP_CONCAT(`ec`.`name` ORDER BY `ec`.`name` SEPARATOR ', ')
                        FROM `event_category` AS `rel`
                        INNER JOIN `event_categories` AS `ec` ON `ec`.`id` = `rel`.`category_id`
                        WHERE `rel`.`event_id` = `e`.`id`
                    ) AS `category_names`,
                    (
                        SELECT COUNT(*)
                        FROM `event_registrations` AS `er`
                        WHERE `er`.`event_id` = `e`.`id` AND `er`.`status` IN ('Registered', 'Completed')
                    ) AS `participants_count`,
                    (
                        SELECT COUNT(*)
                        FROM `event_registrations` AS `er2`
                        WHERE `er2`.`event_id` = `e`.`id`
                    ) AS `total_registrations_count`,
                    (
                        SELECT `evr`.`rejection_reason`
                        FROM `event_reviews` AS `evr`
                        WHERE `evr`.`event_id` = `e`.`id` AND `evr`.`status` = 'Rejected'
                        ORDER BY `evr`.`id` DESC
                        LIMIT 1
                    ) AS `latest_rejection_reason`
                FROM `events` AS `e`
                WHERE `e`.`created_by` = :user_id";

        $params = ['user_id' => $partnerUserId];
        if ($statusFilter !== null && in_array($statusFilter, self::VALID_STATUSES, true)) {
            $sql .= ' AND `e`.`status` = :status';
            $params['status'] = $statusFilter;
        }

        $sql .= ' ORDER BY `e`.`created_at` DESC, `e`.`id` DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Ambil seluruh daftar event untuk halaman Admin (Pending tampil paling atas).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getEventsForAdmin(?string $statusFilter = null): array
    {
        $sql = "SELECT
                    `e`.*,
                    `r`.`name` AS `organizer_role`,
                    COALESCE(NULLIF(TRIM(`pp`.`business_name`), ''), NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `organizer_name`,
                    (
                        SELECT GROUP_CONCAT(`ec`.`name` ORDER BY `ec`.`name` SEPARATOR ', ')
                        FROM `event_category` AS `rel`
                        INNER JOIN `event_categories` AS `ec` ON `ec`.`id` = `rel`.`category_id`
                        WHERE `rel`.`event_id` = `e`.`id`
                    ) AS `category_names`,
                    (
                        SELECT COUNT(*)
                        FROM `event_registrations` AS `er`
                        WHERE `er`.`event_id` = `e`.`id` AND `er`.`status` IN ('Registered', 'Completed')
                    ) AS `participants_count`,
                    (
                        SELECT COUNT(*)
                        FROM `event_registrations` AS `er2`
                        WHERE `er2`.`event_id` = `e`.`id`
                    ) AS `total_registrations_count`,
                    (
                        SELECT `evr`.`rejection_reason`
                        FROM `event_reviews` AS `evr`
                        WHERE `evr`.`event_id` = `e`.`id` AND `evr`.`status` = 'Rejected'
                        ORDER BY `evr`.`id` DESC
                        LIMIT 1
                    ) AS `latest_rejection_reason`
                FROM `events` AS `e`
                INNER JOIN `users` AS `u` ON `u`.`id` = `e`.`created_by`
                INNER JOIN `roles` AS `r` ON `r`.`id` = `u`.`role_id`
                LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `e`.`created_by`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `e`.`created_by`";

        $params = [];
        if ($statusFilter !== null && in_array($statusFilter, self::VALID_STATUSES, true)) {
            $sql .= ' WHERE `e`.`status` = :status';
            $params['status'] = $statusFilter;
        }

        $sql .= " ORDER BY CASE WHEN `e`.`status` = 'Pending' THEN 0 ELSE 1 END ASC, `e`.`created_at` DESC, `e`.`id` DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Hitung ringkasan jumlah event per status (untuk tab filter Admin/Partner).
     *
     * @return array<string, int>
     */
    public function getEventCounts(?int $createdByUserId = null): array
    {
        $sql    = 'SELECT `status`, COUNT(*) AS `total` FROM `events`';
        $params = [];

        if ($createdByUserId !== null) {
            $sql .= ' WHERE `created_by` = :user_id';
            $params['user_id'] = $createdByUserId;
        }

        $sql .= ' GROUP BY `status`';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $counts = [
            'total'     => 0,
            'Draft'     => 0,
            'Pending'   => 0,
            'Rejected'  => 0,
            'Published' => 0,
            'Completed' => 0,
            'Cancelled' => 0,
            'Archived'  => 0,
        ];

        foreach ($stmt->fetchAll() as $row) {
            $st  = (string) $row['status'];
            $cnt = (int) $row['total'];
            $counts['total'] += $cnt;
            if (array_key_exists($st, $counts)) {
                $counts[$st] = $cnt;
            }
        }

        return $counts;
    }

    /**
     * Ambil katalog kegiatan berstatus Published untuk halaman Jelajah Kegiatan Volunteer.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPublishedEventsForVolunteer(string $search = '', int $categoryId = 0): array
    {
        $sql = "SELECT
                    `e`.*,
                    COALESCE(NULLIF(TRIM(`pp`.`business_name`), ''), NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `organizer_name`,
                    (
                        SELECT GROUP_CONCAT(`ec`.`name` ORDER BY `ec`.`name` SEPARATOR ', ')
                        FROM `event_category` AS `rel`
                        INNER JOIN `event_categories` AS `ec` ON `ec`.`id` = `rel`.`category_id`
                        WHERE `rel`.`event_id` = `e`.`id`
                    ) AS `category_names`,
                    (
                        SELECT COUNT(*)
                        FROM `event_registrations` AS `er`
                        WHERE `er`.`event_id` = `e`.`id` AND `er`.`status` = 'Registered'
                    ) AS `participants_count`
                FROM `events` AS `e`
                INNER JOIN `users` AS `u` ON `u`.`id` = `e`.`created_by`
                LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `e`.`created_by`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `e`.`created_by`
                WHERE `e`.`status` = 'Published'";

        $params = [];

        if ($search !== '') {
            $sql .= ' AND (`e`.`title` LIKE :q1 OR `e`.`city` LIKE :q2 OR `e`.`province` LIKE :q3 OR `e`.`description` LIKE :q4)';
            $like          = '%' . $search . '%';
            $params['q1']  = $like;
            $params['q2']  = $like;
            $params['q3']  = $like;
            $params['q4']  = $like;
        }

        if ($categoryId > 0) {
            $sql .= ' AND EXISTS (
                SELECT 1 FROM `event_category` AS `rel_filter`
                WHERE `rel_filter`.`event_id` = `e`.`id` AND `rel_filter`.`category_id` = :category_id
            )';
            $params['category_id'] = $categoryId;
        }

        $sql .= ' ORDER BY `e`.`start_at` ASC, `e`.`id` DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * @param array<int, mixed> $categoryIds
     * @return array<int, int>
     */
    private function normalizeCategoryIds(array $categoryIds): array
    {
        $ids = [];
        foreach ($categoryIds as $rawId) {
            $intId = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($intId !== false) {
                $ids[] = (int) $intId;
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * Pastikan seluruh kategori yang dipilih tersedia dan berstatus aktif.
     *
     * @param array<int, int> $categoryIds
     */
    private function assertActiveCategories(array $categoryIds): void
    {
        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $stmt         = $this->pdo->prepare(
            "SELECT `id` FROM `event_categories` WHERE `id` IN ({$placeholders}) AND `is_active` = 1"
        );
        $stmt->execute($categoryIds);
        $foundIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (count($foundIds) !== count($categoryIds)) {
            throw new RuntimeException('Terdapat kategori kegiatan yang tidak valid atau sedang dinonaktifkan.');
        }
    }

    /**
     * @param array<int, int> $categoryIds
     */
    private function syncEventCategories(int $eventId, array $categoryIds): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO `event_category` (`event_id`, `category_id`) VALUES (:event_id, :category_id)'
        );
        foreach ($categoryIds as $categoryId) {
            $stmt->execute([
                'event_id'    => $eventId,
                'category_id' => $categoryId,
            ]);
        }
    }
}
