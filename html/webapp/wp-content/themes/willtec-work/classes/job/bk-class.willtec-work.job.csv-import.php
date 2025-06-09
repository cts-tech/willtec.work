<?php

class Willtec_Work_Job_Csv_Import
{
    private array $file_upload_errors = [
        0 => 'There is no error, the file uploaded with success',
        1 => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
        2 => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
        3 => 'The uploaded file was only partially uploaded',
        4 => 'No file was uploaded',
        6 => 'Missing a temporary folder',
        7 => 'Failed to write file to disk.',
        8 => 'A PHP extension stopped the file upload.',
    ];

    private $import_header = array(
        'レコード番号',
        '非表示',
        '広告コード',
        '開始日',
        '終了日',
        '拠点ID',
        '拠点名',
        '仕事No',
        '取引先企業ID',
        '就業場所(都道府県)',
        '就業場所(市区)',
        '町番地',
        '業種',
        '生産品目',
        '契約形態',
        '雇用形態',
        '雇用期間',
        '更新の可能性',
        '有期の場合の期間',
        '勤務現場',
        '勤務形態',
        '通勤の場合 勤務地までの交通手段[車]',
        '通勤の場合 勤務地までの交通手段[タクシー]',
        '通勤の場合 勤務地までの交通手段[バイク]',
        '通勤の場合 勤務地までの交通手段[電車]',
        '通勤の場合 勤務地までの交通手段[バス]',
        '通勤の場合 勤務地までの交通手段[無料送迎バス]',
        '通勤の場合 勤務地までの交通手段[自転車]',
        '通勤の場合 勤務地までの交通手段[徒歩]',
        '通勤方法・備考',
        '交通機関',
        '開始1',
        '終了1',
        '実働1',
        '休憩1',
        '休憩内容1',
        '開始2',
        '終了2',
        '実働2',
        '休憩2',
        '休憩内容2',
        '開始3',
        '終了3',
        '実働3',
        '休憩3',
        '休憩内容3',
        '開始4',
        '終了4',
        '実働4',
        '休憩4',
        '休憩内容4',
        '稼動日数',
        '所定時間',
        '休日',
        '※休日備考 左記にない場合、こちらに入力をお願いします',
        '給与形態',
        '基本給',
        '事業所手当',
        'その他手当合計',
        '所定外残業_月収例',
        '残業時間_月収例',
        '月間残業手当_月収例',
        '深夜_月収例',
        '深夜時間_月収例',
        '月間深夜金額_月収例',
        '休出',
        '休出時間',
        '休出_月収例',
        '休出時間_月収例',
        '月間休出金額_月収例',
        '総合計_総支給例',
        '繁忙期の月収例',
        '繁忙期の残業時間',
        '閑散期の月収例',
        '閑散期の残業時間',
        '交通費',
        '1ヶ月上限 ※会社規定あり',
        '正社員登用実績',
        '男女比率',
        '受動喫煙対策',
        '受動喫煙対策備考',
        '危険作業・危険箇所',
        'クリーンルーム作業',
        '研修詳細',
        '重量物の取扱(15kg以上)',
        '作業状況【軽作業1～5力作業】',
        '作業状況【個人作業1～5ライン作業】',
        '作業状況【座り仕事1～5立ち仕事】',
        '作業状況【残業小1～5残業多】',
        '作業状況【未経験OK1～5要資格・経験】',
        '作業状況【落ち着きのある職場1～5にぎやかな職場】',
        '年齢希望',
        '食事の持ち込み',
        '食堂の有無',
        '赴任費用の有無',
        '有機溶剤(薬品)使用',
        '寮の有無',
        '引越費用の有無',
        '家具家電の有無',
        '自転車のレンタル',
        'タイトル',
        'ここがポイント',
        '募集背景',
        'お仕事紹介',
        '仕事内容_詳細',
        '応募資格',
        'キャンペーン',
        '給与・備考',
        '待遇・福利厚生備考',
        '参考通勤エリア',
        '職種',
        '職種2',
        '職種3',
        '検索ワード',
        '備考',
        '法改正_労働条件明示',
        '写真1',
        '写真2',
        '写真3',
        'こんな方もぜひご応募ください',
        '社員インタビュー1',
        '社員インタビュー2',
        '社員インタビュー3',
        '社員インタビュー4',
        'インタビュー画像1',
        'インタビュー画像2',
        'インタビュー画像3',
        'インタビュー画像4',
        '特長[急募]',
        '特長[オススメ求人]',
        '特長[学歴・職歴不問]',
        '特長[未経験・初心者OK]',
        '特長[40代活躍中]',
        '特長[50代活躍中]',
        '特長[カップルOK]',
        '特長[バイク通勤OK]',
        '特長[マイカー通勤OK]',
        '特長[ロッカーあり]',
        '特長[引っ越し費用補助あり]',
        '特長[海外でのお仕事]',
        '特長[簡単・軽作業]',
        '特長[空調完備]',
        '特長[経験者優遇]',
        '特長[高収入]',
        '特長[座り作業]',
        '特長[残業少なめ]',
        '特長[社員食堂あり]',
        '特長[女性活躍中]',
        '特長[正社員登用あり]',
        '特長[送迎バスあり]',
        '特長[即日勤務可]',
        '特長[即日入寮OK]',
        '特長[大手企業]',
        '特長[大量募集]',
        '特長[短期間]',
        '特長[長期間]',
        '特長[土・日休み]',
        '特長[日勤のみOK]',
        '特長[入社特典（キャンペーン）あり]',
        '特長[夜勤のみOK]',
        '特長[友達同士OK]',
        '特長[寮あり（ワンルームの寮完備）]',
        '特長[障がい者採用]',
        '特長[扶養内勤務OK]',
        '特長[50代以上応募可]',
        '特長[60代以上応募可]',
        '特長[フリーター歓迎]',
        '特長[新卒]',
        '特長[第二新卒歓迎]',
        '特長[主婦・主夫歓迎]',
        '特長[ブランクOK]',
        '特長[有資格者歓迎]',
        '特長[クリーンルーム]',
        '特長[週2・3日からOK]',
        '特長[週4日以上OK]',
        '特長[平日のみOK]',
        '特長[週払いOK]',
        '特長[給料前払いOK]',
        '特長[無期雇用派遣]',
        '特長[履歴書不要]',
        '特長[英語]',
        '特長[中国語]',
        '特長[PCスキル]',
        '特長[駅近5分以内]',
        '特長[オープニングスタッフ]',
        '特長[U・Iターン歓迎]',
        '特長[禁煙・分煙]',
        '特長[シフト制]',
        '特長[転勤なし]',
        '特長[残業なし]',
        '特長[残業月20時間以上]',
        '特長[リモート面接OK]',
        '特長[面接時マスク着用]',
        '特長[交通費支給]',
        '特長[入社祝い金あり]',
        '特長[賞与あり]',
        '特長[昇給あり]',
        '特長[昇格あり]',
        '特長[研修あり]',
        '特長[長期休暇あり]',
        '特長[寮費無料・補助]',
        '特長[資格取得支援あり]',
        '特長[制服貸与]',
        '特長[食事補助あり]',
        '特長[社会保険完備]',
        '特長[産休制度あり]',
        '特長[育休制度あり]',
    );

    public function __construct()
    {
        add_action('after_setup_theme', array($this, '_initialize'));
    }

    public function _initialize(): void
    {
        add_action('admin_menu', array($this, '_add_jobs_csv_import_page'));
    }

    public function _add_jobs_csv_import_page(): void
    {
        add_submenu_page(
            'edit.php?post_type=cpt_job',
            'CSVインポート',
            'CSVインポート',
            'edit_private_posts',
            'job-import-csv',
            array($this, '_jobs_csv_import_page'),
            9
        );
    }

    public function _jobs_csv_import_page(): void
    {
        $has_error = false;
        $message = '';

        if (isset($_POST['submit'])) {
            if ($_FILES['csv_file']['error'] != 0) {
                $has_error = true;
                $message = $this->file_upload_errors[$_FILES['csv_file']['error']];
            } else {
                global $wpdb;
                
                wp_defer_term_counting( true );
                wp_defer_comment_counting( true );
                
                $wpdb->query('START TRANSACTION');

                $result = $this->execute($_FILES['csv_file']['tmp_name']);

                if ($result['code'] === 0) {
                    $wpdb->query('COMMIT');
                } else {
                    $wpdb->query('ROLLBACK');
                }

                wp_defer_term_counting( false );
                wp_defer_comment_counting( false );

                $has_error = $result['code'] !== 0;
                $message = $result['message'];
            }
        }
        ?>
        <div class="wrap">
            <h1>CSVインポート</h1>
            <?php if ($has_error && !empty($message)) { ?>
                <div id="settings_error" class="error notice is-dismissible"><p><?php echo $message; ?></p></div>
            <?php } ?>
            <?php if (!$has_error && !empty($message)) { ?>
                <div id="settings_updated" class="updated notice is-dismissible"><p><?php echo $message; ?></p></div>
            <?php } ?>

            <form method="post" action="" enctype="multipart/form-data">
                <div class="metabox-holder">
                    <div class="postbox">
                        <h2 class="hndle"><span>CSVファイル選択</span></h2>
                        <div class="inside">
                            <div class="main">
                                <p>インポートするCSVファイルを選択してください</p>
                                <p><input type="file" name="csv_file" accept="text/csv" required></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php submit_button('インポート'); ?>
            </form>
        </div>
        <?php
    }

    public function execute(string $file_path): array
    {
        $update_date = time();

        $areas = get_terms(array(
            'taxonomy' => 'tax_job_area',
            'hide_empty' => false,
        ));
        $occupations = get_terms(array(
            'taxonomy' => 'tax_job_occupation',
            'hide_empty' => false,
        ));
        $incomes = get_terms(array(
            'taxonomy' => 'tax_job_income',
            'hide_empty' => false,
        ));
        $job_recommended = get_term_by('slug', 'recommended', 'tax_job_recommend');
        $incomes_meta = [];
        foreach ($incomes as $income) {
            $incomes_meta[$income->term_id] = array();
            $incomes_meta[$income->term_id]['low'] = intval(get_term_meta($income->term_id, 'income_low', true));
            $incomes_meta[$income->term_id]['high'] = intval(get_term_meta($income->term_id, 'income_high', true));
        }
        $specials = get_terms(array(
            'taxonomy' => 'tax_job_special',
            'hide_empty' => false,
        ));
        $specials_meta = [];
        foreach ($specials as $special) {
            $specials_meta[$special->term_id] = array();
            $specials_meta[$special->term_id]['job_item_name'] = get_term_meta($special->term_id, 'job_item_name', true);
        }

        $fp = tmpfile();
        if (!$fp) {
            return [
                'code' => 1,
                'message' => 'CSVファイルの読み込みに失敗しました'
            ];
        }
        if (!fwrite($fp, mb_convert_encoding(file_get_contents($file_path), 'UTF-8', 'SJIS-win'))) {
            return [
                'code' => 1,
                'message' => 'CSVファイルの読み込みに失敗しました'
            ];
        }
        if (!rewind($fp)) {
            return [
                'code' => 1,
                'message' => 'CSVファイルの読み込みに失敗しました'
            ];
        }

        // 既に存在する案件を全削除
        global $wpdb;
        $t_posts = $wpdb->prefix . 'posts';
        $t_postmeta = $wpdb->prefix . 'postmeta';

        $query1 = "DELETE pm FROM {$t_postmeta} pm ";
        $query1 .= "LEFT JOIN {$t_posts} p ON p.ID=pm.post_id ";
        $query1 .= "WHERE p.post_type='cpt_job' ;";

        $query2 = "DELETE FROM {$t_posts} ";
        $query2 .= "WHERE post_type='cpt_job'; ";

        $wpdb->query($query1);
        $wpdb->query($query2);

        // データインポート
        $row = 1;
        $skip_rows = [];
        while (($array = fgetcsv($fp)) !== false) {
            if ($row === 1) {
                // CSVフォーマットチェック
                if (count($this->import_header) !== count($array)) {
                    return [
                        'code' => 2,
                        'message' => 'CSVファイルの項目数が異なります'
                    ];

                }

                for ($n = 0; $n < count($this->import_header); $n++) {
                    if ($this->import_header[$n] !== $array[$n]) {
                        return [
                            'code' => 3,
                            'message' => 'CSVファイルの項目名が異なります [' . $this->import_header[$n] . '] -> [' . $array[$n] . ']'
                        ];
                    }
                }
            } else {
                // データ読み込み
                $items = [];

                if (count($this->import_header) !== count($array)) {
                    $skip_rows[] = $row;
                    $row += 1;
                    continue;
                }

                for ($n = 0; $n < count($this->import_header); $n++) {
                    $items[$this->import_header[$n]] = $array[$n];
                }

                $status = 'private';
                if (date_i18n('U') < strtotime($items['終了日'])) {
                    $status = 'draft';

                    if ($items['非表示'] == 1) {
                        $status = 'hidden';
                    }
                }

                $post = array(
                    'post_title' => $items['タイトル'],
                    'post_content' => serialize($items),
                    'post_type' => 'cpt_job',
                    'post_name' => $items['仕事No'],
                    'post_status' => $status,
                );

                // 仕事NoをKeyとしてカスタム投稿（案件）を検索
                $posts = get_posts(array(
                    'numberposts' => 1,
                    'post_type' => 'cpt_job',
                    'meta_key' => '_job_number',
                    'meta_value' => $items['仕事No'],
                    'post_status' => 'any'
                ));

                if (count($posts) === 0) {
                    // 存在しない場合は新規投稿を行う
                    $post_id = wp_insert_post($post);
                } else {
                    // 存在する場合はContentの更新
                    $post['ID'] = $posts[0]->ID;
                    $post_id = wp_update_post($post);
                }

                if ($post_id === 0) {
                    return [
                        'code' => 9,
                        'message' => '案件の登録に失敗しました　[仕事No：' . $items['仕事No'] . ']'
                    ];
                }

                // CustomField: 仕事No(_job_number)
                update_post_meta(
                    $post_id,
                    '_job_number',
                    $items['仕事No']
                );

                // CustomField: 地域(_area)
                update_post_meta(
                    $post_id,
                    '_area',
                    $items['就業場所(都道府県)']
                );

                // CustomField: 職種(_occupation)
                update_post_meta(
                    $post_id,
                    '_occupation',
                    $items['職種']
                );

                // CustomField: 雇用形態(_employment_status)
                update_post_meta(
                    $post_id,
                    '_employment_status',
                    $items['雇用形態']
                );

                // CustomField: 開始日(_start_date)
                update_post_meta(
                    $post_id,
                    '_start_date',
                    strtotime($items['開始日'])
                );

                // CustomField: 終了日(_end_date)
                update_post_meta(
                    $post_id,
                    '_end_date',
                    strtotime($items['終了日'])
                );

                // CustomField: 更新日(_update_date)
                update_post_meta(
                    $post_id,
                    '_update_date',
                    $update_date
                );

                // Taxonomy: エリア
                foreach ($areas as $area) {
                    if ($area->name === $items['就業場所(都道府県)']) {
                        $terms = [];
                        $terms[] = $area->term_id;
                        if ($area->parent !== 0) {
                            $terms[] = $area->parent;
                        }

                        $result = wp_set_object_terms(
                            $post_id,
                            $terms,
                            'tax_job_area'
                        );
                        if (is_wp_error($result)) {
                            // 取り込みは中断せずに処理を継続.
                            break;
                        }
                        break;
                    }
                }

                // Taxonomy: 職種
                foreach ($occupations as $occupation) {
                    if ($occupation->name === $items['職種2'] && $occupation->parent != 0) {
                        $terms = [];
                        $terms[] = $occupation->term_id;
                        $terms[] = $occupation->parent;

                        $result = wp_set_object_terms(
                            $post_id,
                            $terms,
                            'tax_job_occupation',
                        );
                        if (is_wp_error($result)) {
                            // 取り込みは中断せずに処理を継続.
                            break;
                        }
                        break;
                    }
                }

                // Taxonomy: 月収区分
                $terms = [];
                $job_income = intval($items['総合計_総支給例']);
                foreach ($incomes_meta as $key => $value) {
                    if ($value['low'] <= $job_income && $job_income < $value['high']) {
                        $terms[] = $key;
                    }
                }
                $result = wp_set_object_terms(
                    $post_id,
                    $terms,
                    'tax_job_income',
                );
                if (is_wp_error($result)) {
                    // 取り込みは中断せずに処理を継続.
                    break;
                }

                // Taxonomy: こだわり条件
                $terms = [];
                foreach ($specials_meta as $key => $value) {
                    if ($items[$value['job_item_name']] === '1') {
                        $terms[] = $key;
                    }
                }
                $result = wp_set_object_terms(
                    $post_id,
                    $terms,
                    'tax_job_special',
                );
                if (is_wp_error($result)) {
                    // 取り込みは中断せずに処理を継続.
                    break;
                }

                // Taxonomy: おすすめ
                if ($job_recommended && $items['特長[オススメ求人]'] === '1') {
                    $result = wp_set_object_terms(
                        $post_id,
                        $job_recommended->term_id,
                        'tax_job_recommend',
                    );
                    if (is_wp_error($result)) {
                        // 取り込みは中断せず処理を継続.
                        break;
                    }
                }
            }

            $row += 1;
        }

        $query3 = "UPDATE {$t_posts} SET post_status = 'publish' WHERE post_type='cpt_job' AND post_status = 'draft';";
        $wpdb->query($query3);
        
        update_option('willtec_work_job_last_updated', $update_date);

        wp_update_term_count_now(array_column($areas, 'term_taxonomy_id'), 'tax_job_area');
        wp_update_term_count_now(array_column($occupations, 'term_taxonomy_id'), 'tax_job_occupation');
        wp_update_term_count_now(array_column($incomes, 'term_taxonomy_id'), 'tax_job_income');
        wp_update_term_count_now(array_column($specials, 'term_taxonomy_id'), 'tax_job_special');

        // インポート件数
        $imported_count = ($row - 2) - count($skip_rows);

        $message = '';
        if (count($skip_rows) === 0) {
            $message = '正常にインポート処理が完了しました'.'（インポート件数：'.$imported_count.'件）';
        } else {
            $message = '一部の行を除きインポート処理が完了しました'.'（インポート件数：'.$imported_count.'件）';
            $message .= '<br><br>';
            $message .= '※以下の行データ読み込みに失敗しました。';
            foreach ($skip_rows as $row) {
                $message .= '<br>';
                $message .= '・'.$row. '行目';
            }

        }

        return [
            'code' => 0,
            'message' => $message,
        ];
    }
}

new Willtec_Work_Job_Csv_Import();