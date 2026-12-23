<?php
   use Carbon_Fields\Container;
   use Carbon_Fields\Field;
   Container::make('post_meta', 'Projekt')
       ->where('post_type', '=', 'project')
       // -> Angaben für die Vorschau auf der Startseite und der Projektseite
       ->add_tab('Übersicht', [
           Field::make('image', 'image', 'Bild')->set_required(),
           Field::make('text', 'year', 'Jahr')->set_help_text('z.B. 2026, wird neben der Kategorie angezeigt'),
           Field::make('textarea', 'description', 'Beschreibung')->set_required()->set_help_text('Wird für den Teaser benötigt'),
       ])
       // -> Angaben für die Seite des einzelnen Projekts
       ->add_tab('Detailseite', [
           Field::make('text', 'detail_title', 'Titel für die Detailseite')->set_help_text('Freiwillig. Leer gelassen wird der normale Projekttitel angezeigt.'),
           Field::make('image', 'detail_image', 'Bild für die Detailseite')->set_help_text('Freiwillig. Leer gelassen wird das Bild aus der Übersicht angezeigt.'),
           Field::make('textarea', 'lead', 'Lead')->set_required(),
           Field::make('rich_text', 'text', 'Text')->set_required(),
       ]);