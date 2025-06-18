<?php
require_once locate_template('models/model.willtec-work.job.php');

$job = new Job($args['post'] ?? null);
$back_url = $args['back_url'] ?? null;
$url = $job->url();
if (!empty($back_url)) {
    $url .= '?backurl=' . urlencode($back_url);
}

$keep_list = array();
if (isset($_COOKIE['keep_list'])) {
    $keep_list = json_decode(base64_decode($_COOKIE['keep_list']));
}
$in_keep_list = in_array($job->job_no(), $keep_list);
?>
<div class="c-media-box">
    <a class="c-media-box__card-link" href="<?php echo $url; ?>">
        <div class="c-media-box__image">
            <img src="<?php echo $job->_h('写真1'); ?>" alt="">
        </div>
        <div class="c-media-box__content -sp-pd">
            <p class="c-media-box__content-text3"><?php echo $job->_h('お仕事紹介'); ?></p>
            <table class="c-media-box__content-table">
                <tr>
                    <th>勤務地</th>
                    <td><?php echo $job->_h('勤務地'); ?></td>
                </tr>
                <tr>
                    <th>給与</th>
                    <td><?php echo $job->_h('給与'); ?></td>
                </tr>
            </table>
        </div>
    </a>
</div>