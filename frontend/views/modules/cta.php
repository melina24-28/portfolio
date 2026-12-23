<?php
$data = $args['data'];
$has_button = !empty($data['button_label']) && !empty($data['button_link']);
?>

<section data-module="cta">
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
        <a class="button button--light" href="<?= esc_url($data['button_link']) ?>"><?= esc_html($data['button_label']) ?></a>
    <?php endif; ?>
    <?php if (!empty($data['has_flower'])) : ?>
        <img class="flower-top" src="<?= esc_url(get_template_directory_uri() . '/frontend/assets/images/flower-small-blue.svg') ?>" alt="">
    <?php endif; ?>
</section>
