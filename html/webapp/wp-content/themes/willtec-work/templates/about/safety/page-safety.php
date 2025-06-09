<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '安全第一',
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
                        'name' => '安全第一',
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
        <div class="c-page-header -about-safety">
            <h1 class="c-page-header__heading">安全第一</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/about/">ウイルタスについて</a></li>
                <li>安全第一</li>
            </ul>
        </div>

        <section class="c-section-box -pd-bottom-none">
            <h2 class="c-heading-level3 -center -content">ウイルテックの<br class="c-only -sp">安全への取り組み</h2>

            <div class="c-lead-text -top-lead -sp-left">
                <p>ウイルテックでは万一の災害時に慌てず、適切な行動や判断ができるように、各拠点の実状況に応じた避難訓練を実施しています。<br>
                    また、拠点から一番近い避難場所の地図を共有したり、年4回発行の「社内報」に『防災NOTE』を掲載するなど、<br>
                    従業員に適切な防災情報を定期的に届けています。</p>
            </div>

            <section class="c-section-box -bg">
                <div class="c-section-box__content">
                    <h3 class="c-heading-level4 -center">避難訓練は年に1、2回実施</h3>

                    <ul class="c-columns -three">
                        <li>
                            <div class="c-image-text-set2">
                                <div class="c-image-text-set2__image">
                                    <img src="/assets/img/about/safety/photo_01.png" alt="避難訓練で使用するヘルメット">
                                </div>
                                <section class="c-image-text-set2__content">
                                    <h4 class="c-heading-level5 -small -center">頭部を守るためにヘルメットを装着</h4>
                                    <p>飛来物や落下物による負傷を軽減するヘルメットは台風や地震、火災などあらゆる災害時に役立ちます。<br>
                                        頭に乗せるだけだとグラグラするので、あごの下にベルトでしっかりと固定します。</p>
                                </section>
                            </div>
                        </li>
                        <li>
                            <div class="c-image-text-set2">
                                <div class="c-image-text-set2__image">
                                    <img src="/assets/img/about/safety/photo_02.png" alt="マスクやハンカチで鼻や口を覆う">
                                </div>
                                <section class="c-image-text-set2__content">
                                    <h4 class="c-heading-level5 -small -center">マスク・ハンカチも重要アイテム</h4>
                                    <p>煙や粉塵を吸い込まないようにマスクを装着します。マスクが手元にない時はハンカチなどでも代用できます。</p>
                                </section>
                            </div>
                        </li>
                        <li>
                            <div class="c-image-text-set2">
                                <div class="c-image-text-set2__image">
                                    <img src="/assets/img/about/safety/photo_03.png" alt="避難訓練の一環でオフィスの非常階段を昇り降りする様子、および避難訓練の説明を聞く様子">
                                </div>
                                <section class="c-image-text-set2__content">
                                    <h4 class="c-heading-level5 -small -center">オフィスでの避難訓練の様子</h4>
                                    <p>訓練後は「安全衛生委員」から避難訓練の大切さや災害時の対応を学びます。</p>
                                </section>
                            </div>
                        </li>
                    </ul>

                </div>
            </section>

            <section class="c-section-box">
                <div class="c-section-box__content">
                    <h3 class="c-heading-level4 -center">安全への心がけ</h3>

                    <div class="c-image-box">
                        <img src="/assets/img/about/safety/safety_image1.png" alt="「安全を祈る言葉」 わたしたちは、健康で、災害が起こらない職場の確保のため 一、定められたルールを正しく守る。一、わからない事は、わかるまで聞く。一、聞かれた事は、わかるまで教える。一、不安全行動を指摘しあえる環境を創る。一、仲間、家族を想い危険の芽を摘む。ウイルテック『安全を祈る言葉』より。職場だけでなく、日々の生活でも「安全」に暮らすための心がけを。">
                    </div>

                    <div class="c-image-box">
                        <img src="/assets/img/about/safety/safety_image2.png" alt="今日も一日【ご安全に】">
                    </div>

                </div>
            </section>
        </section>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-about',
            null,
            array(
                'category' => 'safety'
            )
        ); ?>

        <?php get_template_part('templates/_include/_parts/_jobs-special-navigation'); ?>
    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
