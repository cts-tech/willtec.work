<?php
require_once locate_template('models/model.willtec-work.media.php');

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'ウイルテックコラム',
);

global $post;
$media = new Media($post);

$media_category_term = get_term_by('name', $media->category(), 'tax_media_category');

// 検索条件（QueryParameter）
$search_params = explode('/', get_query_var('search_params'));
$search_area = explode(',', get_query_var('area'));
$search_occupation = explode(',', get_query_var('occupation'));

$search_area_terms = get_terms(
    array(
        'taxonomy' => 'tax_job_area',
        'hide_empty' => false,
        'slug' => array_merge($search_params, $search_area),
    ),
);
$search_occupation_terms = get_terms(
    array(
        'taxonomy' => 'tax_job_occupation',
        'hide_empty' => false,
        'slug' => array_merge($search_params, $search_occupation),
    ),
);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <?php
    get_template_part(
        'templates/_include/_head',
        null,
        $_head_args,
    );
    ?>
    <?php echo
        '<script type="application/ld+json">' .
        json_encode(
            array(
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => array(
                    array(
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => 'トップ',
                        'item' => home_url() . '/'
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => 'ウイルテックコラム',
                        'item' => home_url() . '/media/',
                    ),
                    array(
                            '@type' => 'ListItem',
                        'position' => 3,
                        'name' => $media->title(),
                    )
                )
            )
        ) .
        '</script>';
    ?>
</head>
<body>
<?php if ( function_exists( 'gtm4wp_the_gtm_tag' ) ) { gtm4wp_the_gtm_tag(); } ?>
<?php
get_template_part(
    'templates/_include/_header',
);
?>

<main>

    <section class="l-content-wrap">


        <?php if(in_array($media_category_term->slug, ['howto', 'worker', 'talk'])): ?>
            <div class="c-page-header <?php echo sprintf('-media-%s', $media_category_term->slug); ?>">
                <div class="c-page-header__heading"><?php echo $media_category_term->name; ?></div>
            </div>
        <?php else: ?>
            <div class="c-page-header -media-other">
                <div class="c-page-header__heading"><?php echo $media_category_term->name; ?></div>
            </div>
        <?php endif; ?>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/media/">ウイルテックコラム</a></li>
                <li><?php echo $media->title(); ?></li>
            </ul>
        </div>

        <div class="l-content-column -right-side-bottom">
            <div class="l-content-column__side">
                <?php get_template_part('templates/_include/_side-column'); ?>
                <?php wp_reset_query(); ?>

                <?php get_template_part(
                    'templates/_include/_side-job-search-column',
                    null,
                    array(
                        'category' => '',
                        'occupation_slugs' => array_column($search_occupation_terms, 'slug'),
                        'area_slugs' => array_column($search_area_terms, 'slug'),
                    ),
                ); ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">
                <div class="p-article-head">
                    <span class="c-category-tag -large"><?php echo $media->category(); ?></span>
                    <div class="c-gray-text"><?php echo $media->modified(); ?></div>
                </div>

                <h1 class="c-heading-blue -big"><?php echo $media->title(); ?></h1>

                <div class="c-image-box">
                    <img src="<?php echo $media->thumbnail_url(); ?>" alt="<?php echo $media->thumbnail_alt(); ?>">
                </div>

                <div class="c-lead-text -left">
                    <p><?php echo $media->excerpt(); ?></p>
                </div>

                <div class="c-free-area">
                    <?php echo $media->content(); ?>
                </div>

                <div class="c-btn-wrap -vertical -large-top-margin">
                    <a href="/jobs/search" class="c-basic-btn -job-search -w480">お仕事を探す</a>
                    <a href="/jobs/referral" class="c-basic-btn -arrow-r -w480">エントリー</a>
                </div>

                <?php 
                // 現在の記事に紐づく tax_media_occupation タクソノミーのタームを取得
                $occupation_terms = get_the_terms($post->ID, 'tax_media_occupation');

                // tax_job_occupationのスラッグ配列を作成
                $occupation_slugs = array();
                if ($occupation_terms && !is_wp_error($occupation_terms)) {
                    foreach ($occupation_terms as $term) {
                        $occupation_slugs[] = $term->slug;
                    }
                }

                // cpt_job投稿タイプからtax_job_occupationタクソノミーのスラッグで絞り込み、最大10件取得
                $job_posts = array();
                ?>
                <?php if (!empty($occupation_slugs)) :?>
                    <?php 
                    $job_query = new WP_Query(array(
                        'post_type' => 'cpt_job',
                        'posts_per_page' => 10,
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'tax_job_occupation',
                                'field'    => 'slug',
                                'terms'    => $occupation_slugs,
                            ),
                        ),
                    ));
                    ?>
                    <?php if ($job_query->have_posts()) : ?>
                        <?php $job_posts = $job_query->posts; ?>
                        <section class="c-section-box">
                            <h2 class="c-heading-level3 -center">関連求人一覧</h2>
                            <div class="c-section-box__content">
                                <div class="p-three-slider js-three-slider">
                                    <?php foreach ($job_posts as $post): ?>
                                        <div class="p-three-slider__slide">
                                            <?php get_template_part(
                                                'templates/_include/_parts/_media-box7',
                                                null,
                                                array(
                                                    'post' => $post,
                                                ),
                                            ); ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </section>
                    <?php endif; ?>
                <?php endif; ?>
                <?php wp_reset_postdata(); ?>
            </div><!-- /.l-content-column__main -->

            <div class="l-content-column__bottom">

                <nav class="p-article-navigation-wrap">
                    <div class="p-article-navigation">
                        <div class="p-article-navigation__article -prev">
                            <?php $media_previous_post = get_previous_post(true, null, 'tax_media_category'); ?>
                            <?php if ($media_previous_post): ?>
                                <?php $media_previous = new Media($media_previous_post); ?>
                                <a href="<?php echo $media_previous->url(); ?>"
                                   target="<?php echo $media_previous->is_target_blank() ? '_blank' : '_self'; ?>"
                                >
                                    <span>前の記事</span>
                                    <strong><?php echo $media_previous->title(); ?></strong>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="p-article-navigation__list">
                            <a href="<?php echo '/media/category/'.$media_category_term->slug; ?>">カテゴリ一覧</a>
                        </div>
                        <div class="p-article-navigation__article -next">
                            <?php $media_next_post = get_next_post(true, null, 'tax_media_category', ); ?>
                            <?php if ($media_next_post): ?>
                                <?php $media_next = new Media($media_next_post); ?>
                                <a href="<?php echo $media_next->url(); ?>"
                                   target="<?php echo $media_next->is_target_blank() ? '_blank' : '_self'; ?>"
                                >
                                    <span>次の記事</span>
                                    <strong><?php echo $media_next->title(); ?></strong>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </nav>

            </div><!-- /.l-content-column__bottom -->

        </div><!-- /.l-content-column -->

        <?php
        get_template_part(
            'templates/_include/_parts/_bottom-navigation-media',
            null,
            array(
                'category' => 'media',
                'navBottom' => 'true'
            ))
        ?>
    </section>

</main>

<?php
get_template_part('templates/_include/_footer');
?>
</body>
</html>
