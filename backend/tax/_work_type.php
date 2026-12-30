<?php
// -> Der Typ bestimmt, in welcher Mappe eine Arbeit liegt
register_taxonomy('work_type', ['work'], [
    'label' => 'Typ',
    'labels' => [
        'name' => 'Typen',
        'singular_name' => 'Typ',
        'menu_name' => 'Typen',
        'all_items' => 'Alle Typen',
        'edit_item' => 'Typ bearbeiten',
        'update_item' => 'Typ aktualisieren',
        'add_new_item' => 'Neuen Typ hinzufügen',
        'search_items' => 'Typ suchen',
        'not_found' => 'Nichts gefunden',
    ],
    // Es gibt keine eigenen Übersichtsseiten, nur die Mappen auf der Startseite
    'public' => false,
    'show_ui' => true,
    'show_admin_column' => true,
    'hierarchical' => true,
]);
