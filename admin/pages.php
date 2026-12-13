<?php
// admin/pages.php - Daftar halaman (Orang 2)

require __DIR__ . '/includes/auth.php';
require_login();

$pageTitle  = 'Halaman';
$activeMenu = 'pages';        // samakan dengan 'key' di sidebar.php

$pages = $pdo->query(
    'SELECT id, title, slug, status, is_homepage, sort_order, updated_at
     FROM wp_pages
     ORDER BY sort_order, id'
)->fetchAll();

$statusLabel = [
    'draft'     => 'Draft',
    'published' => 'Published',
    'archived'  => 'Archived',
];

require __DIR__ . '/includes/header.php';
?>

<div class="box primary">
    <div class="box-title" style="display:flex; justify-content:space-between; align-items:center;">
        <span>Daftar Halaman</span>
        <a href="page_form.php" class="btn btn-success">+ Tambah Halaman</a>
    </div>

    <div class="box-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Beranda</th>
                    <th>Terakhir diubah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$pages): ?>
                <tr><td colspan="6">Belum ada halaman.</td></tr>
            <?php endif; ?>

            <?php foreach ($pages as $p): ?>
                <tr>
                    <td><?= e($p['title']) ?></td>
                    <td><code><?= e($p['slug']) ?></code></td>
                    <td>
                        <span class="badge badge-<?= e($p['status']) ?>">
                            <?= e($statusLabel[$p['status']] ?? $p['status']) ?>
                        </span>
                    </td>
                    <td><?= $p['is_homepage'] ? '<strong>Beranda</strong>' : '' ?></td>
                    <td><?= e($p['updated_at']) ?></td>
                    <td style="white-space:nowrap;">
                        <a href="page_form.php?id=<?= (int)$p['id'] ?>" class="btn">Edit info</a>
                        <a href="page_edit.php?id=<?= (int)$p['id'] ?>" class="btn">Edit section</a>
                        <a href="<?= e(base_url('/public/index.php?slug=' . urlencode($p['slug']))) ?>"
                           target="_blank" class="btn btn-default">Lihat</a>

                        <?php if (!$p['is_homepage']): ?>
                            <form method="post" action="page_delete.php" style="display:inline;"
                                  onsubmit="return confirm('Hapus halaman ini? Semua section di halaman ini ikut terhapus.');">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>