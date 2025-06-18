<?php
//require_once locate_template('classes/initialization/class.willtec-work.initialization.php');
require_once locate_template('classes/job/class.willtec-work.job.php');
require_once locate_template('classes/job/class.willtec-work.job.csv-import.php');
require_once locate_template('classes/job/class.willtec-work.job.csv-export.php');
require_once locate_template('classes/resume/class.willtec-work.resume.php');

require_once locate_template('models/model.willtec-work.job.php');

function _jobs_search_result_rewrite_rule()
{
    // 案件検索結果
    add_rewrite_rule(
        'jobs/search/result/(.*)(?|$)(.*)$',
        'index.php?pagename=jobs/search/result&search_params=$matches[1]&$matches[2]',
        'top'
    );
}

function _jobs_apply_rewrite_rule()
{
    // 応募フォーム
    add_rewrite_rule(
        'jobs/apply/thanks$',
        'index.php?pagename=jobs/apply/thanks',
        'top'
    );

    add_rewrite_rule(
        'jobs/apply/(.*)$',
        'index.php?pagename=jobs/apply&job_no=$matches[1]',
        'top'
    );
}

add_filter('do_redirect_guess_404_permalink', '__return_false');
remove_action('template_redirect', 'wp_old_slug_redirect');

add_action( 'template_redirect', 'is404_redirect' );
function is404_redirect() {
  if ( is_404() ) {
    wp_safe_redirect( home_url( '/' ), 301 );
    exit();
  }
}


add_action('init', '_jobs_search_result_rewrite_rule');
add_action('init', '_jobs_apply_rewrite_rule');

// お仕事応募フォームの完了ページ遷移
function _job_apply_form_after_send($data) {
    $form_key = $data->get_form_key();
    if ($form_key === 'mw-wp-form-333') {
        wp_redirect('/jobs/apply/thanks/');
        exit;
    }
}
add_action('mwform_after_send_mw-wp-form-333', '_job_apply_form_after_send');

// お仕事紹介依頼フォームの完了ページ遷移
function _job_referral_form_after_send($data) {
    $form_key = $data->get_form_key();
    if ($form_key === 'mw-wp-form-334') {
        wp_redirect('/jobs/referral/thanks/');
        exit;
    }
}
add_action('mwform_after_send_mw-wp-form-334', '_job_referral_form_after_send');

function my_query_vars($vars)
{
    $vars[] = 'search_params';
    $vars[] = 'area';
    $vars[] = 'income';
    $vars[] = 'occupation';
    $vars[] = 'kodawari';
    $vars[] = 'job_no';
    $vars[] = 'page_no';
    $vars[] = 'fw_search';

    return $vars;
}

add_filter('query_vars', 'my_query_vars');

function _custom_menu_order($menu_order)
{
    if (!$menu_order) return true;

    return array(
        'index.php',    // ダッシュボード
        'separator1', // セパレーター
        'edit.php?post_type=cpt_job',
        'edit.php?post_type=cpt_feature',
        'edit.php?post_type=cpt_media',
        'edit.php?post_type=cpt_news',
        'edit.php?post_type=cpt_interview',
        'edit.php?post_type=cpt_glossary',
        'edit.php?post_type=cpt_faq',
        'edit.php?post_type=__cpt_resume_form',
        'edit.php?post_type=mw-wp-form',
        'edit.php?post_type=cpt_suggestwords',
        'users.php',
        'separator2',
        'edit.php',
        'edit.php?post_type=page',
    );
}

add_filter('custom_menu_order', '_custom_menu_order');
add_filter('menu_order', '_custom_menu_order');

add_theme_support('post-thumbnails');

// URLスラッグの自動生成（日本語を変換する）
function auto_post_slug( $slug, $post_ID, $post_status, $post_type ) {
    if ( preg_match( '/(%[0-9a-f]{2})+/', $slug ) ) {
        $slug = utf8_uri_encode( str_replace('cpt_', '', $post_type )) . '-' . $post_ID;
    }
    return $slug;
}
add_filter( 'wp_unique_post_slug', 'auto_post_slug', 10, 4 );

// 求人件数取得API-EntryPoint
function add_rest_api_entrypoint() {
    register_rest_route('wp/willtec', '/job-count', array(
        'methods' => 'GET',
        'callback' => 'get_job_count',
    ));
}
add_action('rest_api_init', 'add_rest_api_entrypoint');

function get_job_count(WP_REST_Request $req): array
{
    $query_params = $req->get_query_params();
    if (!isset($query_params['search_params'])) {
        $query_params['search_params'] = '';
    }
    $query_params['search_params'] = urldecode($query_params['search_params']);
    $search_area_terms =  get_terms(
        array(
            'taxonomy' => 'tax_job_area',
            'hide_empty' => false,
            'slug' => explode(',', $query_params['search_params']),
        ),
    );
    $search_occupation_terms = get_terms(
        array(
            'taxonomy' => 'tax_job_occupation',
            'hide_empty' => false,
            'slug' => explode(',', $query_params['search_params']),
        ),
    );
    $search_income_terms = get_terms(
        array(
            'taxonomy' => 'tax_job_income',
            'hide_empty' => false,
            'slug' => explode(',', $query_params['search_params']),
        ),
    );
    $search_special_terms = get_terms(
        array(
            'taxonomy' => 'tax_job_special',
            'hide_empty' => false,
            'slug' => explode(',', $query_params['search_params']),
        ),
    );
    $search_fw_search = $query_params['fw_search'];

    $query = Job::get_wp_query(
        array(
            'job_area_term_ids' => array_map(fn($v) => $v->term_id, $search_area_terms),
            'job_occupation_term_ids' => array_map(fn($v) => $v->term_id, $search_occupation_terms),
            'job_income_term_ids' => array_map(fn($v) => $v->term_id, $search_income_terms),
            'job_special_term_ids' => array_map(fn($v) => $v->term_id, $search_special_terms),
            'fw_search' => $search_fw_search,
        ),
    );
    return array(
        array(
            'number' => count($query->posts),
        )
    );
}

// Authorアーカイブページを無効化
function disable_author_archive() {
    if( preg_match('#/author/.+#', $_SERVER['REQUEST_URI']) ){
        wp_redirect( esc_url('/'), 301);
        exit;
    }
}
add_action('init', 'disable_author_archive');

// Wordpressのバージョン情報をHTMLに出力しない
remove_action('wp_head', 'wp_generator');

// サイトマップからユーザーを外す
function remove_user_archive_from_sitemap ($provider, $name) {
    if ('users' === $name) {
        return false;
    }
    return $provider;
}
add_filter('wp_sitemaps_add_provider', 'remove_user_archive_from_sitemap', 10, 2);

// MW WP Formでpタグ等が挿入されることを防ぐ
function mvwpform_autop_filter() {
    if (class_exists('MW_WP_Form_Admin')) {
        $mw_wp_form_admin = new MW_WP_Form_Admin();
        $forms = $mw_wp_form_admin->get_forms();
        foreach ($forms as $form) {
            add_filter('mwform_content_wpautop_mw-wp-form-' . $form->ID, '__return_false');
        }
    }
}
mvwpform_autop_filter();

function _show_policy(): string
{
    return <<<"EOT"
<div class="p-policy-inline-text">
  <p>
    個人情報保護への取組<br>
    株式会社ウイルテック（以下、「当社」）は、業務上多くの個人情報を取り扱うことから、個人情報を保護することは重大な社会的責務であるとともに、社会の信頼を得て企業活動を推進するために不可欠であると認識しています。
  </p>

  <p>この考え方に基づき、個人情報に関する法規制等の遵守、個人情報保護マネジメントシステムを構築し、「個人情報保護方針」を下記のとおり制定しています。</p>

  <p>当社の役員および従業員（以下、従業者という）は、このマネジメントシステムを遵守することで個人情報の適切な取り扱いと管理徹底を推進いたします。</p>

  <p>
    ■個人情報保護方針<br>
    個人情報の取得<br>
    個人情報の取得において、ご本人に利用目的をあらかじめ通知・公表、またはその都度書面による明示によって明らかにし、適法かつ公正な手段によって取得いたします。<br>
    個人情報の利用<br>
    個人情報の利用に関し、ご本人にあらかじめ通知・公表、または同意いただいた利用目的の範囲内で利用し、目的外での利用は行いません。ただし、個人情報保護法において例外的にご本人の同意を得る必要がない場合においては、あらかじめ通知等にて明らかにした目的以外での利用を行うことがあります。<br>
    個人情報の提供<br>
    取得した個人情報に関し、ご本人の同意を得ることなく第三者に提供することはありません。<br>
    個人情報の安全管理措置<br>
    個人情報の正確性および安全性確保のために、利用目的の達成に必要な範囲内において、個人データを正確かつ最新の内容に保つとともに、利用する必要がなくなったときは、当該個人データを遅滞なく消去するよういたします。また、個人情報への不正アクセス，個人情報の漏えい，滅失または毀損の予防措置を実施し、問題発生時には速やかに是正措置を実施いたします。<br>
    従業者および委託先の監督<br>
    個人情報の安全管理のために、従業者に対する必要かつ適切な監督、ならびに定期的に適切な教育を行います。 個人情報の処理等を外部に委託する場合には、十分な個人情報の保護水準を満たしていると認められる事業者を選定し安全管理が図られるよう委託先に対し、必要かつ適切な監督を行います。<br>
    個人情報の開示等<br>
    ご本人より当社が保有する個人情報の開示等（利用目的の通知・開示・訂正・追加・利用停止・削除）の請求があった場合、ご本人が容易かつ的確に開示等の請求をすることができるよう、保有する個人情報の提供その他ご本人の利便を考慮した適切な措置を実施いたします。（なお、開示に関し、開示を拒否できる場合を除きます。）<br>
    苦情等への対応<br>
    個人情報の取扱いについてご本人から苦情および相談があった場合には、適切かつ迅速に対応し、そのための必要な体制の整備に努めます。<br>
    継続的な改善・向上<br>
    当社は、関連する法令、その他の規範を遵守すると共に、社会的環境の変化に合わせ、個人情報保護に対する取り組みの定期的な見直しを行い、個人情報保護マネジメントシステムの継続的改善・向上に努めます。<br>
    2008年12月 1日制定<br>
    2022年4月1日改訂<br>
    株式会社ウイルテック<br>
    代表取締役社長執行役員 宮城 力<br><br>
    ■個人情報の取り扱いについて<br>
    株式会社ウイルテック（以下、「当社」）では、いただいた個人情報の取り扱いについて、「個人情報の保護に関する法律」に基づき以下の通り定めております。内容の確認、同意の上ご提供いただきますようお願い申し上げます。
  </p>

  <p>ご本人から直接書面（ウェブページを含みます。）に記載された個人情報を取得する場合（直接書面取得）は、当該書面中に利用目的を明示いたします。それ以外で個人情報（写真・動画・画像等の特定の個人を識別できる情報を含みます。）を取得する場合は、次の利用目的の範囲内で取り扱うものとします。</p>

  <p>
    提供の任意性<br>
    当社がご本人に個人情報の提供をお願いした場合、ご本人から当社への個人情報の提供はあくまでも任意です。情報を提供いただけない場合は、ご要望におこたえできない可能性があります。<br>
    個人情報の利用目的<br>
    当社が取得する個人情報の利用目的は次の通りです。<br>
    採用・募集活動における応募者への情報提供および連絡のため<br>
    人事労務管理における雇用管理、健康管理、給与等の支払い、社会保険関連手続、源泉徴収手続、労働時間管理、災害等の緊急時の連絡、その他人事労務管理に必要な事務処理を適切かつ円滑に行うため<br>
    営業活動などのお取引に関する折衝、連絡、相談、検討、受発注、決済、対応などのため<br>
    福利厚生で提供する施設やサービスの利用開始・終了等、業務上必要な保険またはコーポレートカードの加入・脱退等に伴う手続き、その他業務に必要な事務処理を適切かつ円滑に行うため<br>
    社内システム、社内技術等を利用した業務改善活動、業務支援活動および教育活動に伴う事務処理を適切かつ円滑に行うため<br>
    マーケティング活動、広報活動の推進および改善を目的とする調査に必要な調査対象者の特定、問合せ、宛名ラベル作成を含む事務処理を適切かつ円滑に行うため
    広報活動、求人活動の推進に伴う、社内報、コーポレートページ、求人誌、求人サイトを含む関連媒体への掲載のため<br>
    当社施設来訪者に関する管理のため<br>
    なお、上記目的以外で利用する場合は、個人情報取得の際にあらかじめ明示いたします。
  </p>

  <p>
    個人情報の第三者提供について<br>
    当社は、提供していただいた個人情報を適切に管理し、あらかじめご本人の同意を得た場合のみ第三者に提供いたします。なお、次に該当する場合は、予めご本人の同意を得ることなく第三者に提供いたします。<br>
    法令に基づく場合<br>
    人の生命、身体または財産の保護に必要で、本人の同意を得ることが困難であるとき<br>
    公衆衛生の向上または児童の健全な育成推進に特に必要で、本人の同意を得ることが困難であるとき<br>
    国の機関もしくは地方公共団体またはその委託を受けた者が法令の定める事務を遂行するのに協力が必要で、その事務遂行に支障になるおそれがあるとき<br>
    オプトアウトにより第三者に提供するとき<br>
    業務を委託する場合の個人情報の預託<br>
    当社においては、提供していただいた個人情報を、社内報の発送、福利厚生情報等の提供、名刺印刷等のため、当社のグループ会社である「株式会社ウイルハーツ」に預託いたします。この場合、当社と株式会社ウイルハーツにおいては、安全管理対策を契約において義務付けており、適正な個人情報の取り扱いが行われるよう監督を行っております。<br>
    個人情報の共同利用<br>
    当社は、ウイルテックグループ会社における各社特有のサービスを提供するために、ご提供頂いた個人情報を次のとおり共同利用いたします。なお、共同利用の取り扱いについては、今後必要に応じて見直しをさせていただくことがあります。<br>
    共同して利用する個人情報の項目<br>
    氏名、年齢、性別、最終学歴、職歴・経験職務、スキル、就業状況、その他個人について社内システムに登録されている情報<br>
    共同して利用する者の範囲<br>
    ウイルテックグループ各社<br>
    共同して利用する者の利用目的<br>
    ウイルテックグループ各社が提供する労働者派遣・職業紹介を含む事業サービスのご案内やご提案<br>
    事業および管理業務の適切かつ円滑な運営<br>
    共同して利用する個人情報の管理責任者<br>
    株式会社ウイルテック<br>
    取得方法<br>
    求職の申込み、履歴書、入社時登録等によって取得した個人情報を、ウイルテックグループ各社が共同で利用するシステムによって共有します。<br>
    個人情報に関する問い合わせ対応について<br>
    利用目的の通知および個人情報の開示・訂正・利用停止等に係わる手順<br>
    個人情報相談窓口に「利用目的の通知」「開示」「訂正」「利用停止」等の依頼をお申し出ください。申請書を送付いたします。<br>
    申請の際には、必要事項を記入済みの申請書および当社指定の本人確認書類が必要となります。 また、代理人による申請の場合は、代理人確認書類も必要となります。詳細は個人情報相談窓口へお問合せください。 当社にて、提出書類およびご本人であることを確認させていただいた上で、対応いたします。 なお、申請に応じられない場合は、その理由を速やかにご連絡いたします。<br>
    手数料および支払方法<br>
    当社が保有する個人情報を「開示」する場合のみ、手数料を徴収させていただきます。 具体的な金額、支払方法等につきましては送付いたしますご案内資料をご確認ください。<br>
    当社の個人情報に関するお問い合わせは、以下の窓口で承ります。お問い合わせの内容により必要な 書類提出や質問へのご回答をお願いすることがあります。<br>
    担当 ： 株式会社ウイルテック 個人情報相談窓口<br>
    受付時間：9：00 ～ 17：00（平日のみ対応）<br>
    TEL：06-6399-9088<br>
    E-mail：privacy@willtec.jp
  </p>
</div>
EOT;
}

add_shortcode('show_policy', '_show_policy');

function _current_job_no(): string
{
    $job_no = get_query_var('job_no');
    return $job_no ?? '';
}

function _current_job_title(): string
{
    $job_no = get_query_var('job_no');
    $query = new WP_Query(
        array(
            'post_type' => 'cpt_job',
            'name' => $job_no,
        )
    );
    $posts = $query->get_posts();

    if ($posts && is_array($posts) && count($posts) > 0) {
        $job = new Job($posts[0]);
        return $job->_h('お仕事紹介');
    }
    return '';
}

add_shortcode('show_current_job_no', '_current_job_no');
add_shortcode('show_current_job_title', '_current_job_title');

//ブログカード用コード
// 記事IDを指定してdescriptionを取得
function ltl_get_the_excerpt($post_id){
global $post;
$post_bu = $post;
$post = get_post($post_id);
setup_postdata($post_id);
//YoastSEOを使っている場合：上記のコードを以下のコードに変更する
$output = get_post_meta($post_id,'_yoast_wpseo_metadesc',true);//YoastSEOの場合
$post = $post_bu;
return $output;
}

//ショートコード
function nlink_scode($atts) {
extract(shortcode_atts(array(
'url'=>"",
'title'=>"",
'excerpt'=>""
),$atts));

$id = url_to_postid($url);//URLから記事IDを取得

$no_image = '/assets/img/top/logo-thumbnail.png';//アイキャッチ画像がない記事に使う画像URL

//記事タイトルを取得
if(empty($title)){
$title = esc_html(get_the_title($id));
}
//descriptionを取得
if(empty($excerpt)){
$excerpt = esc_html(ltl_get_the_excerpt($id));
}

//アイキャッチ画像を取得
if(has_post_thumbnail($id)) {
$img = wp_get_attachment_image_src(get_post_thumbnail_id($id),'medium');
$img_tag = "<img src='" . $img[0] . "' alt='{$title}'/>";
}else{
$img_tag ='<img src="'.$no_image.'" alt="" width="'.$img_width.'" height="'.$img_height.'" />';
}

$nlink .=' <div>
<a class="card-link longcard-link" href="'. $url .'" title="'.$title.'" target="_blank" rel="noopener">
<span class="longcard-img">'. $img_tag .'</span>
<span class="blogcard-content blogcard-text">
<span class="blogcard-title">'. $title .' </span>
<span class="blog-card-excerpt-long">'. $excerpt .'</span>
</span></a></div>';

return $nlink;
}

add_shortcode("nlink", "nlink_scode");

//WP_Mail_SMTPプラグインのSMTPパスワード認証方法を平文に変更
add_filter( 'wp_mail_smtp_custom_options', function( $phpmailer ) {
    $phpmailer->AuthType = 'LOGIN';
    return $phpmailer;
} );

add_filter('wpseo_canonical', function ($canonical) {
    $requestUri = strtok($_SERVER['REQUEST_URI'], '?'); // クエリを削除
    $requestUri = rtrim($requestUri, '/') . '/'; // 末尾に必ず '/' をつける
    return home_url(add_query_arg([], $requestUri));
});

add_filter('wpseo_title', function ($title) {
    if (is_parent_slug_c('jobs') || is_parent_slug_c('search')) {
        return get_the_title()."の求人採用・お仕事探しならウイルタス";
    }
});

add_filter('wpseo_opengraph_title', function ($og_title) {
    if (is_parent_slug_c('jobs') || is_parent_slug_c('search')) {
        return get_the_title()."の求人採用・お仕事探しならウイルタス";
    }
});

function is_parent_slug_c($slug) {
    global $post;
    if (!isset($post->post_parent) || $post->post_parent == 0) {
        return false;
    }
    $parent = get_post($post->post_parent);
    return $parent && $parent->post_name === $slug;
}

function updateYoatSeoTitle() {
    $search_params = explode('/', get_query_var('search_params'));
    $search_area = explode(',', get_query_var('area'));
    $search_occupation = explode(',', get_query_var('occupation'));
    $search_income = explode(',', get_query_var('income'));
    $search_special = explode(',', get_query_var('kodawari'));

    $search_area_terms = get_terms(
        array(
            'taxonomy' => 'tax_job_area',
            'hide_empty' => false,
            'slug' => array_merge($search_params, $search_area),
        ),
    );
    $search_occupation_terms = get_terms(
        array(
            'taxonomy' => 'tax_job_occupation',
            'hide_empty' => false,
            'slug' => array_merge($search_params, $search_occupation),
        ),
    );
    $search_income_terms = get_terms(
        array(
            'taxonomy' => 'tax_job_income',
            'hide_empty' => false,
            'slug' => array_merge($search_params, $search_income),
        ),
    );
    $search_special_terms = get_terms(
        array(
            'taxonomy' => 'tax_job_special',
            'hide_empty' => false,
            'slug' => array_merge($search_params, $search_special),
        ),
    );
    
    $list = array();

    $areaName = count($search_area_terms) ? (count($search_area_terms) > 1 ? $search_area_terms[0]->name.'など' : $search_area_terms[0]->name) : '';
    $occupationName = count($search_occupation_terms) ? $search_occupation_terms[0]->name : '';
    $incomeName = count($search_income_terms) ? $search_income_terms[0]->name : '';
    $specialName = count($search_special_terms) ? $search_special_terms[0]->name : '';
    
    if ($specialName || $incomeName || $occupationName) {
        $list[] = $areaName ? $areaName . "の" : '';
        $list[] = $occupationName ? $occupationName."の" : '';
    }
    if ($specialName || $incomeName) {
        $list[] = $incomeName ? $incomeName."の" : '';
    }
    if ($specialName) {
        $list[] = $specialName."の";
    } elseif ((empty($incomeName) && empty($occupationName)) && $areaName) {     
        $list[] = $areaName."の製造業・工場";
    }
    $s = implode('', $list);
    if (strlen($s)) {
        $s .= '求人採用・お仕事探しならウイルタス';
        return $s;
    }
}

add_action('template_redirect', function () {
    if (is_admin() || wp_doing_ajax()) return;

    $current_uri = $_SERVER['REQUEST_URI'];

    if (preg_match('#^/(jobs/jobs/([^/?]+)#i', $current_uri, $matches)) {
        $prefix     = $matches[1];
        $slug       = $matches[3];
        $fixed_slug = ucfirst($slug);

        if ($slug !== $fixed_slug) {
            $query_string = $_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : '';
            $redirect_url = home_url("/$prefix/$fixed_slug/") . $query_string;

            wp_redirect($redirect_url, 301);
            exit;
        }
    }
});

// MW WP Form に line_user_id の値を登録(セッション管理)
add_action('init', function () {
    if (session_status() === PHP_SESSION_NONE) {

        $session_lifetime = 259200; //3日間の有効期間(秒)
        session_set_cookie_params([
            'lifetime' => $session_lifetime, 
            'path' => '/',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.gc_maxlifetime', $session_lifetime);
        session_start();
    }
    if (isset($_GET['userinfo_sender_id'])) {
        $_SESSION['line_user_param'] = $_GET['userinfo_sender_id'];
    }
});
