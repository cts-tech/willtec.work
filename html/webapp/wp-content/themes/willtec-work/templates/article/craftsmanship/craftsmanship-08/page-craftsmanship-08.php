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
                        'name' => '其の八 何でも修理屋さん',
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
                <li>其の八 何でも修理屋さん</li>
            </ul>
        </div>

        <section class="c-section-box">
            <div class="c-section-box__content -w800">
                <h2 class="c-heading-image"><img src="/assets/img/article/craftsmanship/craftsmanship-08/h1_ohanashi-08.png" alt="其の八 何でも修理屋さん"></h2>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-08/ohanashi-08-01.png" alt="下駄を修理する職人">
                </div>

                <div class="c-normal-text">
                    <p>それでは先に申した「鋳掛屋」「下駄直し」「桶の部品交換」「瀬戸物くっつけ屋さん」の代表的なお直しを紹介しよう。すべてその場で解決してくれる嬉しいサービスだ。</p>
                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-08/ohanashi-08-02.png" alt="家々を回る鋳掛屋の移動風景">
                </div>

                <div class="c-normal-text">
                    <p>鋳掛（いかけ）屋は鋳鉄製の鍋や釜をその場で修理してくれる便利屋さんだ。ポータブルの即席窯でちょいと鉄を溶かし、穴などを塞いでくれる。</p>
                    <p>続いて「下駄の歯入れ」はその名の通り、壊れた下駄の歯の部分を取り換えてくれる。ちなみに草履の皮を張り替えるのはまた別の職人だ。</p>
                    <p>「たがや」は桶の修理屋さんで、桶の金具や傷んだ板を取り換えてくれる人だ。</p>
                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-08/ohanashi-08-03.png" alt="割れた茶碗の破片を接着（瀬戸物接ぎ）">
                </div>

                <div class="c-normal-text">
                    <p>最後に現代にも名残がある「瀬戸物接ぎ」。割れた瀬戸物をくっつけてくれるが、「金接ぎ」ほど豪華なものではなく、手軽に頼めるところが有難い。</p>
                    <p>さて、8回に渡ってお届けしてきた「日本のモノづくり」お愉しみいただけただろうか？わずかばかりでも興味を持っていただけたなら幸いでござる。<br>
                        日本のモノづくりの心意気が後世に受け継がれていくことを願い、ここで物語を閉めよう。ご一読いただき誠に感謝申し上げる。</p>
                    <p class="c-gray-text">※画像はイメージです</p>
                </div>

            </div>
        </section>

        <nav class="p-article-navigation-wrap">
            <div class="p-article-navigation">
                <div class="p-article-navigation__article -prev">
                    <a href="/article/craftsmanship/craftsmanship-07/">
                        <span>前の記事</span>
                        <strong>其の七</strong>
                    </a>
                </div>
                <div class="p-article-navigation__list">
                    <a href="/article/craftsmanship/">全話一覧</a>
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

