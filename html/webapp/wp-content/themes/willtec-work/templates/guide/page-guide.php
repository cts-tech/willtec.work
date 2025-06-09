<?php
ob_start();

require_once locate_template('models/model.willtec-work.news.php');

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'はじめての方へ',
);

// お知らせ（直近3件）
$query = new WP_Query(
    array(
        'post_type' => 'cpt_news',
        'post_status' => 'publish',
        'orderby' => 'modified',
        'order' => 'DESC',
        'per_page' => 3
    ),
);
$news_posts = $query->get_posts();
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
        <div class="c-page-header -guide">
            <h1 class="c-page-header__heading">はじめての方へ</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li>はじめての方へ</li>
            </ul>
        </div>

        <div class="c-lead-text -top-lead -sp-left">
            <p>ウイルタスのご利用方法から応募後の流れ、WEB面接について、よくある質問などをご用意しています。<br>
                ご不明点などございましたらお気軽にお問い合せください。</p>
        </div>

        <div class="c-section-box">
            <div class="c-section-box__content">
                <ul class="c-columns -two">
                    <li>
                        <a href="/guide/flow/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                応募の流れ
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/guide/top/thumb_flow_2x.jpg" alt="ノートパソコンのキーボードを打ち、お仕事に応募">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    応募の流れ
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    お仕事の応募から面接、採用までの一般的な流れをご案内いたします。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/guide/faq/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                よくある質問
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/guide/top/thumb_faq_2x.jpg" alt="疑問を思い浮かべて考える様子">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    よくある質問
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    お仕事選びや応募、採用について求職者の方からいただいている質問をまとめています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/guide/web-interview/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                Web面接について
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/guide/top/thumb_web-interview_2x.jpg" alt="Webカメラの前で姿勢を正す応募者">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    Web面接について
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    Web面接の準備から流れを紹介しています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/guide/interview/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                常設面接会場のご案内
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/guide/top/thumb_interview_2x.jpg" alt="面接会場のテーブルと椅子">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    常設面接会場のご案内
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    全国の常設面接会場について、ご案内いたします。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/guide/terms/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                利用規約
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/guide/top/thumb_terms_2x.jpg" alt="利用規約が書かれた紙">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    利用規約
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    サイトのご利用にあたって、利用規約をご案内いたします。
                                </div>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <section class="c-section-box -bg">
            <h2 class="c-heading-level3 -center">ウイルタスのお知らせ</h2>
            <div class="c-section-box__content">
                <ul class="c-arrow-link-block-list">
                    <?php foreach ($news_posts as $post): ?>
                    <?php $news = new News($post); ?>
                        <li>
                            <a href="<?php echo $news->url(); ?>" class="c-arrow-link-block">
                                <span class="c-arrow-link-block__date"><?php echo $news->modified('Y年m月d日'); ?></span>
                                <span class="c-arrow-link-block__category">
                                    <span class="c-category-tag"><?php echo $news->category(); ?></span>
                                </span>
                                <span class="c-arrow-link-block__link-label"><?php echo $news->title(); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="c-btn-wrap">
                    <a href="/news/" class="c-basic-btn -arrow-r -w480">お知らせ一覧を見る</a>
                </div>
            </div>
        </section>


    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
