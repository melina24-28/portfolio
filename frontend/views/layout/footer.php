<?php
$menu = get_menu_by_slug('legals');
$socials = get_globals_socials();
$footer = get_globals_footer();
?>

<footer data-layout="footer">
    <?php if ($footer['lettering']) : ?>
        <p class="lettering" aria-hidden="true"><?= esc_html($footer['lettering']) ?></p>
    <?php endif; ?>
    <div class="columns">
        <?php if ($footer['email']) : ?>
            <div class="column">
                <?php if ($footer['contact_title']) : ?>
                    <p class="label"><?= esc_html($footer['contact_title']) ?></p>
                <?php endif; ?>
                <a href="<?= esc_url('mailto:' . $footer['email']) ?>"><?= esc_html($footer['email']) ?></a>
            </div>
        <?php endif; ?>
        <?php if ($socials) : ?>
            <div class="column">
                <?php if ($footer['socials_title']) : ?>
                    <p class="label"><?= esc_html($footer['socials_title']) ?></p>
                <?php endif; ?>
                <ul class="socials">
                    <?php foreach ($socials as $item) : ?>
                        <?php
                        // -> ohne Titel dient die Domain des Links als Beschriftung für Screenreader
                        $domain = preg_replace('/^www\./', '', (string) parse_url($item['link'], PHP_URL_HOST));
                        ?>
                        <li class="<?= $item['title'] ? 'with-title' : 'icon-only' ?>">
                            <a target="_blank" rel="noopener" href="<?= esc_url($item['link']) ?>" aria-label="<?= esc_attr($item['title'] ?: $domain) ?>">
                                <?php if ($item['icon']['src']) : ?>
                                    <img class="icon" src="<?= esc_url($item['icon']['src']) ?>" alt="">
                                <?php endif; ?>
                                <?= esc_html($item['title']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
    <?php if ($menu) : ?>
        <nav class="nav-container" aria-label="Rechtliches">
            <ul class="nav">
                <?php foreach ($menu as $item) : ?>
                    <li class="nav-item">
                        <a target="<?= esc_attr($item['target']) ?>" href="<?= esc_url($item['url']) ?>">
                            <?= esc_html($item['title']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    <?php endif; ?>
</footer>
