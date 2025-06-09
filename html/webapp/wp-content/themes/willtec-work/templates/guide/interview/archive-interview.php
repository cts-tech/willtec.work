<?php
ob_start();

require_once locate_template('models/model.willtec-work.interview.php');

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '常設面接会場のご案内',
);

// 常設面接会場-エリア取得（登録済みの親項目のみ）
$query = new WP_Term_Query(
        array(
            'taxonomy' => 'tax_interview_area',
            'parent' => 0,
        ),
);
$area_terms = array_values($query->get_terms());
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
                        'name' => 'はじめての方へ',
                        'item' => home_url() . '/guide/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => '常設面接会場のご案内',
                    )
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
        <div class="c-page-header -guide-interview">
            <h1 class="c-page-header__heading">常設面接会場のご案内</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/guide/">はじめての方へ</a></li>
                <li>常設面接会場のご案内</li>
            </ul>
        </div>

        <div class="c-lead-text -top-lead -sp-left">
            <p>全国の常設面接会場についてご案内いたします。<br>
                Web面接も行っておりますので、Web面接ご希望の方は<a href="/guide/web-interview/"
                                                      class="c-text-link">「Web面接について」ページ</a>をご確認ください。</p>
        </div>

        <div class="c-page-navigation">
            <?php $n = 1; ?>
            <?php foreach ($area_terms as $term): ?>
                <a href="#area<?php echo $n++; ?>" class="c-page-navigation__link js-anchor-scroll">
                    <?php echo $term->name; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php $n = 1; ?>
        <?php foreach ($area_terms as $term): ?>
            <section class="c-section-box" id="area<?php echo $n++; ?>">
                <div class="c-section-box__content">
                    <h2 class="c-heading-blue -big"><?php echo $term->name; ?></h2>

                    <div class="c-border-section">
                        <ul class="c-columns -two-8">
                            <?php
                            $query = new WP_Query(
                                array(
                                    'post_type' => 'cpt_interview',
                                    'post_status' => 'publish',
                                    'tax_query' => array(
                                        array(
                                            'taxonomy' => 'tax_interview_area',
                                            'field' => 'slug',
                                            'terms' => $term->slug
                                        )
                                    ),
                                )
                            );
                            $interview_posts = $query->get_posts();
                            ?>
                            <?php foreach ($interview_posts as $post): ?>
                                <?php $interview = new Interview($post); ?>
                                <li>
                                    <section class="p-map-text">
                                        <h3 class="c-heading-level4"><?php echo $interview->title(); ?></h3>
                                        <div class="p-map-text__text">
                                            <p>〒<?php echo $interview->zip_code(); ?><br>
                                                <?php echo $interview->address(); ?></p>
                                        </div>
                                        <?php if ($interview->is_visible_transportation()): ?>
                                        <dl class="p-map-text__traffic">
                                            <dt>各種公共交通機関でお越しの方</dt>
                                            <dd><?php echo $interview->transportation_guide(); ?></dd>
                                        </dl>
                                        <?php endif; ?>

                                        <?php if ($interview->is_visible_vehicle()): ?>
                                        <dl class="p-map-text__traffic">
                                            <dt>お車でお越しの方</dt>
                                            <dd><?php echo $interview->vehicle_guide(); ?></dd>
                                        </dl>
                                        <?php endif; ?>
                                    </section>
                                </li>
                                <li>
                                    <div class="p-map-box">
                                        <iframe src="<?php echo $interview->google_map_url(); ?>"
                                                width="600" height="337" style="border:0;" allowfullscreen=""
                                                loading="lazy"
                                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-guide',
            null,
            array(
                'category' => 'interview',
            ),
        ); ?>

        <?php get_template_part('templates/_include/_parts/_contact-navigation'); ?>

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
