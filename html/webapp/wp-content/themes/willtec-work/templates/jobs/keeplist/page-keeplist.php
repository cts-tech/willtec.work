<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '気になる求人',
);

// 気になる求人
$keep_list = array();
if (isset($_COOKIE['keep_list'])) {
    $keep_list = json_decode(base64_decode($_COOKIE['keep_list']));
}
if (!empty($keep_list)) {
    $query = new WP_Query(
        array(
            'post_type' => 'cpt_job',
            'post_status' => 'publish',
            'post_name__in' => $keep_list
        )
    );
    $job_keep_list_posts = $query->get_posts();
    $job_keep_list_found_posts = $query->found_posts;
}
else {
    $job_keep_list_posts = [];
    $job_keep_list_found_posts = 0;
}

$recently_viewed = array();
if (isset($_COOKIE['recently_viewed'])) {
    $recently_viewed = unserialize(base64_decode($_COOKIE['recently_viewed']));
}

$query = new WP_Query(array(
    'post_type' => 'cpt_job',
    'post_status' => 'publish',
    'post_name__in' => $recently_viewed,
    'posts_per_page' => 3,
));
$job_recently_viewed_posts = $query->get_posts();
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
                        'name' => 'お仕事を探す',
                        'item' => home_url() . '/jobs/search/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => '気になる求人',
                    )
                )
            )
        ) .
        '</script>';
    ?>
</head>
<body>
<?php if ( function_exists( 'gtm4wp_the_gtm_tag' ) ) { gtm4wp_the_gtm_tag(); } ?>
<?php get_template_part('templates/_include/_header'); ?>

<main>
    <section class="l-content-wrap">
        <div class="c-page-header -jobs-keeplist">
            <h1 class="c-page-header__heading">気になる求人</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/jobs/search/">お仕事を探す</a></li>
                <li>気になる求人</li>
            </ul>
        </div>

        <div class="l-content-column">
            <div class="l-content-column__side">
                <?php
                get_template_part(
                    'templates/_include/_side-job-search',
                    null,
                    array(
                        'category' => 'keeplist',
                    ),
                );
                ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">
                <?php
                get_template_part(
                    'templates/_include/_parts/_pager_has-btn',
                    null,
                    array(
                        'count' => $job_keep_list_found_posts,
                    )
                );
                ?>

                <?php if (count($job_keep_list_posts) === 0): ?>
                    <section class="c-section-box">
                        <h2 class="c-heading-level4 -center">気になる求人登録したお仕事はありません。</h2>
                        <div class="c-section-box__content">
                            <div class="c-btn-wrap">
                                <a href="/jobs/search/" class="c-basic-btn -job-search -w480">お仕事を探す</a>
                            </div>
                        </div>
                    </section>
                <?php else: ?>
                    <?php foreach ($job_keep_list_posts as $post): ?>
                        <?php
                        get_template_part(
                            'templates/_include/_parts/_detail-box2',
                            null,
                            array(
                                'post' => $post,
                            )
                        );
                        ?>
                    <?php endforeach; ?>
                <?php endif; ?>
                <?php
                get_template_part(
                    'templates/_include/_parts/_pager_has-btn',
                    null,
                    array(
                        'count' => $job_keep_list_found_posts,
                    )
                );
                ?>

                <section class="c-section-box">
                    <h2 class="c-heading-level4">最近見たお仕事</h2>
                    <div class="c-scroll-x">
                        <ul class="c-columns -three-2">
                            <?php foreach ($job_recently_viewed_posts as $post): ?>
                                <li>
                                    <?php
                                    get_template_part(
                                        'templates/_include/_parts/_media-box4',
                                        null,
                                        array(
                                            'post' => $post,
                                        )
                                    );
                                    ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                </section>

            </div><!-- /.l-content-column__main -->

        </div><!-- /.l-content-column -->

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
