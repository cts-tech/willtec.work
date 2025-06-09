<!DOCTYPE html>
<html lang="ja">
<head>
    <?php
    get_template_part(
        'templates/_include/_head',
        null,
        array(
            'description' => 'descriptionを入れます',
            'keywords' => 'keywordを入れます',
            'title' => 'お問い合わせ',
        ),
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
                        'name' => 'お問い合わせ',
                    ),
                )
            )
        ) .
        '</script>';
    ?>
    <script src="/assets/js/jquery.autoKana.js"></script>
    <script src="/assets/js/jquery.validate.min.js"></script>
    <script src="/assets/js/messages_ja.min.js"></script>
    <script src="/assets/js/form.js"></script>
</head>
<body>
<?php if ( function_exists( 'gtm4wp_the_gtm_tag' ) ) { gtm4wp_the_gtm_tag(); } ?>
<?php get_template_part('templates/_include/_header'); ?>

<main>
    <section class="l-content-wrap">
        <div class="c-page-header -contact-form">
            <h1 class="c-page-header__heading">お問い合わせ</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li>お問い合わせ</li>
            </ul>
        </div>

        <div class="c-section-box">
            <div class="c-section-box__content">
                <?php if (have_posts()): while (have_posts()): the_post(); ?>
                    <?php the_content(); ?>
                <?php endwhile; endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>