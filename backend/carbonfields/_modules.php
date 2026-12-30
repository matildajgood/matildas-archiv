<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Konfiguration der verschiedenen Module
Container::make('post_meta', 'Module')
    ->where('post_type', '=', 'page')
    ->add_fields([
        Field::make('complex', 'modules', 'Module')
            // -> hero
            ->add_fields('hero', 'Hero', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('textarea', 'subline', 'Subline')->set_rows(2),
            ])
            // -> about
            ->add_fields('about', 'Über mich', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('image', 'image', 'Porträt')->set_required(),
                Field::make('text', 'statement', 'Aussage'),
                Field::make('textarea', 'text', 'Text'),
            ])
            // -> works_grid
            ->add_fields('works_grid', 'Arbeiten-Raster', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('association', 'work_type', 'Typ')
                    ->set_types([['type' => 'term', 'taxonomy' => 'work_type']])
                    ->set_min(1)
                    ->set_max(1),
                Field::make('select', 'layout', 'Darstellung')->set_options([
                    'reels' => 'Bilder im Hochformat (Produktionen)',
                    'images' => 'Bilder versetzt (Social Media)',
                    'list' => 'Liste (Journalismus)',
                ]),
                Field::make('select', 'color', 'Farbe der Mappe')->set_options([
                    'produktionen' => 'Blau (Produktionen)',
                    'social-media' => 'Rot (Social Media)',
                    'journalismus' => 'Gelb (Journalismus)',
                ]),
            ])
            // -> contact
            ->add_fields('contact', 'Kontakt', [
                Field::make('text', 'tab_label', 'Reiter')->set_required(),
                Field::make('text', 'title', 'Titel')->set_required(),
            ])
            // -> text
            ->add_fields('text', 'Text', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('rich_text', 'text', 'Text')->set_required(),
            ])
            // -> SETTINGS
            ->set_layout('tabbed-vertical')
    ]);
