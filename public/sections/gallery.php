<?php
$limit = max(1, (int) ($content['limit'] ?? 6));
$stmt = $pdo->prepare('SELECT m.file_path, m.alt_text, gi.caption
    FROM wp_gallery_items gi
    JOIN wp_galleries g ON g.id = gi.gallery_id AND g.status = 1
    JOIN wp_media m ON m.id = gi.media_id
    ORDER BY gi.sort_order, gi.id LIMIT ?');
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->execute();
$photos = $stmt->fetchAll();
?>
<section class="section container">
    <h2><?= e($content['title'] ?? 'Galeri') ?></h2>
    <?php if (!$photos): ?>
        <p class="empty">Belum ada foto.</p>
    <?php else: ?>
        <div class="grid">
        <?php foreach ($photos as $photo): ?>
            <?php $path = preg_replace('#^/?(uploads/)?#', '', $photo['file_path']); ?>
            <figure>
                <img src="<?= e(base_url('/uploads/' . $path)) ?>" alt="<?= e($photo['alt_text']) ?>">
                <figcaption><?= e($photo['caption']) ?></figcaption>
            </figure>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
