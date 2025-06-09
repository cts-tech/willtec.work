<?php
$page_no = $args['page_no'] ?? 1;
$per_page = $args['per_page'] ?? 10;
$count = $args['count'] ?? 0;

$page_max = $count == 0 ? 1 : ceil($count / $per_page);
$from = $page_no && $per_page ? ($page_no - 1) * $per_page + 1 : 0;
$to = $page_no && $per_page ? min($page_no * $per_page, $count) : 0;

$page_url = urldecode((((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')) ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
$url = parse_url($page_url);
$query = array();
if (!empty($url['query'])) {
    parse_str($url['query'], $query);
}
if (isset($query['page_no'])) {
    unset($query['page_no']);
}
?>
<div class="p-pager-block">
    <div class="p-pager-block__result">
        <p class="c-result-number"><span><span><?php echo $count; ?></span>件</span>
            <span class="c-result-number__small-text"><?php echo $from; ?>〜<?php echo $to; ?>件を表示中</span></p>
    </div>
    <div class="p-pager-block__pager">
        <div class="c-pager">
            <?php if ($page_no <= 1): ?>
                <span class="c-pager__btn -first -disabled"><span class="u-text-hidden">一番先頭へ</span></span>
                <span class="c-pager__btn -prev -disabled"><span class="u-text-hidden">前へ</span></span>
            <?php else: ?>
                <a href="<?php
                $path = $url['path'];
                $data = http_build_query($query);
                if (!empty($data)) {
                    $path .= '?' . $data;
                }
                echo $path;
                ?>"
                   class="c-pager__btn -first"><span class="u-text-hidden">一番先頭へ</span></a>
                <a href="<?php
                $path = $url['path'];
                $query['page_no'] = $page_no - 1;
                echo $path . '?' . http_build_query($query);
                ?>"
                   class="c-pager__btn -prev"><span class="u-text-hidden">前へ</span></a>
            <?php endif; ?>
            <div class="c-pager__number">
                <strong><?php echo sprintf("%d", $page_no); ?></strong>
                <span>/</span>
                <span><?php echo sprintf("%d", $page_max); ?></span>
            </div>
            <?php if ($page_no >= $page_max): ?>
                <span class="c-pager__btn -next -disabled"><span class="u-text-hidden">次へ</span></span>
                <span class="c-pager__btn -last -disabled"><span class="u-text-hidden">一番最後へ</span></span>
            <?php else: ?>
                <a href="<?php
                $path = $url['path'];
                $query['page_no'] = $page_no + 1;
                echo $path . '?' . http_build_query($query);
                ?>"
                   class="c-pager__btn -next"><span class="u-text-hidden">次へ</span></a>
                <a href="<?php
                $path = $url['path'];
                $query['page_no'] = $page_max;
                echo $path . '?' . http_build_query($query);
                ?>"
                   class="c-pager__btn -last"><span class="u-text-hidden">一番最後へ</span></a>
            <?php endif; ?>
        </div>
    </div>
</div>

