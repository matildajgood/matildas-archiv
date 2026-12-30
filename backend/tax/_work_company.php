<?php
// -> Firma, für die eine Arbeit entstanden ist (freiwillig)
register_taxonomy('work_company', ['work'], [
    'label' => 'Firma',
    'labels' => [
        'name' => 'Firmen',
        'singular_name' => 'Firma',
        'menu_name' => 'Firmen',
        'all_items' => 'Alle Firmen',
        'edit_item' => 'Firma bearbeiten',
        'update_item' => 'Firma aktualisieren',
        'add_new_item' => 'Neue Firma hinzufügen',
        'search_items' => 'Firma suchen',
        'not_found' => 'Nichts gefunden',
    ],
    // Es gibt keine eigenen Übersichtsseiten, nur die Mappen auf der Startseite
    'public' => false,
    'show_ui' => true,
    'show_admin_column' => true,
    'hierarchical' => true,
]);
