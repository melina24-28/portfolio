<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Konfiguration der verschiedenen Module
Container::make('post_meta', 'Module')
    ->where('post_type', '=', 'page')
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
                Field::make('textarea', 'text', 'Text'),
                Field::make('image', 'image', 'Bild')->set_required(),
                Field::make('text', 'button_label', 'Button: Text')
                    ->set_help_text('Der Button erscheint nur, wenn Text und Link ausgefüllt sind.'),
                Field::make('text', 'button_link', 'Button: Link')
                    ->set_help_text('z.B. https://... oder mailto:name@adresse.ch'),
                Field::make('checkbox', 'has_stamp', 'Briefmarken-Rahmen um das Bild'),
                Field::make('checkbox', 'has_scallop', 'Wellenrand unten'),
                Field::make('checkbox', 'has_flower', 'Blume unten links'),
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

            // todo: add new modules here
            // -> SETTINGS
            ->set_layout('tabbed-vertical')
    ]);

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
            case 'overview_projects':
                $module['selection'] = array_map(function($item) {
                    return (int) $item['id'];
                }, $module['selection']);
                break;
            case 'text_image':
                $module['image'] = get_media_by_id($module['image']);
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
