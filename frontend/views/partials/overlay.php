<?php
/**
 * Overlay einer Mappe mit allen ihren Arbeiten. Es ist unsichtbar,
 * bis overlay.js es mit einer Arbeit öffnet.
 */
$works = $args['works'];
?>
<dialog class="overlay folder" data-color="<?= esc_attr($args['color']) ?>">
    <div class="overlay-panel">
        <?php get_template_part('frontend/views/partials/folder-tab', null, ['label' => $args['label'], 'action' => 'close']) ?>
        <button class="button close" type="button" data-action="close" autofocus>Schliessen</button>
        <div class="overlay-content">
            <?php foreach ($works as $work) {
                get_template_part('frontend/views/partials/work-detail', null, ['work' => $work, 'hidden' => true]);
            } ?>
        </div>
    </div>
    <?php if (count($works) > 1): ?>
        <button class="arrow previous" type="button" data-action="previous" aria-label="Vorherige Arbeit">
            <svg viewBox="0 0 56 56" aria-hidden="true"><path d="M40 28H16M26 38L16 28L26 18"/></svg>
        </button>
        <button class="arrow next" type="button" data-action="next" aria-label="Nächste Arbeit">
            <svg viewBox="0 0 56 56" aria-hidden="true"><path d="M16 28H40M30 38L40 28L30 18"/></svg>
        </button>
    <?php endif ?>
</dialog>
