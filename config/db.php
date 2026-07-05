<?php
/**
 * Koneksi Database (PDO)
 * Membaca kredensial dari environment variables agar aman
 * saat di-deploy ke Vercel (PHP) + Railway (MySQL).
 *
 * Untuk development lokal, buat file .env berdasarkan .env.example
 * lalu jalankan lewat: php -S localhost:8000 (pastikan variabel di-export
 * atau gunakan library dotenv jika perlu).
 */

function getEnvVar(string $key, string $default = ''): string
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }
    return $value;
}

$DB_HOST = getEnvVar('DB_HOST', '127.0.0.1');
$DB_PORT = getEnvVar('DB_PORT', '3306');
$DB_NAME = getEnvVar('DB_NAME', 'habit_tracker');
$DB_USER = getEnvVar('DB_USER', 'root');
$DB_PASS = getEnvVar('DB_PASS', '');

try {
    $dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4";
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}
