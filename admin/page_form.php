<?php
// admin/page_form.php - Form tambah & ubah halaman (Orang 2)

require __DIR__ . '/includes/auth.php';
require_login();

$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;   // 0 = mode tambah
$isEdit = $id > 0;

$pageTitle  = $isEdit ? 'Ubah Halaman' : 'Tambah Halaman';
$activeMenu = 'pages';        // samakan dengan 'key' di sidebar.php

$statuses  = ['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'];
$pageTypes = ['standard' => 'Standard', 'homepage' => 'Homepage', 'archive' => 'Archive'];

// Data lama (mode ubah)
$existing = null;
if ($isEdit) {
    $st = $pdo->prepare('SELECT * FROM wp_pages WHERE id = ?');
    $st->execute([$id]);
    $existing = $st->fetch();
    if (!$existing) {
        set_flash('Halaman tidak ditemukan.', 'error');
        redirect_to('pages.php');
    }
}

// Nilai awal form
$data = [
    'title' => '', 'slug' => '', 'page_type' => 'standard', 'template' => 'default',
    'excerpt' => '', 'meta_title' => '', 'meta_description' => '', 'meta_keywords' => '',
    'status' => 'draft', 'is_homepage' => 0, 'sort_order' => 0,
];
if ($existing) {
    foreach ($data as $k => $_) {
        $data[$k] = $existing[$k] ?? $data[$k];
    }
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil input, pertahankan kalau ada error
    $data['title']            = trim($_POST['title'] ?? '');
    $data['slug']             = trim($_POST['slug'] ?? '');
    $data['page_type']        = $_POST['page_type'] ?? 'standard';
    $data['template']         = trim($_POST['template'] ?? '');
    $data['excerpt']          = trim($_POST['excerpt'] ?? '');
    $data['meta_title']       = trim($_POST['meta_title'] ?? '');
    $data['meta_description'] = trim($_POST['meta_description'] ?? '');
    $data['meta_keywords']    = trim($_POST['meta_keywords'] ?? '');
    $data['status']           = $_POST['status'] ?? 'draft';
    $data['is_homepage']      = isset($_POST['is_homepage']) ? 1 : 0;

    // Urutan kosong dianggap 0
    $sortRaw = trim((string)($_POST['sort_order'] ?? ''));
    $data['sort_order'] = ($sortRaw === '') ? '0' : $sortRaw;

    // Slug kosong -> otomatis dari judul; selain itu dibersihkan
    $data['slug'] = slugify($data['slug'] !== '' ? $data['slug'] : $data['title']);

    // --- Validasi (batas panjang sesuai kolom di database) ---
    if ($data['title'] === '') {
        $errors[] = 'Judul wajib diisi.';
    } elseif (mb_strlen($data['title']) > 200) {
        $errors[] = 'Judul maksimal 200 karakter.';
    }

    if ($data['slug'] === '') {
        $errors[] = 'Slug wajib diisi (judul harus mengandung huruf atau angka).';
    } elseif (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $data['slug'])) {
        $errors[] = 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.';
    } elseif (mb_strlen($data['slug']) > 200) {
        $errors[] = 'Slug maksimal 200 karakter.';
    } else {
        $cek = $pdo->prepare('SELECT COUNT(*) FROM wp_pages WHERE slug = ? AND id <> ?');
        $cek->execute([$data['slug'], $id]);
        if ($cek->fetchColumn() > 0) {
            $errors[] = 'Slug sudah dipakai halaman lain.';
        }
    }

    if (!isset($pageTypes[$data['page_type']])) {
        $errors[] = 'Jenis halaman tidak valid.';
    }
    if (mb_strlen($data['template']) > 100) {
        $errors[] = 'Template maksimal 100 karakter.';
    }
    if (mb_strlen($data['meta_title']) > 255) {
        $errors[] = 'Meta title maksimal 255 karakter.';
    }
    if (mb_strlen($data['meta_description']) > 320) {
        $errors[] = 'Meta description maksimal 320 karakter.';
    }
    if (mb_strlen($data['meta_keywords']) > 500) {
        $errors[] = 'Meta keywords maksimal 500 karakter.';
    }
    if (!isset($statuses[$data['status']])) {
        $errors[] = 'Status harus draft, published, atau archived.';
    }
    if (!preg_match('/^-?\d+$/', $data['sort_order'])) {
        $errors[] = 'Urutan harus berupa angka.';
    }

    // Beranda harus tampil di website, jadi wajib Published
    if ($data['is_homepage'] && $data['status'] !== 'published') {
        $errors[] = 'Halaman beranda harus berstatus Published agar tampil di website.';
    }
    // Website butuh satu beranda: jangan biarkan beranda lama dilepas tanpa pengganti
    if ($existing && $existing['is_homepage'] && !$data['is_homepage']) {
        $errors[] = 'Halaman ini adalah beranda. Untuk mengganti, jadikan halaman lain sebagai beranda.';
    }

    // --- Simpan ---
    if (!$errors) {
        try {
            $pdo->beginTransaction();

            if ($data['is_homepage']) {
                // Nolkan beranda lain (halaman ini diatur di bawah)
                $pdo->prepare('UPDATE wp_pages SET is_homepage = 0 WHERE id <> ?')->execute([$id]);
            }

            $sortOrder = (int)$data['sort_order'];

            if ($isEdit) {
                // published_at hanya diisi kalau status published DAN masih kosong
                $sql = 'UPDATE wp_pages SET
                            title = ?, slug = ?, page_type = ?, template = ?, excerpt = ?,
                            meta_title = ?, meta_description = ?, meta_keywords = ?,
                            status = ?, is_homepage = ?, sort_order = ?,
                            published_at = CASE WHEN ? = \'published\' AND published_at IS NULL
                                                THEN NOW() ELSE published_at END
                        WHERE id = ?';
                $pdo->prepare($sql)->execute([
                    $data['title'], $data['slug'], $data['page_type'], $data['template'], $data['excerpt'],
                    $data['meta_title'], $data['meta_description'], $data['meta_keywords'],
                    $data['status'], $data['is_homepage'], $sortOrder,
                    $data['status'], $id,
                ]);
                $msg = 'Halaman berhasil diperbarui.';
            } else {
                // created_by hanya diisi saat tambah baru
                $sql = 'INSERT INTO wp_pages
                            (title, slug, page_type, template, excerpt,
                             meta_title, meta_description, meta_keywords,
                             status, is_homepage, sort_order, published_at, created_by)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                                CASE WHEN ? = \'published\' THEN NOW() ELSE NULL END, ?)';
                $pdo->prepare($sql)->execute([
                    $data['title'], $data['slug'], $data['page_type'], $data['template'], $data['excerpt'],
                    $data['meta_title'], $data['meta_description'], $data['meta_keywords'],
                    $data['status'], $data['is_homepage'], $sortOrder,
                    $data['status'], $_SESSION['user_id'] ?? null,
                ]);
                $msg = 'Halaman berhasil ditambahkan.';
            }

            $pdo->commit();
            set_flash($msg);
            redirect_to('pages.php');
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            // 23000 = pelanggaran unique (misal slug bentrok di waktu bersamaan)
            $errors[] = ($ex->getCode() === '23000')
                ? 'Slug sudah dipakai halaman lain.'
                : 'Gagal menyimpan halaman. Coba lagi.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="box primary">
    <div class="box-title"><?= e($pageTitle) ?></div>

    <div class="box-body">
        <?php if ($errors): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="page_form.php<?= $isEdit ? '?id=' . (int)$id : '' ?>">
            <div class="form-group">
                <label for="title">Judul *</label>
                <input type="text" id="title" name="title" class="form-control" maxlength="200" required
                       value="<?= e($data['title']) ?>">
            </div>

            <div class="form-group">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" class="form-control" maxlength="200"
                       value="<?= e($data['slug']) ?>">
                <div class="form-hint">Kosongkan untuk dibuat otomatis dari judul. Hanya huruf kecil, angka, dan tanda hubung.</div>
            </div>

            <div class="form-group">
                <label for="page_type">Jenis halaman</label>
                <select id="page_type" name="page_type" class="form-control">
                    <?php foreach ($pageTypes as $val => $lbl): ?>
                        <option value="<?= e($val) ?>" <?= $data['page_type'] === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="template">Template</label>
                <input type="text" id="template" name="template" class="form-control" maxlength="100"
                       value="<?= e($data['template']) ?>">
            </div>

            <div class="form-group">
                <label for="excerpt">Ringkasan</label>
                <textarea id="excerpt" name="excerpt" class="form-control" rows="3"><?= e($data['excerpt']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="meta_title">Meta title</label>
                <input type="text" id="meta_title" name="meta_title" class="form-control" maxlength="255"
                       value="<?= e($data['meta_title']) ?>">
                <div class="form-hint">Maksimal 255 karakter.</div>
            </div>

            <div class="form-group">
                <label for="meta_description">Meta description</label>
                <textarea id="meta_description" name="meta_description" class="form-control" rows="3"
                          maxlength="320"><?= e($data['meta_description']) ?></textarea>
                <div class="form-hint">Maksimal 320 karakter.</div>
            </div>

            <div class="form-group">
                <label for="meta_keywords">Meta keywords</label>
                <input type="text" id="meta_keywords" name="meta_keywords" class="form-control" maxlength="500"
                       value="<?= e($data['meta_keywords']) ?>">
                <div class="form-hint">Maksimal 500 karakter.</div>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <?php foreach ($statuses as $val => $lbl): ?>
                        <option value="<?= e($val) ?>" <?= $data['status'] === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label style="font-weight:normal;">
                    <input type="checkbox" name="is_homepage" value="1" <?= $data['is_homepage'] ? 'checked' : '' ?>>
                    Jadikan beranda (harus berstatus Published)
                </label>
            </div>

            <div class="form-group">
                <label for="sort_order">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" style="max-width:160px;"
                       value="<?= e($data['sort_order']) ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="pages.php" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>