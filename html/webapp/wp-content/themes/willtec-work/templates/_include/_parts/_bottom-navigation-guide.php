<?php
$navBottom = $args['navBottom'] ?? '';
$category = $args['category'] ?? ''
?>
<?php if ($navBottom === 'true') : ?>
<nav class="p-bottom-navigation-wrap -sp-side-bottoms">
    <?php else : ?>
    <nav class="p-bottom-navigation-wrap">
        <?php endif; ?>
        <div class="p-bottom-navigation">
            <div class="p-bottom-navigation__heading">
                <span>はじめての方へ</span>
                <a href="/guide/">一覧</a>
            </div>
            <ul class="p-bottom-navigation__list">
                <li>
                    <a href="/guide/flow/"
                       class="p-bottom-navigation__list-btn <?php echo $category === 'flow' ? '-current' : '' ?>">応募の流れ</a>
                </li>
                <li>
                    <a href="/guide/faq/"
                       class="p-bottom-navigation__list-btn <?php echo $category === 'faq' ? '-current' : '';?>">よくあるご質問</a>
                </li>
                <li>
                    <a href="/guide/web-interview/"
                       class="p-bottom-navigation__list-btn <?php echo $category === 'web-interview' ? '-current' : ''; ?>">Web面接について</a>
                </li>
                <li>
                    <a href="/guide/interview/"
                       class="p-bottom-navigation__list-btn <?php echo $category === 'interview' ? '-current' : ''; ?>">常設面接会場のご案内</a>
                </li>
                <li>
                    <a href="/guide/terms/"
                       class="p-bottom-navigation__list-btn <?php echo $category === 'terms' ? '-current' : '';?>">ご利用規約</a>
                </li>
            </ul>
        </div>
    </nav>