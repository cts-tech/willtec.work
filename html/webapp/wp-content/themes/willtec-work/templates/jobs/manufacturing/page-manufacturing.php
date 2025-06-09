<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '製造、工場、軽作業',
);

$back_url = '/jobs/search/result/manufacturing';

// 製造系_職種
$parent_term = get_term_by('slug', 'manufacturing', 'tax_job_occupation');
$occupation_terms = get_terms(array(
    'taxonomy' => 'tax_job_occupation',
    'hide_empty' => false,
    'parent' => $parent_term->term_id,
));

// 製造系_新着おすすめの求人（直近6件）
$query = new WP_Query(array(
    'post_type' => 'cpt_job',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_job_occupation',
            'field' => 'slug',
            'terms' => 'manufacturing'
        ),
        array(
            'taxonomy' => 'tax_job_recommend',
            'field' => 'slug',
            'terms' => 'recommended',
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$job_new_recommendation_posts = $query->get_posts();

// 製造系_特集（直近6件）
$query = new WP_Query(array(
    'post_type' => 'cpt_feature',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_feature_occupation',
            'field' => 'slug',
            'terms' => 'manufacturing'
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$feature_manufacturing_posts = $query->get_posts();

// 機械、電気電子系エンジニア_コラム（直近6件）
$query = new WP_Query(array(
    'post_type' => 'cpt_media',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_media_occupation',
            'field' => 'slug',
            'terms' => 'manufacturing'
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$media_manufacturing_posts = $query->get_posts();

// 機械、電気電子系エンジニア_求人（直近10件）
$query = new WP_Query(array(
    'post_type' => 'cpt_job',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_job_occupation',
            'field' => 'slug',
            'terms' => 'manufacturing'
        )
    ),
    'posts_per_page' => 10,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$job_manufacturing_posts = $query->get_posts();

$recently_viewed = array();
if (isset($_COOKIE['recently_viewed'])) {
    $recently_viewed = unserialize(base64_decode($_COOKIE['recently_viewed']));
}

$query = new WP_Query(array(
    'post_type' => 'cpt_job',
    'post_status' => 'publish',
    'post_name__in' => $recently_viewed,
    'posts_per_page' => 3,
));
$job_recently_viewed_posts = $query->get_posts();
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
                        'name' => 'お仕事を探す',
                        'item' => home_url() . '/jobs/search/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => '製造・工場・軽作業',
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
        <div class="c-page-header -jobs-manufacturing">
            <h1 class="c-page-header__heading">製造・工場・軽作業</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/jobs/search/">お仕事を探す</a></li>
                <li>製造・工場・軽作業</li>
            </ul>
        </div>

        <div class="l-content-column">
            <div class="l-content-column__side">
                <?php
                get_template_part(
                    'templates/_include/_side-job-search',
                    null,
                    array(
                        'category' => '-manufacturing',
                        'occupation_slugs' => array('manufacturing'),
                    ),
                );
                ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">

                <div class="p-illust-modal-area -manufacturing js-illust-modal-area">
                    <ul class="p-illust-modal-area__link">
                    <li><button type="button" data-modal-trigger="box1" class="man-link1"><span class="u-text-hidden">組立（工具を使わず手で組立）</span></button></li>
                    <li><button type="button" data-modal-trigger="box2" class="man-link2"><span class="u-text-hidden">組立（電動ドライバーを使う組立）</span></button></li>
                    <li><button type="button" data-modal-trigger="box3" class="man-link3"><span class="u-text-hidden">検査（目視または顕微鏡）</span></button></li>
                    <li><button type="button" data-modal-trigger="box4" class="man-link4"><span class="u-text-hidden">梱包（段ボールに入れる）</span></button></li>
                    <li><button type="button" data-modal-trigger="box5" class="man-link5"><span class="u-text-hidden">工場内運搬（台車を使って次の工程へ運搬）</span></button></li>
                    <li><button type="button" data-modal-trigger="box6" class="man-link6"><span class="u-text-hidden">溶接（機械で出来ない箇所の溶接）</span></button></li>
                    <li><button type="button" data-modal-trigger="box7" class="man-link7"><span class="u-text-hidden">クレーン・玉掛け</span></button></li>
                    <li><button type="button" data-modal-trigger="box8" class="man-link8"><span class="u-text-hidden">検品</span></button></li>
                    <li><button type="button" data-modal-trigger="box9" class="man-link9"><span class="u-text-hidden">機械オペレーター</span></button></li>
                    </ul>

                    <div id="box1" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/manufacturing/modal-image-assemble1.jpg" alt="組立（工具を使わず手で組立）"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">組立（工具を使わず手で組立）</p>
                            <p class="p-illust-modal-box__content-text">バラバラの部品を手で合わせ、一つの製品にまとめ完成させる作業のこと。流れてきた製品に対し、それぞれの持ち場で決まった箇所の部品のみドッキングするライン作業の場合もあれば、最初から最後まで一人で作り上げることもある。いずれも特別な道具や技術は不要なことが多い。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/manufacturing02/" class="c-basic-btn -arrow-r"><span>組立のお仕事一覧</span></a>
                            </div>
                            </div>
                        </div>
                        <ul class="p-illust-modal-box__pagination">
                            <li class="p-illust-modal-box__pagination-preview"><button type="button" class="p-illust-modal-box__pagination-preview-btn js-illust-modal_prev-btn"><span class="u-text-hidden">前へ</span></button></li>
                            <li class="p-illust-modal-box__pagination-next"><button type="button" class="p-illust-modal-box__pagination-next-btn js-illust-modal_next-btn"><span class="u-text-hidden">次へ</span></button></li>
                        </ul>
                        <button type="button" class="p-illust-modal-box__close" aria-label="閉じる">閉じる</button>
                        </div>
                    </div>
                    </div>

                    <div id="box2" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/manufacturing/modal-image-assemble2.jpg" alt="組立（電動ドライバーを使う組立）"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">組立（電動ドライバーを使う組立）</p>
                            <p class="p-illust-modal-box__content-text">バラバラの部品同士をネジでつなぎ合わせ一つの製品として完成させる作業のこと。ドッキング済みの製品に対し電動ドライバーでネジを打ち込むことが多い。電動ドライバーは、数日～1ヶ月程度レクチャーを受ければ初心者の方でも比較的扱い易い道具である。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/manufacturing02/" class="c-basic-btn -arrow-r"><span>組立のお仕事一覧</span></a>
                            </div>
                            </div>
                        </div>
                        <ul class="p-illust-modal-box__pagination">
                            <li class="p-illust-modal-box__pagination-preview"><button type="button" class="p-illust-modal-box__pagination-preview-btn js-illust-modal_prev-btn"><span class="u-text-hidden">前へ</span></button></li>
                            <li class="p-illust-modal-box__pagination-next"><button type="button" class="p-illust-modal-box__pagination-next-btn js-illust-modal_next-btn"><span class="u-text-hidden">次へ</span></button></li>
                        </ul>
                        <button type="button" class="p-illust-modal-box__close" aria-label="閉じる">閉じる</button>
                        </div>
                    </div>
                    </div>

                    <div id="box3" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/manufacturing/modal-image-test.jpg" alt="検査（目視または顕微鏡）"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">検査（目視または顕微鏡）</p>
                            <p class="p-illust-modal-box__content-text">完成した製品、もしくは加工途中の段階で不良（汚れ、キズ）や不備（部品不足、異常箇所）がないか確認する作業。目視検査と呼ばれ、直接目で製品を見て判定を行う方法と、顕微鏡を用いて確認したい箇所を拡大し細かく判定する顕微鏡検査など、確認箇所や精度によって様々な方法がある。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/manufacturing03/" class="c-basic-btn -arrow-r"><span>検査のお仕事一覧</span></a>
                            </div>
                            </div>
                        </div>
                        <ul class="p-illust-modal-box__pagination">
                            <li class="p-illust-modal-box__pagination-preview"><button type="button" class="p-illust-modal-box__pagination-preview-btn js-illust-modal_prev-btn"><span class="u-text-hidden">前へ</span></button></li>
                            <li class="p-illust-modal-box__pagination-next"><button type="button" class="p-illust-modal-box__pagination-next-btn js-illust-modal_next-btn"><span class="u-text-hidden">次へ</span></button></li>
                        </ul>
                        <button type="button" class="p-illust-modal-box__close" aria-label="閉じる">閉じる</button>
                        </div>
                    </div>
                    </div>

                    <div id="box4" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/manufacturing/modal-image-packing.jpg" alt="梱包（段ボールに入れる）"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">梱包（段ボールに入れる）</p>
                            <p class="p-illust-modal-box__content-text">工場で作り上げられた完成品を出荷するために、段ボールにしまう作業のこと。運送中の故障を防ぐため、緩衝材を一緒に入れたり、紙や発泡スチロールに包んだりして対策することもある。また、同じ製品でも納品先によって梱包方法が異なる場合もあり、指示書に従い作業を進める必要がある。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/manufacturing10/" class="c-basic-btn -arrow-r"><span>梱包のお仕事一覧</span></a>
                            </div>
                            </div>
                        </div>
                        <ul class="p-illust-modal-box__pagination">
                            <li class="p-illust-modal-box__pagination-preview"><button type="button" class="p-illust-modal-box__pagination-preview-btn js-illust-modal_prev-btn"><span class="u-text-hidden">前へ</span></button></li>
                            <li class="p-illust-modal-box__pagination-next"><button type="button" class="p-illust-modal-box__pagination-next-btn js-illust-modal_next-btn"><span class="u-text-hidden"><span class="u-text-hidden">次へ</span></span></button></li>
                        </ul>
                        <button type="button" class="p-illust-modal-box__close" aria-label="閉じる">閉じる</button>
                        </div>
                    </div>
                    </div>

                    <div id="box5" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/manufacturing/modal-image-transportation.jpg" alt="工場内運搬（台車を使って次の工程へ運搬）"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">工場内運搬（台車を使って次の工程へ運搬）</p>
                            <p class="p-illust-modal-box__content-text">工場の中は、作業内容ごとにエリアが別れていることが多く、次の工程に製品を移動させるために台車を使うことがある。台車を使うことで、複数製品を同時に運搬することができる。また、重さがある製品を運ぶ際の身体的負担を減らすのに有用である。工場内の交通ルールを守り台車を操作する必要がある。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/manufacturing04/" class="c-basic-btn -arrow-r"><span>工場内運搬のお仕事一覧</span></a>
                            </div>
                            </div>
                        </div>
                        <ul class="p-illust-modal-box__pagination">
                            <li class="p-illust-modal-box__pagination-preview"><button type="button" class="p-illust-modal-box__pagination-preview-btn js-illust-modal_prev-btn"><span class="u-text-hidden">前へ</span></button></li>
                            <li class="p-illust-modal-box__pagination-next"><button type="button" class="p-illust-modal-box__pagination-next-btn js-illust-modal_next-btn"><span class="u-text-hidden">次へ</span></button></li>
                        </ul>
                        <button type="button" class="p-illust-modal-box__close" aria-label="閉じる">閉じる</button>
                        </div>
                    </div>
                    </div>

                    <div id="box6" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/manufacturing/modal-image-welding.jpg" alt="溶接（機械で出来ない箇所の溶接）"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">溶接（機械で出来ない箇所の溶接）</p>
                            <p class="p-illust-modal-box__content-text">熱を加えて金属同士をくっつける加工のこと。様々な種類があり、それぞれアーク溶接作業者、ガス溶接技能者、ボイラー溶接士などの資格が必要である。機械溶接でない領域では、アーク溶接（空気中の放電現象を利用する手法）などが主流である。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/manufacturing05/" class="c-basic-btn -arrow-r"><span>溶接のお仕事一覧</span></a>
                            </div>
                            </div>
                        </div>
                        <ul class="p-illust-modal-box__pagination">
                            <li class="p-illust-modal-box__pagination-preview"><button type="button" class="p-illust-modal-box__pagination-preview-btn js-illust-modal_prev-btn"><span class="u-text-hidden">前へ</span></button></li>
                            <li class="p-illust-modal-box__pagination-next"><button type="button" class="p-illust-modal-box__pagination-next-btn js-illust-modal_next-btn"><span class="u-text-hidden">次へ</span></button></li>
                        </ul>
                        <button type="button" class="p-illust-modal-box__close" aria-label="閉じる">閉じる</button>
                        </div>
                    </div>
                    </div>

                    <div id="box7" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/manufacturing/modal-image-crane.jpg" alt="クレーン・玉掛け"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">クレーン・玉掛け</p>
                            <p class="p-illust-modal-box__content-text">クレーンは荷を持ち上げる装置を指す。また、玉掛けはそのクレーンの先端に荷を掛けたり降ろす作業のことをいう。重量物を取り扱う装置であるため、荷が落下し大事故に繋がるケースもある。人命に関わる事故発生を防ぐために、両操縦者共に、十分な知識と資格を所持していることや作業中のコミュニケーションが重要。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/equipment05/" class="c-basic-btn -arrow-r"><span>クレーン・玉掛け<br>お仕事一覧</span></a>
                            </div>

                            </div>
                        </div>
                        <ul class="p-illust-modal-box__pagination">
                            <li class="p-illust-modal-box__pagination-preview"><button type="button" class="p-illust-modal-box__pagination-preview-btn js-illust-modal_prev-btn"><span class="u-text-hidden">前へ</span></button></li>
                            <li class="p-illust-modal-box__pagination-next"><button type="button" class="p-illust-modal-box__pagination-next-btn js-illust-modal_next-btn"><span class="u-text-hidden">次へ</span></button></li>
                        </ul>
                        <button type="button" class="p-illust-modal-box__close" aria-label="閉じる">閉じる</button>
                        </div>
                    </div>
                    </div>

                    <div id="box8" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/manufacturing/modal-image-inspection.jpg" alt="検品"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">検品</p>
                            <p class="p-illust-modal-box__content-text">出荷前の最終確認で出来上がった製品に対して行う。異物混入がないか目や機械で確認したり、製品が正しく動作するか実際に操作したり、出荷伝票に記載された数量やロット数、製品名称など相違がないかなどを確認する作業がある。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/manufacturing03/" class="c-basic-btn -arrow-r"><span>検品の<br>お仕事一覧</span></a>
                            </div>
                            </div>
                        </div>
                        <ul class="p-illust-modal-box__pagination">
                            <li class="p-illust-modal-box__pagination-preview"><button type="button" class="p-illust-modal-box__pagination-preview-btn js-illust-modal_prev-btn"><span class="u-text-hidden">前へ</span></button></li>
                            <li class="p-illust-modal-box__pagination-next"><button type="button" class="p-illust-modal-box__pagination-next-btn js-illust-modal_next-btn"><span class="u-text-hidden">次へ</span></button></li>
                        </ul>
                        <button type="button" class="p-illust-modal-box__close" aria-label="閉じる">閉じる</button>
                        </div>
                    </div>
                    </div>

                    <div id="box9" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/manufacturing/modal-image-machine.jpg" alt="機械オペレーター"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">機械オペレーター</p>
                            <p class="p-illust-modal-box__content-text">機械を操作する役割の人。聞こえは難しいが、簡単なボタン操作やタッチパネル操作、決まりに従ってバーを操縦するなど、比較的単純な動きで製品加工が行えるようにシステム化されていることが多い。様々な工場で製造業初心者が機械オペレーターとして活躍している。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/manufacturing01/" class="c-basic-btn -arrow-r"><span>機械オペレーターの<br>お仕事一覧</span></a>
                            </div>
                            </div>
                        </div>
                        <ul class="p-illust-modal-box__pagination">
                            <li class="p-illust-modal-box__pagination-preview"><button type="button" class="p-illust-modal-box__pagination-preview-btn js-illust-modal_prev-btn"><span class="u-text-hidden">前へ</span></button></li>
                            <li class="p-illust-modal-box__pagination-next"><button type="button" class="p-illust-modal-box__pagination-next-btn js-illust-modal_next-btn"><span class="u-text-hidden">次へ</span></button></li>
                        </ul>
                        <button type="button" class="p-illust-modal-box__close" aria-label="閉じる">閉じる</button>
                        </div>
                    </div>
                    </div>
                </div>

                <p class="c-small-text">マークをクリックすると職種説明が表示されます</p>

                <div class="c-btn-wrap">
                    <a href="/jobs/search/result/manufacturing" class="c-basic-btn -w480 -arrow-r -jobs -manufacturing"><span>製造・工場・軽作業のお仕事一覧</span></a>
                </div>

                <?php if(is_array($job_new_recommendation_posts) && 0 < count($job_new_recommendation_posts)): ?>
                <section class="c-section-box">
                    <h2 class="c-heading-level3">新着おすすめのお仕事</h2>
                    <ul class="c-columns -two-3">
                        <?php foreach ($job_new_recommendation_posts as $post): ?>
                            <li>
                                <?php
                                get_template_part(
                                    'templates/_include/_parts/_media-box5',
                                    null,
                                    array(
                                        'post' => $post,
                                        // 'back_url' => $back_url,
                                    ),
                                );
                                ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
                <?php endif; ?>

                <?php if (is_array($feature_manufacturing_posts) && 0 < count($feature_manufacturing_posts)): ?>
                <section class="c-section-box">
                    <h2 class="c-heading-level3">製造・工場・軽作業の求人特集</h2>

                    <div class="c-scroll-x">
                        <ul class="c-columns -three-2">
                            <?php foreach ($feature_manufacturing_posts as $post): ?>
                                <li>
                                    <?php
                                    get_template_part(
                                        'templates/_include/_parts/_media-box1',
                                        null,
                                        array(
                                            'post' => $post,
                                        ),
                                    );
                                    ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </section>
                <?php endif; ?>

                <section class="c-section-box">
                    <h2 class="c-heading-level3">製造・工場・軽作業のお仕事一覧</h2>

                    <ul class="c-columns -two-3">
                        <?php foreach ($job_manufacturing_posts as $post): ?>
                            <li>
                                <?php
                                get_template_part(
                                    'templates/_include/_parts/_media-box3',
                                    null,
                                    array(
                                        'post' => $post,
                                        // 'back_url' => $back_url,
                                    ),
                                );
                                ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="p-btn-wrap-box">
                        <a href="/jobs/search/result/manufacturing" class="c-basic-btn -arrow-r -w480 -jobs -manufacturing"><span>製造・工場・軽作業のお仕事一覧</span></a>
                    </div>

                    <?php if(is_array($media_manufacturing_posts) && 0 < count($media_manufacturing_posts)): ?>
                    <section class="c-section-box -sp-bg">
                        <h2 class="c-heading-level3">製造・工場・軽作業に関するお役立ちコラム記事</h2>
                        <?php
                        get_template_part(
                            'templates/_include/_parts/_thumb-box-column',
                            null,
                            array(
                                'posts' => $media_manufacturing_posts,
                            ),
                        );
                        ?>
                    </section>
                    <?php endif; ?>

                    <section class="c-section-box">
                        <h3 class="c-heading-level4">最近見たお仕事</h3>
                        <?php if (count($job_recently_viewed_posts) === 0): ?>
                            <div class="c-lead-text">
                                <p>まだ閲覧履歴がありません。</p>
                            </div>
                            <div class="c-btn-wrap">
                                <a href="/jobs/search" class="c-basic-btn -job-search -w480">お仕事を探す</a>
                            </div>
                        <?php else: ?>
                            <div class="c-scroll-x">
                                <ul class="c-columns -three-2">
                                    <?php foreach ($job_recently_viewed_posts as $post): ?>
                                        <li>
                                            <?php
                                            get_template_part(
                                                'templates/_include/_parts/_media-box4',
                                                null,
                                                array(
                                                    'post' => $post,
                                                    // 'back_url' => $back_url,
                                                ),
                                            );
                                            ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </section>

                </section>

                <section class="c-section-box">
                    <h2 class="c-heading-level3">製造・工場・軽作業のお仕事　おすすめコンテンツ</h2>
                    <ul class="c-columns -two-7">
                        <li>
                            <a href="/article/craftsmanship" class="c-media-box">
                                <div class="c-media-box__image">
                                    <img src="/assets/img/article/craftsmanship/thumb.png" alt="">
                                </div>
                                <div class="c-media-box__content">
                                    <p class="c-media-box__content-text4">日本のモノづくり</p>
                                    <p class="c-media-box__content-text5">日本の「モノづくり」を昔話風にしてお届けします。</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="/article/glossary" class="c-media-box">
                                <div class="c-media-box__image">
                                    <img src="/assets/img/article/glossary/thumb.png" alt="">
                                </div>
                                <div class="c-media-box__content">
                                    <p class="c-media-box__content-text4">工場用語辞典</p>
                                    <p class="c-media-box__content-text5">工場内で働く上で知っておきたい用語とその意味をまとめました。</p>
                                </div>
                            </a>
                        </li>
                    </ul>
                </section>

            </div><!-- /.l-content-column__main -->

        </div><!-- /.l-content-column -->

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
