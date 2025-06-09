<?php
$initial_occupation_slugs = $args['initial_occupation_slugs'] ?? array();

$job_occupation_terms = array();
$parent_terms_query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_job_occupation',
        'hide_empty' => false,
        'parent' => 0,
    ),
);
$parent_selected_index = -1;
foreach ($parent_terms_query->get_terms() as $i => $parent_term) {
    $child_terms_query = new WP_Term_Query(
        array(
            'taxonomy' => 'tax_job_occupation',
            'parent' => $parent_term->term_id,
            'order' => 'DESC',
            'orderby' => 'count',
        ),
    );
    $child_terms = array();
    foreach ($child_terms_query->get_terms() as $child_term) {
        $child_terms[] = array(
            'term_id' => $child_term->term_id,
            'slug' => $child_term->slug,
            'name' => $child_term->name,
            'count' => $child_term->count,
            'checked' => in_array($parent_term->slug, $initial_occupation_slugs) || in_array($child_term->slug, $initial_occupation_slugs),
        );
    }
    // 件数が多い順にソート
    uasort($child_terms, function($v1, $v2) {
        return $v2['count'] - $v1['count'];
    });

    $job_occupation_terms[] = array(
        'term_id' => $parent_term->term_id,
        'slug' => $parent_term->slug,
        'name' => $parent_term->name,
        'count' => $parent_term->count,
        'checked' => in_array($parent_term->slug, $initial_occupation_slugs),
        'child_terms' => $child_terms,
    );

    if ($parent_selected_index === -1 &&
        (in_array($parent_term->slug, $initial_occupation_slugs) || count(array_filter($child_terms, fn($v) => $v['checked'])) > 0)) {
        $parent_selected_index = $i;
    }
}
if ($parent_selected_index === -1) {
    $parent_selected_index = 0;
}
?>
<!-- 職種モーダル -->
<section class="p-select-modal" id="modal-1">
    <button type="button" class="p-select-modal__close-btn js-select-modal-close js-select-jobs-text-btn"><span
                class="u-text-hidden">閉じる</span></button>
    <div class="p-select-modal__heading">職種を選択してください。</div>
    <div class="p-select-modal__tab-area">

        <div class="p-select-tab-area js-tab">

            <div class="p-select-tab-area__tabs">
                <ul class="p-select-tab-list" role="tablist">
                    <?php foreach ($job_occupation_terms as $i => $v_parent) : ?>
                        <li>
                            <button type="button" class="p-select-tab-list__btn" role="tab"
                                    aria-selected="<?php echo $i == $parent_selected_index ? 'true' : 'false'; ?>"
                                    aria-controls="<?php echo 'jobs-panel-' . ($i + 1); ?>"
                                    id="<?php echo 'jobs-tab-' . ($i + 1); ?>"
                                    tabindex="<?php echo $i == 0 ?? -1; ?>">
                                <span><?php echo $v_parent['name']; ?></span>
                                <span class="c-select-icon <?php
                                if ($v_parent['checked'] || count(array_filter($v_parent['child_terms'], fn($v) => $v['checked'])) > 0) {
                                    echo 'is-show';
                                }?>">選択中</span>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="p-select-tab-area__contents">
                <?php foreach ($job_occupation_terms as $i => $v_parent): ?>
                    <div class="p-select-tab" id="<?php echo 'jobs-panel-' . ($i + 1); ?>" role="tabpanel" tabindex="0"
                         aria-labelledby="<?php echo 'jobs-tab-' . ($i + 1); ?>" <?php echo $i != $parent_selected_index ? 'hidden' : ''; ?>>
                        <ul class="p-checkbox-list">
                            <li>
                                <label class="c-input-checkbox -bold">
                                    <input type="checkbox" class="c-input-checkbox__input js-checked-all"
                                           name="occupation_parent_slugs[]"
                                           value="<?php echo $v_parent['slug']; ?>"
                                           data-name="<?php echo $v_parent['name']; ?>"
                                        <?php echo $v_parent['checked'] ? 'checked' : '' ?>
                                    >
                                    <span class="c-input-checkbox__text"><span><?php echo $v_parent['name']; ?></span><span
                                                class="c-blue-text"><?php echo $v_parent['count']; ?>件</span></span>
                                </label>

                                <ul class="p-checkbox-list js-checked-all-area">
                                    <?php foreach ($v_parent['child_terms'] as $v_child): ?>
                                        <li>
                                            <label class="c-input-checkbox">
                                                <input type="checkbox" class="c-input-checkbox__input"
                                                       name="occupation_slugs[]"
                                                       value="<?php echo $v_child['slug']; ?>"
                                                       data-name="<?php echo $v_child['name']; ?>"
                                                    <?php echo $v_child['checked'] ? 'checked' : '' ?>
                                                    <?php echo $v_parent['checked'] ? 'data-all-checks="true"' : ''; ?>
                                                >
                                                <span class="c-input-checkbox__text"><span><?php echo $v_child['name']; ?></span><span
                                                            class="c-blue-text"><?php echo $v_child['count']; ?>件</span></span>
                                            </label>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div><!-- /.p-select-tab-area -->

    </div>
    <div class="c-btn-wrap -center">
        <button type="button" class="c-basic-btn -w480 -arrow-r js-select-modal-close">決定する</button>
        <div class="p-job-main-search__result-modal">
            <p class="c-result-number">条件に合うお仕事<span><span class="js-result-count-load-label">000</span>件</span></p>
        </div>
    </div>
</section>
<!-- /職種モーダル -->