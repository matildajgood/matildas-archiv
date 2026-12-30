<?php $data = $args['data'] ?>
<section data-module="about" id="ueber-mich">
    <h2 class="title"><?= esc_html($data['title']) ?></h2>
    <img class="image" src="<?= esc_url($data['image']['src']) ?>" alt="<?= esc_attr($data['image']['alt']) ?>">
    <p class="statement"><?= esc_html($data['statement']) ?></p>
    <div class="text"><?= wpautop(esc_html($data['text'])) ?></div>
</section>
