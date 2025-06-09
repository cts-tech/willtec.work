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
                        'name' => '其の二 海を渡る技術と知恵',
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
                <li>其の二 海を渡る技術と知恵</li>
            </ul>
        </div>

        <section class="c-section-box">
            <div class="c-section-box__content -w800">
                <h2 class="c-heading-image"><img src="/assets/img/article/craftsmanship/craftsmanship-02/h1_ohanashi-02.png" alt="其の二 海を渡る技術と知恵"></h2>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-02/ohanashi-02-01.png" alt="島国日本に接近する西洋船">
                </div>

                <div class="c-normal-text">
                    <p>1603年から始まった江戸時代は265年続いた。戦で荒廃することもなく、庶民の文化・技術も多いに発達した。<br>
                        江戸の町は華やぎ、庶民の生活にも豊かさが出てきた。</p>
                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-02/ohanashi-02-02.png" alt="江戸の町を行き交う人々">
                </div>

                <div class="c-normal-text">
                    <p>そんな折、島国の日本にも遠く西洋からの船がやって来るようになった。</p>
                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-02/ohanashi-02-03.png" alt="海洋貿易を行う西洋人と日本の職人">
                </div>

                <div class="c-normal-text">
                    <p>当時、近世ヨーロッパは大陸の覇権争いに加え、海外進出・海洋貿易も盛んであった。</p>
                    <p>そのため航海術や測量術、船舶・武器の製造技術が各地から集められ、磨かれていった。</p>
                    <p>また西洋医学・薬学も進化した。しかし、その知識と技術は一部のものに独占されていたと言われる。</p>
                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-02/ohanashi-02-04.png" alt="西洋・東洋の最先端の技術書や医学書">
                </div>

                <div class="c-normal-text">
                    <p>鎖国時代の日本にもごく一部の貿易港には西洋・東洋両方の技術や医学がもたらされた。オランダ語や中国語で書かれた優れた書物は日本語に翻訳され、広く伝えられた。</p>
                    <p>殿様たちは領地を繁栄させるため、役立つ知識を一般の人々にどんどん与えた。当時の日本人の識字率は約8割、世界でも稀にみる高さだった。</p>
                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-02/ohanashi-02-05.png" alt="壊れた海外製品の修理を日本の職人に託す殿様">
                </div>

                <div class="c-normal-text">
                    <p>また、海外製品を手に入れた殿様たちは壊れたものを日本の職人に託し、修理させたり、製造方法を解明して量産させたりしていた。職人たちは新しい技術をどんどん吸収し、さらに発展させ日本独自の科学技術を作り上げていった。</p>
                    <p>現代に通ずる江戸の科学技術。いったいどんなものであったのか？</p>
                    <p>それはまた次回、お話しするとしよう。</p>
                    <p class="c-gray-text">※画像はイメージです</p>
                </div>

            </div>
        </section>

        <nav class="p-article-navigation-wrap">
            <div class="p-article-navigation">
                <div class="p-article-navigation__article -prev">
                    <a href="/article/craftsmanship/craftsmanship-01/">
                        <span>前の記事</span>
                        <strong>其の一</strong>
                    </a>
                </div>
                <div class="p-article-navigation__list">
                    <a href="/article/craftsmanship/">全話一覧</a>
                </div>
                <div class="p-article-navigation__article -next">
                    <a href="/article/craftsmanship/craftsmanship-03/">
                        <span>次の記事</span>
                        <strong>其の三</strong>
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
