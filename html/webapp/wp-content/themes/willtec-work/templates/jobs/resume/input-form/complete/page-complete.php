<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '履歴書作成フォーム',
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
    <script src="/assets/js/jquery.autoKana.js"></script>
    <script src="/assets/js/form.js"></script>
    <script src="/assets/js/yubinbango.js"></script>
</head>
<body>
<?php if ( function_exists( 'gtm4wp_the_gtm_tag' ) ) { gtm4wp_the_gtm_tag(); } ?>
<?php get_template_part('templates/_include/_header'); ?>

<main>
    <section class="l-content-wrap">
        <div class="c-page-header -resume-input-form">
            <h1 class="c-page-header__heading">履歴書作成フォーム</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/jobs/search/">お仕事を探す</a></li>
                <li>履歴書作成フォーム</li>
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
                    <p>完了画面のメッセージが入ります。完了画面のメッセージが入ります。完了画面のメッセージが入ります。<br>
                        完了画面のメッセージが入ります。完了画面のメッセージが入ります。完了画面のメッセージが入ります。完了画面のメッセージが入ります。<br>
                        完了画面のメッセージが入ります。完了画面のメッセージが入ります。</p>
                </div>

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


