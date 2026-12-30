<?php
$work = get_work(get_the_ID());
$back = home_url('/#' . $work['folder']['key']);
?>
<main data-page="work">
    <section class="folder" data-color="<?= esc_attr($work['folder']['key']) ?>">
        <?php get_template_part('frontend/views/partials/folder-tab', null, ['label' => $work['folder']['label'], 'href' => $back]) ?>
        <div class="folder-content">
            <a class="button close" href="<?= esc_url($back) ?>">Schliessen</a>
            <?php get_template_part('frontend/views/partials/work-detail', null, ['work' => $work, 'heading' => 'h1']) ?>
        </div>
    </section>
</main>
