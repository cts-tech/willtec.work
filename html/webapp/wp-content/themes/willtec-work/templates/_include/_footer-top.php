<?php
// エリア
$job_area_terms = array();
$parent_terms_query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_job_area',
        'hide_empty' => false,
        'parent' => 0,
    ),
);
foreach ($parent_terms_query->get_terms() as $parent_term) {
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
        );
    }
    $job_area_terms[] = array(
        'term_id' => $parent_term->term_id,
        'slug' => $parent_term->slug,
        'name' => $parent_term->name,
        'count' => $parent_term->count,
        'child_terms' => $child_terms,
    );

}

// 職種
$job_occupation_terms = array();
$query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_job_occupation',
        'hide_empty' => false,
        'parent' => 0,
    ),
);
foreach ($query->get_terms() as $term) {
    $job_occupation_terms[] = array(
        'term_id' => $term->term_id,
        'slug' => $term->slug,
        'name' => $term->name,
    );
}

// 月収
$job_income_terms = array();
$query = new WP_Term_Query(
    array(
        'taxonomy' => 'tax_job_income',
        'hide_empty' => false,
        'parent' => 0,
    ),
);
foreach ($query->get_terms() as $term) {
    $job_income_terms[] = array(
        'term_id' => $term->term_id,
        'slug' => $term->slug,
        'name' => $term->name,
    );
}

// こだわり条件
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
    );
}
?>
<footer class="l-footer">
    <?php get_template_part('templates/_include/_footer-parts/_footer_tops'); ?>

    <nav class="l-footer__search">
        <div class="l-footer-search">
            <div class="l-footer-search__column">
                <dl class="l-footer-search-box">
                    <dt class="l-footer-search-box__heading">勤務地から探す</dt>
                    <dd class="l-footer-search-box__content">
                        <table class="l-footer-search-pref">
                            <?php foreach ($job_area_terms as $v_parent) : ?>
                                <tr>
                                    <th><?php echo $v_parent['name']; ?></th>
                                    <td>
                                        <?php foreach ($v_parent['child_terms'] as $v_child): ?>
                                            <a href="<?php echo 'jobs/search/result/' . $v_child['slug'] .'/'; ?>"><?php echo $v_child['name']; ?></a>
                                        <?php endforeach; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </dd>
                </dl>
            </div>
            <div class="l-footer-search__column">
                <dl class="l-footer-search-box">
                    <dt class="l-footer-search-box__heading">職種から探す</dt>
                    <dd class="l-footer-search-box__content">
                        <ul class="c-tag-link-list">
                            <?php foreach ($job_occupation_terms as $term): ?>
                                <li><a href="<?php echo 'jobs/search/result/' . $term['slug'] .'/'; ?>"
                                       class="c-tag-link"><?php echo $term['name']; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </dd>
                </dl>
                <dl class="l-footer-search-box">
                    <dt class="l-footer-search-box__heading">月収から探す</dt>
                    <dd class="l-footer-search-box__content">
                        <ul class="c-tag-link-list">
                            <?php foreach ($job_income_terms as $term): ?>
                                <li><a href="<?php echo 'jobs/search/result/' . $term['slug'] .'/'; ?>"
                                       class="c-tag-link"><?php echo $term['name']; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </dd>
                </dl>
                <dl class="l-footer-search-box">
                    <dt class="l-footer-search-box__heading">こだわり条件から探す</dt>
                    <dd class="l-footer-search-box__content">
                        <ul class="c-tag-link-list">
                            <?php foreach ($job_special_terms as $term): ?>
                                <li><a href="<?php echo 'jobs/search/result/' . $term['slug'] .'/'; ?>"
                                       class="c-tag-link"><?php echo $term['name']; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </dd>
                </dl>
            </div>
        </div>
    </nav>

    <?php get_template_part('templates/_include/_footer-parts/_footer_bottoms'); ?>
</footer>

<?php wp_footer(); ?>