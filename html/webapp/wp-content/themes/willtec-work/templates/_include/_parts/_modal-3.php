<?php
$initial_special_slugs = $args['initial_special_slugs'] ?? array();

$job_special_terms = array();
$query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_job_special',
        'hide_empty' => false,
        'parent' => 0,
    ),
);
foreach ($query->get_terms() as $term) {
    $job_special_terms[] = array(
        'term_id' => $term->term_id,
        'slug' => $term->slug,
        'name' => $term->name,
        'checked' => in_array($term->slug, $initial_special_slugs),
    );
}
?>
<!-- こだわり条件モーダル -->
<section class="p-select-modal" id="modal-3">
    <button type="button" class="p-select-modal__close-btn js-select-modal-close js-select-jobs-text-btn"><span
                class="u-text-hidden">閉じる</span></button>
    <div class="p-select-modal__heading">こだわりの条件を選択してください。</div>
    <div class="p-select-modal__tab-area -tab-non">

        <ul class="p-checkbox-list -horizontal">
            <?php foreach ($job_special_terms as $v) : ?>
                <li>
                    <label class="c-input-checkbox -large">
                        <input type="checkbox" class="c-input-checkbox__input" name="special_slugs[]"
                               value="<?php echo $v['slug']; ?>"
                               data-name="<?php echo $v['name']; ?>"
                               <?php echo $v['checked'] ? 'checked' : ''; ?>
                        >
                        <span class="c-input-checkbox__text"><span><?php echo $v['name']; ?></span></span>
                    </label>
                </li>

            <?php endforeach; ?>
        </ul>
    </div>
    <div class="c-btn-wrap -center">
        <button type="button" class="c-basic-btn -w480 -arrow-r js-select-modal-close">決定する</button>
        <div class="p-job-main-search__result-modal">
            <p class="c-result-number">条件に合うお仕事<span><span class="js-result-count-load-label c-result-number__small">000</span>件</span></p>
        </div>
    </div>
</section>
<!-- /こだわり条件モーダル -->