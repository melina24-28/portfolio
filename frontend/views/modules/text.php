<?php
$data = $args['data'];
$has_button = !empty($data['button_label']) && !empty($data['button_link']);
// -> Die zweite Spalte gibt es nur, wenn sie ausgewählt und ausgefüllt ist
$has_columns = ($data['columns'] ?? 'one') === 'two' && !empty($data['text_right']);
?>

<section data-module="text" class="background--<?= esc_attr($data['background']) ?>">
    <div class="head">
        <?php if (!empty($data['label'])) : ?>
            <p class="section-label"><?= esc_html($data['label']) ?></p>
        <?php endif; ?>
        <h2 class="section-title">
            <?= esc_html($data['title']) ?>
            <?php if (!empty($data['title_accent'])) : ?>
                <span class="accent"><?= esc_html($data['title_accent']) ?></span>
            <?php endif; ?>
        </h2>
    </div>
    <div class="content">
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
</section>
