<?php
$data = $args['data'];
$has_button = !empty($data['button_label']) && !empty($data['button_link']);
?>

<section data-module="text_image" class="<?= !empty($data['has_scallop']) ? 'scallop' : '' ?>">
    <div class="media <?= !empty($data['has_stamp']) ? 'stamp' : '' ?>">
        <?php if (!empty($data['image']['src'])) : ?>
            <img class="image" src="<?= esc_url($data['image']['src']) ?>" alt="<?= esc_attr($data['image']['alt']) ?>">
        <?php endif; ?>
    </div>
    <div class="content">
        <?php if (!empty($data['label'])) : ?>
            <p class="section-label"><?= esc_html($data['label']) ?></p>
        <?php endif; ?>
        <h2 class="section-title">
            <?= esc_html($data['title']) ?>
            <?php if (!empty($data['title_accent'])) : ?>
                <span class="accent"><?= esc_html($data['title_accent']) ?></span>
            <?php endif; ?>
        </h2>
        <?php if (!empty($data['text'])) : ?>
            <p class="text"><?= nl2br(esc_html($data['text'])) ?></p>
        <?php endif; ?>
        <?php if ($has_button) : ?>
            <a class="button button--light" href="<?= esc_url($data['button_link']) ?>"><?= esc_html($data['button_label']) ?></a>
        <?php endif; ?>
    </div>
    <?php if (!empty($data['has_flower'])) : ?>
        <img class="flower" src="<?= esc_url(get_template_directory_uri() . '/frontend/assets/images/flower.svg') ?>" alt="">
    <?php endif; ?>
</section>
