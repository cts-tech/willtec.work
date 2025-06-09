<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'WILLTAS（ウイルタス）について',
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
                    ),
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
        <div class="c-page-header -about">
            <h1 class="c-page-header__heading">WILLTAS（ウイルタス）について</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li>ウイルタスについて</li>
            </ul>
        </div>

        <div class="c-lead-text -top-lead -sp-left">
            <p>「WILL+（ウイルタス）」は株式会社ウイルテックが運営する公式求人サイトです。</p>
        </div>

        <section class="c-section-box -bg">
            <div class="c-section-box__content">

                <div class="c-image-text-set3 -image706 -center">
                    <div class="c-image-text-set3__content">
                        <h2 class="c-heading-blue -middle">人との出会いを大切にする。</h2>
<p>ウイルテックでは、随時200件以上の求人情報を展開していますが、ご紹介できるお仕事のなんと9割以上が未経験OK・学歴不問です。<br>
「製造にチャレンジしたことがない」「派遣や請負の業界で仕事すること自体初めて」なんて方にもおすすめです。<br>
未経験でも安心して働き始めていただけるように、研修制度やフォロー体制もバッチリ整えてお待ちしております。<br>
ウイルテックでは、ものづくりのスキルを身に付けて、これからの世の中を生き抜くための武器を身に付けることが可能です。
</p>
                    </div>
                    <div class="c-image-text-set3__image">
                        <img src="/assets/img/about/top/photo_01.png" alt="オフィスのテーブルで和やかに打ち合わせをする様子">
                    </div>
                </div>

            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">

                <div class="c-image-text-set3 -image706 -center -photo-right">
                    <div class="c-image-text-set3__content">
                        <h2 class="c-heading-blue -middle">共に学び、共に成長する。</h2>
<p>優良派遣事業者に認定されているウイルテック。<br>
対顧客サービスの充実だけでなく、社員一人ひとりに寄り添った人財サポートの両立を実現してきた当社は、
2015年に優良派遣事業者認定制度において優良派遣事業者に認定されています。<br><br>
こちらは、法令遵守・派遣社員のキャリア形成支援・より良い労働環境の確保・派遣先でのトラブル予防などの項目において、一定基準を満たした事業者であることを国家から認定されている証であり、胸を張って当社をオススメできる理由でもあります。<br><br>
当社のサービスの要は「人」です。従業員の皆様に安心納得してお仕事に取り組んでいただける環境づくりが非常に大切だと考えています。<br><br>
万が一、派遣や請負、ものづくり業界にチャレンジしてみようとお考えであれば、ウイルテックが全力でサポートします。
</p>
                    </div>
                    <div class="c-image-text-set3__image">
                        <img src="/assets/img/about/top/photo_03.png" alt="２人のスタッフが倉庫内の物品を管理・巡回">
                    </div>
                </div>

            </div>
        </section>

        <section class="c-section-box -bg">
            <h2 class="c-heading-level3 -center">ウイルテックについて</h2>
            <div class="c-section-box__content">
                <div class="c-lead-text">
                    <p>ウイルテックは「モノづくり」のトータルサービスの会社です。<br>
                        機械・ソフトの設計開発、工場での製造・検査、製品の修理やメンテナンスまで「モノづくり」に関わる一連の流れをサポートしています。</p>
                </div>
                <ul class="c-columns -two">
                    <li>
                        <a href="/about/merit/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                ウイルテックで働くメリット
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_company_2x.jpg" alt="ウイルテック従業員が求人応募者にウイルテックで働くメリットを説明">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    ウイルテックで働くメリット
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    ウイルテックで働くメリットについて紹介しています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/about/benefit/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                福利厚生
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_benefit_2x.jpg" alt="仲間と豪華な食事付き旅行・リゾートを満喫">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    福利厚生
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    従業員が安心して就業できる福利厚生を紹介しています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/about/housing/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                社宅・寮
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_housing_2x.jpg" alt="社宅・寮の建物外観">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    社宅・寮
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    仕事も住まいも一緒に見つかるウイルテックのサービスと流れを紹介しています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/about/safety/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                安全第一
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_safety_2x.jpg" alt="ヘルメットを被り「安全第一」">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    安全第一
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    万一の災害時に備え、安全第一の考えと取り組みについて紹介しています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/about/employee/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                請負と派遣の違い
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_employee_2x.jpg" alt="ウイルテック従業員が企業の担当者と打ち合わせ">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    請負と派遣の違い
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    お仕事の雇用関係、請負と派遣の違いを説明しています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/about/company/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                会社概要
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_merit_2x.png" alt="WILLTEC">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    会社概要
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    ウイルテックの社風や会社概要を紹介しています。
                                </div>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </section>

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
