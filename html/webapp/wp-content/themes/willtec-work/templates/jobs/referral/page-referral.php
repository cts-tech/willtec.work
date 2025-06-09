<!DOCTYPE html>
<html lang="ja">
<head>
    <!--  AD EBiS CookieID取得 start-->
    <script type="text/javascript">
        window.ebis=window.ebis||[];
        ebis.push({
            argument:'JCBNu7fX',
            sync: function(td) {
                // フォームにcookie情報を格納する
                var inputId = "ebis_user_id";
                document.getElementById(inputId).value = td;
            }
        });
    </script>
    <!--  AD EBiS CookieID取得 end-->
    <script type="text/javascript">
    var products_list = [];
    products_list.push({
      id: 'job_no',
      price: 1,
      quantity: 1
    });

    var dataLayer = dataLayer || [];
    dataLayer.push({
        'PageType': 'Basketpage',
        'HashedEmail': "", 
        'ProductBasketProducts': products_list
    });
</script>

    <?php
    get_template_part(
        'templates/_include/_head',
        null,
        array(
            'description' => 'descriptionを入れます',
            'keywords' => 'keywordを入れます',
            'title' => 'エントリーフォーム',
        ),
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
                        'name' => 'お問い合わせ',
                        'item' => home_url() . '/contact/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => 'エントリーフォーム',
                    )
                )
            )
        ) .
        '</script>';
    ?>
    <script src="/assets/js/jquery.autoKana.js"></script>
    <script src="/assets/js/form.js"></script>
</head>
<body>
<?php if ( function_exists( 'gtm4wp_the_gtm_tag' ) ) { gtm4wp_the_gtm_tag(); } ?>
<?php get_template_part('templates/_include/_header'); ?>

<main>
    <section class="l-content-wrap">
        <div class="c-page-header -referral-form">
            <h1 class="c-page-header__heading">エントリーフォーム</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/contact/">お問い合わせ</a></li>
                <li>エントリーフォーム</li>
            </ul>
        </div>

        <div class="c-section-box">
            <div class="c-section-box__content">
                <?php if (have_posts()): while (have_posts()): the_post();?>
                    <?php the_content(); ?>
                <?php endwhile; endif; ?>
            </div>
        </div>

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>