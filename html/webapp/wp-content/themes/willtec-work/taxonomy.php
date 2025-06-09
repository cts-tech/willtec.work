<?php
// 工場用語辞典-カテゴリ
if (is_tax('tax_glossary_category')) {
    include locate_template('templates/article/glossary/taxonomy-glossary_category.php');
}
// 工場用語辞典-タグ
else if (is_tax('tax_glossary_tag')) {
    include locate_template('templates/article/glossary/taxonomy-glossary_tag.php');
}
// 工場用語辞典-50音別
else if (is_tax('tax_glossary_column')) {
    include locate_template('templates/article/glossary/taxonomy-glossary_column.php');
}
// ウイルテックコラム-カテゴリ
else if (is_tax('tax_media_category')) {
    include locate_template('templates/media/taxonomy-media_category.php');
}
// お知らせ-カテゴリ
else if (is_tax('tax_news_category')) {
    include locate_template('templates/news/taxonomy-news_category.php');
}
// デフォルトテンプレート
else {
    include locate_template('templates/_default/taxonomy.php');
}