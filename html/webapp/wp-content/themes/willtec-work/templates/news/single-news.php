<?php
require_once locate_template('models/model.willtec-work.news.php');

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'お知らせ',
);

global $post;
$news = new News($post);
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
                        'name' => $news->title(),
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
                <li><?php echo $news->title(); ?></li>
            </ul>
        </div>

        <div class="l-content-column -right-side-bottom">
            <div class="l-content-column__side">
                <?php
                get_template_part(
                    'templates/_include/_side-news',
                );
                ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">
                <div class="p-article-head">
                    <span class="c-category-tag -large"><?php echo $news->category(); ?></span>
                    <div class="c-gray-text"><?php echo $news->modified(); ?></div>
                </div>

                <h2 class="c-heading-blue -big"><?php echo $news->title(); ?></h2>

                <div class="c-free-area">
                    <?php echo $news->content(); ?>
                </div>
            </div><!-- /.l-content-column__main -->

            <div class="l-content-column__bottom">

                <nav class="p-article-navigation-wrap">
                    <div class="p-article-navigation">
                        <div class="p-article-navigation__article -prev">
                            <?php $news_previous_post = get_previous_post(); ?>
                            <?php if ($news_previous_post): ?>
                                <?php $news_previous = new News($news_previous_post); ?>
                                <a href="<?php echo $news_previous->url(); ?>">
                                    <span>前の記事</span>
                                    <strong><?php echo $news_previous->title(); ?></strong>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="p-article-navigation__list">
                            <a href="/news">お知らせ一覧</a>
                        </div>
                        <div class="p-article-navigation__article -next">
                            <?php $news_next_post = get_next_post(); ?>
                            <?php if ($news_next_post): ?>
                                <?php $news_next = new News($news_next_post); ?>
                                <a href="<?php echo $news_next->url(); ?>">
                                    <span>次の記事</span>
                                    <strong><?php echo $news_next->title(); ?></strong>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </nav>

            </div><!-- /.l-content-column__bottom -->

        </div><!-- /.l-content-column -->

        <?php
        get_template_part(
            'templates/_include/_parts/_contact-navigation',
        );
        ?>

    </section>
</main>

<?php
get_template_part('templates/_include/_footer');
?>
</body>
</html>
