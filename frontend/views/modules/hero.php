<?php $data = $args['data'] ?>
<section data-module="hero">
    <h1 class="title"><?= esc_html($data['title']) ?></h1>
    <p class="subline"><?= nl2br(esc_html($data['subline'])) ?></p>
</section>
