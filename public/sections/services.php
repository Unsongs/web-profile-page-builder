<?php
$services = $pdo->query("SELECT title, description FROM wp_services
    WHERE status = 'published' ORDER BY sort_order, id")->fetchAll();
?>
<section class="section container">
    <h2><?= e($content['title'] ?? 'Layanan') ?></h2>
    <p><?= e($content['description'] ?? '') ?></p>
    <?php if (!$services): ?>
        <p class="empty">Belum ada data layanan.</p>
    <?php else: ?>
        <div class="grid">
        <?php foreach ($services as $service): ?>
            <article class="card">
                <h3><?= e($service['title']) ?></h3>
                <p><?= e($service['description']) ?></p>
            </article>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
