<?php $data = $args['data'] ?>
<section class="folder" data-module="about" data-color="ueber-mich" id="ueber-mich">
    <?php get_template_part('frontend/views/partials/folder-tab', null, ['label' => $data['title'], 'controls' => 'ueber-mich-inhalt']) ?>
    <div class="folder-body" id="ueber-mich-inhalt"><div class="folder-content">
        <h2 class="folder-title"><?= esc_html($data['title']) ?></h2>
        <div class="about">
            <?php render_image($data['image'], 'portrait') ?>
            <div class="info">
                <p class="statement"><?= esc_html($data['statement']) ?></p>
                <div class="text"><?= wpautop(esc_html($data['text'])) ?></div>
            </div>
        </div>
    </div></div>
</section>
