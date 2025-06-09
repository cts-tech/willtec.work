<?php
require_once locate_template('models/model.willtec-work.feature.php');
$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'サイトマップ'
);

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
        );
    }
    $job_area_terms[] = array(
        'term_id' => $parent_term->term_id,
        'slug' => $parent_term->slug,
        'name' => $parent_term->name,
        'child_terms' => $child_terms,
    );
}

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

$query = new WP_Query(array(
    'post_type' => 'cpt_feature',
    'post_status' => 'publish',
    'posts_per_page' => 8,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$feature_posts = $query->get_posts();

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
                        'name' => 'サイトマップ',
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
        <div class="c-page-header -sitemap">
            <h1 class="c-page-header__heading">サイトマップ</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li>サイトマップ</li>
            </ul>
        </div>

        <div class="c-section-box">
            <div class="c-section-box__content">

                <section class="p-sitemap-section">
                    <h2 class="c-heading-blue">お仕事を探す</h2>
                    <div class="p-sitemap-section__links">
                        <a href="/jobs/search/" class="c-text-link">お仕事を詳しい条件から探す</a>
                    </div>

                    <ul class="c-columns -two-8">
                        <li>
                            <section class="p-sitemap-section -inner">
                                <h3 class="c-heading-blue -small">職種から探す</h3>
                                <div class="p-sitemap-section__links">
                                    <a href="/jobs/development/" class="c-text-link">機械・電気電子エンジニア</a>
                                    <a href="/jobs/manufacturing/" class="c-text-link">製造</a>
                                    <a href="/jobs/software/" class="c-text-link">ITエンジニア</a>
                                    <a href="/jobs/equipment/" class="c-text-link">軽作業、物流、設備管理</a>
                                    <a href="/jobs/office/" class="c-text-link">バックオフィス</a>
                                </div>
                            </section>

                            <section class="p-sitemap-section -inner">
                                <h3 class="c-heading-blue -small">勤務地から探す</h3>
                                <table class="l-footer-search-pref">
                                    <?php foreach ($job_area_terms as $term): ?>
                                        <tr>
                                            <th><?php echo $term['name'] ?></th>
                                            <td>
                                                <?php foreach ($term['child_terms'] as $child_term): ?>
                                                    <a href="<?php echo '/jobs/search/result/'. $child_term['slug'] .'/' ?>" class="c-text-link"><?php echo $child_term['name']; ?></a>
                                                <?php endforeach; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </section>
                        </li>
                        <li>
                            <section class="p-sitemap-section -inner">
                                <h3 class="c-heading-blue -small">給与から探す</h3>
                                <div class="p-sitemap-section__links">
                                    <?php foreach ($job_income_terms as $term): ?>
                                        <a href="<?php echo '/jobs/search/result/'. $term->slug . '/'; ?>" class="c-text-link"><?php echo $term->name; ?></a>
                                    <?php endforeach; ?>
                                </div>
                            </section>

                            <section class="p-sitemap-section -inner">
                                <h3 class="c-heading-blue -small">こだわり条件から探す</h3>
                                <div class="p-sitemap-section__links">
                                    <?php foreach ($job_special_terms as $term): ?>
                                        <a href="<?php echo '/jobs/search/result/'. $term->slug . '/'; ?>" class="c-text-link"><?php echo $term->name; ?></a>
                                    <?php endforeach; ?>
                                </div>
                            </section>

                            <section class="p-sitemap-section -inner">
                                <h3 class="c-heading-blue -small">特集から探す</h3>
                                <div class="p-sitemap-section__links">
                                    <?php foreach ($feature_posts as $post): ?>
                                        <?php $feature =  new Feature($post); ?>
                                        <a href="<?php echo $feature->url(); ?>"
                                           target="<?php echo $feature->is_target_blank() ? '_blank' : '_self'; ?>"
                                           class="c-text-link">
                                            <?php echo $feature->title(); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        </li>
                    </ul>
                </section>

            </div>
        </div>

        <div class="c-section-box -bg">
            <div class="c-section-box__content">

                <ul class="c-columns -two-8">
                    <li>
                        <section class="p-sitemap-section">
                            <h2 class="c-heading-blue">ウイルタスについて</h2>
                            <div class="p-sitemap-section__links">
                                <a href="/about/" class="c-text-link">ウイルタスについて トップ</a>
                                <a href="/about/merit/" class="c-text-link">ウイルテックで働くメリット</a>
                                <a href="/about/benefit/" class="c-text-link">福利厚生</a>
                                <a href="/about/housing/" class="c-text-link">社宅・寮</a>
                                <a href="/about/safety/" class="c-text-link">安全第一</a>
                                <a href="/about/employee/" class="c-text-link">請負と派遣の違い</a>
                                <a href="/about/company/" class="c-text-link">会社概要</a>
                            </div>
                        </section>

                        <section class="p-sitemap-section">
                            <h2 class="c-heading-blue">はじめての方へ</h2>
                            <div class="p-sitemap-section__links">
                                <a href="/guide/" class="c-text-link">はじめての方へ トップ</a>
                                <a href="/guide/flow/" class="c-text-link">応募の流れ</a>
                                <a href="/guide/faq/" class="c-text-link">よくあるご質問</a>
                                <a href="/guide/web-interview/" class="c-text-link">Web面談について</a>
                                <a href="/guide/interview/" class="c-text-link">常設面接会場のご案内</a>
                                <a href="/guide/terms/" class="c-text-link">利用規約</a>
                            </div>
                        </section>

                        <section class="p-sitemap-section">
                            <h2 class="c-heading-blue">お役立ちコンテンツ</h2>
                            <div class="p-sitemap-section__links">
                                <a href="/article/" class="c-text-link">お役立ちコンテンツ トップ</a>
                                <a href="/article/craftsmanship/" class="c-text-link">日本のモノづくり</a>
                                <a href="/article/glossary/" class="c-text-link">工場用語辞典</a>
                                <a href="/media/" class="c-text-link">ウイルテックコラム</a>
                            </div>
                        </section>
                    </li>
                    <li>
                        <section class="p-sitemap-section">
                            <h2 class="c-heading-blue">お問い合わせ</h2>
                            <div class="p-sitemap-section__links">
                                <a href="/contact/" class="c-text-link">お問い合わせ トップ</a>
                                <a href="/jobs/referral/" class="c-text-link">エントリーフォーム</a>
                                <a href="/jobs/resume/" class="c-text-link">履歴書送付フォーム</a>
                                <a href="/jobs/resume/input-form/" class="c-text-link">履歴書フォーム</a>
                            </div>
                        </section>

                        <section class="p-sitemap-section">
                            <h2 class="c-heading-blue">その他</h2>
                            <div class="p-sitemap-section__links">
                                <a href="/news/" class="c-text-link">お知らせ</a>
                                <a href="/sitemap/" class="c-text-link">サイトマップ</a>
                            </div>
                        </section>
                    </li>
                </ul>

            </div>
        </div>

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
