<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'ウイルテックの社宅・寮',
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
                        'name' => 'ウイルテックの社宅・寮',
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
  <div class="c-page-header -about-housing">
    <h1 class="c-page-header__heading">ウイルテックの社宅・寮</h1>
  </div>

  <div class="c-topic-path">
    <ul class="c-topic-path__list">
      <li class="c-topic-path__home"><a href="/">トップ</a></li>
      <li><a href="/about/">ウイルタスについて</a></li>
      <li>ウイルテックの社宅・寮</li>
    </ul>
  </div>

  <section class="c-section-box">
    <h2 class="c-heading-level3 -center">仕事も住まいも一緒に見つかるウイルテック</h2>
    <div class="c-section-box__content">
      <div class="c-lead-text -sp-left">
        <p>ウイルテックでは仕事も住まいも一緒に見つけるお手伝いをしたいと思っています。<br>
          初期費用や、何から準備していいのかわからないなど、社宅・寮生活について詳しく説明しています。<br>
          ぜひ自分の生活スタイルと照らし合わせながら検討してみてください。</p>
      </div>
    </div>
  </section>

  <div class="c-page-navigation-button">
    <div class="c-page-navigation-button__content">
      <a href="#housing1" class="c-page-navigation-button__link js-anchor-scroll">社宅・寮のメリット</a>
      <a href="#housing2" class="c-page-navigation-button__link js-anchor-scroll">各地域の社宅・寮</a>
      <a href="#housing3" class="c-page-navigation-button__link js-anchor-scroll">引っ越し時の必要な手続き</a>
    </div>
  </div>

  <section class="c-section-box" id="housing1">
    <div class="c-lead-text -sp-left">
      <p>遠方からの応募の方には、寮を完備していることで安心して新生活がスタートできると喜んでいただいています。</p>
      <p>入社が決まったら、寮の賃貸契約は会社が行うので面倒な手続きも不要。<br>もちろん敷金礼金も会社負担！などたくさんのメリットも存在しますが、思っている部屋とは違ったなど住んでみてわかることもたくさんあるかと思います。</p>
      <p>寮を希望する・しないはご本人で選択できますので、この記事を読んでみてご検討ください。<br>
      ※勤務地や配属先によっては寮完備の有無が異なっておりますので、ご了承ください。</p>
    </div>

    <h2 class="c-heading-level3 -center">社宅・寮のメリット</h2>
    <div class="c-section-box__content">

      <div class="c-image-box">
        <img src="/assets/img/about/housing/merit.png" alt="メリット ・寮を探す手間がかからない・敷金・礼金なし！・交通費は全額会社負担・引っ越し費用補助あり・初期費用は最小限・毎月の賃料が抑えられる・引っ越し手続きがスムーズ・寮の空き状況によるが、即入寮も可能・最小限の荷物で生活スタートが可能・家具家電付き、または家具家電の貸出をおこなっている">
      </div>

      <section class="c-section-box2">
        <h3 class="c-heading-level4">ウイルテックへ入社が決まった方へお伝えしていること</h3>
        <div class="c-section-box2__content">
          <table class="c-basic-table -th-wide">
            <tr>
              <th>物件情報</th>
              <td>寮から職場までの通勤方法や寮の周辺情報などを事前にお伝えしています。</td>
            </tr>
            <tr>
              <th>入社日、入寮日</th>
              <td>入寮までの期間として、最短で翌日、寮の空き状況で最長で約2週間程度要する場合がございます。<br>
                出来る限り早めに入寮～入社までのご案内をしておりますのでご了承ください。</td>
            </tr>
            <tr>
              <th>引っ越しの手続き方法</th>
              <td>入社日に合わせて引っ越しの手続きや入寮手続きを進めていただく為、担当者とスケジュール調整を行っています。</td>
            </tr>
            <tr>
              <th>引っ越し費用について</th>
              <td>一旦本人負担となり、後日領収書で精算を行っています。
              </td>
            </tr>
            <tr>
              <th>必要設備品の確認</th>
              <td>必要備品・家電の確認・引っ越し荷物の量の確認を行っています。</td>
            </tr>
            <tr>
              <th>キャンペーン内容</th>
              <td>入寮にあたりキャンペーン適用がある方へ詳細案内を行っています。</td>
            </tr>
          </table>

          <div class="c-btn-wrap -gray-bg -large-top-margin">
            <a href="/jobs/search/result/kodawari10" class="c-basic-btn -w480 -arrow-r">社宅・寮ありのお仕事一覧</a>
          </div>
        </div>
      </section>

    </div>
  </section>

  <section class="c-section-box -bg" id="housing2">
    <h2 class="c-heading-level3 -center">各地域の社宅・寮</h2>
    <div class="c-section-box__content">
      <div class="c-lead-text -sp-left">
        <p>各地域によって広さ・利便性・家具家電の設備環境、また寮費は各物件によって異なります。</p>
      </div>

      <div class="js-tab2">
        <?php get_template_part('templates/about/housing/_tabs'); ?>

        <div class="p-japan-area-pane-wrapper">
          <div class="c-section-box" role="tabpanel" id="japan-area-panel-hokuriku">
            <h3 class="c-heading-blue -middle">北陸エリア</h3>
            <div class="p-area-text">
              <p>新潟県、富山県、石川県、長野県</p>
            </div>
            <ul class="c-columns -two-8-gap -reverse">
              <li>
                <div class="c-image-box">
                  <img src="/assets/img/about/housing/image_area1.png" alt="北陸地方を示す地図">
                </div>
              </li>
              <li>
                <section>
                  <dl class="p-gray-detail">
                    <dt>家賃相場</dt>
                    <dd>30,000～50,000円程度</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-house">社宅・寮の広さ</dt>
                    <dd>★原則1人暮らし用の物件です。<br>
                      1R～2DK：比較的広めの部屋もあるのでゆとりをもって生活が可能です。<br>
                      ※部屋の広さ・寮の選択は出来兼ねますので、ご了承ください。<br>
                      <br>
                      勤務地によっては<a href="/jobs/search/result/kodawari10/" class="c-text-link -blue">寮費無料や寮費補助キャンペーン</a>を行っておりますのでこちらもご確認ください。</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-feature">利便性</dt>
                    <dd>物件が決まりましたら社宅・寮の周辺環境や勤務先までの距離は担当者から詳しく説明をおこなっています。</dd>
                  </dl>
                  <dl class="p-detail-list -margin-right-over">
                   <dt class="icon-item">家具家電設置可能アイテム（イメージ）</dt>
                    <dd>設備の家具家電に関して入寮場所が決定した際に詳細を担当者からお伝えしています。<br>
                      気になることなどございましたらお気軽にご相談ください。</dd>
                    <dd class="p-housing-item-availability-table">
                      <div class="p-housing-item-availability-table__legend">
                        <span><img src="/assets/img/about/housing/circle.svg"   width="24" height="24" alt="〇">設置可能</span>
                        <span><img src="/assets/img/about/housing/triangle.svg" width="24" height="24" alt="△">貸出条件アリ</span>
                        <span><img src="/assets/img/about/housing/cross.svg"    width="24" height="24" alt="×">貸出なし</span>
                      </div>
                      <ul class="p-housing-item-availability-table__list">
                        <li><dl class="p-housing-item"><dt class="-item01"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item02"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item03"></dt><dd class="-itemNG"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item04"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item05"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item06"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item07"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item08"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item09"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item10"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item11"></dt><dd class="-itemNegotiable"></dd></dl></li>
                      </ul>
                    </dd>
                  </dl>
                </section>
              </li>
            </ul>
            <?php get_template_part('templates/about/housing/_moving_procedures'); ?>

            <div class="c-btn-wrap -three-btn-nav -large-top-margin -center">
              <a href="/jobs/search/result/?area=niigata%2Ctoyama%2Cishikawa%2Cfukui&kodawari=kodawari10" class="c-basic-btn -arrow-r"
                >北陸エリア<br />社宅・寮ありのお仕事</a
              >
            </div>
          </div>
          <div class="c-section-box" role="tabpanel" id="japan-area-panel-kanto" hidden="true">
            <h3 class="c-heading-blue -middle">関東エリア</h3>
            <div class="p-area-text">
              <p>茨城県、栃木県、群馬県、埼玉県、千葉県、東京都、神奈川県、山梨県</p>
            </div>
            <ul class="c-columns -two-8-gap -reverse">
              <li>
                <div class="c-image-box">
                  <img src="/assets/img/about/housing/image_area2.png" alt="関東地方を示す地図">
                </div>
              </li>
              <li>
                <section>
                  <dl class="p-gray-detail">
                    <dt>家賃相場</dt>
                    <dd>40,000～60,000円程度</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-house">社宅・寮の広さ</dt>
                    <dd>★原則1人暮らし用の物件です。<br>
                      1R～2DK：比較的広めの部屋もあるのでゆとりをもって生活が可能です。<br>
                      ※部屋の広さ・寮の選択は出来兼ねますので、ご了承ください。<br>
                      <br>
                      勤務地によっては<a href="/jobs/search/result/kodawari10/" class="c-text-link -blue">寮費無料や寮費補助キャンペーン</a>を行っておりますのでこちらもご確認ください。</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-feature">利便性</dt>
                    <dd>物件が決まりましたら社宅・寮の周辺環境や勤務先までの距離は担当者から詳しく説明をおこなっています。</dd>
                  </dl>
                  <dl class="p-detail-list -margin-right-over">
                   <dt class="icon-item">家具家電設置可能アイテム（イメージ）</dt>
                    <dd>設備の家具家電に関して入寮場所が決定した際に詳細を担当者からお伝えしています。<br>
                      気になることなどございましたらお気軽にご相談ください。</dd>
                    <dd class="p-housing-item-availability-table">
                      <div class="p-housing-item-availability-table__legend">
                        <span><img src="/assets/img/about/housing/circle.svg"   width="24" height="24" alt="〇">設置可能</span>
                        <span><img src="/assets/img/about/housing/triangle.svg" width="24" height="24" alt="△">貸出条件アリ</span>
                        <span><img src="/assets/img/about/housing/cross.svg"    width="24" height="24" alt="×">貸出なし</span>
                      </div>
                      <ul class="p-housing-item-availability-table__list">
                        <li><dl class="p-housing-item"><dt class="-item01"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item02"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item03"></dt><dd class="-itemNG"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item04"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item05"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item06"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item07"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item08"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item09"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item10"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item11"></dt><dd class="-itemOK"></dd></dl></li>
                      </ul>
                    </dd>
                  </dl>
                </section>
              </li>
            </ul>
            <?php get_template_part('templates/about/housing/_moving_procedures'); ?>
            <div class="c-btn-wrap -three-btn-nav -large-top-margin -center">
              <a href="/jobs/search/result/?area=ibaraki%2Ctochigi%2Cgunma%2Csaitama%2Cchiba%2Ctokyo%2Ckanagawa%2Cyamanashi&kodawari=kodawari10" class="c-basic-btn -arrow-r"
                >関東エリア<br />社宅・寮ありのお仕事</a
              >
            </div>
          </div>
          <div class="c-section-box" role="tabpanel" id="japan-area-panel-tokai" hidden="true">
            <h3 class="c-heading-blue -middle">東海エリア</h3>
            <div class="p-area-text">
              <p>三重県、岐阜県、愛知県、静岡県</p>
            </div>
            <ul class="c-columns -two-8-gap -reverse">
              <li>
                <div class="c-image-box">
                  <img src="/assets/img/about/housing/image_area3.png" alt="東海地方を示す地図">
                </div>
              </li>
              <li>
                <section>
                  <dl class="p-gray-detail">
                    <dt>家賃相場</dt>
                    <dd>45,000～60,000円程度</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-house">社宅・寮の広さ</dt>
                    <dd>★原則1人暮らし用の物件です。<br>
                      1R～2DK：比較的広めの部屋もあるのでゆとりをもって生活が可能です。<br>
                      ※部屋の広さ・寮の選択は出来兼ねますので、ご了承ください。<br>
                      <br>
                      勤務地によっては<a href="/jobs/search/result/kodawari10/" class="c-text-link -blue">寮費無料や寮費補助キャンペーン</a>を行っておりますのでこちらもご確認ください。</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-feature">利便性</dt>
                    <dd>物件が決まりましたら社宅・寮の周辺環境や勤務先までの距離は担当者から詳しく説明をおこなっています。</dd>
                  </dl>
                  <dl class="p-detail-list -margin-right-over">
                   <dt class="icon-item">家具家電設置可能アイテム（イメージ）</dt>
                    <dd>設備の家具家電に関して入寮場所が決定した際に詳細を担当者からお伝えしています。<br>
                      気になることなどございましたらお気軽にご相談ください。</dd>
                    <dd class="p-housing-item-availability-table">
                      <div class="p-housing-item-availability-table__legend">
                        <span><img src="/assets/img/about/housing/circle.svg"   width="24" height="24" alt="〇">設置可能</span>
                        <span><img src="/assets/img/about/housing/triangle.svg" width="24" height="24" alt="△">貸出条件アリ</span>
                        <span><img src="/assets/img/about/housing/cross.svg"    width="24" height="24" alt="×">貸出なし</span>
                      </div>
                      <ul class="p-housing-item-availability-table__list">
                        <li><dl class="p-housing-item"><dt class="-item01"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item02"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item03"></dt><dd class="-itemNegotiable"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item04"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item05"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item06"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item07"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item08"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item09"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item10"></dt><dd class="-itemNegotiable"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item11"></dt><dd class="-itemOK"></dd></dl></li>
                      </ul>
                    </dd>
                  </dl>
                </section>
              </li>
            </ul>
            <?php get_template_part('templates/about/housing/_moving_procedures'); ?>
            <div class="c-btn-wrap -three-btn-nav -large-top-margin -center">
              <a href="/jobs/search/result/?area=gifu%2Cshizuoka%2Caichi%2Cmie&kodawari=kodawari10" class="c-basic-btn -arrow-r"
                >東海エリア<br />社宅・寮ありのお仕事</a
              >
            </div>
          </div>
          <div class="c-section-box" role="tabpanel" id="japan-area-panel-kansai" hidden="true">
            <h3 class="c-heading-blue -middle">関西エリア</h3>
            <div class="p-area-text">
              <p>滋賀県、京都府、大阪府、兵庫県、奈良県、和歌山県</p>
            </div>
            <ul class="c-columns -two-8-gap -reverse">
              <li>
                <div class="c-image-box">
                  <img src="/assets/img/about/housing/image_area4.png" alt="関西地方を示す地図">
                </div>
              </li>
              <li>
                <section>
                  <dl class="p-gray-detail">
                    <dt>家賃相場</dt>
                    <dd>30,000円～45,000円程度</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-house">社宅・寮の広さ</dt>
                    <dd>★原則1人暮らし用の物件です。<br>
                      1R～2DK：比較的広めの部屋もあるのでゆとりをもって生活が可能です。<br>
                      ※部屋の広さ・寮の選択は出来兼ねますので、ご了承ください。<br>
                      <br>
                      勤務地によっては<a href="/jobs/search/result/kodawari10/" class="c-text-link -blue">寮費無料や寮費補助キャンペーン</a>を行っておりますのでこちらもご確認ください。</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-feature">利便性</dt>
                    <dd>物件が決まりましたら社宅・寮の周辺環境や勤務先までの距離は担当者から詳しく説明をおこなっています。</dd>
                  </dl>
                  <dl class="p-detail-list -margin-right-over">
                   <dt class="icon-item">家具家電設置可能アイテム（イメージ）</dt>
                    <dd>設備の家具家電に関して入寮場所が決定した際に詳細を担当者からお伝えしています。<br>
                      気になることなどございましたらお気軽にご相談ください。</dd>
                    <dd class="p-housing-item-availability-table">
                      <div class="p-housing-item-availability-table__legend">
                        <span><img src="/assets/img/about/housing/circle.svg"   width="24" height="24" alt="〇">設置可能</span>
                        <span><img src="/assets/img/about/housing/triangle.svg" width="24" height="24" alt="△">貸出条件アリ</span>
                        <span><img src="/assets/img/about/housing/cross.svg"    width="24" height="24" alt="×">貸出なし</span>
                      </div>
                      <ul class="p-housing-item-availability-table__list">
                        <li><dl class="p-housing-item"><dt class="-item01"></dt><dd class="-itemNegotiable"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item02"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item03"></dt><dd class="-itemNegotiable"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item04"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item05"></dt><dd class="-itemNegotiable"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item06"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item07"></dt><dd class="-itemNegotiable"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item08"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item09"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item10"></dt><dd class="-itemNegotiable"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item11"></dt><dd class="-itemNegotiable"></dd></dl></li>
                      </ul>
                    </dd>
                  </dl>
                </section>
              </li>
            </ul>
            <?php get_template_part('templates/about/housing/_moving_procedures'); ?>
            <div class="c-btn-wrap -three-btn-nav -large-top-margin -center">
              <a href="/jobs/search/result/?area=shiga%2Ckyoto%2Cosaka%2Chyogo%2Cnara%2Cwakayama&kodawari=kodawari10" class="c-basic-btn -arrow-r"
                >関西エリア<br />社宅・寮ありのお仕事</a
              >
            </div>
          </div>
          <div class="c-section-box" role="tabpanel" id="japan-area-panel-chugoku" hidden="true">
            <h3 class="c-heading-blue -middle">中国エリア</h3>
            <div class="p-area-text">
              <p>鳥取県、島根県、岡山県、広島県、山口県</p>
            </div>
            <ul class="c-columns -two-8-gap -reverse">
              <li>
                <div class="c-image-box">
                  <img src="/assets/img/about/housing/image_area5.png" alt="中国地方を示す地図">
                </div>
              </li>
              <li>
                <section>
                  <dl class="p-gray-detail">
                    <dt>家賃相場</dt>
                    <dd>30,000～50,000円程度</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-house">社宅・寮の広さ</dt>
                    <dd>★原則1人暮らし用の物件です。<br>
                      1R～2DK：比較的広めの部屋もあるのでゆとりをもって生活が可能です。<br>
                      ※部屋の広さ・寮の選択は出来兼ねますので、ご了承ください。<br>
                      <br>
                      勤務地によっては<a href="/jobs/search/result/kodawari10/" class="c-text-link -blue">寮費無料や寮費補助キャンペーン</a>を行っておりますのでこちらもご確認ください。</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-feature">利便性</dt>
                    <dd>物件が決まりましたら社宅・寮の周辺環境や勤務先までの距離は担当者から詳しく説明をおこなっています。</dd>
                  </dl>
                  <dl class="p-detail-list -margin-right-over">
                   <dt class="icon-item">家具家電設置可能アイテム（イメージ）</dt>
                    <dd>設備の家具家電に関して入寮場所が決定した際に詳細を担当者からお伝えしています。<br>
                      気になることなどございましたらお気軽にご相談ください。</dd>
                    <dd class="p-housing-item-availability-table">
                      <div class="p-housing-item-availability-table__legend">
                        <span><img src="/assets/img/about/housing/circle.svg"   width="24" height="24" alt="〇">設置可能</span>
                        <span><img src="/assets/img/about/housing/triangle.svg" width="24" height="24" alt="△">貸出条件アリ</span>
                        <span><img src="/assets/img/about/housing/cross.svg"    width="24" height="24" alt="×">貸出なし</span>
                      </div>
                      <ul class="p-housing-item-availability-table__list">
                        <li><dl class="p-housing-item"><dt class="-item01"></dt><dd class="-itemNegotiable"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item02"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item03"></dt><dd class="-itemNG"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item04"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item05"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item06"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item07"></dt><dd class="-itemNegotiable"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item08"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item09"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item10"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item11"></dt><dd class="-itemNegotiable"></dd></dl></li>
                      </ul>
                    </dd>
                  </dl>
                </section>
              </li>
            </ul>
            <?php get_template_part('templates/about/housing/_moving_procedures'); ?>
            <div class="c-btn-wrap -three-btn-nav -large-top-margin -center">
              <a href="/jobs/search/result/?area=tottori%2Cshimane%2Cokayama%2Chiroshima%2Cyamaguchi&kodawari=kodawari10" class="c-basic-btn -arrow-r"
                >中国エリア<br />社宅・寮ありのお仕事</a
              >
            </div>
          </div>
          <div class="c-section-box" role="tabpanel" id="japan-area-panel-kyushu" hidden="true">
            <h3 class="c-heading-blue -middle">九州エリア</h3>
            <div class="p-area-text">
              <p>福岡県、熊本県、佐賀県、長崎県、大分県、宮崎県、鹿児島県</p>
            </div>
            <ul class="c-columns -two-8-gap -reverse">
              <li>
                <div class="c-image-box">
                  <img src="/assets/img/about/housing/image_area6.png" alt="九州地方を示す地図">
                </div>
              </li>
              <li>
                <section>
                  <dl class="p-gray-detail">
                    <dt>家賃相場</dt>
                    <dd>35,000円～50,000円程度</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-house">社宅・寮の広さ</dt>
                    <dd>★原則1人暮らし用の物件です。<br>
                      1R～2DK：比較的広めの部屋もあるのでゆとりをもって生活が可能です。<br>
                      ※部屋の広さ・寮の選択は出来兼ねますので、ご了承ください。<br>
                      <br>
                      勤務地によっては<a href="/jobs/search/result/kodawari10/" class="c-text-link -blue">寮費無料や寮費補助キャンペーン</a>を行っておりますのでこちらもご確認ください。</dd>
                  </dl>
                  <dl class="p-detail-list">
                    <dt class="icon-feature">利便性</dt>
                    <dd>物件が決まりましたら社宅・寮の周辺環境や勤務先までの距離は担当者から詳しく説明をおこなっています。</dd>
                  </dl>
                  <dl class="p-detail-list -margin-right-over">
                   <dt class="icon-item">家具家電設置可能アイテム（イメージ）</dt>
                    <dd>設備の家具家電に関して入寮場所が決定した際に詳細を担当者からお伝えしています。<br>
                      気になることなどございましたらお気軽にご相談ください。</dd>
                    <dd class="p-housing-item-availability-table">
                      <div class="p-housing-item-availability-table__legend">
                        <span><img src="/assets/img/about/housing/circle.svg"   width="24" height="24" alt="〇">設置可能</span>
                        <span><img src="/assets/img/about/housing/triangle.svg" width="24" height="24" alt="△">貸出条件アリ</span>
                        <span><img src="/assets/img/about/housing/cross.svg"    width="24" height="24" alt="×">貸出なし</span>
                      </div>
                      <ul class="p-housing-item-availability-table__list">
                        <li><dl class="p-housing-item"><dt class="-item01"></dt><dd class="-itemNegotiable"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item02"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item03"></dt><dd class="-itemNG"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item04"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item05"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item06"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item07"></dt><dd class="-itemNegotiable"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item08"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item09"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item10"></dt><dd class="-itemOK"></dd></dl></li>
                        <li><dl class="p-housing-item"><dt class="-item11"></dt><dd class="-itemNegotiable"></dd></dl></li>
                      </ul>
                    </dd>
                  </dl>
                </section>
              </li>
            </ul>
            <?php get_template_part('templates/about/housing/_moving_procedures'); ?>
            <div class="c-btn-wrap -three-btn-nav -large-top-margin -center">
              <a href="/jobs/search/result/?area=fukuoka%2Ckumamoto%2Csaga%2Cnagasaki%2Coita%2Cmiyazaki%2Ckagoshima&kodawari=kodawari10" class="c-basic-btn -arrow-r"
                >九州エリア<br />社宅・寮ありのお仕事</a
              >
            </div>
          </div>
        </div>

        <?php get_template_part('templates/about/housing/_tabs'); ?>
      </div>
    </div>
  </section>

  <section class="c-section-box" id="housing3">
    <h2 class="c-heading-level3 -center">引っ越し時の必要な手続き</h2>
    <div class="c-section-box__content">
      <div class="c-lead-text -sp-left">
        <p>引っ越し準備は、時間も手間もかかり、手続きをうっかり忘れてた！なんてことも・・・<br>
          入寮日が近ければ近いほど準備期間が短いので、すぐ行動にうつせるよう<br>
          引っ越し前にやること・引っ越し後にやることの優先順位を決めておけば、スムーズに新しい生活が始められます。<br>
          入寮が決まった際にぜひお役立てください。</p>
      </div>

      <ul class="c-columns -two-8">
        <li>
          <section>
            <div class="c-image-box">
              <img src="/assets/img/about/housing/hikkosi-mae.png" alt="引っ越し前にやるべきこと ・入寮可能日と入社日の把握・今お住いの賃貸解約の連絡・引っ越し業者への依頼・不用品の処分・引っ越し準備（洋服・生活用品等）・必要手続き">
            </div>
          </section>
        </li>
        <li>
          <section>
            <div class="c-image-box">
              <img src="/assets/img/about/housing/hikkosi-go.png" alt="引っ越し後にやるべきこと ・寮の引き渡し・ガス・電気の開通連絡（または立ち合い）※各案件によって異なる・Net開通（必要な方）・必要な手続き">
            </div>
          </section>
        </li>
      </ul>

      <section class="c-section-box2">
        <h3 class="c-heading-level4">住所変更の手続きが必要な方（役所）</h3>

        <ul class="c-columns -two-8">
          <li>
            <section>
              <h4 class="c-heading-level5 -center">同一の市町村へ引っ越し</h4>
              <div class="c-image-box">
                <img src="/assets/img/about/housing/image_02.png" alt="旧住まいと新住まいが同一市町村の場合、同役所で住所変更、転居届、マイナンバー住所変更手続きを行う説明図">
              </div>
            </section>
          </li>
          <li>
            <section>
              <h4 class="c-heading-level5 -center">別の市町村へ引っ越し</h4>
              <div class="c-image-box">
                <img src="/assets/img/about/housing/image_03.png" alt="旧住まいと新住まいが異なる市町村の場合、旧役所で転出届、新役所で転入届、またマイナンバー住所変更手続きを行う説明図">
              </div>
            </section>
          </li>
        </ul>
        <div class="c-small-text">
          <p>※転出届は旧住まい役所で、転入届は新住まい役所で手続きを行う</p>
        </div>
      </section>

      <section class="c-section-box2">
        <h3 class="c-heading-level4">ライフラインの手続きが必要な方（電気・水道・ガス／郵便局）</h3>
        <ul class="c-columns -two-6">
          <li>
            <section>
              <div class="c-image-box">
                <img src="/assets/img/about/housing/lifeline_energy.png" alt="「電気・水道・ガス」引っ越し日が決まったら退去日を知らせる※電話・インターネットで手続きが可能">
              </div>
            </section>
          </li>
          <li>
            <section>
              <div class="c-image-box">
                <img src="/assets/img/about/housing/lifeline_postoffice.png" alt="「郵便局」引越し先住所が決まったら、転送届けを出す※インターネット・はがき・窓口で手続きが可能">
              </div>
            </section>
          </li>
        </ul>
      </section>

      <section class="c-section-box2">
        <h3 class="c-heading-level4">その他の手続きが必要なモノ</h3>
        <ul class="c-columns -two-6">
          <li>
            <ul class="c-list -gap-large">
              <li>自動車・バイク住所変更</li>
              <li>カード会社等住所変更</li>
              <li>保険会社住所変更</li>
            </ul>
          </li>
        </ul>
      </section>
    </div>
  </section>

  <?php get_template_part('templates/_include/_parts/_contact-navigation'); ?>

  <?php get_template_part(
      'templates/_include/_parts/_bottom-navigation-about',
      null,
      array(
          'category' => 'housing'
      )
  ); ?>

  <?php get_template_part('templates/_include/_parts/_jobs-special-navigation'); ?>
</section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
