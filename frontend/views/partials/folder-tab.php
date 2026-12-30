<?php
/**
 * Reiter einer Mappe, in drei Varianten:
 * - «href»: Link, zum Beispiel zu Kontakt
 * - «action»: Button im Overlay
 * - «controls»: Button, der den Inhalt mit dieser Id öffnet und schliesst
 */
$tag = isset($args['href']) ? 'a' : 'button';
$attributes = match (true) {
    isset($args['href']) => 'href="' . esc_url($args['href']) . '"',
    isset($args['action']) => 'type="button" tabindex="-1" data-action="' . esc_attr($args['action']) . '"',
    default => 'type="button" aria-expanded="true" aria-controls="' . esc_attr($args['controls']) . '"',
};
?>
<<?= $tag ?> class="folder-tab" <?= $attributes ?>>
    <svg class="shape" viewBox="0 0 260 48" aria-hidden="true"><path d="M0 47C12 47 16 41 20 31L27 11C30 3 35 0 44 0H216C225 0 230 3 233 11L240 31C244 41 248 47 260 47V48H0Z"/></svg>
    <span><?= esc_html($args['label']) ?></span>
</<?= $tag ?>>
