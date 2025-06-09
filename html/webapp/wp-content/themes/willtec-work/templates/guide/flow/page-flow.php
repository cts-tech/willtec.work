<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '応募の流れ',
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
                        'name' => 'はじめての方へ',
                        'item' => home_url() . '/guide/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => '応募の流れ',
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
        <div class="c-page-header -guide-flow">
            <h1 class="c-page-header__heading">応募の流れ</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/guide/">はじめての方へ</a></li>
                <li>応募の流れ</li>
            </ul>
        </div>

        <div class="c-lead-text -top-lead -sp-left">
            <p>お仕事の応募から面接、採用までの一般的な流れをご案内いたします。<br>
                <span class="c-small-text">※お仕事内容により一部異なる場合があります。</span></p>
        </div>

        <div class="c-page-navigation">
            <a href="#flow1" class="c-page-navigation__link js-anchor-scroll">求人応募の流れ</a>
            <a href="#flow2" class="c-page-navigation__link js-anchor-scroll">エントリーの流れ</a>
        </div>

        <section class="c-section-box" id="flow1">
            <div class="c-section-box__content">
                <h2 class="c-heading-level3 -center">求人応募の流れ</h2>

                <div class="p-oubo-flow-wrap -three-column">
                    <section class="p-oubo-flow -gray">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>01</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">仕事を探す</h3>
                            <p class="p-oubo-flow__content-text"><a href="/jobs/search/" class="c-text-link">「求人検索」</a>から仕事を検索</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow -gray">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>02</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">応募</h3>
                            <p class="p-oubo-flow__content-text">Web応募フォームまたは電話から応募</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow -gray">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>03</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">面接日の予約</h3>
                            <p class="p-oubo-flow__content-text">面接日程調整のため、0120-596-788からお電話またはメールで連絡いたします※1</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow -gray">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>04</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">面接</h3>
                            <p class="p-oubo-flow__content-text">Web面接<br>
                                ※来社・電話面接もOK！</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow -gray">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>05</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">就業</h3>
                            <p class="p-oubo-flow__content-text">職場見学・就業前の入社案内の後、就業※2※3</p>
                        </div>
                    </section>
                </div>

                <ol class="c-attention-list -number">
                    <li>※1 面接担当者の携帯電話からお電話することも御座います</li>
                    <li>※2 機密保持の関係上、職場見学を一部実施していない職場もあります</li>
                    <li>※3 就業時期について相談可能ですので面接時にご相談ください</li>
                </ol>

                <div class="c-btn-wrap -two-btns">
                    <a href="/jobs/search/" class="c-basic-btn -arrow-r -w480">お仕事を探す</a>
                    <a href="/feature/" class="c-basic-btn -arrow-r -w480">お仕事の探し方特集</a>
                </div>
            </div>
        </section>

        <section class="c-section-box -bg" id="flow2">
            <h2 class="c-heading-level3 -center">エントリーの流れ</h2>
            <div class="c-section-box__content">

                <div class="p-oubo-flow-wrap">
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>01</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">紹介依頼のお申込み</h3>
                            <p class="p-oubo-flow__content-text"><a href="/jobs/referral/" class="c-text-link">「エントリーフォーム」</a>に希望の職種やエリアを入力して送信</p>
                            </p>
                        </div>
                    </section>
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>02</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">電話でのヒアリング</h3>
                            <p class="p-oubo-flow__content-text">担当者より連絡いたします。</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>03</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">面接</h3>
                            <p class="p-oubo-flow__content-text">Web面接<br>
                                ※来社・電話面接もOK！</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>04</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">就業</h3>
                            <p class="p-oubo-flow__content-text">職場見学・就業前の入社案内の後、就業※1※2</p>
                        </div>
                    </section>
                </div>

                <ol class="c-attention-list -number">
                    <li>※1 機密保持の関係上、職場見学を一部実施していない職場もあります</li>
                    <li>※2 就業時期について相談可能ですので面接時にご相談ください</li>
                </ol>

                <div class="c-btn-wrap">
                    <a href="/jobs/referral/" class="c-basic-btn -arrow-r -w480">エントリーフォーム</a>
                </div>
            </div>
        </section>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-guide',
            null,
            array(
                'category' => 'flow',
            ),
        ); ?>

        <?php get_template_part('templates/_include/_parts/_contact-navigation'); ?>

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
