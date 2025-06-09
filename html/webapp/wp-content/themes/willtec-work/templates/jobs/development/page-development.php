<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '機械・電気電子エンジニア',
);

$back_url = '/jobs/search/result/development';

// 機械、電気電子系エンジニア_職種
$parent_term = get_term_by('slug', 'development', 'tax_job_occupation');
$occupation_terms = get_terms(array(
    'taxonomy' => 'tax_job_occupation',
    'hide_empty' => false,
    'parent' => $parent_term->term_id,
));

// 機械、電気電子系エンジニア_特集（直近6件）
$query = new WP_Query(array(
    'post_type' => 'cpt_feature',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_feature_occupation',
            'field' => 'slug',
            'terms' => 'development'
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$feature_development_posts = $query->get_posts();

// 機械、電気電子系エンジニア_コラム（直近6件）
$query = new WP_Query(array(
    'post_type' => 'cpt_media',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_media_occupation',
            'field' => 'slug',
            'terms' => 'development'
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$media_development_posts = $query->get_posts();

// 機械、電気電子系エンジニア_求人（直近10件）
$query = new WP_Query(array(
    'post_type' => 'cpt_job',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_job_occupation',
            'field' => 'slug',
            'terms' => 'development'
        )
    ),
    'posts_per_page' => 10,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$job_development_posts = $query->get_posts();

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
                        'name' => '機械・電気電子エンジニア',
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
        <div class="c-page-header -jobs-development">
            <h1 class="c-page-header__heading">機械・電気電子<br class="c-only -sp">エンジニア</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/jobs/search/">お仕事を探す</a></li>
                <li>機械・電気電子エンジニア</li>
            </ul>
        </div>

        <div class="l-content-column">
            <div class="l-content-column__side">
                <?php get_template_part(
                    'templates/_include/_side-job-search',
                    null,
                    array(
                        'category' => '-development',
                        'occupation_slugs' => array('development')
                    ),
                ); ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">

                <div class="p-illust-modal-area -development js-illust-modal-area">
                    <ul class="p-illust-modal-area__link">
                    <li><button type="button" data-modal-trigger="box1" class="dev-link1"><span class="u-text-hidden">機械設計（CATIA）</span></button></li>
                    <li><button type="button" data-modal-trigger="box2" class="dev-link2"><span class="u-text-hidden">CADオペレータ</span></button></li>
                    <li><button type="button" data-modal-trigger="box3" class="dev-link3"><span class="u-text-hidden">生産技術</span></button></li>
                    <li><button type="button" data-modal-trigger="box4" class="dev-link4"><span class="u-text-hidden">光学設計</span></button></li>
                    <li><button type="button" data-modal-trigger="box5" class="dev-link5"><span class="u-text-hidden">開発・評価</span></button></li>
                    <li><button type="button" data-modal-trigger="box6" class="dev-link6"><span class="u-text-hidden">品質保証</span></button></li>
                    <li><button type="button" data-modal-trigger="box7" class="dev-link7"><span class="u-text-hidden">メンテナンス</span></button></li>
                    </ul>

                    <div id="box1" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/development/modal-image-catia.jpg" alt="機械設計（CATIA）"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">機械設計（CATIA）</p>
                            <p class="p-illust-modal-box__content-text">機械設計は機械の動くメカニズムを設計する仕事。人が便利に生活するために欠かせない製品を生み出すため、思い描いた機械（アイデア）をCADソフト（設計ソフト）でカタチにしたり、コストを考えて仕事を進める。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/development03/" class="c-basic-btn -arrow-r"><span>機械設計（CATIA） の<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/development/modal-image-cad.jpg" alt="CADオペレータ"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">CADオペレータ</p>
                            <p class="p-illust-modal-box__content-text">CADオペレータは、CAD（コンピュータ支援設計）を操作し、図面の作成や修正、調整を行う仕事。あらゆるものづくりの場で必要とされる職種。CADは平面図を作成する「2DCAD」と3次元の立体図を描く「3DCAD」があり、種類も多様。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/development03/" class="c-basic-btn -arrow-r"><span>CADオペレータの<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/development/modal-image-Industrial-science.jpg" alt="生産技術"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">生産技術</p>
                            <p class="p-illust-modal-box__content-text">生産技術は、生産ラインの設計・管理を行う仕事。工場などのモノづくり現場で「高効率」「高品質」「低コスト」を目的とし、生産工程の見直しや完成までの期間・コストの圧縮、新たな設備導入など現場の改善を行う重要な役割。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/development04/" class="c-basic-btn -arrow-r"><span>生産技術のお仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/development/modal-image-optical-design.jpg" alt="光学設計"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">光学設計</p>
                            <p class="p-illust-modal-box__content-text">光学設計は、医療機器や産業機械、デジタルカメラなどの電子機器に使用されるレンズを設計する仕事。製品に組み込まれるサイズや枚数、材質が違うため、光の反射や反射角などのテストを繰り返しながら設計を行う。半導体加工装置や人工衛星など、必要とされる分野の幅が広い。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/development01/" class="c-basic-btn -arrow-r"><span>光学設計のお仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/development/modal-image-development.jpg" alt="開発・評価"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">開発・評価</p>
                            <p class="p-illust-modal-box__content-text">開発は、社会のニーズに合わせた製品づくりや新たな技術を生み出す仕事。仕事内容によって「研究」「技術」「商品」の3つに分けられる。<br>
                                評価は、機械やシステム開発を行う際に、成果物が設計通りに動作するかテストする仕事。評価の内容を数値化しまとめたものを開発者にフィードバックする。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/development08/?occupation=development10/" class="c-basic-btn -arrow-r"><span>開発・評価のお仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/development/modal-image-quality-assurance.jpg" alt="品質保証"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">品質保証</p>
                            <p class="p-illust-modal-box__content-text">品質保証は、製品の原材料から販売後までの全ての工程で決められた品質を担保する仕事。生産過程では国際規格や国の安全基準など、販売する際は品質基準を満たしているか確認する。販売後の品質保証も行っており、モノづくりの現場全体を支えている。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/development05/" class="c-basic-btn -arrow-r"><span>品質保証のお仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/development/modal-image-maintenance.jpg" alt="メンテナンス"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">メンテナンス</p>
                            <p class="p-illust-modal-box__content-text">メンテナンスは、生産ラインにトラブルが発生しないよう設備を点検・整備・修理を行う仕事。「定期メンテナンス」と「保全メンテナンス」がある。設備の故障などで発生する生産遅延を防ぎ、工場内の作業を円滑にする重要な業務であるため、専門性が大きく求められる。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/development11/" class="c-basic-btn -arrow-r"><span>メンテナンスの<br>お仕事一覧</span></a>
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
                    <a href="/jobs/search/result/development" class="c-basic-btn -w480 -arrow-r -jobs -development"><span>機械・電気電子エンジニアの<br class="c-only -pc">お仕事一覧</span></a>
                </div>

                <?php if (is_array($feature_development_posts) && 0 < count($feature_development_posts)): ?>
                <section class="c-section-box">
                    <h2 class="c-heading-level3">機械・電気電子エンジニアの求人特集</h2>

                    <div class="c-scroll-x">
                        <ul class="c-columns -three-2">
                            <?php foreach ($feature_development_posts as $post): ?>
                                <li>
                                    <?php get_template_part(
                                        'templates/_include/_parts/_media-box1',
                                        null,
                                        array(
                                            'post' => $post,
                                        ),
                                    ); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </section>
                <?php endif; ?>

                <section class="c-section-box">
                    <h2 class="c-heading-level3">機械・電気電子エンジニアのお仕事一覧</h2>

                    <ul class="c-columns -two-3">
                        <?php foreach ($job_development_posts as $post): ?>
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
                        <a href="/jobs/search/result/development" class="c-basic-btn -arrow-r -w480 -jobs -development"><span>機械・電気電子エンジニアの<br class="c-only -pc">お仕事一覧</span></a>
                    </div>

                    <?php if (is_array($media_development_posts) && 0 < count($media_development_posts)): ?>
                    <section class="c-section-box -sp-bg">
                        <h2 class="c-heading-level3">機械・電気電子エンジニアに関する<br class="c-only -pc">お役立ちコラム記事</h2>
                        <?php
                        get_template_part(
                            'templates/_include/_parts/_thumb-box-column',
                            null,
                            array(
                                'posts' => $media_development_posts,
                            ),
                        );
                        ?>
                    </section>
                    <?php endif; ?>

                    <section class="c-section-box">
                        <h3 class="c-heading-level4">最近見たお仕事</h3>
                        <?php if(count($job_recently_viewed_posts) === 0): ?>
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
