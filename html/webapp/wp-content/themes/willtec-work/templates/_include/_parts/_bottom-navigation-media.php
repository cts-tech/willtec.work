<?php
$navBottom = $args['navBottom'] ?? '';
$category = $args['category'] ?? '';
?>
<?php if ($navBottom === 'true') : ?>
<nav class="p-bottom-navigation-wrap -sp-side-bottoms">
    <?php else: ?>
    <nav class="p-bottom-navigation-wrap">
        <?php endif; ?>
        <div class="p-bottom-navigation">
            <div class="p-bottom-navigation__heading">
                <span>お役立ちコンテンツ</span>
                <a href="/article/">一覧</a>
            </div>
            <ul class="p-bottom-navigation__list">
                <li>
                    <a href="/media/"
                       class="p-bottom-navigation__list-btn <?php echo $category === 'media' ? '-current' : ''; ?>">ウイルテックコラム</a>
                </li>
                <li>
                    <a href="/article/craftsmanship/"
                       class="p-bottom-navigation__list-btn <?php echo $category === 'craftsmanship' ? '-current' : ''; ?>">日本のモノづくり</a>
                </li>
                <li>
                    <a href="/article/glossary/"
                       class="p-bottom-navigation__list-btn <?php echo $category === 'glossary' ? '-current' : ''; ?>">工場用語辞典</a>
                </li>
            </ul>
        </div>
    </nav>