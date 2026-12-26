<?php
$data = $args['data'];
$has_button = !empty($data['button_label']) && !empty($data['button_link']);
// -> Die zweite Spalte gibt es nur, wenn sie ausgewählt und ausgefüllt ist
$has_columns = ($data['columns'] ?? 'one') === 'two' && !empty($data['text_right']);
?>

<section data-module="text_image" class="background--<?= esc_attr($data['background']) ?> <?= !empty($data['has_scallop']) ? 'scallop' : '' ?>">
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
        <?php if (!empty($data['text']) || $has_columns) : ?>
            <div class="text-columns <?= $has_columns ? 'text-columns--2' : '' ?>">
                <div class="text rich-text"><?= format_rich_text($data['text']) ?></div>
                <?php if ($has_columns) : ?>
                    <div class="text rich-text"><?= format_rich_text($data['text_right']) ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if ($has_button) : ?>
            <a class="button <?= $data['is_dark'] ? 'button--light' : '' ?>" href="<?= esc_url($data['button_link']) ?>"><?= esc_html($data['button_label']) ?></a>
        <?php endif; ?>
    </div>
    <?php if (!empty($data['has_flower'])) : ?>
        <img class="flower flower--<?= esc_attr($data['flower_side']) ?>" src="<?= esc_url(get_template_directory_uri() . '/frontend/assets/images/flower.svg') ?>" alt="">
    <?php endif; ?>
</section>
