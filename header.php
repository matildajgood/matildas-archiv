<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head>
    <meta charset="<?php bloginfo('charset') ?>">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <script>document.documentElement.classList.add('js')</script>
    <?php wp_head(); // Hier fügt WordPress Seitentitel, CSS und JavaScript ein (siehe backend/init/_theme.php) ?>
</head>
<body <?php body_class() ?>>
<?php wp_body_open() ?>
