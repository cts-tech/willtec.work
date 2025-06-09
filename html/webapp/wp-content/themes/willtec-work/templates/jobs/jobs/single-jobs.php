<?php
ob_start();

require_once locate_template('models/model.willtec-work.job.php');

$back_url = null;
if (!empty($_GET['backurl'])) {
    $back_url = $_GET['backurl'];
}

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'お仕事詳細'
);

global $post;
$job = new Job($post);

$cookie_recently_viewed = array();
if (isset($_COOKIE['recently_viewed'])) {
    $arr = unserialize(base64_decode($_COOKIE['recently_viewed']));
    if (is_array($arr)) {
        $cookie_recently_viewed = array_diff($arr, array($job->job_no()));
        $cookie_recently_viewed = array_values($cookie_recently_viewed);
    }
}

$recently_viewed = array_merge(array($job->job_no()), $cookie_recently_viewed);
$recently_viewed = array_slice($recently_viewed, 0, 4);

setcookie('recently_viewed', '', time() - 1, '/');
setcookie('recently_viewed', base64_encode(serialize($recently_viewed)), 0, '/');

$keep_list = array();
if (isset($_COOKIE['keep_list'])) {
    $keep_list = json_decode(base64_decode($_COOKIE['keep_list']));
}
$in_keep_list = in_array($job->job_no(), $keep_list);

// 関連の求人（勤務地、職種が一致する案件）
$area_terms = get_the_terms($post, 'tax_job_area');
$occupation_terms = get_the_terms($post, 'tax_job_occupation');
$query = new WP_Query(
    array(
        'post_type' => 'cpt_job',
        'post_status' => 'publish',
        'tax_query' => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'tax_job_area',
                'field' => 'term_id',
                'terms' => is_array($area_terms)
                    ? array_column(array_filter($area_terms, fn($v) => $v->parent !== 0), 'term_id')
                    : array(),
                'operation' => 'IN',
            ),
            array(
                'taxonomy' => 'tax_job_occupation',
                'field' => 'term_id',
                'terms' => is_array($occupation_terms)
                    ? array_column(array_filter($occupation_terms, fn($v) => $v->parent !== 0), 'term_id')
                    : array(),
                'operation' => 'IN',
            )
        ),
        'orderby' => 'modified',
        'order' => 'ASC',
    )
);
$job_related_posts = $query->get_posts();

// 最近見たお仕事
$query = new WP_Query(
    array(
        'post_type' => 'cpt_job',
        'post_status' => 'publish',
        'post_name__in' => $recently_viewed
    )
);
$job_recently_viewed_posts = $query->get_posts();

$fn = array(
    'is_display_campaign_section' => function () use ($job): bool {
        return !empty($job->_h('キャンペーン'));
    },
    'is_display_interview_section' => function () use ($job): bool {
        return (!empty($job->_h("社員インタビュー1")) || !empty($job->_h("インタビュー画像1"))) ||
            (!empty($job->_h("社員インタビュー2")) || !empty($job->_h("インタビュー画像2"))) ||
            (!empty($job->_h("社員インタビュー3")) || !empty($job->_h("インタビュー画像3"))) ||
            (!empty($job->_h("社員インタビュー4")) || !empty($job->_h("インタビュー画像4")));
    },
    'is_display_interview' => function (int $i) use ($job): bool {
        return !empty($job->_h(sprintf("社員インタビュー%d", $i))) ||
            !empty($job->_h(sprintf("インタビュー画像%d", $i)));
    },
);

$area_terms = get_the_terms(get_the_ID(), 'tax_job_area');
$occupation_terms = get_the_terms(get_the_ID(), 'tax_job_occupation');

$area_children = reset(array_filter($area_terms ?: [], function($term) {return $term->parent != 0;}));
$occupation_children = reset(array_filter($occupation_terms ?: [], function($term) {return $term->parent != 0;}));

?>
<!DOCTYPE html>
<html lang="ja">
<head>
<script type="text/javascript">
    var dataLayer = dataLayer || [];
    dataLayer.push({
        'PageType': 'Productpage',
        'HashedEmail': "", 
        'ProductID': 'job_no',
        'WjobNo': 'JobNo_TranID',
    });
</script>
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
                        'name' => 'お仕事No.' . $job->job_no(),
                    )
                )
            )
        ) .
        '</script>';
    ?>
    <?php echo
        '<script type="application/ld+json">' .
        $job->structured_data() .
        '</script>';
    ?>
</head>
<body>
<?php if ( function_exists( 'gtm4wp_the_gtm_tag' ) ) { gtm4wp_the_gtm_tag(); } ?>
<?php get_template_part('templates/_include/_header'); ?>

<main>
    <section class="l-content-wrap">
        <div class="c-page-header -jobs-jobs">
            <span class="c-page-header__label">お仕事No.<span
                        class="c-page-header__label-no"><?php echo $job->_h('お仕事No'); ?></span> <span
                        class="c-page-header__label-date">更新日<?php echo $job->_h('更新日'); ?></span></span>
            <h1 class="c-page-header__heading -small"><?php echo $job->_h('お仕事紹介'); ?></h1>
        </div>
        <div class="c-topic-path">
        <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/jobs/search/">お仕事を探す</a></li>
                <li><a href="/jobs/search/result/<?= $area_children->slug ?>/"><?= $area_children->name ?></a></li>
                <li><a href="/jobs/search/result/<?= $area_children->slug ?>/<?= $occupation_children->slug ?>/"><?= $occupation_children->name ?></a></li>
                <li>お仕事No.<?php echo $job->_h('お仕事No'); ?> <?php echo $job->_h('タイトル'); ?></li>
            </ul>
        </div>
        <div class="c-section-box">
            <div class="c-section-box__content">
                <div class="p-detail-box -wide">
                    <section class="c-section-box -pd-small">
                        <h2 class="c-heading-fukidashi"><?php echo $job->_h('タイトル'); ?></h2>
                    </section>
                    <section class="c-section-box -pd-small">
                        <table class="c-basic-table -pad-small">
                            <tr>
                                <th>仕事内容</th>
                                <td><?php echo $job->_h('仕事内容'); ?></td>
                            </tr>
                            <tr>
                                <th>職種</th>
                                <td><?php echo $job->_h('職種'); ?></td>
                            </tr>
                            <tr>
                                <th>給与</th>
                                <td><?php echo $job->_h('給与'); ?></td>
                            </tr>
                        </table>
                    </section>
       
                    <div class="c-section-box c-only -sp px-0">
                        <div class="p-entry-sp-area -pd0">

                            <span class="p-entry-sp-area__label">お仕事No.<span class="p-entry-sp-area__label-no"><?php echo $job->_h('お仕事No'); ?></span></span>

                            <a href="<?php echo $job->apply_url(); ?>" class="c-basic-btn p-entry-sp-area__btn -btn5">
                                <span class="c-basic-btn__small-text">＼かんたん30秒／</span><br>Webで応募<br><span class="c-basic-btn__small-text v-a">24時間受付</span></span>
                            </a>
                            <a href="tel:0120-596-788" class="c-basic-btn p-entry-sp-area__btn -btn2">
                                <span>電話で応募 <br><span class="c-basic-btn__tel-number">0120-596-788</span><br><span
                                            class="c-basic-btn__small-text">受付時間 9:00〜22:00（土日祝 9:00〜20:00）</span></span>
                            </a>
                            <button type="button"
                                    id="<?php echo $job->job_no(); ?>"
                                    class="c-white-btn -icon-star js-star-btn p-entry-sp-area__btn -btn3  <?php echo $in_keep_list ? 'is-active' : ''; ?>">
                                <?php echo $in_keep_list ? '気になる解除' : '気になる'; ?>
                            </button>
                            <!-- <a href="<?php echo $back_url ?? '/jobs/search/result'; ?>" class="c-white-btn -arrow-l p-entry-sp-area__btn -btn4">一覧に戻る</a> -->
                        </div>
                    </div>

                    <?php if ($fn['is_display_campaign_section']()) : ?>
                        <section class="c-campaign-tag-box -bg">
                            <h2 class="c-campaign-tag-box__heading">キャンペーン</h2>
                            <div class="c-campaign-tag-box__text">
                                <p><?php echo $job->_h('キャンペーン'); ?></p>
                            </div>
                        </section>
                    <?php endif; ?>

                    <section class="c-section-box -pd-small">
                        <ul class="p-detail-box__swap c-columns -two-5">
                            <li>
                                <div>
                                    <div class="c-image-box -swap1">
                                        <img src="<?php echo $job->_h('写真1'); ?>" alt="">
                                    </div>

                                    <div class="c-point-gray-box -swap2">
                                        <div class="c-point-gray-box__content">
                                            <p><?php echo $job->_h('Point'); ?></p>
                                        </div>
                                    </div>
                                    <div class="c-only -tabsp -swap3">
                                        <ul class="c-columns -two-7">
                                            <li>
                                                <div class="c-image-box">
                                                    <img src="<?php echo $job->_h('写真2'); ?>" alt="">
                                                </div>
                                            </li>
                                            <li>
                                                <div class="c-image-box">
                                                    <img src="<?php echo $job->_h('写真3'); ?>" alt="">
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <h2 class="c-heading-blue">ここがポイント</h2>
                                <div class="c-normal-text">
                                    <?php echo $job->_h('ここがポイント'); ?>
                                </div>

                                <div class="c-only -tabpc">
                                    <ul class="c-columns -two-7">
                                        <li>
                                            <div class="c-image-box">
                                                <img src="<?php echo $job->_h('写真2'); ?>" alt="">
                                            </div>
                                        </li>
                                        <li>
                                            <div class="c-image-box">
                                                <img src="<?php echo $job->_h('写真3'); ?>" alt="">
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </section>

                    <section class="c-section-box -pd-small">
                        <h2 class="c-heading-blue">募集要項</h2>
                        <table class="c-basic-table -pad-small">
                            <tr>
                                <th>応募資格</th>
                                <td><?php echo $job->_h('応募資格'); ?></td>
                            </tr>
                            <tr>
                                <th>募集背景</th>
                                <td><?php echo $job->_h('募集背景'); ?></td>
                            </tr>
                            <tr>
                                <th>雇用形態</th>
                                <td><?php echo $job->_h('雇用形態'); ?></td>
                            </tr>
                            <tr>
                                <th>期間</th>
                                <td><?php echo $job->_h('期間'); ?></td>
                            </tr>
                            <tr>
                                <th>勤務地</th>
                                <td><?php echo $job->_h('勤務地'); ?></td>
                            </tr>
                            <tr>
                                <th>交通アクセス</th>
                                <td><?php echo $job->_h('交通アクセス'); ?></td>
                            </tr>
                            <tr>
                                <th>通勤方法</th>
                                <td><?php echo $job->_h('通勤方法'); ?></td>
                            </tr>
                            <tr>
                                <th>給与</th>
                                <td><?php echo $job->_h('給与') . $job->_h('月収例内訳'); ?></td>
                            </tr>
                            <tr>
                                <th>勤務時間</th>
                                <td><?php echo $job->_h('勤務時間'); ?></td>
                            </tr>
                            <tr>
                                <th>休日休暇</th>
                                <td><?php echo $job->_h('休日休暇'); ?>
                                </td>
                            </tr>
                            <tr>
                                <th>寮・社宅</th>
                                <td><?php echo $job->_h('寮'); ?></td>
                            </tr>
                            <tr>
                                <th>受動喫煙対策</th>
                                <td><?php echo $job->_h('受動喫煙対策'); ?></td>
                            </tr>
                            <tr>
                                <th>待遇・福利厚生・交通費</th>
                                <td><?php echo $job->_h('待遇・福利厚生・交通費'); ?></td>
                            </tr>
                            <tr>
                                <th>参考通勤エリア</th>
                                <td><?php echo $job->_h('参考通勤エリア'); ?></td>
                            </tr>
                            <tr>
                                <th>備考</th>
                                <td><?php echo $job->_h('備考'); ?></td>
                            </tr>
                            <tr>
                                <th></th>
                                <td><?php echo $job->_h('法改正_労働条件明示'); ?></td>
                            </tr>
                        </table>
                    </section>

                    <section class="c-section-box -pd-small">
                        <h2 class="c-heading-blue">こんな方もぜひご応募ください</h2>
                        <div class="c-gray-border-box">
                            <p><?php echo $job->_h('こんな方もぜひご応募ください'); ?></p>
                        </div>
                    </section>

                    <?php if ($fn['is_display_interview_section']()) : ?>
                        <section class="c-section-box -pd-small">
                            <h2 class="c-heading-blue">インタビュー</h2>
                            <ul class="c-columns -two-6">
                                <?php for ($i = 0; $i < 2; $i++) : //空li要素のため4→2に変更 ?>
                                    <?php if ($fn['is_display_interview']($i)) : ?>
                                        <li>
                                            <div class="c-profile-box">
                                                <div class="c-profile-box__image">
                                                    <img src="<?php echo $job->_h(sprintf("インタビュー画像%d", $i + 1)); ?>"
                                                         alt="">
                                                </div>
                                                <div class="c-profile-box__text">
                                                    <p><?php echo $job->_h(sprintf("社員インタビュー%d", $i + 1)); ?></p>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </ul>
                        </section>
                    <?php endif; ?>


                    <section class="c-section-box -pd-small">

                        <ul>
                            <li>
                                <div class="p-chart-box-wrap">
                                    <div class="p-chart-box">
                                        <div class="p-chart-box__label">
                                            <span>座り仕事</span>
                                            <span>立ち仕事</span>
                                        </div>
                                        <div class="p-chart-box__line <?php echo sprintf("-current%d", $job->_h('座り仕事1〜5立ち仕事')); ?>">
                                            <span>1</span>
                                            <span>2</span>
                                            <span>3</span>
                                            <span>4</span>
                                            <span>5</span>
                                        </div>
                                    </div>

                                    <div class="p-chart-box">
                                        <div class="p-chart-box__label">
                                            <span>個人作業</span>
                                            <span>ライン作業</span>
                                        </div>
                                        <div class="p-chart-box__line <?php echo sprintf("-current%d", $job->_h('個人作業1〜5ライン作業')); ?>">
                                            <span>1</span>
                                            <span>2</span>
                                            <span>3</span>
                                            <span>4</span>
                                            <span>5</span>
                                        </div>
                                    </div>

                                    <div class="p-chart-box">
                                        <div class="p-chart-box__label">
                                            <span>軽作業</span>
                                            <span>力作業</span>
                                        </div>
                                        <div class="p-chart-box__line <?php echo sprintf("-current%d", $job->_h('軽作業1〜5力作業')); ?>">
                                            <span>1</span>
                                            <span>2</span>
                                            <span>3</span>
                                            <span>4</span>
                                            <span>5</span>
                                        </div>
                                    </div>

                                    <div class="p-chart-box">
                                        <div class="p-chart-box__label">
                                            <span>落ち着きのある職場</span>
                                            <span>にぎやかな職場</span>
                                        </div>
                                        <div class="p-chart-box__line <?php echo sprintf("-current%d", $job->_h('落ち着きのある職場1〜5にぎやかな職場')); ?>">
                                            <span>1</span>
                                            <span>2</span>
                                            <span>3</span>
                                            <span>4</span>
                                            <span>5</span>
                                        </div>
                                    </div>

                                    <div class="p-chart-box">
                                        <div class="p-chart-box__label">
                                            <span>未経験歓迎</span>
                                            <span>要資格・経験</span>
                                        </div>
                                        <div class="p-chart-box__line <?php echo sprintf("-current%d", $job->_h('未経験歓迎1〜5要資格・経験')); ?>">
                                            <span>1</span>
                                            <span>2</span>
                                            <span>3</span>
                                            <span>4</span>
                                            <span>5</span>
                                        </div>
                                    </div>

                                    <div class="p-chart-box">
                                        <div class="p-chart-box__label">
                                            <span>残業少なめ</span>
                                            <span>残業多め</span>
                                        </div>
                                        <div class="p-chart-box__line <?php echo sprintf("-current%d", $job->_h('残業少なめ1〜5残業多め')); ?>">
                                            <span>1</span>
                                            <span>2</span>
                                            <span>3</span>
                                            <span>4</span>
                                            <span>5</span>
                                        </div>
                                    </div>

                                </div><!-- /.p-chart-box-wrap -->

                            </li>
                            <li class="c-only -pc">
                                <div class="c-point-gray-box -non-border">
                                    <div class="c-point-gray-box__content">
                                        <p><?php echo $job->_h('特長'); ?></p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </section>


                </div><!-- /.p-detail-box-->
            </div>
        </div>

        <div class="c-section-box c-only -sp">
            <div class="p-entry-sp-area">

                <span class="p-entry-sp-area__label">お仕事No.<span class="p-entry-sp-area__label-no"><?php echo $job->_h('お仕事No'); ?></span></span>

                <a href="<?php echo $job->apply_url(); ?>" class="c-basic-btn p-entry-sp-area__btn -btn5">
                    <span class="c-basic-btn__small-text">＼かんたん30秒／</span><br>Webで応募<br><span class="c-basic-btn__small-text v-a">24時間受付</span></span>
                </a>
                <a href="tel:0120-596-788" class="c-basic-btn p-entry-sp-area__btn -btn2">
                    <span>電話で応募 <br><span class="c-basic-btn__tel-number">0120-596-788</span><br><span
                                class="c-basic-btn__small-text">受付時間 9:00〜22:00（土日祝 9:00〜20:00）</span></span>
                </a>
                <button type="button"
                        id="<?php echo $job->job_no(); ?>"
                        class="c-white-btn -icon-star js-star-btn p-entry-sp-area__btn -btn3  <?php echo $in_keep_list ? 'is-active' : ''; ?>">
                    <?php echo $in_keep_list ? '気になる解除' : '気になる'; ?>
                </button>
                <!-- <a href="<?php echo $back_url ?? '/jobs/search/result'; ?>" class="c-white-btn -arrow-l p-entry-sp-area__btn -btn4">一覧に戻る</a> -->
            </div>
        </div>

        <section class="c-section-box -bg">
            <h2 class="c-heading-level3 -center">応募後の流れ</h2>
            <div class="c-section-box__content">
                <div class="p-oubo-flow-wrap">
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>01</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">応募</h3>
                            <p class="p-oubo-flow__content-text">Web応募フォームまたは電話から応募</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>02</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">面接日の予約</h3>
                            <p class="p-oubo-flow__content-text">
                                面接日程調整のため、0120-596-788からお電話またはメールでご連絡致します※1</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>03</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">面接</h3>
                            <p class="p-oubo-flow__content-text">Web面接も実施中！（来社・電話面接もOK）</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>04</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">入社</h3>
                            <p class="p-oubo-flow__content-text">職場見学・就業前の入社案内の後、就業※2※3</p>
                        </div>
                    </section>
                </div>

                <ol class="c-attention-list -number">
                    <li>※1 担当者の携帯電話からお電話することがございます。</li>
                    <li>※2 機密保持の関係上、見学を実施していない職場もあります。</li>
                    <li>※3 入社時期についてご希望がある場合は面接時にご相談ください。</li>
                </ol>
            </div>
        </section>

        <section class="c-section-box">
            <h2 class="c-heading-level3 -center">関連の求人</h2>
            <div class="c-section-box__content">
                <div class="p-three-slider js-three-slider">
                    <?php foreach ($job_related_posts as $post): ?>
                        <div class="p-three-slider__slide">
                            <?php
                            get_template_part(
                                'templates/_include/_parts/_media-box6',
                                null,
                                array(
                                    'post' => $post,
                                    // 'back_url' => $back_url,
                                )
                            );
                            ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="c-section-box -bg">
            <h2 class="c-heading-level4 -content">最近見たお仕事</h2>

            <div class="c-section-box__content">
                <div class="c-scroll-x">
                    <ul class="c-columns -four">
                        <?php foreach ($job_recently_viewed_posts as $post): ?>
                            <li>
                                <?php
                                get_template_part('templates/_include/_parts/_media-box4',
                                    null,
                                    array(
                                        'post' => $post,
                                        // 'back_url' => $back_url,
                                    )
                                );
                                ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>


        <!-- 応募 下部固定 -->
        <div class="p-entry-fixed-area js-entry-fixed-bottom">
            <a href="tel:0120-596-788" class="c-basic-btn p-entry-fixed-area__btn -btn1">
                <span class="p-entry-fixed-area__btn-pc">電話で応募 <span
                            class="c-basic-btn__tel-number">0120-596-788</span><br><span
                            class="c-basic-btn__small-text">受付時間 9:00〜22:00（土日祝 9:00〜20:00）</span></span>
                <span class="p-entry-fixed-area__btn-sp">電話応募</span>
            </a>
            <a href="<?php echo $job->apply_url(); ?>"
               class="c-basic-btn -arrow-r -arrow-r-center p-entry-fixed-area__btn -btn2">
                <span class="p-entry-fixed-area__btn-pc">Webで応募<br><span
                            class="c-basic-btn__small-text">24時間受付</span></span>
                <span class="p-entry-fixed-area__btn-sp">かんたん!Web応募</span>
            </a>
            <button type="button"
                    id="<?php echo $job->job_no(); ?>"
                    class="c-white-btn -icon-star js-star-btn p-entry-fixed-area__btn -btn3 <?php echo $in_keep_list ? 'is-active' : ''; ?>">
                <?php echo $in_keep_list ? '気になる解除' : '気になる'; ?>
            </button>
            <!-- <a href="<?php echo $back_url ?? '/jobs/search/result'; ?>" class="c-white-btn -arrow-l p-entry-fixed-area__btn -btn4">検索結果一覧に戻る</a> -->
        </div>
        <!-- /応募 下部固定 -->

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>