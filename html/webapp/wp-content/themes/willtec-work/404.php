<?php
$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '404 Not Found',
);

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
                        'name' => '404 Not Found',
                    ),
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
        <div class="c-page-header -about">
            <h1 class="c-page-header__heading">404 Not Found</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li>404 Not Found</li>
            </ul>
        </div>

        <section class="c-section-box">
            <h2 class="c-heading-level3 -center">お探しのページが見つかりませんでした。<br>404 Not Found</h2>
            <div class="c-section-box__content">
                <div class="c-lead-text -sp-left">
                    <p>ご指定のページは見つかりませんでした。すでに削除されたか、アドレスが間違っている可能性がございます。<br>ページをブックマーク登録されていた方は、お手数ですがブックマークの変更をお願いいたします。</p>
                </div>
                <div class="c-btn-wrap">
                    <a href="/" class="c-basic-btn -arrow-l -w480">トップページへ戻る</a>
                </div>
            </div>
        </section>

    </section>
</main>

<?php
get_template_part('templates/_include/_footer');
?>
</body>
</html>
