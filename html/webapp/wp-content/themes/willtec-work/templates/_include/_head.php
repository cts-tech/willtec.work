<?php
$description = $args['description'] ?? '';
$keywords = $args['keywords'] ?? '';
$title = $args['title'] ?? '';
?>
<meta charset="UTF-8">
<?php if(!empty($description)): ?>
<meta name="description" content="<?php echo $description; ?>">
<?php endif; ?>
<?php if(!empty($keywords)): ?>
<meta name="keywords" content="<?php echo $keywords; ?>">
<?php endif; ?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="format-detection" content="telephone=no">
<title><?php echo $title; ?></title>
<link rel="icon" href="/assets/img/common/favicon.ico">
<link rel="icon" href="/assets/img/common/icon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/img/common/apple-touch-icon.png">
<link rel="manifest" href="/assets/img/common/manifest.webmanifest">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&family=Roboto:wght@400;700&display=swap"
      rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/yakuhanjp@3.4.1/dist/css/yakuhanjp.min.css">
<link rel="stylesheet" href="/assets/css/styles.css" media="all">

<script src="/assets/js/library.js"></script>
<script src="/assets/js/scripts.js"></script>

<?php wp_head(); ?>

