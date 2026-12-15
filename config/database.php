<?php
// Sesuaikan BASE_URL dengan nama folder di htdocs (contoh: http://localhost/tiketin)
define('BASE_URL', '');

// Muat konfigurasi lokal dari .env di direktori utama proyek.
$envPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
if (!is_file($envPath) || !is_readable($envPath)) {
    exit('File .env tidak ditemukan atau tidak bisa dibaca. Salin .env.example menjadi .env lalu isi konfigurasi database.');
}

$env = parse_ini_file($envPath, false, INI_SCANNER_RAW);
if ($env === false) {
    exit('File .env tidak dapat dibaca. Periksa format konfigurasi database.');
}

$dbHost = $env['DB_HOST'] ?? '';
$dbPort = $env['DB_PORT'] ?? '3306';
$dbName = $env['DB_NAME'] ?? '';
$dbUser = $env['DB_USER'] ?? '';
$dbPassword = $env['DB_PASSWORD'] ?? '';

if ($dbHost === '' || $dbName === '' || $dbUser === '' || !ctype_digit($dbPort) || (int)$dbPort < 1 || (int)$dbPort > 65535) {
    exit('Konfigurasi DB_HOST, DB_NAME, dan DB_USER harus diisi, serta DB_PORT harus berupa port valid di file .env.');
}

try {
    $pdo = new PDO("mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPassword, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database "tiketin" sudah diimpor.');
}
