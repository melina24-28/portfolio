<?php
$id = $args['id'];
$project = get_project_by_id($id);
// -> z.B. "Fotografie | 2026", leere Angaben werden weggelassen
$meta = implode(' | ', array_filter([
    implode(', ', $project['project_categories']),
    $project['year'],
]));
?>

<a data-teaser="project" href="<?= esc_url($project['link']) ?>">
    <div class="media">
        <img class="image" src="<?= esc_url($project['image']['src']) ?>" alt="<?= esc_attr($project['image']['alt']) ?>">
    </div>
    <div class="info">
        <h3 class="title"><?= esc_html($project['title']) ?></h3>
        <?php if ($meta) : ?>
            <p class="meta"><?= esc_html($meta) ?></p>
        <?php endif; ?>
    </div>
</a>
