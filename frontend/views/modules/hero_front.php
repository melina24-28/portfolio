<?php
$data = $args['data'];
$has_button = !empty($data['button_label']) && !empty($data['button_link']);
$has_image = !empty($data['image']['src']);
// -> Die gewählte Farbe zeigt sich nur ohne Bild
$background = $has_image ? 'cream' : $data['background'];
$has_light_button = !$has_image && $data['is_dark'];
?>

<section data-module="hero_front" class="background--<?= esc_attr($background) ?>">
    <?php if ($has_image) : ?>
        <img class="image" src="<?= esc_url($data['image']['src']) ?>" alt="">
        <?php // -> Gespiegelt über dem Seitenanfang, damit beim Überziehen kein leerer Rand entsteht ?>
        <img class="image-top" src="<?= esc_url($data['image']['src']) ?>" alt="">
    <?php endif; ?>
    <div class="intro">
        <?php if (!empty($data['subline'])) : ?>
            <p class="subline"><?= nl2br(esc_html($data['subline'])) ?></p>
        <?php endif; ?>
        <h1 class="title"><?= esc_html($data['title']) ?></h1>
    </div>
    <?php if (!empty($data['text']) || $has_button) : ?>
        <div class="bottom">
            <?php if (!empty($data['text'])) : ?>
                <p class="text"><?= nl2br(esc_html($data['text'])) ?></p>
            <?php endif; ?>
            <?php if ($has_button) : ?>
                <a class="button <?= $has_light_button ? 'button--light' : '' ?>" href="<?= esc_url($data['button_link']) ?>"><?= esc_html($data['button_label']) ?></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
