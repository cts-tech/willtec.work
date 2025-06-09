<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '物流、設備管理',
);

$back_url = '/jobs/search/result/equipment';

// 施設、設備管理、物流、軽作業系_職種
$parent_term = get_term_by('slug', 'equipment', 'tax_job_occupation');
$occupation_terms = get_terms(array(
    'taxonomy' => 'tax_job_occupation',
    'hide_empty' => false,
    'parent' => $parent_term->term_id,
));

// 施設、設備管理、物流、軽作業系_特集（直近6件）
$query = new WP_Query(array(
    'post_type' => 'cpt_feature',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_feature_occupation',
            'field' => 'slug',
            'terms' => 'equipment'
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$feature_equipment_posts = $query->get_posts();

// 施設、設備管理、物流、軽作業系_コラム（直近6件）
$query = new WP_Query(array(
    'post_type' => 'cpt_media',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_media_occupation',
            'field' => 'slug',
            'terms' => 'equipment'
        )
    ),
    'posts_per_page' => 6,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$media_equipment_posts = $query->get_posts();

// 施設、設備管理、物流、軽作業系_求人（直近10件）
$query = new WP_Query(array(
    'post_type' => 'cpt_job',
    'post_status' => 'publish',
    'tax_query' => array(
        array(
            'taxonomy' => 'tax_job_occupation',
            'field' => 'slug',
            'terms' => 'equipment'
        )
    ),
    'posts_per_page' => 10,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$job_equipment_posts = $query->get_posts();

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
                        'name' => '物流、設備管理',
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
        <div class="c-page-header -jobs-equipment">
            <h1 class="c-page-header__heading">物流、設備管理</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/jobs/search/">お仕事を探す</a></li>
                <li>物流、設備管理</li>
            </ul>
        </div>

        <div class="l-content-column">
            <div class="l-content-column__side">
                <?php
                get_template_part(
                    'templates/_include/_side-job-search',
                    null,
                    array(
                        'category' => '-equipment',
                        'occupation_slugs' => array('equipment'),
                    ),
                );
                ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">

                <div class="p-illust-modal-area -equipment js-illust-modal-area">
                    <ul class="p-illust-modal-area__link">
                    <li><button type="button" data-modal-trigger="box1" class="equ-link1"><span class="u-text-hidden">フォークリフト</span></button></li>
                    <li><button type="button" data-modal-trigger="box2" class="equ-link2"><span class="u-text-hidden">従業員送迎ドライバー</span></button></li>
                    <li><button type="button" data-modal-trigger="box3" class="equ-link3"><span class="u-text-hidden">事業所管理担当</span></button></li>
                    <li><button type="button" data-modal-trigger="box4" class="equ-link4"><span class="u-text-hidden">施工管理</span></button></li>
                    <li><button type="button" data-modal-trigger="box5" class="equ-link5"><span class="u-text-hidden">派遣管理</span></button></li>
                    </ul>

                    <div id="box1" class="p-illust-modal-box js-illust-modal" aria-hidden="true">
                    <div class="p-illust-modal-box__overlay" tabindex="-1"></div>
                    <div class="p-illust-modal-box__wrap">
                        <div class="p-illust-modal-box__container" role="dialog" aria-modal="true">
                        <div class="p-illust-modal-box__container-inner">
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/equipment/modal-image-forklift.jpg" alt="フォークリフト"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">フォークリフト</p>
                            <p class="p-illust-modal-box__content-text">工場や倉庫内の荷物の積み込み・移動を行うため使用する作業車。荷物の大きさや形・重さ等、適材適所に合わせたフォークリフトで業務をおこなう。また、フォークリフトを運転するには技能講習を受講し資格を取得する必要がある。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/equipment07/" class="c-basic-btn -arrow-r"><span>フォークリフトの<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/equipment/modal-image-driver.jpg" alt="従業員送迎ドライバー"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">従業員送迎ドライバー</p>
                            <p class="p-illust-modal-box__content-text">決まったコースを決まった時間に弊社の従業員を送迎する業務。基本は勤務先の最寄り駅から勤務先までの往復業務。時間の正確さはもちろん安全運転が必要です。ドライバーの仕事となる為、中型免許以上の免許が必須。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/equipment09/" class="c-basic-btn -arrow-r"><span>従業員送迎ドライバーの<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/equipment/modal-image-office.jpg" alt="事業所管理担当"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">事業所管理担当</p>
                            <p class="p-illust-modal-box__content-text">会社が事業を行うための拠点を『事業所』といい、事業所全体の業務に関わりながら、従業員に関わる教育・労務管理等に加え、事業所内全体の管理を取りまとめを行う。
                                主に判断力・コミュニケーションが重要となる。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/?fw_search=事業所管理" class="c-basic-btn -arrow-r"><span>事業所管理担当の<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/equipment/modal-image-construction.jpg" alt="施工管理"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">施工管理</p>
                            <p class="p-illust-modal-box__content-text">建築現場全体を管理する業務のこと。原価の管理から始まり、工程・品質・安全・書類の手続き等、工事全体に関わるすべての管理をおこなう。<br>
                            無資格でも始められる仕事ではあるものの、将来的に施工管理者として働きたい方は『施工管理技士』の資格が必要となる。</p>
                            <div class="p-illust-modal-box__content-link">
                                <a href="/jobs/search/result/manufacturing21/" class="c-basic-btn -arrow-r"><span>施工管理の<br>お仕事一覧</span></a>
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
                            <div class="p-illust-modal-box__image"><img src="/assets/img/jobs/equipment/modal-image-dispatch.jpg" alt="派遣管理"></div>
                            <div class="p-illust-modal-box__content">
                            <p class="p-illust-modal-box__content-heading">派遣管理</p>
                            <p class="p-illust-modal-box__content-text">従業員の受け入れ・労務関連・安全面等、社員の雇用に関する管理をおこなう業務。派遣先・従業員とのコミュニケーションが重要となり、橋渡し役となる。<br>
                                また、従業員の働く環境のサポートも行う役割も担っている為、判断力・問題解決力も重要となる。</p>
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
                </div>

                <p class="c-small-text">マークをクリックすると職種説明が表示されます</p>

                <div class="c-btn-wrap">
                    <a href="/jobs/search/result/equipment" class="c-basic-btn -w480 -arrow-r -jobs -equipment"><span>物流、設備管理の<br class="c-only -pc">お仕事一覧</span></a>
                </div>

                <?php if (is_array($feature_equipment_posts) && 0 < count($feature_equipment_posts)): ?>
                <section class="c-section-box">
                    <h2 class="c-heading-level3">物流、設備管理の求人特集</h2>

                    <div class="c-scroll-x">
                        <ul class="c-columns -three-2">
                            <?php foreach ($feature_equipment_posts as $post): ?>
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
                    <h2 class="c-heading-level3">物流、設備管理のお仕事一覧</h2>

                    <ul class="c-columns -two-3">
                        <?php foreach ($job_equipment_posts as $post): ?>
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
                        <a href="/jobs/search/result/equipment" class="c-basic-btn -arrow-r -w480 -jobs -equipment"><span>物流、設備管理のお仕事一覧</span></a>
                    </div>

                    <?php if(is_array($media_equipment_posts) && 0 < count($media_equipment_posts)): ?>
                    <section class="c-section-box -sp-bg">
                        <h2 class="c-heading-level3">物流、設備管理に関するお役立ちコラム記事</h2>
                        <?php
                        get_template_part(
                            'templates/_include/_parts/_thumb-box-column',
                            null,
                            array(
                                'posts' => $media_equipment_posts,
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
