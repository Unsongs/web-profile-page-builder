<?php
// admin/page_edit.php - Editor section halaman (Orang 3)
// Alamat: page_edit.php?id=ID_HALAMAN[&section=ID_SECTION]

require __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/section_types.php';

$pageTitle  = 'Editor Section';
$activeMenu = 'pages';        // samakan dengan 'key' di sidebar.php

$pageId = (int)($_GET['id'] ?? 0);

$st = $pdo->prepare('SELECT id, title, slug, status FROM wp_pages WHERE id = ?');
$st->execute([$pageId]);
$page = $st->fetch();

if (!$page) {
    set_flash('Halaman tidak ditemukan.', 'error');
    redirect_to('pages.php');
}

$types   = section_types();
$bgTypes = ['none' => 'Tanpa latar', 'color' => 'Warna', 'image' => 'Gambar'];
$errors  = [];
$override = null;   // isian form yang gagal validasi, supaya tidak hilang

/** Ambil nilai teks dari $_POST (aman kalau yang dikirim bukan teks). */
function post_str(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

/** Cetak satu tombol kecil (form POST) di daftar layers. */
function layer_btn(int $pageId, int $sectionId, string $action, string $label, string $title, string $confirm = ''): void
{
    $onsubmit = $confirm !== '' ? ' onsubmit="return confirm(\'' . $confirm . '\');"' : '';
    echo '<form method="post" action="section_action.php" class="inline-form"' . $onsubmit . '>'
       . '<input type="hidden" name="page_id" value="' . $pageId . '">'
       . '<input type="hidden" name="section_id" value="' . $sectionId . '">'
       . '<input type="hidden" name="action" value="' . e($action) . '">'
       . '<button type="submit" class="layer-btn" title="' . e($title) . '">' . $label . '</button>'
       . '</form>';
}

// ---------- Simpan pengaturan section (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sectionId = (int)($_POST['section_id'] ?? 0);

    $st = $pdo->prepare('SELECT * FROM wp_page_sections WHERE id = ? AND page_id = ?');
    $st->execute([$sectionId, $pageId]);
    $row = $st->fetch();

    if (!$row) {
        set_flash('Section tidak ditemukan.', 'error');
        redirect_to('page_edit.php?id=' . $pageId);
    }

    $type    = $types[$row['section_type']] ?? null;
    $content = section_decode($row['content']);
    $layout  = section_decode($row['layout_config']);

    // Hanya field yang terdaftar yang diubah; key lain di JSON dibiarkan utuh
    if ($type) {
        $postC   = is_array($_POST['c'] ?? null) ? $_POST['c'] : [];
        $postL   = is_array($_POST['l'] ?? null) ? $_POST['l'] : [];
        $content = section_collect($type['content'], $postC, $content);
        $layout  = section_collect($type['layout'], $postL, $layout);
    }

    $name    = post_str('section_name');
    $bgType  = post_str('background_type');
    $bgValue = post_str('background_value');
    $class   = post_str('custom_class');
    $active  = isset($_POST['is_active']) ? 1 : 0;

    if ($name === '') {
        $errors[] = 'Nama section wajib diisi.';
    } elseif (mb_strlen($name) > 150) {
        $errors[] = 'Nama section maksimal 150 karakter.';
    }
    if (!isset($bgTypes[$bgType])) {
        $errors[] = 'Jenis latar tidak valid.';
    }
    if (mb_strlen($bgValue) > 255) {
        $errors[] = 'Nilai latar maksimal 255 karakter.';
    }
    if (mb_strlen($class) > 150 || !preg_match('/^[A-Za-z0-9_\- ]*$/', $class)) {
        $errors[] = 'Custom class maksimal 150 karakter, hanya huruf, angka, spasi, _ dan -.';
    }

    if (!$errors) {
        try {
            $upd = $pdo->prepare(
                'UPDATE wp_page_sections
                 SET section_name = ?, content = ?, layout_config = ?,
                     background_type = ?, background_value = ?, custom_class = ?, is_active = ?
                 WHERE id = ? AND page_id = ?'
            );
            $upd->execute([
                $name,
                section_json($content),
                section_json($layout),
                $bgType,
                $bgValue === '' ? null : $bgValue,
                $class === '' ? null : $class,
                $active,
                $sectionId,
                $pageId,
            ]);

            set_flash('Section berhasil disimpan.');
            redirect_to('page_edit.php?id=' . $pageId . '&section=' . $sectionId);
        } catch (PDOException $ex) {
            $errors[] = 'Gagal menyimpan section. Coba lagi.';
        }
    }

    // Gagal: simpan isian untuk ditampilkan ulang
    $override = [
        'id'      => $sectionId,
        'row'     => [
            'section_name'     => $name,
            'background_type'  => $bgType,
            'background_value' => $bgValue,
            'custom_class'     => $class,
            'is_active'        => $active,
        ],
        'content' => $content,
        'layout'  => $layout,
    ];
}

// ---------- Data untuk tampilan ----------
$st = $pdo->prepare('SELECT * FROM wp_page_sections WHERE page_id = ? ORDER BY sort_order, id');
$st->execute([$pageId]);
$sections = $st->fetchAll();

$selectedId = $override ? $override['id'] : (int)($_GET['section'] ?? 0);
$selected   = null;
foreach ($sections as $s) {
    if ((int)$s['id'] === $selectedId) {
        $selected = $s;
        break;
    }
}
if (!$selected && $sections) {
    $selected = $sections[0];
}

$selId       = $selected ? (int)$selected['id'] : 0;
$selType     = $selected ? ($types[$selected['section_type']] ?? null) : null;
$formContent = $selected ? section_decode($selected['content']) : [];
$formLayout  = $selected ? section_decode($selected['layout_config']) : [];

if ($selected && $override && $selId === $override['id']) {
    $selected    = array_merge($selected, $override['row']);
    $formContent = $override['content'];
    $formLayout  = $override['layout'];
}

$cDefaults = $selType ? section_field_defaults($selType['content']) : [];
$lDefaults = $selType ? section_field_defaults($selType['layout']) : [];

$previewUrl = base_url('/public/index.php?slug=' . urlencode($page['slug']) . '&preview=1');

require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="<?= e(base_url('/assets/css/editor.css')) ?>">

<!-- Bar atas editor -->
<div class="editor-bar">
    <div>
        <strong class="editor-title"><?= e($page['title']) ?></strong>
        <span class="editor-sub"><?= e($page['slug']) ?></span>
        <span class="badge badge-<?= e($page['status']) ?>"><?= e(ucfirst($page['status'])) ?></span>
    </div>
    <div class="editor-bar-actions">
        <a href="pages.php" class="btn btn-default">&larr; Daftar halaman</a>
        <a href="page_form.php?id=<?= (int)$page['id'] ?>" class="btn btn-default">Edit info &amp; status</a>
        <a href="<?= e($previewUrl) ?>" target="_blank" class="btn">Buka website</a>
    </div>
</div>

<div class="editor">

    <!-- ===== Kiri: Layers ===== -->
    <aside class="editor-layers box primary">
        <div class="box-title">Layers</div>
        <div class="box-body">
            <?php if (!$sections): ?>
                <p class="muted">Belum ada section. Tambahkan di bawah.</p>
            <?php endif; ?>

            <?php foreach ($sections as $s): ?>
                <?php $sid = (int)$s['id']; ?>
                <div class="layer-item<?= $sid === $selId ? ' active' : '' ?><?= $s['is_active'] ? '' : ' off' ?>">
                    <a class="layer-link" href="page_edit.php?id=<?= $pageId ?>&amp;section=<?= $sid ?>">
                        <span class="layer-name"><?= e($s['section_name']) ?></span>
                        <span class="layer-type">
                            <?= e($types[$s['section_type']]['label'] ?? $s['section_type']) ?>
                            <?= $s['is_active'] ? '' : '&middot; nonaktif' ?>
                        </span>
                    </a>
                    <div class="layer-actions">
                        <?php
                        layer_btn($pageId, $sid, 'up', '&uarr;', 'Naik');
                        layer_btn($pageId, $sid, 'down', '&darr;', 'Turun');
                        layer_btn($pageId, $sid, 'toggle',
                                  $s['is_active'] ? '&#9679;' : '&#9675;',
                                  $s['is_active'] ? 'Nonaktifkan' : 'Aktifkan');
                        layer_btn($pageId, $sid, 'delete', '&times;', 'Hapus',
                                  'Hapus section ini?');
                        ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <form method="post" action="section_action.php" class="add-form">
                <input type="hidden" name="page_id" value="<?= $pageId ?>">
                <input type="hidden" name="action" value="add">
                <select name="type" class="form-control">
                    <?php foreach ($types as $key => $t): ?>
                        <option value="<?= e($key) ?>"><?= e($t['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-success">+ Tambah section</button>
            </form>
        </div>
    </aside>

    <!-- ===== Tengah: Canvas preview ===== -->
    <section class="editor-canvas">
        <div class="canvas-toolbar">
            <div class="device-switch">
                <button type="button" class="dev-btn active" data-width="100%">Desktop</button>
                <button type="button" class="dev-btn" data-width="768px">Tablet</button>
                <button type="button" class="dev-btn" data-width="390px">HP</button>
            </div>
            <div class="canvas-url"><?= e($previewUrl) ?></div>
        </div>
        <div class="canvas-frame-wrap" id="frameWrap">
            <iframe class="canvas-frame" src="<?= e($previewUrl) ?>" title="Preview halaman"></iframe>
        </div>
        <p class="muted">
            Preview memuat website publik dan diperbarui setelah section disimpan.
            Muncul 404 berarti website publik belum siap, atau halaman ini belum berstatus Published.
        </p>
    </section>

    <!-- ===== Kanan: Pengaturan section ===== -->
    <aside class="editor-inspector box primary">
        <?php if (!$selected): ?>
            <div class="box-title">Pengaturan section</div>
            <div class="box-body"><p class="muted">Pilih atau tambah section untuk mulai mengedit.</p></div>
        <?php else: ?>
            <div class="box-title">
                <span class="crumb"><?= e($page['title']) ?> &rsaquo;</span>
                <?= e($selType['label'] ?? $selected['section_type']) ?>
            </div>
            <div class="box-body">

                <?php if ($errors): ?>
                    <div class="alert alert-error">
                        <ul>
                            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="page_edit.php?id=<?= $pageId ?>">
                    <input type="hidden" name="section_id" value="<?= $selId ?>">

                    <div class="tabs">
                        <button type="button" class="tab-btn active" data-tab="tab-general">General</button>
                        <button type="button" class="tab-btn" data-tab="tab-style">Style</button>
                    </div>

                    <!-- Tab General -->
                    <div class="tab-panel active" id="tab-general">
                        <div class="form-group">
                            <label for="section_name">Label section *</label>
                            <input type="text" id="section_name" name="section_name" class="form-control"
                                   maxlength="150" required value="<?= e($selected['section_name']) ?>">
                        </div>

                        <?php if ($selType): ?>
                            <?php foreach ($selType['content'] as $key => $f): ?>
                                <?php
                                $val = array_key_exists($key, $formContent) ? $formContent[$key] : $cDefaults[$key];
                                render_field('c', $key, $f, $val);
                                ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-error">
                                Tipe "<?= e($selected['section_type']) ?>" belum punya form isi.
                                Tambahkan di <code>section_types.php</code>.
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label style="font-weight:normal;">
                                <input type="checkbox" name="is_active" value="1"
                                       <?= $selected['is_active'] ? 'checked' : '' ?>>
                                Section aktif (tampil di website)
                            </label>
                        </div>
                    </div>

                    <!-- Tab Style -->
                    <div class="tab-panel" id="tab-style">
                        <?php if ($selType): ?>
                            <?php foreach ($selType['layout'] as $key => $f): ?>
                                <?php
                                $val = array_key_exists($key, $formLayout) ? $formLayout[$key] : $lDefaults[$key];
                                render_field('l', $key, $f, $val);
                                ?>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="background_type">Jenis latar</label>
                            <select id="background_type" name="background_type" class="form-control">
                                <?php foreach ($bgTypes as $val => $lbl): ?>
                                    <option value="<?= e($val) ?>"
                                        <?= ($selected['background_type'] ?? 'none') === $val ? 'selected' : '' ?>>
                                        <?= e($lbl) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="background_value">Nilai latar</label>
                            <input type="text" id="background_value" name="background_value" class="form-control"
                                   maxlength="255" value="<?= e($selected['background_value'] ?? '') ?>">
                            <div class="form-hint">Kode warna (contoh #F3F4F6) atau nama file gambar.</div>
                        </div>

                        <div class="form-group">
                            <label for="custom_class">Custom CSS class</label>
                            <input type="text" id="custom_class" name="custom_class" class="form-control"
                                   maxlength="150" value="<?= e($selected['custom_class'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">Simpan section</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </aside>
</div>

<script>
// Tab General / Style
document.querySelectorAll('.tab-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.tab-btn').forEach(function (b) { b.classList.remove('active'); });
        document.querySelectorAll('.tab-panel').forEach(function (p) { p.classList.remove('active'); });
        btn.classList.add('active');
        document.getElementById(btn.dataset.tab).classList.add('active');
    });
});

// Ukuran preview: Desktop / Tablet / HP
document.querySelectorAll('.dev-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.dev-btn').forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        document.getElementById('frameWrap').style.width = btn.dataset.width;
    });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>