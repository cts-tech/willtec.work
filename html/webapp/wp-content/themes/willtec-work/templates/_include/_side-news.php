<?php
$news_category_terms = get_terms(array(
    'taxonomy' => 'tax_news_category',
    'hide_empty' => true,
));
?>
<div class="p-side-area">

    <div class="p-job-search-box">
        <h2 class="p-job-search-box__heading -tb-hide">お知らせ</h2>

        <div class="p-job-search-box__row">
            <div class="p-job-search-content -has-link">
                <div class="p-job-search-content__label">
                    <span class="p-job-search-content__label-head">カテゴリーで見る</span>
                </div>
                <div class="p-job-search-content__link">
                    <ul class="c-link-list -vertical">
                        <?php foreach ($news_category_terms as $term): ?>
                            <li><a href="<?php echo '/news/category/' . $term->slug ?>"
                                   class="c-text-link"><?php echo $term->name ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

    </div><!-- /.p-job-search-box -->

</div><!-- /.p-side-area -->
