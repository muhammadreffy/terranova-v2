<?php

declare(strict_types=1);

$host     = (string) env('DB_HOST', '127.0.0.1');
$port     = (int) env('DB_PORT', 3306);
$database = (string) env('DB_DATABASE', 'native_php_mvc');
$username = (string) env('DB_USERNAME', 'root');
$password = (string) env('DB_PASSWORD', '');
$charset  = (string) env('DB_CHARSET', 'utf8mb4');

$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
    $host,
    $port,
    $database,
    $charset
);

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    // Samakan zona waktu koneksi MySQL ke UTC agar perhitungan kedaluwarsa OTP konsisten
    $pdo->exec("SET time_zone = '+00:00'");
} catch (PDOException $exception) {
    throw new RuntimeException(
        'Database connection failed. Please verify your .env database configuration.',
        (int) $exception->getCode(),
        $exception
    );
}

return $pdo;
