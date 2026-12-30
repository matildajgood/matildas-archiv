<?php
$data = $args['data'];
$id = sanitize_title($data['title']);
$teaser = $data['layout'] === 'list' ? 'list' : 'image';
?>
<section class="folder" data-module="works-grid" data-color="<?= esc_attr($data['color']) ?>" id="<?= esc_attr($id) ?>">
    <?php get_template_part('frontend/views/partials/folder-tab', null, ['label' => $data['title'], 'controls' => "$id-inhalt"]) ?>
    <div class="folder-body" id="<?= esc_attr("$id-inhalt") ?>"><div class="folder-content">
        <h2 class="folder-title"><?= esc_html($data['title']) ?></h2>
        <ul class="works" data-layout="<?= esc_attr($data['layout']) ?>">
            <?php foreach ($data['works'] as $work): ?>
                <li><?php get_template_part('frontend/views/teaser/work', $teaser, ['work' => $work]) ?></li>
            <?php endforeach ?>
        </ul>
    </div></div>
</section>
<?php if ($data['works']) {
    get_template_part('frontend/views/partials/overlay', null, ['works' => $data['works'], 'color' => $data['color'], 'label' => $data['title']]);
} ?>
