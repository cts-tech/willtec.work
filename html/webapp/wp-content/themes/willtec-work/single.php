<?php
// お仕事詳細ページ
if (is_singular('cpt_job')) {
    include locate_template('templates/jobs/jobs/single-jobs.php');
}
// お仕事の探し方特集ページ
else if (is_singular('cpt_feature')) {
    include locate_template('templates/feature/single-feature.php');
}
// 常設面接会場
else if (is_singular('cpt_interview')) {
    include locate_template('templates/guide/interview/single-interview.php');
}
// よくあるご質問
else if (is_singular('cpt_faq')) {
    include locate_template('templates/guide/faq/single-faq.php');
}
// 工場用語辞典
else if (is_singular('cpt_glossary')) {
    include locate_template('templates/article/glossary/single-glossary.php');
}
// ウイルテックコラム
else if (is_singular('cpt_media')) {
    include locate_template('templates/media/single-media.php');
}
// お知らせ
else if (is_singular('cpt_news')) {
    include locate_template('templates/news/single-news.php');
}
// デフォルトテンプレート
else {
    include locate_template('templates/_default/single.php');
}
