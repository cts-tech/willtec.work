<?php
$initial_income_slugs = $args['initial_income_slugs'] ?? array();

$query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_job_income',
        'hide_empty' => false,
        'parent' => 0,
    ),
);
$job_income_terms = $query->get_terms();
?>
<!-- 月収モーダル -->
<section class="p-select-modal" id="modal-4">
    <button type="button" class="p-select-modal__close-btn js-select-modal-close js-select-jobs-text-btn"><span
                class="u-text-hidden">閉じる</span></button>
    <div class="p-select-modal__heading">月収を選択してください。</div>
    <div class="p-select-modal__tab-area -tab-non">

        <ul class="p-checkbox-list -horizontal">
            <?php foreach ($job_income_terms as $term): ?>
                <li>
                    <label class="c-input-checkbox -bold">
                        <input type="checkbox"
                               class="c-input-checkbox__input"
                               name="income_slugs[]"
                               value="<?php echo $term->slug; ?>"
                               data-name="<?php echo $term->name; ?>"
                               <?php echo in_array($term->slug, $initial_income_slugs) ? 'checked' : '' ?>
                        >
                        <span class="c-input-checkbox__text"><span><?php echo $term->name; ?></span></span>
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
<!-- /月収モーダル -->