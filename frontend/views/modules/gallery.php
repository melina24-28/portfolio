<?php
$data = $args['data'];
$background = $data['background'] ?? 'cream';
$has_title = !empty($data['title']) || !empty($data['title_accent']);
// -> Ohne Bilder wird das Modul nicht angezeigt
if (empty($data['images'])) {
    return;
}
?>

<section data-module="gallery" class="background--<?= esc_attr($background) ?>">
    <?php if (!empty($data['label'])) : ?>
        <p class="section-label"><?= esc_html($data['label']) ?></p>
    <?php endif; ?>
    <?php if ($has_title) : ?>
        <h2 class="section-title">
            <?= esc_html($data['title']) ?>
            <?php if (!empty($data['title_accent'])) : ?>
                <span class="accent"><?= esc_html($data['title_accent']) ?></span>
            <?php endif; ?>
        </h2>
    <?php endif; ?>
    <div class="images">
        <?php foreach ($data['images'] as $image) : ?>
            <a class="item" href="<?= esc_url($image['large']) ?>" style="--ratio: <?= esc_attr(round($image['width'] / $image['height'], 4)) ?>" data-width="<?= esc_attr($image['width']) ?>" data-height="<?= esc_attr($image['height']) ?>">
                <img class="image" src="<?= esc_url($image['small']['src']) ?>" alt="<?= esc_attr($image['small']['alt']) ?>" loading="lazy">
            </a>
        <?php endforeach; ?>
    </div>
    <dialog class="lightbox" aria-label="Bild gross anzeigen">
        <div class="stamp">
            <img class="large" alt="">
        </div>
        <button class="control previous" type="button" aria-label="Vorheriges Bild">
            <svg width="37" height="12" viewBox="0 0 37 12" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="M8 6h20M23 1.5 28 6l-5 4.5"/>
            </svg>
        </button>
        <button class="control next" type="button" aria-label="Nächstes Bild">
            <svg width="37" height="12" viewBox="0 0 37 12" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="M8 6h20M23 1.5 28 6l-5 4.5"/>
            </svg>
        </button>
        <button class="control close" type="button" aria-label="Schliessen">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="M1 1l16 16M17 1 1 17"/>
            </svg>
        </button>
        <p class="counter"></p>
    </dialog>
</section>
