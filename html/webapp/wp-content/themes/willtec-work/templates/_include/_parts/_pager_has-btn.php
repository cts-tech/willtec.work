<?php
$count = $args['count'] ?? 0;
?>
<div class="p-pager-block -has-btn">
    <div class="p-pager-block__result">
        <p class="c-result-number"><span><span><?php echo sprintf("%d", $count); ?></span>件</span><span
                    class="c-result-number__small-text">最大20件まで登録出来ます。</span></p>
    </div>
    <div class="p-pager-block__btn">
        <a href="" class="c-white-btn -remove js-clear-keep-list-btn">気になる求人をすべて解除する</a>
    </div>
</div>