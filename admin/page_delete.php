<?php
// admin/page_delete.php - Proses hapus halaman (hanya POST) (Orang 2)

// TODO: samakan dengan pages.php
require_once __DIR__ . '/includes/bootstrap.php';   // <- sesuaikan
// require_login();                                  // <- sesuaikan
require_once __DIR__ . '/includes/page_helpers.php';

// Hanya boleh lewat POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('pages.php');
}

$id = (int)($_POST['id'] ?? 0);

$st = $pdo->prepare('SELECT id, title, is_homepage FROM wp_pages WHERE id = ?');
$st->execute([$id]);
$page = $st->fetch();

if (!$page) {
    set_flash('Halaman tidak ditemukan.', 'error');
    redirect_to('pages.php');
}

// Beranda tidak boleh dihapus (website publik butuh satu beranda)
if ($page['is_homepage']) {
    set_flash('Halaman beranda tidak boleh dihapus. Jadikan halaman lain sebagai beranda terlebih dahulu.', 'error');
    redirect_to('pages.php');
}

try {
    // Section dan revisi ikut terhapus lewat ON DELETE CASCADE
    $pdo->prepare('DELETE FROM wp_pages WHERE id = ?')->execute([$id]);
    set_flash('Halaman "' . $page['title'] . '" berhasil dihapus.');
} catch (PDOException $ex) {
    set_flash('Gagal menghapus halaman. Coba lagi.', 'error');
}

redirect_to('pages.php');