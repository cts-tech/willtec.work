<?php

class Willtec_Work_Initialization
{
    // エリア（案件・常設面接会場）
    private array $areas = array(
        array('name' => '北海道・東北', 'slug' => 'hokkaido-tohoku', 'children' => array(
            array('name' => '北海道', 'slug' => 'hokkaido'),
            array('name' => '青森県', 'slug' => 'aomori'),
            array('name' => '岩手県', 'slug' => 'iwate'),
            array('name' => '宮城県', 'slug' => 'miyagi'),
            array('name' => '秋田県', 'slug' => 'akita'),
            array('name' => '山形県', 'slug' => 'yamagata'),
            array('name' => '福島県', 'slug' => 'fukushima'),
        )),
        array('name' => '北信越', 'slug' => 'hokushinetsu', 'children' => array(
            array('name' => '新潟県', 'slug' => 'niigata'),
            array('name' => '富山県', 'slug' => 'toyama'),
            array('name' => '石川県', 'slug' => 'ishikawa'),
            array('name' => '福井県', 'slug' => 'fukui'),
            array('name' => '長野県', 'slug' => 'nagano'),
        )),
        array('name' => '関東', 'slug' => 'kanto', 'children' => array(
            array('name' => '茨城県', 'slug' => 'ibaraki'),
            array('name' => '栃木県', 'slug' => 'tochigi'),
            array('name' => '群馬県', 'slug' => 'gunma'),
            array('name' => '埼玉県', 'slug' => 'saitama'),
            array('name' => '千葉県', 'slug' => 'chiba'),
            array('name' => '東京都', 'slug' => 'tokyo'),
            array('name' => '神奈川県', 'slug' => 'kanagawa'),
            array('name' => '山梨県', 'slug' => 'yamanashi'),
        )),
        array('name' => '東海', 'slug' => 'tokai', 'children' => array(
            array('name' => '岐阜県', 'slug' => 'gifu'),
            array('name' => '静岡県', 'slug' => 'shizuoka'),
            array('name' => '愛知県', 'slug' => 'aichi'),
            array('name' => '三重県', 'slug' => 'mie'),
        )),
        array('name' => '関西', 'slug' => 'kansai', 'children' => array(
            array('name' => '滋賀県', 'slug' => 'shiga'),
            array('name' => '京都府', 'slug' => 'kyoto'),
            array('name' => '大阪府', 'slug' => 'osaka'),
            array('name' => '兵庫県', 'slug' => 'hyogo'),
            array('name' => '奈良県', 'slug' => 'nara'),
            array('name' => '和歌山県', 'slug' => 'wakayama'),
        )),
        array('name' => '中国', 'slug' => 'chugoku', 'children' => array(
            array('name' => '鳥取県', 'slug' => 'tottori'),
            array('name' => '島根県', 'slug' => 'shimane'),
            array('name' => '岡山県', 'slug' => 'okayama'),
            array('name' => '広島県', 'slug' => 'hiroshima'),
            array('name' => '山口県', 'slug' => 'yamaguchi'),
        )),
        array('name' => '四国', 'slug' => 'shikoku', 'children' => array(
            array('name' => '徳島県', 'slug' => 'tokushima'),
            array('name' => '香川県', 'slug' => 'kagawa'),
            array('name' => '愛媛県', 'slug' => 'ehime'),
            array('name' => '高知県', 'slug' => 'kochi'),
        )),
        array('name' => '九州・沖縄', 'slug' => 'kyushu-okinawa', 'children' => array(
            array('name' => '福岡県', 'slug' => 'fukuoka'),
            array('name' => '熊本県', 'slug' => 'kumamoto'),
            array('name' => '佐賀県', 'slug' => 'saga'),
            array('name' => '長崎県', 'slug' => 'nagasaki'),
            array('name' => '大分県', 'slug' => 'oita'),
            array('name' => '宮崎県', 'slug' => 'miyazaki'),
            array('name' => '鹿児島県', 'slug' => 'kagoshima'),
            array('name' => '沖縄県', 'slug' => 'okinawa'),
        )),
        array('name' => '海外', 'slug' => '_kaigai', 'children' => array(
            array('name' => '海外', 'slug' => 'kaigai'),
        )),
    );

    // 案件（職種）
    private array $occupations = array(
        array('name' => '機械、電気・電子系エンジニア', 'slug' => 'development', 'children' => array(
            array('name' => '回路・半導体・光学・システム設計', 'slug' => 'development01'),
            array('name' => '制御設計', 'slug' => 'development02'),
            array('name' => '機械・機構設計、金型設計、CAD・CAM', 'slug' => 'development03'),
            array('name' => '生産・プロセス技術', 'slug' => 'development04'),
            array('name' => '品質保証、品質管理、生産・製造管理', 'slug' => 'development05'),
            array('name' => 'セールスエンジニア、FAE', 'slug' => 'development06'),
            array('name' => 'サービスエンジニア', 'slug' => 'development07'),
            array('name' => '評価・検査・分析', 'slug' => 'development08'),
            array('name' => '製造スタッフ、その他技術系（電気、電子、機械）', 'slug' => 'development09'),
            array('name' => 'メンテナンス', 'slug' => 'development10'),
            array('name' => '保守・保全', 'slug' => 'development11'),
            array('name' => '電気回路設計（デジタル・アナログ・ロジック）', 'slug' => 'development12'),
            array('name' => '電気回路設計（LSI）', 'slug' => 'development13'),
            array('name' => 'プラント設計', 'slug' => 'development14'),
            array('name' => '光学', 'slug' => 'development15'),
            array('name' => 'PM', 'slug' => 'development16'),
            array('name' => 'プロジェクトエンジニア', 'slug' => 'development17'),
            array('name' => 'CADオペレータ', 'slug' => 'development18'),
        )),
        array('name' => '製造系', 'slug' => 'manufacturing', 'children' => array(
            array('name' => '機械オペレーター', 'slug' => 'manufacturing01'),
            array('name' => '組立', 'slug' => 'manufacturing02'),
            array('name' => '検査', 'slug' => 'manufacturing03'),
            array('name' => '運搬・梱包', 'slug' => 'manufacturing04'),
            array('name' => '溶接', 'slug' => 'manufacturing05'),
            array('name' => '品質保証、品質管理、部品・生産・製造管理', 'slug' => 'manufacturing06'),
            array('name' => '製造スタッフ、その他技術系（電気、電子、機械）', 'slug' => 'manufacturing07'),
            array('name' => '加工', 'slug' => 'manufacturing08'),
            array('name' => '補助業務', 'slug' => 'manufacturing09'),
            array('name' => '包装', 'slug' => 'manufacturing10'),
            array('name' => 'メンテナンス', 'slug' => 'manufacturing11'),
            array('name' => '部品供給', 'slug' => 'manufacturing12'),
            array('name' => 'サポート業務', 'slug' => 'manufacturing13'),
            array('name' => '塗装', 'slug' => 'manufacturing14'),
            array('name' => '前準備', 'slug' => 'manufacturing15'),
            array('name' => '整備', 'slug' => 'manufacturing16'),
            array('name' => '測定', 'slug' => 'manufacturing17'),
            array('name' => '洗浄', 'slug' => 'manufacturing18'),
            array('name' => 'キッティング', 'slug' => 'manufacturing19'),
            array('name' => '軽作業', 'slug' => 'manufacturing20'),
            array('name' => '玉掛け、クレーン', 'slug' => 'manufacturing21'),
        )),
        array('name' => 'IT系エンジニア', 'slug' => 'software', 'children' => array(
            array('name' => 'システム開発（汎用機系）', 'slug' => 'software01'),
            array('name' => 'システム開発（制御・組み込み系）', 'slug' => 'software02'),
            array('name' => 'インフラエンジニア（設計・構築）', 'slug' => 'software03'),
            array('name' => 'インフラエンジニア（運用・保守）', 'slug' => 'software04'),
            array('name' => '通信インフラ設計・構築', 'slug' => 'software05'),
            array('name' => '社内SE', 'slug' => 'software06'),
            array('name' => 'テクニカルサポート、ヘルプデスク、品質管理', 'slug' => 'software07'),
        )),
        array('name' => '施設・設備管理、物流、軽作業系', 'slug' => 'equipment', 'children' => array(
            array('name' => '施設・設備管理、警備、清掃系', 'slug' => 'equipment01'),
            array('name' => '技能工・作業員（整備・製造・土木・電気・工事）', 'slug' => 'equipment02'),
            array('name' => '運輸サービス、配送、倉庫系', 'slug' => 'equipment03'),
            array('name' => 'ドライバー', 'slug' => 'equipment04'),
            array('name' => '施工管理', 'slug' => 'equipment05'),
            array('name' => '出荷', 'slug' => 'equipment06'),
            array('name' => 'フォークリフト', 'slug' => 'equipment07'),
            array('name' => '入出庫作業', 'slug' => 'equipment08'),
            array('name' => '安全管理業務', 'slug' => 'equipment09'),
            array('name' => '整備', 'slug' => 'equipment10'),
            array('name' => '生産技術', 'slug' => 'equipment11'),
        )),
        array('name' => 'オフィス系', 'slug' => 'office', 'children' => array(
            array('name' => '広告宣伝、PR、広報・IR', 'slug' => 'office01'),
            array('name' => '経理、財務、会計、内部監査', 'slug' => 'office02'),
            array('name' => '人事・労務、総務', 'slug' => 'office03'),
            array('name' => '法務、特許・知財', 'slug' => 'office04'),
            array('name' => '一般事務、営業事務、秘書、受付', 'slug' => 'office05'),
            array('name' => '購買業務', 'slug' => 'office06'),
            array('name' => 'コールセンター/システムサポート/ヘルプデスク', 'slug' => 'office07'),
            array('name' => 'CADオペレータ', 'slug' => 'office08'),
        )),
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
            'マスタ初期化',
            'マスタ初期化',
            'manage_options',
            'initialization',
            array($this, '_initialization_page'),
            11
        );
    }

    public function _initialization_page(): void
    {
        $has_error = false;
        $message = '';

        if (isset($_POST['submit'])) {
            $result = $this->execute();

            $has_error = $result['code'] !== 0;
            $message = $result['message'];
        }
        ?>
        <div class="wrap">
            <h1>マスタ初期化</h1>

            <?php if ($has_error && !empty($message)) { ?>
                <div id="settings_error" class="error notice is-dismissible"><p><?php echo $message; ?></p></div>
            <?php } ?>
            <?php if (!$has_error && !empty($message)) { ?>
                <div id="settings_updated" class="updated notice is-dismissible"><p><?php echo $message; ?></p></div>
            <?php } ?>

            <form method="post" action="" enctype="multipart/form-data">
                <div class="metabox-holder">
                    <div class="postbox">
                        <h2 class="hndle"><span>マスタ初期化</span></h2>
                        <div class="inside">
                            <div class="main">
                                <p>マスタデータを初期化します。</p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php submit_button('初期化'); ?>
            </form>
        </div>
        <?php
    }

    public function execute(): array
    {
        // 案件-エリア(tax_job_area)
        $res = $this->_init_job_area();
        if ($res['code'] !== 0) {
            return $res;
        }

        // 案件-職種(tax_job_occupation)
        $res = $this->_init_job_occupation();
        if ($res['code'] !== 0) {
            return $res;
        }

        // 常設面接会場-エリア(tax_interview_area)
        $res = $this->_init_interview_area();
        if ($res['code'] !== 0) {
            return $res;
        }

        return [
            'code' => 0,
            'message' => '正常にマスタ初期化処理が完了しました'
        ];
    }

    private function _init_job_area(): array {
//        $job_areas = new WP_Term_Query(array(
//            'taxonomy' => 'tax_job_area',
//            'posts_per_page' => -1,
//        ));
//        foreach ($job_areas->get_terms() as $job_area) {
//            $res = wp_delete_term($job_area->term_id, 'tax_job_area');
//            if (!$res) {
//                return array('code' => 1, 'message' => '「案件-エリア」削除処理でエラーが発生しました');
//            }
//        }
//        foreach ($this->areas as $area) {
//            $res = wp_insert_term($area['name'], 'tax_job_area', array(
//                'parent' => 0,
//                'slug' => $area['slug'],
//            ));
//            if (is_wp_error($res)) {
//                return array('code' => 2, 'message' => '「案件-エリア」登録処理でエラーが発生しました');
//            }
//            $parent = $res['term_id'];
//            foreach ($area['children'] as $child) {
//                $res = wp_insert_term($child['name'], 'tax_job_area', array(
//                    'parent' => $parent,
//                    'slug' => $child['slug'],
//                ));
//                if (is_wp_error($res)) {
//                    return array('code' => 3, 'message' => '「案件-エリア」登録処理でエラーが発生しました');
//                }
//            }
//        }
        return [
            'code' => 0,
            'message' => '正常に「案件-エリア」初期化処理が完了しました'
        ];
    }

    private function _init_job_occupation(): array {
//        $job_occupations = new WP_Term_Query(array(
//            'taxonomy' => 'tax_job_occupation',
//            'posts_per_page' => -1,
//        ));
//        foreach ($job_occupations->get_terms() as $job_occupation) {
//            $res = wp_delete_term($job_occupation->term_id, 'tax_job_occupation');
//            if (!$res) {
//                return array('code' => 1, 'message' => '「案件-職種」削除処理でエラーが発生しました');
//            }
//        }
//        foreach ($this->occupations as $occupation) {
//            $res = wp_insert_term($occupation['name'], 'tax_job_occupation', array(
//                'parent' => 0,
//                'slug' => $occupation['slug'],
//            ));
//            if (is_wp_error($res)) {
//                return array('code' => 2, 'message' => '「案件-職種」登録処理でエラーが発生しました');
//            }
//            $parent = $res['term_id'];
//            foreach ($occupation['children'] as $child) {
//                $res = wp_insert_term($child['name'], 'tax_job_occupation', array(
//                    'parent' => $parent,
//                    'slug' => $child['slug'],
//                ));
//                if (is_wp_error($res)) {
//                    return array('code' => 3, 'message' => '「案件-職種」登録処理でエラーが発生しました');
//                }
//            }
//        }
        return [
            'code' => 0,
            'message' => '正常に「案件-職種」初期化処理が完了しました'
        ];
    }

    private function _init_interview_area(): array {
        $interview_areas = new WP_Term_Query(array(
            'taxonomy' => 'tax_interview_area',
            'posts_per_page' => -1,
        ));
        foreach ($interview_areas->get_terms() as $interview_area) {
            $res = wp_delete_term($interview_area->term_id, 'tax_interview_area');
            if (!$res) {
                return array('code' => 1, 'message' => '「常設面接会場-エリア」削除処理でエラーが発生しました');
            }
        }
        foreach ($this->areas as $area) {
            $res = wp_insert_term($area['name'], 'tax_interview_area', array(
                'parent' => 0,
                'slug' => $area['slug'],
            ));
            if (is_wp_error($res)) {
                return array('code' => 2, 'message' => '「常設面接会場-エリア」登録処理でエラーが発生しました');
            }
            $parent = $res['term_id'];
            foreach ($area['children'] as $child) {
                $res = wp_insert_term($child['name'], 'tax_interview_area', array(
                    'parent' => $parent,
                    'slug' => $child['slug'],
                ));
                if (is_wp_error($res)) {
                    return array('code' => 3, 'message' => '「常設面接会場-エリア」登録処理でエラーが発生しました');
                }
            }
        }
        return [
            'code' => 0,
            'message' => '正常に「常設面接会場-エリア」初期化処理が完了しました'
        ];
    }
}

new Willtec_Work_Initialization();