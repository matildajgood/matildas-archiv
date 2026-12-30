<?php
// Eine Arbeit als Zeile in der Liste, für Journalismus
$work = $args['work'];
?>
<a class="work-list" href="<?= esc_url($work['url']) ?>">
    <h3><?= esc_html($work['title']) ?></h3>
    <?php if ($work['company']): ?><span class="label"><?= esc_html($work['company']) ?></span><?php endif ?>
    <span class="date"><?= esc_html($work['date']) ?></span>
    <span class="more">Lesen</span>
</a>
