<?php

declare(strict_types=1);

// Halaman daftar akun baru (Volunteer atau Partner) pakai verifikasi kode OTP email.

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/guards/guest_guard.php';

// Aturan OTP pendaftaran: berlaku 5 menit, maksimal kirim ulang 3 kali per 10 menit
const REGISTER_OTP_EXPIRY_MINUTES = 5;
const REGISTER_OTP_MAX_ATTEMPTS   = 3;
const REGISTER_OTP_WINDOW_SECONDS = 600;

$userRepo = new UserRepository($pdo);
$otpRepo  = new OtpRepository($pdo);
$mailer   = new MailerService($mailConfig, (string) ($appConfig['name'] ?? 'Terranova'));

// Semua form POST diproses pakai pola Post-Redirect-Get (PRG)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Cek token CSRF dulu biar form-nya aman dan bukan kiriman palsu
    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.');
        redirect('/register.php');
    }

    $action = (string) ($_POST['action'] ?? '');

    // Tombol "Ubah email" buat balik lagi ke langkah 1
    if ($action === 'reset') {
        unset($_SESSION['register']);
        redirect('/register.php');
    }

    // Langkah 1: Cek pilihan role & email baru, cek batas kirim OTP, lalu kirim OTP 6 digit
    if ($action === 'send_otp') {
        $registerState = $_SESSION['register'] ?? [];
        $isResend      = (string) ($_POST['resend'] ?? '') === '1';
        $emailRaw      = $isResend
            ? (string) ($registerState['email'] ?? '')
            : (string) ($_POST['email'] ?? '');
        $roleRaw       = $isResend
            ? (string) ($registerState['role_choice'] ?? 'volunteer')
            : (string) ($_POST['role_choice'] ?? '');

        $email      = strtolower(trim($emailRaw));
        $roleChoice = strtolower(trim($roleRaw));

        $waitSeconds = $otpRepo->checkRateLimit('register_otp_attempts', REGISTER_OTP_MAX_ATTEMPTS, REGISTER_OTP_WINDOW_SECONDS);
        if ($waitSeconds !== null) {
            $waitLabel = $waitSeconds >= 60
                ? ((int) ceil($waitSeconds / 60)) . ' menit'
                : $waitSeconds . ' detik';
            setFlashError(
                "Terlalu banyak permintaan kode OTP. Silakan coba lagi dalam {$waitLabel}.",
                [
                    'email'       => $email,
                    'role_choice' => isValidRole($roleChoice) ? $roleChoice : 'volunteer',
                ]
            );
            redirect('/register.php');
        }

        if (!isValidRole($roleChoice)) {
            setFlashError('Silakan pilih peran akun (Volunteer atau Partner).', [
                'email'       => $email,
                'role_choice' => 'volunteer',
            ]);
            redirect('/register.php');
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            setFlashError('Masukkan alamat email yang valid.', [
                'email'       => $email,
                'role_choice' => $roleChoice,
            ]);
            redirect('/register.php');
        }

        // Terjemahkan pilihan peran di form ke kolom account_type di tabel users
        $accountType = $roleChoice === 'partner' ? 'business' : 'personal';

        if ($userRepo->findByEmail($email) !== null) {
            setFlashError('Email sudah terdaftar. Silakan masuk melalui halaman login.', [
                'email'       => $email,
                'role_choice' => $roleChoice,
            ]);
            redirect('/register.php');
        }

        // Kalau masih ada OTP yang aktif, langsung pindah ke langkah 2 tanpa kirim ulang
        $activeOtp = $otpRepo->findValidActiveByEmail($email);
        if ($activeOtp !== null) {
            $expiresTimestamp = (new DateTimeImmutable((string) $activeOtp['expires_at'], new DateTimeZone('UTC')))->getTimestamp();
            $_SESSION['register'] = [
                'step'           => 2,
                'email'          => $email,
                'role_choice'    => $roleChoice,
                'account_type'   => $accountType,
                'otp_expires_at' => $expiresTimestamp,
            ];
            setFlashError('Kode OTP sebelumnya masih aktif. Silakan tunggu hingga masa berlaku habis sebelum mengirim ulang.');
            redirect('/register.php');
        }

        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpHash = password_hash($otpCode, PASSWORD_DEFAULT);

        try {
            $otpResult = $otpRepo->createOtp($email, $otpHash, REGISTER_OTP_EXPIRY_MINUTES);
        } catch (Throwable $exception) {
            setFlashError('Terjadi kesalahan saat menyiapkan kode OTP. Silakan coba lagi.', [
                'email'       => $email,
                'role_choice' => $roleChoice,
            ]);
            redirect('/register.php');
        }

        // Matikan OTP yang barusan disimpan kalau pengiriman email gagal biar user bisa langsung coba lagi
        try {
            $mailer->sendOtp($email, $otpCode, REGISTER_OTP_EXPIRY_MINUTES);
        } catch (Throwable $exception) {
            $otpRepo->invalidateActiveByEmail($email);
            setFlashError(
                'Gagal mengirim kode OTP ke email Anda (' . $exception->getMessage() . ').',
                [
                    'email'       => $email,
                    'role_choice' => $roleChoice,
                ]
            );
            redirect('/register.php');
        }

        $otpRepo->recordRateLimitAttempt('register_otp_attempts');
        $_SESSION['register'] = [
            'step'           => 2,
            'email'          => $email,
            'role_choice'    => $roleChoice,
            'account_type'   => $accountType,
            'otp_expires_at' => $otpResult['expires_timestamp'],
        ];

        setFlashSuccess(
            $isResend
                ? 'Kode OTP baru telah dikirim ulang ke email Anda.'
                : 'Kode OTP 6-digit telah dikirim ke email Anda. Silakan periksa kotak masuk atau folder spam.'
        );
        redirect('/register.php');
    }

    // Langkah 2: Cocokkan kode OTP 6 digit lalu simpan akun baru ke database
    if ($action === 'verify_otp') {
        $registerState = $_SESSION['register'] ?? [];
        $step          = (int) ($registerState['step'] ?? 1);
        $email         = (string) ($registerState['email'] ?? '');
        $accountType   = (string) ($registerState['account_type'] ?? '');

        if ($step !== 2 || $email === '' || !in_array($accountType, ['personal', 'business'], true)) {
            unset($_SESSION['register']);
            setFlashError('Sesi registrasi tidak ditemukan atau telah berakhir. Silakan ulangi dari awal.');
            redirect('/register.php');
        }

        $otpCode = trim((string) ($_POST['otp'] ?? ''));
        if (!preg_match('/^\d{6}$/', $otpCode)) {
            setFlashError('Masukkan 6 digit angka kode OTP yang valid.');
            redirect('/register.php');
        }

        $otpRow = $otpRepo->findActiveByEmail($email);
        if ($otpRow === null) {
            setFlashError('Kode OTP tidak ditemukan atau sudah tidak aktif. Silakan kirim ulang kode.');
            redirect('/register.php');
        }

        if ((int) ($otpRow['is_expired'] ?? 0) === 1) {
            setFlashError('Kode OTP sudah kedaluwarsa. Silakan klik "Kirim ulang kode" untuk mendapatkan kode baru.');
            redirect('/register.php');
        }

        if (!password_verify($otpCode, (string) $otpRow['otp_hash'])) {
            setFlashError('Kode OTP yang Anda masukkan salah. Silakan periksa kembali.');
            redirect('/register.php');
        }

        if ($userRepo->findByEmail($email) !== null) {
            unset($_SESSION['register']);
            setFlashError('Email ini sudah terdaftar. Silakan masuk melalui halaman login.');
            redirect('/register.php');
        }

        try {
            $created = $userRepo->registerUser($email, $accountType, (int) $otpRow['id']);
        } catch (Throwable $exception) {
            setFlashError('Gagal menyelesaikan pembuatan akun. Silakan coba beberapa saat lagi.');
            redirect('/register.php');
        }

        unset($_SESSION['register'], $_SESSION['register_otp_attempts']);
        regenerate_session();

        $_SESSION['user_id']      = $created['user_id'];
        $_SESSION['user_email']   = $email;
        $_SESSION['role_id']      = $created['role_id'];
        $_SESSION['role_name']    = $created['role_name'];
        $_SESSION['account_type'] = $created['account_type'];

        // Siapkan modal selamat datang lalu arahkan ke dasbor sesuai role
        setAuthModal(
            'register',
            'Akun Berhasil Dibuat!',
            'Selamat datang di Terranova! Akun Anda telah aktif dan siap digunakan untuk mulai berkontribusi dalam berbagai aksi lingkungan.',
            'Mulai Jelajahi Dasbor'
        );

        redirect(getDashboardPathByRole($created['role_name'], $created['account_type']));
    }

    redirect('/register.php');
}

// Ambil state pendaftaran dan pesan flash buat ditampilin di halaman register
$registerState = $_SESSION['register'] ?? [];
$flash         = consumeFlash();

$step = (int) ($registerState['step'] ?? 1);
if ($step !== 2 || empty($registerState['email']) || empty($registerState['account_type'])) {
    $step = 1;
}

$old                = is_array($flash['old'] ?? null) ? $flash['old'] : [];
$selectedRoleChoice = (string) ($old['role_choice'] ?? $registerState['role_choice'] ?? 'volunteer');
if (!isValidRole($selectedRoleChoice)) {
    $selectedRoleChoice = 'volunteer';
}

$email        = (string) ($registerState['email'] ?? '');
$oldEmail     = (string) ($old['email'] ?? $email);
$otpExpiresAt = (int) ($registerState['otp_expires_at'] ?? 0);
$flashError   = isset($flash['error']) ? (string) $flash['error'] : null;
$flashSuccess = isset($flash['success']) ? (string) $flash['success'] : null;

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Register — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/auth/register.js'];

require_once __DIR__ . '/../views/auth/register.php';
