<?php
// Eine Arbeit als Zeile in der Liste, für Journalismus
$work = $args['work'];
?>
<a class="work-list" href="<?= esc_url($work['url']) ?>" data-work="<?= esc_attr('arbeit-' . $work['slug']) ?>">
    <h3 class="title"><?= esc_html($work['title']) ?></h3>
    <span class="company"><?php if ($work['company']): ?><span class="label"><?= esc_html($work['company']) ?></span><?php endif ?></span>
    <span class="date"><?= esc_html($work['date']) ?></span>
    <span class="more">Lesen</span>
</a>
