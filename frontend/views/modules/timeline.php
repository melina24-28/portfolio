<?php
$data = $args['data'];
$items = $data['items'] ?? [];

// -> Linie berechnen: Sie schwingt nach rechts und links und passt sich der Anzahl Stationen an.
//    Alle Masse beziehen sich auf eine 670 Einheiten breite Zeichenfläche.
$x = 156;
$y = 89;
$path = "M $x $y";
$wave = 'M 18 0';
$stations = [];
foreach ($items as $index => $item) {
    if ($index === 0) {
        $stations[] = ['side' => 'start', 'x' => 133, 'y' => $y];
    } else {
        $is_right = $index % 2 === 1;
        // -> Jede zweite Kurve rechts ist enger, dort steht der Text aussen
        $is_outside = $index % 4 === 3;
        $next_x = $is_right ? ($is_outside ? 430 : 484) : 17;
        $next_y = $y + ($index === 1 ? 104 : ($is_right ? 120 : 187));
        $bend = ($next_y - $y) * 0.8;
        $path .= $index === 1
            ? " C 330 $y $next_x " . ($next_y - 70) . " $next_x $next_y"
            : " C $x " . ($y + $bend) . " $next_x " . ($next_y - $bend) . " $next_x $next_y";
        $x = $next_x;
        $y = $next_y;
        $stations[] = [
            'side' => $is_right ? ($is_outside ? 'outside' : 'right') : 'left',
            'x' => $is_right ? ($is_outside ? $x + 35 : $x - 40) : $x + 42,
            'y' => $y,
        ];
    }
    $wave_y = $index * 100;
    $wave .= ' C 44 ' . ($wave_y + 30) . ' -8 ' . ($wave_y + 70) . ' 18 ' . ($wave_y + 100);
}
$path .= " C $x " . ($y + 78) . ' 216 ' . ($y + 44) . ' 216 ' . ($y + 88) . ' q 0 14 18 30';
$height = $y + 160;
$brush = wp_unique_id('brush-');
?>

<section data-module="timeline" class="background--<?= esc_attr($data['background']) ?>">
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
    <?php if ($items) : ?>
        <div class="timeline">
            <div class="canvas" style="--height: <?= esc_attr($height) ?>">
                <svg class="line" viewBox="0 0 670 <?= esc_attr($height) ?>" aria-hidden="true">
                    <filter id="<?= esc_attr($brush) ?>" filterUnits="userSpaceOnUse" x="-20" y="0" width="710" height="<?= esc_attr($height) ?>">
                        <feTurbulence type="fractalNoise" baseFrequency="0.3" numOctaves="2" seed="4" result="noise"/>
                        <feDisplacementMap in="SourceGraphic" in2="noise" scale="4" result="rough"/>
                        <feColorMatrix in="noise" values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 9 0 0 -3" result="grain"/>
                        <feComposite in="rough" in2="grain" operator="in"/>
                    </filter>
                    <?php // -> Die Maske deckt die Linie beim Scrollen nach und nach auf ?>
                    <mask id="<?= esc_attr($brush) ?>-mask" maskUnits="userSpaceOnUse" x="-20" y="0" width="710" height="<?= esc_attr($height) ?>">
                        <path class="reveal-path" pathLength="100" d="<?= esc_attr($path) ?>"/>
                    </mask>
                    <g mask="url(#<?= esc_attr($brush) ?>-mask)"><g class="strokes" filter="url(#<?= esc_attr($brush) ?>)">
                        <path class="stroke-main" pathLength="100" d="<?= esc_attr($path) ?>"/>
                        <path class="stroke-start" pathLength="100" d="<?= esc_attr($path) ?>"/>
                        <path class="stroke-outer" pathLength="100" d="<?= esc_attr($path) ?>"/>
                        <path class="stroke-inner" pathLength="100" d="<?= esc_attr($path) ?>"/>
                    </g></g>
                </svg>
                <svg class="line-mobile" viewBox="0 0 36 <?= count($items) * 100 ?>" preserveAspectRatio="none" aria-hidden="true">
                    <filter id="<?= esc_attr($brush) ?>-mobile" filterUnits="userSpaceOnUse" x="-10" y="-10" width="56" height="<?= count($items) * 100 + 20 ?>">
                        <feTurbulence type="fractalNoise" baseFrequency="0.3" numOctaves="2" seed="4" result="noise"/>
                        <feDisplacementMap in="SourceGraphic" in2="noise" scale="4" result="rough"/>
                        <feColorMatrix in="noise" values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 9 0 0 -3" result="grain"/>
                        <feComposite in="rough" in2="grain" operator="in"/>
                    </filter>
                    <mask id="<?= esc_attr($brush) ?>-mobile-mask" maskUnits="userSpaceOnUse" x="-10" y="-10" width="56" height="<?= count($items) * 100 + 20 ?>">
                        <path class="reveal-path" pathLength="100" d="<?= esc_attr($wave) ?>"/>
                    </mask>
                    <g mask="url(#<?= esc_attr($brush) ?>-mobile-mask)"><g class="strokes" filter="url(#<?= esc_attr($brush) ?>-mobile)">
                        <path class="stroke-main" pathLength="100" d="<?= esc_attr($wave) ?>"/>
                        <path class="stroke-start" pathLength="100" d="<?= esc_attr($wave) ?>"/>
                        <path class="stroke-outer" pathLength="100" d="<?= esc_attr($wave) ?>"/>
                        <path class="stroke-inner" pathLength="100" d="<?= esc_attr($wave) ?>"/>
                    </g></g>
                </svg>
                <ol class="stations">
                    <?php foreach ($items as $index => $item) : ?>
                        <?php $station = $stations[$index]; ?>
                        <li class="station station--<?= esc_attr($station['side']) ?>" style="--x: <?= esc_attr($station['x']) ?>; --y: <?= esc_attr($station['y']) ?>">
                            <span class="number"><?= sprintf('%02d', $index + 1) ?></span>
                            <div class="info">
                                <?php if (!empty($item['period'])) : ?>
                                    <p class="meta"><?= esc_html($item['period']) ?></p>
                                <?php endif; ?>
                                <h3 class="title"><?= esc_html($item['title']) ?></h3>
                                <?php if (!empty($item['description'])) : ?>
                                    <p class="meta"><?= esc_html($item['description']) ?></p>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <?php if (!empty($data['end_label'])) : ?>
                    <p class="end"><?= esc_html($data['end_label']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
