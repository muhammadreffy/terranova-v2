<?php

declare(strict_types=1);

class OtpRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Cek rate limit sliding-window yang disimpan di sesi.
     * Mengembalikan sisa waktu tunggu (detik) jika melebihi batas, atau null kalau masih aman.
     */
    public function checkRateLimit(string $sessionKey, int $maxAttempts = 3, int $windowSeconds = 600): ?int
    {
        $now      = time();
        $attempts = $_SESSION[$sessionKey] ?? [];
        if (!is_array($attempts)) {
            $attempts = [];
        }

        $cutoff   = $now - $windowSeconds;
        $attempts = array_values(array_filter(
            $attempts,
            static fn (mixed $ts): bool => is_int($ts) && $ts > $cutoff
        ));
        $_SESSION[$sessionKey] = $attempts;

        if (count($attempts) >= $maxAttempts) {
            $oldestAttempt = (int) min($attempts);

            return max(1, ($oldestAttempt + $windowSeconds) - $now);
        }

        return null;
    }

    /**
     * Catat timestamp pengiriman OTP yang berhasil untuk hitungan rate limit sliding-window.
     */
    public function recordRateLimitAttempt(string $sessionKey): void
    {
        if (!isset($_SESSION[$sessionKey]) || !is_array($_SESSION[$sessionKey])) {
            $_SESSION[$sessionKey] = [];
        }
        $_SESSION[$sessionKey][] = time();
    }

    /**
     * Nonaktifkan OTP yang masih aktif untuk email tertentu (pakai UTC NOW()).
     */
    public function invalidateActiveByEmail(string $email): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE `email_otps`
             SET `invalidated_at` = NOW()
             WHERE `email` = :email AND `used_at` IS NULL AND `invalidated_at` IS NULL'
        );
        $stmt->execute(['email' => $email]);
    }

    /**
     * Nonaktifkan OTP lama yang masih aktif lalu simpan hash OTP baru secara atomik.
     *
     * @return array{id: int, expires_timestamp: int}
     */
    public function createOtp(string $email, string $otpHash, int $expiryMinutes = 5): array
    {
        try {
            $this->pdo->beginTransaction();

            $this->invalidateActiveByEmail($email);

            $stmtInsert = $this->pdo->prepare(
                'INSERT INTO `email_otps` (`email`, `otp_hash`, `expires_at`)
                 VALUES (:email, :otp_hash, DATE_ADD(NOW(), INTERVAL :minutes MINUTE))'
            );
            $stmtInsert->execute([
                'email'    => $email,
                'otp_hash' => $otpHash,
                'minutes'  => $expiryMinutes,
            ]);

            $id = (int) $this->pdo->lastInsertId();

            $stmtTs = $this->pdo->prepare(
                'SELECT UNIX_TIMESTAMP(`expires_at`) AS `expires_ts` FROM `email_otps` WHERE `id` = :id LIMIT 1'
            );
            $stmtTs->execute(['id' => $id]);
            $row = $stmtTs->fetch();

            $this->pdo->commit();

            return [
                'id'                => $id,
                'expires_timestamp' => $row !== false ? (int) $row['expires_ts'] : (time() + ($expiryMinutes * 60)),
            ];
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Cari OTP yang masih aktif untuk email tertentu beserta status kedaluwarsanya (UTC).
     *
     * @return array<string, mixed>|null
     */
    public function findActiveByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT *, (`expires_at` < NOW()) AS `is_expired`
             FROM `email_otps`
             WHERE `email` = :email AND `used_at` IS NULL AND `invalidated_at` IS NULL
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Cari OTP yang masih aktif dan belum kedaluwarsa untuk email tertentu (UTC).
     *
     * @return array<string, mixed>|null
     */
    public function findValidActiveByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM `email_otps`
             WHERE `email` = :email AND `used_at` IS NULL AND `invalidated_at` IS NULL AND `expires_at` > NOW()
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Tandai record OTP sudah dipakai (UTC NOW()).
     */
    public function markAsUsed(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE `email_otps` SET `used_at` = NOW() WHERE `id` = :id AND `used_at` IS NULL'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
