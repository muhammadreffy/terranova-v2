<?php

declare(strict_types=1);

// Layanan buat kirim email dari aplikasi (sementara dipakai buat kirim kode OTP lewat SMTP PHPMailer).

use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

class MailerService
{
    private array $mailConfig;

    private string $appName;

    public function __construct(array $mailConfig, string $appName = 'Terranova')
    {
        $this->mailConfig = $mailConfig;
        $this->appName    = $appName;
    }

    // Kirim email berisi kode OTP 6 digit lewat SMTP pakai PHPMailer
    public function sendOtp(string $toEmail, string $otpCode, int $expiryMinutes = 5): void
    {
        $host        = (string) ($this->mailConfig['host'] ?? '');
        $port        = (int) ($this->mailConfig['port'] ?? 2525);
        $username    = (string) ($this->mailConfig['username'] ?? '');
        $password    = (string) ($this->mailConfig['password'] ?? '');
        $encryption  = strtolower((string) ($this->mailConfig['encryption'] ?? 'tls'));
        $fromAddress = (string) ($this->mailConfig['from_address'] ?? 'noreply@terranova.test');
        $fromName    = (string) ($this->mailConfig['from_name'] ?? 'Terranova');

        if ($host === '' || $fromAddress === '') {
            throw new RuntimeException('Konfigurasi SMTP belum lengkap. Periksa pengaturan MAIL_* di .env.');
        }

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host     = $host;
            $mail->Port     = $port;
            $mail->CharSet  = PHPMailer::CHARSET_UTF8;
            $mail->SMTPAuth = ($username !== '' || $password !== '');

            if ($mail->SMTPAuth) {
                $mail->Username = $username;
                $mail->Password = $password;
            }

            // Pilih mode enkripsi SMTP sesuai setting .env (ssl, tls, atau tanpa enkripsi untuk Mailpit lokal)
            if ($encryption === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($encryption === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure  = '';
                $mail->SMTPAutoTLS = false;
            }

            $mail->setFrom($fromAddress, $fromName);
            $mail->addAddress($toEmail);

            $safeAppName = htmlspecialchars($this->appName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $safeOtp     = htmlspecialchars($otpCode, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

            $mail->isHTML(true);
            $mail->Subject = "Kode Verifikasi OTP {$this->appName}: {$otpCode}";
            $mail->Body    = <<<HTML
            <div style="font-family: 'Plus Jakarta Sans', Arial, sans-serif; max-width: 520px; margin: 0 auto; padding: 24px; background-color: #f8faf8; border-radius: 16px; border: 1px solid #e2e8e4;">
                <h2 style="margin: 0 0 12px; color: #163a28; font-size: 20px;">Verifikasi Email {$safeAppName}</h2>
                <p style="margin: 0 0 18px; color: #3f4f46; font-size: 14px; line-height: 1.6;">
                    Gunakan kode OTP 6 digit berikut untuk menyelesaikan verifikasi akun Anda. Kode ini berlaku selama <strong>{$expiryMinutes} menit</strong> dan hanya dapat digunakan satu kali.
                </p>
                <div style="background-color: #ffffff; border: 2px solid #163a28; border-radius: 12px; padding: 16px; text-align: center; margin-bottom: 18px;">
                    <span style="font-size: 30px; font-weight: 800; letter-spacing: 8px; color: #163a28;">{$safeOtp}</span>
                </div>
                <p style="margin: 0; color: #64748b; font-size: 12px; line-height: 1.5;">
                    Jika Anda tidak merasa melakukan permintaan ini di {$safeAppName}, abaikan email ini. Jangan bagikan kode ini kepada siapa pun.
                </p>
            </div>
            HTML;

            $mail->AltBody = "Kode Verifikasi OTP {$this->appName}: {$otpCode}\n\n"
                . "Kode ini berlaku selama {$expiryMinutes} menit dan hanya dapat digunakan satu kali.\n"
                . "Jangan bagikan kode ini kepada siapa pun.";

            $mail->send();
        } catch (PHPMailerException $exception) {
            throw new RuntimeException(
                'Gagal mengirim email OTP melalui SMTP: ' . $exception->getMessage(),
                (int) $exception->getCode(),
                $exception
            );
        }
    }
}
