<?php
$data = $args['data'];
$has_image = !empty($data['image']['src']);
// -> Mit Bild ist der Text immer hell, die gewählte Farbe zeigt sich nur ohne Bild
$background = $has_image ? 'green' : $data['background'];
// -> Die Wellen haben die Hintergrundfarbe und passen deshalb nur ohne Bild
$has_scallop = !empty($data['has_scallop']) && !$has_image;
// -> Jede Zeile im Titelfeld wird einzeln ausgegeben, leere Zeilen werden weggelassen
$lines = array_filter(array_map('trim', explode("\n", $data['title'])));
// -> Auf Creme und Rosa braucht es die hellblaue Blume, damit sie sichtbar bleibt
$flower_file = in_array($background, ['cream', 'rose'], true) ? 'flower-small-blue.svg' : 'flower-small.svg';
$flower = get_template_directory_uri() . '/frontend/assets/images/' . $flower_file;
?>

<section data-module="hero_sub" class="background--<?= esc_attr($background) ?> <?= $has_scallop ? 'scallop' : '' ?>">
    <?php if ($has_image) : ?>
        <img class="image" src="<?= esc_url($data['image']['src']) ?>" alt="">
        <?php // -> Gespiegelt über dem Seitenanfang, damit beim Überziehen kein leerer Rand entsteht ?>
        <img class="image-top" src="<?= esc_url($data['image']['src']) ?>" alt="">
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
