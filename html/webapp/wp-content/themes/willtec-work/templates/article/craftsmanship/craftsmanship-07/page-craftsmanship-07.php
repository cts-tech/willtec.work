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
                        'name' => '其の七 昔ながらの「直す技術」',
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
                <li>其の七 昔ながらの「直す技術」</li>
            </ul>
        </div>

        <section class="c-section-box">
            <div class="c-section-box__content -w800">
                <h2 class="c-heading-image"><img src="/assets/img/article/craftsmanship/craftsmanship-07/h1_ohanashi-07.png" alt="其の七 昔ながらの「直す技術」"></h2>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-07/ohanashi-07-01.png" alt="桶や樽を修理する職人">
                </div>

                <div class="c-normal-text">
                    <p>江戸の町には「修理屋さん」がおりまして、商売道具を担いで歩いておった。大抵のものは何でも修理してくれる。<br>
                        この頃は何でも専門職。鉄製品を扱う鋳掛をはじめ、下駄を直す人、桶修理に、割ってしまった茶碗を使えるようにしてくれる人などなど。</p>
                    <p>壊れたものも直して大切に使っておった。</p>
                    <p>そんな訳で、始めから直しやすいように作ったそうだ。材料は手に入りやすいもので。作った人しか直せないのは困りもの。当時の基本は徒歩、作った人がすぐに修理に駆け付けるのは困難じゃったろうからな。</p>
                    <p>またリサイクルも日常的なものであった。こちらも専門の回収屋さんが歩いて回る。金具買い取り屋さんに古傘、古着、灰の回収屋さんが活躍しておった。<br>
                        その他いろんなゴミが肥料や燃料にも使われたため、捨てるものは少なかったそうな。</p>
                    <p>作るのも直すのも、質を技があればこそ。こうして長く愛用されるモノが作られてきたとな。</p>
                    <p>次回、修理屋さんの手仕事を見てみよう。</p>
                    <p class="c-gray-text">※画像はイメージです</p>
                </div>

            </div>
        </section>

        <nav class="p-article-navigation-wrap">
            <div class="p-article-navigation">
                <div class="p-article-navigation__article -prev">
                    <a href="/article/craftsmanship/craftsmanship-06/">
                        <span>前の記事</span>
                        <strong>其の六</strong>
                    </a>
                </div>
                <div class="p-article-navigation__list">
                    <a href="/article/craftsmanship/">全話一覧</a>
                </div>
                <div class="p-article-navigation__article -next">
                    <a href="/article/craftsmanship/craftsmanship-08/">
                        <span>次の記事</span>
                        <strong>其の八</strong>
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
