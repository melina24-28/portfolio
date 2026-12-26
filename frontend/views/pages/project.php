<?php
$project = get_project_by_id(get_the_ID());
$image = $project['detail_image'];
$categories = implode(', ', $project['project_categories']);
// -> Die Seite mit allen Projekten, erreichbar unter /projekte
$overview = get_page_by_path('projekte');
?>

<main data-page="project">
    <article class="detail">
        <header class="intro">
            <div class="info">
                <div class="heading">
                    <p class="section-label">Projekt</p>
                    <h1 class="title"><?= esc_html($project['detail_title']) ?></h1>
                </div>
                <?php if (!empty($project['lead'])) : ?>
                    <p class="lead"><?= nl2br(esc_html($project['lead'])) ?></p>
                <?php endif; ?>
            </div>
            <?php if (!empty($image['src'])) : ?>
                <div class="media">
                    <img class="image" src="<?= esc_url($image['src']) ?>" alt="<?= esc_attr($image['alt']) ?>">
                    <?php // -> Gespiegelt über dem Seitenanfang, damit beim Überziehen kein leerer Rand entsteht ?>
                    <img class="image-top" src="<?= esc_url($image['src']) ?>" alt="">
                    <img class="flower-top" src="<?= esc_url(get_template_directory_uri() . '/frontend/assets/images/flower-small-blue.svg') ?>" alt="">
                </div>
            <?php endif; ?>
        </header>
        <div class="body">
            <dl class="facts">
                <?php if ($categories) : ?>
                    <div>
                        <dt>Kategorie</dt>
                        <dd><?= esc_html($categories) ?></dd>
                    </div>
                <?php endif; ?>
                <?php if (!empty($project['year'])) : ?>
                    <div>
                        <dt>Jahr</dt>
                        <dd><?= esc_html($project['year']) ?></dd>
                    </div>
                <?php endif; ?>
            </dl>
            <div class="text">
                <?= wp_kses_post(wpautop($project['text'])) ?>
            </div>
            <?php if ($overview) : ?>
                <a class="arrow-link" href="<?= esc_url(get_permalink($overview)) ?>">
                    <span class="arrow-text">alle Projekte</span>
                    <span class="arrow-circle">
                        <svg width="37" height="12" viewBox="0 0 37 12" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M0 6h36M30 .5 36 6l-6 5.5"/>
                        </svg>
                    </span>
                </a>
            <?php endif; ?>
        </div>
    </article>
    <?php render_modules(); ?>
</main>
