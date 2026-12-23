<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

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
                Field::make('image', 'image', 'Bild')->set_required(),
                Field::make('textarea', 'text', 'Text unten links'),
                Field::make('text', 'button_label', 'Button: Text')
                    ->set_help_text('Der Button erscheint nur, wenn Text und Link ausgefüllt sind.'),
                Field::make('text', 'button_link', 'Button: Link')
                    ->set_help_text('z.B. https://... oder mailto:name@adresse.ch'),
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
                    ->set_help_text('Freiwillig. Ohne Bild ist der Hintergrund grün.'),
                Field::make('checkbox', 'has_scallop', 'Wellenrand unten (nur ohne Bild)'),
                Field::make('checkbox', 'has_flowers', 'Blumen'),
            ])
            // -> overview_projects
            ->add_fields('overview_projects', 'Übersicht Projekte', [
                Field::make('text', 'label', 'Kleiner Titel'),
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('text', 'title_accent', 'Titel in Schreibschrift')
                    ->set_help_text('Wird direkt nach dem Titel in Schreibschrift angezeigt.'),
                Field::make('textarea', 'text', 'Text rechts'),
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
                Field::make('textarea', 'text', 'Text')
                    ->set_help_text('Bei zwei Spalten ist das der Text links.'),
                Field::make('textarea', 'text_right', 'Text rechte Spalte')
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
                Field::make('checkbox', 'has_flower', 'Blume unten links'),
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
                Field::make('textarea', 'text', 'Text')
                    ->set_help_text('Bei zwei Spalten ist das der Text links.'),
                Field::make('textarea', 'text_right', 'Text rechte Spalte')
                    ->set_conditional_logic([
                        [
                            'field' => 'columns',
                            'value' => 'two',
                        ],
                    ]),
                Field::make('select', 'background', 'Hintergrundfarbe')
                    ->set_options([
                        'cream' => 'Creme',
                        'blue' => 'Hellblau',
                        'rose' => 'Rosa',
                        'green' => 'Grün',
                    ])
                    ->set_default_value('cream'),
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
                        Field::make('textarea', 'text', 'Genauere Beschreibung')
                            ->set_help_text('Freiwillig. Erscheint beim Aufklappen. Ohne Text ist die Zeile nicht anklickbar.'),
                    ])
                    ->set_header_template('<%- title %>'),
                Field::make('checkbox', 'has_flower', 'Blume oben rechts'),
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
                Field::make('checkbox', 'has_flower', 'Blume oben rechts'),
            ])
            // -> projects_filter
            ->add_fields('projects_filter', 'Alle Projekte mit Filter', [
                Field::make('text', 'label', 'Kleiner Titel'),
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('text', 'title_accent', 'Titel in Schreibschrift')
                    ->set_help_text('Wird direkt nach dem Titel in Schreibschrift angezeigt. Die Projekte und Filter erscheinen automatisch.'),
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
                Field::make('select', 'background', 'Hintergrundfarbe')
                    ->set_options([
                        'cream' => 'Creme',
                        'blue' => 'Hellblau',
                        'rose' => 'Rosa',
                    ])
                    ->set_default_value('cream'),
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
        // -> Modifiziere die Daten des Moduls, falls nötig, basierend auf dem Modultyp
        switch ($module['_type']) { 
            case 'example':
                $module['image'] = get_media_by_id($module['image'], 'full');
                break;
            case 'hero_front':
                $module['image'] = get_media_by_id($module['image'], 'xl');
                break;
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
