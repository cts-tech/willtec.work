<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'ITエンジニア',
);

$back_url = '/jobs/search/result/software';

// IT系エンジニア_職種
$parent_term = get_term_by('slug', 'software', 'tax_job_occupation');
$occupation_terms = get_terms(array(
    'taxonomy' => 'tax_job_occupation',
    'hide_empty' => false,
    'parent' => $parent_term->term_id,
));

// IT系エンジニア_特集（直近6件）
$query = new WP_Query(array(
    'post_type' => 'cpt_feature',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_feature_occupation',
            'field' => 'slug',
            'terms' => 'software'
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$feature_software_posts = $query->get_posts();

// IT系エンジニア_コラム（直近6件）
$query = new WP_Query(array(
    'post_type' => 'cpt_media',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_media_occupation',
            'field' => 'slug',
            'terms' => 'software'
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$media_software_posts = $query->get_posts();

// IT系エンジニア_求人（直近10件）
$query = new WP_Query(array(
    'post_type' => 'cpt_job',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_job_occupation',
            'field' => 'slug',
            'terms' => 'software'
        )
    ),
    'posts_per_page' => 10,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$job_software_posts = $query->get_posts();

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
                        'name' => 'ITエンジニア',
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
        <div class="c-page-header -jobs-software">
            <h1 class="c-page-header__heading">ITエンジニア</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/jobs/search/">お仕事を探す</a></li>
                <li>ITエンジニア</li>
            </ul>
        </div>

        <div class="l-content-column">
            <div class="l-content-column__side">
                <?php
                get_template_part(
                    'templates/_include/_side-job-search',
                    null,
                    array(
                        'category' => '-software',
                        'occupation_slugs' => array('software'),
                    ),
                );
                ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">

                <div class="p-illust-modal-area -software js-illust-modal-area">
                    <ul class="p-illust-modal-area__link">
                    <li><button type="button" data-modal-trigger="box1" class="soft-link1"><span class="u-text-hidden">Webサービスエンジニア</span></button></li>
                    <li><button type="button" data-modal-trigger="box2" class="soft-link2"><span class="u-text-hidden">制御系エンジニア</span></button></li>
                    <li><button type="button" data-modal-trigger="box3" class="soft-link3"><span class="u-text-hidden">セキュリティエンジニア</span></button></li>
                    <li><button type="button" data-modal-trigger="box4" class="soft-link4"><span class="u-text-hidden">インフラエンジニア（設計・構築）</span></button></li>
                    <li><button type="button" data-modal-trigger="box5" class="soft-link5"><span class="u-text-hidden">インフラエンジニア（運用・保守）</span></button></li>
                    <li><button type="button" data-modal-trigger="box6" class="soft-link6"><span class="u-text-hidden">ネットワークエンジニア</span></button></li>
                    <li><button type="button" data-modal-trigger="box7" class="soft-link7"><span class="u-text-hidden">データサイエンティスト</span></button></li>
                    </ul>

                    <div id="box1" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/software/modal-image-web.jpg" alt="Webサービスエンジニア"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">Webサービスエンジニア</p>
                            <p class="p-illust-modal-box__content-text">Webサイト・ECサイト・ITシステム・アプリケーションなどの設計・開発、運用・保守を行うこと。Webサイトが公開された後の更新・修正・改修などの運用もWebサービスエンジニアの仕事であり、Webサイトが正常に動くように保守を行う。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/software08/" class="c-basic-btn -arrow-r"><span>Webサービスエンジニアの<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/software/modal-image-control.jpg" alt="制御系エンジニア"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">制御系エンジニア</p>
                            <p class="p-illust-modal-box__content-text">身近にある電気製品やエアコン・スマホや工場のロボットなどの制御システムの開発。例えばアームをどの角度で曲げ下ろしてどれぐらいの力で挟み込むなどを設計開発し正常に動くか検証し目的に合わせた制御システムを構築する。プログラミングだけでなくその機械についての知見も求めらる。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/software02/" class="c-basic-btn -arrow-r"><span>制御系エンジニアの<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/software/modal-image-security.jpg" alt="セキュリティエンジニア"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">セキュリティエンジニア</p>
                            <p class="p-illust-modal-box__content-text">ネットワークやシステムをウイルス感染やサイバー攻撃から未然に防ぎ守る仕事。ネットワークやシステムの弱点（脆弱性）を見つけ出し、補うためのセキュリティシステムを提案・提供する。情報セキュリティに特化して業務を行うためセキュリティ機器を導入したり構築する。</p>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/software/modal-image-infrastructure1.jpg" alt="インフラエンジニア（設計・構築）"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">インフラエンジニア（設計・構築）</p>
                            <p class="p-illust-modal-box__content-text">ネットワークやシステムの基盤・土台となるITインフラの設計・構築をする。<br>
                            設計：目的に合わせたネットワークシステムをどのように構築するかを考えて設計する。<br>
                            構築：設計書をもとに、 費用やスペックを考慮しながら要望どおりのネットワークを作り上げる。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/software03/" class="c-basic-btn -arrow-r"><span>インフラエンジニアの<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/software/modal-image-infrastructure2.jpg" alt="インフラエンジニア（運用・保守）"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">インフラエンジニア（運用・保守）</p>
                            <p class="p-illust-modal-box__content-text">ネットワークやシステムの基盤となるITインフラ（基盤や土台）の運用・保守をする。<br>
                            運用：システムの正常状態を維持し、状況に合わせて変更、拡張、バージョンアップする。他に顧客のサポートも行う。<br>
                            保守：システムに異常が合った際に適切な対応をします。主にシステム監視、エラー・バグの対応をする。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/software04/" class="c-basic-btn -arrow-r"><span>インフラエンジニアの<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/software/modal-image-network.jpg" alt="ネットワークエンジニア"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">ネットワークエンジニア</p>
                            <p class="p-illust-modal-box__content-text">個々のコンピューターや電子機器をつなげて最適な「ネットワークシステム」を構築・運用すること。要望やスペック・費用など個々の環境に合わせたシステムを考え設計や開発を行う。そのための機器の選定やソフトの構築をする。</p>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/software/modal-image-data.jpg" alt="データサイエンティスト"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">データサイエンティスト</p>
                            <p class="p-illust-modal-box__content-text">業務システムのログ、SNSやWebサイトのデータや数値などを収集し、データの蓄積や数値化して運用できるように分析環境の構築・運用、分析・レポート作成をする。他に競合他社のリサーチやデータの収集・課題の抽出・解決策の提案なども行う。</p>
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
                    <a href="/jobs/search/result/software" class="c-basic-btn -w480 -arrow-r -jobs -software"><span>ITエンジニアのお仕事一覧</span></a>
                </div>

                <?php if (is_array($feature_software_posts) && 0 < count($feature_software_posts)): ?>
                <section class="c-section-box">
                    <h2 class="c-heading-level3">ITエンジニアの求人特集</h2>

                    <div class="c-scroll-x">
                        <ul class="c-columns -three-2">
                            <?php foreach ($feature_software_posts as $post): ?>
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
                    <h2 class="c-heading-level3">ITエンジニアのお仕事一覧</h2>

                    <ul class="c-columns -two-3">
                        <?php foreach ($job_software_posts as $post): ?>
                            <li>
                                <?php
                                get_template_part(
                                    'templates/_include/_parts/_media-box3',
                                    null,
                                    array(
                                        'post' => $post,
                                        'back_url' => $back_url,
                                    ),
                                );
                                ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="p-btn-wrap-box">
                        <a href="/jobs/search/result/software" class="c-basic-btn -arrow-r -w480 -jobs -software"><span>ITエンジニアのお仕事一覧</span></a>
                    </div>

                    <?php if (is_array($media_software_posts) && 0 < count($media_software_posts)): ?>
                    <section class="c-section-box -sp-bg">
                        <h2 class="c-heading-level3">ITエンジニアに関するお役立ちコラム記事</h2>
                        <?php
                        get_template_part(
                            'templates/_include/_parts/_thumb-box-column',
                            null,
                            array(
                                'posts' => $media_software_posts,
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
                                                    'back_url' => $back_url,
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
