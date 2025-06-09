<?php
ob_start();

require_once locate_template('models/model.willtec-work.faq.php');

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'よくあるご質問',
);

// FAQカテゴリ一覧
$query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_faq_category',
    )
);
$category_terms = $query->get_terms();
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
                        'name' => 'はじめての方へ',
                        'item' => home_url() . '/guide/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => 'よくあるご質問',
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
        <div class="c-page-header -guide-faq">
            <h1 class="c-page-header__heading">よくあるご質問</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/guide/">はじめての方へ</a></li>
                <li>よくあるご質問</li>
            </ul>
        </div>

        <div class="c-page-navigation">
            <?php $n = 1; ?>
            <?php foreach ($category_terms as $term): ?>
                <a href="#faq<?php echo $n++; ?>"
                   class="c-page-navigation__link js-anchor-scroll"><?php echo $term->name; ?></a>
            <?php endforeach; ?>
        </div>

        <?php $n = 1; ?>
        <?php foreach ($category_terms as $term): ?>
            <section class="c-section-box" id="faq<?php echo $n++; ?>">
                <div class="c-section-box__content">
                    <h2 class="c-heading-blue -big"><?php echo $term->name; ?></h2>

                    <?php
                    $query = new WP_Query(
                        array(
                            'post_type' => 'cpt_faq',
                            'post_status' => 'publish',
                            'tax_query' => array(
                                array(
                                    'taxonomy' => 'tax_faq_category',
                                    'field' => 'slug',
                                    'terms' => $term->slug,
                                )
                            ),
                        ),
                    );
                    $faq_posts = $query->get_posts();
                    ?>
                    <?php foreach ($faq_posts as $post): ?>
                        <?php $faq = new Faq($post); ?>
                        <section class="c-qa-box">
                            <h3 class="c-qa-box__heading"><?php echo $faq->title(); ?></h3>
                            <div class="c-qa-box__content">
                                <?php echo $faq->content(); ?>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-guide',
            null,
            array(
                'category' => 'faq',
            ),
        ); ?>

        <?php get_template_part('templates/_include/_parts/_contact-navigation'); ?>

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
