<?php
/**
 * Startseite: Hero und alle Mappen.
 * Die Inhalte kommen aus den Modulen der Seite, die in WordPress unter
 * Einstellungen > Lesen als Startseite ausgewählt ist.
 */
get_header();
get_template_part('frontend/views/layout/header');
get_template_part('frontend/views/pages/front-page');
get_template_part('frontend/views/layout/footer');
get_footer();
