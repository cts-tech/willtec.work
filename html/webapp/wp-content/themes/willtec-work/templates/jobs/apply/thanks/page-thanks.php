<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'お仕事応募フォーム',
);
?>
<!DOCTYPE html>
<html lang="ja">
<head>

<script type="text/javascript">

document.addEventListener('DOMContentLoaded', function() {
    
    var post_id = document.querySelector('[name="post_id"]').value;
    var name = document.querySelector('[name="namae"]').value;
    var tel = document.querySelector('[name="phone_number"]').value;
    var mail = document.querySelector('[name="mail_address"]') ? document.querySelector('[name="mail_address"]').value : "";
    var age = document.querySelector('[name="年齢"]').value;
    var prefecture = document.querySelector('[name="都道府県"]').value;
    var gender = document.querySelector('[name="性別"]') ? document.querySelector('[name="性別"]').value : "";

    window.dataLayer = window.dataLayer || [];
    dataLayer.push({
        'event': 'formCompletion',
        'post_id': post_id,
        'name': name,
        'tel': tel,
        'mail': mail,
        'age': age,
        'prefecture': prefecture,
        'gender': gender
    });

});

</script>

<script type="text/javascript">
    var products_list = [];
    products_list.push({
      id: 'job_no',
      price: 1,
      quantity: 1
    });

    var dataLayer = dataLayer || [];
    dataLayer.push({
        'PageType': 'Transactionpage',
        'HashedEmail': "", 
        'ProductTransactionProducts': products_list,
        'TransactionID': '#TRANSACTION_ID#'
    });
</script>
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
                        'name' => 'お仕事を探す',
                        'item' => home_url() . '/jobs/search/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => 'お仕事応募フォーム',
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
        <div class="c-page-header -apply-form">
            <h1 class="c-page-header__heading">お仕事応募フォーム</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/jobs/search/">お仕事を探す</a></li>
                <li>お仕事応募フォーム</li>
            </ul>
        </div>

        <div class="c-section-box">
            <div class="c-section-box__content">

                <div class="p-form-step -current3">
                    <div class="p-form-step__step">入力</div>
                    <div class="p-form-step__step">確認</div>
                    <div class="p-form-step__step">完了</div>
                </div>

                <div class="c-lead-text -sp-left">
                    <p style="font-size:80%;">ご応募ありがとうございました。</p>
                    <p style="font-size:80%;">応募されたお仕事について、このあとウイルテックより
                    お電話（0120-596-788）またはメールにてご連絡いたします。<br>
                    ご連絡には最短即日～2営業日ほどいただいております。</p>
                    <p style="font-size:80%;">ご案内の連絡まで、今しばらくお待ちくださいませ。</p>
                    <p style="font-size:80%;">※案件によっては担当者の会社携帯からご連絡する場合もございます。</p>
                    <p style="font-size:80%;">【株式会社ウイルテック】<br>
                    TEL：0120-596-788<br>
                    受付時間 9:00〜22:00（土日祝 9:00～20:00）</p>
                    <img src="/assets/img/jobs/apply/oubo-flow.png" alt="求人応募後の流れウイルテック公式求人サイト【ウイルタス】" style="width:100%;">
<p style="font-size:80%;">ウイルテックで働くメリット・会社概要・福利厚生などさまざまな情報は下のボタンをクリックしてください。</p>
                </div>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-about',
            null,
            array(
                'category' => ''
            )
        ); ?>


                <?php if (have_posts()): while (have_posts()): the_post(); ?>
                    <?php the_content(); ?>
                <?php endwhile; endif; ?>

                <?php
                    // MW_WP_Formお問い合わせデータに保存されている送信時のpost_idを取得
                    $MW_WP_Form_Data = MW_WP_Form_Data::getInstance();
                    $post_id = $MW_WP_Form_Data->get_saved_mail_id();
                ?>
                <input name="post_id" type="hidden" value="<?php echo $post_id; ?>" />

                <div class="c-btn-wrap">
                    <a href="/" class="c-basic-btn -arrow-l -w480">トップページへ戻る</a>
                </div>

            </div>
        </div>
    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>