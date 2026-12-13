<?php
// e() dan base_url() ada di config/helpers.php
if (!function_exists('e') || !function_exists('base_url')) {
    require_once __DIR__ . '/../../config/helpers.php';
}

function render_section(array $section): void
{
    global $pdo;

    $content = json_decode($section['content'] ?? '{}', true) ?: [];
    $layout  = json_decode($section['layout_config'] ?? '{}', true) ?: [];

    $type = preg_replace('/[^a-z_]/', '', (string) $section['section_type']);
    $file = __DIR__ . '/../sections/' . $type . '.php';

    if (is_file($file)) {
        include $file;
    } elseif (!empty($GLOBALS['config']['app']['debug'])) {
        echo '<!-- Tipe section "' . e($type) . '" belum punya tampilan -->';
    }
}

function page_link(string $url): string
{
    if ($url === '' || $url === '#')         return '#';
    if (preg_match('#^(https?:)?//#', $url)) return $url;
    if ($url === '/')                        return base_url('/public/index.php');
    return base_url('/public/index.php?slug=' . urlencode(trim($url, '/')));
}
