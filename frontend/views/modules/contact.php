<?php
$data = $args['data'];
$email = get_globals_email();
?>
<section data-module="contact" id="kontakt">
    <p class="tab"><?= esc_html($data['tab_label']) ?></p>
    <h2 class="title"><?= esc_html($data['title']) ?></h2>
    <ul class="links">
        <?php if ($email): ?>
            <li><a href="<?= esc_url('mailto:' . antispambot($email)) ?>">E-Mail</a></li>
        <?php endif ?>
        <?php foreach (get_globals_socials() as $social): ?>
            <li>
                <a href="<?= esc_url($social['link']) ?>" target="_blank" rel="noopener">
                    <img src="<?= esc_url($social['icon']['src']) ?>" alt="<?= esc_attr($social['title']) ?>">
                </a>
            </li>
        <?php endforeach ?>
    </ul>
</section>
