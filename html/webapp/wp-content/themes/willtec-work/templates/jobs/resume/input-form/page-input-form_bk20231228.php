<?php
ob_start();

class PageType
{
    const Input = 0;
    const Confirm = 1;
    const Complete = 2;
}

$mode = PageType::Input;

$data = array(
    'input_date' => array(
        'year' => date('Y'),
        'month' => date('n'),
        'day' => date('j'),
    ),
    'name' => '',
    'name_kana' => '',
    'birth_date' => array(
        'year' => '',
        'month' => '',
        'day' => '',
    ),
    'gender' => '',
    'zip_code' => '',
    'address' => '',
    'address_kana' => '',
    'phone' => '',
    'mail' => '',
    'zip_code2' => '',
    'address2' => '',
    'address_kana2' => '',
    'phone2' => '',
    'mail2' => '',
    'photo' => '',
    'academic_background' => array(
        array(
            'year' => '',
            'month' => '',
            'entry' => '',
        ),
    ),
    'work_experience' => array(
        array(
            'year' => '',
            'month' => '',
            'entry' => '',
        ),
    ),
    'licenses' => array(
        array(
            'year' => '',
            'month' => '',
            'entry' => '',
        ),
    ),
    'motive' => '',
    'commuting_time' => array(
        'hour' => '',
        'minute' => '',
    ),
    'foster_family' => '',
    'spouse' => '',
    'spousal_support' => '',
    'wishes' => '',
);

//if (isset($_POST['btn_confirm']) || isset($_POST['btn_back']) || isset($_POST['btn_submit'])) {
if (isset($_POST['submit_btn_name'])) {
    $data = $_POST['data'];

    // js側で処理している項目を別設定
    // 氏名・かな
    $data['name'] = $_POST['namae'];
    $data['name_kana'] = $_POST['kana'];

    // 学歴（最大18行：1 <= [n] <= 18）
    //       年　：g-block[n]-1
    //       月　：g-block[n]-2
    //       内容：g-block[n]-3
    for ($n = 1; $n <= 18; $n++) {
        if (isset($_POST[sprintf("g-block%d-1", $n)])) {
            $data['academic_background'][] = array(
                'year' => $_POST[sprintf('g-block%d-1', $n)],
                'month' => $_POST[sprintf('g-block%d-2', $n)],
                'entry' => $_POST[sprintf('g-block%d-3', $n)],
            );
        }
    }

    // 職歴（最大18行：1 <= [n] <= 18）
    //       年　：s-block[n]-1
    //       月　：s-block[n]-2
    //       内容：s-block[n]-3
    for ($n = 1; $n <= 18; $n++) {
        if (isset($_POST[sprintf("s-block%d-1", $n)])) {
            $data['work_experience'][] = array(
                'year' => $_POST[sprintf('s-block%d-1', $n)],
                'month' => $_POST[sprintf('s-block%d-2', $n)],
                'entry' => $_POST[sprintf('s-block%d-3', $n)],
            );
        }
    }

    // 免許・資格（最大7行：1 <= [n] <= 7）
    //       年　：m-block[n]-1
    //       月　：m-block[n]-2
    //       内容：m-block[n]-3
    for ($n = 1; $n <= 18; $n++) {
        if (isset($_POST[sprintf("m-block%d-1", $n)])) {
            $data['licenses'][] = array(
                'year' => $_POST[sprintf('m-block%d-1', $n)],
                'month' => $_POST[sprintf('m-block%d-2', $n)],
                'entry' => $_POST[sprintf('m-block%d-3', $n)],
            );
        }
    }

//    if (isset($_POST['btn_confirm'])) {
    if ($_POST['submit_btn_name'] == 'btn_confirm') {
        $mode = PageType::Confirm;

//    } else if (isset($_POST['btn_submit'])) {
    } else if ($_POST['submit_btn_name'] == 'btn_submit') {
        $mode = PageType::Complete;

        $RESUME_CONFIG_NAME = '_willtec_work_resume_configs';
        $default_config = serialize(array(
            'resume_form' => array(
                'mail_subject' => '',
                'mail_sender' => '',
                'mail_reply_to' => '',
                'mail_content' => '',
                'mail_from' => '',
                'mail_to' => '',
                'mail_cc' => '',
                'mail_bcc' => '',
                'admin_mail_subject' => '',
                'admin_mail_sender' => '',
                'admin_mail_reply_to' => '',
                'admin_mail_content' => '',
                'mail_return_path' => '',
                'admin_mail_from' => '',
            )
        ));
        $config = unserialize(get_option($RESUME_CONFIG_NAME, $default_config));

        // DBへ保存
        $post = array(
            'post_title' => $config['resume_form']['admin_mail_subject'],
            'post_content' => serialize($data),
            'post_type' => '__cpt_resume_form',
            'post_status' => 'publish',
        );
        $post_id = wp_insert_post($post);

        // PDF生成
        $resume_path = Willtec_Work_Resume::createPdf($post_id);

        // メール通知
        Willtec_Work_Resume::sendMail($post_id);
    }
}

$_head_args = array(
    'description' => '',
    'keywords' => '',
    'title' => '履歴書作成フォーム',
);

// 西暦-年オプション
$year_options = array();
for ($n = 0; $n < 3; $n++) {
    $year_options[] = date('Y', strtotime(sprintf('+%d year', $n)));
}

// 西暦+和暦-年オプション
$era_year_options = array();
for ($n = 1950; $n < intval(date('Y')) + 1; $n++) {
    $wareki = japanese_imperial_year($n);
    $era_year_options[] = array('key' => strval($n), 'value' => sprintf('%d年（%s）', $n, $wareki));
}

// 和暦変換
function japanese_imperial_year($year): string
{
    $eras = array(
        array('year' => 2018, 'name' => '令和'),
        array('year' => 1988, 'name' => '平成'),
        array('year' => 1925, 'name' => '昭和'),
        array('year' => 1911, 'name' => '大正'),
        array('year' => 1867, 'name' => '明治'),
    );

    foreach ($eras as $era) {
        $base_year = $era['year'];
        $era_name = $era['name'];

        if ($year > $base_year) {
            $era_year = $year - $base_year;
            if ($era_year == 1) {
                return $era_name . '元年';
            }
            return $era_name . $era_year . '年';
        }
    }

    return '';
}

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
                        'name' => 'お仕事を探す',
                        'item' => home_url() . '/jobs/search/',
                    ),
                    array(
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => '履歴書作成フォーム',
                    )
                )
            )
        ) .
        '</script>';
    ?>
    <script src="/assets/js/jquery.autoKana.js"></script>
    <script src="/assets/js/jquery.validate.min.js"></script>
    <script src="/assets/js/messages_ja.min.js"></script>
    <script src="/assets/js/form.js"></script>
    <script src="/assets/js/yubinbango.js"></script>
    <script src="/assets/js/cropper.js"></script>
    <!--<script src="/assets/js/garlic.min.js"></script>-->
    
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
                <!-- 完了画面 -->
                <?php if ($mode === 2): ?>
                    <div class="p-form-step -current3">
                        <div class="p-form-step__step">入力</div>
                        <div class="p-form-step__step">確認</div>
                        <div class="p-form-step__step">完了</div>
                    </div>

                    <div class="c-lead-text -sp-left">
                        <p>履歴書を受け付けました。</p>
                    </div>

                    <div class="c-btn-wrap">
                        <a href="<?php echo $resume_path; ?>" download="resume.pdf" class="c-basic-btn -w480">PDFダウンロード</a>
                    </div>

                    <div class="c-btn-wrap">
                        <a href="/" class="c-basic-btn -arrow-l -w480">トップページへ戻る</a>
                    </div>

                    <!-- 確認画面 -->
                <?php elseif ($mode === 1): ?>
                    <form action="" class="js-resume-input-form-confirm" method="post">

                        <div class="c-lead-text -sp-left">
                            <p>内容をご確認の上、送信ボタンをクリックしてください。</p>
                        </div>
                        <div class="p-form-step -current2">
                            <div class="p-form-step__step">入力</div>
                            <div class="p-form-step__step">確認</div>
                            <div class="p-form-step__step">完了</div>
                        </div>

                        <div class="p-form-section">
                            <table class="c-form-table">
                                <tr>
                                    <th>日付 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <span>
                                            <?php
                                            echo sprintf("%s 年 %s 月 %s 日",
                                                $data['input_date']['year'],
                                                $data['input_date']['month'],
                                                $data['input_date']['day'],
                                            );
                                            ?>
                                        </span>
                                        <input type="hidden" name="data[input_date][year]"
                                               value="<?php echo $data['input_date']['year']; ?>">
                                        <input type="hidden" name="data[input_date][month]"
                                               value="<?php echo $data['input_date']['month']; ?>">
                                        <input type="hidden" name="data[input_date][day]"
                                               value="<?php echo $data['input_date']['day']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>名前 <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <span><?php echo $data['name']; ?></span>
                                        <input type="hidden" name="namae" value="<?php echo $data['name']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>名前（ふりがな） <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <span><?php echo $data['name_kana']; ?></span>
                                        <input type="hidden" name="kana" value="<?php echo $data['name_kana']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>生年月日 <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <span>
                                            <?php
                                            echo sprintf('%s 年 %s月 %s日',
                                                $data['birth_date']['year'],
                                                $data['birth_date']['month'],
                                                $data['birth_date']['day'],
                                            )
                                            ?>
                                        </span>
                                        <input type="hidden" name="data[birth_date][year]"
                                               value="<?php echo $data['birth_date']['year']; ?>">
                                        <input type="hidden" name="data[birth_date][month]"
                                               value="<?php echo $data['birth_date']['month']; ?>">
                                        <input type="hidden" name="data[birth_date][day]"
                                               value="<?php echo $data['birth_date']['day']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>性別 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <span><?php echo $data['gender'] ?? ''; ?></span>
                                        <input type="hidden" name="data[gender]"
                                               value="<?php echo $data['gender']; ?>">
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">現住所 <span class="c-icon-require">必須</span></h2>
                            <table class="c-form-table">
                                <tr>
                                    <th>住所 <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <span>
                                            <?php echo sprintf('〒%s %s',
                                                $data['zip_code'],
                                                $data['address'],
                                            ) ?>
                                        </span>
                                        <input type="hidden" name="data[zip_code]"
                                               value="<?php echo $data['zip_code']; ?>">
                                        <input type="hidden" name="data[address]"
                                               value="<?php echo $data['address']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>住所（ふりがな） <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <span><?php echo $data['address_kana'] ?? ''; ?></span>
                                        <input type="hidden" name="data[address_kana]"
                                               value="<?php echo $data['address_kana']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>電話番号 <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <span><?php echo $data['phone'] ?? ''; ?></span>
                                        <input type="hidden" name="data[phone]"
                                               value="<?php echo $data['phone']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>メールアドレス <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <span><?php echo $data['mail'] ?? ''; ?></span>
                                    </td>
                                    <input type="hidden" name="data[mail]"
                                           value="<?php echo $data['mail']; ?>">
                                </tr>
                            </table>
                        </section>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">連絡先</h2>
                            <table class="c-form-table">
                                <tr>
                                    <th>住所 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <span>
                                            <?php echo sprintf('〒%s %s',
                                                $data['zip_code2'],
                                                $data['address2'],
                                            ) ?>
                                        </span>
                                        <input type="hidden" name="data[zip_code2]"
                                               value="<?php echo $data['zip_code2']; ?>">
                                        <input type="hidden" name="data[address2]"
                                               value="<?php echo $data['address2']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>住所（ふりがな） <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <span><?php echo $data['address_kana2'] ?? ''; ?></span>
                                        <input type="hidden" name="data[address_kana2]"
                                               value="<?php echo $data['address_kana2']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>電話番号 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <span><?php echo $data['phone2'] ?? ''; ?></span>
                                        <input type="hidden" name="data[phone2]"
                                               value="<?php echo $data['phone2']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>メールアドレス <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <span><?php echo $data['mail2'] ?? ''; ?></span>
                                    </td>
                                    <input type="hidden" name="data[mail2]"
                                           value="<?php echo $data['mail2']; ?>">
                                </tr>
                            </table>
                        </section>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">証明写真 <span class="c-icon-require">必須</span></h2>
                            <table class="c-form-table">
                                <tr>
                                    <th></th>
                                    <td colspan="2" class="-td-full">
                                        <div class="p-photo-example -vertical-center">
                                            <div class="p-photo-example__column -image">
                                                <img src="<?php
                                                if (isset($data['photo']) && !empty($data['photo'])) {
                                                    echo $data['photo'];
                                                } else {
                                                    echo '/assets/img/jobs/resume/input-form/photo_id_gray.png';
                                                }
                                                ?>" alt=""
                                                     id="result-img">
                                            </div>
                                            <input type="hidden" name="data[photo]"
                                                   value="<?php echo $data['photo']; ?>">
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </section>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">学歴・職歴（最大21行） <span
                                        class="c-icon-require -option">任意</span></h2>
                            <table class="c-form-table">
                                <tr>
                                    <th>学歴 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <?php $block = 1; ?>
                                        <?php foreach ($data['academic_background'] as $academic_background): ?>
                                            <p>
                                                <?php
                                                echo sprintf('%s年%s月 %s',
                                                    $academic_background['year'],
                                                    $academic_background['month'],
                                                    $academic_background['entry'],
                                                );
                                                ?>
                                            </p>
                                            <input type="hidden" name="<?php echo sprintf('g-block%d-1', $block); ?>"
                                                   value="<?php echo $academic_background['year']; ?>">
                                            <input type="hidden" name="<?php echo sprintf('g-block%d-2', $block); ?>"
                                                   value="<?php echo $academic_background['month']; ?>">
                                            <input type="hidden" name="<?php echo sprintf('g-block%d-3', $block); ?>"
                                                   value="<?php echo $academic_background['entry']; ?>">
                                            <?php $block++; ?>
                                        <?php endforeach; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>職歴 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <?php $block = 1; ?>
                                        <?php foreach ($data['work_experience'] as $work_experience): ?>
                                            <p>
                                                <?php
                                                echo sprintf('%s年%s月 %s',
                                                    $work_experience['year'],
                                                    $work_experience['month'],
                                                    $work_experience['entry'],
                                                );
                                                ?>
                                            </p>
                                            <input type="hidden" name="<?php echo sprintf('s-block%d-1', $block); ?>"
                                                   value="<?php echo $work_experience['year']; ?>">
                                            <input type="hidden" name="<?php echo sprintf('s-block%d-2', $block); ?>"
                                                   value="<?php echo $work_experience['month']; ?>">
                                            <input type="hidden" name="<?php echo sprintf('s-block%d-3', $block); ?>"
                                                   value="<?php echo $work_experience['entry']; ?>">
                                            <?php $block++; ?>
                                        <?php endforeach; ?>
                                    </td>
                                </tr>
                            </table>
                        </section>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">免許・資格（最大7行） <span
                                        class="c-icon-require -option">任意</span></h2>
                            <table class="c-form-table">
                                <tr>
                                    <th></th>
                                    <td colspan="2" class="-td-full">
                                        <?php $block = 1; ?>
                                        <?php foreach ($data['licenses'] as $license): ?>
                                            <p>
                                                <?php
                                                echo sprintf('%s年%s月 %s',
                                                    $license['year'],
                                                    $license['month'],
                                                    $license['entry'],
                                                );
                                                ?>
                                            </p>
                                            <input type="hidden" name="<?php echo sprintf('m-block%d-1', $block); ?>"
                                                   value="<?php echo $license['year']; ?>">
                                            <input type="hidden" name="<?php echo sprintf('m-block%d-2', $block); ?>"
                                                   value="<?php echo $license['month']; ?>">
                                            <input type="hidden" name="<?php echo sprintf('m-block%d-3', $block); ?>"
                                                   value="<?php echo $license['entry']; ?>">
                                            <?php $block++; ?>
                                        <?php endforeach; ?>
                                    </td>
                                </tr>
                            </table>
                        </section>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">その他</h2>
                            <table class="c-form-table">
                                <tr>
                                    <th>志望の動機、自己PR、趣味、特技など <span class="c-icon-require -option">任意</span>
                                    </th>
                                    <td>
                                        <span><?php echo nl2br($data['motive'] ?? ''); ?></span>
                                        <input type="hidden" name="data[motive]" value="<?php echo $data['motive']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>通勤時間 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <span>
                                            <?php
                                            echo sprintf("約 %s時間 %s分",
                                                $data['commuting_time']['hour'],
                                                $data['commuting_time']['minute'],
                                            );
                                            ?>
                                        </span>
                                        <input type="hidden" name="data[commuting_time][hour]"
                                               value="<?php echo $data['commuting_time']['hour']; ?>">
                                        <input type="hidden" name="data[commuting_time][minute]"
                                               value="<?php echo $data['commuting_time']['minute']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>扶養家族（配偶者を除く） <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <span><?php echo sprintf('%s 人', $data['foster_family']); ?></span>
                                        <input type="hidden" name="data[foster_family]"
                                               value="<?php echo $data['foster_family']; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>配偶者 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <span><?php echo $data['spouse'] ?? '' ?></span>
                                        <input type="hidden" name="data[spouse]"
                                               value="<?php echo $data['spouse'] ?? ''; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>配偶者の扶養義務 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <span><?php echo $data['spousal_support'] ?? ''; ?></span>
                                        <input type="hidden" name="data[spousal_support]"
                                               value="<?php echo $data['spousal_support'] ?? ''; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <th>本人希望記入欄 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <span><?php echo nl2br($data['wishes']); ?></span>
                                        <input type="hidden" name="data[wishes]" value="<?php echo $data['wishes']; ?>">
                                    </td>
                                </tr>
                            </table>
                        </section>

                        <div class="c-btn-wrap -center -vertical">
                            <input type="submit" name="btn_submit" value="送信する" class="js-submit-btn c-basic-btn -arrow-bg-r -w480">
                            <button type="submit" name="btn_back" value="入力画面へ戻る" class="js-back-btn c-white-btn -arrow-l">
                                入力画面へ戻る
                            </button>
                        </div>
                        <input type="hidden" name="submit_btn_name" class="js-submit-btn-name" value="">
                    </form>

                <?php else: ?>
                    <!-- 入力画面 -->
                    <form action="" method="post" enctype="multipart/form-data" class="js-form-validation" data-persist="garlic">

                        <div class="c-lead-text -sp-left">
                            <p>履歴書の作成がまだの方はこちらから作成できます。<br>
                                ご自由にご活用ください。</p>
                        </div>
                        <div class="p-form-step -current1">
                            <div class="p-form-step__step">入力</div>
                            <div class="p-form-step__step">確認</div>
                            <div class="p-form-step__step">完了</div>
                        </div>

                        <div class="p-form-section">
                            <table class="c-form-table">
                                <tr>
                                    <th>日付 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <div class="c-form-parts-gap -pt-1">

                                            <div class="c-form-parts-gap__box">
                                                <div class="c-input-select -width3">
                                                    <select name="data[input_date][year]">
                                                        <option value="" <?php echo $data['input_date']['year'] == '' ? 'selected' : ''; ?>>
                                                            選択
                                                        </option>
                                                        <?php foreach ($year_options as $option): ?>
                                                            <option value="<?php echo $option; ?>" <?php echo $data['input_date']['year'] == sprintf('%d', $option) ? 'selected' : ''; ?>>
                                                                <?php echo $option; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <span class="c-form-label">年</span>
                                            </div>

                                            <div class="c-form-parts-gap__box">
                                                <div class="c-input-select -width4">
                                                    <select name="data[input_date][month]">
                                                        <option value="" <?php echo $data['input_date']['month'] == '' ? 'selected' : ''; ?>>
                                                            選択
                                                        </option>
                                                        <?php for ($n = 0; $n < 12; $n++): ?>
                                                            <option value="<?php echo $n + 1; ?>" <?php echo $data['input_date']['month'] == sprintf('%d', $n + 1) ? 'selected' : ''; ?>>
                                                                <?php echo $n + 1; ?>
                                                            </option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                                <span class="c-form-label">月</span>
                                            </div>

                                            <div class="c-form-parts-gap__box">
                                                <div class="c-input-select -width4">
                                                    <select name="data[input_date][day]">
                                                        <option value="" <?php echo $data['input_date']['day'] == '' ? 'selected' : ''; ?>>
                                                            選択
                                                        </option>
                                                        <?php for ($n = 0; $n < 31; $n++): ?>
                                                            <option value="<?php echo $n + 1; ?>" <?php echo $data['input_date']['day'] == sprintf('%d', $n + 1) ? 'selected' : ''; ?>>
                                                                <?php echo $n + 1; ?>
                                                            </option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                                <span class="c-form-label">日</span>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>名前 <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <input type="text"
                                               name="namae"
                                               size="60"
                                               class="c-input-textbox -width1"
                                               autocomplete="on"
                                               data-rule-required="true"
                                               value="<?php echo $data['name']; ?>"
                                        >
                                    </td>
                                </tr>
                                <tr>
                                    <th>名前（ふりがな） <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <input type="text"
                                               name="kana"
                                               size="60"
                                               class="c-input-textbox -width1"
                                               autocomplete="on"
                                               data-rule-required="true"
                                               data-rule-hiragana="true"
                                               value="<?php echo $data['name_kana']; ?>"
                                        >
                                    </td>
                                </tr>
                                <tr>
                                    <th>生年月日 <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <div class="c-form-parts-gap -pt-1">

                                            <div class="c-form-parts-gap__box error-is-here">
                                                <div class="c-input-select -width2">
                                                    <select name="data[birth_date][year]"
                                                            id="birthday_y"
                                                            data-rule-required="true"
                                                            data-error-placement=".error-is-here"
                                                    >
                                                        <?php foreach ($era_year_options as $option): ?>
                                                        <?php if( $option['key'] == 2000 ): ?>
                                                            <option value="" selected>選択</option>
                                                        <?php endif; ?>
                                                            <option value="<?php echo $option['key']; ?>" <?php echo $data['birth_date']['year'] == $option['key'] ? 'selected' : ''; ?>><?php echo $option['value']; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="c-form-parts-gap__box error-is-here">
                                                <div class="c-input-select -width4">
                                                    <select name="data[birth_date][month]"
                                                            id="birthday_m"
                                                            data-rule-required="true"
                                                            data-error-placement=".error-is-here"
                                                    >
                                                        <option value="" <?php echo $data['birth_date']['month'] == '' ? 'selected' : ''; ?>>
                                                            選択
                                                        </option>
                                                        <?php for ($n = 0; $n < 12; $n++): ?>
                                                            <option value="<?php echo $n + 1; ?>" <?php echo $data['birth_date']['month'] == $n + 1 ? 'selected' : ''; ?>>
                                                                <?php echo $n + 1; ?>
                                                            </option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                                <span class="c-form-label">月</span>
                                            </div>

                                            <div class="c-form-parts-gap__box error-is-here">

                                                <div class="c-input-select -width4">
                                                    <select name="data[birth_date][day]"
                                                            id="birthday_d"
                                                            data-rule-required="true"
                                                            data-error-placement=".error-is-here"
                                                    >
                                                        <option value="" selected>選択</option>
                                                        <?php for ($n = 0; $n < 31; $n++): ?>
                                                            <option value="<?php echo $n + 1; ?>" <?php echo $data['birth_date']['day'] == $n + 1 ? 'selected' : ''; ?>>
                                                                <?php echo $n + 1; ?>
                                                            </option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                                <span class="c-form-label">日</span>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>性別 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                    <span class="mwform-radio-field horizontal-item">
                                        <label>
                                            <input type="radio" name="data[gender]"
                                                   value="男性" <?php echo $data['gender'] == '男性' ? 'checked' : ''; ?>>
                                            <span class="mwform-radio-field-text">男性</span>
                                        </label>
                                    </span>

                                        <span class="mwform-radio-field horizontal-item">
                                        <label>
                                            <input type="radio" name="data[gender]"
                                                   value="女性"  <?php echo $data['gender'] == '女性' ? 'checked' : ''; ?>>
                                            <span class="mwform-radio-field-text">女性</span>
                                        </label>
                                    </span>
                                        <span class="mwform-radio-field horizontal-item">
                                        <label>
                                            <input type="radio" name="data[gender]"
                                                   value="未回答"  <?php echo $data['gender'] == '未回答' ? 'checked' : ''; ?>>
                                            <span class="mwform-radio-field-text">未回答</span>
                                        </label>
                                    </span>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">現住所 <span class="c-icon-require">必須</span></h2>
                            <table class="c-form-table">

                                <tr>
                                    <th>住所 <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <div class="h-adr">
                                            <p class="p-country-name" style="display:none">Japan</p>
                                            <span class="c-form-label">〒</span>
                                            <input type="text" name="data[zip_code]" size="60"
                                                   class="p-postal-code c-input-textbox -width2"
                                                   autocomplete="on"
                                                   value="<?php echo $data['zip_code'] ?? ''; ?>"
                                            >
                                            <input type="text" name="data[address]" size="60"
                                                   class="p-region p-locality p-street-address p-extended-address c-input-textbox -width3"
                                                   autocomplete="on"
                                                   data-rule-required="true"
                                                   data-furigana-in="address"
                                                   value="<?php echo $data['address'] ?? ''; ?>"
                                            >
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>住所（ふりがな） <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <input type="text" name="data[address_kana]" size="60"
                                               class="c-input-textbox -width3"
                                               autocomplete="on"
                                               data-rule-required="true"
                                               data-rule-hiragana="true"
                                               data-furigana-out="address"
                                               value="<?php echo $data['address_kana'] ?? ''; ?>"
                                        >
                                    </td>
                                </tr>
                                <tr>
                                    <th>電話番号 <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <input type="text" name="data[phone]" size="60"
                                               class="c-input-textbox -width1　js-telephone-number"
                                               autocomplete="on"
                                               data-rule-required="true"
                                               data-rule-tel="true"
                                               value="<?php echo $data['phone'] ?? ''; ?>"
                                        >
                                    </td>
                                </tr>
                                <tr>
                                    <th>メールアドレス <span class="c-icon-require">必須</span></th>
                                    <td>
                                        <input type="email" name="data[mail]" size="60"
                                               class="c-input-textbox -width1"
                                               data-rule-required="true"
                                               data-rule-email="true"
                                               value="<?php echo $data['mail'] ?? ''; ?>"
                                        >
                                    </td>
                                </tr>
                            </table>
                        </section>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">連絡先</h2>
                            <table class="c-form-table">
                                <tr>
                                    <th>住所 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <div class="h-adr">
                                            <p class="p-country-name" style="display:none">Japan</p>
                                            <span class="c-form-label">〒</span>
                                            <input type="text" name="data[zip_code2]" size="60"
                                                   class="p-postal-code c-input-textbox -width2" autocomplete="on">
                                            <input type="text" name="data[address2]" size="60"
                                                   class="p-region p-locality p-street-address p-extended-address c-input-textbox -width3"
                                                   autocomplete="on"
                                                   data-furigana-in="address2">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>住所（ふりがな） <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <input type="text" name="data[address_kana2]" size="60"
                                               class="c-input-textbox -width3" autocomplete="on"
                                               data-rule-hiragana="true"
                                               data-furigana-out="address2"
                                        >
                                    </td>
                                </tr>
                                <tr>
                                    <th>電話番号 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <input type="text" name="data[phone2]" size="60"
                                               class="c-input-textbox -width1 js-telephone-number" autocomplete="on"
                                               data-rule-tel="true"
                                        >
                                    </td>
                                </tr>
                                <tr>
                                    <th>メールアドレス <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <input type="email" name="data[mail2]" size="60" value=""
                                               class="c-input-textbox -width1"
                                               data-rule-email="true"
                                        >
                                    </td>
                                </tr>
                            </table>
                        </section>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">証明写真 <span class="c-icon-require">必須</span></h2>
                            <table class="c-form-table">
                                <tr>
                                    <td colspan="2" class="-td-full">
                                        <ul class="c-columns -two-6">
                                            <li>
                                                <p>スーツ着用が原則。<br>
                                                    メイクや髪型も控えめにし、きちんとした印象を与えるよう心がけよう。<br>
                                                    プリクラを使うのは厳禁。写真屋さんなどで撮影してもらった証明用写真がベストだが、スピード写真でも。</p>
                                            </li>
                                            <li>
                                                <div class="p-photo-example">
                                                    <dl class="p-photo-example__column">
                                                        <dt>参考写真</dt>
                                                        <dd>
                                                            <img src="/assets/img/jobs/resume/input-form/photo_sample.jpg"
                                                                 alt="">
                                                        </dd>
                                                    </dl>
                                                    <dl class="p-photo-example__column">
                                                        <dt>ご確認ポイント</dt>
                                                        <dd>
                                                            <ul class="c-checkmark-list">
                                                                <li>服装、髪型の乱れ</li>
                                                                <li>清潔感がある</li>
                                                                <li>ジャケット着用</li>
                                                                <li>無表情はNG</li>
                                                            </ul>
                                                        </dd>
                                                    </dl>
                                                </div>
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="-td-full">
                                        <div class="js-input-group">
                                            <div class="p-photo-example -vertical-center">
                                                <div class="p-photo-example__column -image">
                                                    <img src="<?php
                                                    if (isset($data['photo']) && !empty($data['photo'])) {
                                                        echo $data['photo'];
                                                    } else {
                                                        echo '/assets/img/jobs/resume/input-form/photo_id_gray.png';
                                                    }
                                                    ?>" alt="" id="result-img">
                                                    <input class="js-result-img-base64" type="hidden" name="data[photo]"
                                                           data-rule-required="true"
                                                           value="<?php echo $data['photo']; ?>">
                                                </div>

                                                <div class="p-photo-example__column -center">
                                                    <div class="c-input-file -del-show">
                                                        <button type="button"
                                                                class="c-input-file__btn js-select-modal-open"
                                                                data-modal-id="modal-cropper">写真登録・編集
                                                        </button>
                                                        <button type="button"
                                                                class="c-input-file__delete-btn -hide js-idPhoto-result-delete">
                                                            削除する
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- モーダルエリア -->
                                            <div class="p-select-modal-wrap">
                                                <div class="c-overlay -modal"></div>
                                                <div class="p-select-modal" id="modal-cropper">

                                                    <button type="button"
                                                            class="p-select-modal__close-btn js-select-modal-close"><span
                                                                class="u-text-hidden">閉じる</span></button>

                                                    <div class="p-cropper-area-wrap">

                                                        <div class="p-cropper-area">
                                                            <div class="p-cropper-area__file-btn js-idPhoto-input-file-wrap">
                                                                <button type="button"
                                                                        class="c-green-btn -arrow-r js-idPhoto-input-file-btn">
                                                                    ファイル選択
                                                                </button>
                                                                <input type="file" name="photo"
                                                                       accept="image/png,image/jpeg,image/gif"
                                                                       class="js-idPhoto-input-file js-upload-required"
                                                                >
                                                            </div>
                                                            <div class="p-cropper-area__content -hide js-idPhoto-cropper">
                                                                <img id="crop-img">
                                                            </div>
                                                        </div>

                                                        <div class="p-cropper-area-wrap__btn">
                                                            <button id="crop-btn" type="button"
                                                                    class="c-basic-btn -w480 -sp-padding-small js-select-modal-close"
                                                                    disabled>切り抜いて閉じる
                                                            </button>
                                                            <button type="button"
                                                                    class="c-input-file__delete-btn -hide js-idPhoto-preview-delete">
                                                                削除する
                                                            </button>
                                                        </div>

                                                    </div>

                                                </div>
                                            </div>
                                            <!-- /モーダルエリア -->
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </section>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">学歴・職歴（最大21行） <span
                                        class="c-icon-require -option">任意</span></h2>
                            <table class="c-form-table">
                                <tr>
                                    <td colspan="2" class="-td-full">
                                        <p>学歴は中学卒業から記載するのが一般的。学校名は、○○県立△△高等学校のように、正式名称で書く。学歴は、学部・学科も明記する。<br>
                                            職歴に欄を割きたい場合は、最終学歴のみ記載する、卒業のみ記載する、という方法も。<br>
                                            職歴は、働いた会社名と入退社年月を書く。雇用形態に関わらず、キャリアに結びついているものやアピールできるものであれば記入しよう。<br>
                                            詳細は、職務経歴書で説明できるので、ここでは概要が伝わればよい。</p>
                                    </td>
                                </tr>
                                <tr>
                                    <th>学歴 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <div id="js-add-block-wrap1">
                                            <div class="js-add-block-wrap__content">
                                                <?php foreach ($data['academic_background'] as $academic_background): ?>
                                                    <div class="p-add-block js-add-block">
                                                        <div class="p-add-block__field">
                                                            <div class="p-add-block__field-input">
                                                                <div class="c-form-parts-gap -pt-2">
                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width2">
                                                                            <select name="data[academic_year]"
                                                                                    class="js-add-block-el1">
                                                                                <?php foreach ($era_year_options as $option): ?>
                                                                                <?php if( $option['key'] == 2000 ): ?>
                                                                                    <option value="" selected>選択</option>
                                                                                <?php endif; ?>
                                                                                    <option value="<?php echo $option['key']; ?>" <?php echo $academic_background['year'] == $option['key'] ? 'selected' : ''; ?>><?php echo $option['value']; ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width4">
                                                                            <select name="data[academic_month]"
                                                                                    class="js-add-block-el2">
                                                                                <option value="" <?php echo $academic_background['month'] == '' ? 'selected' : ''; ?>>
                                                                                    選択
                                                                                </option>
                                                                                <?php for ($n = 0; $n < 12; $n++): ?>
                                                                                    <option value="<?php echo $n + 1; ?>" <?php echo $academic_background['month'] == $n + 1 ? 'selected' : ''; ?>>
                                                                                        <?php echo $n + 1; ?>
                                                                                    </option>
                                                                                <?php endfor; ?>
                                                                            </select>
                                                                        </div>
                                                                        <span class="c-form-label">月</span>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <input type="text" name="data[academic_entry]" size="60"
                                                                               class="c-input-textbox -width6 js-add-block-el3"
                                                                               autocomplete="on"
                                                                               value="<?php echo $academic_background['entry']; ?>"
                                                                        >
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="p-add-block__field-delete">
                                                                <button type="button"
                                                                        class="c-white-btn -remove2 js-add-block-delete-btn">
                                                                    削除
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="p-add-block js-add-block">
                                                        <div class="p-add-block__field">
                                                            <div class="p-add-block__field-input">
                                                                <div class="c-form-parts-gap -pt-2">
                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width2">
                                                                            <select name="data[academic_year2]"
                                                                                    class="js-add-block-el1">
                                                                                <?php foreach ($era_year_options as $option): ?>
                                                                                <?php if( $option['key'] == 2000 ): ?>
                                                                                    <option value="" selected>選択</option>
                                                                                <?php endif; ?>
                                                                                    <option value="<?php echo $option['key']; ?>" <?php echo $academic_background['year'] == $option['key'] ? 'selected' : ''; ?>><?php echo $option['value']; ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width4">
                                                                            <select name="data[academic_month2]"
                                                                                    class="js-add-block-el2">
                                                                                <option value="" <?php echo $academic_background['month'] == '' ? 'selected' : ''; ?>>
                                                                                    選択
                                                                                </option>
                                                                                <?php for ($n = 0; $n < 12; $n++): ?>
                                                                                    <option value="<?php echo $n + 1; ?>" <?php echo $academic_background['month'] == $n + 1 ? 'selected' : ''; ?>>
                                                                                        <?php echo $n + 1; ?>
                                                                                    </option>
                                                                                <?php endfor; ?>
                                                                            </select>
                                                                        </div>
                                                                        <span class="c-form-label">月</span>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <input type="text" name="data[academic_entry2]" size="60"
                                                                               class="c-input-textbox -width6 js-add-block-el3"
                                                                               autocomplete="on"
                                                                               value="<?php echo $academic_background['entry']; ?>"
                                                                        >
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="p-add-block__field-delete">
                                                                <button type="button"
                                                                        class="c-white-btn -remove2 js-add-block-delete-btn">
                                                                    削除
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="p-add-block js-add-block">
                                                        <div class="p-add-block__field">
                                                            <div class="p-add-block__field-input">
                                                                <div class="c-form-parts-gap -pt-2">
                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width2">
                                                                            <select name=""
                                                                                    class="js-add-block-el1">
                                                                                <?php foreach ($era_year_options as $option): ?>
                                                                                <?php if( $option['key'] == 2000 ): ?>
                                                                                    <option value="" selected>選択</option>
                                                                                <?php endif; ?>
                                                                                    <option value="<?php echo $option['key']; ?>" <?php echo $academic_background['year'] == $option['key'] ? 'selected' : ''; ?>><?php echo $option['value']; ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width4">
                                                                            <select name=""
                                                                                    class="js-add-block-el2">
                                                                                <option value="" <?php echo $academic_background['month'] == '' ? 'selected' : ''; ?>>
                                                                                    選択
                                                                                </option>
                                                                                <?php for ($n = 0; $n < 12; $n++): ?>
                                                                                    <option value="<?php echo $n + 1; ?>" <?php echo $academic_background['month'] == $n + 1 ? 'selected' : ''; ?>>
                                                                                        <?php echo $n + 1; ?>
                                                                                    </option>
                                                                                <?php endfor; ?>
                                                                            </select>
                                                                        </div>
                                                                        <span class="c-form-label">月</span>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <input type="text" name="" size="60"
                                                                               class="c-input-textbox -width6 js-add-block-el3"
                                                                               autocomplete="on"
                                                                               value="<?php echo $academic_background['entry']; ?>"
                                                                        >
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="p-add-block__field-delete">
                                                                <button type="button"
                                                                        class="c-white-btn -remove2 js-add-block-delete-btn">
                                                                    削除
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <div class="p-add-block">
                                                <div class="p-add-block__add-btn">
                                                    <button type="button"
                                                            class="c-green-btn -icon-add js-add-block-add-btn">学歴を追加する
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- add block テンプレート -->
                                        <template id="js-add-block-template1">
                                            <div class="p-add-block js-add-block">
                                                <div class="p-add-block__field">
                                                    <div class="p-add-block__field-input">
                                                        <div class="c-form-parts-gap -pt-2">
                                                            <div class="c-form-parts-gap__box">
                                                                <div class="c-input-select -width2">
                                                                    <select name=""
                                                                            class="js-add-block-el1">
                                                                        <option value="" selected>選択</option>
                                                                                <?php foreach ($era_year_options as $option): ?>
                                                                                <?php if( $option['key'] == 2000 ): ?>
                                                                                    <option value="" selected>選択</option>
                                                                                <?php endif; ?>
                                                                                    <option value="<?php echo $option['key']; ?>" <?php echo $academic_background['year'] == $option['key'] ? 'selected' : ''; ?>><?php echo $option['value']; ?></option>
                                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="c-form-parts-gap__box">
                                                                <div class="c-input-select -width4">
                                                                    <select name=""
                                                                            class="js-add-block-el2">
                                                                        <option value="" selected>選択</option>
                                                                        <?php for ($n = 0; $n < 12; $n++): ?>
                                                                            <option value="<?php echo $n + 1; ?>">
                                                                                <?php echo $n + 1; ?>
                                                                            </option>
                                                                        <?php endfor; ?>
                                                                    </select>
                                                                </div>
                                                                <span class="c-form-label">月</span>
                                                            </div>

                                                            <div class="c-form-parts-gap__box">
                                                                <input type="text" name="" size="60"
                                                                       class="c-input-textbox -width6 js-add-block-el3"
                                                                       autocomplete="on"
                                                                >
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="p-add-block__field-delete">
                                                        <button type="button"
                                                                class="c-white-btn -remove2 js-add-block-delete-btn">削除
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                        <!-- /add block テンプレート -->

                                    </td>
                                </tr>
                                <tr>
                                    <th>職歴 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <div id="js-add-block-wrap2">
                                            <div class="js-add-block-wrap__content">
                                                <?php foreach ($data['work_experience'] as $work_experience): ?>
                                                    <div class="p-add-block js-add-block">
                                                        <div class="p-add-block__field">
                                                            <div class="p-add-block__field-input">
                                                                <div class="c-form-parts-gap -pt-2">
                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width2">
                                                                            <select name="" class="js-add-block-el1">
                                                                                <?php foreach ($era_year_options as $option): ?>
                                                                                <?php if( $option['key'] == 2000 ): ?>
                                                                                    <option value="" selected>選択</option>
                                                                                <?php endif; ?>
                                                                                    <option value="<?php echo $option['key']; ?>" <?php echo $work_experience['year'] == $option['key'] ? 'selected' : ''; ?>><?php echo $option['value']; ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width4">
                                                                            <select name="" class="js-add-block-el2">
                                                                                <option value="" <?php echo $work_experience['month'] == '' ? 'selected' : ''; ?>>
                                                                                    選択
                                                                                </option>
                                                                                <?php for ($n = 0; $n < 12; $n++): ?>
                                                                                    <option value="<?php echo $n + 1; ?>" <?php echo $work_experience['month'] == $n + 1 ? 'selected' : ''; ?>>
                                                                                        <?php echo $n + 1; ?>
                                                                                    </option>
                                                                                <?php endfor; ?>
                                                                            </select>
                                                                        </div>
                                                                        <span class="c-form-label">月</span>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <input type="text" name="" size="60"
                                                                               class="c-input-textbox -width6 js-add-block-el3"
                                                                               autocomplete="on"
                                                                               value="<?php echo $work_experience['entry'] ?? '' ?>"
                                                                        >
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="p-add-block__field-delete">
                                                                <button type="button"
                                                                        class="c-white-btn -remove2 js-add-block-delete-btn">
                                                                    削除
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="p-add-block js-add-block">
                                                        <div class="p-add-block__field">
                                                            <div class="p-add-block__field-input">
                                                                <div class="c-form-parts-gap -pt-2">
                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width2">
                                                                            <select name="" class="js-add-block-el1">
                                                                                <?php foreach ($era_year_options as $option): ?>
                                                                                <?php if( $option['key'] == 2000 ): ?>
                                                                                    <option value="" selected>選択</option>
                                                                                <?php endif; ?>
                                                                                    <option value="<?php echo $option['key']; ?>" <?php echo $work_experience['year'] == $option['key'] ? 'selected' : ''; ?>><?php echo $option['value']; ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width4">
                                                                            <select name="" class="js-add-block-el2">
                                                                                <option value="" <?php echo $work_experience['month'] == '' ? 'selected' : ''; ?>>
                                                                                    選択
                                                                                </option>
                                                                                <?php for ($n = 0; $n < 12; $n++): ?>
                                                                                    <option value="<?php echo $n + 1; ?>" <?php echo $work_experience['month'] == $n + 1 ? 'selected' : ''; ?>>
                                                                                        <?php echo $n + 1; ?>
                                                                                    </option>
                                                                                <?php endfor; ?>
                                                                            </select>
                                                                        </div>
                                                                        <span class="c-form-label">月</span>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <input type="text" name="" size="60"
                                                                               class="c-input-textbox -width6 js-add-block-el3"
                                                                               autocomplete="on"
                                                                               value="<?php echo $work_experience['entry'] ?? '' ?>"
                                                                        >
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="p-add-block__field-delete">
                                                                <button type="button"
                                                                        class="c-white-btn -remove2 js-add-block-delete-btn">
                                                                    削除
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="p-add-block js-add-block">
                                                        <div class="p-add-block__field">
                                                            <div class="p-add-block__field-input">
                                                                <div class="c-form-parts-gap -pt-2">
                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width2">
                                                                            <select name="" class="js-add-block-el1">
                                                                                <?php foreach ($era_year_options as $option): ?>
                                                                                <?php if( $option['key'] == 2000 ): ?>
                                                                                    <option value="" selected>選択</option>
                                                                                <?php endif; ?>
                                                                                    <option value="<?php echo $option['key']; ?>" <?php echo $work_experience['year'] == $option['key'] ? 'selected' : ''; ?>><?php echo $option['value']; ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width4">
                                                                            <select name="" class="js-add-block-el2">
                                                                                <option value="" <?php echo $work_experience['month'] == '' ? 'selected' : ''; ?>>
                                                                                    選択
                                                                                </option>
                                                                                <?php for ($n = 0; $n < 12; $n++): ?>
                                                                                    <option value="<?php echo $n + 1; ?>" <?php echo $work_experience['month'] == $n + 1 ? 'selected' : ''; ?>>
                                                                                        <?php echo $n + 1; ?>
                                                                                    </option>
                                                                                <?php endfor; ?>
                                                                            </select>
                                                                        </div>
                                                                        <span class="c-form-label">月</span>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <input type="text" name="" size="60"
                                                                               class="c-input-textbox -width6 js-add-block-el3"
                                                                               autocomplete="on"
                                                                               value="<?php echo $work_experience['entry'] ?? '' ?>"
                                                                        >
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="p-add-block__field-delete">
                                                                <button type="button"
                                                                        class="c-white-btn -remove2 js-add-block-delete-btn">
                                                                    削除
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <div class="p-add-block">
                                                <div class="p-add-block__add-btn">
                                                    <button type="button"
                                                            class="c-green-btn -icon-add js-add-block-add-btn">職歴を追加する
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- add block テンプレート -->
                                        <template id="js-add-block-template2">
                                            <div class="p-add-block js-add-block">
                                                <div class="p-add-block__field">
                                                    <div class="p-add-block__field-input">
                                                        <div class="c-form-parts-gap -pt-2">
                                                            <div class="c-form-parts-gap__box">
                                                                <div class="c-input-select -width2">
                                                                    <select name="" class="js-add-block-el1">
                                                                        <option value="" selected>選択</option>
                                                                        <?php foreach ($era_year_options as $option): ?>
                                                                        <?php if( $option['key'] == 2000 ): ?>
                                                                            <option value="" selected>選択</option>
                                                                        <?php endif; ?>
                                                                            <option value="<?php echo $option['key']; ?>" <?php echo $work_experience['year'] == $option['key'] ? 'selected' : ''; ?>><?php echo $option['value']; ?></option>
                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="c-form-parts-gap__box">
                                                                <div class="c-input-select -width4">
                                                                    <select name="" class="js-add-block-el2">
                                                                        <option value="" selected>選択</option>
                                                                        <?php for ($n = 0; $n < 12; $n++): ?>
                                                                            <option value="<?php echo $n + 1; ?>">
                                                                                <?php echo $n + 1; ?>
                                                                            </option>
                                                                        <?php endfor; ?>
                                                                    </select>
                                                                </div>
                                                                <span class="c-form-label">月</span>
                                                            </div>

                                                            <div class="c-form-parts-gap__box">
                                                                <input type="text" name="" size="60"
                                                                       class="c-input-textbox -width6 js-add-block-el3"
                                                                       autocomplete="on"
                                                                >
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="p-add-block__field-delete">
                                                        <button type="button"
                                                                class="c-white-btn -remove2 js-add-block-delete-btn">削除
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                        <!-- /add block テンプレート -->
                                    </td>
                                </tr>
                            </table>
                        </section>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">免許・資格（最大7行） <span
                                        class="c-icon-require -option">任意</span></h2>
                            <table class="c-form-table">
                                <tr>
                                    <td colspan="2" class="-td-full">
                                        <div id="js-add-block-wrap3">
                                            <div class="js-add-block-wrap__content">
                                                <!-- 免許・資格の初期値を設定 -->
                                                <?php foreach ($data['licenses'] as $license): ?>
                                                    <div class="p-add-block js-add-block">
                                                        <div class="p-add-block__field">
                                                            <div class="p-add-block__field-input">
                                                                <div class="c-form-parts-gap -pt-2">
                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width2">
                                                                            <select name="" class="js-add-block-el1">
                                                                                <?php foreach ($era_year_options as $option): ?>
                                                                                <?php if( $option['key'] == 2000 ): ?>
                                                                                    <option value="" selected>選択</option>
                                                                                <?php endif; ?>
                                                                                    <option value="<?php echo $option['key']; ?>" <?php echo $license['year'] == $option['key'] ? 'selected' : ''; ?>><?php echo $option['value']; ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <div class="c-input-select -width4">
                                                                            <select name="" class="js-add-block-el2">
                                                                                <option value="" <?php echo $license['month'] == '' ? 'selected' : ''; ?>
                                                                                        selected>選択
                                                                                </option>
                                                                                <?php for ($n = 0; $n < 12; $n++): ?>
                                                                                    <option value="<?php echo $n + 1; ?>" <?php echo $license['month'] == $n + 1 ? 'selected' : ''; ?>>
                                                                                        <?php echo $n + 1; ?>
                                                                                    </option>
                                                                                <?php endfor; ?>
                                                                            </select>
                                                                        </div>
                                                                        <span class="c-form-label">月</span>
                                                                    </div>

                                                                    <div class="c-form-parts-gap__box">
                                                                        <input type="text" name="" size="60"
                                                                               class="c-input-textbox -width5 js-add-block-el3"
                                                                               autocomplete="on"
                                                                               value="<?php echo $license['entry']; ?>"
                                                                        >
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="p-add-block__field-delete">
                                                                <button type="button"
                                                                        class="c-white-btn -remove2 js-add-block-delete-btn">
                                                                    削除
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <div class="p-add-block">
                                                <div class="p-add-block__add-btn">
                                                    <button type="button"
                                                            class="c-green-btn -icon-add js-add-block-add-btn">
                                                        免許・資格を追加する
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- add block テンプレート -->
                                        <template id="js-add-block-template3">
                                            <div class="p-add-block js-add-block">
                                                <div class="p-add-block__field">
                                                    <div class="p-add-block__field-input">
                                                        <div class="c-form-parts-gap -pt-2">
                                                            <div class="c-form-parts-gap__box">
                                                                <div class="c-input-select -width2">
                                                                    <select name="" class="js-add-block-el1">
                                                                        <?php foreach ($era_year_options as $option): ?>
                                                                        <?php if( $option['key'] == 2000 ): ?>
                                                                            <option value="" selected>選択</option>
                                                                        <?php endif; ?>
                                                                            <option value="<?php echo $option['key']; ?>" <?php echo $license['year'] == $option['key'] ? 'selected' : ''; ?>><?php echo $option['value']; ?></option>
                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="c-form-parts-gap__box">
                                                                <div class="c-input-select -width4">
                                                                    <select name="" class="js-add-block-el2">
                                                                        <option value="" selected>選択</option>
                                                                        <?php for ($n = 0; $n < 12; $n++): ?>
                                                                            <option value="<?php echo $n + 1; ?>">
                                                                                <?php echo $n + 1; ?>
                                                                            </option>
                                                                        <?php endfor; ?>
                                                                    </select>
                                                                </div>
                                                                <span class="c-form-label">月</span>
                                                            </div>

                                                            <div class="c-form-parts-gap__box">
                                                                <input type="text" name="" size="60"
                                                                       class="c-input-textbox -width5 js-add-block-el3"
                                                                       autocomplete="on"
                                                                >
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="p-add-block__field-delete">
                                                        <button type="button"
                                                                class="c-white-btn -remove2 js-add-block-delete-btn">削除
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                        <!-- /add block テンプレート -->
                                    </td>
                                </tr>
                            </table>
                        </section>

                        <section class="p-form-section">
                            <h2 class="p-form-section__heading">その他</h2>
                            <table class="c-form-table">
                                <tr>
                                    <th>志望の動機、自己PR、趣味、特技など <span class="c-icon-require -option">任意</span>
                                    </th>
                                    <td>
                                        <textarea name="data[motive]" cols="50" rows="5"
                                                  autocomplete="on"
                                                  class="c-input-textarea"><?php echo $data['motive'] ?? ''; ?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th>通勤時間 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <div class="c-form-parts-gap">
                                            <div class="c-form-parts-gap__box">
                                                <span class="c-form-label">約</span>
                                                <input type="text" name="data[commuting_time][hour]" size="60"
                                                       class="c-input-textbox -width4"
                                                       autocomplete="on"
                                                       value="<?php echo $data['commuting_time']['hour'] ?? ''; ?>"
                                                >
                                                <span class="c-form-label">時間</span>
                                            </div>
                                            <div class="c-form-parts-gap__box">
                                                <input type="text" name="data[commuting_time][minute]" size="60"
                                                       class="c-input-textbox -width4"
                                                       autocomplete="on"
                                                       value="<?php echo $data['commuting_time']['minute'] ?? ''; ?>"
                                                >
                                                <span class="c-form-label">分</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>扶養家族（配偶者を除く） <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <input type="text" name="data[foster_family]" size="60"
                                               class="c-input-textbox -width4"
                                               autocomplete="on"
                                               value="<?php echo $data['foster_family'] ?? '' ?>"
                                        >
                                        <span class="c-form-label">人</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>配偶者 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <div class="c-form-parts-gap">
                                            <label class="c-input-radio">
                                                <input type="radio" class="c-input-radio__input" name="data[spouse]"
                                                       value="有"
                                                    <?php echo $data['spouse'] == '有' ? 'checked' : ''; ?>
                                                >
                                                <span class="c-input-radio__text"><span>有</span></span>
                                            </label>
                                            <label class="c-input-radio">
                                                <input type="radio" class="c-input-radio__input" name="data[spouse]"
                                                       value="無"
                                                    <?php echo $data['spouse'] == '無' ? 'checked' : ''; ?>
                                                >
                                                <span class="c-input-radio__text"><span>無</span></span>
                                            </label>
                                            <label class="c-input-radio">
                                                <input type="radio" class="c-input-radio__input" name="data[spouse]"
                                                       value="未回答"
                                                    <?php echo $data['spouse'] == '未回答' ? 'checked' : ''; ?>
                                                >
                                                <span class="c-input-radio__text"><span>未回答</span></span>
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>配偶者の扶養義務 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <div class="c-form-parts-gap">
                                            <label class="c-input-radio">
                                                <input type="radio" class="c-input-radio__input"
                                                       name="data[spousal_support]" value="有"
                                                    <?php echo $data['spousal_support'] == '有' ? 'checked' : ''; ?>
                                                >
                                                <span class="c-input-radio__text"><span>有</span></span>
                                            </label>
                                            <label class="c-input-radio">
                                                <input type="radio" class="c-input-radio__input"
                                                       name="data[spousal_support]" value="無"
                                                    <?php echo $data['spousal_support'] == '無' ? 'checked' : ''; ?>
                                                >
                                                <span class="c-input-radio__text"><span>無</span></span>
                                            </label>
                                            <label class="c-input-radio">
                                                <input type="radio" class="c-input-radio__input"
                                                       name="data[spousal_support]" value="未回答"
                                                    <?php echo $data['spousal_support'] == '未回答' ? 'checked' : ''; ?>
                                                >
                                                <span class="c-input-radio__text"><span>未回答</span></span>
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>本人希望記入欄 <span class="c-icon-require -option">任意</span></th>
                                    <td>
                                        <p class="c-form-text">希望する職種、勤務地などを記入します。<br>
                                            ただし、待遇面などについては原則「貴社規定にてお願いします」と記入するとよいでしょう。</p>
                                        <textarea name="data[wishes]" cols="50" rows="5"
                                                  autocomplete="on"
                                                  class="c-input-textarea"><?php echo $data['wishes'] ?? ''; ?></textarea>
                                    </td>
                                </tr>
                            </table>
                        </section>

                        <div class="c-btn-wrap">
                            <input type="submit" name="btn_confirm" value="確認画面に進む"
                                   class="c-basic-btn -arrow-bg-r -w480">
                        </div>
                        <input type="hidden" name="submit_btn_name" value="btn_confirm">
                    </form>
                <?php endif; ?>
            </div>
        </div>


    </section>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
<script src="/assets/js/garlic.min.js"></script>
</body>
</html>
