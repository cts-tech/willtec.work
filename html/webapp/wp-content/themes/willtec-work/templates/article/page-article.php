<?php
require_once locate_template('models/model.willtec-work.media.php');
$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'お役立ちコンテンツ',
);

$query = new WP_Query(array(
    'post_type' => 'cpt_media',
    'post_status' => 'publish',
    'posts_per_page' => 4,
    'order' => 'DESC',
    'orderby' => 'modified'
));
$media_posts = $query->get_posts();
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
                        'name' => 'お役立ちコンテンツ',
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
        <div class="c-page-header -article">
            <h1 class="c-page-header__heading">お役立ちコンテンツ</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li>お役立ちコンテンツ</li>
            </ul>
        </div>

        <div class="c-lead-text -top-lead">
            <p>製造（モノづくり）に関するいろんな話を集めました。<br class="c-only -pc">さくっと読める昔話風のものから、現場ならではの豆知識や働くスタイル紹介などなど。<br>
                勤務地エリアのおすすめ情報もあり！</p>
        </div>

        <div class="c-section-box">
            <div class="c-section-box__content">
                <ul class="c-columns -three-3">
                    <li>
                        <a href="/media/" class="c-media-box">
                            <div class="c-media-box__image">
                                <img src="/assets/img/media/photo_2x.jpg" alt="本・家族・お話（イメージ）">
                            </div>
                            <div class="c-media-box__content -sp-pd">
                                <p class="c-media-box__content-text3">ウイルテックコラム</p>
                                <p class="c-media-box__content-text2">お仕事に役立つ情報を配信しています。</p>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/article/craftsmanship/" class="c-media-box">
                            <div class="c-media-box__image">
                                <img src="/assets/img/article/craftsmanship/photo_2x.jpg" alt="「日本のモノづくり」表紙">
                            </div>
                            <div class="c-media-box__content -sp-pd">
                                <p class="c-media-box__content-text3">日本のモノづくり</p>
                                <p class="c-media-box__content-text2">日本の「モノづくり」を昔話風にしてお届けします。</p>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/article/glossary/" class="c-media-box">
                            <div class="c-media-box__image">
                                <img src="/assets/img/article/glossary/photo_2x.jpg" alt="辞典・ファイリング（イメージ）">
                            </div>
                            <div class="c-media-box__content -sp-pd">
                                <p class="c-media-box__content-text3">工場用語辞典</p>
                                <p class="c-media-box__content-text2">工場内で働く上で知っておきたい用語とその意味をまとめました。</p>
                            </div>
                        </a>
                    </li>
                </ul>

                <section class="c-section-box2">
                    <h2 class="c-heading-level4 -center">ウイルテックコラム</h2>
                    <div class="c-section-box2__content">

                        <ul class="c-columns -four-3">
                            <?php foreach ($media_posts as $post): ?>
                            <?php $media = new Media($post); ?>
                                <li>
                                    <a href="<?php echo $media->url(); ?>" class="c-media-box">
                                        <div class="c-media-box__image">
                                            <img src="<?php echo $media->thumbnail_url(); ?>" alt="<?php echo $media->thumbnail_alt(); ?>">
                                        </div>
                                        <div class="c-media-box__content -pd-bottom-s -sp-pd">
                                            <div class="c-media-box__content-head">
                                                <span class="c-category-tag"><?php echo $media->category(); ?></span>
                                                <div class="c-gray-text"><?php echo $media->modified(); ?></div>
                                            </div>
                                            <p class="c-media-box__content-text3"><?php echo $media->title(); ?></p>
                                        </div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </section>

            </div>
        </div>

        <section class="c-section-box -bg">
            <h2 class="c-heading-level3 -center">ウイルテックについて</h2>
            <div class="c-section-box__content">

                <div class="c-lead-text">
                    <p>ウイルテックは「モノづくり」のトータルサービスの会社です。<br>
                        機械・ソフトの設計開発、工場での製造、製品の修理まで「モノづくり」に関わる一連の流れを行っている会社です。</p>
                </div>

                <ul class="c-columns -two">
                    <li>
                        <a href="/about/merit/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                ウイルテックで働くメリット
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_company_2x.jpg" alt="ウイルテック従業員が求人応募者にウイルテックで働くメリットを説明">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    ウイルテックで働くメリット
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    ウイルテックで働くメリットについて紹介しています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/about/benefit/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                福利厚生
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_benefit_2x.jpg" alt="仲間と豪華な食事付き旅行・リゾートを満喫">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    福利厚生
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    従業員が安心して就業できる福利厚生を紹介しています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/about/housing/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                社宅・寮
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_housing_2x.jpg" alt="社宅・寮の建物外観">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    社宅・寮
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    仕事も住まいも一緒に見つかるウイルテックのサービスと流れを紹介しています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/about/safety/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                安全第一の考え
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_safety_2x.jpg" alt="ヘルメットを被り「安全第一」">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    安全第一の考え
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    万一の災害時に備え、安全第一の考えと取り組みについて紹介しています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/about/employee/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                請負と派遣の違い
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_employee_2x.jpg" alt="ウイルテック従業員が企業の担当者と打ち合わせ">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    請負と派遣の違い
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    お仕事の雇用関係、請負と派遣の違いを説明しています。
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="/about/company/" class="c-card-arrow-box">
                            <div class="c-card-arrow-box__sp-heading">
                                会社概要
                            </div>
                            <div class="c-card-arrow-box__image">
                                <img src="/assets/img/about/top/thumb_merit_2x.png" alt="WILLTEC">
                            </div>
                            <div class="c-card-arrow-box__content">
                                <div class="c-card-arrow-box__content-heading">
                                    会社概要
                                </div>
                                <div class="c-card-arrow-box__content-text">
                                    ウイルテックの社風や会社概要を紹介しています。
                                </div>
                            </div>
                        </a>
                    </li>
                </ul>

            </div>
        </section>

    </section>
</main>

<?php
get_template_part('templates/_include/_footer');
?>
</body>
</html>
