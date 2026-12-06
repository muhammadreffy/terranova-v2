<?php

declare(strict_types=1);

// Halaman login pakai kode OTP email (langkah 1: kirim OTP, langkah 2: verifikasi OTP).

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/guards/guest_guard.php';

// Aturan OTP login: berlaku 5 menit, maksimal kirim ulang 3 kali per 10 menit
const LOGIN_OTP_EXPIRY_MINUTES = 5;
const LOGIN_OTP_MAX_ATTEMPTS   = 3;
const LOGIN_OTP_WINDOW_SECONDS = 600;

$userRepo = new UserRepository($pdo);
$otpRepo  = new OtpRepository($pdo);
$mailer   = new MailerService($mailConfig, (string) ($appConfig['name'] ?? 'Terranova'));

// Semua form POST diproses pakai pola Post-Redirect-Get (PRG) biar nggak ke-submit ulang pas refresh
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Cek token CSRF dulu biar form-nya aman dan bukan kiriman palsu
    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.');
        redirect('/login.php');
    }

    $action = (string) ($_POST['action'] ?? '');

    // Tombol "Ubah email" buat balik lagi ke langkah 1
    if ($action === 'reset') {
        unset($_SESSION['login']);
        redirect('/login.php');
    }

    // Langkah 1: Cek email, cek batas kirim OTP, lalu kirim kode OTP 6 digit ke email
    if ($action === 'send_otp') {
        $loginState = $_SESSION['login'] ?? [];
        $isResend   = (string) ($_POST['resend'] ?? '') === '1';
        $emailRaw   = $isResend
            ? (string) ($loginState['email'] ?? '')
            : (string) ($_POST['email'] ?? '');
        $email = strtolower(trim($emailRaw));

        $waitSeconds = $otpRepo->checkRateLimit('login_otp_attempts', LOGIN_OTP_MAX_ATTEMPTS, LOGIN_OTP_WINDOW_SECONDS);
        if ($waitSeconds !== null) {
            $waitLabel = $waitSeconds >= 60
                ? ((int) ceil($waitSeconds / 60)) . ' menit'
                : $waitSeconds . ' detik';
            setFlashError("Terlalu banyak permintaan kode OTP. Silakan coba lagi dalam {$waitLabel}.", ['email' => $email]);
            redirect('/login.php');
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            setFlashError('Masukkan alamat email yang valid.', ['email' => $email]);
            redirect('/login.php');
        }

        $user = $userRepo->findByEmailWithRole($email);
        if ($user === null) {
            setFlashError('Email belum terdaftar. Silakan periksa kembali atau buat akun baru.', ['email' => $email]);
            redirect('/login.php');
        }

        // Kalau OTP sebelumnya belum habis waktunya, jangan bikin OTP baru dulu
        $activeOtp = $otpRepo->findValidActiveByEmail($email);
        if ($activeOtp !== null) {
            $expiresTimestamp = (new DateTimeImmutable((string) $activeOtp['expires_at'], new DateTimeZone('UTC')))->getTimestamp();
            $_SESSION['login'] = [
                'step'           => 2,
                'email'          => $email,
                'otp_expires_at' => $expiresTimestamp,
            ];
            setFlashError('Kode OTP sebelumnya masih aktif. Silakan tunggu hingga masa berlaku habis sebelum mengirim ulang.');
            redirect('/login.php');
        }

        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpHash = password_hash($otpCode, PASSWORD_DEFAULT);

        try {
            $otpResult = $otpRepo->createOtp($email, $otpHash, LOGIN_OTP_EXPIRY_MINUTES);
        } catch (Throwable $exception) {
            setFlashError('Terjadi kesalahan saat menyiapkan kode OTP. Silakan coba lagi.', ['email' => $email]);
            redirect('/login.php');
        }

        // Kalau email gagal terkirim, matikan OTP yang barusan dibuat biar user nggak nyangkut
        try {
            $mailer->sendOtp($email, $otpCode, LOGIN_OTP_EXPIRY_MINUTES);
        } catch (Throwable $exception) {
            $otpRepo->invalidateActiveByEmail($email);
            setFlashError('Gagal mengirim kode OTP ke email Anda (' . $exception->getMessage() . ').', ['email' => $email]);
            redirect('/login.php');
        }

        $otpRepo->recordRateLimitAttempt('login_otp_attempts');
        $_SESSION['login'] = [
            'step'           => 2,
            'email'          => $email,
            'otp_expires_at' => $otpResult['expires_timestamp'],
        ];

        setFlashSuccess(
            $isResend
                ? 'Kode OTP baru telah dikirim ulang ke email Anda.'
                : 'Kode OTP 6-digit telah dikirim ke email Anda. Silakan periksa kotak masuk atau folder spam.'
        );
        redirect('/login.php');
    }

    // Langkah 2: Cocokkan kode OTP 6 digit yang diketik user lalu buat session login
    if ($action === 'verify_otp') {
        $loginState = $_SESSION['login'] ?? [];
        $step       = (int) ($loginState['step'] ?? 1);
        $email      = (string) ($loginState['email'] ?? '');

        if ($step !== 2 || $email === '') {
            unset($_SESSION['login']);
            setFlashError('Sesi login tidak ditemukan atau telah berakhir. Silakan ulangi dari awal.');
            redirect('/login.php');
        }

        $otpCode = trim((string) ($_POST['otp'] ?? ''));
        if (!preg_match('/^\d{6}$/', $otpCode)) {
            setFlashError('Masukkan 6 digit angka kode OTP yang valid.');
            redirect('/login.php');
        }

        $otpRow = $otpRepo->findActiveByEmail($email);
        if ($otpRow === null) {
            setFlashError('Kode OTP tidak ditemukan atau sudah tidak aktif. Silakan kirim ulang kode.');
            redirect('/login.php');
        }

        if ((int) ($otpRow['is_expired'] ?? 0) === 1) {
            setFlashError('Kode OTP sudah kedaluwarsa. Silakan klik "Kirim ulang kode" untuk mendapatkan kode baru.');
            redirect('/login.php');
        }

        if (!password_verify($otpCode, (string) $otpRow['otp_hash'])) {
            setFlashError('Kode OTP yang Anda masukkan salah. Silakan periksa kembali.');
            redirect('/login.php');
        }

        $user = $userRepo->findByEmailWithRole($email);
        if ($user === null) {
            unset($_SESSION['login']);
            setFlashError('Akun tidak ditemukan. Silakan periksa email Anda atau daftar akun baru.');
            redirect('/login.php');
        }

        // Tandai OTP sudah dipakai dan catat email sudah terverifikasi dalam satu transaksi
        try {
            $pdo->beginTransaction();
            $otpRepo->markAsUsed((int) $otpRow['id']);
            if (empty($user['email_verified_at'])) {
                $userRepo->markEmailVerified((int) $user['id'], gmdate('Y-m-d H:i:s'));
            }
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            setFlashError('Gagal memverifikasi login. Silakan coba beberapa saat lagi.');
            redirect('/login.php');
        }

        unset($_SESSION['login'], $_SESSION['login_otp_attempts']);
        regenerate_session();

        $roleName    = (string) ($user['role_name'] ?? 'User');
        $accountType = (string) ($user['account_type'] ?? 'personal');

        $_SESSION['user_id']      = (int) $user['id'];
        $_SESSION['user_email']   = (string) $user['email'];
        $_SESSION['role_id']      = (int) $user['role_id'];
        $_SESSION['role_name']    = $roleName;
        $_SESSION['account_type'] = $accountType;

        // Siapkan modal selamat datang lalu arahkan ke dasbor sesuai role
        setAuthModal(
            'login',
            'Anda Berhasil Masuk!',
            'Selamat datang kembali di Terranova. Senang melihat Anda kembali melanjutkan aksi hijau hari ini.',
            'Lanjut ke Dasbor'
        );

        redirect(getDashboardPathByRole($roleName, $accountType));
    }

    redirect('/login.php');
}

// Ambil state login dan pesan flash buat ditampilin di halaman login
$loginState = $_SESSION['login'] ?? [];
$flash      = consumeFlash();

$step = (int) ($loginState['step'] ?? 1);
if ($step !== 2 || empty($loginState['email'])) {
    $step = 1;
}

$old          = is_array($flash['old'] ?? null) ? $flash['old'] : [];
$authModal    = is_array($flash['auth_modal'] ?? null) ? $flash['auth_modal'] : null;
$email        = (string) ($loginState['email'] ?? '');
$oldEmail     = (string) ($old['email'] ?? $email);
$otpExpiresAt = (int) ($loginState['otp_expires_at'] ?? 0);
$flashError   = isset($flash['error']) ? (string) $flash['error'] : null;
$flashSuccess = isset($flash['success']) ? (string) $flash['success'] : null;

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Login — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/auth/login.js'];

require_once __DIR__ . '/../views/auth/login.php';
