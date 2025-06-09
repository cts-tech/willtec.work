<?php
require_once locate_template('models/model.willtec-work.media.php');
$query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_media_category',
        'hide_empty' => true,
    ),
);
$media_category_terms = $query->get_terms();

// ウイルテックコラム おすすめ
$query = new WP_Query(array(
    'post_type' => 'cpt_media',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
                'taxonomy' => 'tax_media_recommend',
            'field' => 'slug',
            'terms' => 'recommended'
        ),
    ),
    'posts_per_page' => 5,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$media_recommendation_posts = $query->get_posts();

?>
<div class="p-side-area">

    <div class="p-job-search-box">
        <div class="p-job-search-box__heading -tb-hide">ウイルテックコラム</div>

        <div class="p-job-search-box__row -tb-border-bottom">
            <div class="p-job-search-content -has-link">
                <div class="p-job-search-content__label">
                    <span class="p-job-search-content__label-head">カテゴリーで探す</span>
                </div>
                <div class="p-job-search-content__link">
                    <ul class="c-link-list -vertical">
                        <li><a href="/media" class="c-text-link">すべて</a></li>
                        <?php foreach ($media_category_terms as $term): ?>
                            <li><a href="<?php echo sprintf("/media/category/%s", $term->slug); ?>"
                                   class="c-text-link"><?php echo $term->name; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="p-job-search-box__row">
            <div class="p-job-search-content -has-link">
                <div class="p-job-search-content__label">
                    <span class="p-job-search-content__label-head">おすすめのコラム</span>
                </div>
                <div class="p-job-search-content__link -non-margin">

                    <ul class="c-link-list -vertical-border">
                        <?php foreach ($media_recommendation_posts as $post): ?>
                            <?php $media = new Media($post); ?>
                            <li>
                                <a href="<?php echo $media->url(); ?>"
                                   target="<?php echo $media->is_target_blank() ? '_blank' : '_self'; ?>"
                                   class="c-thumb-box -non-bg">
                                    <div class="c-thumb-box__image">
                                        <img src="<?php echo $media->square_thumbnail_url(); ?>" alt="<?php echo $media->thumbnail_alt(); ?>">
                                    </div>
                                    <div class="c-thumb-box__content">
                                        <div class="c-thumb-box__content-label">
                                            <?php echo $media->category(); ?>
                                        </div>
                                        <div class="c-thumb-box__content-text">
                                            <?php echo $media->title(); ?>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                </div>
            </div>
        </div>

    </div><!-- /.p-job-search-box -->

</div><!-- /.p-side-area -->
