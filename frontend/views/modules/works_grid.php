<?php $data = $args['data'] ?>
<section data-module="works-grid" data-color="<?= esc_attr($data['color']) ?>" data-view="<?= esc_attr($data['layout']) ?>" id="<?= esc_attr(sanitize_title($data['title'])) ?>">
    <h2 class="title"><?= esc_html($data['title']) ?></h2>
    <ul class="works">
        <?php foreach ($data['works'] as $work): ?>
            <li><?php get_template_part('frontend/views/teaser/work', $data['layout'] === 'list' ? 'list' : 'image', ['work' => $work]) ?></li>
        <?php endforeach ?>
    </ul>
</section>
