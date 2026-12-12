<?php
require __DIR__ . '/includes/auth.php';
require_login();

$pageTitle  = 'Dashboard';
$activeMenu = 'dashboard';

// Angka ringkasan dari database
$jumlahHalaman = $pdo->query('SELECT COUNT(*) FROM wp_pages')->fetchColumn();
$jumlahArtikel = $pdo->query('SELECT COUNT(*) FROM wp_posts')->fetchColumn();
$jumlahMedia   = $pdo->query('SELECT COUNT(*) FROM wp_media')->fetchColumn();
$pesanBaru     = $pdo->query("SELECT COUNT(*) FROM wp_contact_messages WHERE status = 'unread'")->fetchColumn();

require __DIR__ . '/includes/header.php';
?>

<div class="cards">
    <div class="card-stat">
        <div class="icon bg-aqua">H</div>
        <div class="info"><div class="label">Halaman</div><div class="value"><?= e($jumlahHalaman) ?></div></div>
    </div>
    <div class="card-stat">
        <div class="icon bg-green">A</div>
        <div class="info"><div class="label">Artikel</div><div class="value"><?= e($jumlahArtikel) ?></div></div>
    </div>
    <div class="card-stat">
        <div class="icon bg-yellow">M</div>
        <div class="info"><div class="label">Media</div><div class="value"><?= e($jumlahMedia) ?></div></div>
    </div>
    <div class="card-stat">
        <div class="icon bg-red">P</div>
        <div class="info"><div class="label">Pesan belum dibaca</div><div class="value"><?= e($pesanBaru) ?></div></div>
    </div>
</div>

<div class="box primary">
    <div class="box-title">Selamat datang</div>
    <div class="box-body">
        Halo, <?= e($_SESSION['user_name']) ?>. Pilih menu di sebelah kiri untuk mengelola website.
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>