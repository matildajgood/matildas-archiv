<?php
/**
 * Funktionen in dieser Datei können überall im Projekt verwendet werden.
 * Wenn eine neue globale Funktion benötigt wird, bitte hier ergänzen.
 *
 * Diese globalen Funktionen sind nicht Wordpress-spezifisch.
 */

// -> PHP-Daten in der Browser-Konsole anzeigen
function js_log(mixed ...$content): void
{
    foreach ($content as $c) {
        echo '<script>console.log(' . json_encode($c) . ')</script>';
    }
}

// -> Details einer Mediendatei anhand der ID laden
function get_media_by_id(int|string $id, string $size = 'm'): false|array
{
    $id = (int) $id;
    $data = [
        'title' => get_the_title($id),
        'alt' => get_post_meta($id, '_wp_attachment_image_alt', true) ?: get_the_title($id),
    ];
    $image = wp_get_attachment_image_src($id, $size);
    if ($image) {
        $data['src'] = $image[0];
        $data['width'] = $image[1];
        $data['height'] = $image[2];
        $data['type'] = 'image';
    } else {
        $data['src'] = wp_get_attachment_url($id);
        $data['type'] = get_post_mime_type($id);
    }
    return $data;
}

// -> Ein Menu anhand des Keys laden
function get_menu_by_slug(string $slug): array
{
    $theme_locations = get_nav_menu_locations();
    if (empty($theme_locations[$slug])) {
        return [];
    }
    $menu = wp_get_nav_menu_items($theme_locations[$slug]) ?: [];
    $items = [];
    foreach ($menu as $item) {
        $items[] = [
            'ID' => (int) $item->ID,
            'title' => $item->title,
            'url' => $item->url,
            'target' => $item->target,
        ];
    }
    return $items;
}

// -> Prüfen, ob das Plugin Carbon Fields aktiv ist
function is_carbon_fields_active(): bool
{
    return function_exists('carbon_get_post_meta');
}

// -> Ein Bild als <img> ausgeben. Breite und Höhe verhindern, dass die Seite beim Laden springt
function render_image(array|false $image, string $class = ''): void
{
    if (!$image) {
        return;
    }
    $size = !empty($image['width']) ? sprintf(' width="%d" height="%d"', $image['width'], $image['height']) : '';
    printf(
        '<img class="%s" src="%s" alt="%s"%s loading="lazy">',
        esc_attr($class),
        esc_url($image['src']),
        esc_attr($image['alt']),
        $size
    );
}
