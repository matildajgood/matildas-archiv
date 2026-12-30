<?php
/**
 * Reiter einer Mappe. Mit «href» wird er ein Link, sonst ein Button,
 * der den Inhalt mit der Id «controls» öffnet und schliesst.
 */
$tag = isset($args['href']) ? 'a' : 'button';
$attributes = $tag === 'a'
    ? 'href="' . esc_url($args['href']) . '"'
    : 'type="button" aria-expanded="true" aria-controls="' . esc_attr($args['controls']) . '"';
?>
<<?= $tag ?> class="folder-tab" <?= $attributes ?>>
    <svg class="shape" viewBox="0 0 260 48" aria-hidden="true"><path d="M0 47C12 47 16 41 20 31L27 11C30 3 35 0 44 0H216C225 0 230 3 233 11L240 31C244 41 248 47 260 47V48H0Z"/></svg>
    <span><?= esc_html($args['label']) ?></span>
</<?= $tag ?>>
