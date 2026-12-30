<?php
// Eine Arbeit als Bild, für Produktionen und Social Media
$work = $args['work'];
$label = implode(', ', array_filter([$work['company'], $work['date']]));
?>
<a class="work-image" href="<?= esc_url($work['url']) ?>" data-work="<?= esc_attr('arbeit-' . $work['slug']) ?>">
    <span class="image">
        <?php render_image($work['image']) ?>
        <?php if ($work['credit']): ?><span class="credit"><?= esc_html($work['credit']) ?></span><?php endif ?>
    </span>
    <h3 class="title"><?= esc_html($work['title']) ?></h3>
    <?php if ($label): ?><span class="label"><?= esc_html($label) ?></span><?php endif ?>
</a>
