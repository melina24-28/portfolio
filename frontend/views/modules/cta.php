<?php
$data = $args['data'];
$has_button = !empty($data['button_label']) && !empty($data['button_link']);
// -> Auf Hellblau braucht es die rosa Blume, damit sie sichtbar bleibt
$flower = $data['background'] === 'blue' ? 'flower-small.svg' : 'flower-small-blue.svg';
?>

<section data-module="cta" class="background--<?= esc_attr($data['background']) ?>">
    <?php if (!empty($data['label'])) : ?>
        <p class="section-label"><?= esc_html($data['label']) ?></p>
    <?php endif; ?>
    <h2 class="section-title">
        <?= esc_html($data['title']) ?>
        <?php if (!empty($data['title_accent'])) : ?>
            <span class="accent"><?= esc_html($data['title_accent']) ?></span>
        <?php endif; ?>
    </h2>
    <?php if ($has_button) : ?>
        <a class="button <?= $data['is_dark'] ? 'button--light' : '' ?>" href="<?= esc_url($data['button_link']) ?>"><?= esc_html($data['button_label']) ?></a>
    <?php endif; ?>
    <?php if (!empty($data['has_flower'])) : ?>
        <img class="flower-top flower--<?= esc_attr($data['flower_side']) ?>" src="<?= esc_url(get_template_directory_uri() . '/frontend/assets/images/' . $flower) ?>" alt="">
    <?php endif; ?>
</section>
