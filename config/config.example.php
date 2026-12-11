<?php
/**
 * CONTOH KONFIGURASI
 *
 * Cara pakai:
 * 1. Salin file ini menjadi config/config.php
 * 2. Sesuaikan nilainya dengan laptop masing-masing
 * 3. JANGAN commit config.php (sudah ada di .gitignore)
 */

return [

    // ---------- Database ----------
    'db' => [
        'host'    => 'localhost',
        'name'    => 'db_webprofile',   // nama database hasil impor SQL
        'user'    => 'root',         //Laragon biasanya root
        'pass'    => '',             //Laragon biasanya kosong
        'charset' => 'utf8mb4',
    ],

    // ---------- Aplikasi ----------
    'app' => [
        'name'     => 'Web Profile Page Builder',
        // Alamat dasar proyek, TANPA garis miring di akhir.
        // Sesuaikan dengan nama folder di htdocs/www.
        'base_url' => 'http://localhost/web-profile-page-builder',
        'timezone' => 'Asia/Jakarta',
        // true saat mengembangkan (menampilkan error), false saat demo/produksi
        'debug'    => true,
    ],

    // ---------- Sesi login ----------
    'session' => [
        'name'     => 'wp_admin_session',
        'lifetime' => 7200,          // detik (2 jam)
    ],

    // ---------- Upload media ----------
    'upload' => [
        'dir'           => __DIR__ . '/../uploads',   // lokasi simpan file
        'url'           => '/uploads',                // alamat akses file
        'max_size'      => 5 * 1024 * 1024,           // 5 MB
        'allowed_types' => [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
            'image/svg+xml',
        ],
        'allowed_ext'   => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'],
    ],

];