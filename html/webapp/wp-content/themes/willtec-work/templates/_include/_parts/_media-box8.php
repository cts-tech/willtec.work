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
<a href="<?php echo $url; ?>" class="un_sideMediaCard">
    <div class="un_sideMediaCard_cont">
        <p class="un_sideMediaCard_ttl"><?php echo $job->_h('お仕事紹介'); ?></p>
        <table class="un_sideMediaCard_table">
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