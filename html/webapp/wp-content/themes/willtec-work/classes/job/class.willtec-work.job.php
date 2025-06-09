<?php

class Willtec_Work_Job
{
    public function __construct()
    {
        add_action('after_setup_theme', array($this, '_initialize'));
    }

    public function _initialize(): void
    {
        add_action('init', array($this, '_add_custom_post_status'));
        add_action('admin_menu', array($this, '_add_custom_fields'));
        add_filter('manage_edit-cpt_job_columns', array($this, '_add_columns'));
        add_action('manage_cpt_job_posts_custom_column', array($this, '_add_columns_content'), 10, 2);

        add_filter('manage_edit-cpt_job_sortable_columns', array($this, '_sortable_columns'));
        add_filter('request', array($this, '_columns_sort_param'));

        add_action('save_post', array($this, '_job_expire_event'));
        add_action('job_expire_event', array($this, '_job_update_post'));
    }

    public function _add_custom_post_status(): void {
        register_post_status(
            'hidden',
            array(
                'label' => _x('非表示', 'post'),
                'public' => true,
                'show_in_admin_all_list' => true,
                'show_in_admin_status_list' => true,
                'label_count' => _n_noop( '非表示 <span class="count">(%s)</span>', '非表示 <span class="count">(%s)</span>' ),
            ),
        );
    }

    public function _add_custom_fields(): void
    {
        add_meta_box(
            '_job_number',
            '仕事No',
            '',
        );
        add_meta_box(
            '_area',
            '地域',
            '',
        );
        add_meta_box(
            '_occupation',
            '職種',
            ''
        );
        add_meta_box(
            '_employment_status',
            '雇用形態',
            '',
        );
        add_meta_box(
            '_start_date',
            '開始日(UnixTime)',
            '',
        );
        add_meta_box(
            '_end_date',
            '終了日(UnixTime)',
            '',
        );
        add_meta_box(
            '_update_date',
            '更新日(UnixTime)',
            '',
        );
    }

    public function _add_columns($columns): array
    {
        $new_columns['cb'] = $columns['cb'];
        $new_columns['id'] = 'No.';
        $new_columns['job_number'] = 'お仕事No';
        $new_columns['title'] = $columns['title'];
        $new_columns['area'] = '地域';
        $new_columns['occupation'] = '職種';
//        $new_columns['employment_status'] = '雇用形態';
//        $new_columns['work_site'] = '勤務現場';
        $new_columns['end_date'] = '掲載終了日';
        $new_columns['recommended'] = 'おすすめ';

        return $new_columns;
    }

    public function _add_columns_content($column_name, $post_id): void
    {
        $value = '';

        switch ($column_name) {
            case 'id':
                $value = $post_id;
                break;
            case 'job_number':
                $value = get_post_meta($post_id, '_job_number', true);
                break;
            case 'area':
                $value = get_post_meta($post_id, '_area', true);
                break;
            case 'occupation':
                $value = get_post_meta($post_id, '_occupation', true);
                break;
            case 'employment_status':
                $value = get_post_meta($post_id, '_employment_status', true);
                break;
            case 'work_site':
                $value = '勤務現場';
                break;
            case 'end_date':
                $timestamp = get_post_meta($post_id, '_end_date', true);
                $value = date('Y-m-d', $timestamp);
                break;
            case 'recommended':
                $recommended = false;
                $terms = get_the_terms($post_id, 'tax_job_recommend');
                if (is_array($terms)) {
                    foreach ($terms as $term) {
                        if ($term->slug === 'recommended') {
                            $recommended = true;
                            break;
                        }
                    }
                }
                $value = $recommended ? '◯' : '';
                break;
            default:
                break;
        }

        echo $value;
    }

    public function _sortable_columns($sortable_column)
    {
        $sortable_column['id'] = 'ID';
        $sortable_column['job_number'] = 'job_number';
        $sortable_column['area'] = 'area';
        $sortable_column['occupation'] = 'occupation';
        $sortable_column['end_date'] = 'end_date';
        return $sortable_column;
    }

    public function _columns_sort_param($vars)
    {
        if (isset($vars['orderby'])) {
            switch ($vars['orderby']) {
                case 'job_number':
                    $vars = array_merge(
                        $vars,
                        array('meta_key' => '_job_number', 'orderby' => 'meta_value')
                    );
                    break;
                case 'area':
                    $vars = array_merge(
                        $vars,
                        array('meta_key' => '_area', 'orderby' => 'meta_value')
                    );
                    break;
                case 'occupation':
                    $vars = array_merge(
                        $vars,
                        array('meta_key' => '_occupation', 'orderby' => 'meta_value')
                    );
                    break;
                case 'end_date':
                    $vars = array_merge(
                        $vars,
                        array('meta_key' => '_end_date', 'orderby' => 'meta_value')
                    );
                    break;
            }
        }
        return $vars;
    }

    // 掲載期限切れの求人は非公開とする
    function _job_expire_event($pid): void
    {
        $post = get_post($pid);
        if (!$post || $post->post_type !== 'cpt_job') {
            return;
        }

        $data = unserialize($post->post_content);
        $end_date = strtotime($data['終了日']);
        if ($end_date) {
            if (date_i18n('U') < $end_date) {
                wp_schedule_single_event($end_date, 'job_expire_event', array($pid));
            }
        }
    }

    function _job_update_post($pid): void
    {
        wp_update_post(array(
            'ID' => $pid,
            'post_status' => 'private',
        ));
    }
}

new Willtec_Work_Job();