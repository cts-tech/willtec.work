<?php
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

    if (!empty($_POST['income_slugs'])) {
        if (!is_array($_POST['income_slugs'])) {
            $url .= $_POST['income_slugs'] . '/';
        } else {
            $url .= $_POST['income_slugs'][0] . '/';
            if (count($_POST['income_slugs']) > 1) {
                $query_param['income'] = implode(",", array_slice($_POST['income_slugs'], 1));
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
        'title' => 'お仕事を探す',
    );

    $query = new WP_Term_Query(
        array(
            'taxonomy' => 'tax_job_income',
            'hide_empty' => false,
            'parent' => 0,
        ),
    );
    $job_income_terms = $query->get_terms();

    $query = new WP_Term_Query(
        array(
            'taxonomy' => 'tax_job_special',
            'hide_empty' => false,
            'parent' => 0,
        ),
    );
    $job_special_terms = $query->get_terms();

    // TODO: 条件に合う仕事件数はJSで更新されているので反映する.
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
                        'name' => 'お仕事を探す',
                    ),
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
            <h1 class="c-page-header__heading">お仕事を探す</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li>お仕事を探す</li>
            </ul>
        </div>

        <div class="c-lead-text -top-lead">
            <p>こだわりの条件を指定して<br class="c-only -sp">お仕事情報の絞り込みができます。</p>
        </div>

        <form action="" method="post" class="js-result-count-load">
            <div class="p-job-main-search-wrap">
                <div class="p-job-main-search">
                    <table class="p-job-main-search__table">
                        <tr>
                            <th>職種</th>
                            <td>
                                <div class="p-job-main-search__select">
                                    <div class="p-job-main-search__select-btn">
                                        <button type="button" class="c-white-btn -icon-plus js-select-modal-open"
                                                data-modal-id="modal-1" aria-label="職種を選択する">職種を選択する
                                        </button>
                                    </div>
                                    <div class="p-job-main-search__select-checks is-hide">

                                        <div class="p-checkbox-list2 js-modal-select-check-area"
                                             data-modal-category-area="modal-1"></div>

                                        <template id="js-modal-select-check-values">
                                            <div class="c-input-checkbox">
                                                <div class="c-input-checkbox__input" data-checked="true"></div>
                                                <span class="c-input-checkbox__text"><span
                                                            class="js-modal-select-check-label"></span></span>
                                            </div>
                                        </template>

                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>勤務地</th>
                            <td>
                                <div class="p-job-main-search__select">
                                    <div class="p-job-main-search__select-btn">
                                        <button type="button" class="c-white-btn -icon-plus js-select-modal-open"
                                                data-modal-id="modal-2" aria-label="勤務地を選択する">勤務地を選択する
                                        </button>
                                    </div>
                                    <div class="p-job-main-search__select-checks is-hide">

                                        <div class="p-checkbox-list2 js-modal-select-check-area"
                                             data-modal-category-area="modal-2"></div>

                                        <template id="js-modal-select-check-values">
                                            <div class="c-input-checkbox">
                                                <div class="c-input-checkbox__input" data-checked="true"></div>
                                                <span class="c-input-checkbox__text"><span
                                                            class="js-modal-select-check-label"></span></span>
                                            </div>
                                        </template>

                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>月収</th>
                            <td>
                                <ul class="p-checkbox-list2">
                                    <?php foreach ($job_income_terms as $term): ?>
                                        <li>
                                            <label class="c-input-checkbox">
                                                <input type="checkbox"
                                                       class="c-input-checkbox__input"
                                                       name="income_slugs[]"
                                                       value="<?php echo $term->slug; ?>"
                                                >
                                                <span class="c-input-checkbox__text"><span><?php echo $term->name; ?></span></span>
                                            </label>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <th>こだわり条件</th>
                            <td>
                                <ul class="p-checkbox-list2">
                                    <?php foreach ($job_special_terms as $term): ?>
                                        <li>
                                            <label class="c-input-checkbox">
                                                <input type="checkbox"
                                                       class="c-input-checkbox__input"
                                                       name="special_slugs[]"
                                                       value="<?php echo $term->slug; ?>"
                                                >
                                                <span class="c-input-checkbox__text"><span><?php echo $term->name; ?></span></span>
                                            </label>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <th>フリーワード</th>
                            <td>
                                <input type="search" class="c-input-textbox-fwsearch -width1" name="fw_search" placeholder="フリーワード" size="60" value="" id="autoComplete" autocomplete="off" aria-controls="autoComplete_list_1" aria-autocomplete="both">
                            </td>
                        </tr>
                    </table>

                    <!-- モーダルエリア -->
                    <div class="p-select-modal-wrap">
                        <div class="c-overlay -modal"></div>

                        <?php get_template_part('templates/_include/_parts/_modal-1'); ?>
                        <?php get_template_part('templates/_include/_parts/_modal-2'); ?>

                    </div>
                    <!-- /モーダルエリア -->

                    <div class="p-job-main-search__result">
                        <p class="c-result-number">条件に合うお仕事<span><span
                                        class="js-result-count-load-label">500</span>件</span></p>
                    </div>
                    <div class="p-job-main-search__btn">
                        <button type="submit" class="c-basic-btn -job-search -w480">指定した条件で検索</button>
                        <button type="reset" class="c-clear-btn -white js-job-search-clear">条件をクリア</button>
                    </div>
                </div>
            </div><!-- /.p-job-main-search-wrap -->
        </form>

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
