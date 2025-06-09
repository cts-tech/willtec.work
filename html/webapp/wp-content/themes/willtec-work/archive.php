<?php
// お仕事の探し方特集
if (is_post_type_archive('cpt_feature')) {
    include locate_template('templates/feature/archive-feature.php');
}
// ご利用ガイド-常設面接会場のご案内
else if (is_post_type_archive('cpt_interview')) {
    include locate_template('templates/guide/interview/archive-interview.php');
}
// ご利用ガイド-よくあるご質問
else if (is_post_type_archive('cpt_faq')) {
    include locate_template('templates/guide/faq/archive-faq.php');
}
// お役立ちコンテンツ-工場用語辞典
else if (is_post_type_archive('cpt_glossary')) {
    include locate_template('templates/article/glossary/archive-glossary.php');
}
// ウイルテックコラム
else if (is_post_type_archive('cpt_media')) {
    include locate_template('templates/media/archive-media.php');
}
// お知らせ
else if (is_post_type_archive('cpt_news')) {
    include locate_template('templates/news/archive-news.php');
}
// デフォルトテンプレート
else {
    include locate_template('templates/_default/archive.php');
}
