<?php
$data = $args['data'];
$email = antispambot(get_globals_email());
?>
<section class="folder" data-module="contact" data-color="kontakt" id="kontakt">
    <?php get_template_part('frontend/views/partials/folder-tab', null, ['label' => $data['tab_label'], 'href' => '#kontakt']) ?>
    <div class="folder-content">
        <h2 class="folder-title"><?= esc_html($data['title']) ?></h2>
        <ul class="links">
            <?php if ($email): ?>
                <li>
                    <a href="mailto:<?= esc_attr($email) ?>" aria-label="E-Mail schreiben">
                        <?php get_template_part('frontend/views/partials/icon-mail') ?>
                    </a>
                </li>
            <?php endif ?>
            <?php foreach (get_globals_socials() as $social): ?>
                <li>
                    <a href="<?= esc_url($social['link']) ?>" target="_blank" rel="noopener">
                        <img src="<?= esc_url($social['icon']['src']) ?>" alt="<?= esc_attr($social['title']) ?>" width="28" height="28">
                    </a>
                </li>
            <?php endforeach ?>
        </ul>
    </div>
</section>
