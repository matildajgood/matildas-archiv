<?php

// -> Alle Module der aktuellen Seite laden und mit ihrem Template anzeigen
function render_modules(): void
{
    if (!is_carbon_fields_active()) {
        return;
    }
    foreach (carbon_get_the_post_meta('modules') ?: [] as $module) {
        // -> Daten ergänzen, die das Template braucht
        switch ($module['_type']) {
            case 'about':
                $module['image'] = get_media_by_id($module['image'], 'l');
                break;
            case 'works_grid':
                $module['works'] = get_works_by_type((int) ($module['work_type'][0]['id'] ?? 0));
                break;
        }
        // -> Zum Modultyp passendes Template laden, zum Beispiel modules/hero.php
        get_template_part('frontend/views/modules/' . $module['_type'], null, ['data' => $module]);
    }
}
