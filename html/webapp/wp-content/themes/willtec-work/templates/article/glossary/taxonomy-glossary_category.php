<?php
require_once locate_template('models/model.willtec-work.glossary.php');
$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '工場用語辞典',
);

$glossary_category_term = new WP_Term(get_term_by('slug', get_query_var('term'), get_query_var('taxonomy')));

$query = new WP_Query(array(
    'post_type' => 'cpt_glossary',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_glossary_category',
            'field' => 'slug',
            'terms' => $glossary_category_term->slug,
        )
    ),
));
$glossary_posts = $query->get_posts();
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
                        'name' => 'お役立ちコンテンツ',
                        'item' => home_url() . '/article/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => '工場用語辞典',
                        'item' => home_url() . '/article/glossary/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 4,
                        'name' => $glossary_category_term->name,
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
        <div class="c-page-header -glossary">
            <h1 class="c-page-header__heading">工場用語辞典</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/article/">お役立ちコンテンツ</a></li>
                <li><a href="/article/glossary/">工場用語辞典</a></li>
                <li><?php echo $glossary_category_term->name ?></li>
            </ul>
        </div>

        <div class="l-content-column">
            <div class="l-content-column__side">
                <?php get_template_part(
                    'templates/_include/_side-glossary-search',
                    null,
                    array(
                        'open' => 'false',
                    ),
                ); ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">
                <div class="c-lead-text -left">
                    <p>絞り込み結果：<strong><?php echo $glossary_category_term->name ?></strong></p>
                </div>

                <div class="c-section-box">
                    <div class="c-section-box__content">
                        <ul class="c-arrow-link-block-list -column">
                            <?php foreach ($glossary_posts as $post): ?>
                                <?php $glossary = new Glossary($post); ?>
                                <li>
                                    <a href="<?php echo $glossary->url(); ?>" class="c-arrow-link-block">
                                        <span class="c-arrow-link-block__ruby"><?php echo $glossary->rubi(); ?> </span>
                                        <span class="c-arrow-link-block__text"><?php echo $glossary->title(); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

            </div><!-- /.l-content-column__main -->
        </div><!-- /.l-content-column -->

        <?php
        get_template_part(
            'templates/_include/_parts/_bottom-navigation-media',
            null,
            array(
                'category' => 'glossary',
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
