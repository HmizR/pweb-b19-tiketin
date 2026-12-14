<?php
// Sesuaikan BASE_URL dengan nama folder di htdocs (contoh: http://localhost/tiketin)
define('BASE_URL', '/tiketin');

try {
    $pdo = new PDO('mysql:host=localhost;dbname=tiketin;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database "tiketin" sudah diimpor.');
}
