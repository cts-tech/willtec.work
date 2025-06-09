<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'ウイルテックで働くメリット',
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
                        'name' => 'ウイルタスについて',
                        'item' => home_url() . '/about/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => 'ウイルテックで働くメリット',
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
        <div class="c-page-header -about-company">
            <h1 class="c-page-header__heading">ウイルテックで働くメリット</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/about/">ウイルタスについて</a></li>
                <li>ウイルテックで働くメリット</li>
            </ul>
        </div>

        <div class="c-lead-text -top-lead -sp-left">
            <p>ウイルテックでは、たくさんの職場から安心して働けるように、さまざまな教育の制度と体制が整っております。</p>
        </div>

        <section class="c-section-box -bg">
            <div class="c-section-box__content">

                <h2 class="c-heading-blue -middle -center">
        <span class="c-merit-number">
          <span class="c-merit-number__merit">MERIT</span>
          <span class="c-merit-number__number">01</span>
        </span>
                    たくさんの職場から選べる
                </h2>

                <div class="c-image-text-set3 -image490 -photo-right">
                    <div class="c-image-text-set3__content">

                        <section class="c-section-box3">
                            <h3 class="c-heading-slash"><span>あなたに<br class="c-only -sp"><span class="c-marker-blue">最適な仕事</span>が選べる</span>
                            </h3>
                            <div class="c-normal-text">
                                <p>
                                    ウイルテックには全国にたくさんの仕事があります。仕事内容、給与、勤務時間、通勤距離など、あなたが優先したいものに応じた職場選びが可能です。</p>
                            </div>
                        </section>
                        <section class="c-section-box3">
                            <h3 class="c-heading-slash"><span>転職せずに<br class="c-only -sp"><span class="c-marker-blue">違う職種にチャレンジできる</span></span>
                            </h3>
                            <div class="c-normal-text">
                                <p>設計・開発・ロボット推進、組立・機械操作・検品、工程やシフト・生産状況管理、営業・品質保証といった総合職などさまざまな職種があるウイルテック。<br>
                                    新たな仕事で人財を募集する際、まずは自社内で希望者を募り、グループ会社への転籍も含めたジョブチェンジの機会を設けています。
                                </p>
                            </div>
                        </section>

                    </div>
                    <div class="c-image-text-set3__image">
                        <img src="/assets/img/about/merit/photo_01.png" alt="事務、コールセンター、機械設計、サービスエンジニア、製造組立、検査など、たくさんのお仕事（イメージ）">
                    </div>
                </div>

            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">

                <h2 class="c-heading-blue -middle -center">
          <span class="c-merit-number">
            <span class="c-merit-number__merit">MERIT</span>
            <span class="c-merit-number__number">02</span>
          </span>
                    スキルUP、キャリアUP制度あり
                </h2>

                <div class="c-image-text-set3 -image490">
                    <div class="c-image-text-set3__content">

                        <section class="c-section-box3">
                            <h3 class="c-heading-slash"><span><span class="c-marker-blue">教育支援がある</span></span></h3>
                            <div class="c-normal-text">
                                <p>基礎的な研修に始まり、管理者を目指すためのQC検定や法務検定、管理者研修などさまざまな教育の制度と体制が整っております。<br>
                                    働きながら必要な知識や技術を学ぶことでジョブチェンジを目指すことが可能です。</p>
                            </div>
                        </section>
                        <section class="c-section-box3">
                            <h3 class="c-heading-slash"><span><span class="c-marker-blue">プロ</span>による<br
                                            class="c-only -sp"><span
                                            class="c-marker-blue">キャリアコンサルティングの実施</span></span></h3>
                            <div class="c-normal-text">
                                <p>
                                    ウイルテックには国家資格であるキャリアコンサルタントの資格を持つ従業員が所属している専門部署があります。どんな方向に進みたいのか、何があっているのかなどキャリアについて相談することができます。人生を左右する相談だからこそプロによるキャリアコンサルティングが必要だと考えています。</p>
                            </div>
                        </section>

                    </div>
                    <div class="c-image-text-set3__image">
                        <img src="/assets/img/about/merit/photo_02.png" alt="スキルアップやキャリアアップについて相談中">
                    </div>
                </div>

            </div>
        </section>

        <section class="c-section-box -bg">
            <div class="c-section-box__content">

                <h2 class="c-heading-blue -middle -center">
          <span class="c-merit-number">
            <span class="c-merit-number__merit">MERIT</span>
            <span class="c-merit-number__number">03</span>
          </span>
                    安心して働くことができます
                </h2>

                <div class="c-image-text-set3 -image490 -photo-right">
                    <div class="c-image-text-set3__content">

                        <section class="c-section-box3">
                            <h3 class="c-heading-slash"><span>安定して働き続けられるように<br class="c-only -sp">経営している</span>
                            </h3>
                            <div class="c-normal-text">
                                <p>ウイルテックはさまざまな分野に対しサービスを提供することでリスクを分散しています。</p>
                            </div>
                        </section>
                        <section class="c-section-box3">
                            <h3 class="c-heading-slash"><span>あなたの安全と健康を<br class="c-only -sp"><span
                                            class="c-marker-blue">真剣に</span>考えている</span></h3>
                            <div class="c-normal-text">
                                <p>最低限の安全教育は受講は全正社員必須とし、「職場には危険が潜んでいる」という認識を忘れないための取り組みを日々行うなど、社員の安全を真剣に考えております。<br>
                                    また、年に1度の健康診断以外にも各職場特有の健康面への影響が懸念される場合、別途個別の健康診断を実施するなど、長年にわたり健康で働き続けられる環境を整備しております。
                                </p>
                            </div>
                        </section>

                    </div>
                    <div class="c-image-text-set3__image">
                        <img src="/assets/img/about/merit/photo_03.png" alt="工場内で働く様子">
                    </div>
                </div>

            </div>
        </section>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-about',
            null,
            array(
                'category' => 'merit'
            )
        ); ?>

        <?php get_template_part('templates/_include/_parts/_jobs-special-navigation'); ?>

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
