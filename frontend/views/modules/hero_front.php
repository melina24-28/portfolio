<?php
$data = $args['data'];
$has_button = !empty($data['button_label']) && !empty($data['button_link']);
?>

<section data-module="hero_front">
    <?php if (!empty($data['image']['src'])) : ?>
        <img class="image" src="<?= esc_url($data['image']['src']) ?>" alt="">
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
                <a class="button" href="<?= esc_url($data['button_link']) ?>"><?= esc_html($data['button_label']) ?></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
