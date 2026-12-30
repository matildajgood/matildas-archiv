<?php
// Alle Angaben zu einer Arbeit: für die eigene Seite und später für das Overlay
$work = $args['work'];
$heading = $args['heading'] ?? 'h2';
?>
<article class="work-detail" data-type="<?= esc_attr($work['type']) ?>">
    <?php if ($work['image']): ?>
        <figure>
            <img src="<?= esc_url($work['image']['src']) ?>" alt="<?= esc_attr($work['image']['alt']) ?>">
            <?php if ($work['credit']): ?><figcaption><?= esc_html($work['credit']) ?></figcaption><?php endif ?>
        </figure>
    <?php endif ?>
    <<?= $heading ?> class="title"><?= esc_html($work['title']) ?></<?= $heading ?>>
    <?php foreach (array_filter([$work['company'], $work['date']]) as $label): ?>
        <span class="label"><?= esc_html($label) ?></span>
    <?php endforeach ?>
    <?php if ($work['role']): ?>
        <p class="role"><span>Meine Rolle</span> <?= esc_html($work['role']) ?></p>
    <?php endif ?>
    <div class="text"><?= wp_kses_post(wpautop($work['text'])) ?></div>
    <?php if ($work['link']): ?>
        <a class="button" href="<?= esc_url($work['link']) ?>" target="_blank" rel="noopener"><?= esc_html($work['link_label']) ?></a>
    <?php endif ?>
</article>
