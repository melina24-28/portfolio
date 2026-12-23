<?php
$data = $args['data'];
$has_image = !empty($data['image']['src']);
// -> Die Wellen sind grün und passen deshalb nur zum Hintergrund ohne Bild
$has_scallop = !empty($data['has_scallop']) && !$has_image;
// -> Jede Zeile im Titelfeld wird einzeln ausgegeben, leere Zeilen werden weggelassen
$lines = array_filter(array_map('trim', explode("\n", $data['title'])));
$flower = get_template_directory_uri() . '/frontend/assets/images/flower-small.svg';
?>

<section data-module="hero_sub" class="<?= $has_scallop ? 'scallop' : '' ?>">
    <?php if ($has_image) : ?>
        <img class="image" src="<?= esc_url($data['image']['src']) ?>" alt="">
    <?php endif; ?>
    <?php if (!empty($data['subline'])) : ?>
        <p class="subline"><?= esc_html($data['subline']) ?></p>
    <?php endif; ?>
    <h1 class="title">
        <?php foreach ($lines as $line) : ?>
            <span class="line"><?= esc_html($line) ?></span>
        <?php endforeach; ?>
    </h1>
    <?php if (!empty($data['bottom_text']) && !empty($data['bottom_link'])) : ?>
        <a class="bottom" href="<?= esc_url($data['bottom_link']) ?>"><?= esc_html($data['bottom_text']) ?></a>
    <?php elseif (!empty($data['bottom_text'])) : ?>
        <p class="bottom"><?= esc_html($data['bottom_text']) ?></p>
    <?php endif; ?>
    <?php if (!empty($data['has_flowers'])) : ?>
        <img class="flower-left" src="<?= esc_url($flower) ?>" alt="">
        <img class="flower-right" src="<?= esc_url($flower) ?>" alt="">
    <?php endif; ?>
</section>
