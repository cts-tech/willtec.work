<?php

/**
 * 文字列の文字コードを UTF-8 から SJIS-WIN に変換する
 *
 * @param string $str 文字列(UTF-8)
 * @return string 文字列(SJIS-WIN)
 */
function _s(string $str): string
{
    return mb_convert_encoding($str, 'SJIS-win', 'UTF-8');
}

class Willtec_Work_Job_Csv_Export
{
    private array $export_header = [
        'No.',
        'お仕事 No.',
        '更新日',
        '広告コード',
        '開始日',
        '終了日',
        'タイトル',
        '職種',
        '雇用形態',
        '勤務現場',
        'お仕事紹介',
        '写真1',
        '写真2',
        '写真3',
        'ここがポイント！',
        '募集要項 職種',
        '募集要項 募集背景',
        '募集要項 仕事内容',
        '募集要項 勤務地',
        '募集要項 最寄り駅',
        '募集要項 通勤方法',
        '募集要項 給与',
        '募集要項 給与2',
        '募集要項 給与3',
        '募集要項 給与4',
        '所定時間',
        '募集要項 交通費',
        '募集要項 応募資格',
        '募集要項 勤務時間1',
        '募集要項 勤務時間2',
        '募集要項 勤務時間3',
        '募集要項 勤務時間4',
        '募集要項 勤務時間5',
        '募集要項 勤務時間備考',
        '募集要項 休日休暇1',
        '募集要項 休日休暇2',
        '募集要項 期間',
        '募集要項 寮',
        '募集要項 受動喫煙対策',
        '募集要項 待遇・福利厚生備考',
        '募集要項 備考',
        '法改正_労働条件明示',
        '募集要項 参考通勤エリア',
        '特長',
        'キャンペーン',
        '身体に関わる注意事項 重量物の取扱(15kg以上)',
        '身体に関わる注意事項 危険作業・危険箇所',
        '身体に関わる注意事項 有機溶剤(薬品)使用',
        '身体に関わる注意事項 クリーンルーム作業',
    ];

    public function __construct()
    {
        add_action('after_setup_theme', array($this, '_initialize'));
        add_action('init', array($this, 'execute'));
    }

    public function _initialize(): void
    {
        add_action('admin_menu', array($this, '_add_jobs_csv_export_page'));
    }

    public function _add_jobs_csv_export_page(): void
    {
        add_submenu_page(
            'edit.php?post_type=cpt_job',
            'CSVエクスポート',
            'CSVエクスポート',
            'edit_private_posts',
            'job-export-csv',
            array($this, '_jobs_csv_export_page'),
            10
        );
    }

    public function _jobs_csv_export_page(): void
    {
        ?>
        <div class="wrap">
            <h1>CSVエクスポート</h1>
            <form method="post" action="" enctype="multipart/form-data">
                <?php submit_button('エクスポート'); ?>
            </form>
        </div>
        <?php
    }

    public function execute(): void
    {
        if (is_admin() && ($_REQUEST['page'] ?? '') == 'job-export-csv' && isset($_POST['submit'])) {
            $filepath = sprintf("%s.csv", date('YmdHis'));

            if (touch($filepath)) {
                $file = new SplFileObject($filepath, "w");
                // ヘッダ出力
                $file->fputcsv(array_map(fn($v) => _s($v), $this->export_header));

                // データ出力
                $query = new WP_Query(
                    array(
                        'post_type' => 'cpt_job',
                        'posts_per_page' => -1,
                        'post_status' => 'publish',
                        'order' => 'ASC',
                        'orderby' => 'modified',
                    ),
                );
                foreach ($query->get_posts() as $post) {
                    $job_fields = unserialize($post->post_content);
                    $row = array();

                    // No.
                    $row[] = _s($post->ID);
                    // お仕事 No.
                    $row[] = _s($job_fields['仕事No']);
                    // 更新日('Y-m-d H:i:s')
                    $row[] = _s(date('Y-m-d H:i:s', get_field('_update_date', $post)));
                    // 広告コード
                    $row[] = _s($job_fields['広告コード']);
                    // 開始日('Y-m-d')
                    $row[] = _s($job_fields['開始日']);
                    // 終了日('Y-m-d')
                    $row[] = _s($job_fields['終了日']);
                    // タイトル
                    $row[] = _s($job_fields['タイトル']);
                    // 職種
                    $row[] = _s($job_fields['職種']);
                    // 雇用形態
                    $row[] = _s($job_fields['雇用形態']);
                    // 勤務現場
                    $row[] = _s($job_fields['勤務現場']);
                    // お仕事紹介
                    $row[] = _s($job_fields['お仕事紹介']);
                    // 写真1
                    $row[] = strlen($job_fields['写真1']) ? _s('/jobs/images/' . $job_fields['写真1']) : '';
                    // 写真2
                    $row[] = strlen($job_fields['写真2']) ? _s('/jobs/images/' . $job_fields['写真2']) : '';
                    // 写真3
                    $row[] = strlen($job_fields['写真3']) ? _s('/jobs/images/' . $job_fields['写真3']) : '';
                    // ここがポイント！
                    $row[] = _s($job_fields['ここがポイント']);
                    // 募集要項 職種
                    $row[] = _s($this->get_職種($job_fields));
                    // 募集要項 募集背景
                    $row[] = _s($job_fields['募集背景']);
                    // 募集要項 仕事内容
                    $row[] = _s($job_fields['仕事内容_詳細']);
                    // 募集要項 勤務地
                    $row[] = _s($job_fields['就業場所(都道府県)'] . $job_fields['就業場所(市区)']);
                    // 募集要項 最寄り駅
                    $row[] = _s($job_fields['交通機関']);
                    // 募集要項 通勤方法
                    $row[] = _s($this->get_通勤方法($job_fields));
                    // 募集要項 給与
                    // [給与形態]　[基本給]円〜
                    $row[] = _s(sprintf(
                        "%s　%s円〜",
                        $job_fields['給与形態'],
                        number_format($job_fields['基本給'])
                    ));
                    // 募集要項 給与2
                    // 【月収例】[総合計_総支給例]円程度
                    $row[] = _s(sprintf(
                        "【月収例】%s円程度",
                        number_format($job_fields['総合計_総支給例']),
                    ));
                    // 募集要項 給与3
                    // [給与・備考]
                    $row[] = _s($job_fields['給与・備考']);
                    // TODO: 募集要項 給与4
                    //       月収例内訳
                    $row[] = _s($this->get_月収例内訳($job_fields));
                    // 所定時間
                    $row[] = _s($job_fields['所定時間']);
                    // 募集要項 交通費
                    $row[] = _s(sprintf(
                        "【交通費】\n%s",
                        $job_fields['交通費'],
                        number_format($job_fields[''])
                    ));
                    // 募集要項 応募資格
                    $row[] = _s($job_fields['応募資格']);
                    $row[] = _s(sprintf(
                        "【%s】%s",
                        $job_fields['勤務形態'],
//                        $job_fields['勤務体系'],
                        ''
                    ));
                    // 募集要項 勤務時間2
                    // [開始1]〜[終了1]（実働[実働1]H）（休憩[休憩1]）
                    $row[] = _s(sprintf(
                        "%s〜%s（実働%sH）%s",
                        $job_fields['開始1'],
                        $job_fields['終了1'],
                        $job_fields['実働1'],
                        !empty($job_fields['休憩1']) ? sprintf("（休憩%s）", $job_fields['休憩1']) : '',
                    ));
                    // 募集要項 勤務時間3
                    // [開始2]〜[終了2]（実働[実働2]H）（休憩[休憩2]）
                    $row[] = _s(sprintf(
                        "%s〜%s（実働%sH）%s",
                        $job_fields['開始2'],
                        $job_fields['終了2'],
                        $job_fields['実働2'],
                        !empty($job_fields['休憩2']) ? sprintf("（休憩%s）", $job_fields['休憩2']) : '',
                    ));
                    // 募集要項 勤務時間4
                    // [開始3]〜[終了3]（実働[実働3]H）（休憩[休憩3]）
                    $row[] = _s(sprintf(
                        "%s〜%s（実働%sH）%s",
                        $job_fields['開始3'],
                        $job_fields['終了3'],
                        $job_fields['実働3'],
                        !empty($job_fields['休憩3']) ? sprintf("（休憩%s）", $job_fields['休憩3']) : '',
                    ));
                    // 募集要項 勤務時間5
                    // [開始4]〜[終了4]（実働[実働4]H）（休憩[休憩4]）
                    $row[] = _s(sprintf(
                        "%s〜%s（実働%sH）%s",
                        $job_fields['開始4'],
                        $job_fields['終了4'],
                        $job_fields['実働4'],
                        !empty($job_fields['休憩4']) ? sprintf("（休憩%s）", $job_fields['休憩4']) : '',
                    ));
                    // 募集要項 勤務時間備考
                    $row[] = _s($job_fields['勤務時間備考']);
                    // 募集要項 休日休暇1
                    // [休日]
                    $row[] = _s($job_fields['休日']);
                    // 募集要項 休日休暇2
                    // [※休日備考 左記にない場合、こちらに入力をお願いします]
                    $row[] = _s($job_fields['※休日備考 左記にない場合、こちらに入力をお願いします']);
                    // 募集要項 期間
                    $row[] = _s($job_fields['雇用期間']);
                    // 募集要項 寮
                    $row[] = _s($job_fields['寮の有無']);
                    // 募集要項 受動喫煙対策
                    $row[] = _s($job_fields['受動喫煙対策']);
                    // 募集要項 待遇・福利厚生備考
                    $row[] = _s($job_fields['待遇・福利厚生備考']);
                    // 募集要項 備考
                    $row[] = _s($job_fields['備考']);
                    // 法改正_労働条件明示
                    $row[] = _s($job_fields['法改正_労働条件明示']);
                    // 募集要項 参考通勤エリア
                    $row[] = _s($job_fields['参考通勤エリア']);
                    // 特長
                    $specials = array();
                    foreach ($job_fields as $key => $value) {
                        $matches = array();
                        if (preg_match('/^特長\[(.*)\]$/', $key, $matches) && $value == 1) {
                            $specials[] = $matches[1];
                        }
                    }
                    $row[] = _s(implode(' / ', $specials));
                    // キャンペーン
                    $row[] = _s($job_fields['キャンペーン']);
                    // 身体に関わる注意事項 重量物の取扱(15kg以上)
                    $row[] = _s($job_fields['重量物の取扱(15kg以上)']);
                    // 身体に関わる注意事項 危険作業・危険箇所
                    $row[] = _s($job_fields['危険作業・危険箇所']);
                    // 身体に関わる注意事項 有機溶剤(薬品)使用
                    $row[] = _s($job_fields['有機溶剤(薬品)使用']);
                    // 身体に関わる注意事項 クリーンルーム作業
                    $row[] = _s($job_fields['クリーンルーム作業']);

                    $file->fputcsv($row);
                }

                clearstatcache();

                header("Pragma: public");
                header("Expires: 0");
                header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
                header("Cache-Control: private", false);
                header("Content-Type: application/octet-stream");
                header("Content-Disposition: attachment; filename=\"" . basename($filepath) . "\";");
                header('Content-Length: ' . filesize($filepath));
                header("Content-Transfer-Encoding: binary");

                readfile($filepath);

                unlink($filepath);
                die;
            }
        }
    }

    private function get_通勤方法($job_fields) {
        $items = ['車', 'タクシー', 'バイク', '電車', 'バス', '無料送迎バス', '自転車', '徒歩'];
        $exists = [];
        foreach ($items as $item) {
            if ($job_fields[sprintf('通勤の場合 勤務地までの交通手段[%s]', $item)] == 1) {
                $exists[] = $item;
            }
        }
        if (0 < count($exists)) {
            $resp = implode('/', $exists) . "\n" . $job_fields['通勤方法・備考'];
        } else {
            $resp = $job_fields['通勤方法・備考'];
        }

        return $resp;
    }

    private function get_職種($job_fields) {
        $resp = '';
        if (strlen($job_fields['職種2'])) {
            $resp .= $job_fields['職種2'];
            if (strlen($job_fields['職種3'])) {
                $resp .= '、';
            }
        }
        if (strlen($job_fields['職種3'])) {
            $resp .= $job_fields['職種3'];
        }
        return $resp;
    }
    private function get_月収例内訳($job_fields) {
        $resp = '';
        // 月収例：[給与形態][基本給]円×[所定時間]h＋残業手当[所定外残業_月収例]円×[残業時間_月収例]h＋深夜手当[深夜_月収例]円×[深夜時間_月収例]h（※交通費は別途支給）
        if ($job_fields['給与形態'] === '月給制') {
            if ($job_fields['基本給']) {
                $resp .= sprintf("月収例：月給%s円",
                    number_format($job_fields['基本給'])
                );
                if ($job_fields['所定外残業_月収例'] && $job_fields['残業時間_月収例']) {
                    $resp .= sprintf("＋残業手当%s円×%sh",
                        number_format($job_fields['所定外残業_月収例']),
                        $job_fields['残業時間_月収例'],
                    );
                }
                if ($job_fields['深夜_月収例'] && $job_fields['深夜時間_月収例']) {
                    $resp .= sprintf("＋深夜手当%s円×%sh",
                        number_format($job_fields['深夜_月収例']),
                        $job_fields['深夜時間_月収例'],
                    );
                }
                if ($job_fields['休出_月収例'] && $job_fields['休出時間_月収例']) {
                    $resp .= sprintf("＋休出手当%s円×%sh",
                        number_format($job_fields['休出_月収例']),
                        $job_fields['休出時間_月収例'],
                    );
                }
                $resp .= "（※交通費は別途支給）\n";
            }
        } else if ($job_fields['給与形態'] === '時給制') {
            if ($job_fields['基本給'] && $job_fields['所定時間']) {
                $resp .= sprintf("月収例：時給%s円×月%sh",
                    number_format($job_fields['基本給']),
                    $job_fields['所定時間']
                );
                if ($job_fields['所定外残業_月収例'] && $job_fields['残業時間_月収例']) {
                    $resp .= sprintf("＋残業手当%s円×%sh",
                        number_format($job_fields['所定外残業_月収例']),
                        $job_fields['残業時間_月収例'],
                    );
                }
                if ($job_fields['深夜_月収例'] && $job_fields['深夜時間_月収例']) {
                    $resp .= sprintf("＋深夜手当%s円×%sh",
                        number_format($job_fields['深夜_月収例']),
                        $job_fields['深夜時間_月収例'],
                    );
                }
                if ($job_fields['休出_月収例'] && $job_fields['休出時間_月収例']) {
                    $resp .= sprintf("＋休出手当%s円×%sh",
                        number_format($job_fields['休出_月収例']),
                        $job_fields['休出時間_月収例'],
                    );
                }
                $resp .= "（※交通費は別途支給）\n";
            }
        }
        return $resp;
    }
}

new Willtec_Work_Job_Csv_Export();