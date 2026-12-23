<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Inhaltsfeld-Konfiguration der globalen Einstellungen des Themes
Container::make('theme_options', 'Globales')
    ->add_fields([
        Field::make('image', 'logo', 'Logo')->set_required(),
        Field::make('complex', 'socials', 'Socials')
            ->add_fields([
                Field::make('text', 'title', 'Titel')
                    ->set_help_text('Optional. Ohne Titel wird nur das Icon angezeigt.'),
                Field::make('text', 'link', 'Link')->set_required(), 
                Field::make('image', 'icon', 'Icon')->set_required(), 
            ])
            ->set_header_template('<% if (title) { %><%- title %><% } else { %>Nur Icon<% } %>')
            ->set_layout('tabbed-vertical'),
        // -> Footer
        Field::make('text', 'footer_lettering', 'Footer: Schriftzug')
            ->set_help_text('Grosser Schriftzug im Hintergrund, z.B. Melina'),
        Field::make('text', 'footer_contact_title', 'Footer: Titel Kontakt'),
        Field::make('text', 'email', 'E-Mail-Adresse')
            ->set_attribute('type', 'email'),
        Field::make('text', 'footer_socials_title', 'Footer: Titel Socials'),
    ]);
