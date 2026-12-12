# web-profile-page-builder

Page web builder, membangun halaman profile page pada website di dashboard web
Salin config/config.example.php menjadi config/config.php, lalu sesuaikan

<?php
require __DIR__ . '/includes/auth.php';
require_login();

$pageTitle  = 'Judul Halaman';
$activeMenu = 'pages';        // samakan dengan 'key' di sidebar.php

// ... logika dan query di sini ...

require __DIR__ . '/includes/header.php';
?>

<!-- isi halaman di sini -->

<?php require __DIR__ . '/includes/footer.php'; ?>
