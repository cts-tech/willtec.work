<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '請負と派遣の違い',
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
                        'name' => 'ウイルタスについて',
                        'item' => home_url() . '/about/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => '請負と派遣の違い',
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
        <div class="c-page-header -about-employee">
            <h1 class="c-page-header__heading">請負と派遣の違い</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/about/">ウイルタスについて</a></li>
                <li>請負と派遣の違い</li>
            </ul>
        </div>

        <div class="c-lead-text -top-lead -sp-left">
            <p>派遣と請負は似ているけど違う？ウイルテックがわかりやすく解説します。</p>
        </div>

        <section class="c-section-box -bg">
            <div class="c-section-box__content">
                <h2 class="c-heading-level3 -center">派遣と請負の違いについて</h2>
                <div class="c-lead-text -sp-left">
                    <p>派遣と請負の違いをご存じでしょうか。<br>
いずれも取引先企業に対し労働力で協力するという点は同じですが<br>
細かな中身は異なります。<br>
「派遣」と「請負」の違いや、それぞれのメリット・デメリット<br>
ウイルテックの提供するサービスについてわかりやすく説明します。
</p>
                </div>

<h3 class="c-heading-level4 -center">派遣（はけん）の定義</h3>
               <div class="c-lead-text -sp-left">
                    <p>「派遣」とは、労働契約を結んだ会社（派遣元）から派遣され、<br>
実際に勤務する会社からの指揮命令で働く形式の雇用契約のことを言います。<br>
業務上の指示は、実際に勤務する会社（派遣先）から下されますが、<br>
その現場と個人の間に労働契約は結ばれていません。
</p>
                </div>

<h3 class="c-heading-level4 -center">有期雇用派遣と無期雇用派遣</h3>
               <div class="c-lead-text -sp-left">
                    <p>派遣には「有期雇用派遣」と「無期雇用派遣」があります。<br>
「有期雇用派遣」は派遣される期間があらかじめ決まっていますので<br>
その期間を満了すれば、就労も終了、派遣会社との契約も終了します。<br><br>

「無期雇用派遣」は契約期間の定めがない派遣契約で、<br>
派遣先での就業が終了しても、雇用状態は継続されます。

</p>
                </div>

<h3 class="c-heading-level4 -center">有期雇用派遣のメリット・デメリット</h3>
               <div class="c-lead-text -sp-left">
                    <p>メリット<br>
・希望にあった働き方を選べる<br>
・短期集中でお金を稼げる<br>
・次の就職先の就業開始までの時間を有効活用できる<br>
・さまざまな業務経験を積める<br><br>

デメリット<br>
・雇用の安定性に欠ける<br>
・期間が終了すると給与が入らない<br>
・十分なスキル取得や長期のキャリア形成には向かない
</p>
                </div>

<h3 class="c-heading-level4 -center">無期雇用派遣のメリット・デメリット</h3>
               <div class="c-lead-text -sp-left">
                    <p>メリット<br>
・派遣元の社会保険に加入でき、福利厚生の恩恵を受けられる<br>
・次の案件スタートまでの待機期間中も給与が補償される<br>
・雇用の安定性に優れている<br><br>

デメリット<br>
・有期雇用派遣と比べると身軽さには欠ける<br>
・途中で派遣先が変更になる可能性がある<br>
・一般の正社員同様の採用面接・採用試験がある
</p>
                </div>
<p class="c-heading-level4 -center"><img src="/assets/img/about/employee/photo_03.jpg" alt="ウイルテック従業員打ち合わせ風景"></p>

<h3 class="c-heading-level4 -center">請負（うけおい）の定義</h3>
               <div class="c-lead-text -sp-left">
                    <p>「請負」とは、取引先の敷地の一部をお借りして、<br>
そのお客様の製品をつくり、完成品を納品するサービスを言います。<br>
製品づくりに使う道具や材料、つくり上げる製品はお客様の所有物ですが<br>
モノづくりの労働力やそれを管理する力、計画立ては請負側企業が担います。<br>
労働者は請負側企業に雇われ、そこから直接指揮命令を受けて働きます。
</p>
                </div>

<h3 class="c-heading-level4 -center">請負のメリット・デメリット</h3>
               <div class="c-lead-text -sp-left">
                    <p>メリット<br>
・雇用元と働く環境が一致している<br>
・社会保険、福利厚生の恩恵を享受できる<br>
・一般の正社員と同等の扱いである<br>
・組織内でのキャリアアップを目指せる<br><br>

デメリット<br>
・転勤・異動の可能性がある<br>
・自社製品をつくりたい人には向かない
</p>
                </div>
                <ul class="c-columns -two-8">
                    <li>
                        <div class="c-image-text-set2">
                            <div class="c-image-text-set2__image">
                                <img src="/assets/img/about/employee/photo_01.png" alt="請負契約の関係図（WILLTEC→指揮命令、WILLTEC↔雇用関係、WILLTEC↔職場※請負契約）">
                            </div>
                            <section class="c-image-text-set2__content">
                                <h4 class="c-heading-level5 -center">請負</h4>
                                <p>お客様の職場の一部をお借りして、当社 責任者のもとお客様からの依頼にもとづいて完成品（成果物）を提供します。</p>
                            </section>
                        </div>
                    </li>
                    <li>
                        <div class="c-image-text-set2">
                            <div class="c-image-text-set2__image">
                                <img src="/assets/img/about/employee/photo_02.png" alt="派遣契約の関係図（職場→指揮命令、WILLTEC↔雇用関係、WILLTEC↔職場※派遣契約）">
                            </div>
                            <section class="c-image-text-set2__content">
                                <h4 class="c-heading-level5 -center">派遣</h4>
                                <p>派遣先（お客様）から直接依頼をいただき、完成品(成果物)を提供します。</p>
                            </section>
                        </div>
                    </li>
                </ul>

<p>　<br><br></p>
                <h2 class="c-heading-level3 -center">ウイルテックが提供するサービス</h2>
                <div class="c-lead-text -sp-left">
                    <p>ウイルテックでは、モノづくり業界に特化した人財サービスを展開。<br>
製造請負事業・製造派遣事業を中心に、製造装置受託事業、機電系技術者派遣事業、修理サービス事業、海外人財事業など多岐にわたり人材活用を推進してまいりました。<br>
そんな当社における主なサービス内容についてご紹介いたします。
</p>
                </div>

<h3 class="c-heading-level4 -center">ウイルテックの派遣サービス</h3>
               <div class="c-lead-text -sp-left">
                    <p>当社のサービスの要は「人」<br>
相互理解を深め、適材適所へのご案内を心がけています。<br><br>

・顧客との提案交渉力、求職者とのマッチング<br>
・お互いを良く知り合える面接の実施<br>
・日本のみならず海外で活躍するチャンスも<br>
・有期、無期問わずさまざまな案件を展開中<br>
・正社員登用実績あり
</p>
</div>
<h3 class="c-heading-level4 -center">ウイルテックの請負サービス</h3>
               <div class="c-lead-text -sp-left">
                    <p>当社事業は請負から始まりました。<br>
著名な国内メーカーをお客様として、日本のモノづくりを支えています。<br><br>

ただものを作るのではなく、作業効率向のため改善・提案などに注力。<br>
お客様とともにモノづくりに取り組むパートナーとして<br>
満足感の高いサービス提供を追求し続けています。<br><br>

定年は６５歳、正社員として安心して働ける環境を整えています。
</p>
</div>
<h3 class="c-heading-level4 -center">ウイルテックのその他サービス</h3>
               <div class="c-lead-text -sp-left">
                    <p>その他にも、製造装置の自社開発や受託開発・受託製造などを行うサービスや、<br>
機電系エンジニアの育成や派遣、製品修理やカスタマーサポートのサービス、<br>ベトナムやミャンマーを中心に海外人財事業など幅広く事業展開しております。
</p>
</div>









            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-level3 -center">「請負」とは？</h2>

                <section class="c-section-box2">
                    <h3 class="c-heading-level4 -center">1分でわかる請負</h3>
                    <ul class="p-ukeoi-image-list">
                        <li>
                            <img src="/assets/img/about/employee/image_ukeoi01.png" alt="01 お客様の工場で">
                        </li>
                        <li>
                            <img src="/assets/img/about/employee/image_ukeoi02.png" alt="02 お客さまの場所を一部お借りして">
                        </li>
                        <li>
                            <img src="/assets/img/about/employee/image_ukeoi03.png" alt="03 ウイルテックの従業員が">
                        </li>
                        <li>
                            <img src="/assets/img/about/employee/image_ukeoi04.png" alt="04 ウイルテックの指示のもと">
                        </li>
                        <li>
                            <img src="/assets/img/about/employee/image_ukeoi05.png" alt="05 お客様の製品をつくる">
                        </li>
                    </ul>
                </section>

            </div>
        </section>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-about',
            null,
            array(
                'category' => 'employee'
            )
        ); ?>

        <?php get_template_part('templates/_include/_parts/_jobs-special-navigation'); ?>
    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
