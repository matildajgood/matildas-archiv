<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Inhaltsfelder des Inhaltstyps «Arbeit»
Container::make('post_meta', 'Angaben zur Arbeit')
    ->where('post_type', '=', 'work')
    ->add_fields([
        Field::make('date', 'date', 'Datum')->set_required(),
        Field::make('checkbox', 'date_year_only', 'Nur das Jahr anzeigen'),
        Field::make('image', 'preview_image', 'Vorschaubild')->set_required(),
        Field::make('text', 'photo_credit', 'Foto-Credit')
            ->set_help_text('Freiwillig. Beispiel: Foto: Jennifer Anger'),
        Field::make('text', 'role', 'Meine Rolle'),
        Field::make('rich_text', 'text', 'Text oder Beschreibung'),
        Field::make('text', 'original_link', 'Link zum Original')->set_attribute('type', 'url'),
        Field::make('file', 'video', 'Video-Datei')
            ->set_type('video')
            ->set_help_text('Freiwillig, wird im Moment nicht angezeigt.'),
        Field::make('text', 'video_embed', 'Instagram-Link')
            ->set_help_text('Freiwillig, wird im Moment nicht angezeigt.'),
    ]);
