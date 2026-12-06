<?php

declare(strict_types=1);

// Repository buat ngurus pendaftaran kegiatan (event_registrations) dan bukti kehadiran (event_attendance_submissions).

class EventRegistrationRepository
{
    public const VALID_REGISTRATION_STATUSES = [
        'Registered',
        'Cancelled',
        'Completed',
        'Failed',
    ];

    public const VALID_SUBMISSION_STATUSES = [
        'Pending',
        'Approved',
        'Rejected',
        'Cancelled',
    ];

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Ambil status pendaftaran & kelayakan daftar satu user pada satu event buat ditampilkan di halaman detail
    public function getVolunteerEventRegistrationContext(int $userId, int $eventId): array
    {
        $stmtEvent = $this->pdo->prepare(
            'SELECT `id`, `title`, `status`, `quota`, `start_at`, `end_at`, `registration_deadline`, `proof_submission_deadline`
             FROM `events`
             WHERE `id` = :event_id
             LIMIT 1'
        );
        $stmtEvent->execute(['event_id' => $eventId]);
        $event = $stmtEvent->fetch();

        if ($event === false) {
            throw new RuntimeException('Kegiatan tidak ditemukan.');
        }

        $stmtUser = $this->pdo->prepare(
            'SELECT `up`.`full_name`
             FROM `users` AS `u`
             LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
             WHERE `u`.`id` = :user_id
             LIMIT 1'
        );
        $stmtUser->execute(['user_id' => $userId]);
        $userRow           = $stmtUser->fetch();
        $isProfileComplete = $userRow !== false && trim((string) ($userRow['full_name'] ?? '')) !== '';

        // Ambil riwayat pendaftaran user di event ini
        $stmtRegs = $this->pdo->prepare(
            'SELECT `id`, `status`, `cancellation_source`, `cancelled_at`, `cancellation_reason`, `created_at`
             FROM `event_registrations`
             WHERE `user_id` = :user_id AND `event_id` = :event_id
             ORDER BY `id` DESC'
        );
        $stmtRegs->execute(['user_id' => $userId, 'event_id' => $eventId]);
        $regs = $stmtRegs->fetchAll();

        $activeReg         = null;
        $latestReg         = $regs[0] ?? null;
        $usedQuotaAttempts = 0;

        foreach ($regs as $r) {
            if ((string) $r['status'] === 'Registered' && $activeReg === null) {
                $activeReg = $r;
            }
            if (!((string) $r['status'] === 'Cancelled' && (string) ($r['cancellation_source'] ?? '') === 'System')) {
                $usedQuotaAttempts++;
            }
        }

        // Hitung kuota aktif (hanya pendaftaran berstatus Registered)
        $stmtActiveCount = $this->pdo->prepare(
            "SELECT COUNT(*) AS `total` FROM `event_registrations` WHERE `event_id` = :event_id AND `status` = 'Registered'"
        );
        $stmtActiveCount->execute(['event_id' => $eventId]);
        $activeCount = (int) (($stmtActiveCount->fetch()['total'] ?? 0));

        // Cek bentrok jadwal dengan kegiatan lain yang masih aktif (Registered)
        $stmtConflict = $this->pdo->prepare(
            "SELECT `e`.`id`, `e`.`title`
             FROM `event_registrations` AS `er`
             INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
             WHERE `er`.`user_id` = :user_id
               AND `er`.`status` = 'Registered'
               AND `er`.`event_id` <> :event_id
               AND `e`.`start_at` < :new_end
               AND `e`.`end_at` > :new_start
             LIMIT 1"
        );
        $stmtConflict->execute([
            'user_id'   => $userId,
            'event_id'  => $eventId,
            'new_end'   => (string) $event['end_at'],
            'new_start' => (string) $event['start_at'],
        ]);
        $conflictEvent = $stmtConflict->fetch() ?: null;

        $nowUtc      = $this->nowUtcString();
        $isPublished = (string) $event['status'] === 'Published';
        $beforeRegDl = $nowUtc <= (string) $event['registration_deadline'];
        $beforeStart = $nowUtc < (string) $event['start_at'];
        $quota       = $event['quota'] !== null ? (int) $event['quota'] : null;
        $isFull      = $quota !== null && $activeCount >= $quota;

        $canRegister        = false;
        $cannotReason       = null;
        if ($activeReg !== null) {
            $cannotReason = 'Anda sudah terdaftar pada kegiatan ini.';
        } elseif (!$isPublished) {
            $cannotReason = 'Kegiatan belum dipublikasikan atau sudah ditutup.';
        } elseif (!$beforeRegDl) {
            $cannotReason = 'Batas waktu pendaftaran kegiatan ini sudah berakhir.';
        } elseif (!$isProfileComplete) {
            $cannotReason = 'Lengkapi nama lengkap pada profil Anda terlebih dahulu sebelum mendaftar.';
        } elseif ($usedQuotaAttempts >= 2) {
            $cannotReason = 'Anda telah mencapai batas maksimal 2 kali pendaftaran untuk kegiatan ini.';
        } elseif ($isFull) {
            $cannotReason = 'Kuota peserta kegiatan ini sudah penuh.';
        } elseif ($conflictEvent !== null) {
            $cannotReason = 'Jadwal bertabrakan dengan kegiatan aktif Anda: ' . (string) $conflictEvent['title'] . '.';
        } else {
            $canRegister = true;
        }

        return [
            'active_registration'    => $activeReg,
            'latest_registration'    => $latestReg,
            'used_quota_attempts'    => $usedQuotaAttempts,
            'is_profile_complete'    => $isProfileComplete,
            'active_participants'    => $activeCount,
            'is_full'                => $isFull,
            'conflict_event'         => $conflictEvent,
            'can_register'           => $canRegister,
            'cannot_register_reason' => $cannotReason,
            'can_cancel'             => $activeReg !== null && $beforeStart,
        ];
    }

    // Daftarkan volunteer ke event secara atomik (pakai FOR UPDATE biar kuota & batas 2x daftar aman dari race condition)
    public function registerForEvent(int $userId, int $eventId): int
    {
        try {
            $this->pdo->beginTransaction();

            // 1. Kunci baris user biar pengecekan profil & jatah 2x daftar nggak tabrakan
            $stmtUser = $this->pdo->prepare(
                'SELECT `u`.`id`, `up`.`full_name`
                 FROM `users` AS `u`
                 LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
                 WHERE `u`.`id` = :user_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtUser->execute(['user_id' => $userId]);
            $userRow = $stmtUser->fetch();

            if ($userRow === false) {
                throw new RuntimeException('Akun pengguna tidak ditemukan.');
            }
            if (trim((string) ($userRow['full_name'] ?? '')) === '') {
                throw new RuntimeException('Lengkapi nama lengkap pada profil Anda sebelum mendaftar kegiatan.');
            }

            // 2. Kunci baris event biar kuota terakhir nggak direbut dua user bersamaan
            $stmtEvent = $this->pdo->prepare(
                'SELECT `id`, `title`, `status`, `quota`, `start_at`, `end_at`, `registration_deadline`
                 FROM `events`
                 WHERE `id` = :event_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtEvent->execute(['event_id' => $eventId]);
            $event = $stmtEvent->fetch();

            if ($event === false) {
                throw new RuntimeException('Kegiatan tidak ditemukan.');
            }
            if ((string) $event['status'] !== 'Published') {
                throw new RuntimeException('Hanya kegiatan berstatus Published yang dapat didaftari.');
            }

            $nowUtc = $this->nowUtcString();
            if ($nowUtc > (string) $event['registration_deadline']) {
                throw new RuntimeException('Batas waktu pendaftaran untuk kegiatan ini sudah berakhir.');
            }

            // 3. Cek apakah user sudah punya pendaftaran aktif (Registered)
            $stmtActive = $this->pdo->prepare(
                "SELECT `id` FROM `event_registrations`
                 WHERE `user_id` = :user_id AND `event_id` = :event_id AND `status` = 'Registered'
                 LIMIT 1"
            );
            $stmtActive->execute(['user_id' => $userId, 'event_id' => $eventId]);
            if ($stmtActive->fetch() !== false) {
                throw new RuntimeException('Anda sudah memiliki pendaftaran aktif pada kegiatan ini.');
            }

            // 4. Cek batas maksimal 2x pendaftaran (pembatalan oleh System tidak dihitung)
            $stmtAttempts = $this->pdo->prepare(
                "SELECT COUNT(*) AS `total`
                 FROM `event_registrations`
                 WHERE `user_id` = :user_id
                   AND `event_id` = :event_id
                   AND NOT (`status` = 'Cancelled' AND `cancellation_source` = 'System')"
            );
            $stmtAttempts->execute(['user_id' => $userId, 'event_id' => $eventId]);
            if ((int) (($stmtAttempts->fetch()['total'] ?? 0)) >= 2) {
                throw new RuntimeException('Anda sudah mencapai batas maksimal 2 kali pendaftaran pada kegiatan ini.');
            }

            // 5. Cek kuota peserta aktif (Registered)
            if ($event['quota'] !== null) {
                $stmtQuota = $this->pdo->prepare(
                    "SELECT COUNT(*) AS `total` FROM `event_registrations` WHERE `event_id` = :event_id AND `status` = 'Registered'"
                );
                $stmtQuota->execute(['event_id' => $eventId]);
                if ((int) (($stmtQuota->fetch()['total'] ?? 0)) >= (int) $event['quota']) {
                    throw new RuntimeException('Maaf, kuota peserta untuk kegiatan ini sudah penuh.');
                }
            }

            // 6. Cek bentrok jadwal dengan kegiatan lain yang masih Registered
            $stmtConflict = $this->pdo->prepare(
                "SELECT `e`.`title`
                 FROM `event_registrations` AS `er`
                 INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
                 WHERE `er`.`user_id` = :user_id
                   AND `er`.`status` = 'Registered'
                   AND `er`.`event_id` <> :event_id
                   AND `e`.`start_at` < :new_end
                   AND `e`.`end_at` > :new_start
                 LIMIT 1"
            );
            $stmtConflict->execute([
                'user_id'   => $userId,
                'event_id'  => $eventId,
                'new_end'   => (string) $event['end_at'],
                'new_start' => (string) $event['start_at'],
            ]);
            $conflict = $stmtConflict->fetch();
            if ($conflict !== false) {
                throw new RuntimeException('Jadwal kegiatan ini bertabrakan dengan kegiatan aktif Anda: ' . (string) $conflict['title'] . '.');
            }

            // 7. Simpan pendaftaran baru berstatus Registered
            $stmtInsert = $this->pdo->prepare(
                "INSERT INTO `event_registrations` (`user_id`, `event_id`, `status`)
                 VALUES (:user_id, :event_id, 'Registered')"
            );
            $stmtInsert->execute([
                'user_id'  => $userId,
                'event_id' => $eventId,
            ]);
            $registrationId = (int) $this->pdo->lastInsertId();

            $this->pdo->commit();

            return $registrationId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Batalkan pendaftaran oleh volunteer sendiri (hanya boleh sebelum event dimulai dan tetap memakan 1 jatah)
    public function cancelRegistrationByUser(int $registrationId, int $userId, ?string $reason = null): void
    {
        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT `er`.`id`, `er`.`user_id`, `er`.`status`, `e`.`start_at`
                 FROM `event_registrations` AS `er`
                 INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
                 WHERE `er`.`id` = :id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtLock->execute(['id' => $registrationId]);
            $row = $stmtLock->fetch();

            if ($row === false) {
                throw new RuntimeException('Data pendaftaran kegiatan tidak ditemukan.');
            }
            if ((int) $row['user_id'] !== $userId) {
                throw new RuntimeException('Anda tidak memiliki izin untuk membatalkan pendaftaran ini.');
            }
            if ((string) $row['status'] !== 'Registered') {
                throw new RuntimeException('Hanya pendaftaran berstatus Registered yang dapat dibatalkan.');
            }

            if ($this->nowUtcString() >= (string) $row['start_at']) {
                throw new RuntimeException('Pendaftaran tidak dapat dibatalkan karena kegiatan sudah dimulai.');
            }

            $cleanReason = $reason !== null && trim($reason) !== ''
                ? mb_substr(trim($reason), 0, 500)
                : 'Dibatalkan oleh peserta sebelum kegiatan dimulai.';

            $stmtCancel = $this->pdo->prepare(
                "UPDATE `event_registrations`
                 SET `status` = 'Cancelled',
                     `cancellation_source` = 'User',
                     `cancelled_by` = :cancelled_by,
                     `cancelled_at` = UTC_TIMESTAMP(),
                     `cancellation_reason` = :reason
                 WHERE `id` = :id"
            );
            $stmtCancel->execute([
                'cancelled_by' => $userId,
                'reason'       => $cleanReason,
                'id'           => $registrationId,
            ]);

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Unggah bukti partisipasi volunteer (maksimal 3 percobaan per pendaftaran)
    public function submitAttendanceProof(int $registrationId, int $userId, string $proofRelativePath): int
    {
        try {
            $this->pdo->beginTransaction();

            $stmtLock = $this->pdo->prepare(
                'SELECT `er`.`id`, `er`.`user_id`, `er`.`status`, `e`.`status` AS `event_status`, `e`.`start_at`, `e`.`proof_submission_deadline`
                 FROM `event_registrations` AS `er`
                 INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
                 WHERE `er`.`id` = :id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtLock->execute(['id' => $registrationId]);
            $reg = $stmtLock->fetch();

            if ($reg === false) {
                throw new RuntimeException('Data pendaftaran kegiatan tidak ditemukan.');
            }
            if ((int) $reg['user_id'] !== $userId) {
                throw new RuntimeException('Anda tidak memiliki izin untuk mengunggah bukti pada pendaftaran ini.');
            }
            if ((string) $reg['status'] !== 'Registered') {
                throw new RuntimeException('Bukti kehadiran hanya dapat diunggah untuk pendaftaran berstatus Registered.');
            }
            if ((string) $reg['event_status'] === 'Cancelled') {
                throw new RuntimeException('Kegiatan ini telah dibatalkan sehingga bukti kehadiran tidak dapat dikirim.');
            }

            $nowUtc = $this->nowUtcString();
            if ($nowUtc < (string) $reg['start_at']) {
                throw new RuntimeException('Pengumpulan bukti kehadiran baru dibuka saat kegiatan dimulai.');
            }
            if ($nowUtc > (string) $reg['proof_submission_deadline']) {
                throw new RuntimeException('Batas waktu pengumpulan bukti kehadiran untuk kegiatan ini sudah berakhir.');
            }

            // Kunci semua submission sebelumnya untuk pendaftaran ini biar nomor percobaan aman
            $stmtSubs = $this->pdo->prepare(
                'SELECT `id`, `attempt_number`, `status`
                 FROM `event_attendance_submissions`
                 WHERE `registration_id` = :reg_id
                 ORDER BY `attempt_number` ASC
                 FOR UPDATE'
            );
            $stmtSubs->execute(['reg_id' => $registrationId]);
            $subs = $stmtSubs->fetchAll();

            $maxAttempt = 0;
            foreach ($subs as $sub) {
                $st = (string) $sub['status'];
                if ($st === 'Pending') {
                    throw new RuntimeException('Bukti kehadiran Anda sebelumnya masih menunggu pemeriksaan.');
                }
                if ($st === 'Approved') {
                    throw new RuntimeException('Bukti kehadiran untuk pendaftaran ini sudah disetujui.');
                }
                $maxAttempt = max($maxAttempt, (int) $sub['attempt_number']);
            }

            if (count($subs) >= 3 || $maxAttempt >= 3) {
                throw new RuntimeException('Anda sudah mencapai batas maksimal 3 kali percobaan unggah bukti kehadiran.');
            }

            $nextAttempt = $maxAttempt + 1;

            $stmtInsert = $this->pdo->prepare(
                "INSERT INTO `event_attendance_submissions` (
                    `registration_id`, `attempt_number`, `proof_image`, `status`
                 ) VALUES (
                    :registration_id, :attempt_number, :proof_image, 'Pending'
                 )"
            );
            $stmtInsert->execute([
                'registration_id' => $registrationId,
                'attempt_number'  => $nextAttempt,
                'proof_image'     => $proofRelativePath,
            ]);
            $submissionId = (int) $this->pdo->lastInsertId();

            $this->pdo->commit();

            return $submissionId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Hitung jumlah pendaftaran volunteer berdasarkan statusnya untuk tab filter
    public function getVolunteerRegistrationCounts(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT `status`, COUNT(*) AS `total`
             FROM `event_registrations`
             WHERE `user_id` = :user_id
             GROUP BY `status`'
        );
        $stmt->execute(['user_id' => $userId]);

        $counts = [
            'total'      => 0,
            'Registered' => 0,
            'Completed'  => 0,
            'Cancelled'  => 0,
            'Failed'     => 0,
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

    // Ambil daftar pendaftaran kegiatan milik volunteer beserta histori submission-nya
    public function getVolunteerRegistrations(int $userId, ?string $statusFilter = null): array
    {
        $sql = "SELECT
                    `er`.`id` AS `registration_id`,
                    `er`.`event_id`,
                    `er`.`status` AS `registration_status`,
                    `er`.`cancellation_source`,
                    `er`.`cancelled_at`,
                    `er`.`cancellation_reason`,
                    `er`.`created_at` AS `registered_at`,
                    `e`.`title`,
                    `e`.`image` AS `event_image`,
                    `e`.`city`,
                    `e`.`province`,
                    `e`.`timezone`,
                    `e`.`points`,
                    `e`.`start_at`,
                    `e`.`end_at`,
                    `e`.`proof_submission_deadline`,
                    `e`.`status` AS `event_status`,
                    COALESCE(NULLIF(TRIM(`pp`.`business_name`), ''), NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `organizer_name`,
                    (
                        SELECT GROUP_CONCAT(`ec`.`name` ORDER BY `ec`.`name` SEPARATOR ', ')
                        FROM `event_category` AS `rel`
                        INNER JOIN `event_categories` AS `ec` ON `ec`.`id` = `rel`.`category_id`
                        WHERE `rel`.`event_id` = `e`.`id`
                    ) AS `category_names`
                FROM `event_registrations` AS `er`
                INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
                INNER JOIN `users` AS `u` ON `u`.`id` = `e`.`created_by`
                LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `e`.`created_by`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `e`.`created_by`
                WHERE `er`.`user_id` = :user_id";

        $params = ['user_id' => $userId];
        if ($statusFilter !== null && in_array($statusFilter, self::VALID_REGISTRATION_STATUSES, true)) {
            $sql .= ' AND `er`.`status` = :status';
            $params['status'] = $statusFilter;
        }

        $sql .= " ORDER BY CASE WHEN `er`.`status` = 'Registered' THEN 0 ELSE 1 END ASC, `e`.`start_at` DESC, `er`.`id` DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        if (empty($rows)) {
            return [];
        }

        $regIds = array_map(static fn (array $r): int => (int) $r['registration_id'], $rows);
        $subsByReg = $this->getSubmissionsGroupedByRegistration($regIds);
        $nowUtc    = $this->nowUtcString();

        foreach ($rows as &$row) {
            $regId      = (int) $row['registration_id'];
            $subs       = $subsByReg[$regId] ?? [];
            $latestSub  = !empty($subs) ? $subs[count($subs) - 1] : null;
            $subCount   = count($subs);
            $regStatus  = (string) $row['registration_status'];
            $evStatus   = (string) $row['event_status'];
            $latestSt   = $latestSub !== null ? (string) $latestSub['status'] : null;

            $canCancel = $regStatus === 'Registered' && $nowUtc < (string) $row['start_at'];
            $canUpload = $regStatus === 'Registered'
                && $evStatus !== 'Cancelled'
                && $nowUtc >= (string) $row['start_at']
                && $nowUtc <= (string) $row['proof_submission_deadline']
                && $latestSt !== 'Pending'
                && $latestSt !== 'Approved'
                && $subCount < 3;

            $row['submissions']       = $subs;
            $row['latest_submission'] = $latestSub;
            $row['attempt_count']     = $subCount;
            $row['can_cancel']        = $canCancel;
            $row['can_upload_proof']  = $canUpload;
            $row['is_before_start']   = $nowUtc < (string) $row['start_at'];
            $row['is_after_deadline'] = $nowUtc > (string) $row['proof_submission_deadline'];
        }
        unset($row);

        return $rows;
    }

    // Ambil daftar event milik Partner untuk dropdown filter di halaman Peserta & Bukti Hadir
    public function getPartnerOwnedEventsForFilter(int $partnerUserId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT `id`, `title`, `status`, `start_at`, `timezone`
             FROM `events`
             WHERE `created_by` = :partner_id
               AND `status` IN ('Published', 'Completed', 'Cancelled')
             ORDER BY `start_at` DESC, `id` DESC"
        );
        $stmt->execute(['partner_id' => $partnerUserId]);

        return $stmt->fetchAll();
    }

    // Hitung jumlah submission bukti kehadiran untuk Partner (bisa difilter per event milik sendiri)
    public function getSubmissionCountsForPartner(int $partnerUserId, int $eventIdFilter = 0): array
    {
        $sql = 'SELECT `eas`.`status`, COUNT(*) AS `total`
                FROM `event_attendance_submissions` AS `eas`
                INNER JOIN `event_registrations` AS `er` ON `er`.`id` = `eas`.`registration_id`
                INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
                WHERE `e`.`created_by` = :partner_id';

        $params = ['partner_id' => $partnerUserId];
        if ($eventIdFilter > 0) {
            $sql .= ' AND `e`.`id` = :event_id';
            $params['event_id'] = $eventIdFilter;
        }
        $sql .= ' GROUP BY `eas`.`status`';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $this->mapSubmissionCounts($stmt->fetchAll());
    }

    // Ambil daftar bukti kehadiran untuk event milik Partner saja
    public function getSubmissionsForPartner(int $partnerUserId, ?string $statusFilter = null, int $eventIdFilter = 0): array
    {
        $sql = "SELECT
                    `eas`.`id` AS `submission_id`,
                    `eas`.`registration_id`,
                    `eas`.`attempt_number`,
                    `eas`.`proof_image`,
                    `eas`.`status` AS `submission_status`,
                    `eas`.`reviewed_at`,
                    `eas`.`rejection_reason`,
                    `eas`.`created_at` AS `submitted_at`,
                    `er`.`status` AS `registration_status`,
                    `e`.`id` AS `event_id`,
                    `e`.`title` AS `event_title`,
                    `e`.`points` AS `event_points`,
                    `e`.`timezone`,
                    `e`.`start_at`,
                    `e`.`proof_submission_deadline`,
                    `e`.`status` AS `event_status`,
                    `u`.`email` AS `participant_email`,
                    COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `participant_name`,
                    COALESCE(NULLIF(TRIM(`rup`.`full_name`), ''), `ru`.`email`) AS `reviewer_name`
                FROM `event_attendance_submissions` AS `eas`
                INNER JOIN `event_registrations` AS `er` ON `er`.`id` = `eas`.`registration_id`
                INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
                INNER JOIN `users` AS `u` ON `u`.`id` = `er`.`user_id`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
                LEFT JOIN `users` AS `ru` ON `ru`.`id` = `eas`.`reviewed_by`
                LEFT JOIN `user_profiles` AS `rup` ON `rup`.`user_id` = `ru`.`id`
                WHERE `e`.`created_by` = :partner_id";

        $params = ['partner_id' => $partnerUserId];
        if ($eventIdFilter > 0) {
            $sql .= ' AND `e`.`id` = :event_id';
            $params['event_id'] = $eventIdFilter;
        }
        if ($statusFilter !== null && in_array($statusFilter, self::VALID_SUBMISSION_STATUSES, true)) {
            $sql .= ' AND `eas`.`status` = :status';
            $params['status'] = $statusFilter;
        }

        $sql .= " ORDER BY CASE WHEN `eas`.`status` = 'Pending' THEN 0 ELSE 1 END ASC, `eas`.`created_at` DESC, `eas`.`id` DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Ambil daftar peserta terdaftar pada event milik Partner (buat tab Daftar Peserta)
    public function getParticipantsForPartner(int $partnerUserId, int $eventIdFilter = 0): array
    {
        $sql = "SELECT
                    `er`.`id` AS `registration_id`,
                    `er`.`status` AS `registration_status`,
                    `er`.`created_at` AS `registered_at`,
                    `e`.`id` AS `event_id`,
                    `e`.`title` AS `event_title`,
                    `e`.`timezone`,
                    `e`.`start_at`,
                    `u`.`email` AS `participant_email`,
                    COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `participant_name`,
                    `eas`.`attempt_number` AS `latest_attempt`,
                    `eas`.`status` AS `latest_submission_status`
                FROM `event_registrations` AS `er`
                INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
                INNER JOIN `users` AS `u` ON `u`.`id` = `er`.`user_id`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
                LEFT JOIN `event_attendance_submissions` AS `eas`
                    ON `eas`.`id` = (
                        SELECT MAX(`eas2`.`id`)
                        FROM `event_attendance_submissions` AS `eas2`
                        WHERE `eas2`.`registration_id` = `er`.`id`
                    )
                WHERE `e`.`created_by` = :partner_id";

        $params = ['partner_id' => $partnerUserId];
        if ($eventIdFilter > 0) {
            $sql .= ' AND `e`.`id` = :event_id';
            $params['event_id'] = $eventIdFilter;
        }

        $sql .= ' ORDER BY `e`.`start_at` DESC, `er`.`id` DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Hitung jumlah submission bukti kehadiran untuk halaman Admin (resmi atau seluruh event)
    public function getSubmissionCountsForAdmin(string $scope = 'official'): array
    {
        $sql = "SELECT `eas`.`status`, COUNT(*) AS `total`
                FROM `event_attendance_submissions` AS `eas`
                INNER JOIN `event_registrations` AS `er` ON `er`.`id` = `eas`.`registration_id`
                INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
                INNER JOIN `users` AS `cu` ON `cu`.`id` = `e`.`created_by`
                INNER JOIN `roles` AS `cr` ON `cr`.`id` = `cu`.`role_id`";

        if ($scope === 'official') {
            $sql .= " WHERE `cr`.`name` = 'Admin'";
        }
        $sql .= ' GROUP BY `eas`.`status`';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $this->mapSubmissionCounts($stmt->fetchAll());
    }

    // Ambil daftar bukti kehadiran untuk Admin (bisa mode resmi Terranova atau moderasi semua event)
    public function getSubmissionsForAdmin(?string $statusFilter = null, string $scope = 'official'): array
    {
        $sql = "SELECT
                    `eas`.`id` AS `submission_id`,
                    `eas`.`registration_id`,
                    `eas`.`attempt_number`,
                    `eas`.`proof_image`,
                    `eas`.`status` AS `submission_status`,
                    `eas`.`reviewed_at`,
                    `eas`.`rejection_reason`,
                    `eas`.`created_at` AS `submitted_at`,
                    `er`.`status` AS `registration_status`,
                    `e`.`id` AS `event_id`,
                    `e`.`title` AS `event_title`,
                    `e`.`points` AS `event_points`,
                    `e`.`timezone`,
                    `e`.`start_at`,
                    `e`.`proof_submission_deadline`,
                    `e`.`status` AS `event_status`,
                    `cr`.`name` AS `organizer_role`,
                    COALESCE(NULLIF(TRIM(`pp`.`business_name`), ''), NULLIF(TRIM(`cup`.`full_name`), ''), `cu`.`email`) AS `organizer_name`,
                    `u`.`email` AS `participant_email`,
                    COALESCE(NULLIF(TRIM(`up`.`full_name`), ''), `u`.`email`) AS `participant_name`,
                    COALESCE(NULLIF(TRIM(`rup`.`full_name`), ''), `ru`.`email`) AS `reviewer_name`
                FROM `event_attendance_submissions` AS `eas`
                INNER JOIN `event_registrations` AS `er` ON `er`.`id` = `eas`.`registration_id`
                INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
                INNER JOIN `users` AS `cu` ON `cu`.`id` = `e`.`created_by`
                INNER JOIN `roles` AS `cr` ON `cr`.`id` = `cu`.`role_id`
                LEFT JOIN `partner_profiles` AS `pp` ON `pp`.`user_id` = `cu`.`id`
                LEFT JOIN `user_profiles` AS `cup` ON `cup`.`user_id` = `cu`.`id`
                INNER JOIN `users` AS `u` ON `u`.`id` = `er`.`user_id`
                LEFT JOIN `user_profiles` AS `up` ON `up`.`user_id` = `u`.`id`
                LEFT JOIN `users` AS `ru` ON `ru`.`id` = `eas`.`reviewed_by`
                LEFT JOIN `user_profiles` AS `rup` ON `rup`.`user_id` = `ru`.`id`
                WHERE 1=1";

        $params = [];
        if ($scope === 'official') {
            $sql .= " AND `cr`.`name` = 'Admin'";
        }
        if ($statusFilter !== null && in_array($statusFilter, self::VALID_SUBMISSION_STATUSES, true)) {
            $sql .= ' AND `eas`.`status` = :status';
            $params['status'] = $statusFilter;
        }

        $sql .= " ORDER BY CASE WHEN `eas`.`status` = 'Pending' THEN 0 ELSE 1 END ASC, `eas`.`created_at` DESC, `eas`.`id` DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Proses Approve atau Reject bukti kehadiran dalam satu transaksi PDO atomik.
     * Saat Approve, langsung ubah registrasi jadi Completed, catat poin Earn, evaluasi level, dan cek badge.
     */
    public function reviewSubmission(
        int $submissionId,
        int $reviewerId,
        string $reviewerRole,
        string $decision,
        ?string $rejectionReason = null
    ): array {
        if (!in_array($decision, ['approve', 'reject'], true)) {
            throw new RuntimeException('Keputusan pemeriksaan bukti tidak valid.');
        }

        if (!in_array($reviewerRole, ['Admin', 'Partner'], true)) {
            throw new RuntimeException('Role Anda tidak memiliki kewenangan memeriksa bukti kehadiran.');
        }

        $cleanReason = trim((string) $rejectionReason);
        if ($decision === 'reject') {
            if ($cleanReason === '') {
                throw new RuntimeException('Alasan penolakan wajib diisi.');
            }
            if (mb_strlen($cleanReason) < 10) {
                throw new RuntimeException('Alasan penolakan minimal 10 karakter agar jelas bagi peserta.');
            }
            if (mb_strlen($cleanReason) > 2000) {
                throw new RuntimeException('Alasan penolakan maksimal 2.000 karakter.');
            }
        }

        try {
            $this->pdo->beginTransaction();

            // Kunci baris submission, pendaftaran, dan event sekaligus biar nggak ada double approve
            $stmtLock = $this->pdo->prepare(
                'SELECT
                    `eas`.`id` AS `submission_id`,
                    `eas`.`registration_id`,
                    `eas`.`attempt_number`,
                    `eas`.`status` AS `submission_status`,
                    `er`.`user_id` AS `participant_id`,
                    `er`.`status` AS `registration_status`,
                    `e`.`id` AS `event_id`,
                    `e`.`created_by` AS `event_creator_id`,
                    `e`.`title` AS `event_title`,
                    `e`.`points` AS `event_points`,
                    `e`.`status` AS `event_status`,
                    `e`.`proof_submission_deadline`,
                    `cr`.`name` AS `event_creator_role`
                 FROM `event_attendance_submissions` AS `eas`
                 INNER JOIN `event_registrations` AS `er` ON `er`.`id` = `eas`.`registration_id`
                 INNER JOIN `events` AS `e` ON `e`.`id` = `er`.`event_id`
                 INNER JOIN `users` AS `cu` ON `cu`.`id` = `e`.`created_by`
                 INNER JOIN `roles` AS `cr` ON `cr`.`id` = `cu`.`role_id`
                 WHERE `eas`.`id` = :submission_id
                 LIMIT 1
                 FOR UPDATE'
            );
            $stmtLock->execute(['submission_id' => $submissionId]);
            $row = $stmtLock->fetch();

            if ($row === false) {
                throw new RuntimeException('Data bukti kehadiran tidak ditemukan.');
            }

            // Validasi kewenangan pemeriksa
            if ((int) $row['participant_id'] === $reviewerId) {
                throw new RuntimeException('Anda tidak dapat memeriksa bukti partisipasi milik Anda sendiri.');
            }
            if ($reviewerRole === 'Partner' && (int) $row['event_creator_id'] !== $reviewerId) {
                throw new RuntimeException('Partner hanya dapat memeriksa bukti kehadiran pada kegiatan miliknya sendiri.');
            }

            if ((string) $row['submission_status'] !== 'Pending') {
                throw new RuntimeException('Hanya bukti kehadiran berstatus Pending yang dapat diperiksa.');
            }
            if ((string) $row['registration_status'] !== 'Registered') {
                throw new RuntimeException('Status pendaftaran peserta sudah bukan Registered.');
            }
            if ((string) $row['event_status'] === 'Cancelled') {
                throw new RuntimeException('Kegiatan sudah dibatalkan sehingga bukti tidak dapat diproses.');
            }

            $registrationId = (int) $row['registration_id'];

            // Pastikan belum ada submission lain yang sudah Approved di pendaftaran ini
            $stmtHasApproved = $this->pdo->prepare(
                "SELECT `id` FROM `event_attendance_submissions`
                 WHERE `registration_id` = :reg_id AND `status` = 'Approved'
                 LIMIT 1"
            );
            $stmtHasApproved->execute(['reg_id' => $registrationId]);
            if ($stmtHasApproved->fetch() !== false) {
                throw new RuntimeException('Pendaftaran ini sudah memiliki bukti kehadiran yang disetujui.');
            }

            if ($decision === 'approve') {
                $stmtApproveSub = $this->pdo->prepare(
                    "UPDATE `event_attendance_submissions`
                     SET `status` = 'Approved',
                         `reviewed_by` = :reviewed_by,
                         `reviewed_at` = UTC_TIMESTAMP(),
                         `rejection_reason` = NULL
                     WHERE `id` = :id"
                );
                $stmtApproveSub->execute([
                    'reviewed_by' => $reviewerId,
                    'id'          => $submissionId,
                ]);

                $stmtCompleteReg = $this->pdo->prepare(
                    "UPDATE `event_registrations`
                     SET `status` = 'Completed'
                     WHERE `id` = :reg_id"
                );
                $stmtCompleteReg->execute(['reg_id' => $registrationId]);

                $gamification   = new GamificationService($this->pdo);
                $gamificationRes = $gamification->awardEventCompletion(
                    (int) $row['participant_id'],
                    $registrationId,
                    (int) $row['event_points'],
                    (string) $row['event_title']
                );

                $this->pdo->commit();

                return [
                    'decision'     => 'Approved',
                    'gamification' => $gamificationRes,
                ];
            }

            // Jika ditolak (Reject): simpan alasan dan cek apakah pendaftaran langsung Failed
            $stmtRejectSub = $this->pdo->prepare(
                "UPDATE `event_attendance_submissions`
                 SET `status` = 'Rejected',
                     `reviewed_by` = :reviewed_by,
                     `reviewed_at` = UTC_TIMESTAMP(),
                     `rejection_reason` = :reason
                 WHERE `id` = :id"
            );
            $stmtRejectSub->execute([
                'reviewed_by' => $reviewerId,
                'reason'      => $cleanReason,
                'id'          => $submissionId,
            ]);

            $attemptNumber = (int) $row['attempt_number'];
            $isPastDeadline = $this->nowUtcString() > (string) $row['proof_submission_deadline'];
            $markedFailed   = $attemptNumber >= 3 || $isPastDeadline;

            if ($markedFailed) {
                $stmtFailReg = $this->pdo->prepare(
                    "UPDATE `event_registrations`
                     SET `status` = 'Failed'
                     WHERE `id` = :reg_id"
                );
                $stmtFailReg->execute(['reg_id' => $registrationId]);
            }

            $this->pdo->commit();

            return [
                'decision'      => 'Rejected',
                'marked_failed' => $markedFailed,
            ];
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Ambil histori semua submission milik daftar registration_id tertentu
    private function getSubmissionsGroupedByRegistration(array $registrationIds): array
    {
        if (empty($registrationIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($registrationIds), '?'));
        $stmt         = $this->pdo->prepare(
            "SELECT `id`, `registration_id`, `attempt_number`, `proof_image`, `status`, `reviewed_at`, `rejection_reason`, `created_at`
             FROM `event_attendance_submissions`
             WHERE `registration_id` IN ({$placeholders})
             ORDER BY `attempt_number` ASC, `id` ASC"
        );
        $stmt->execute(array_values($registrationIds));

        $grouped = [];
        foreach ($stmt->fetchAll() as $sub) {
            $grouped[(int) $sub['registration_id']][] = $sub;
        }

        return $grouped;
    }

    private function mapSubmissionCounts(array $rows): array
    {
        $counts = [
            'total'     => 0,
            'Pending'   => 0,
            'Approved'  => 0,
            'Rejected'  => 0,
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
