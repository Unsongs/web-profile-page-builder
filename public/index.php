<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/includes/functions.php';

$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? trim($_GET['slug']) : '';

if ($slug === '') {
    $stmt = $pdo->query("SELECT * FROM wp_pages WHERE is_homepage = 1 AND status = 'published' LIMIT 1");
} else {
    $stmt = $pdo->prepare("SELECT * FROM wp_pages WHERE slug = ? AND status = 'published' LIMIT 1");
    $stmt->execute([$slug]);
}
$page = $stmt->fetch();

if (!$page) {
    require __DIR__ . '/404.php';
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM wp_page_sections
                       WHERE page_id = ? AND is_active = 1 ORDER BY sort_order, id');
$stmt->execute([$page['id']]);
$sections = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';

foreach ($sections as $section) {
    render_section($section);
}

require __DIR__ . '/includes/footer.php';
