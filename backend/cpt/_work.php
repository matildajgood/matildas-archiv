<?php
// -> Inhaltstyp «Arbeit»: ein Reel, ein Artikel, eine Produktion usw.
register_post_type('work', [
    'label' => 'Arbeit',
    'labels' => [
        'name' => 'Arbeiten',
        'singular_name' => 'Arbeit',
        'menu_name' => 'Arbeiten',
        'name_admin_bar' => 'Arbeit',
        'all_items' => 'Alle Arbeiten',
        'add_new_item' => 'Neue Arbeit hinzufügen',
        'add_new' => 'Neue Arbeit',
        'new_item' => 'Neue Arbeit',
        'edit_item' => 'Arbeit bearbeiten',
        'update_item' => 'Arbeit aktualisieren',
        'view_item' => 'Arbeit ansehen',
        'view_items' => 'Arbeiten ansehen',
        'search_items' => 'Arbeit suchen',
        'not_found' => 'Keine Arbeit gefunden',
        'not_found_in_trash' => 'Keine Arbeit im Papierkorb gefunden',
        'attributes' => 'Reihenfolge in der Mappe',
    ],
    // «page-attributes» ergibt das Feld «Reihenfolge»
    'supports' => ['title', 'page-attributes'],
    'hierarchical' => false,
    'public' => true,
    'menu_position' => 20,
    'menu_icon' => 'dashicons-portfolio',
    'show_in_nav_menus' => false,
    'has_archive' => false,
    'exclude_from_search' => true,
    'show_in_rest' => false,
    'rewrite' => ['slug' => 'arbeit', 'with_front' => false],
]);
