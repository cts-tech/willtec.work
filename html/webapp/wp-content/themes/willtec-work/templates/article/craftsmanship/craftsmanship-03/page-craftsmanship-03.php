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
                        'name' => '其の三 江戸の科学技術 その1',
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
                <li>其の三 江戸の科学技術 その1</li>
            </ul>
        </div>

        <section class="c-section-box">
            <div class="c-section-box__content -w800">
                <h2 class="c-heading-image"><img src="/assets/img/article/craftsmanship/craftsmanship-03/h1_ohanashi-03.png" alt="其の三 江戸の科学技術 その1"></h2>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-03/ohanashi-03-01.png" alt="からくり人形">
                </div>

                <div class="c-normal-text">
                    <p>江戸時代の目玉技術を見てみよう。</p>
                    <p>まずは「動力を活かす技（術）」<br>
                        からくり人形と万年時計だ。</p>
                    <p>これは江戸時代の『メカ』と呼ぶに相応しい代物である。しかも芸術性も高い一級品であった。</p>
                    <p>からくり人形はゼンマイ仕掛けだが、愛嬌のある動作やたまに失敗して見せるユーモアも盛り込まれた「動くおもちゃ」だ。</p>
                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-03/ohanashi-03-02.png" alt="からくり時計（万年時計）">
                </div>

                <div class="c-normal-text">
                    <p>一方の万年時計は東洋と西洋の暦や時計、天球儀などを詰め込んだ素晴らしいからくり時計で、一度ゼンマイを巻くと長期間正確に動く。</p>
                    <p>その両方を作ったのが（田中久重）<br>
                        電信機、電話機も手掛けた人物。著名な電機メーカーの祖でもある。</p>
                    <p class="c-gray-text">※画像はイメージです</p>
                </div>


            </div>
        </section>

        <nav class="p-article-navigation-wrap">
            <div class="p-article-navigation">
                <div class="p-article-navigation__article -prev">
                    <a href="/article/craftsmanship/craftsmanship-02/">
                        <span>前の記事</span>
                        <strong>其の二</strong>
                    </a>
                </div>
                <div class="p-article-navigation__list">
                    <a href="/article/craftsmanship/">全話一覧</a>
                </div>
                <div class="p-article-navigation__article -next">
                    <a href="/article/craftsmanship/craftsmanship-04/">
                        <span>次の記事</span>
                        <strong>其の四</strong>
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
