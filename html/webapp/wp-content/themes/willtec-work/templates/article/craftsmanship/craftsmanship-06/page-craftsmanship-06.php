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
                        'name' => '其の六 分業の粋',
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
                <li>其の六 分業の粋</li>
            </ul>
        </div>

        <section class="c-section-box">
            <div class="c-section-box__content -w800">
                <h2 class="c-heading-image"><img src="/assets/img/article/craftsmanship/craftsmanship-06/h1_ohanashi-06.png" alt="其の六 分業の粋"></h2>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-06/ohanashi-06-01.png" alt="高品質な刃物でうなぎを捌く料理人と料理を待つ客">
                </div>

                <div class="c-normal-text">
                    <p>日本には今も昔も多くの職人さんがいる。1人ですべて作り上げることもあれば、工程ごとに分けて作ることもある。<br>
                        今回はその分業制のお話だ。</p>
                </div>

                <h3 class="c-heading-level5 -small">世界のシェフが認める「堺の刃物」</h3>
                <div class="c-normal-text">
                    <p>遥か昔、大阪の堺に巨大な古墳を作るという一大プロジェクトが立ち上がった。そこで使われる鋤や鍬を作るために全国から鍛冶職人が集結したそうだ。<br>
                        今では世界遺産に登録されている立派な古墳ができた。</p>
                    <p>それ以降も堺の鍛冶職人たちは、「たばこ切り包丁」や戦国時代の「火縄銃」など、時代に合わせて高品質な鉄製品を作り続けてきた。</p>
                    <p>さて、現在まで受け継がれる堺の打刃物といえば、世界のトップシェフにも愛用される「堺の包丁」だ。<br>
                        食材の繊維を壊さずスパッとキレイに切れると、たいそう喜ばれておるようだ。</p>
                    <p>工程は次の3つ。まずは「鍛造（たんぞう）」熱した鉄を叩きのばして鍛える。その次に「刃付け」研ぎの工程だ。最後に「柄付け」で仕上げる。</p>
                    <p>各職人がそれぞれの工程を極めることで生まれた逸品だ。</p>
                    <p>もう一つ、ちょっと意外な分業の例を見てみよう。</p>

                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-06/ohanashi-06-02.png" alt="2人の職人が「寄木造」で造る仏像">
                </div>

                <h3 class="c-heading-level5 -small">大量生産でも高品質。京の「寄木仏」</h3>
                <div class="c-normal-text">
                    <p>飛鳥時代から始まった仏像作りには銅製のものや1本の木で主要部分を作る「一木造」などがあった。</p>
                    <p>平安時代になり、繊細な美しい仏像を求める声が高まり、大量の注文が来るようになる。そこで編み出されていったのが「寄木造」。字の通り、頭部・胴・腕・足などを別々に作り、組み合わせる方法だ。</p>
                    <p>京の都には「定朝（じょうちょう）」という仏師が残した有名な阿弥陀如来坐像がある。また、寄木という特性を活かし、後世には巨大な金剛力士像も作られた。こちらは奈良の古都でお目にかかれるだろう。</p>
                    <p>さて、どのようにして複数の職人が1体の仏像を作ったかというと、ざっとこのような次第だ。</p>
                    <p>まず、大きな丸太で10分の1サイズのひな型を作る。これにはヒノキなどが使われたそうだ。そして、各部分の”比例寸法”から新しい木に印をつけて彫っていくのだ。これを「木取り」と呼ぶ。</p>
                    <p>崇高な像を仕上げるには表現の極意があるそうな。それは口伝にて師より伝えられる。また、古人の優れた作品に触れることでそこから多くのことを学んだという。現代にも通ずる伝承方法だろう。</p>
                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-06/ohanashi-06-03.png" alt="職人が精巧な技術で造った橋">
                </div>

                <div class="c-normal-text">
                    <p class="c-gray-text">※画像はイメージです</p>
                </div>

            </div>
        </section>

        <nav class="p-article-navigation-wrap">
            <div class="p-article-navigation">
                <div class="p-article-navigation__article -prev">
                    <a href="/article/craftsmanship/craftsmanship-05/">
                        <span>前の記事</span>
                        <strong>其の五</strong>
                    </a>
                </div>
                <div class="p-article-navigation__list">
                    <a href="/article/craftsmanship/">全話一覧</a>
                </div>
                <div class="p-article-navigation__article -next">
                    <a href="/article/craftsmanship/craftsmanship-07/">
                        <span>次の記事</span>
                        <strong>其の七</strong>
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
