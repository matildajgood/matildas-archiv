<?php
// Alle Angaben zu einer Arbeit: für die eigene Seite und für das Overlay
$work = $args['work'];
$heading = $args['heading'] ?? 'h2';
$image = $work['image'];
// Bei einem Bild im Querformat steht der Titel über dem Bild, sonst daneben
$format = $image && ($image['width'] ?? 0) > ($image['height'] ?? 0) ? 'landscape' : 'portrait';
?>
<article class="work-detail" id="<?= esc_attr('arbeit-' . $work['slug']) ?>" data-url="<?= esc_url($work['url']) ?>" data-format="<?= $format ?>"<?= empty($args['hidden']) ? '' : ' hidden' ?>>
    <?php if ($image): ?>
        <div class="image">
            <?php render_image($image) ?>
            <?php if ($work['credit']): ?><span class="credit"><?= esc_html($work['credit']) ?></span><?php endif ?>
        </div>
    <?php endif ?>
    <<?= $heading ?> class="title" id="<?= esc_attr('titel-' . $work['slug']) ?>"><?= esc_html($work['title']) ?></<?= $heading ?>>
    <div class="info">
        <div class="labels">
            <?php foreach (array_filter([$work['company'], $work['date']]) as $label): ?>
                <span class="label"><?= esc_html($label) ?></span>
            <?php endforeach ?>
        </div>
        <?php if ($work['role']): ?>
            <p class="role"><span>Meine Rolle</span><?= esc_html($work['role']) ?></p>
        <?php endif ?>
        <div class="text"><?= wp_kses_post(wpautop($work['text'])) ?></div>
        <?php if ($work['link']): ?>
            <a class="button" href="<?= esc_url($work['link']) ?>" target="_blank" rel="noopener"><?= esc_html($work['link_label']) ?></a>
        <?php endif ?>
    </div>
</article>
