<?php
$data = $args['data'];
// -> Filter aus den Kategorien aller Projekte zusammenstellen, alphabetisch sortiert
$categories = [];
foreach ($data['projects'] as $project) {
    $categories += $project['categories'];
}
asort($categories);
?>

<section data-module="projects_filter" class="background--<?= esc_attr($data['background']) ?>">
    <?php if (!empty($data['label'])) : ?>
        <p class="section-label"><?= esc_html($data['label']) ?></p>
    <?php endif; ?>
    <h2 class="section-title">
        <?= esc_html($data['title']) ?>
        <?php if (!empty($data['title_accent'])) : ?>
            <span class="accent"><?= esc_html($data['title_accent']) ?></span>
        <?php endif; ?>
    </h2>
    <?php if (count($categories) > 1) : ?>
        <div class="filters" role="group" aria-label="Projekte filtern">
            <button class="button button--filter" type="button" data-filter="" aria-pressed="true">Alle</button>
            <?php foreach ($categories as $slug => $name) : ?>
                <button class="button button--filter" type="button" data-filter="<?= esc_attr($slug) ?>" aria-pressed="false"><?= esc_html($name) ?></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="projects">
        <?php foreach ($data['projects'] as $project) : ?>
            <div class="project" data-categories="<?= esc_attr(implode(' ', array_keys($project['categories']))) ?>">
                <?php get_template_part('frontend/views/teaser/project', null, ['id' => $project['id']]); ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
