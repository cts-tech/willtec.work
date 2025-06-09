<?php
require_once locate_template('models/model.willtec-work.media.php');

$per_page = 10;
$page_no = 1;
if (!empty(get_query_var('page_no'))) {
    $page_no = get_query_var('page_no');
}

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'ウイルテックコラム',
);
$media_category_term = new WP_Term(get_term_by('slug', get_query_var('term'), get_query_var('taxonomy')));

$query = new WP_Query(array(
    'post_type' => 'cpt_media',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_media_category',
            'field' => 'slug',
            'terms' => $media_category_term->slug,
        )
    ),
    'paged' => $page_no,
    'posts_per_page' => $per_page,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$media_posts = $query->get_posts();
$media_found_posts = $query->found_posts;

$pager_args = array(
    'count' => $media_found_posts,
    'page_no' => $page_no,
    'per_page' => $per_page,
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
                        'name' => $media_category_term->name,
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
            <h1 class="c-page-header__heading"><?php echo $media_category_term->name; ?></h1>
        </div>
        <?php else: ?>
            <div class="c-page-header -media-other">
                <h1 class="c-page-header__heading"><?php echo $media_category_term->name; ?></h1>
            </div>
        <?php endif; ?>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/media/">ウイルテックコラム</a></li>
                <li><?php echo $media_category_term->name; ?></li>
            </ul>
        </div>

        <div class="l-content-column -right-side">
            <div class="l-content-column__side">
                <?php get_template_part('templates/_include/_side-column'); ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">

                <ul class="c-columns -two-3">
                    <?php foreach ($media_posts as $post): ?>
                        <?php $media = new Media($post); ?>
                        <li>
                            <a href="<?php echo $media->url(); ?>" class="c-media-box">
                                <div class="c-media-box__image">
                                    <img src="<?php echo $media->thumbnail_url(); ?>" alt="">
                                </div>
                                <div class="c-media-box__content -pd-bottom-s -sp-pd">
                                    <div class="c-media-box__content-head">
                                        <span class="c-category-tag"><?php echo $media->category(); ?></span>
                                        <div class="c-gray-text"><?php echo $media->modified(); ?></div>
                                    </div>
                                    <p class="c-media-box__content-text3"><?php echo $media->title(); ?></p>
                                </div>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <?php
                get_template_part(
                    'templates/_include/_parts/_pager_non-result',
                    null,
                    $pager_args,
                );
                ?>
            </div><!-- /.l-content-column__main -->

        </div><!-- /.l-content-column -->

        <?php
        get_template_part(
            'templates/_include/_parts/_bottom-navigation-media',
            null,
            array(
                'category' => 'media',
                'navBottom' => 'false'
            ))
        ?>
    </section>
</main>

<?php
get_template_part('templates/_include/_footer');
?>
</body>
</html>
