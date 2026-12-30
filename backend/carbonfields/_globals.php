<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Inhaltsfeld-Konfiguration der globalen Einstellungen des Themes
Container::make('theme_options', 'Globales')
    ->add_fields([
        Field::make('image', 'logo', 'Logo')
            ->set_help_text('Freiwillig. Ohne Bild steht oben links «Matilda Good».'),
        Field::make('text', 'email', 'E-Mail')->set_attribute('type', 'email'),
        Field::make('complex', 'socials', 'Socials')
            ->add_fields([
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('text', 'link', 'Link')->set_required(),
                Field::make('image', 'icon', 'Icon')->set_required(),
            ])
            ->set_header_template('<%- title %>')
            ->set_layout('tabbed-vertical'),
    ]);
