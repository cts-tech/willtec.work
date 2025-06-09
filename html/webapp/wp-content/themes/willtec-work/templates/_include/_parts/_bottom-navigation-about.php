<?php
$category = $args['category'] ?? ''
?>
<nav class="p-bottom-navigation-wrap">
    <div class="p-bottom-navigation">
        <div class="p-bottom-navigation__heading">
            <span>ウイルタスについて</span>
            <a href="/about/">一覧</a>
        </div>
        <ul class="p-bottom-navigation__list">
            <li>
                <a href="/about/merit/" class="p-bottom-navigation__list-btn <?php echo $category === 'merit' ? '-current' : '' ?>">ウイルテックで働くメリット</a>
            </li>
            <li>
                <a href="/about/benefit/" class="p-bottom-navigation__list-btn <?php echo $category === 'benefit' ? '-current' : '' ?>">福利厚生</a>
            </li>
            <li>
                <a href="/about/housing/" class="p-bottom-navigation__list-btn <?php echo $category === 'housing' ? '-current' : '' ?>">社宅・寮</a>
            </li>
            <li>
                <a href="/about/safety/" class="p-bottom-navigation__list-btn <?php echo $category === 'safety' ? '-current' : '' ?>">安全第一</a>
            </li>
            <li>
                <a href="/about/employee/" class="p-bottom-navigation__list-btn <?php echo $category === 'employee' ? '-current' : '' ?>">請負と派遣の違い</a>
            </li>
            <li>
                <a href="/about/company/" class="p-bottom-navigation__list-btn <?php echo $category === 'company' ? '-current' : '' ?>">会社概要</a>
            </li>
        </ul>
    </div>
</nav>