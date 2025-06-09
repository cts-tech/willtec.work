<?php
require_once locate_template('models/model.willtec-work.media.php');
$media_posts = $args['posts'] ?? [];
?>
<ul class="c-columns -two-2">
    <?php foreach ($media_posts as $post): ?>
    <?php $media = new Media($post); ?>
        <li>
            <a href="<?php echo $media->url(); ?>"
               target="<?php echo $media->is_target_blank() ? '_blank' : '_self'; ?>"
               class="c-thumb-box -sp-heading-only">
                <div class="c-thumb-box__image">
                    <img src="<?php echo $media->square_thumbnail_url() ?>" alt="">
                </div>
                <div class="c-thumb-box__content">
                    <div class="c-thumb-box__content-label">
                        <?php echo $media->category(); ?>
                    </div>
                    <div class="c-thumb-box__content-heading">
                        <?php echo $media->title(); ?>
                    </div>
                    <div class="c-thumb-box__content-text">
                        <?php
                        $excerpt = $media->excerpt();
                        if (30 < mb_strlen($excerpt)) {
                            echo mb_substr($excerpt, 0, 30). '...';
                        }
                        else {
                            echo $excerpt;
                        }
                        ?>
                    </div>
                </div>
            </a>
        </li>
    <?php endforeach; ?>
</ul>