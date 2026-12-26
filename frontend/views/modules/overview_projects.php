<?php
$data = $args['data'];
$has_link = !empty($data['link_label']) && !empty($data['link_url']);
?>

<section data-module="overview_projects" class="background--<?= esc_attr($data['background']) ?>">
    <div class="head">
        <div>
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
        <?php if (!empty($data['text'])) : ?>
            <div class="text rich-text"><?= format_rich_text($data['text']) ?></div>
        <?php endif; ?>
    </div>
    <div class="projects">
        <?php
        foreach ($data['selection'] as $project_id) {
            // -> Entwürfe und gelöschte Projekte überspringen
            if (get_post_status($project_id) !== 'publish') {
                continue;
            }
            get_template_part('frontend/views/teaser/project', null, ['id' => $project_id]);
        }
        ?>
    </div>
    <?php if ($has_link) : ?>
        <a class="arrow-link" href="<?= esc_url($data['link_url']) ?>">
            <span class="arrow-text"><?= esc_html($data['link_label']) ?></span>
            <span class="arrow-circle">
                <svg width="37" height="12" viewBox="0 0 37 12" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M0 6h36M30 .5 36 6l-6 5.5"/>
                </svg>
            </span>
        </a>
    <?php endif; ?>
</section>
