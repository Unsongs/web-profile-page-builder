<?php
$activeMenu = $activeMenu ?? '';
// key = dipakai untuk menandai menu aktif ($activeMenu di halaman)
// url = isi alamat file saat halamannya sudah dibuat, contoh: '/admin/pages.php'
$menu = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => '/admin/index.php'],

    ['heading' => 'Page Builder'],
    ['key' => 'pages',      'label' => 'Halaman',    'url' => '/admin/pages.php'],   // orang 2 dan 3
    ['key' => 'menus',      'label' => 'Navigasi',   'url' => null],   // orang 5
    ['key' => 'theme',      'label' => 'Tampilan',   'url' => null],   // orang 5

    ['heading' => 'Konten'],
    ['key' => 'services',     'label' => 'Layanan',    'url' => null], // orang 6
    ['key' => 'team',         'label' => 'Tim',        'url' => null], // orang 6
    ['key' => 'testimonials', 'label' => 'Testimoni',  'url' => null], // orang 6
    ['key' => 'statistics',   'label' => 'Statistik',  'url' => null], // orang 6
    ['key' => 'posts',        'label' => 'Artikel',    'url' => null], // orang 7
    ['key' => 'galleries',    'label' => 'Galeri',     'url' => null], // orang 7

    ['heading' => 'Pengelolaan'],
    ['key' => 'media',     'label' => 'Media',             'url' => null], // orang 4
    ['key' => 'settings',  'label' => 'Pengaturan Website', 'url' => null], // orang 4
    ['key' => 'messages',  'label' => 'Pesan Kontak',      'url' => null], // orang 6
    ['key' => 'users',     'label' => 'Pengguna & Role',   'url' => null], // orang 1
];
?>
<aside class="sidebar">
    <div class="brand"><?= e($config['app']['name'] ?? 'Web Profile') ?></div>

    <div class="sidebar-user">
        <div class="avatar"><?= e(strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1))) ?></div>
        <div>
            <div class="sidebar-user-name"><?= e($_SESSION['user_name'] ?? '') ?></div>
            <div class="sidebar-user-status">Online</div>
        </div>
    </div>

    <nav>
        <ul>
        <?php foreach ($menu as $item): ?>
            <?php if (isset($item['heading'])): ?>
                <li class="menu-heading"><?= e($item['heading']) ?></li>
            <?php elseif ($item['url']): ?>
                <li>
                    <a class="<?= $item['key'] === $activeMenu ? 'active' : '' ?>"
                       href="<?= e(base_url($item['url'])) ?>"><?= e($item['label']) ?></a>
                </li>
            <?php else: ?>
                <li><span class="disabled"><?= e($item['label']) ?></span></li>
            <?php endif; ?>
        <?php endforeach; ?>
        </ul>
    </nav>
</aside>