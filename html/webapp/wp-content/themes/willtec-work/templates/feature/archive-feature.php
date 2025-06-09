<?php

$per_page = 8;
$page_no = 1;
if (!empty(get_query_var('page_no'))) {
    $page_no = get_query_var('page_no');
}

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'お仕事の探し方特集',
);

$query = new WP_Query(array(
    'post_type' => 'cpt_feature',
    'post_status' => 'publish',
    'paged' => $page_no,
    'posts_per_page' => $per_page,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$feature_posts = $query->get_posts();
$feature_found_posts = $query->found_posts;

$pager_args = array(
    'count' => $feature_found_posts,
    'page_no' => $page_no,
    'per_page' => $per_page,
);

// おすすめの求人
$query = new WP_Query(array(
    'post_type' => 'cpt_job',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_job_recommend',
            'field' => 'slug',
            'terms' => 'recommended',
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$job_posts = $query->get_posts();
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
                        'name' => 'お仕事の探し方特集',
                    ),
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
        <div class="c-page-header -feature">
            <h1 class="c-page-header__heading">お仕事の探し方特集</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li>お仕事の探し方特集</li>
            </ul>
        </div>

        <div class="c-section-box">
            <div class="c-section-box__content">
                <ul class="c-columns -three-3">
                    <?php foreach ($feature_posts as $post): ?>
                        <li>
                            <?php get_template_part(
                                'templates/_include/_parts/_media-box2',
                                null,
                                array(
                                    'post' => $post,
                                ),
                            ); ?>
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
            </div>
        </div>

        <section class="c-section-box -bg">
            <h2 class="c-heading-level3 -center">おすすめの求人</h2>
            <div class="c-section-box__content">
                <div class="p-three-slider js-three-slider">
                    <?php foreach ($job_posts as $post): ?>
                        <div class="p-three-slider__slide">
                            <?php get_template_part(
                                'templates/_include/_parts/_media-box6',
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

    </section>
</main>

<?php
get_template_part('templates/_include/_footer');
?>
</body>
</html>
