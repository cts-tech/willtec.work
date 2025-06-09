<?php
$open = $args['open'] ?? '';

$query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_glossary_column',
    ),
);
$glossary_column_terms = $query->get_terms();

$query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_glossary_category',
    ),
);
$glossary_category_terms = $query->get_terms();

$query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_glossary_tag',
    ),
);
$glossary_tag_terms = $query->get_terms();
?>
<div class="p-side-area">

    <div class="p-job-search-box">
        <h2 class="p-job-search-box__heading -tb-hide">工場用語辞典</h2>

        <div class="p-job-search-box__sp-top -btn-only">
            <?php if ($open === 'true') : ?>
                <button type="button"
                        class="c-basic-btn -sp-search-toggle p-job-search-box__sp-top-btn js-ac-btn js-ac-devicels-only"
                        aria-controls="side-job-search" aria-expanded="true" aria-label="閉じる" data-accopen="true">
                    条件を指定して絞り込む
                </button>
            <?php else : ?>
                <button type="button"
                        class="c-basic-btn -sp-search-toggle p-job-search-box__sp-top-btn js-ac-btn js-ac-devicels-only"
                        aria-controls="side-job-search" aria-expanded="false" aria-label="開く">条件を指定して絞り込む
                </button>
            <?php endif; ?>
        </div>

        <div class="p-job-search-box__content" id="side-job-search">
            <div class="p-job-search-box__row -tb-border-bottom">
                <div class="p-job-search-content -has-link">
                    <div class="p-job-search-content__label">
                        <span class="p-job-search-content__label-head">50音順で探す</span>
                    </div>
                    <div class="p-job-search-content__link">
                        <ul class="c-link-list">
                            <?php foreach ($glossary_column_terms as $term): ?>
                                <li><a href="<?php echo sprintf("/article/glossary/column/%s", $term->slug); ?>"
                                       class="c-text-link"><?php echo $term->name; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-job-search-box__row -tb-border-bottom">
                <div class="p-job-search-content -has-link">
                    <div class="p-job-search-content__label">
                        <span class="p-job-search-content__label-head">カテゴリーで探す</span>
                    </div>
                    <div class="p-job-search-content__link">
                        <ul class="c-link-list -vertical">
                            <?php foreach ($glossary_category_terms as $term): ?>
                                <li><a href="<?php echo sprintf("/article/glossary/category/%s", $term->slug); ?>"
                                       class="c-text-link"><?php echo $term->name; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-job-search-box__row">
                <div class="p-job-search-content -has-link">
                    <div class="p-job-search-content__label">
                        <span class="p-job-search-content__label-head">タグで探す</span>
                    </div>
                    <div class="p-job-search-content__link">
                        <ul class="c-tag-link-list">
                            <?php foreach ($glossary_tag_terms as $term): ?>
                                <li><a href="<?php echo sprintf("/article/glossary/tag/%s", $term->slug); ?>"
                                       class="c-tag-link"><?php echo $term->name; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

        </div>

    </div><!-- /.p-job-search-box -->

</div><!-- /.p-side-area -->
