<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'バックオフィス、人事、事務',
);

$back_url = '/jobs/search/result/office';

// オフィス系_職種
$parent_term = get_term_by('slug', 'office', 'tax_job_occupation');
$occupation_terms = get_terms(array(
    'taxonomy' => 'tax_job_occupation',
    'hide_empty' => false,
    'parent' => $parent_term->term_id,
));

// オフィス系_特集（直近6件）
$query = new WP_Query(array(
    'post_type' => 'cpt_feature',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_feature_occupation',
            'field' => 'slug',
            'terms' => 'office'
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$feature_office_posts = $query->get_posts();

// オフィス系_コラム（直近6件）
$query = new WP_Query(array(
    'post_type' => 'cpt_media',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_media_occupation',
            'field' => 'slug',
            'terms' => 'office'
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$media_office_posts = $query->get_posts();

// オフィス系_求人（直近10件）
$query = new WP_Query(array(
    'post_type' => 'cpt_job',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_job_occupation',
            'field' => 'slug',
            'terms' => 'office'
        )
    ),
    'posts_per_page' => 10,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$job_office_posts = $query->get_posts();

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
                        'name' => 'バックオフィス・人事・事務',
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
        <div class="c-page-header -jobs-office">
            <h1 class="c-page-header__heading">バックオフィス・人事・事務</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/jobs/search/">お仕事を探す</a></li>
                <li>バックオフィス</li>
            </ul>
        </div>

        <div class="l-content-column">
            <div class="l-content-column__side">
                <?php
                get_template_part(
                    'templates/_include/_side-job-search',
                    null,
                    array(
                        'category' => '-office',
                        'occupation_slugs' => array('office')
                    ),
                );
                ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">

                <div class="p-illust-modal-area -office js-illust-modal-area">
                    <ul class="p-illust-modal-area__link">
                    <li><button type="button" data-modal-trigger="box1" class="off-link1"><span class="u-text-hidden">ヘルプデスク</span></button></li>
                    <li><button type="button" data-modal-trigger="box2" class="off-link2"><span class="u-text-hidden">事務</span></button></li>
                    <li><button type="button" data-modal-trigger="box3" class="off-link3"><span class="u-text-hidden">経理</span></button></li>
                    <li><button type="button" data-modal-trigger="box4" class="off-link4"><span class="u-text-hidden">オフィス事務</span></button></li>
                    <li><button type="button" data-modal-trigger="box5" class="off-link5"><span class="u-text-hidden">営業</span></button></li>
                    <li><button type="button" data-modal-trigger="box6" class="off-link6"><span class="u-text-hidden">コールセンター</span></button></li>
                    <li><button type="button" data-modal-trigger="box7" class="off-link7"><span class="u-text-hidden">データ入力</span></button></li>
                    <li><button type="button" data-modal-trigger="box8" class="off-link8"><span class="u-text-hidden">CADオペレーター</span></button></li>
                    <li><button type="button" data-modal-trigger="box9" class="off-link9"><span class="u-text-hidden">派遣管理</span></button></li>
                    <li><button type="button" data-modal-trigger="box10" class="off-link10"><span class="u-text-hidden">採用</span></button></li>
                    </ul>

                    <div id="box1" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/office/modal-image-help-desk.jpg" alt="ヘルプデスク"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">ヘルプデスク</p>
                            <p class="p-illust-modal-box__content-text">パソコンやソフトウェアなどの自社製品や、システムに関する様々な問い合わせに対応していただく業務。<br>
                                パソコン初心者向けの簡単なサポートから、ITやシステム障害時の対処法といった高度な知識を要するサポートなどがある。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/office07/" class="c-basic-btn -arrow-r"><span>ヘルプデスクの<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/office/modal-image-clerical-work.jpg" alt="事務"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">事務</p>
                            <p class="p-illust-modal-box__content-text">書類の作成やファイリング、電話応対、来客対応、郵便物の発送や受取りなど、業務全般を行う。<br>
                            専門的な知識がいらない「一般事務」から、専門的な知識を要する「経理事務」「法務事務」「医療事務」など様々あり、それらを総称して指す職種名。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/office05/" class="c-basic-btn -arrow-r"><span>事務のお仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/office/modal-image-accounting.jpg" alt="経理"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">経理</p>
                            <p class="p-illust-modal-box__content-text">主に会社のお金の流れを記録・管理する業務。<br>
                                消耗品の購入費用や交通費などの精算業務、取引や経費の入出金管理、伝票の仕訳といった日常業務から、帳簿作成、月次・年次決算など月次や年次で行われる業務があり、会社にとって必要不可欠な存在。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/office02/" class="c-basic-btn -arrow-r"><span>経理のお仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/office/modal-image-office-work.jpg" alt="オフィス事務"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">オフィス事務</p>
                            <p class="p-illust-modal-box__content-text">パソコンやファクシミリなどのコンピュータ機器に関わる業務が中心の事務（OA事務）。<br>
                            来客・電話対応やファイリングが中心の一般事務に対し、データ入力や伝票処理、文書作成などパソコンスキルが求められる。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/office05/" class="c-basic-btn -arrow-r"><span>オフィス事務の<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/office/modal-image-sales.jpg" alt="営業"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">営業</p>
                            <p class="p-illust-modal-box__content-text">自社製品や自社のサービスを取引先企業や顧客へ売り込み利益をあげること。クライアントが抱える問題や課題をリサーチし、自社製品・サービスを取り入れる事でどのようなメリット、問題解決につながるかアプローチする。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/office09/" class="c-basic-btn -arrow-r"><span>営業のお仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/office/modal-image-call-center.jpg" alt="コールセンター"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">コールセンター</p>
                            <p class="p-illust-modal-box__content-text">顧客の電話に対応する部門のこと。<br>
                                新商品・サービスの案内などでこちらから電話をかける「アウトバンド」と、お問い合わせやクレーム、各種変更手続きなどで顧客からかかってくる電話に対応する「インバウンド」の２つに分かれている。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/office07/" class="c-basic-btn -arrow-r"><span>コールセンターの<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/office/modal-image-data.jpg" alt="データ入力"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">データ入力</p>
                            <p class="p-illust-modal-box__content-text">アンケートや契約申込書、統計データ、請求書などのデータを、テンキーやキーボードを用いてコンピュータに入力する作業。<br>
                            コールセンターでの電話対応に付随するデータ入力もあれば、顧客対応や書類作成などの事務の仕事の中にデータ入力が含まれる場合もある。</p>
                           <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/?fw_search=データ入力" class="c-basic-btn -arrow-r"><span>データ入力の<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/office/modal-image-cad.jpg" alt="CADオペレーター"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">CADオペレーター</p>
                            <p class="p-illust-modal-box__content-text">建築や家具家電、機械設備、自動車など、あらゆる業界の設計士やデザイナーがイメージしたものを、CADソフトを用いて、ものづくりの基本となる図面の作成や修正・調整などを行うお仕事。<br>
                            平面図を作成する「2DCAD」と立体図を描く「3DCAD」がある。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/development18/" class="c-basic-btn -arrow-r"><span>CADオペレーターの<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/office/modal-image-dispatch.jpg" alt="派遣管理"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">派遣管理</p>
                            <p class="p-illust-modal-box__content-text">派遣社員の雇用の安定を図る為、様々な措置を講じて労働環境の適切な管理と確認を行うお仕事。<br>
                            派遣社員それぞれの派遣元管理台帳を作成し、必要項目の記載と管理を行います。<br>
                            派遣法の改正があった際は文書の配布などで周知を行う義務がある。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/?fw_search=派遣管理" class="c-basic-btn -arrow-r"><span>派遣管理の<br>お仕事一覧</span></a>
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

                    <div id="box10" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/office/modal-image-recruit.jpg" alt="採用"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">採用</p>
                            <p class="p-illust-modal-box__content-text">新たな人財を雇用するため、自社が必要とする人財かを見極め、責任を持って採用を行う必要がある。採用計画の立案から求人広告を掲載するメディアの選定、求人募集、求職者の転職における希望条件のヒアリング・面接、内定後のフォローまで、業務は多岐に渡る。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result//office10/" class="c-basic-btn -arrow-r"><span>採用の<br>お仕事一覧</span></a>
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
                    <a href="/jobs/search/result/office" class="c-basic-btn -w480 -arrow-r -jobs -office"><span>バックオフィスのお仕事一覧</span></a>
                </div>

                <?php if (is_array($feature_office_posts) && 0 < count($feature_office_posts)): ?>
                <section class="c-section-box">
                    <h2 class="c-heading-level3">バックオフィスの求人特集</h2>

                    <div class="c-scroll-x">
                        <ul class="c-columns -three-2">
                            <?php foreach ($feature_office_posts as $post): ?>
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
                    <h2 class="c-heading-level3">バックオフィスのお仕事一覧</h2>

                    <ul class="c-columns -two-3">
                        <?php foreach ($job_office_posts as $post): ?>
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
                        <a href="/jobs/search/result/office" class="c-basic-btn -arrow-r -w480 -jobs -office"><span>バックオフィスのお仕事一覧</span></a>
                    </div>

                    <?php if (is_array($media_office_posts) && 0 < count($media_office_posts)): ?>
                    <section class="c-section-box -sp-bg">
                        <h2 class="c-heading-level3">バックオフィスに関するお役立ちコラム記事</h2>
                        <?php
                        get_template_part(
                            'templates/_include/_parts/_thumb-box-column',
                            null,
                            array(
                                'posts' => $media_office_posts,
                            ),
                        );
                        ?>
                    </section>
                    <?php endif; ?>

                    <section class="c-section-box">
                        <h2 class="c-heading-level4">最近見たお仕事</h2>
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

            </div><!-- /.l-content-column__main -->

        </div><!-- /.l-content-column -->

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
