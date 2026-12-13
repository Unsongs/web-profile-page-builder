<?php
// Memuat konfigurasi lokal (tidak ada di Git)
$configFile = __DIR__ . '/config.php';

if (!file_exists($configFile)) {
    die('File config/config.php belum ada. Salin dari config.example.php lalu sesuaikan.');
}

$config = require $configFile;

// Zona waktu aplikasi
date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Jakarta');

// Data koneksi (port dan charset punya nilai cadangan)
$db      = $config['db'];
$port    = $db['port']    ?? 3306;
$charset = $db['charset'] ?? 'utf8mb4';

$dsn = "mysql:host={$db['host']};port={$port};dbname={$db['name']};charset={$charset}";

try {
    $pdo = new PDO($dsn, $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // error jadi exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // hasil berupa array asosiatif
        PDO::ATTR_EMULATE_PREPARES   => false,                    // prepared statement asli
    ]);
} catch (PDOException $e) {
    if (!empty($config['app']['debug'])) {
        die('Koneksi database gagal: ' . $e->getMessage());
    }
    die('Koneksi database gagal. Hubungi administrator.');
}

require_once __DIR__ . '/helpers.php';