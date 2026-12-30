<?php
// Eine Arbeit als Bild, für Produktionen und Social Media
$work = $args['work'];
?>
<a class="work-image" href="<?= esc_url($work['url']) ?>">
    <?php if ($work['image']): ?>
        <img src="<?= esc_url($work['image']['src']) ?>" alt="<?= esc_attr($work['image']['alt']) ?>">
    <?php endif ?>
    <?php if ($work['credit']): ?><span class="credit"><?= esc_html($work['credit']) ?></span><?php endif ?>
    <h3><?= esc_html($work['title']) ?></h3>
    <span class="label"><?= esc_html(implode(', ', array_filter([$work['company'], $work['date']]))) ?></span>
</a>
