<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Hintergrundfarben, die im Backend zur Auswahl stehen
const BACKGROUND_COLORS = [
    'cream' => 'Creme',
    'blue' => 'Hellblau',
    'rose' => 'Rosa',
    'green' => 'Grün',
    'accent' => 'Rot',
];
// -> Auf diesen Farben werden Texte, Linien und Buttons hell angezeigt
const DARK_BACKGROUNDS = ['green', 'accent'];
// -> Farbe eines Moduls, solange im Backend nichts anderes ausgewählt ist
const DEFAULT_BACKGROUNDS = [
    'hero_front' => 'cream',
    'hero_sub' => 'green',
    'overview_projects' => 'blue',
    'text_image' => 'green',
    'text' => 'cream',
    'skills' => 'rose',
    'cta' => 'accent',
    'projects_filter' => 'cream',
    'timeline' => 'blue',
    'gallery' => 'cream',
];
// -> Seite der Blume, solange im Backend nichts anderes ausgewählt ist
const DEFAULT_FLOWER_SIDES = [
    'text_image' => 'left',
    'skills' => 'right',
    'cta' => 'right',
];

// -> Auswahlfeld für die Hintergrundfarbe, die Standardfarbe des Moduls steht zuoberst
function get_background_field (string $module_type) {
    $default = DEFAULT_BACKGROUNDS[$module_type];
    return Field::make('select', 'background', 'Hintergrundfarbe')
        ->set_options([$default => BACKGROUND_COLORS[$default]] + BACKGROUND_COLORS)
        ->set_default_value($default);
}

// -> Auswahlfeld für die Seite der Blume, erscheint nur mit eingeschalteter Blume
function get_flower_side_field (string $module_type) {
    $sides = ['left' => 'Links', 'right' => 'Rechts'];
    $default = DEFAULT_FLOWER_SIDES[$module_type];
    return Field::make('select', 'flower_side', 'Seite der Blume')
        ->set_options([$default => $sides[$default]] + $sides)
        ->set_default_value($default)
        ->set_conditional_logic([
            [
                'field' => 'has_flower',
                'value' => true,
            ],
        ]);
}

// -> Textfeld mit kleinem Editor: Fett, Kursiv, Aufzählung, Nummerierung und Link
function get_rich_text_field (string $name, string $label) {
    return Field::make('rich_text', $name, $label)
        ->set_settings([
            'media_buttons' => false,
            'tinymce' => [
                'resize' => true,
                'wp_autoresize_on' => true,
                'toolbar1' => 'bold,italic,bullist,numlist,link,unlink,undo,redo',
                'toolbar2' => '',
            ],
        ]);
}

// -> Konfiguration der verschiedenen Module
Container::make('post_meta', 'Weitere Inhalte (Module)')
    ->where('post_type', '=', 'page')
    ->or_where('post_type', '=', 'project')
    ->add_fields([
        Field::make('complex', 'modules', 'Module')
            // -> example
            ->add_fields('example', 'Beispiel', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('image', 'image', 'Bild')->set_required(),
            ])
            
            // -> hero_front
            ->add_fields('hero_front', 'Hero Startseite', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('textarea', 'subline', 'Subline'),
                Field::make('image', 'image', 'Bild')
                    ->set_help_text('Freiwillig. Ohne Bild ist die Hintergrundfarbe sichtbar.'),
                get_rich_text_field('text', 'Text unten links'),
                Field::make('text', 'button_label', 'Button: Text')
                    ->set_help_text('Der Button erscheint nur, wenn Text und Link ausgefüllt sind.'),
                Field::make('text', 'button_link', 'Button: Link')
                    ->set_help_text('z.B. https://... oder mailto:name@adresse.ch'),
                get_background_field('hero_front'),
            ])
            // -> hero_sub
            ->add_fields('hero_sub', 'Hero Unterseite', [
                Field::make('textarea', 'title', 'Titel')->set_required()->set_rows(2)
                    ->set_help_text('Jede neue Zeile wird auch auf der Website eine neue Zeile.'),
                Field::make('text', 'subline', 'Text oben'),
                Field::make('text', 'bottom_text', 'Text unten'),
                Field::make('text', 'bottom_link', 'Text unten: Link')
                    ->set_help_text('Freiwillig, z.B. https://... oder mailto:name@adresse.ch'),
                Field::make('image', 'image', 'Bild')
                    ->set_help_text('Freiwillig. Ohne Bild ist die Hintergrundfarbe sichtbar.'),
                get_background_field('hero_sub'),
                Field::make('checkbox', 'has_scallop', 'Wellenrand unten (nur ohne Bild)'),
                Field::make('checkbox', 'has_flowers', 'Blumen'),
            ])
            // -> overview_projects
            ->add_fields('overview_projects', 'Übersicht Projekte', [
                Field::make('text', 'label', 'Kleiner Titel'),
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('text', 'title_accent', 'Titel in Schreibschrift')
                    ->set_help_text('Wird direkt nach dem Titel in Schreibschrift angezeigt.'),
                get_rich_text_field('text', 'Text rechts'),
                Field::make('association', 'selection', 'Auswahl Projekte') 
                    ->set_types([
                        [
                            'type' => 'post',
                            'post_type' => 'project',
                        ]
                    ]),
                Field::make('text', 'link_label', 'Pfeil-Link: Text')
                    ->set_help_text('Der Pfeil erscheint nur, wenn Text und Link ausgefüllt sind.'),
                Field::make('text', 'link_url', 'Pfeil-Link: Link'),
                get_background_field('overview_projects'),
            ])
            // -> text_image
            ->add_fields('text_image', 'Text mit Bild', [
                Field::make('text', 'label', 'Kleiner Titel'),
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('text', 'title_accent', 'Titel in Schreibschrift')
                    ->set_help_text('Wird direkt nach dem Titel in Schreibschrift angezeigt.'),
                Field::make('select', 'columns', 'Textspalten')
                    ->set_options([
                        'one' => '1 Spalte',
                        'two' => '2 Spalten',
                    ])
                    ->set_default_value('one'),
                get_rich_text_field('text', 'Text')
                    ->set_help_text('Bei zwei Spalten ist das der Text links.'),
                get_rich_text_field('text_right', 'Text rechte Spalte')
                    ->set_conditional_logic([
                        [
                            'field' => 'columns',
                            'value' => 'two',
                        ],
                    ]),
                Field::make('image', 'image', 'Bild')->set_required(),
                Field::make('text', 'button_label', 'Button: Text')
                    ->set_help_text('Der Button erscheint nur, wenn Text und Link ausgefüllt sind.'),
                Field::make('text', 'button_link', 'Button: Link')
                    ->set_help_text('z.B. https://... oder mailto:name@adresse.ch'),
                Field::make('checkbox', 'has_stamp', 'Briefmarken-Rahmen um das Bild'),
                Field::make('checkbox', 'has_scallop', 'Wellenrand unten'),
                Field::make('checkbox', 'has_flower', 'Blume unten'),
                get_flower_side_field('text_image'),
                get_background_field('text_image'),
            ])
            // -> text
            ->add_fields('text', 'Text', [
                Field::make('text', 'label', 'Kleiner Titel'),
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('text', 'title_accent', 'Titel in Schreibschrift')
                    ->set_help_text('Wird direkt nach dem Titel in Schreibschrift angezeigt.'),
                Field::make('select', 'columns', 'Textspalten')
                    ->set_options([
                        'one' => '1 Spalte',
                        'two' => '2 Spalten',
                    ])
                    ->set_default_value('one'),
                get_rich_text_field('text', 'Text')
                    ->set_help_text('Bei zwei Spalten ist das der Text links.'),
                get_rich_text_field('text_right', 'Text rechte Spalte')
                    ->set_conditional_logic([
                        [
                            'field' => 'columns',
                            'value' => 'two',
                        ],
                    ]),
                get_background_field('text'),
                Field::make('text', 'button_label', 'Button: Text')
                    ->set_help_text('Der Button erscheint nur, wenn Text und Link ausgefüllt sind.'),
                Field::make('text', 'button_link', 'Button: Link')
                    ->set_help_text('z.B. https://... oder mailto:name@adresse.ch'),
            ])
            // -> skills
            ->add_fields('skills', 'Skills', [
                Field::make('text', 'label', 'Kleiner Titel'),
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('text', 'title_accent', 'Titel in Schreibschrift')
                    ->set_help_text('Wird direkt nach dem Titel in Schreibschrift angezeigt.'),
                Field::make('complex', 'items', 'Liste der Skills')
                    ->set_help_text('Die Nummern (01, 02, ...) werden automatisch gesetzt.')
                    ->add_fields([
                        Field::make('text', 'title', 'Titel')->set_required(),
                        Field::make('text', 'description', 'Beschreibung'),
                        get_rich_text_field('text', 'Genauere Beschreibung')
                            ->set_help_text('Freiwillig. Erscheint beim Aufklappen. Ohne Text ist die Zeile nicht anklickbar.'),
                    ])
                    ->set_header_template('<%- title %>'),
                Field::make('checkbox', 'has_flower', 'Blume oben'),
                get_flower_side_field('skills'),
                get_background_field('skills'),
            ])
            // -> cta
            ->add_fields('cta', 'Kontakt-Aufruf', [
                Field::make('text', 'label', 'Kleiner Titel'),
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('text', 'title_accent', 'Titel in Schreibschrift')
                    ->set_help_text('Wird direkt nach dem Titel in Schreibschrift angezeigt.'),
                Field::make('text', 'button_label', 'Button: Text')
                    ->set_help_text('Der Button erscheint nur, wenn Text und Link ausgefüllt sind.'),
                Field::make('text', 'button_link', 'Button: Link')
                    ->set_help_text('z.B. https://... oder mailto:name@adresse.ch'),
                Field::make('checkbox', 'has_flower', 'Blume oben'),
                get_flower_side_field('cta'),
                get_background_field('cta'),
            ])
            // -> projects_filter
            ->add_fields('projects_filter', 'Alle Projekte mit Filter', [
                Field::make('text', 'label', 'Kleiner Titel'),
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('text', 'title_accent', 'Titel in Schreibschrift')
                    ->set_help_text('Wird direkt nach dem Titel in Schreibschrift angezeigt. Die Projekte und Filter erscheinen automatisch.'),
                get_background_field('projects_filter'),
            ])
            // -> timeline
            ->add_fields('timeline', 'Werdegang', [
                Field::make('text', 'label', 'Kleiner Titel'),
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('text', 'title_accent', 'Titel in Schreibschrift')
                    ->set_help_text('Wird direkt nach dem Titel in Schreibschrift angezeigt.'),
                Field::make('complex', 'items', 'Stationen')
                    ->set_help_text('Die älteste Station zuerst. Die Nummern (01, 02, ...) werden automatisch gesetzt, die Linie passt sich der Anzahl an.')
                    ->add_fields([
                        Field::make('text', 'period', 'Zeitraum')
                            ->set_help_text('z.B. 2019-2022 oder 2024 - heute'),
                        Field::make('text', 'title', 'Titel')->set_required(),
                        Field::make('text', 'description', 'Beschreibung')
                            ->set_help_text('z.B. Schule, Firma oder Schwerpunkt'),
                    ])
                    ->set_header_template('<%- title %>'),
                Field::make('text', 'end_label', 'Text am Ende der Linie')
                    ->set_help_text('z.B. Heute'),
                get_background_field('timeline'),
            ])
            // -> gallery
            ->add_fields('gallery', 'Galerie', [
                Field::make('text', 'label', 'Kleiner Titel'),
                Field::make('text', 'title', 'Titel'),
                Field::make('text', 'title_accent', 'Titel in Schreibschrift')
                    ->set_help_text('Wird direkt nach dem Titel in Schreibschrift angezeigt.'),
                Field::make('media_gallery', 'images', 'Bilder')
                    ->set_type(['image'])
                    ->set_help_text('Mehrere Bilder auf einmal auswählen, die Reihenfolge lässt sich durch Ziehen ändern.'),
                get_background_field('gallery'),
            ])

            // todo: add new modules here
            // -> SETTINGS
            ->set_layout('tabbed-vertical')
    ]);

// -> Bilder einer Galerie laden: kleine Version für die Übersicht, grosse für die Grossansicht
function get_gallery_images (array $ids): array {
    $images = [];
    foreach ($ids as $id) {
        $large = wp_get_attachment_image_src((int) $id, 'xl');
        // -> Gelöschte Bilder und Bilder ohne bekannte Grösse überspringen
        if (!$large || empty($large[1]) || empty($large[2])) {
            continue;
        }
        $images[] = [
            'small' => get_media_by_id($id),
            'large' => $large[0],
            'width' => $large[1],
            'height' => $large[2],
        ];
    }
    return $images;
}

// -> Funktion, um die Module und die entsprechenden Templates auf der Seite zu laden
function render_modules (): void {
    $modules = carbon_get_the_post_meta('modules');
    if (empty($modules)) {
        return;
    }
    foreach ($modules as $module) {
        $type = $module['_type'];
        // -> Module ohne gespeicherte Auswahl behalten ihre Standardfarbe und die gewohnte Seite der Blume
        $module['background'] = ($module['background'] ?? '') ?: (DEFAULT_BACKGROUNDS[$type] ?? 'cream');
        $module['flower_side'] = ($module['flower_side'] ?? '') ?: (DEFAULT_FLOWER_SIDES[$type] ?? 'right');
        $module['is_dark'] = in_array($module['background'], DARK_BACKGROUNDS, true);
        // -> Modifiziere die Daten des Moduls, falls nötig, basierend auf dem Modultyp
        switch ($module['_type']) { 
            case 'example':
                $module['image'] = get_media_by_id($module['image'], 'full');
                break;
            case 'hero_front':
            case 'hero_sub':
                $module['image'] = !empty($module['image']) ? get_media_by_id($module['image'], 'xl') : null;
                break;
            case 'overview_projects':
                $module['selection'] = array_map(function($item) {
                    return (int) $item['id'];
                }, $module['selection']);
                break;
            case 'text_image':
                $module['image'] = get_media_by_id($module['image']);
                break;
            case 'projects_filter':
                $module['projects'] = get_all_projects();
                break;
            case 'gallery':
                $module['images'] = get_gallery_images($module['images'] ?: []);
                break;
        // todo: add data modifications for modules here as a new case
        }
        // -> Laden des Templates basierend auf dem Modultyp und weitergeben der Daten
        get_template_part(
            'frontend/views/modules/' . $module['_type'],
            null,
            [
                'data' => $module
            ]
        );
    }
}
