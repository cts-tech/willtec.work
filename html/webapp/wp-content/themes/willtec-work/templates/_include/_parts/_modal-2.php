<?php
$initial_area_slugs = $args['initial_area_slugs'] ?? array();

$job_area_terms = array();
$parent_terms_query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_job_area',
        'hide_empty' => false,
        'parent' => 0,
    ),
);
$parent_selected_index = -1;
foreach ($parent_terms_query->get_terms() as $i => $parent_term) {
    $child_terms_query = new WP_Term_Query(
        array(
            'taxonomy' => 'tax_job_area',
            'hide_empty' => false,
            'parent' => $parent_term->term_id,
        ),
    );
    $child_terms = array();
    foreach ($child_terms_query->get_terms() as $child_term) {
        $child_terms[] = array(
            'term_id' => $child_term->term_id,
            'slug' => $child_term->slug,
            'name' => $child_term->name,
            'count' => $child_term->count,
            'checked' => in_array($parent_term->slug, $initial_area_slugs) || in_array($child_term->slug, $initial_area_slugs),
        );
    }
    $job_area_terms[] = array(
        'term_id' => $parent_term->term_id,
        'slug' => $parent_term->slug,
        'name' => $parent_term->name,
        'count' => $parent_term->count,
        'checked' => in_array($parent_term->slug, $initial_area_slugs),
        'child_terms' => $child_terms,
    );

    if ($parent_selected_index === -1 &&
        (in_array($parent_term->slug, $initial_area_slugs) || count(array_filter($child_terms, fn($v) => $v['checked'])) > 0)) {
        $parent_selected_index = $i;
    }
}
if ($parent_selected_index === -1) {
    $parent_selected_index = 0;
}
?>
<!-- 勤務地モーダル -->
<section class="p-select-modal" id="modal-2">
    <button type="button" class="p-select-modal__close-btn js-select-modal-close js-select-jobs-text-btn"><span
                class="u-text-hidden">閉じる</span></button>
    <div class="p-select-modal__heading">勤務地を選択してください。</div>
    <div class="p-select-modal__tab-area">
        <div class="p-select-tab-area js-tab">

            <div class="p-select-tab-area__tabs">
                <ul class="p-select-tab-list" role="tablist">
                    <?php foreach ($job_area_terms as $i => $v): ?>
                        <li>
                            <button type="button" class="p-select-tab-list__btn" role="tab"
                                    aria-selected="<?php echo $i == $parent_selected_index ? 'true' : 'false'; ?>"
                                    aria-controls="<?php echo 'areas-panel-' . ($i + 1) ?>"
                                    id="<?php echo 'areas-tab-' . ($i + 1) ?>" tabindex="<?php echo $i == 0 ?? -1; ?>">
                                <span><?php echo $v['name']; ?></span>
                                <span class="c-select-icon <?php
                                if ($v['checked'] || count(array_filter($v['child_terms'], fn($v) => $v['checked'])) > 0) {
                                    echo 'is-show';
                                } ?>">選択中</span>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="p-select-tab-area__contents">
                <?php foreach ($job_area_terms as $i => $v): ?>
                    <div class="p-select-tab" id="<?php echo 'areas-panel-' . ($i + 1); ?>" role="tabpanel" tabindex="0"
                         aria-labelledby="<?php echo 'areas-tab-' . ($i + 1); ?>" <?php echo $i != $parent_selected_index ? 'hidden' : '' ?>>
                        <ul class="p-checkbox-list">
                            <li>
                                <label class="c-input-checkbox -bold">
                                    <input type="checkbox" class="c-input-checkbox__input js-checked-all"
                                           name="area_parent_slugs[]"
                                           value="<?php echo $v['slug']; ?>"
                                           data-name="<?php echo $v['name']; ?>"
                                        <?php echo $v['checked'] ? 'checked' : '' ?>
                                    >
                                    <span class="c-input-checkbox__text"><span><?php echo $v['name']; ?></span><span
                                                class="c-blue-text"><?php echo $v['count']; ?>件</span></span>
                                </label>

                                <ul class="p-checkbox-list js-checked-all-area">
                                    <?php foreach ($v['child_terms'] as $v2): ?>
                                        <li>
                                            <label class="c-input-checkbox">
                                                <input type="checkbox" class="c-input-checkbox__input"
                                                       name="area_slugs[]"
                                                       value="<?php echo $v2['slug']; ?>"
                                                       data-name="<?php echo $v2['name']; ?>"
                                                    <?php echo $v2['checked'] ? 'checked' : '' ?>
                                                    <?php echo $v['checked'] ? 'data-all-checks="true"' : ''; ?>
                                                >
                                                <span class="c-input-checkbox__text"><span><?php echo $v2['name']; ?></span><span
                                                            class="c-blue-text"><?php echo $v2['count']; ?>件</span></span>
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
            <p class="c-result-number">条件に合うお仕事<span><span class="js-result-count-load-label c-result-number__small">000</span>件</span></p>
        </div>
    </div>
</section>
<!-- /勤務地モーダル -->