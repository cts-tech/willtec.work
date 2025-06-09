<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '日本のモノづくり',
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
                        'name' => 'お役立ちコンテンツ',
                        'item' => home_url() . '/article/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => '日本のモノづくり',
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
        <div class="c-page-header -article-craftsmanship">
            <h1 class="c-page-header__heading"><img src="/assets/img/article/craftsmanship/page_header_image.png" alt="日本のモノづくり"></h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/article/">お役立ちコンテンツ</a></li>
                <li>日本のモノづくり</li>
            </ul>
        </div>

        <section class="c-section-box">
            <div class="c-section-box__content -w800">
                <h2 class="c-heading-image"><img src="/assets/img/article/craftsmanship/h1_top.png" alt="日本に根付くモノづくりを知ろう"></h2>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/ohanashi-00.png" alt="「日本のモノづくり」表紙">
                </div>

                <div class="c-normal-text">
                    <p>むかしむかし、あるところに太助という手先器用な小僧があったとな・・・・・</p>
                    <p>太助小僧の話はさておき、日本の「モノづくり」を昔話風にしてお届けしよう。<br>
                        これを読めばモノづくりがもっと楽しくなる︕︖</p>
                </div>

                <section class="c-section-box2">
                    <h3 class="c-heading-border-radius -w480"><img src="/assets/img/article/craftsmanship/title_2x.png" alt="おはなしラインナップ" class="c-heading-border-radius__img1"></h3>
                    <div class="c-section-box2__content">
                        <ul class="c-columns -two-9">
                            <li>
                                <a href="/article/craftsmanship/craftsmanship-01/" class="p-craftman-link"><img src="/assets/img/article/craftsmanship/ohanashi-01.png" alt="其の一 モノづくりニッポンの原点"></a>
                            </li>
                            <li>
                                <a href="/article/craftsmanship/craftsmanship-02/" class="p-craftman-link"><img src="/assets/img/article/craftsmanship/ohanashi-02.png" alt="其の二 海を渡る技術と知恵"></a>
                            </li>
                            <li>
                                <a href="/article/craftsmanship/craftsmanship-03/" class="p-craftman-link"><img src="/assets/img/article/craftsmanship/ohanashi-03.png" alt="其の三 江戸の科学技術 その1"></a>
                            </li>
                            <li>
                                <a href="/article/craftsmanship/craftsmanship-04/" class="p-craftman-link"><img src="/assets/img/article/craftsmanship/ohanashi-04.png" alt="其の四 江戸の科学技術 その2"></a>
                            </li>
                            <li>
                                <a href="/article/craftsmanship/craftsmanship-05/" class="p-craftman-link"><img src="/assets/img/article/craftsmanship/ohanashi-05.png" alt="其の五 作り出す技術"></a>
                            </li>
                            <li>
                                <a href="/article/craftsmanship/craftsmanship-06/" class="p-craftman-link"><img src="/assets/img/article/craftsmanship/ohanashi-06.png" alt="其の六 分業の粋"></a>
                            </li>
                            <li>
                                <a href="/article/craftsmanship/craftsmanship-07/" class="p-craftman-link"><img src="/assets/img/article/craftsmanship/ohanashi-07.png" alt="其の七 昔ながらの「直す技術」"></a>
                            </li>
                            <li>
                                <a href="/article/craftsmanship/craftsmanship-08/" class="p-craftman-link"><img src="/assets/img/article/craftsmanship/ohanashi-08.png" alt="其の八 何でも修理屋さん"></a>
                            </li>
                        </ul>
                    </div>
                </section>

            </div>
        </section>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-media',
            null,
            array(
                'category' => 'craftsmanship'
            )
        ); ?>
    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
