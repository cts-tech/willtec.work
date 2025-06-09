<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '会社概要',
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
                        'name' => '会社概要',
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
        <div class="c-page-header -about-merit">
            <h1 class="c-page-header__heading">会社概要</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/about/">ウイルタスについて</a></li>
                <li>会社概要</li>
            </ul>
        </div>

        <section class="c-section-box">
            <h2 class="c-heading-brackets">お客様と従業員の、<br>今とこれからを考え続ける会社。</h2>
            <div class="c-section-box__content">
                <div class="c-lead-text -sp-left">
                    <p>ウイルテックはお客様の製品において設計開発から製造、修理・メンテナンスをサポートする“モノづくり”のトータルサービス会社です。</p>
                    <p>設立以来、品質保証、品質管理、設備製造、安全教育、従業員教育を自社で行い、製品（パーツ）をお客様に納品する「製造請負サービス」にこだわってきました。それは単にお客様へ人材を提供する会社ではなく、自ら課題を見つけ解決し向上し続ける“モノづくり”会社としての誇りがあるためです。</p>
                    <p>ウイルテックの成長は、従業員１人ひとりが蓄積する知識や経験と考えており、ウイルテックにとって従業員は「人財」として大変貴重な存在となっています。だからこそ、ウイルテックは従業員が成長し、長く働ける環境づくりが重要だと考え、改善を続けています。</p>
                </div>
            </div>
        </section>

        <div class="c-page-navigation">
            <a href="#merit1" class="c-page-navigation__link js-anchor-scroll">ウイルテックの社風</a>
            <a href="#merit2" class="c-page-navigation__link js-anchor-scroll">会社概要</a>
        </div>

        <section class="c-section-box" id="merit1">
            <h2 class="c-heading-level3 -center">ウイルテックの社風</h2>
            <div class="c-section-box__content">

                <div class="c-image-text-set3 -image706 -photo-right">
                    <div class="c-image-text-set3__content">
                        <div class="p-message-card">
                            <div class="p-message-card__text">
                                <p>私たちは「人との出会い」を<br class="c-only -sp">大切にし、<br class="c-only -pc">共に過ごす時間の中で、<br class="c-only -sp">共に学び、共に成長しながら<br>豊かな社会の創造に邁進し、<br>「笑顔が溢れる社会づくり」に<br class="c-only -sp">貢献する。</p>
                            </div>
                            <div class="p-message-card__sign">
                                <span>代表取締役社長執行役員</span>
                                <img src="/assets/img/about/company/sign_2x.png" alt="宮城 力">
                            </div>
                        </div>
                        <div class="c-normal-text">
                            <p>現社長の宮城がもともと製造現場の契約社員であったこともあり、当社は社員への利益還元やキャリア形成に対して積極的に取り組み、日々改善に努めております。リーマンショックやコロナ禍においても、全国的に仕事が減っていくなか、社員を守るために「リストラゼロ」を宣言し、実現しました。</p>
                        </div>
                    </div>
                    <div class="c-image-text-set3__image">
                        <img src="/assets/img/about/company/photo_01.png" alt="宮城代表取締役社長執行役員の写真">
                        <p class="c-small-text">左：宮城代表取締役社長執行役員（キャリア開発センターにて）</p>
                    </div>
                </div>

            </div>
        </section>

        <section class="c-section-box -bg" id="merit2">
            <div class="c-section-box__content">
                <h2 class="c-heading-level3 -center">会社概要</h2>
                <table class="c-basic-table">
                    <tr>
                        <th>商号</th>
                        <td>株式会社ウイルテック</td>
                    </tr>
                    <tr>
                        <th>本店</th>
                        <td>大阪府大阪市淀川区東三国4丁目3番1号</td>
                    </tr>
                    <tr>
                        <th>設立</th>
                        <td>1992年（平成4年）4月</td>
                    </tr>
                    <tr>
                        <th>代表者</th>
                        <td>代表取締役社長執行役員 宮城 力</td>
                    </tr>
                    <tr>
                        <th>資本金</th>
                        <td>155,750,000円</td>
                    </tr>
                    <tr>
                        <th>事業内容</th>
                        <td>製造請負事業/製造派遣事業/製造装置受託事業/機電系技術者派遣事業/修理サービス事業/海外事業<br>
                            有料職業紹介事業許可番号27-ユ-180017<br>
                            労働者派遣事業許可番号(派)27-180027</td>
                    </tr>
                    <tr>
                        <th>従業員数</th>
                        <td>グループ連結：5,876名（2024年3月）<br>
                            ウイルテック単体：4,014名（2024年3月）</td>
                    </tr>
                    <tr>
                        <th>売上高</th>
                        <td>グループ連結：356億円（2024年3月期）<br>
                            ウイルテック単体：187億円（2024年3月期）</td>
                    </tr>
                </table>
            </div>
        </section>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-about',
            null,
            array(
                'category' => 'company'
            )
        ); ?>

        <?php get_template_part('templates/_include/_parts/_jobs-special-navigation'); ?>
    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
