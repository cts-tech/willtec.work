<?php
require_once locate_template('models/model.willtec-work.news.php');

$per_page = 20;
$page_no = 1;
if (!empty(get_query_var('page_no'))) {
    $page_no = get_query_var('page_no');
}

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'お知らせ',
);
$news_category_term = new WP_Term(get_term_by('slug', get_query_var('term'), get_query_var('taxonomy')));

$query = new WP_Query(array(
    'post_type' => 'cpt_news',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_news_category',
            'field' => 'slug',
            'terms' => $news_category_term->slug,
        )
    ),
    'paged' => $page_no,
    'posts_per_page' => $per_page,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$news_posts = $query->get_posts();
$news_found_posts = $query->found_posts;

$pager_args = array(
    'count' => $news_found_posts,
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
                        'name' => 'お知らせ',
                        'item' => home_url() . '/news/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => $news_category_term->name,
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
        <div class="c-page-header -news">
            <h1 class="c-page-header__heading">お知らせ</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/news/">お知らせ</a></li>
                <li><?php echo $news_category_term->name; ?></li>
            </ul>
        </div>

        <div class="l-content-column -right-side">
            <div class="l-content-column__side">
                <?php
                get_template_part(
                    'templates/_include/_side-news',
                );
                ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">
                <ul class="c-arrow-link-block-list">
                    <?php foreach ($news_posts as $post): ?>
                        <?php $news = new News($post); ?>
                        <li>
                            <a href="<?php echo $news->url(); ?>" class="c-arrow-link-block">
                                <span class="c-arrow-link-block__date"><?php echo $news->modified('Y年m月d日'); ?></span>
                                <span class="c-arrow-link-block__category">
                                    <span class="c-category-tag"><?php echo $news->category(); ?></span>
                                </span>
                                <span class="c-arrow-link-block__link-label"><?php echo $news->title(); ?></span>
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

    </section>
</main>

<?php
get_template_part('templates/_include/_footer');
?>
</body>
</html>
