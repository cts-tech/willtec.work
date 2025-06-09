<?php
require_once locate_template('models/model.willtec-work.feature.php');

$feature = new Feature($args['post'] ?? null);
?>
<a href="<?php echo $feature->url(); ?>"
   target="<?php echo $feature->is_target_blank() ? '_blank' : '_self'; ?>"
   class="c-media-box">
    <div class="c-media-box__image">
        <img src="<?php echo $feature->thumbnail_url(); ?>" alt="<?php echo $feature->thumbnail_alt(); ?>">
    </div>
    <div class="c-media-box__content">
        <p class="c-media-box__content-text1"><?php echo $feature->title(); ?></p>
        <p class="c-media-box__content-text2 -sp-hide"><?php echo $feature->excerpt(); ?></p>
    </div>
</a>