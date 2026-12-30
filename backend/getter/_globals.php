<?php

// -> Logo als Bild, oder false, wenn keines erfasst ist
function get_globals_logo(): array|false
{
    $id = is_carbon_fields_active() ? carbon_get_theme_option('logo') : 0;
    return $id ? get_media_by_id($id, 's') : false;
}

// -> E-Mail-Adresse für den Kontakt
function get_globals_email(): string
{
    return is_carbon_fields_active() ? (string) carbon_get_theme_option('email') : '';
}

// -> Social-Media-Links mit Titel, Link und Icon
function get_globals_socials(): array
{
    $socials = is_carbon_fields_active() ? carbon_get_theme_option('socials') : [];
    return array_map(fn ($social) => [
        'title' => $social['title'],
        'link' => $social['link'],
        'icon' => get_media_by_id($social['icon'], 'full'),
    ], $socials ?: []);
}
