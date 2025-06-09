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
            'title' => '固定ページデフォルトテンプレート',
        ),
    );
    ?>
</head>
<body>
<?php get_template_part('templates/_include/_header'); ?>

<main>
    <?php if (have_posts()): while (have_posts()): the_post();?>
        <?php the_content(); ?>
    <?php endwhile; endif; ?>
</main>

<?php get_template_part('templates/_include/_footer'); ?>
</body>
</html>
