<?php
ob_start();

require_once locate_template('models/model.willtec-work.faq.php');

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'Web面接について',
);

// よくあるご質問-Web面接
$query = new WP_Query(
    array(
        'post_type' => 'cpt_faq',
        'post_status' => 'publish',
        'tax_query' => array(
            array(
                'taxonomy' => 'tax_faq_category',
                'field' => 'slug',
                'terms' => 'category03'
            )
        )
    )
);
$faq_web_interview_posts = $query->get_posts();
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
                        'name' => 'Web面接について',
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
        <div class="c-page-header -guide-web-interview">
            <h1 class="c-page-header__heading">Web面接について</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/guide/">はじめての方へ</a></li>
                <li>Web面接について</li>
            </ul>
        </div>

        <div class="c-lead-text -top-lead -sp-left">
            <p>ウイルテックでは、Web面接を実施しております。</p>
        </div>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-level3 -center">Web面接の準備</h2>

                <div class="c-image-text-set -photo-right">
                    <div class="c-image-text-set__content">
                        <table class="c-basic-table">
                            <tr>
                                <th>方法</th>
                                <td>予約完了後にURLをお送りします。<br>
                                    ※アプリのダウンロード不要</td>
                            </tr>
                            <tr>
                                <th>場所</th>
                                <td>静かで安全な場所で行ってください</td>
                            </tr>
                            <tr>
                                <th>服装</th>
                                <td>対面での面接と同じ服装でお願いいたします</td>
                            </tr>
                            <tr>
                                <th>実施時間</th>
                                <td>平日 午前9時～午後6時</td>
                            </tr>
                            <tr>
                                <th>履歴書</th>
                                <td>事前に<a href="/jobs/resume/" class="c-text-link">「履歴書送付フォーム」</a>からお送りください</td>
                            </tr>
                        </table>
                        <div class="c-normal-text">
                            <p>Free
                                Wi-Fiやインターネットの電波が弱い場所では、回線が不安定になりやすく通話が困難になるおそれがありますので、できるだけ安定している環境をご用意ください。</p>
                        </div>
                    </div>
                    <div class="c-image-text-set__image">
                        <img src="/assets/img/guide/web-interview/photo1.jpg" alt="Webカメラの前で姿勢を正す応募者">
                    </div>
                </div>

            </div>
        </section>

        <section class="c-section-box -bg">
            <h2 class="c-heading-level3 -center">Web面接の流れ</h2>
            <div class="c-section-box__content">

                <div class="p-oubo-flow-wrap -three-column">
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>01</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">面接予約</h3>
                        </div>
                    </section>
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>02</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">ご連絡</h3>
                            <p class="p-oubo-flow__content-text">弊社よりWeb面接専用のURLをお送りします。</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>03</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">履歴書送付</h3>
                            <p class="p-oubo-flow__content-text"><a href="/jobs/resume/" class="c-text-link">「履歴書送付フォーム」</a>から面接方法を選択し、履歴書データを送付してください。</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>04</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">適性検査の受検</h3>
                            <p class="p-oubo-flow__content-text">受検専用のURLをお送りします。</p>
                        </div>
                    </section>
                    <section class="p-oubo-flow">
                        <p class="p-oubo-flow__icon"><span>STEP</span><span>05</span></p>
                        <div class="p-oubo-flow__content">
                            <h3 class="p-oubo-flow__content-heading">面接</h3>
                            <p class="p-oubo-flow__content-text">当日は担当者より発信いたします。<br>
                                ※希望職種によりSTEP01～05が前後する可能性があります。</p>
                        </div>
                    </section>
                </div>

            </div>
        </section>

        <section class="c-section-box">
            <h2 class="c-heading-level3 -center">よくあるご質問</h2>
            <div class="c-section-box__content">

                <?php foreach ($faq_web_interview_posts as $post): ?>
                <?php $faq = new Faq($post); ?>
                    <section class="c-qa-box">
                        <h3 class="c-qa-box__heading"><?php echo $faq->title(); ?></h3>
                        <div class="c-qa-box__content">
                            <?php echo $faq->content(); ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        </section>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-guide',
            null,
            array(
                'category' => 'web-interview',
            ),
        ); ?>

        <?php get_template_part('templates/_include/_parts/_contact-navigation'); ?>

    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
