<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '福利厚生',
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
                        'name' => '福利厚生',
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
        <div class="c-page-header -about-benefit">
            <h1 class="c-page-header__heading">福利厚生</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/about/">ウイルタスについて</a></li>
                <li>福利厚生</li>
            </ul>
        </div>

        <div class="c-section-box">
            <div class="c-section-box__content">
                <div class="c-lead-text -sp-left">
                    <p>ウイルテックは従業員が安心して就業できるよう、福利厚生の充実に努めています。</p>
                </div>
            </div>
        </div>

        <section class="c-section-box -bg">
            <div class="c-section-box__content">

                <div class="c-image-text-set3 -image490 -photo-right">
                    <div class="c-image-text-set3__content">
                        <h2 class="c-heading-slash"><span>会員価格でお得に<br class="c-only -sp">トラベル・リゾート</span></h2>
                        <div class="c-normal-text">
                            <p>全国11か所のホテルと複数のゴルフ場を運営する法人会員制クラブと提携。利用しやすい会員料金で、トラベル・リゾートを満喫できます。<br>
                                当社グループの専用サイトから24時間予約ができますので、思い立った時にすぐにご利用いただけます。</p>
                        </div>
                    </div>
                    <div class="c-image-text-set3__image">
                        <img src="/assets/img/about/benefit/photo_01.png" alt="ゴルフ（リゾート）風景">
                    </div>
                </div>

            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">

                <div class="c-image-text-set3 -image490">
                    <div class="c-image-text-set3__content">
                        <h2 class="c-heading-slash"><span>生活がより便利でお得に<br class="c-only -sp">「ベネフィット・ステーション」</span></h2>
                        <div class="c-normal-text">
                            <p>当社グループでは、多様なニーズやライフスタイルに合わせ、地域格差なく幅広くご利用いただける福利厚生WEBサービス「ベネフィットステーション」を導入しています。<br>
                                会員制優待サービスの数はなんと140万件以上。旅行、グルメ、映画、ショッピング、育児、介護、スポーツなど、家族でご利用いただけるサービスが充実しています。</p>
                            <p class="c-small-text">※入社3か月経過後の翌月より利用可能。</p>
                        </div>
                    </div>
                    <div class="c-image-text-set3__image">
                        <img src="/assets/img/about/benefit/photo_02.png" alt="家族で映画鑑賞（映画館）">
                    </div>
                </div>

            </div>
        </section>

        <section class="c-section-box -bg">
            <div class="c-section-box__content">

                <div class="c-image-text-set3 -image490 -photo-right">
                    <div class="c-image-text-set3__content">
                        <h2 class="c-heading-slash"><span>心と体のケアを<br class="c-only -sp">いつでも電話相談</span></h2>
                        <div class="c-normal-text">
                            <p>心と身体の健康に関するご相談をはじめ日常の悩みなどを、無料で相談いただけます。対面カウンセリング（年5回、1回50分・予約制）と電話カウンセリングによる、メンタルヘルスサービス。医療相談、専門医相談、健康チェックサポート（人間ドック紹介・郵便検診・健診結果相談）などを専用ダイヤルにてご利用いただけるメディカル＆生活関連サポートサービス（24時間、365日対応）があります。</p>
                        </div>
                    </div>
                    <div class="c-image-text-set3__image">
                        <img src="/assets/img/about/benefit/photo_03.png" alt="電話相談に対応するオペレーター">
                    </div>
                </div>

            </div>
        </section>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-about',
            null,
            array(
                'category' => 'benefit'
            )
        ); ?>

        <?php get_template_part('templates/_include/_parts/_jobs-special-navigation'); ?>
    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
