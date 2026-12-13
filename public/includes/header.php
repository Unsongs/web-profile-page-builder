<?php
$theme = $pdo->query('SELECT * FROM wp_theme_settings WHERE is_active = 1 LIMIT 1')->fetch() ?: [];
$metaTitle = !empty($page['meta_title']) ? $page['meta_title'] : ($page['title'] ?? 'Website');
$menuItems = $pdo->query("SELECT i.* FROM wp_menu_items i
    JOIN wp_menus m ON m.id = i.menu_id
    WHERE m.menu_location = 'header' AND m.is_active = 1 AND i.is_active = 1
    ORDER BY i.sort_order, i.id")->fetchAll();
$submenu = [];
foreach ($menuItems as $item) {
    $submenu[(int) $item['parent_id']][] = $item;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($metaTitle) ?></title>
    <meta name="description" content="<?= e($page['meta_description'] ?? '') ?>">
    <link rel="stylesheet" href="<?= e(base_url('/assets/css/public.css')) ?>">
    <style>
    :root {
        --primary:   <?= e($theme['primary_color'] ?? '#1E3A8A') ?>;
        --secondary: <?= e($theme['secondary_color'] ?? '#0F766E') ?>;
        --accent:    <?= e($theme['accent_color'] ?? '#F59E0B') ?>;
        --bg:        <?= e($theme['background_color'] ?? '#FFFFFF') ?>;
        --text:      <?= e($theme['text_color'] ?? '#1F2937') ?>;
        --radius:    <?= e($theme['border_radius'] ?? '8px') ?>;
        --container: <?= e($theme['container_width'] ?? '1200px') ?>;
    }
    </style>
</head>
<body>
<header class="site-header">
    <nav class="container">
        <ul class="menu">
        <?php foreach ($submenu[0] ?? [] as $item): ?>
            <li>
                <a href="<?= e(page_link($item['url'] ?? '')) ?>" target="<?= e($item['target']) ?>"><?= e($item['label']) ?></a>
                <?php if (!empty($submenu[(int) $item['id']])): ?>
                    <ul>
                    <?php foreach ($submenu[(int) $item['id']] as $child): ?>
                        <li><a href="<?= e(page_link($child['url'] ?? '')) ?>" target="<?= e($child['target']) ?>"><?= e($child['label']) ?></a></li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
        </ul>
    </nav>
</header>
<main>
