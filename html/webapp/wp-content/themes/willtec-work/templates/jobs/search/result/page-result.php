<?php
ob_start();

require_once locate_template('models/model.willtec-work.job.php');

$back_url = $_SERVER["REQUEST_URI"];

$per_page = 10;
$page_no = 1;
if (!empty(get_query_var('page_no'))) {
    $page_no = get_query_var('page_no');
}

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'お仕事検索結果一覧',
);

// 検索条件（QueryParameter）
$search_params = explode('/', get_query_var('search_params'));
$search_area = explode(',', get_query_var('area'));
$search_occupation = explode(',', get_query_var('occupation'));
$search_income = explode(',', get_query_var('income'));
$search_special = explode(',', get_query_var('kodawari'));
$search_fw_search = get_query_var('fw_search');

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
$search_income_terms = get_terms(
    array(
        'taxonomy' => 'tax_job_income',
        'hide_empty' => false,
        'slug' => array_merge($search_params, $search_income),
    ),
);
$search_special_terms = get_terms(
    array(
        'taxonomy' => 'tax_job_special',
        'hide_empty' => false,
        'slug' => array_merge($search_params, $search_special),
    ),
);

// お仕事検索結果
$query = Job::get_wp_query(
    array(
        'job_area_term_ids' => array_map(fn($v) => $v->term_id, $search_area_terms),
        'job_occupation_term_ids' => array_map(fn($v) => $v->term_id, $search_occupation_terms),
        'job_income_term_ids' => array_map(fn($v) => $v->term_id, $search_income_terms),
        'job_special_term_ids' => array_map(fn($v) => $v->term_id, $search_special_terms),
        'fw_search' => $search_fw_search,
        'paged' => $page_no,
        'per_page' => $per_page,
    ),
);

$filtered_posts = $query->posts;

// Pagination
$total_posts = count($filtered_posts);
$total_pages = ceil($total_posts / $per_page);
$offset = ($page_no - 1) * $per_page;
$result_job_posts = array_slice($filtered_posts, $offset, $per_page);

$_pager_args = array(
    'count' => $total_posts,
    'page_no' => $page_no,
    'per_page' => $per_page,
);

// 最近見たお仕事（直近3件）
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

// 出力関数
$fn = array(
    'タイトル' => function () use ($search_occupation_terms, $search_area_terms, $search_income_terms, $search_special_terms): string {
        // 指定された職種、勤務地、月収、こだわり条件からタイトルを生成する.
        $occupation = count($search_occupation_terms) ? $search_occupation_terms[0]->name : '';
        $area = count($search_area_terms) ? $search_area_terms[0]->name : '';
        $income = count($search_income_terms) ? $search_income_terms[0]->name : '';
        $special = count($search_special_terms) ? $search_special_terms[0]->name : '';

        $list = array();
        if (!empty($area)) {
            $list[] = $area;
        }
        if (!empty($occupation)) {
            $list[] = $occupation;
        }
        if (!empty($income)) {
            $list[] = $income;
        }
        if (!empty($special)) {
            $list[] = $special;
        }
        $s = implode('・', $list);
        if (strlen($s)) {
            $s .= 'などの';
        }
        return $s;
    },
);

add_filter('wpseo_title', function ($title) {
    if (updateYoatSeoTitle()) :
        return updateYoatSeoTitle();
    else :
        return $title;
    endif;
});

add_filter('wpseo_opengraph_title', function ($og_title) {
    if (updateYoatSeoTitle()) :
        return updateYoatSeoTitle();
    else :
        return $og_title;
    endif;
});

?>
<!DOCTYPE html>
<html lang="ja">
<head>
<script type="text/javascript">
    var dataLayer = dataLayer || [];
    dataLayer.push({
        'PageType': 'Listingpage',
        'HashedEmail': "", 
        'ProductIDList': ['job_no']
        // 上位3点までの商品IDを実装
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
                        'name' => 'お仕事検索結果一覧',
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
        <div class="c-page-header -jobs-search">
            <span class="c-page-header__label"><?php echo $fn['タイトル'](); ?></span>
            <h1 class="c-page-header__heading">お仕事を探す</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/jobs/search/">お仕事を探す</a></li>
                <?php
                    $textEnd = "の製造業・工場求人一覧";
                    $area = count($search_area_terms) ? (count($search_area_terms) > 1 ? $search_area_terms[0]->name.'など' : $search_area_terms[0]->name) : '';
                    $areaSlug = count($search_area_terms) ? $search_area_terms[0]->slug : '';
                    $occupation = count($search_occupation_terms) ? $search_occupation_terms[0]->name : '';
                    $occupationSlug = count($search_occupation_terms) ? $search_occupation_terms[0]->slug : '';
                    $income = count($search_income_terms) ? $search_income_terms[0]->name : '';
                    $incomeSlug = count($search_income_terms) ? $search_income_terms[0]->slug : '';
                    $special = count($search_special_terms) ? $search_special_terms[0]->name : '';
                    if ($area && ($occupation || $special || $income)) {
                        echo "<li><a href='/jobs/search/result/{$areaSlug}/'>{$area}</a></li>";
                    }
                    if ($occupation && ($income || $special)) {
                        $uriArea = $areaSlug ? "{$areaSlug}/" : "";
                        echo "<li><a href='/jobs/search/result/{$uriArea}{$occupationSlug}/'>{$occupation}</a></li>";
                    }
                    if ($income && $special) {
                        $uriArea = $areaSlug ? "{$areaSlug}/" : "";
                        $uriOccupation = $occupationSlug ? "{$occupationSlug}/" : "";
                        echo "<li><a href='/jobs/search/result/{$uriArea}{$uriOccupation}{$incomeSlug}/'>{$income}</a></li>";
                    }
                    if ($special) {
                        echo "<li>{$special}{$textEnd}</li>";
                    } elseif ($income) {
                        echo "<li>{$income}{$textEnd}</li>";
                    } elseif ($occupation) {
                        echo "<li>{$occupation}{$textEnd}</li>";
                    } elseif ($area) {
                        echo "<li>{$area}{$textEnd}</li>";
                    } else {
                        echo "<li>お仕事検索結果一覧</li>";
                    }
                ?>
            </ul>
        </div>

        <div class="l-content-column">
            <div class="l-content-column__side">
                <?php get_template_part(
                    'templates/_include/_side-job-search',
                    null,
                    array(
                        'category' => '',
                        'occupation_slugs' => array_column($search_occupation_terms, 'slug'),
                        'area_slugs' => array_column($search_area_terms, 'slug'),
                        'income_slugs' => array_column($search_income_terms, 'slug'),
                        'special_slugs' => array_column($search_special_terms, 'slug'),
                        'fw_search' => $search_fw_search,
                    ),
                ); ?>
            </div><!-- /.l-content-column__side -->

            <div class="l-content-column__main">
                <?php get_template_part(
                    'templates/_include/_parts/_pager',
                    null,
                    $_pager_args,
                ); ?>

                <?php if (count($result_job_posts) === 0): ?>
                    <section class="c-section-box">
                        <h2 class="c-heading-level4 -center">入力された条件に一致するお仕事はありませんでした。</h2>
                        <div class="c-section-box__content">
                            <div class="c-lead-text -sp-left">
                                <p>お仕事検索条件を変えて、再度検索してください。<br>
                                    希望条件を増やしていただくとお仕事が見つかりやすくなります。</p>
                            </div>
                        </div>
                    </section>

                    <section class="c-section-box">
                        <h2 class="c-heading-level4 -center">ご希望のお仕事が見つからないときは</h2>
                        <div class="c-section-box__content">
                            <div class="c-lead-text -sp-left">
                                <p>ご希望のお仕事が見つからない方は、「エントリー」をいただくと、<br>当社からお仕事の提案を連絡させて頂きます。ぜひご利用ください。</p>
                            </div>
                            <div class="c-btn-wrap">
                                <a href="/jobs/referral/" class="c-basic-btn -arrow-r -w480">エントリーフォーム</a>
                            </div>
                        </div>
                    </section>
                <?php else: ?>
                    <?php foreach ($result_job_posts as $post) : ?>
                        <?php get_template_part(
                            'templates/_include/_parts/_detail-box1',
                            null,
                            array(
                                'post' => $post,
                                // 'back_url' => $back_url,
                            )
                        ); ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php get_template_part(
                    'templates/_include/_parts/_pager',
                    null,
                    $_pager_args,
                ); ?>

                <section class="c-section-box">
                    <h2 class="c-heading-level4">最近見たお仕事</h2>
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

                </section>

            </div><!-- /.l-content-column__main -->

        </div><!-- /.l-content-column -->

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>