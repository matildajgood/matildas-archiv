<?php
/**
 * Einstellungen für dieses Theme: Seitentitel, CSS, JavaScript und
 * die drei Typen, die es für die Mappen braucht.
 */

// -> WordPress schreibt den <title> selbst
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
});

// -> CSS und JavaScript laden. Die Version ist das Änderungsdatum der Datei,
//    so zeigt der Browser nach einem Upload immer den neusten Stand.
add_action('wp_enqueue_scripts', function () {
    $dir = get_template_directory();
    $url = get_template_directory_uri();
    foreach (['_fonts', '_resets', 'main'] as $name) {
        $file = "/frontend/styles/$name.css";
        wp_enqueue_style('archiv-' . trim($name, '_'), $url . $file, [], filemtime($dir . $file));
    }
    $script = '/frontend/scripts/main.js';
    wp_enqueue_script_module('archiv-main', $url . $script, [], (string) filemtime($dir . $script));
});

// -> Beim Aktivieren des Themes die drei Typen anlegen, falls sie fehlen
add_action('after_switch_theme', function () {
    foreach (['Produktion', 'Social Media', 'Journalismus'] as $name) {
        if (!term_exists($name, 'work_type')) {
            wp_insert_term($name, 'work_type');
        }
    }
    flush_rewrite_rules();
});

// -> Hinweis im Backend, falls das Plugin Carbon Fields fehlt
add_action('admin_notices', function () {
    if (!is_carbon_fields_active()) {
        echo '<div class="notice notice-error"><p>Das Theme «Matildas Archiv» braucht das Plugin Carbon Fields. Bitte installieren und aktivieren.</p></div>';
    }
});
