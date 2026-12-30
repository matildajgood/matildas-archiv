<?php $data = $args['data'] ?>
<section data-module="text">
    <h1 class="title"><?= esc_html($data['title']) ?></h1>
    <div class="text"><?= wp_kses_post(wpautop($data['text'])) ?></div>
</section>
