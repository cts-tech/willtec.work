<?php
global $post;

$_post = get_post($post->ID);
$slug = $_post->post_name;
$filename = $post->post_name;

while ($_post->post_parent !== 0) {
    $parent_post = get_post($_post->post_parent);

//    // 日本のモノづくりの子ページテンプレート設定（親ページと同じテンプレートを使用する）
//    if ($parent_post->post_name === 'craftsmanship') {
//        $slug = $parent_post->post_name;
//        $filename = $parent_post->post_name;
//    } else {
        if (empty($slug)) {
            $slug = $parent_post->post_name;
        }else {
            $slug = $parent_post->post_name . '/' . $slug;
        }
//    }
    $_post = $parent_post;
}

$template = 'templates/' . $slug . '/page-' . $filename . '.php';

if (file_exists(get_template_directory() . '/' . $template)) {
    include locate_template($template);
} else {
    include locate_template('templates/_default/page.php');
}