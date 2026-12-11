<?php
$configFile = __DIR__ . '/config.php';

if (!file_exists($configFile)) {
    die('File config/config.php belum ada. Salin dari config.example.php lalu sesuaikan.');
}

$config = require $configFile;