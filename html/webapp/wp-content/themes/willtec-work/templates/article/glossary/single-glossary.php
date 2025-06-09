<?php
require_once locate_template('models/model.willtec-work.glossary.php');

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '工場用語辞典',
);

global $post;
$glossary = new Glossary($post);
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
                        'name' => $glossary->title()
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
                <li><?php echo $glossary->title() ?></li>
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

                <section class="c-section-box -pd-none">
                    <h2 class="p-detail-title">
                        <span class="p-detail-title__title"><?php echo $glossary->title(); ?></span>
                        <span class="p-detail-title__text">【よみ】 <?php echo $glossary->rubi(); ?></span>
                        <span class="p-detail-title__text">【英語】 <?php echo $glossary->english(); ?></span>
                    </h2>

                    <div class="c-section-box__content">

                        <div class="c-free-area">
                            <?php echo $glossary->content(); ?>
                        </div>

                        <div class="c-btn-wrap -large-top-margin">
                            <a href="/article/glossary" class="c-basic-btn -arrow-l -w480">一覧に戻る</a>
                        </div>
                    </div>
                </section>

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
