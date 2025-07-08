<?php
require_once locate_template('models/model.willtec-work.media.php');

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'ウイルテックコラム',
);

global $post;
$media = new Media($post);

$media_category_term = get_term_by('name', $media->category(), 'tax_media_category');

// 検索条件（QueryParameter）
$search_params = explode('/', get_query_var('search_params'));
$search_area = explode(',', get_query_var('area'));
$search_occupation = explode(',', get_query_var('occupation'));

$search_area_terms = get_terms(
    array(
        'taxonomy' => 'tax_job_area',
        'hide_empty' => false,
        'slug' => array_merge($search_params, $search_area),
    ),
);
$search_occupation_terms = get_terms(
    array(
        'taxonomy' => 'tax_job_occupation',
        'hide_empty' => false,
        'slug' => array_merge($search_params, $search_occupation),
    ),
);

// 現在の記事に紐づく tax_media_occupation タクソノミーのタームを取得
$occupation_terms = get_the_terms($post->ID, 'tax_media_occupation');

// tax_job_occupationのスラッグ配列を作成
$occupation_slugs = array();
if ($occupation_terms && !is_wp_error($occupation_terms)) {
    foreach ($occupation_terms as $term) {
        $occupation_slugs[] = $term->slug;
    }
}

// cpt_job投稿タイプからtax_job_occupationタクソノミーのスラッグで絞り込み、最大10件取得
$job_posts = array();

// slugごとのURLマッピング
$slug_url_map = array(
    'software'   => 'https://willtec.work/jobs/search/result/software02/?occupation=software08%2Csoftware03%2Csoftware04%2Csoftware01%2Csoftware06%2Csoftware05',
    'office'   => 'https://willtec.work/jobs/search/result/office09/?occupation=office07%2Coffice05%2Coffice08%2Coffice03%2Coffice10%2Coffice06',
    'development'    => 'https://willtec.work/jobs/search/result/development03/?occupation=development08%2Cdevelopment01%2Cdevelopment04%2Cdevelopment02%2Cdevelopment18%2Cdevelopment12%2Cdevelopment11%2Cdevelopment05%2Cdevelopment07%2Cdevelopment09%2Cdevelopment13%2Cdevelopment10%2Cdevelopment15%2Cdevelopment17',
    'manufacturing'     => 'https://willtec.work/jobs/search/result/manufacturing01/?occupation=manufacturing02%2Cmanufacturing11%2Cmanufacturing03%2Cmanufacturing08%2Cmanufacturing04%2Cmanufacturing09%2Cmanufacturing20%2Cmanufacturing13%2Cmanufacturing18%2Cmanufacturing06%2Cmanufacturing05%2Cmanufacturing12%2Cmanufacturing07%2Cmanufacturing19%2Cmanufacturing10%2Cmanufacturing21',
    'equipment' => 'https://willtec.work/jobs/search/result/equipment07/?occupation=equipment09%2Cequipment05%2Cequipment08%2Cequipment11',
);

// slugごとの表示名マッピング
$slug_label_map = array(
    'software'      => 'ITエンジニア',
    'office'        => 'バックオフィス',
    'development'   => '機械・電気電子エンジニア',
    'manufacturing' => '製造・工場',
    'equipment'     => '物流・設備管理',
);

// デフォルトURL
$default_url = home_url('jobs/search');

// 最初にマッチしたslugのURLと名前を使う
$occupation_url = $default_url;
$occupation_label = '';

if ($occupation_terms && !is_wp_error($occupation_terms)) {
    // タームIDで昇順ソート
    usort($occupation_terms, function ($a, $b) {
        return $a->term_id - $b->term_id;
    });
    foreach ($occupation_terms as $term) {
        if (isset($slug_url_map[$term->slug])) {
            $occupation_url = $slug_url_map[$term->slug];
            $occupation_label = $slug_label_map[$term->slug] ?? $term->slug;
            break;
        }
    }
}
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
                        'name' => 'ウイルテックコラム',
                        'item' => home_url() . '/media/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => $media->title(),
                    )
                )
            )
        ) .
        '</script>';
    ?>
</head>

<body>
    <?php if (function_exists('gtm4wp_the_gtm_tag')) {
        gtm4wp_the_gtm_tag();
    } ?>
    <?php
    get_template_part(
        'templates/_include/_header',
    );
    ?>

    <main>

        <section class="l-content-wrap l-content-wrap__media">


            <?php if (in_array($media_category_term->slug, ['howto', 'worker', 'talk'])): ?>
                <div class="c-page-header <?php echo sprintf('-media-%s', $media_category_term->slug); ?>">
                    <div class="c-page-header__heading"><?php echo $media_category_term->name; ?></div>
                </div>
            <?php else: ?>
                <div class="c-page-header -media-other">
                    <div class="c-page-header__heading"><?php echo $media_category_term->name; ?></div>
                </div>
            <?php endif; ?>

            <div class="c-topic-path">
                <ul class="c-topic-path__list">
                    <li class="c-topic-path__home"><a href="/">トップ</a></li>
                    <li><a href="/media/">ウイルテックコラム</a></li>
                    <li><?php echo $media->title(); ?></li>
                </ul>
            </div>

            <div class="l-content-column -right-side-bottom">
                <div class="l-content-column__side">
                    <div class="un_sideMediaCta">
                        <div class="un_sideMediaCta_header">
                            <p class="un_sideMediaCta_ttl">
                                WILL+
                            </p>
                        </div>
                        <!-- /.un_sideMediaCta_header -->
                        <div class="un_sideMediaCta_body">
                            <p class="un_sideMediaCta_txt">
                                あなたのキャリアにプラスを<br>
                                求人サイト WILL+（ウイルタス）
                            </p>
                            <div class="un_sideMediaCta_btn">
                                <a href="<?php echo esc_url($occupation_url); ?>">
                                    <?php if ($occupation_label): ?>
                                        <?php echo esc_html($occupation_label); ?>の<br>
                                        お仕事を見る
                                    <?php else: ?>
                                        お仕事を探す
                                    <?php endif; ?>
                                </a>
                            </div>
                            <!-- /.un_sideMediaCta_btn -->
                        </div>
                        <!-- /.un_sideMediaCta_body -->
                    </div>
                    <!-- /.un_sideMediaCta -->

                    <?php get_template_part('templates/_include/_side-column'); ?>
                    <?php wp_reset_query(); ?>

                    <?php if (!empty($occupation_slugs)) : ?>
                        <?php
                        $job_query = new WP_Query(array(
                            'post_type' => 'cpt_job',
                            'posts_per_page' => 10,
                            'tax_query' => array(
                                array(
                                    'taxonomy' => 'tax_job_occupation',
                                    'field'    => 'slug',
                                    'terms'    => $occupation_slugs,
                                ),
                            ),
                        ));
                        ?>
                        <?php if ($job_query->have_posts()) : ?>
                            <?php $job_posts = $job_query->posts; ?>
                            <div class="un_sideMediaCardWrapper">
                                <?php foreach ($job_posts as $post): ?>
                                    <?php get_template_part(
                                        'templates/_include/_parts/_media-box8',
                                        null,
                                        array(
                                            'post' => $post,
                                        ),
                                    ); ?>
                                <?php endforeach; ?>
                            </div>
                            <!-- /.un_sideMediaCardWrapper -->
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php wp_reset_postdata(); ?>

                    <!-- <div class="p-side-area js-side-media-fixed"> -->
                    <div class="p-side-area js-side-media-fixed">
                        <div class="un_sideMediaCta">
                            <div class="un_sideMediaCta_header">
                                <p class="un_sideMediaCta_ttl">
                                    WILL+
                                </p>
                            </div>
                            <!-- /.un_sideMediaCta_header -->
                            <div class="un_sideMediaCta_body">
                                <p class="un_sideMediaCta_txt">
                                    あなたのキャリアにプラスを<br>
                                    求人サイト WILL+（ウイルタス）
                                </p>
                                <div class="un_sideMediaCta_btn">
                                    <a href="<?php echo esc_url($occupation_url); ?>">
                                        <?php if ($occupation_label): ?>
                                            <?php echo esc_html($occupation_label); ?>の<br>
                                            お仕事を見る
                                        <?php else: ?>
                                            お仕事を探す
                                        <?php endif; ?>
                                    </a>
                                </div>
                                <!-- /.un_sideMediaCta_btn -->
                            </div>
                            <!-- /.un_sideMediaCta_body -->
                        </div>
                        <!-- /.un_sideMediaCta -->

                        <?php get_template_part(
                            'templates/_include/_side-job-search-column',
                            null,
                            array(
                                'category' => '',
                                'occupation_slugs' => array_column($search_occupation_terms, 'slug'),
                                'area_slugs' => array_column($search_area_terms, 'slug'),
                            ),
                        ); ?>
                    </div><!-- /.p-side-area -->
                </div><!-- /.l-content-column__side -->

                <div class="l-content-column__main">
                    <div class="p-article-head">
                        <span class="c-category-tag -large"><?php echo $media->category(); ?></span>
                        <div class="c-gray-text"><?php echo $media->modified(); ?></div>
                    </div>

                    <h1 class="c-heading-blue -big"><?php echo $media->title(); ?></h1>

                    <div class="c-image-box">
                        <img src="<?php echo $media->thumbnail_url(); ?>" alt="<?php echo $media->thumbnail_alt(); ?>">
                    </div>

                    <div class="c-lead-text -left">
                        <p><?php echo $media->excerpt(); ?></p>
                    </div>

                    <div class="c-free-area">
                        <?php echo $media->content(); ?>
                    </div>

                    <div class="c-btn-wrap -vertical -large-top-margin">
                        <a href="/jobs/search" class="c-basic-btn -job-search -w480">お仕事を探す</a>
                        <a href="/jobs/referral" class="c-basic-btn -arrow-r -w480">エントリー</a>
                    </div>

                    <?php if (!empty($occupation_slugs)) : ?>
                        <?php
                        $job_query = new WP_Query(array(
                            'post_type' => 'cpt_job',
                            'posts_per_page' => 10,
                            'tax_query' => array(
                                array(
                                    'taxonomy' => 'tax_job_occupation',
                                    'field'    => 'slug',
                                    'terms'    => $occupation_slugs,
                                ),
                            ),
                        ));
                        ?>
                        <?php if ($job_query->have_posts()) : ?>
                            <?php $job_posts = $job_query->posts; ?>
                            <section class="c-section-box">
                                <h2 class="c-heading-level3 -center">関連求人一覧</h2>
                                <div class="c-section-box__content">
                                    <div class="p-three-slider js-three-slider">
                                        <?php foreach ($job_posts as $post): ?>
                                            <div class="p-three-slider__slide">
                                                <?php get_template_part(
                                                    'templates/_include/_parts/_media-box7',
                                                    null,
                                                    array(
                                                        'post' => $post,
                                                    ),
                                                ); ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </section>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php wp_reset_postdata(); ?>
                </div><!-- /.l-content-column__main -->

                <div class="l-content-column__bottom">

                    <nav class="p-article-navigation-wrap">
                        <div class="p-article-navigation">
                            <div class="p-article-navigation__article -prev">
                                <?php $media_previous_post = get_previous_post(true, null, 'tax_media_category'); ?>
                                <?php if ($media_previous_post): ?>
                                    <?php $media_previous = new Media($media_previous_post); ?>
                                    <a href="<?php echo $media_previous->url(); ?>"
                                        target="<?php echo $media_previous->is_target_blank() ? '_blank' : '_self'; ?>">
                                        <span>前の記事</span>
                                        <strong><?php echo $media_previous->title(); ?></strong>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div class="p-article-navigation__list">
                                <a href="<?php echo '/media/category/' . $media_category_term->slug; ?>">カテゴリ一覧</a>
                            </div>
                            <div class="p-article-navigation__article -next">
                                <?php $media_next_post = get_next_post(true, null, 'tax_media_category',); ?>
                                <?php if ($media_next_post): ?>
                                    <?php $media_next = new Media($media_next_post); ?>
                                    <a href="<?php echo $media_next->url(); ?>"
                                        target="<?php echo $media_next->is_target_blank() ? '_blank' : '_self'; ?>">
                                        <span>次の記事</span>
                                        <strong><?php echo $media_next->title(); ?></strong>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </nav>

                </div><!-- /.l-content-column__bottom -->

            </div><!-- /.l-content-column -->

            <?php
            get_template_part(
                'templates/_include/_parts/_bottom-navigation-media',
                null,
                array(
                    'category' => 'media',
                    'navBottom' => 'true'
                )
            )
            ?>
        </section>

        <div class="un_fixedBtns js_fixedBtns">
            <a class="un_fixedBtns_btn un_fixedBtns_btn__search<?php echo $occupation_label ? '' : ' un_fixedBtns_btn__min' ?>" href="<?php echo esc_url($occupation_url); ?>">
                <span class="un_fixedBtns_txt">
                    <?php if ($occupation_label): ?>
                        <?php echo esc_html($occupation_label); ?><br>
                        のお仕事を見る
                    <?php else: ?>
                        お仕事を探す
                    <?php endif; ?>
                </span>
            </a>
            <a class="un_fixedBtns_btn un_fixedBtns_btn__line<?php echo $occupation_label ? '' : ' un_fixedBtns_btn__min' ?>" href="https://liff.line.me/2007150838-ZEVKkOnk?liff_id=2007150838-ZEVKkOnk&icd=3403_incoming_detection_675">
                <span class="un_fixedBtns_txt">LINEお友だち登録</span>
            </a>
        </div>
        <!-- /.un_fixedBtn -->

        <!-- モーダル本体 -->
        <div class="un_modalMedia micromodal-slide" id="cta-modal-media" aria-hidden="true">
            <div class="un_modalMedia_overlay" tabindex="-1" data-micromodal-close>
                <div class="un_modalMedia_container" role="dialog" aria-modal="true" aria-labelledby="modal-1-title">
                    <div class="un_modalMedia_sp">
                        <a href="https://liff.line.me/2007150838-ZEVKkOnk?liff_id=2007150838-ZEVKkOnk&icd=3403_incoming_detection_675" class="un_modalMedia_sp_cont">
                            <button class="un_modalMedia_close" aria-label="閉じる" data-micromodal-close></button>
                            <div class="un_modalMedia_sp_header">
                                <img src="/assets/img/media/icon-line.png" alt="LINEアイコン">
                            </div>
                            <!-- /.un_modalMedia_sp_header -->
                            <div class="un_modalMedia_sp_body">
                                <p class="un_modalMedia_sp_txt">
                                    友だち募集中！<br>
                                    オススメ求人情報をお届けします！
                                </p>
                                <span class="un_modalMedia_sp_btn">お友だち登録をする</span>
                            </div>
                            <!-- /.un_modalMedia_sp_body -->
                        </a>
                    </div>
                    <!-- /.un_modalMedia_sp -->

                    <div class="un_modalMedia_pc">
                        <button class="un_modalMedia_close" aria-label="閉じる" data-micromodal-close></button>
                        <div class="un_modalMedia_pc_header">
                            <p class="un_modalMedia_pc_ttl">
                                WILL+
                            </p>
                        </div>
                        <!-- /.un_modalMedia_pc_header -->
                        <div class="un_modalMedia_pc_body">
                            <p class="un_modalMedia_pc_txt">
                                あなたのキャリアにプラスを<br>
                                求人サイト WILL+（ウイルタス）
                            </p>
                            <div class="un_modalMedia_pc_btn">
                                <a href="<?php echo esc_url($occupation_url); ?>">
                                    <?php if ($occupation_label): ?>
                                        <?php echo esc_html($occupation_label); ?>の<br>
                                        お仕事を見る
                                    <?php else: ?>
                                        お仕事を探す
                                    <?php endif; ?>
                                </a>
                            </div>
                            <!-- /.un_modalMedia_pc_btn -->
                        </div>
                        <!-- /.un_modalMedia_pc_body -->
                    </div>
                    <!-- /.un_modalMedia_pc -->
                </div>
                <!-- /.un_modalMedia_container -->
            </div>
            <!-- /.un_modalMedia_overlay -->
        </div>
        <!-- /.un_modalMedia -->
    </main>

    <?php
    get_template_part('templates/_include/_footer');
    ?>
</body>

</html>