<?php
// admin/page_form.php - Form tambah & ubah halaman (Orang 2)

// TODO: samakan dengan pages.php (bootstrap, cek login, header)
require_once __DIR__ . '/includes/bootstrap.php';   // <- sesuaikan
// require_login();                                  // <- sesuaikan
require_once __DIR__ . '/includes/page_helpers.php';

$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;   // 0 = mode tambah
$isEdit = $id > 0;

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
    $data['sort_order']       = trim((string)($_POST['sort_order'] ?? '0'));

    // Slug kosong -> otomatis dari judul; selain itu dibersihkan
    $data['slug'] = slugify($data['slug'] !== '' ? $data['slug'] : $data['title']);

    // --- Validasi ---
    // CATATAN: batas title/slug/template (255/255/100) adalah asumsi; cek di SQL dan samakan.
    if ($data['title'] === '') {
        $errors[] = 'Judul wajib diisi.';
    } elseif (mb_strlen($data['title']) > 255) {
        $errors[] = 'Judul maksimal 255 karakter.';
    }

    if ($data['slug'] === '') {
        $errors[] = 'Slug wajib diisi (judul harus mengandung huruf atau angka).';
    } elseif (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $data['slug'])) {
        $errors[] = 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.';
    } elseif (mb_strlen($data['slug']) > 255) {
        $errors[] = 'Slug maksimal 255 karakter.';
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

$pageTitle = $isEdit ? 'Ubah Halaman' : 'Tambah Halaman';
// require __DIR__ . '/includes/header.php';         // <- sesuaikan
?>

<div class="box">
    <h2><?= e($pageTitle) ?></h2>

    <?php if ($errors): ?>
        <div style="padding:10px 14px; margin-bottom:12px; border-radius:6px; background:#fee2e2;">
            <ul style="margin:0; padding-left:18px;">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="page_form.php<?= $isEdit ? '?id=' . (int)$id : '' ?>">
        <p>
            <label>Judul *<br>
                <input type="text" name="title" maxlength="255" required style="width:100%;"
                       value="<?= e($data['title']) ?>">
            </label>
        </p>
        <p>
            <label>Slug (kosongkan untuk dibuat otomatis dari judul)<br>
                <input type="text" name="slug" maxlength="255" style="width:100%;"
                       value="<?= e($data['slug']) ?>">
            </label>
        </p>
        <p>
            <label>Jenis halaman<br>
                <select name="page_type">
                    <?php foreach ($pageTypes as $val => $lbl): ?>
                        <option value="<?= e($val) ?>" <?= $data['page_type'] === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>Template<br>
                <input type="text" name="template" maxlength="100" value="<?= e($data['template']) ?>">
            </label>
        </p>
        <p>
            <label>Ringkasan<br>
                <textarea name="excerpt" rows="3" style="width:100%;"><?= e($data['excerpt']) ?></textarea>
            </label>
        </p>
        <p>
            <label>Meta title (maks. 255)<br>
                <input type="text" name="meta_title" maxlength="255" style="width:100%;"
                       value="<?= e($data['meta_title']) ?>">
            </label>
        </p>
        <p>
            <label>Meta description (maks. 320)<br>
                <textarea name="meta_description" rows="3" maxlength="320" style="width:100%;"><?= e($data['meta_description']) ?></textarea>
            </label>
        </p>
        <p>
            <label>Meta keywords (maks. 500)<br>
                <input type="text" name="meta_keywords" maxlength="500" style="width:100%;"
                       value="<?= e($data['meta_keywords']) ?>">
            </label>
        </p>
        <p>
            <label>Status<br>
                <select name="status">
                    <?php foreach ($statuses as $val => $lbl): ?>
                        <option value="<?= e($val) ?>" <?= $data['status'] === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>
                <input type="checkbox" name="is_homepage" value="1" <?= $data['is_homepage'] ? 'checked' : '' ?>>
                Jadikan beranda
            </label>
        </p>
        <p>
            <label>Urutan<br>
                <input type="number" name="sort_order" value="<?= e($data['sort_order']) ?>">
            </label>
        </p>

        <p>
            <button type="submit" class="btn">Simpan</button>
            <a href="pages.php" class="btn">Batal</a>
        </p>
    </form>
</div>

<?php
// require __DIR__ . '/includes/footer.php';         // <- sesuaikan