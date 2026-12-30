<footer data-layout="footer">
    <div class="line">
        <p>Matilda Good, <?= esc_html(wp_date('Y')) ?></p>
        <nav aria-label="Rechtliches">
            <?php foreach (get_menu_by_slug('legals') as $item): ?>
                <a href="<?= esc_url($item['url']) ?>"><?= esc_html($item['title']) ?></a>
            <?php endforeach ?>
        </nav>
    </div>
</footer>
