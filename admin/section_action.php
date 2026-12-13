<?php
// admin/section_action.php - Aksi section (hanya POST): tambah, naik, turun, aktif/nonaktif, hapus (Orang 3)
// File proses saja (tanpa tampilan).

require __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/section_types.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('pages.php');
}

$pageId    = (int)($_POST['page_id'] ?? 0);
$sectionId = (int)($_POST['section_id'] ?? 0);
$action    = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';

// Halaman harus ada
$st = $pdo->prepare('SELECT id FROM wp_pages WHERE id = ?');
$st->execute([$pageId]);
if (!$st->fetch()) {
    set_flash('Halaman tidak ditemukan.', 'error');
    redirect_to('pages.php');
}

$back = 'page_edit.php?id=' . $pageId;

/** Id section satu halaman, berurutan. */
function section_ids(PDO $pdo, int $pageId): array
{
    $st = $pdo->prepare('SELECT id FROM wp_page_sections WHERE page_id = ? ORDER BY sort_order, id');
    $st->execute([$pageId]);
    return array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
}

/** Beri nomor ulang 1, 2, 3, ... sesuai urutan array id. */
function save_section_order(PDO $pdo, array $ids): void
{
    $set = $pdo->prepare('UPDATE wp_page_sections SET sort_order = ? WHERE id = ?');
    foreach (array_values($ids) as $no => $id) {
        $set->execute([$no + 1, $id]);
    }
}

try {
    switch ($action) {

        case 'add':
            $types = section_types();
            $type  = is_string($_POST['type'] ?? null) ? $_POST['type'] : '';

            if (!isset($types[$type])) {
                set_flash('Tipe section tidak dikenal.', 'error');
                redirect_to($back);
            }
            $def = $types[$type];

            $next = $pdo->prepare('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM wp_page_sections WHERE page_id = ?');
            $next->execute([$pageId]);
            $sortOrder = (int)$next->fetchColumn();

            $ins = $pdo->prepare(
                'INSERT INTO wp_page_sections
                    (page_id, section_name, section_type, content, layout_config,
                     background_type, sort_order, is_active)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 1)'
            );
            $ins->execute([
                $pageId,
                $def['label'],
                $type,
                section_json(section_field_defaults($def['content'])),
                section_json(section_field_defaults($def['layout'])),
                'none',
                $sortOrder,
            ]);
            $newId = (int)$pdo->lastInsertId();

            set_flash('Section "' . $def['label'] . '" ditambahkan. Isi pengaturannya di panel kanan.');
            redirect_to($back . '&section=' . $newId);
            break;

        case 'up':
        case 'down':
            $ids = section_ids($pdo, $pageId);
            $i   = array_search($sectionId, $ids, true);

            if ($i !== false) {
                $j = ($action === 'up') ? $i - 1 : $i + 1;
                if (isset($ids[$j])) {
                    [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];

                    $pdo->beginTransaction();
                    save_section_order($pdo, $ids);
                    $pdo->commit();
                }
            }
            redirect_to($back . '&section=' . $sectionId);
            break;

        case 'toggle':
            $pdo->prepare('UPDATE wp_page_sections SET is_active = 1 - is_active WHERE id = ? AND page_id = ?')
                ->execute([$sectionId, $pageId]);
            redirect_to($back . '&section=' . $sectionId);
            break;

        case 'delete':
            $pdo->prepare('DELETE FROM wp_page_sections WHERE id = ? AND page_id = ?')
                ->execute([$sectionId, $pageId]);
            save_section_order($pdo, section_ids($pdo, $pageId));
            set_flash('Section berhasil dihapus.');
            redirect_to($back);
            break;

        default:
            set_flash('Aksi tidak dikenal.', 'error');
            redirect_to($back);
    }
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    set_flash('Aksi gagal dijalankan. Coba lagi.', 'error');
    redirect_to($back);
}