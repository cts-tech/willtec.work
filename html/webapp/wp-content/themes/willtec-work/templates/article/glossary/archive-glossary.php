<?php
require_once locate_template('models/model.willtec-work.glossary.php');
$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '工場用語辞典',
);

$query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_glossary_column',
    ),
);
$glossary_column_terms = $query->get_terms();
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
                <li>工場用語辞典</li>
            </ul>
        </div>

        <div class="l-content-column">
            <div class="l-content-column__side">
                <?php get_template_part(
                    'templates/_include/_side-glossary-search',
                    null,
                    array(
                        'open' => 'true',
                    ),
                ); ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">
                <div class="c-lead-text -left">
                    <p>請負や派遣、工場内での製造業や軽作業の現場で働く上で知っておきたい用語とその意味をまとめました。<br>
                        工場以外ではあまり耳にしない言葉もあります。気になる用語をぜひチェックしてみてください。</p>
                </div>
                <?php foreach ($glossary_column_terms as $term): ?>
                    <section class="c-section-box">
                        <h2 class="c-heading-blue -big"><?php echo $term->name; ?>></h2>
                        <div class="c-section-box__content">
                            <ul class="c-arrow-link-block-list -column">
                                <?php
                                $query = new WP_Query(
                                    array(
                                        'post_type' => 'cpt_glossary',
                                        'post_status' => 'publish',
                                        'posts_per_page' => -1,
                                        'tax_query' => array(
                                            array(
                                                'taxonomy' => 'tax_glossary_column',
                                                'field' => 'slug',
                                                'terms' => $term->slug,
                                            ),
                                        ),
                                    ),
                                );
                                $glossary_posts = $query->get_posts();
                                ?>
                                <?php foreach ($glossary_posts as $post): ?>
                                <?php $glossary = new Glossary($post); ?>
                                    <li>
                                        <a href="<?php echo $glossary->url(); ?>" class="c-arrow-link-block">
                                            <span class="c-arrow-link-block__ruby"><?php echo $glossary->rubi(); ?></span>
                                            <span class="c-arrow-link-block__text"><?php echo $glossary->title(); ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </section>
                <?php endforeach; ?>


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
