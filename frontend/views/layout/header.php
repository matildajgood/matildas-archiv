<?php $logo = get_globals_logo() ?>
<header data-layout="header">
    <a class="logo" href="<?= esc_url(home_url('/')) ?>">
        <?php if ($logo): ?>
            <img src="<?= esc_url($logo['src']) ?>" alt="<?= esc_attr(get_bloginfo('name')) ?>">
        <?php else: ?>
            Matilda Good
        <?php endif ?>
    </a>
    <nav class="nav" aria-label="Hauptnavigation">
        <?php foreach (get_menu_by_slug('main') as $item): ?>
            <a href="<?= esc_url($item['url']) ?>"><?= esc_html($item['title']) ?></a>
        <?php endforeach ?>
    </nav>
</header>
