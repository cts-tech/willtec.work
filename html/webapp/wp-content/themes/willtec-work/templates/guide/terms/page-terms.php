<?php
ob_start();

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => 'ご利用規約',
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
                        'name' => 'はじめての方へ',
                        'item' => home_url() . '/guide/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => 'ご利用規約',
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
        <div class="c-page-header -guide-terms">
            <h1 class="c-page-header__heading">ご利用規約</h1>
        </div>

        <div class="c-topic-path">
            <ul class="c-topic-path__list">
                <li class="c-topic-path__home"><a href="/">トップ</a></li>
                <li><a href="/guide/">はじめての方へ</a></li>
                <li>ご利用規約</li>
            </ul>
        </div>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">サイトのご利用にあたって</h2>
                <ol class="c-number-list">
                    <li>「Will＋ウイルタス」とは、株式会社ウイルテック（以下「当社」といいます）が運営する自社の求人サイト（以下「本サイト」といいます）及び、このサイトに付随するメール配信その他の転職支援サービスをいいます。</li>
                    <li>本サイトをご利用の方は自らの意思及び責任のもと、本サイトをご利用ください。</li>
                </ol>
            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">本規約への同意</h2>
                <ol class="c-number-list">
                    <li>本利用規約（以下「本規約」といいます）は、利用者による本サイト利用の全てに適用されます。利用者が本サイトを利用する際には、本規約を遵守して頂くものとします。</li>
                    <li>利用者が本サイトの利用を開始した時点で、本規約に同意したものとみなします。利用者の本規約への同意により、利用者と当社との間で本サイト利用に係る契約が成立するものとします。</li>
                </ol>
            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">禁止事項</h2>
                <div class="c-terms-text">
                    <p>本サイトをご利用の方は、本サイトにおいて以下各号の行為をおこなってはならないものとします。</p>
                </div>
                <ol class="c-number-list">
                    <li>意図的に不正確または虚偽な情報を入力する行為</li>
                    <li>個人や団体を誹謗、中傷、脅迫し、またはそのおそれのある行為</li>
                    <li>著作権、商標権、肖像権、氏名権、名誉権、プライバシー権、その他の知的財産権を含む他人の権利を侵害する行為、またはそのおそれのある行為</li>
                    <li>犯罪行為、または法令、公序良俗に反する行為、もしくはそのおそれのある行為</li>
                    <li>当社または第三者に不利益を与える行為、またはそのおそれのある行為</li>
                    <li>本サイトの円滑な運営を妨げる行為、または当社の信用または名誉を毀損する、もしくはそのおそれのある行為</li>
                    <li>本サイトを通じて入手した情報を利用して、当社もしくは第三者に対して金銭を要求する行為、または不利益もしくは損害を与える行為</li>
                    <li>本サイトを通じて入手した情報画像・文章等を、複製、販売、出版その他方法の如何を問わず、私的利用の範囲を超えて利用する行為、または第三者に開示、提供する行為</li>
                </ol>
            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">当社の責任</h2>
                <ol class="c-number-list">
                    <li>利用者による本サイトのご利用（これらに伴う当社または第三者の情報提供行為等を含みます）により生じる一切の損害（精神的苦痛、求職活動の中断、またはその他の金銭的損失を含む一切の不利益）につき、当社は当社に過失がない限り責任を負わないものとします。 また、当社は、その他本サイトを通じてアクセスできる第三者が提供するサイト及びサービス、もしくは本サイトにおいて懸賞、販売促進活動、情報提供などを行っている第三者により生じる一切の損害につき、一切責任を負わないものとします。なお、当社が責任を負う場合であっても、当社の故意または重過失がない限り当社の責任は直接かつ通常の損害に限られるものとします。</li>
                    <li>当社は、情報取り扱い業務において通常構ずるべき合理的なウィルス対策では防止のできないウィルス被害、停電被害、サーバー故障、回線障害、火災被害、及び天変地異による被害等、その他当社の責によらない事由（以下「不可抗力」といいます）による被害が生じた場合には、一切責任を負わないものとします。当社はこれらの不可抗力によって、本サイトにおけるデータが消去・変更されないことを保証できません。利用者は、本サイトにおけるデータを自己の責任において保存いただくようお願いします。</li>
                    <li>当社は、本サイトにおいて提供される情報のうち、企業情報等の第三者に関する情報、企業広告、求人広告その他第三者の責任で提供される情報の真実性、安全性、合法性、適切性、有用性について当社は何ら保証しないことをご了承いただき、自己の責任においてご利用ください。また、本サイトから得られる情報等が正確なものであること、本サイトを通じて入手できる商品、役務、情報などが利用者の期待を満たすものであることのいずれについても保証するものではありません。</li>
                    <li>当社は、本サイトの提供にエラーその他の不具合がないこと、サーバー等にウィルスその他の有害な要素が含まれていないこと、その他本サイトのインフラ、システム等に瑕疵（かし）がないこと等につき保証するものではありません。</li>
                </ol>
            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">個人情報のお取り扱いについて</h2>
                <div class="c-terms-text">
                    <p>別途「個人情報保護方針」に定めることとし、当社は、これに基づき利用者の個人情報を適切に収集、利用、管理、及び保管し、または第三者への提供を行います。</p>
                </div>
            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">アクセスデータについて</h2>
                <div class="c-terms-text">
                    <p>本サイトでは、お客様のアクセスデータを集計するための、収集タグを埋め込んでいるページがあります。アクセスデータには、お客様がアクセスされたページのURL、アクセスされた日時、位置情報、ブラウザを識別する情報等が含まれます。</p>
                    <p>当社は、アクセスデータを、お客様の利便性向上及び本サイトの品質維持・向上のために利用させていただきます。また、当社は、アクセスデータをCookie及びお客様の属性情報等と組み合わせることにより、本サイトにおいて、お客様ごとに有益と思われる情報を表示させることができます。</p>
                </div>
            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">推奨環境</h2>
                <div class="c-terms-text">
                    <p>当Webサイトを快適にご覧いただくために以下の環境を推奨します。 また、一部のコンテンツをご覧いただく際に、最新のブラウザやプラグインが必要となる場合がありますので、ご了承ください。</p>
                </div>

                <section class="c-section-box2">
                    <h3 class="c-heading-blue -small">Windowsをご利用の場合</h3>
                    <ul class="c-list">
                        <li>Google Chrome 80.x.x以上</li>
                        <li>Mozilla Firefox 73.x.x以上</li>
                    </ul>
                </section>

                <section class="c-section-box2">
                    <h3 class="c-heading-blue -small">Macintoshをご利用の場合</h3>
                    <ul class="c-list">
                        <li>Safari 13.x.x以上</li>
                        <li>Google Chrome 80.x.x以上</li>
                        <li>Mozilla Firefox 73.x.x以上</li>
                    </ul>
                </section>

                <section class="c-section-box2">
                    <h3 class="c-heading-blue -small">iOS端末をご利用の場合</h3>
                    <ul class="c-list">
                        <li>Mobile Safari 13.x.x以上</li>
                        <li>Google Chrome 80.x.x以上</li>
                        <li>iOS13 以上を推奨</li>
                    </ul>
                </section>

                <section class="c-section-box2">
                    <h3 class="c-heading-blue -small">Android端末をご利用の場合</h3>
                    <ul class="c-list">
                        <li>標準ブラウザ</li>
                        <li>Google Chrome 80.x.x以上</li>
                        <li>Android9 以上を推奨</li>
                    </ul>
                </section>

                <section class="c-section-box2">
                    <h3 class="c-heading-blue -small">推奨画面サイズ</h3>
                    <ul class="c-list">
                        <li>パソコン　横幅1280pixel以上</li>
                        <li>タブレット　横幅768pixel以上</li>
                        <li>スマートフォン　横幅375pixel以上</li>
                    </ul>
                </section>

                <ol class="c-attention-list">
                    <li>※ フィーチャーフォンには対応しておりません。ご了承ください。</li>
                    <li>※ 上記環境範囲内であってもブラウザーとOSの組み合わせによっては、一部表示不具合や各種機能がご利用になれない場合があります。</li>
                    <li>※ 上記以外の端末・ゲーム機などでは、一部表示不具合や各種機能がご利用になれない場合があります。</li>
                </ol>

            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">JavaScript</h2>
                <div class="c-terms-text">
                    <p>本サイトでは、より快適にご利用いただくため一部のコンテンツにおいてJavaScriptを使用しています。ご使用のブラウザ設定においてJavaScriptをオン（有効）にされていない場合に、正しく表示されないまたは操作ができない場合がありますので、ご了承ください。</p>
                </div>
            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">SSL</h2>
                <div class="c-terms-text">
                    <p>本サイトでは、セキュリティレベルを向上するために、SSL暗号化通信（セキュア・ソケット・レイヤ）を用いています。該当するサービスをご利用いただく場合には、ご利用のウェブブラウザが128ビットSSLに対応していることが必要となります。</p>
                    <p>セキュリティ機能に対応したウェブブラウザを使用することで、お客さまが入力される本名や住所あるいは電話番号などの個人情報を自動的に暗号化して送受信します。万が一、送信データを第三者が傍受した場合でも、内容が盗み取られる心配はありません。</p>
                    <p>また、ファイアウォールなどの設定により、当該ページをご利用いただけない場合がございます。</p>
                </div>
            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">クッキー（Cookie）</h2>
                <div class="c-terms-text">
                    <p>本サイトでは、お客様が訪問された際、より便利に閲覧していただくため、また継続的に本サイトを改善する目的で、Cookieを使用しております。Cookieは、本サイトの運用に関連するサーバーから、お客様のブラウザに送信する情報で、お客様のコンピューターに記録されます。お客様のコンピューターへ直接的な悪影響を及ぼすことはございません。</p>
                    <p>当社は、本サイトへのアクセス状況を把握するため、当社または当社の業務委託先のCookieを使用する場合がございます。</p>
                    <p>お客様は、ご自身でブラウザの設定を操作することで、Cookieの受信を拒否することも可能です。その場合でも本サイトの閲覧に大きな支障を来すことはございません。ブラウザの設定方法は各ソフトのヘルプページもしくは製造元へお問い合わせください。</p>
                </div>
            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">個人情報管理についてのお問い合わせ先</h2>
                <div class="c-terms-text">
                    <p>個人情報管理についてのお問い合わせは、以下までお願いします。</p>
                    <p>担当：株式会社ウイルテック 個人情報相談窓口受付時間：9時 ～17時（平日のみ対応）<br>
                        TEL：06-6399-9088<br>
                        E-mail：privacy@willtec.jp</p>
                </div>
            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">規約の変更</h2>
                <div class="c-terms-text">
                    <p>当社は、利用者の承諾を得ることなくまた事前予告なく、本規約の内容を変更できるものとします。この場合、本サイトに変更後の本規約が掲示された時点で効力を生じるものとします。本規約変更後に利用者が本サイトを利用した場合、変更後の本規約に同意したものとみなします。</p>
                </div>
            </div>
        </section>

        <section class="c-section-box">
            <div class="c-section-box__content">
                <h2 class="c-heading-blue">準拠法及び管轄</h2>
                <div class="c-terms-text">
                    <p>当社サービス及び本規約の準拠法は日本法とし、当社と利用者等との間で生じる論議・訴訟その他一切の紛争については、東京地方裁判所または東京簡易裁判所を第一審の専属的管轄裁判所とします。</p>
                    <p>付則</p>
                    <p>この規約は2017年12月11日より施行する。</p>
                    <p>2017年12月11日 制定<br>
                        2020年04月01日 改定</p>
                </div>
            </div>
        </section>

        <?php get_template_part(
            'templates/_include/_parts/_bottom-navigation-guide',
            null,
            array(
                'category' => 'terms',
            ),
        ); ?>

        <?php get_template_part('templates/_include/_parts/_contact-navigation'); ?>
    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
