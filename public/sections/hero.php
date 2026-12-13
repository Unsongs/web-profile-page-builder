<?php
$align  = in_array($content['text_alignment'] ?? '', ['left', 'center', 'right'], true)
            ? $content['text_alignment'] : 'left';
$height = $layout['height'] ?? '500px';
$width  = $layout['content_width'] ?? '60%';
$image  = trim($content['image'] ?? '');
$bgStyle = $image !== ''
    ? "background-image:url('" . e(str_replace("'", '%27', base_url('/uploads/' . $image))) . "')"
    : '';
?>
<section class="section-hero" style="min-height:<?= e($height) ?>; <?= $bgStyle ?>">
    <?php if (!empty($layout['overlay'])): ?><div class="hero-overlay"></div><?php endif; ?>
    <div class="container">
        <div class="hero-content align-<?= e($align) ?>" style="max-width:<?= e($width) ?>">
            <?php if (!empty($content['subtitle'])): ?>
                <p class="hero-subtitle"><?= e($content['subtitle']) ?></p>
            <?php endif; ?>
            <h1><?= e($content['title'] ?? '') ?></h1>
            <?php if (!empty($content['description'])): ?>
                <p><?= e($content['description']) ?></p>
            <?php endif; ?>
            <?php if (!empty($content['button_text'])): ?>
                <a class="btn-hero" href="<?= e(page_link($content['button_url'] ?? '')) ?>">
                    <?= e($content['button_text']) ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
