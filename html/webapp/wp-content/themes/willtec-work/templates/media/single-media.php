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
$search_income = explode(',', get_query_var('income'));
$search_special = explode(',', get_query_var('kodawari'));
$search_fw_search = get_query_var('fw_search');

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
$search_income_terms = get_terms(
    array(
        'taxonomy' => 'tax_job_income',
        'hide_empty' => false,
        'slug' => array_merge($search_params, $search_income),
    ),
);
$search_special_terms = get_terms(
    array(
        'taxonomy' => 'tax_job_special',
        'hide_empty' => false,
        'slug' => array_merge($search_params, $search_special),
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
                    'templates/_include/_side-job-search',
                    null,
                    array(
                        'category' => '',
                        'occupation_slugs' => array_column($search_occupation_terms, 'slug'),
                        'area_slugs' => array_column($search_area_terms, 'slug'),
                        'income_slugs' => array_column($search_income_terms, 'slug'),
                        'special_slugs' => array_column($search_special_terms, 'slug'),
                        'fw_search' => $search_fw_search,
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
