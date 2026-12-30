<?php $data = $args['data'] ?>
<section data-module="hero">
    <div class="heading">
        <h1 class="title"><?= esc_html($data['title']) ?></h1>
        <p class="subline"><?= nl2br(esc_html($data['subline'])) ?></p>
    </div>
</section>
