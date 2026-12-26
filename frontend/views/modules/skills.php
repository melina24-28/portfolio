<?php
$data = $args['data'];
?>

<section data-module="skills" class="background--<?= esc_attr($data['background']) ?>">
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
    <?php if (!empty($data['items'])) : ?>
        <ul class="list">
            <?php foreach ($data['items'] as $index => $item) : ?>
                <?php
                // -> Nur Zeilen mit genauerer Beschreibung lassen sich aufklappen
                $has_text = !empty($item['text']);
                ?>
                <li class="item">
                    <?php if ($has_text) : ?>
                        <details name="skills">
                            <summary class="row">
                    <?php else : ?>
                        <div class="row">
                    <?php endif; ?>
                        <span class="number"><?= sprintf('%02d', $index + 1) ?></span>
                        <h3 class="title"><?= esc_html($item['title']) ?></h3>
                        <p class="description"><?= esc_html($item['description']) ?></p>
                    <?php if ($has_text) : ?>
                                <span class="icon"></span>
                            </summary>
                            <div class="details-text rich-text"><?= format_rich_text($item['text']) ?></div>
                        </details>
                    <?php else : ?>
                        </div>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <?php if (!empty($data['has_flower'])) : ?>
        <img class="flower-top flower--<?= esc_attr($data['flower_side']) ?>" src="<?= esc_url(get_template_directory_uri() . '/frontend/assets/images/flower.svg') ?>" alt="">
    <?php endif; ?>
</section>
