<!DOCTYPE html>
<html lang="ja">
<head>
    <?php
    get_template_part(
        'templates/_include/_head',
        null,
        array(
            'description' => 'descriptionを入れます',
            'keywords' => 'keywordを入れます',
            'title' => 'アーカイブページデフォルトテンプレート',
        ),
    );
    ?>
</head>
<body>
<?php get_template_part('templates/_include/_header'); ?>

<main>
    <h1>TODO: アーカイブページデフォルトテンプレート</h1>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
