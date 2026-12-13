<?php
$site = $pdo->query('SELECT site_name, copyright_text FROM wp_site_settings LIMIT 1')->fetch() ?: [];
$socials = $pdo->query('SELECT platform, url FROM wp_social_media WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
?>
</main>
<footer class="site-footer">
    <div class="container">
        <p><?= e($site['copyright_text'] ?? ('© ' . date('Y') . ' ' . ($site['site_name'] ?? ''))) ?></p>
        <?php foreach ($socials as $social): ?>
            <a href="<?= e($social['url']) ?>" target="_blank" rel="noopener"><?= e($social['platform']) ?></a>
        <?php endforeach; ?>
    </div>
</footer>
</body>
</html>
