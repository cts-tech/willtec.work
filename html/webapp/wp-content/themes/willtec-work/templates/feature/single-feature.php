<?php
require_once locate_template('models/model.willtec-work.feature.php');

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'お仕事の探し方特集 詳細',
);

global $post;
$feature = new Feature($post);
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
                        'name' => 'お仕事の探し方特集',
                        'item' => home_url() . '/feature/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => $feature->title(),
                    )
                )
            )
        ) .
        '</script>';
    ?>
</head>
<body>
<?php if ( function_exists( 'gtm4wp_the_gtm_tag' ) ) { gtm4wp_the_gtm_tag(); } ?>
<?php
get_template_part(
    'templates/_include/_header',
);
?>

<main>
    <section class="l-content-wrap">
        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/feature">お仕事の探し方特集</a></li>
                <li><?php echo $feature->title(); ?></li>
            </ul>
        </div>

        <div class="c-section-box">
            <div class="c-section-box__content">

                <div class="c-image-box">
                    <img src="<?php echo $feature->thumbnail_url(); ?>" alt="<?php echo $feature->thumbnail_alt(); ?>">
                </div>

                <h1 class="c-heading-blue -center -sp-left -big"><?php echo $feature->title(); ?></h1>

                <div class="c-lead-text -sp-left">
                    <p><?php echo $feature->excerpt(); ?></p>
                </div>

                <div class="c-free-area">
                    <?php echo $feature->content(); ?>
                </div>
            </div>
        </div>

    </section>
</main>

<?php
get_template_part('templates/_include/_footer');
?>
</body>
</html>
