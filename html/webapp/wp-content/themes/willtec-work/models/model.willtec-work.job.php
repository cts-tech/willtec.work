<?php

class Job
{
    public static function get_wp_query(array $args): WP_Query
    {
        $tax_query = array(
            'relation' => 'AND',
        );
        if (is_array($args['job_area_term_ids']) && count($args['job_area_term_ids'])) {
            $tax_query[] = array(
                'taxonomy' => 'tax_job_area',
                'field' => 'term_id',
                'terms' => $args['job_area_term_ids'],
                'operator' => 'IN',
            );
        }
        if (is_array($args['job_occupation_term_ids']) && count($args['job_occupation_term_ids'])) {
            $tax_query[] = array(
                'taxonomy' => 'tax_job_occupation',
                'field' => 'term_id',
                'terms' => $args['job_occupation_term_ids'],
                'operator' => 'IN',
            );
        }
        if (is_array($args['job_income_term_ids']) && count($args['job_income_term_ids'])) {
            $tax_query[] = array(
                'taxonomy' => 'tax_job_income',
                'field' => 'term_id',
                'terms' => $args['job_income_term_ids'],
                'operator' => 'IN',
            );
        }
        if (is_array($args['job_special_term_ids']) && count($args['job_special_term_ids'])) {
            $tax_query[] = array(
                'taxonomy' => 'tax_job_special',
                'field' => 'term_id',
                'terms' => $args['job_special_term_ids'],
                'operator' => 'AND',
            );
        }

        $query_args = array(
            'post_type'      => 'cpt_job',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            // 'posts_per_page' => $args['per_page'] ?? -1,
            // 'paged'          => $args['paged'] ?? 1,
            'tax_query'      => $tax_query,
            'orderby'        => 'ID',
            'order'          => 'ASC',
        );

        // フリーワード検索
        if (!empty($args['fw_search'])) {
            $fw_search = trim($args['fw_search']);
            $search_terms = array_filter(array_map('trim', preg_split('/\s+/u', $fw_search)));
            $search_terms = array_map('mb_strtolower', $search_terms);

            $query = new WP_Query($query_args);
            if (!is_array($query->posts)) {
                return $query;
            }

            $_posts = [];

            foreach ($query->posts as $post) {
                $data = @unserialize($post->post_content);
                if (!$data || !is_array($data)) {
                    continue;
                }

                // テキスト項目
                $fields_to_search = [
                    '仕事No'
                    , 'お仕事紹介'
                    , 'タイトル'
                    , '仕事内容_詳細'
                    , '職種2'
                    , '職種3'
                    , 'ここがポイント'
                    , '募集背景'
                    , '就業場所(都道府県)'
                    , '就業場所(市区)'
                    , '休日'
                    , '※休日備考 左記にない場合、こちらに入力をお願いします'
                    , '雇用形態'
                    , '交通機関'
                ];

                $search_data = [];
                foreach ($fields_to_search as $field) {
                    if (!empty($data[$field]) && is_string($data[$field])) {
                        $search_data[] = mb_strtolower($data[$field]);
                    }
                }

                foreach ($data as $key => $value) {
                    if ($value == 1 && preg_match('/^特長\[(.*)\]$/u', $key, $matches)) {
                        $search_data[] = mb_strtolower($matches[1]);
                    }
                }

                $found = true;
                foreach ($search_terms as $term) {
                    $match_found_for_term = false;
                    foreach ($search_data as $data) {
                        if (stripos($data, $term) !== false) {
                            $match_found_for_term = true;
                            break;
                        }
                    }
                    if (!$match_found_for_term) {
                        $found = false;
                        break;
                    }
                }

                if ($found) {
                    $_posts[] = $post;
                }
            }

            $query->posts = $_posts;
        } else {
            $query = new WP_Query($query_args);
        }

        return $query;

    }

    private ?WP_Post $post;
    private array $fields;
    private $point_list = array(
        'オススメ求人',
        'オープニングスタッフ',
        '未経験・初心者OK',
        '学歴・職歴不問',
        '簡単・軽作業',
        '女性活躍中',
        '主婦・主夫歓迎',
        '40代活躍中',
        '50代活躍中',
        '入社特典（キャンペーン）あり',
        '寮あり（ワンルームの寮完備）',
        '急募',
        '土・日休み',
        '日勤のみOK',
        '残業少なめ（月10時間以内）',
        '寮費無料',
        'マイカー通勤OK',
        '空調完備',
        '高収入',
        '寮費補助あり',
        '家族寮OK',
        '年間休日125日以上',
        '残業月20時間程度',
        '残業多め',
        '交替制',
        '長期安定',
        '髪色・ネイルOK',
    );

    public function __construct(?WP_Post $post)
    {
        $this->post = $post;
        if ($post) {
            $this->fields = unserialize($post->post_content);
        }
    }

    public function ID(): int
    {
        return $this->post ? $this->post->ID : -1;
    }

    public function job_no(): string
    {
        return $this->fields['仕事No'];
    }

    public function url(): string
    {
        if ($this->post) {
            return sprintf("/jobs/jobs/%s/", $this->fields['仕事No']);
        } else {
            return '';
        }
    }

    public function apply_url(): string
    {
        return sprintf("/jobs/apply/%s/", $this->fields['仕事No']);
    }

    public function start_date(): string
    {
        $_start_date = get_post_meta($this->post->ID, '_start_date', true);
        return date('Y-m-d', intval($_start_date));
    }

    public function end_date(): string
    {
        $_end_date = get_post_meta($this->post->ID, '_end_date', true);
        return date('Y-m-d', $_end_date);
    }

    /**
     * @param string $key
     * @return int|mixed|string
     */
    public function _h(string $key)
    {
        if ($this->post == null) return '';

        switch ($key) {
            case 'お仕事No':
                return nl2br($this->fields['仕事No']);
            case '更新日':
                $dt = get_field('_update_date', $this->post);
                return $dt ? nl2br(date('Y/m/d', $dt)) : '';
            case 'お仕事紹介':
                return nl2br($this->fields['お仕事紹介']);
            case 'キャンペーン':
                return nl2br($this->fields['キャンペーン']);
            case 'Point':
                return nl2br(
                    implode(' ', array_map(fn($v) => sprintf("<span>%s</span>", $v), $this->_get_points()))
                );
            case 'ここがポイント':
                return nl2br($this->fields['ここがポイント']);
            case '写真1':
                return $this->fields['写真1']
                    ? sprintf("/jobs/images/%s", $this->fields['写真1'])
                    : '';
            case '写真2':
                return $this->fields['写真2']
                    ? sprintf("/jobs/images/%s", $this->fields['写真2'])
                    : '';
            case '写真3':
                return $this->fields['写真3']
                    ? sprintf("/jobs/images/%s", $this->fields['写真3'])
                    : '';
            case '仕事内容':
                return nl2br($this->fields['仕事内容_詳細']);
            case '職種':
                $str = '';
                if (strlen($this->fields['職種2'])) {
                    $str .= $this->fields['職種2'];
                    if (strlen($this->fields['職種3'])) {
                        $str .= "\n";
                    }
                }
                if (strlen($this->fields['職種3'])) {
                    $str .= $this->fields['職種3'];
                }
                return nl2br($str);
            case '応募資格':
                return nl2br($this->fields['応募資格']);
            case '募集背景':
                return nl2br($this->fields['募集背景']);
            case '雇用形態':
                return nl2br($this->fields['雇用形態']);
            case '期間':
                return nl2br($this->fields['雇用期間']);
            case '勤務地':
                return nl2br(
                    sprintf("%s%s", $this->fields['就業場所(都道府県)'], $this->fields['就業場所(市区)'])
                );
            case '交通アクセス':
                return nl2br($this->fields['交通機関']);
            case '通勤方法':
                $items = ['車', 'タクシー', 'バイク', '電車', 'バス', '無料送迎バス', '自転車', '徒歩'];
                $exists = [];
                foreach ($items as $item) {
                    if ($this->fields[sprintf('通勤の場合 勤務地までの交通手段[%s]', $item)] == 1) {
                        $exists[] = $item;
                    }
                }
                if (0 < count($exists)) {
                    return nl2br(implode('/', $exists) . "\n" . $this->fields['通勤方法・備考']);
                } else {
                    return nl2br($this->fields['通勤方法・備考']);
                }

            case '勤務時間':
                $char = array('1', '2', '3', '4');
                $num = array('①', '②', '③', '④');
                $n = 0;
                $resp = sprintf("%s\n", $this->fields['勤務形態']);
                foreach ($char as $c) {
                    if (strlen($this->fields[sprintf('開始%s', $c)]) &&
                        strlen($this->fields[sprintf('終了%s', $c)])
                    ) {
                        $resp .= sprintf("%s%s%s〜%s",
                            $n === 0 ? '' : "\n",
                            $num[$n++],
                            $this->fields[sprintf('開始%s', $c)],
                            $this->fields[sprintf('終了%s', $c)],
                        );
                        if (strlen($this->fields[sprintf('実働%s', $c)])) {
                            $resp .= sprintf('（実働%s）', $this->fields[sprintf('実働%s', $c)]);
                        }
                        if (strlen($this->fields[sprintf('休憩内容%s', $c)])) {
                            $resp .= sprintf("\n（休憩 %s）", $this->fields[sprintf('休憩内容%s', $c)]);
                        }
                    }
                }
                if (strlen($this->fields['勤務時間備考'])) {
                  $resp .= sprintf("\n\n%s", $this->fields['勤務時間備考']);
                }                
                return nl2br($resp);
            case '給与':
                $resp = sprintf("月収例<span>%s</span>円程度\n",
                    number_format(intval($this->fields['総合計_総支給例']))
                );
                $resp .= sprintf("%s<span>%s\n",
                    $this->fields['給与形態'] ?? '',
                    $this->fields['基本給'] ? number_format(intval($this->fields['基本給'])) . '</span>円〜' : '',
                );
                return nl2br($resp);
            case '月収例内訳':
                $resp = '';
                // 月収例：[給与形態][基本給]円×[所定時間]h＋残業手当[所定外残業_月収例]円×[残業時間_月収例]h＋深夜手当[深夜_月収例]円×[深夜時間_月収例]h（※交通費は別途支給）
                if ($this->fields['給与形態'] === '月給制') {
                    if ($this->fields['基本給']) {
                        $resp .= sprintf("月収例：月給%s円",
                            number_format($this->fields['基本給'])
                        );
                        if ($this->fields['所定外残業_月収例'] && $this->fields['残業時間_月収例']) {
                            $resp .= sprintf("＋残業手当%s円×%sh",
                                number_format($this->fields['所定外残業_月収例']),
                                $this->fields['残業時間_月収例'],
                            );
                        }
                        if ($this->fields['深夜_月収例'] && $this->fields['深夜時間_月収例']) {
                            $resp .= sprintf("＋深夜手当%s円×%sh",
                                number_format($this->fields['深夜_月収例']),
                                $this->fields['深夜時間_月収例'],
                            );
                        }
                        if ($this->fields['休出_月収例'] && $this->fields['休出時間_月収例']) {
                            $resp .= sprintf("＋休出手当%s円×%sh",
                                number_format($this->fields['休出_月収例']),
                                $this->fields['休出時間_月収例'],
                            );
                        }
                        $resp .= "（※交通費は別途支給）\n";
                    }
                } else if ($this->fields['給与形態'] === '時給制') {
                    if ($this->fields['基本給'] && $this->fields['所定時間']) {
                        $resp .= sprintf("月収例：時給%s円×月%sh",
                            number_format($this->fields['基本給']),
                            $this->fields['所定時間']
                        );
                        if ($this->fields['所定外残業_月収例'] && $this->fields['残業時間_月収例']) {
                            $resp .= sprintf("＋残業手当%s円×%sh",
                                number_format($this->fields['所定外残業_月収例']),
                                $this->fields['残業時間_月収例'],
                            );
                        }
                        if ($this->fields['深夜_月収例'] && $this->fields['深夜時間_月収例']) {
                            $resp .= sprintf("＋深夜手当%s円×%sh",
                                number_format($this->fields['深夜_月収例']),
                                $this->fields['深夜時間_月収例'],
                            );
                        }
                        if ($this->fields['休出_月収例'] && $this->fields['休出時間_月収例']) {
                            $resp .= sprintf("＋休出手当%s円×%sh",
                                number_format($this->fields['休出_月収例']),
                                $this->fields['休出時間_月収例'],
                            );
                        }
                        $resp .= "（※交通費は別途支給）\n";
                    }
                }

                $resp .= sprintf("%s", $this->fields['給与・備考']);
                return nl2br($resp);
            case '休日休暇':
                $resp = sprintf("%s\n%s",
                    $this->fields['休日'] ?? '',
                    $this->fields['※休日備考 左記にない場合、こちらに入力をお願いします'] ?? '',
                );
                return nl2br($resp);
            case '寮':
                return nl2br($this->fields['寮の有無']);
            case '受動喫煙対策':
                $resp = sprintf("%s\n%s",
                    $this->fields['受動喫煙対策'] ?? '',
                    $this->fields['受動喫煙対策備考'] ?? '',
                );
                return nl2br($resp);
            case '待遇・福利厚生・交通費':
                $resp = sprintf("【福利厚生】\n%s\n\n【交通費】\n%s%s",
                    $this->fields['待遇・福利厚生備考'] ?? '',
                    $this->fields[''] ? number_format($this->fields['']) : '',
                    $this->fields['交通費'] ?? '',
                );
                return nl2br($resp);
            case '参考通勤エリア':
                return nl2br($this->fields['参考通勤エリア']);
            case '備考':
                return nl2br($this->fields['備考']);
            case '法改正_労働条件明示':
                return nl2br($this->fields['法改正_労働条件明示']);
            case 'こんな方もぜひご応募ください':
                return nl2br($this->fields['こんな方もぜひご応募ください']);
            case '社員インタビュー1':
                return nl2br($this->fields['社員インタビュー1'] ?? '');
            case 'インタビュー画像1':
                return $this->fields['インタビュー画像1']
                    ? sprintf("/jobs/images/%s", $this->fields['インタビュー画像1'])
                    : '';
            case '社員インタビュー2':
                return nl2br($this->fields['社員インタビュー2'] ?? '');
            case 'インタビュー画像2':
                return $this->fields['インタビュー画像2']
                    ? sprintf("/jobs/images/%s", $this->fields['インタビュー画像2'])
                    : '';
            case '社員インタビュー3':
                return nl2br($this->fields['社員インタビュー3'] ?? '');
            case 'インタビュー画像3':
                return $this->fields['インタビュー画像3']
                    ? sprintf("/jobs/images/%s", $this->fields['インタビュー画像3'])
                    : '';
            case '社員インタビュー4':
                return nl2br($this->fields['社員インタビュー4'] ?? '');
            case 'インタビュー画像4':
                return $this->fields['インタビュー画像4']
                    ? sprintf("/jobs/images/%s", $this->fields['インタビュー画像4'])
                    : '';
            case 'タイトル':
                return nl2br($this->fields['タイトル'] ?? '');
            case '特長':
                return nl2br(
                    implode('　', array_map(fn($v) => sprintf("#%s", $v), $this->_get_specials()))
                );
            case '座り仕事1〜5立ち仕事':
                return $this->fields['作業状況【座り仕事1～5立ち仕事】'] ?? 0;
            case '個人作業1〜5ライン作業':
                return $this->fields['作業状況【個人作業1～5ライン作業】'] ?? 0;
            case '軽作業1〜5力作業':
                return $this->fields['作業状況【軽作業1～5力作業】'] ?? 0;
            case '落ち着きのある職場1〜5にぎやかな職場':
                return $this->fields['作業状況【落ち着きのある職場1～5にぎやかな職場】'] ?? 0;
            case '未経験歓迎1〜5要資格・経験':
                return $this->fields['作業状況【未経験OK1～5要資格・経験】'] ?? 0;
            case '残業少なめ1〜5残業多め':
                return $this->fields['作業状況【残業小1～5残業多】'] ?? 0;
            default:
                return nl2br('項目未定義');
        }
    }

    public function structured_data(): string
    {
        $structured_data = array(
            "@context" => "https://schema.org/",
            "@type" => "JobPosting",
            "title" => $this->_get_structured_data_title(),
            "description" => $this->_get_structured_data_description(),
            "identifier" => array(
                "@type" => "PropertyValue",
                "name" => "株式会社ウイルテック",
                "value" => $this->job_no(),
            ),
            "datePosted" => $this->start_date(),
            "validThrough" => $this->end_date(),
            "employmentType" => $this->_get_structured_data_employee_type(),
            "hiringOrganization" => array(
                "@type" => "Organization",
                "name" => "株式会社ウイルテック",
                "sameAs" => "https://www.willtec.jp/",
                "logo" => home_url() . "/assets/img/common/logo.png",
            ),
            "jobLocation" => array(
                "@type" => "Place",
                "address" => array(
                    "@type" => "PostalAddress",
                    "streetAddress" => "",
                    "addressLocality" => $this->fields['就業場所(市区)'],
                    "addressRegion" => $this->fields['就業場所(都道府県)'],
                    "postalCode" => "",
                    "addressCountry" => "JP"
                ),
            ),
            "baseSalary" => array(
                "@type" => "MonetaryAmount",
                "currency" => "JPY",
                "value" => array(
                    "@type" => "QuantitativeValue",
                    "value" => intval($this->fields['基本給']),
                    "unitText" => $this->_get_structured_data_unit(),
                ),
            ),
        );

        return json_encode($structured_data);
    }

    private function _get_points(): array
    {
 
        $resp = array();
        foreach ($this->fields as $key => $value) {
            $matches = array();
            if (preg_match('/^特長\[(.*)\]$/', $key, $matches) && $value == 1) {
                if (in_array($matches[1], $this->point_list)) {
                    $resp[] = sprintf('%s', $matches[1]);
                }
            }
        }
        return $resp;
    }

    private function _get_specials(): array
    {
        $resp = array();
        foreach ($this->fields as $key => $value) {
            $matches = array();
            if (preg_match('/^特長\[(.*)\]$/', $key, $matches) && $value == 1) {
                $resp[] = sprintf('%s', $matches[1]);
            }
        }
        return $resp;
    }

    private function _get_structured_data_title(): string
    {
        return $this->fields['職種2'] ?? $this->fields['職種1'];
    }

    private function _get_structured_data_employee_type(): string
    {
        if (str_contains($this->fields['雇用形態'], '正社員')) {
            return 'FULL_TIME';
        } else if (str_contains($this->fields['雇用形態'], '契約社員')) {
            return 'CONTRACTOR';
        } else if (str_contains($this->fields['雇用形態'], '派遣社員')) {
            return 'TEMPORARY';
        } else {
            return 'OTHER';
        }
    }

    private function _get_structured_data_unit(): string
    {
        if ($this->fields['給与形態'] === '月給制') {
            return 'MONTH';
        } else if ($this->fields['給与形態'] === '時給制') {
            return 'HOUR';
        } else {
            return 'MONTH';
        }
    }

    /**
     * job structure data の description の内容を返します
     * 
     * @return string
     */
    private function _get_structured_data_description(): string
    {
        $description = <<<EOD
            <p>-----------------------------<br>仕事内容<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>職種<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>応募資格<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>募集背景<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>雇用形態<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>期間<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>勤務地<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>交通アクセス<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>通勤方法<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>勤務時間<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>給与<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>休日休暇<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>寮<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>受動喫煙対策<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>待遇・福利厚生・交通費<br>-----------------------------</p><p>%s</p>
            <p>-----------------------------<br>参考通勤エリア<br>-----------------------------</p><p>%s</p>
            EOD;

        return sprintf(
            $description,
            $this->_h("仕事内容"),
            $this->_h("職種"),
            $this->_h("応募資格"),
            $this->_h("募集背景"),
            $this->_h("雇用形態"),
            $this->_h("期間"),
            $this->_h("勤務地"),
            $this->_h("交通アクセス"),
            $this->_h("通勤方法"),
            $this->_h("勤務時間"),
            $this->_h("給与"),
            $this->_h("休日休暇"),
            $this->_h("寮"),
            $this->_h("受動喫煙対策"),
            $this->_h("待遇・福利厚生・交通費"),
            $this->_h("参考通勤エリア"),
        );
    }
}
