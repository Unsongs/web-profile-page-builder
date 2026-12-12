<?php
// admin/pages.php - Daftar halaman (Orang 2)

// TODO: samakan 3 baris di bawah dengan pola file admin lain (mis. dashboard.php).
// Intinya: load config/koneksi $pdo, cek login admin, dan load fungsi e().
require_once __DIR__ . '/includes/bootstrap.php';   // <- sesuaikan nama file
// require_login();                                  // <- sesuaikan fungsi cek login

// Pesan flash: tampil sekali, lalu dihapus
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$pages = $pdo->query(
    'SELECT id, title, slug, status, is_homepage, sort_order, updated_at
     FROM wp_pages
     ORDER BY sort_order, id'
)->fetchAll();

// Label status berwarna
$statusLabel = [
    'draft'     => ['Draft',     '#6b7280', '#e5e7eb'],  // abu-abu
    'published' => ['Published', '#166534', '#dcfce7'],  // hijau
    'archived'  => ['Archived',  '#854d0e', '#fef9c3'],  // kuning
];

$pageTitle = 'Halaman';
// require __DIR__ . '/includes/header.php';         // <- sesuaikan (header + sidebar)
?>

<div class="box">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <h2 style="margin:0;">Halaman</h2>
        <a href="page_form.php" class="btn">+ Tambah Halaman</a>
    </div>

    <?php if ($flash): ?>
        <?php
        // $flash boleh berupa string biasa atau array ['type' => 'success|error', 'message' => '...']
        $flashType = is_array($flash) ? ($flash['type'] ?? 'success') : 'success';
        $flashMsg  = is_array($flash) ? ($flash['message'] ?? '') : $flash;
        $flashBg   = $flashType === 'error' ? '#fee2e2' : '#dcfce7';
        ?>
        <div style="padding:10px 14px; margin-bottom:12px; border-radius:6px; background:<?= $flashBg ?>;">
            <?= e($flashMsg) ?>
        </div>
    <?php endif; ?>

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
            <?php
            [$label, $color, $bg] = $statusLabel[$p['status']] ?? [$p['status'], '#6b7280', '#e5e7eb'];
            ?>
            <tr>
                <td><?= e($p['title']) ?></td>
                <td><code><?= e($p['slug']) ?></code></td>
                <td>
                    <span style="padding:2px 8px; border-radius:10px; font-size:12px; color:<?= $color ?>; background:<?= $bg ?>;">
                        <?= e($label) ?>
                    </span>
                </td>
                <td><?= $p['is_homepage'] ? '<strong>Beranda</strong>' : '' ?></td>
                <td><?= e($p['updated_at']) ?></td>
                <td style="white-space:nowrap;">
                    <a href="page_form.php?id=<?= (int)$p['id'] ?>" class="btn">Edit info</a>
                    <a href="page_edit.php?id=<?= (int)$p['id'] ?>" class="btn">Edit section</a>
                    <?php /* Lihat: sambungkan setelah Orang 5 selesai
                    <a href="/<?= e($p['slug']) ?>" target="_blank" class="btn">Lihat</a>
                    */ ?>

                    <?php if (!$p['is_homepage']): ?>
                        <form method="post" action="page_delete.php" style="display:inline;"
                              onsubmit="return confirm('Hapus halaman ini? Semua section di halaman ini ikut terhapus.');">
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button type="submit" class="btn">Hapus</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
// require __DIR__ . '/includes/footer.php';         // <- sesuaikan