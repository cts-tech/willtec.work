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
                        'name' => '其の五 作り出す技術 –日本の鉄-',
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
                <li>其の五 作り出す技術 –日本の鉄-</li>
            </ul>
        </div>

        <section class="c-section-box">
            <div class="c-section-box__content -w800">
                <h2 class="c-heading-image"><img src="/assets/img/article/craftsmanship/craftsmanship-05/h1_ohanashi-05.png" alt="其の五 作り出す技術"></h2>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-05/ohanashi-05-01.png" alt="金具に細工を施す職人">
                </div>

                <div class="c-normal-text">
                    <p>モノづくりは遠い遠い昔に始まった。歴史博物館などを訪れると古代人が創意工夫を凝らして、植物や石・土から作った道具などが見られる。そのうち材料にも工夫がなされ、より丈夫で耐久性が高い素材が使われるようになる。</p>
                    <p>弥生時代には日本にも金属とその加工技術がもたらされた。剣や装身具に使われたらしく、当時の遺跡からは鍛冶工房も発見されているという。</p>
                    <p>金属を加工・細工する「金工」や溶かした鉄を型に流して量産する「鋳金」などの技法があり、今日にも大切に受け継がれている。</p>
                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-05/ohanashi-05-02.png" alt="南部鉄器（急須）">
                </div>

                <div class="c-normal-text">
                    <p>有名な作品の一つが日本の伝統工芸品「南部製鉄」であろう。17世紀にはじまり、職人によって一つ一つ丁寧に手作りされている。見た目にも美しく今では西欧の茶屋にも並ぶ一級品である。</p>
                </div>

                <div class="c-image-box">
                    <img src="/assets/img/article/craftsmanship/craftsmanship-05/ohanashi-05-03.png" alt="鉄を熱し鍛錬する鍛冶職人">
                </div>

                <div class="c-normal-text">
                    <p>日本オリジナルの鉄が作られるようになったのは古墳時代後期のようだ。</p>
                    <p>「たたら」と呼ばれるふいごで炉に空気を送り込み、砂鉄などの鉄材料を熱して作る「たたら製鉄」がそれだ。日本独特の製鉄法で、1000年以上の歴史がある。</p>
                    <p>この鉄を使って工具用の鉄素材や刃物が作られた。鋼は熱々の鉄を叩いて伸ばして鍛え上げるが、中でも良質のものは日本刀などの高級刃物の原料となった。</p>
                    <p>鉄の歴史は奥深い。次回はまた違った製法の有名な刃物の話と、ちょっと目線をかえて仏像作りの話をしよう。</p>
                    <p class="c-gray-text">※画像はイメージです</p>
                </div>

            </div>
        </section>

        <nav class="p-article-navigation-wrap">
            <div class="p-article-navigation">
                <div class="p-article-navigation__article -prev">
                    <a href="/article/craftsmanship/craftsmanship-04/">
                        <span>前の記事</span>
                        <strong>其の四</strong>
                    </a>
                </div>
                <div class="p-article-navigation__list">
                    <a href="/article/craftsmanship/">全話一覧</a>
                </div>
                <div class="p-article-navigation__article -next">
                    <a href="/article/craftsmanship/craftsmanship-06/">
                        <span>次の記事</span>
                        <strong>其の六</strong>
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
