<?php
require_once locate_template('models/model.willtec-work.media.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $url = '/jobs/search/result/';
    $query_param = array();

    if (!empty($_POST['area_slugs'])) {
        if (!is_array($_POST['area_slugs'])) {
            $url .= $_POST['area_slugs'] . '/';
        } else {
            $url .= $_POST['area_slugs'][0] . '/';
            if (count($_POST['area_slugs']) > 1) {
                $query_param['area'] = implode(",", array_slice($_POST['area_slugs'], 1));
            }
        }
    }

    if (!empty($_POST['occupation_slugs'])) {
        if (!is_array($_POST['occupation_slugs'])) {
            $url .= $_POST['occupation_slugs'] . '/';
        } else {
            $url .= $_POST['occupation_slugs'][0] . '/';
            if (count($_POST['occupation_slugs']) > 1) {
                $query_param['occupation'] = implode(",", array_slice($_POST['occupation_slugs'], 1));
            }
        }
    }

    if (!empty($_POST['special_slugs'])) {
        if (!is_array($_POST['special_slugs'])) {
            $url .= $_POST['special_slugs'] . '/';
        } else {
            $url .= $_POST['special_slugs'][0] . '/';
            if (count($_POST['special_slugs']) > 1) {
                $query_param['kodawari'] = implode(",", array_slice($_POST['special_slugs'], 1));
            }
        }
    }

    if (!empty($_POST['fw_search'])) {
        if (!is_array($_POST['fw_search'])) {
            $query_param['fw_search'] = $_POST['fw_search'];
            // $url .= $_POST['fw_search'] . '/';
        } else {
            // $url .= $_POST['fw_search'][0] . '/';
            // if (count($_POST['fw_search']) > 1) {
            //     $query_param['fw_search'] = implode(",", array_slice($_POST['fw_search'], 1));
            // }
        }
    }
    $data = http_build_query($query_param);
    if (!empty($data)) {
        $url .= '?' . $data;
    }

    header("Location: ${url}");
    exit();
} else {
    $_head_args = array(
        'description' => '',
        'keywords' => '',
        'title' => 'ウイルテック',
    );

// やりたい仕事が見つかるお仕事特集
    $query = new WP_Query(array(
        'post_type' => 'cpt_feature',
        'post_status' => 'publish',
        'posts_per_page' => 8,
        'order' => 'DESC',
        'orderby' => 'modified'
    ));
    $feature_posts = $query->get_posts();

// ウイルテックコラム 転職HowTo
    $query = new WP_Query(array(
        'post_type' => 'cpt_media',
        'post_status' => 'publish',
        'tax_query' => array(
            array(
                'taxonomy' => 'tax_media_category',
                'field' => 'slug',
                'terms' => 'howto'
            )
        ),
        'posts_per_page' => 3,
        'order' => 'DESC',
        'orderby' => 'modified'
    ));
    $media_howto_posts = $query->get_posts();

    // ウイルテックコラム ウイルテックで働くひと
    $query = new WP_Query(array(
        'post_type' => 'cpt_media',
        'post_status' => 'publish',
        'tax_query' => array(
            array(
                'taxonomy' => 'tax_media_category',
                'field' => 'slug',
                'terms' => 'worker'
            )
        ),
        'posts_per_page' => 3,
        'order' => 'DESC',
        'orderby' => 'modified'
    ));
    $media_worker_posts = $query->get_posts();

    // ウイルテックコラム 採用担当のこぼれ話
    $query = new WP_Query(array(
        'post_type' => 'cpt_media',
        'post_status' => 'publish',
        'tax_query' => array(
            array(
                'taxonomy' => 'tax_media_category',
                'field' => 'slug',
                'terms' => 'talk'
            )
        ),
        'posts_per_page' => 3,
        'order' => 'DESC',
        'orderby' => 'modified'
    ));
    $media_talk_posts = $query->get_posts();

    // 出力関数
    $fn = array(
        '最終更新日' => function (): string {
            $dt = get_option('willtec_work_job_last_updated');
            return date('Y/m/d', $dt ?? time());
        },
        '求人数' => function (): int {
            return wp_count_posts('cpt_job')->publish;
        },
    );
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
</head>
<body>
<?php if ( function_exists( 'gtm4wp_the_gtm_tag' ) ) { gtm4wp_the_gtm_tag(); } ?>
<?php
get_template_part(
    'templates/_include/_header',
);
?>

<main>
    <div class="l-content-wrap">
        <div class="p-mv">
            <div class="p-mv__images">
                <!-- スライドショー -->
                <div class="p-mv__images-photo">
                    <picture>
                        <source srcset="/assets/img/top/mv_image_sp_2x.png" media="(max-width: 520px)">
                        <img src="/assets/img/top/mv_image.png" alt="">
                    </picture>
                </div>
                <!-- /スライドショー -->
            </div>
            <div class="p-mv__inner">
                <div class="p-mv__inner-2">
                    <h1 class="p-mv__lead">
                        <span>あなたのキャリアにプラスを</span><br>
                        <span>求人サイト WILL+<span>（ウイルタス）</span></span>
                    </h1>
                </div>
            </div>
        </div><!-- /.p-mv -->

        <!-- 検索エリア -->
        <form action="" method="post" class="js-result-count-load">
            <div class="p-top-search">
                <div class="p-top-search__content">
                    <div class="p-top-search__inner">
                        <div class="p-top-search__result">
                            <span class="c-update"><?php echo $fn['最終更新日'](); ?> 更新</span>
                            <p class="c-result-number">求人数
                                <span><span><?php echo $fn['求人数'](); ?></span>件</span>
                            </p>
                        </div>
                        <div class="p-top-search__wrap">
                            <div class="p-top-search__search">
                                <div class="p-top-search-field">
                                    <button type="button"
                                            class="p-top-search-field__btn js-select-modal-open js-select-modal-label"
                                            data-modal-id="modal-1" aria-label="職種を選択する" data-label="職種">職種
                                    </button>
                                </div>
                                <div class="p-top-search-field">
                                    <button type="button"
                                            class="p-top-search-field__btn js-select-modal-open js-select-modal-label"
                                            data-modal-id="modal-2" aria-label="勤務地を選択する" data-label="勤務地">勤務地
                                    </button>
                                </div>
                                <div class="p-top-search-field">
                                    <button type="button"
                                            class="p-top-search-field__btn js-select-modal-open js-select-modal-label"
                                            data-modal-id="modal-3" aria-label="こだわり条件を選択する" data-label="こだわり条件">
                                        こだわり条件
                                    </button>
                                </div>
                            </div>
                            <div class="p-top-search__search">
                                <div class="p-top-search-field -fwsearch">
                                  <input type="search" class="p-top-search-field__btn -fwsearch" name="fw_search" placeholder="フリーワード" size="30" value="" id="autoComplete" autocomplete="off" aria-controls="autoComplete_list" aria-autocomplete="both" >
                                </div>
                            </div>
                        </div>
                        <div class="p-top-search__btn">
                            <button type="submit" class="c-basic-btn -top-search">条件を指定して検索</button>
                            <div class="p-job-main-search__result-top">
                                <p class="c-result-number">条件に合うお仕事<span><span class="js-result-count-load-label c-result-number__small">000</span>件</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- モーダルエリア -->
            <div class="p-select-modal-wrap">
                <div class="c-overlay -modal"></div>

                <?php
                get_template_part(
                    'templates/_include/_parts/_modal-1',
                );
                ?>
                <?php
                get_template_part(
                    'templates/_include/_parts/_modal-2',
                );
                ?>
                <?php
                get_template_part(
                    'templates/_include/_parts/_modal-3',
                );
                ?>

            </div>
            <!-- /モーダルエリア -->

        </form>
        <!-- /検索エリア -->

        <section class="c-section-box">
            <h2 class="c-heading-level4 -center">職種から探す</h2>
            <div class="c-section-box__content -full">
                <ul class="p-jobs-thumb-link-wrap">
                    <li>
                        <a href="/jobs/development/" class="c-thumb-link -jobs1">
                            <div class="c-thumb-link__image">
                                <img src="/assets/img/top/jobs-image1_2x.png" alt="">
                            </div>
                            <div class="c-thumb-link__texts">
                                <span class="c-thumb-link__texts-text1">機械・電気電子<br>エンジニア</span>
                                <span class="c-thumb-link__texts-text2">半導体、生産技術、電気回路設計</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/jobs/manufacturing/" class="c-thumb-link -jobs2">
                            <div class="c-thumb-link__image">
                                <img src="/assets/img/top/jobs-image2_2x.png" alt="">
                            </div>
                            <div class="c-thumb-link__texts">
                                <span class="c-thumb-link__texts-text1">製造・工場</span>
                                <span class="c-thumb-link__texts-text2">機械オペレーター、組立、<br>軽作業、溶接、品質管理</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/jobs/software/" class="c-thumb-link -jobs3">
                            <div class="c-thumb-link__image">
                                <img src="/assets/img/top/jobs-image3_2x.png" alt="">
                            </div>
                            <div class="c-thumb-link__texts">
                                <span class="c-thumb-link__texts-text1">ITエンジニア</span>
                                <span class="c-thumb-link__texts-text2">システム開発、<br>インフラエンジニア、社内SE</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/jobs/equipment/" class="c-thumb-link -jobs4">
                            <div class="c-thumb-link__image">
                                <img src="/assets/img/top/jobs-image4_2x.png" alt="">
                            </div>
                            <div class="c-thumb-link__texts">
                                <span class="c-thumb-link__texts-text1">物流・設備管理</span>
                                <span class="c-thumb-link__texts-text2">ドライバー、フォークリフト<br>技能工、設備管理</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/jobs/office/" class="c-thumb-link -jobs5">
                            <div class="c-thumb-link__image">
                                <img src="/assets/img/top/jobs-image5_2x.png" alt="">
                            </div>
                            <div class="c-thumb-link__texts">
                                <span class="c-thumb-link__texts-text1">バックオフィス</span>
                                <span class="c-thumb-link__texts-text2">事務、営業、コールセンター、<br>人事、採用 等</span>
                            </div>
                        </a>
                    </li>
                    <li class="p-jobs-thumb-link-wrap__show-box">
                        <a href="/jobs/search/" class="c-thumb-link -jobs-all">
                            <div class="c-thumb-link__texts">
                                <span class="c-thumb-link__texts-text1">条件を指定して<br>お仕事を探す</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </section>

        <section class="c-section-box -bg">
            <h2 class="c-heading-level4 -center">やりたい仕事が見つかる<br class="c-only -sp">お仕事特集</h2>
            <div class="c-section-box__content -scroll">

                <div class="c-scroll-x">
                    <ul class="c-columns -four-2">
                        <?php foreach ($feature_posts as $post) : ?>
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

                <div class="c-btn-wrap">
                    <a href="/feature/" class="c-basic-btn -w480 -arrow-r">お仕事特集一覧</a>
                </div>
            </div>
        </section>

        <section class="c-section-box">
            <h2 class="c-heading-level4 -center">お役立ちコンテンツ</h2>
            <div class="c-section-box__content">
                <ul class="c-columns -three">
                    <?php if(is_array($media_howto_posts) && 0 < count($media_howto_posts)): ?>
                    <li>
                        <ul class="c-card-list">
                            <li>
                                <a href="/media/category/howto/" class="c-visual-link -howto"><span><span
                                                class="c-visual-link__label">ウイルテックコラム</span><strong
                                                class="c-visual-link__title">転職 How to</strong></span></a>
                            </li>
                            <?php foreach ($media_howto_posts as $post): ?>
                                <?php $media = new Media($post); ?>
                                <li>
                                    <a href="<?php echo $media->url(); ?>"
                                       target="<?php echo $media->is_target_blank() ? '_blank' : '_self'; ?>"
                                       class="c-thumb-box -small">
                                        <div class="c-thumb-box__image">
                                            <img src="<?php echo $media->square_thumbnail_url(); ?>" alt="<?php echo $media->thumbnail_alt(); ?>">
                                        </div>
                                        <div class="c-thumb-box__content">
                                            <div class="c-thumb-box__content-text">
                                                <?php echo $media->title(); ?>
                                            </div>
                                            <div class="c-thumb-box__content-date">
                                                <?php echo $media->modified(); ?>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <?php endif; ?>

                    <?php if(is_array($media_worker_posts) && 0 < count($media_worker_posts)): ?>
                    <li>
                        <ul class="c-card-list">
                            <li>
                                <a href="/media/category/worker/" class="c-visual-link -worker"><span><span
                                                class="c-visual-link__label">ウイルテックコラム</span><strong
                                                class="c-visual-link__title">ウイルテックで働くひと</strong></span></a>
                            </li>
                            <?php foreach ($media_worker_posts as $post) : ?>
                                <?php $media = new Media($post); ?>
                                <li>
                                    <a href="<?php echo $media->url(); ?>"
                                       target="<?php echo $media->is_target_blank() ? '_blank' : '_self'; ?>"
                                       class="c-thumb-box -small -bgcolor1">
                                        <div class="c-thumb-box__image">
                                            <img src="<?php echo $media->square_thumbnail_url(); ?>" alt="<?php echo $media->thumbnail_alt(); ?>">
                                        </div>
                                        <div class="c-thumb-box__content">
                                            <div class="c-thumb-box__content-text">
                                                <?php echo $media->title(); ?>
                                            </div>
                                            <div class="c-thumb-box__content-date">
                                                <?php echo $media->modified(); ?>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <?php endif; ?>

                    <?php if(is_array($media_talk_posts) && 0 < count($media_talk_posts)): ?>
                    <li>
                        <ul class="c-card-list">
                            <li>
                                <a href="/media/category/talk/" class="c-visual-link -talk"><span><span
                                                class="c-visual-link__label">ウイルテックコラム</span><strong
                                                class="c-visual-link__title">採用担当のこぼれ話</strong></span></a>
                            </li>
                            <?php foreach ($media_talk_posts as $post): ?>
                                <?php $media = new Media($post); ?>
                                <li>
                                    <a href="<?php echo $media->url(); ?>"
                                       target="<?php echo $media->is_target_blank() ? '_blank' : '_self'; ?>"
                                       class="c-thumb-box -small -bgcolor2">
                                        <div class="c-thumb-box__image">
                                            <img src="<?php echo $media->square_thumbnail_url(); ?>" alt="<?php echo $media->thumbnail_alt(); ?>">
                                        </div>
                                        <div class="c-thumb-box__content">
                                            <div class="c-thumb-box__content-text">
                                                <?php echo $media->title(); ?>
                                            </div>
                                            <div class="c-thumb-box__content-date">
                                                <?php echo $media->modified(); ?>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
                <div class="c-btn-wrap">
                    <a href="/article/" class="c-basic-btn -w480 -arrow-r">お役立ちコンテンツ一覧</a>
                </div>
            </div>
        </section>

        <section class="c-section-box -bg">
            <h2 class="c-heading-level4 -center">ウイルタスについて</h2>
            <div class="c-section-box__content">
                <ul class="c-columns -two">
                    <li>
                        <a href="/about/" class="c-visual-large-link -about">
                            <div class="c-visual-large-link__box">
                                <strong>ウイルタスについて</strong>
                                <span>ウイルタスは、株式会社ウイルテックが運営する公式求人サイトです。</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <ul class="c-card-list">
                            <li>
                                <a href="/guide/" class="c-card-arrow-box">
                                    <div class="c-card-arrow-box__sp-heading">
                                        はじめての方へ
                                    </div>
                                    <div class="c-card-arrow-box__image">
                                        <img src="/assets/img/top/about_photo1_2x.jpg" alt="求人応募者への説明・応対の様子">
                                    </div>
                                    <div class="c-card-arrow-box__content">
                                        <div class="c-card-arrow-box__content-heading">
                                            はじめての方へ
                                        </div>
                                        <div class="c-card-arrow-box__content-text">
                                            ウイルタスのご利用方法から応募後の流れや、よくある質問などのコンテンツをご用意しています。
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="/about/merit/" class="c-card-arrow-box">
                                    <div class="c-card-arrow-box__sp-heading">
                                        ウイルテックで働くメリット
                                    </div>
                                    <div class="c-card-arrow-box__image">
                                        <img src="/assets/img/top/about_photo2_2x.jpg" alt="ウイルテック従業員が求人応募者にウイルテックで働くメリットを説明">
                                    </div>
                                    <div class="c-card-arrow-box__content">
                                        <div class="c-card-arrow-box__content-heading">
                                            ウイルテックで働くメリット
                                        </div>
                                        <div class="c-card-arrow-box__content-text">
                                            たくさんの職場から安心して働けるように、さまざまな教育の制度と体制が整っております。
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
                                        <img src="/assets/img/top/about_photo3_2x.jpg" alt="ウイルテック従業員が企業の担当者と打ち合わせ">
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
                        </ul>
                    </li>
                </ul>
            </div>
        </section>

    </div>
</main>

<?php
get_template_part('templates/_include/_footer-top');
?>
</body>
</html>
