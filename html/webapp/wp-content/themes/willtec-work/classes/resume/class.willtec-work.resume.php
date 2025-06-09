<?php
require_once locate_template('lib/tcpdf/tcpdf.php');
require_once locate_template('lib/fpdi/src/autoload.php');

use setasign\Fpdi\Tcpdf\Fpdi;

class Willtec_Work_Resume
{
    public function __construct()
    {
        add_action('after_setup_theme', array($this, '_initialize'));
    }

    public function _initialize(): void
    {
        add_action('init', array($this, '_create_post_type'));
        add_action('admin_menu', array($this, '_create_submenu_pages'));
        add_action('admin_menu', array($this, '_remove_menu_pages'), 999);

        add_action('admin_menu', array($this, '_add_custom_fields'));
        add_filter('manage_edit-__cpt_resume_form_columns', array($this, '_add_columns'));
        add_action('manage___cpt_resume_form_posts_custom_column', array($this, '_add_columns_content'), 10, 2);
    }

    public function _add_custom_fields(): void
    {
        add_meta_box(
            '_resume_pdf',
            'PDF',
            ''
        );
    }

    public function _add_columns($columns): array
    {
        $new_columns['cb'] = $columns['cb'];
        $new_columns['id'] = 'No.';
        $new_columns['title'] = $columns['title'];
        $new_columns['name'] = '氏名';
        $new_columns['email'] = 'メールアドレス';
        $new_columns['phone'] = '電話番号';
        $new_columns['resume'] = '履歴書';
        $new_columns['status'] = '対応状況';
        $new_columns['created'] = '作成日';

        return $new_columns;
    }

    public function _add_columns_content($column_name, $post_id): void
    {
        $post = get_post($post_id);
        $value = '';

        switch ($column_name) {
            case 'id':
                $value = $post_id;
                break;
            case 'name':
                if ($post) {
                    $data = unserialize($post->post_content);
                    $value = $data['name'];
                }
                break;
            case 'email':
                if ($post) {
                    $data = unserialize($post->post_content);
                    $value = $data['mail'];
                }
                break;
            case 'phone':
                if ($post) {
                    $data = unserialize($post->post_content);
                    $value = $data['phone'];
                }
                break;
            case 'resume':
                if ($post) {
                    $pdf_path = get_post_meta($post_id, '_resume_pdf', true);
                    if ($pdf_path) {
                        $value = '<a href="'. $pdf_path .'" target="_blank"><img src="/assets/img/PDF_32.png" alt="PDF"></a>';
                    }
                }
                break;
            case 'status':
                if ($post) {
                    $status = get_post_meta($post_id, '_resume_status', true);
                    if ($status) {
                        $value = $status;
                    } else {
                        $value = '未対応';
                    }
                }
                break;
            case 'created':
                if ($post) {
                    $value = $post->post_date;
                }
                break;
            default:
                break;
        }

        echo $value;
    }

    public function _create_post_type(): void
    {
        register_post_type(
            '__cpt_resume_form',
            array(
                'label' => '履歴書作成フォーム',
                'public' => false,
                'show_ui' => true,
                'capability_type' => 'page',
                'menu_position' => 0,
                'supports' => array('title')
            )
        );

    }

    public function _create_submenu_pages(): void
    {
        add_submenu_page(
            'edit.php?post_type=__cpt_resume_form',
            '履歴書作成フォーム-設定',
            '設定',
            'manage_options',
            'settings',
            array($this, '_resume_settings_page')
        );
    }

    public function _remove_menu_pages(): void
    {
        remove_submenu_page(
            'edit.php?post_type=__cpt_resume_form',
            'post-new.php?post_type=__cpt_resume_form'
        );
    }


    public function _resume_settings_page(): void
    {
        $RESUME_CONFIG_NAME = '_willtec_work_resume_configs';
        $has_error = false;
        $message = '';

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

        if (isset($_POST['submit'])) {
            $new_config = array(
                'resume_form' => $_POST['resume_form'],
            );

            if ($config != $new_config) {
                $config = $new_config;
                $result = update_option($RESUME_CONFIG_NAME, serialize($config));
            } else {
                $result = true;
            }

            $has_error = !$result;
            $message = $result ? '設定を保存しました' : '設定の保存に失敗しました';
        }
        ?>
        <div class="wrap">
            <h1>履歴書作成フォーム-設定</h1>
            <?php if ($has_error && !empty($message)) { ?>
                <div id="settings_error" class="error notice is-dismissible"><p><?php echo $message; ?></p></div>
            <?php } ?>
            <?php if (!$has_error && !empty($message)) { ?>
                <div id="settings_updated" class="updated notice is-dismissible"><p><?php echo $message; ?></p></div>
            <?php } ?>

            <form method="post" action="" enctype="multipart/form-data">
                <div class="metabox-holder">

                    <div id="resume_form_mail" class="postbox ">
                        <div class="postbox-header">
                            <h1 class="hndle ui-sortable-handle">自動返信メール設定</h1>
                        </div>
                        <div class="inside">
                            <p>
                                <b>件名</b><br>
                                <input class="widefat" type="text"
                                       name="resume_form[mail_subject]"
                                       value="<?php echo $config['resume_form']['mail_subject'] ?>">
                            </p>
                            <p>
                                <b>送信者</b><br>
                                <input class="widefat" type="text"
                                       name="resume_form[mail_sender]"
                                       value="<?php echo $config['resume_form']['mail_sender'] ?>">
                            </p>
                            <p>
                                <b>Reply-to（メールアドレス）</b><br>
                                <input class="widefat" type="text"
                                       name="resume_form[mail_reply_to]"
                                       value="<?php echo $config['resume_form']['mail_reply_to'] ?>">
                            </p>
                            <p>
                                <b>本文</b><br>
                                <textarea class="widefat" name="resume_form[mail_content]" cols="30"
                                          rows="10"><?php echo $config['resume_form']['mail_content']; ?></textarea>
                            </p>
                            <p>
                                <b>送信元（E-mailアドレス）</b><br>
                                <input class="widefat" type="text" name="resume_form[mail_from]"
                                       value="<?php echo $config['resume_form']['mail_from'] ?>">
                            </p>
                        </div>
                    </div>

                    <div id="resume_form_admin_mail" class="postbox ">
                        <div class="postbox-header">
                            <h1 class="hndle ui-sortable-handle">管理者宛メール設定</h1>
                        </div>
                        <div class="inside">
                            <p>
                                <b>送信先（E-mailアドレス）</b><br>
                                <input class="widefat" type="text" name="resume_form[mail_to]"
                                       value="<?php echo $config['resume_form']['mail_to'] ?>">
                            </p>
                            <p>
                                <b>CC（E-mailアドレス）</b><br>
                                <input class="widefat" type="text" name="resume_form[mail_cc]"
                                       value="<?php echo $config['resume_form']['mail_cc'] ?>">
                            </p>
                            <p>
                                <b>BCC（E-mailアドレス）</b><br>
                                <input class="widefat" type="text" name="resume_form[mail_bcc]"
                                       value="<?php echo $config['resume_form']['mail_bcc'] ?>">
                            </p>
                            <p>
                                <b>件名</b><br>
                                <input class="widefat" type="text" name="resume_form[admin_mail_subject]"
                                       value="<?php echo $config['resume_form']['admin_mail_subject'] ?>">
                            </p>
                            <p>
                                <b>送信者</b><br>
                                <input class="widefat" type="text" name="resume_form[admin_mail_sender]"
                                       value="<?php echo $config['resume_form']['admin_mail_sender'] ?>">
                            </p>
                            <p>
                                <b>Reply-to（メールアドレス）</b><br>
                                <input class="widefat" type="text" name="resume_form[admin_mail_reply_to]"
                                       value="<?php echo $config['resume_form']['admin_mail_reply_to'] ?>">
                            </p>
                            <p>
                                <b>本文</b><br>
                                <textarea class="widefat" name="resume_form[admin_mail_content]" cols="30"
                                          rows="10"><?php echo $config['resume_form']['admin_mail_content']; ?></textarea>
                            </p>
                            <p>
                                <b>Return-Path ( メールアドレス )</b><br>
                                <input class="widefat" type="text" name="resume_form[mail_return_path]"
                                       value="<?php echo $config['resume_form']['mail_return_path'] ?>">
                            </p>
                            <p>
                                <b>送信元（E-mailアドレス）</b><br>
                                <input class="widefat" type="text" name="resume_form[admin_mail_from]"
                                       value="<?php echo $config['resume_form']['admin_mail_from'] ?>">
                            </p>
                        </div>
                    </div>
                </div>
                <?php submit_button('保存'); ?>
            </form>
        </div>
        <?php
    }

    public static function createPDF($post_id): string
    {
        $template = locate_template('classes/resume/templates/a4_jis.pdf');

        // PDFへ入力された項目を表示
        $post = get_post($post_id);
        $data = unserialize($post->post_content);

        $pdf = new Fpdi();
        $pdf->setFont('kozminproregular');
        $pdf->setSourceFile($template);

        $pdf->setPageOrientation('P');
        $pdf->setFontSize(12);
        $pdf->setMargins(0, 0, 0);
        $pdf->setCellPadding(0);
        $pdf->setAutoPageBreak(false, 0);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        // 1ページ目
        $pdf->AddPage();

        $page = $pdf->importPage(1);
        $pdf->useTemplate($page);

        // 日付
        $pdf->setFontSize(10);
        if (isset($data['input_date'])) {
            $pdf->MultiCell(15, 5, $data['input_date']['year'] ?? '', 0, 'R', false, 1, 103, 16.5, true, 0, false, true, 5, 'M');
            $pdf->MultiCell(7, 5, $data['input_date']['month'] ?? '', 0, 'R', false, 1, 122, 16.5, true, 0, false, true, 5, 'M');
            $pdf->MultiCell(7, 5, $data['input_date']['day'] ?? '', 0, 'R', false, 1, 133, 16.5, true, 0, false, true, 5, 'M');
        }

        // ふりがな
        $pdf->setFontSize(10);
        $pdf->MultiCell(82, 6, $data['name_kana'] ?? '', 0, 'L', false, 1, 38, 26.5, true, 0, false, true, 6, 'M');

        // 氏名
        $pdf->setFontSize(22);
        $pdf->MultiCell(82, 17, $data['name'] ?? '', 0, 'L', false, 1, 38, 34, true, 0, false, true, 17, 'M');

        // 生年月日,年齢
        $pdf->setFontSize(10);
        if (isset($data['birth_date'])) {
            $pdf->MultiCell(15, 5, $data['birth_date']['year'] ?? '', 0, 'R', false, 1, 80, 53.5, true, 0, false, true, 5, 'M');
            $pdf->MultiCell(7, 5, $data['birth_date']['month'] ?? '', 0, 'R', false, 1, 99, 53.5, true, 0, false, true, 5, 'M');
            $pdf->MultiCell(7, 5, $data['birth_date']['day'] ?? '', 0, 'R', false, 1, 110, 53.5, true, 0, false, true, 5, 'M');

            if ($data['birth_date']['year'] && $data['birth_date']['month'] && $data['birth_date']['day']) {

                $birthday = sprintf('%04d%02d%02d',
                    $data['birth_date']['year'],
                    $data['birth_date']['month'],
                    $data['birth_date']['day']
                );
                $today = date('Ymd');
                $age = floor(($today - $birthday) / 10000);
                $pdf->MultiCell(8, 5, $age, 0, 'R', false, 1, 135, 53.5, true, 0, false, true, 5, 'M');
            }
        }

        // 性別
        $pdf->setFontSize(14);
        $gender = $data['gender'] ?? '';
        if ($gender == '男性') {
            $pdf->Text(129, 36, '◯');
        } else if ($gender == '女性') {
            $pdf->Text(140.2, 36, '◯');
        }

        // 現住所
        // 郵便番号
        $pdf->setFontSize(10);
        $zipcode = $data['zip_code'] ?? '' ? str_replace('-', '', $data['zip_code']) : '';
        if (mb_strlen($zipcode) == 7) {
            $pdf->MultiCell(9, 5, mb_substr($zipcode, 0, 3), 0, 'C', false, 1, 35, 68.3, true, 0, false, true, 5, 'M');
            $pdf->MultiCell(12, 5, mb_substr($zipcode, 3), 0, 'C', false, 1, 48, 68.3, true, 0, false, true, 5, 'M');
        }
        // 住所ふりがな
        $pdf->setFontSize(10);
        $pdf->MultiCell(120, 5, $data['address_kana'] ?? '', 0, 'L', false, 1, 30, 61.3, true, 0, false, true, 5, 'M');

        // 住所
        $pdf->setFontSize(12);
        $address = str_replace(' ', "\n", str_replace('　', ' ', $data['address'] ?? ''));
        $pdf->MultiCell(130, 18, $address, 0, 'L', false, 1, 20, 74, true, 0, false, true, 18, 'T');

        // 電話番号
        $pdf->setFontSize(10);
        $pdf->MultiCell(34, 5, $data['phone'] ?? '', 0, 'L', false, 1, 162, 61.3, true, 0, false, true, 5, 'M');

        // メールアドレス
        $pdf->setFontSize(10);
        $pdf->MultiCell(42, 19, $data['mail'] ?? '', 0, 'L', false, 1, 154, 73, true, 0, false, true, 19, 'T');

        // 連絡先
        // 郵便番号
        $pdf->setFontSize(10);
        $zipcode = $data['zip_code2'] ?? '' ? str_replace('-', '', $data['zip_code2']) : '';
        if (mb_strlen($zipcode) == 7) {
            $pdf->MultiCell(9, 5, mb_substr($zipcode, 0, 3), 0, 'C', false, 1, 35, 101.5, true, 0, false, true, 5, 'M');
            $pdf->MultiCell(12, 5, mb_substr($zipcode, 3), 0, 'C', false, 1, 48, 101.5, true, 0, false, true, 5, 'M');
        }
        // 住所ふりがな
        $pdf->setFontSize(10);
        $pdf->MultiCell(120, 5, $data['address_kana2'] ?? '', 0, 'L', false, 1, 30, 94.5, true, 0, false, true, 5, 'M');

        // 住所
        $pdf->setFontSize(12);
        $address = str_replace(' ', "\n", str_replace('　', ' ', $data['address2'] ?? ''));
        $pdf->MultiCell(130, 18, $address, 0, 'L', false, 1, 20, 107.2, true, 0, false, true, 18, 'T');

        // 電話番号
        $pdf->setFontSize(10);
        $pdf->MultiCell(34, 5, $data['phone2'] ?? '', 0, 'L', false, 1, 162, 94.5, true, 0, false, true, 5, 'M');

        // メールアドレス
        $pdf->setFontSize(10);
        $pdf->MultiCell(42, 19, $data['mail2'] ?? '', 0, 'L', false, 1, 154, 106.2, true, 0, false, true, 19, 'T');

        // 写真
        if (isset($data['photo']) && !empty($data['photo'])) {
            $img = base64_decode(preg_replace('#^data:image/[^;]+;base64,#', '', $data['photo']));
            $pdf->Image('@' . $img, 161.75, 18.55, 29);
        }

        // 学歴・職歴(1ページ目)
        $value = array();
        if (isset($data['academic_background']) && is_array($data['academic_background'])) {
            $value = array_merge($value, $data['academic_background']);
        }
        if (isset($data['work_experience']) && is_array($data['work_experience'])) {
            if (0 < count($value) && count($value) !== 16) {
                $value[] = array(
                    'year' => '',
                    'month' => '',
                    'entry' => ''
                );
            }
            $value = array_merge($value, $data['work_experience']);
        }
        $p1_value = array_slice($value, 0, 16);
        $p2_value = array_slice($value, 16, 7);

        $pos_y = 136.5;
        $height = 9.16;
        $pdf->setFontSize(10);
        foreach ($p1_value as $v) {
            $pdf->MultiCell(30, $height, $v['year'] ?? '', 0, 'C', false, 1, 13, $pos_y, true, 0, false, true, $height, 'M');
            $pdf->MultiCell(23.5, $height, $v['month'] ?? '', 0, 'C', false, 1, 43, $pos_y, true, 0, false, true, $height, 'M');
            $pdf->MultiCell(130, $height, $v['entry'] ?? '', 0, 'L', false, 1, 67.5, $pos_y, true, 0, false, true, $height, 'M');

            $pos_y += $height;
        }

        // 2ページ目
        $pdf->AddPage();

        $page = $pdf->importPage(2);
        $pdf->useTemplate($page);

        // 学歴・職歴(2ページ目)
        $pos_y = 35.8;
        foreach ($p2_value as $v) {
            $pdf->MultiCell(30, $height, $v['year'] ?? '', 0, 'C', false, 1, 13, $pos_y, true, 0, false, true, $height, 'M');
            $pdf->MultiCell(23.5, $height, $v['month'] ?? '', 0, 'C', false, 1, 43, $pos_y, true, 0, false, true, $height, 'M');
            $pdf->MultiCell(130, $height, $v['entry'] ?? '', 0, 'L', false, 1, 67.5, $pos_y, true, 0, false, true, $height, 'M');

            $pos_y += $height;
        }

        // 免許・資格
        $value = array();
        if (isset($data['licenses']) && is_array($data['licenses'])) {
            $value = array_merge($value, $data['licenses']);
            $value = array_slice($value, 0, 7);
        }
        $pos_y = 109.3;
        $height = 9.16;
        foreach ($value as $v) {
            $pdf->MultiCell(30, $height, $v['year'] ?? '', 0, 'C', false, 1, 13, $pos_y, true, 0, false, true, $height, 'M');
            $pdf->MultiCell(23.5, $height, $v['month'] ?? '', 0, 'C', false, 1, 43, $pos_y, true, 0, false, true, $height, 'M');
            $pdf->MultiCell(130, $height, $v['entry'] ?? '', 0, 'L', false, 1, 67.5, $pos_y, true, 0, false, true, $height, 'M');

            $pos_y += $height;
        }

        // 志望の動機
        $pdf->setFontSize(10);
        $pdf->MultiCell(99, 36, $data['motive'] ?? '', 0, 'L', false, 1, 14, 180, true, 0, false, true, 36, 'T');

        // 通勤時間
        $pdf->setFontSize(10);
        $pdf->MultiCell(12, 5, $data['commuting_time']['hour'] ?? '', 0, 'R', false, 1, 158, 182, true, 0, false, true, 5, 'T');
        $pdf->MultiCell(12, 5, $data['commuting_time']['minute'] ?? '', 0, 'R', false, 1, 179, 182, true, 0, false, true, 5, 'T');

        // 扶養家族
        $pdf->setFontSize(10);
        $pdf->MultiCell(20, 5, $data['foster_family'] ?? '', 0, 'R', false, 1, 171, 196.4, true, 0, false, true, 5, 'T');

        // 配偶者
        $pdf->setFontSize(14);
        $spouse = $data['spouse'] ?? '';
        if ($spouse == '有') {
            $pdf->MultiCell(7, 7, '◯', 0, 'C', false, 1, 124.1, 209, true, 0, false, true, 7, 'M');
        } else if ($spouse == '無') {
            $pdf->MultiCell(7, 7, '◯', 0, 'C', false, 1, 138.3, 209, true, 0, false, true, 7, 'M');
        }

        // 配偶者の扶養義務
        $pdf->setFontSize(14);
        $spousal_support = $data['spousal_support'] ?? '';
        if ($spousal_support == '有') {
            $pdf->MultiCell(7, 7, '◯', 0, 'C', false, 1, 166, 209, true, 0, false, true, 7, 'M');
        } else if ($spousal_support == '無') {
            $pdf->MultiCell(7, 7, '◯', 0, 'C', false, 1, 180, 209, true, 0, false, true, 7, 'M');
        }

        // 本人希望記入欄
        $pdf->setFontSize(10);
        $pdf->MultiCell(182, 55, $data['wishes'] ?? '', 0, 'L', false, 1, 14, 226, true, 0, false, true, 55, 'T');

        // PDFファイル保存
        $output_path = sprintf('/resume/%s_%d_resume.pdf', str_replace(':', '', str_replace('-', '', str_replace(' ', '_', $post->post_date))), $post_id);
        update_post_meta($post_id, '_resume_pdf', $output_path);

        $output = $_SERVER['DOCUMENT_ROOT'] . $output_path;
        $pdf->Output($output, 'F');
        return $output_path;
    }

    public static function sendMail($post_id): void
    {
        // PDFへ入力された項目を取得
        $post = get_post($post_id);
        $data = unserialize($post->post_content);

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

        // 自動返信メール（送信先・タイトル・本文が設定済みの場合のみ送信）
        if (!empty($data['mail']) && !empty($config['resume_form']['mail_subject']) && !empty($config['resume_form']['mail_content'])) {
            $to = $data['mail'];
            $from = $config['resume_form']['mail_from'] ?? get_option('admin_mail');
            $subject = $config['resume_form']['mail_subject'];
            $message = $config['resume_form']['mail_content'];
            $headers = array();
            $headers[] = sprintf('From: "%s" <%s>', $config['resume_form']['mail_sender'] ?? $from, $from);
            if (!empty($config['resume_form']['mail_reply_to'])) {
                $headers[] = sprintf('Reply-To: <%s>', $config['resume_form']['mail_reply_to']);
            }

            wp_mail($to, $subject, $message, $headers);
        }

        // 管理者宛メール（送信先・タイトル・本文が設定済みの場合のみ送信）
        if (!empty($config['resume_form']['mail_to']) && !empty($config['resume_form']['admin_mail_subject']) && !empty($config['resume_form']['admin_mail_content'])) {
            $to = $config['resume_form']['mail_to'];
            $from = $config['resume_form']['admin_mail_from'] ?? get_option('admin_mail');
            $subject = $config['resume_form']['admin_mail_subject'];
            $message = $config['resume_form']['admin_mail_content'];
            $headers = array();
            $headers[] = sprintf('From: "%s" <%s>', $config['resume_form']['admin_mail_sender'] ?? $from, $from);
            if (!empty($config['resume_form']['mail_cc'])) {
                $headers[] = sprintf('Cc: %s', $config['resume_form']['mail_cc']);
            }
            if (!empty($config['resume_form']['mail_bcc'])) {
                $headers[] = sprintf('Bcc: %s', $config['resume_form']['mail_bcc']);
            }
            if (!empty($config['resume_form']['admin_mail_reply_to'])) {
                $headers[] = sprintf('Reply-To: <%s>', $config['resume_form']['admin_mail_reply_to']);
            }
            if (!empty($config['resume_form']['mail_return_path'])) {
                $headers[] = sprintf('Return-Path: <%s>', $config['resume_form']['mail_return_path']);
            }

            wp_mail($to, $subject, $message, $headers);
        }
    }
}

new Willtec_Work_Resume();