<?php
if (!isset($pdo)) {
    require __DIR__ . '/../config/db.php';
    require __DIR__ . '/includes/functions.php';
}
http_response_code(404);
$page = ['title' => 'Halaman tidak ditemukan'];
require __DIR__ . '/includes/header.php';
?>
<div class="container not-found">
    <h1>Halaman tidak ditemukan</h1>
    <p>Periksa lagi alamatnya, atau kembali ke beranda.</p>
    <a class="btn-hero" href="<?= e(page_link('/')) ?>">Ke beranda</a>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
