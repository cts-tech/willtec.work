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
                        'item' => home_url() . '/article/craftsmanship/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 4,
                        'name' => '其の四 江戸の科学技術 その2',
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
                <li><a href="/article/craftsmanship/">日本のモノづくり</a></li>
                <li>其の四 江戸の科学技術 その2</li>
            </ul>
        </div>

        <section class="c-section-box">
            <div class="c-section-box__content -w800">
                <h2 class="c-heading-image"><img src="/assets/img/article/craftsmanship/craftsmanship-04/h1_ohanashi-04.png" alt="其の四 江戸の科学技術 その2"></h2>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-04/ohanashi-04-01.png" alt="平賀源内とエレキテル">
                </div>

                <div class="c-normal-text">
                    <p>次にご紹介するのは「工夫して発展させる技（術）」<br>
                        その筆頭にエレキテルをあげてみよう。</p>
                    <p>エレキテル。あまり聞きなれない名前だ。これは現代でも使ったことがある人も実は多いと思う。「電気治療器具」の一種である。</p>
                    <p>ビリビリくるのが面白く、当時は見世物としてもてはやされた。</p>
                    <p>舶来品のエレキテルを修理し、復元したのが（平賀源内）<br>
                        いろんなものを作った人だが、後世に名を遺す偉大なエンジニアの一人だ。</p>
                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-04/ohanashi-04-02.png" alt="天体望遠鏡を覗く国友一貫斎（くにとも いっかんさい）">
                </div>

                <div class="c-normal-text">
                    <p>続いて天体望遠鏡である。</p>
                    <p>遠くが良く見える望遠鏡。なんと太陽の黒点の観測までしていた人物がいる。</p>
                    <p>（国友一貫斎）元鉄砲鍛冶師、特殊合金を使った驚異の反射望遠鏡を作り出した。</p>
                    <p>参考にした西洋産の望遠鏡より高精度の天体望遠鏡を作り、その性能を図るために長期間にわたって太陽の観察を行っていたんだそうな。</p>
                    <p>さて、次回は古来から培われてきた日本の職人技を見ていこう。</p>
                    <p class="c-gray-text">※画像はイメージです</p>
                </div>

            </div>
        </section>

        <nav class="p-article-navigation-wrap">
            <div class="p-article-navigation">
                <div class="p-article-navigation__article -prev">
                    <a href="/article/craftsmanship/craftsmanship-03/">
                        <span>前の記事</span>
                        <strong>其の三</strong>
                    </a>
                </div>
                <div class="p-article-navigation__list">
                    <a href="/article/craftsmanship/">全話一覧</a>
                </div>
                <div class="p-article-navigation__article -next">
                    <a href="/article/craftsmanship/craftsmanship-05/">
                        <span>次の記事</span>
                        <strong>其の五</strong>
                    </a>
                </div>
            </div>
        </nav>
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
