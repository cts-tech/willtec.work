<?php
require_once locate_template('models/model.willtec-work.job.php');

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
    $category = $args['category'] ?? '';
    $occupation_slugs = $args['occupation_slugs'] ?? array();
    $area_slugs = $args['area_slugs'] ?? array();
    $income_slugs = $args['income_slugs'] ?? array();
    $special_slugs = $args['special_slugs'] ?? array();
    $fw_search = $args['fw_search'] ?? '';

    $initial_occupation_terms = array();
    $initial_area_terms = array();
    $initial_income_terms = array();
    $initial_special_terms = array();

    $query = new WP_Term_Query(
        array(
            'taxonomy' => 'tax_job_occupation',
            'hide_empty' => false,
            'parent' => 0,
        )
    );
    $occupation_parent_terms = $query->get_terms();
    foreach ($occupation_parent_terms as $term) {
        $query = new WP_Term_Query(
            array(
                'taxonomy' => 'tax_job_occupation',
                'parent' => $term->term_id,
            )
        );
        $occupation_child_terms = $query->get_terms();

        if (in_array($term->slug, $occupation_slugs)) {
            $initial_occupation_terms[] = $term;
        } else {
            if (count($occupation_child_terms) > 0) {
                $is_exists_all = true;
                $tmp_terms = array();
                foreach ($occupation_child_terms as $child_term) {
                    if (in_array($child_term->slug, $occupation_slugs)) {
                        $tmp_terms[] = $child_term;
                    } else {
                        $is_exists_all = false;
                    }
                }
                if ($is_exists_all) {
                    if (!in_array($term, $initial_occupation_terms)) {
                        $initial_occupation_terms[] = $term;
                    }
                } else {
                    $initial_occupation_terms = array_merge($initial_occupation_terms, $tmp_terms);
                }
            }
        }
    }

    $query = new WP_Term_Query(
        array(
            'taxonomy' => 'tax_job_area',
            'hide_empty' => false,
            'parent' => 0,
        )
    );
    $area_parent_terms = $query->get_terms();
    foreach ($area_parent_terms as $term) {
        $query = new WP_Term_Query(
            array(
                'taxonomy' => 'tax_job_area',
                'hide_empty' => false,
                'parent' => $term->term_id,
            )
        );
        $area_child_terms = $query->get_terms();

        if (in_array($term->slug, $area_slugs)) {
            $initial_area_terms[] = $term;
        } else {
            if (count($area_child_terms) > 0) {
                $is_exists_all = true;
                $tmp_terms = array();
                foreach ($area_child_terms as $child_term) {
                    if (in_array($child_term->slug, $area_slugs)) {
                        $tmp_terms[] = $child_term;
                    } else {
                        $is_exists_all = false;
                    }
                }
                if ($is_exists_all) {
                    if (!in_array($term, $initial_area_terms)) {
                        $initial_area_terms[] = $term;
                    }
                } else {
                    $initial_area_terms = array_merge($initial_area_terms, $tmp_terms);
                }
            }
        }
    }

    $query = new WP_Term_Query(
        array(
            'taxonomy' => 'tax_job_income',
            'hide_empty' => false,
            'parent' => 0,
        )
    );
    $income_terms = $query->get_terms();
    foreach ($income_terms as $term) {
        if (in_array($term->slug, $income_slugs)) {
            $initial_income_terms[] = $term;
        }
    }

    $query = new WP_Term_Query(
        array(
            'taxonomy' => 'tax_job_special',
            'hide_empty' => false,
            'parent' => 0,
        )
    );
    $special_terms = $query->get_terms();
    foreach ($special_terms as $term) {
        if (in_array($term->slug, $special_slugs)) {
            $initial_special_terms[] = $term;
        }
    }
}
?>
<div class="p-side-area js-side-fixed">
    <form action="/jobs/search/result/" method="post" class="js-result-count-load">

        <section class="p-job-search-box -pc-layout">
            <h2 class="p-job-search-box__heading <?php echo $category; ?>">現在の検索条件</h2>
            <div class="p-job-search-box__number">
                <p class="c-result-number">条件に合うお仕事<span><span
                                class="js-result-count-load-label">000</span>件</span></p>
            </div>
        </section><!-- /.p-job-search-box -->

        <div class="p-job-search-box">
            <div class="p-job-search-box__sp-top">
                <p class="c-result-number -sp-mini">検索条件に<br>合うお仕事<span><span class="js-result-count-load-label">389</span>件</span>
                </p>
                <button type="button"
                        class="c-basic-btn -sp-search-toggle p-job-search-box__sp-top-btn js-ac-btn js-ac-devicels-only"
                        aria-controls="side-job-search" aria-expanded="false" aria-label="開く">
                    検索条件を変更
                </button>
            </div>

            <div class="p-job-search-box__content" id="side-job-search">
                <div class="p-job-search-box__row">
                    <div class="p-job-search-content">
                        <div class="p-job-search-content__label">
                            <span class="p-job-search-content__label-head">職種</span>
                            <?php if ($category == 'keeplist'): ?>
                                <span class="p-job-search-content__label-text is-hide js-modal-select-side-labels"
                                      data-modal-category-area="modal-1"></span>
                            <?php else: ?>
                                <span class="p-job-search-content__label-text js-modal-select-side-labels"
                                      data-modal-category-area="modal-1"><?php echo implode(' / ', array_column($initial_occupation_terms, 'name')); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="p-job-search-content__btn">
                            <button type="button" class="c-select-btn js-select-modal-open" data-modal-id="modal-1"
                                    aria-label="職種を選択する">選択
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-job-search-box__row">
                    <div class="p-job-search-content">
                        <div class="p-job-search-content__label">
                            <span class="p-job-search-content__label-head">勤務地</span>
                            <?php if ($category == 'keeplist'): ?>
                                <span class="p-job-search-content__label-text is-hide js-modal-select-side-labels"
                                      data-modal-category-area="modal-2"></span>
                            <?php else: ?>
                                <span class="p-job-search-content__label-text js-modal-select-side-labels"
                                      data-modal-category-area="modal-2"><?php echo implode(' / ', array_column($initial_area_terms, 'name')); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="p-job-search-content__btn">
                            <button type="button" class="c-select-btn js-select-modal-open" data-modal-id="modal-2"
                                    aria-label="勤務地を選択する">選択
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-job-search-box__row">
                    <div class="p-job-search-content">
                        <div class="p-job-search-content__label">
                            <span class="p-job-search-content__label-head">月収</span>
                            <?php if ($category == 'keeplist'): ?>
                                <span class="p-job-search-content__label-text is-hide js-modal-select-side-labels"
                                      data-modal-category-area="modal-4"></span>
                            <?php else: ?>
                                <span class="p-job-search-content__label-text js-modal-select-side-labels"
                                      data-modal-category-area="modal-4"><?php echo implode(' / ', array_column($initial_income_terms, 'name')); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="p-job-search-content__btn">
                            <button type="button" class="c-select-btn js-select-modal-open" data-modal-id="modal-4"
                                    aria-label="月収を選択する">選択
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-job-search-box__row">
                    <div class="p-job-search-content">
                        <div class="p-job-search-content__label">
                            <span class="p-job-search-content__label-head">こだわり条件</span>
                            <?php if ($category == 'keeplist'): ?>
                                <span class="p-job-search-content__label-text is-hide js-modal-select-side-labels"
                                      data-modal-category-area="modal-3"></span>
                            <?php else: ?>
                                <span class="p-job-search-content__label-text js-modal-select-side-labels"
                                      data-modal-category-area="modal-3"><?php echo implode(' / ', array_column($initial_special_terms, 'name')); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="p-job-search-content__btn">
                            <button type="button" class="c-select-btn js-select-modal-open" data-modal-id="modal-3"
                                    aria-label="こだわり条件を選択する">選択
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-job-search-box__row">
                    <div>
                      <div class="p-job-search-content__label">
                        <span class="p-job-search-content__label-head -fwsearch">フリーワード</span>
                      </div>
                      <div class="p-job-search-content__btn">
                        <input type="search" class="c-input-textbox-fwsearch -width2" name="fw_search" placeholder="フリーワード" size="40" value="<?php echo $fw_search; ?>" id="autoComplete" autocomplete="off" aria-controls="autoComplete_list_1" aria-autocomplete="both">

                      </div>
                    </div>
                </div>

                <div class="p-job-search-box__btn">
                    <button type="submit" class="c-basic-btn -job-search -sp-mini">指定した条件で検索</button>
                    <?php if ($category == ''): ?>
                        <button type="reset" class="c-clear-btn -sp-mini js-job-search-clear">条件をクリア</button>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- /.p-job-search-box -->

        <!-- モーダルエリア -->
        <div class="p-select-modal-wrap">
            <div class="c-overlay -modal"></div>

            <?php get_template_part(
                'templates/_include/_parts/_modal-1',
                null,
                array(
                    'initial_occupation_slugs' => array_column($initial_occupation_terms, 'slug'),
                )
            ); ?>
            <?php get_template_part(
                'templates/_include/_parts/_modal-2',
                null,
                array(
                    'initial_area_slugs' => array_column($initial_area_terms, 'slug'),
                )
            ); ?>
            <?php get_template_part(
                'templates/_include/_parts/_modal-3',
                null,
                array(
                    'initial_special_slugs' => array_column($initial_special_terms, 'slug'),
                )
            ); ?>
            <?php get_template_part(
                    'templates/_include/_parts/_modal-4',
                null,
                array(
                        'initial_income_slugs' => array_column($initial_income_terms, 'slug'),
                )
            ); ?>
        </div>
        <!-- /モーダルエリア -->
    </form>
</div><!-- /.p-side-area -->
