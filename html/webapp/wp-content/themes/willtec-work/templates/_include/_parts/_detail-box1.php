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
<section class="p-detail-box">
    <div class="c-detail-head">
        <span class="c-detail-head__no">お仕事No.<?php echo $job->_h('お仕事No'); ?></span>
        <span class="c-detail-head__date">更新日　<?php echo $job->_h('更新日'); ?></span>
    </div>
    <div>
    <h2 class="c-heading-text-title c-only -sp"><?php echo $job->_h('タイトル'); ?></h2>
</div>
    <h2 class="c-heading-text-block">
        <?php echo $job->_h('お仕事紹介'); ?>
    </h2>

    <?php if (!empty($job->_h('キャンペーン'))): ?>
        <!-- キャンペーンが空の場合は表示しない -->
        <section class="c-campaign-tag-box">
            <h3 class="c-campaign-tag-box__heading">キャンペーン</h3>
            <div class="c-campaign-tag-box__text">
                <p><?php echo $job->_h('キャンペーン'); ?></p>
            </div>
        </section>
    <?php endif; ?>

    <ul class="c-columns -two-4">
        <li>
            <div class="c-image-box">
                <img src="<?php echo $job->_h('写真1'); ?>" alt="">
            </div>
        </li>
        <li>
            <table class="c-data-table">
                <tr>
                    <th>勤務地</th>
                    <td><?php echo $job->_h('勤務地'); ?></td>
                </tr>
                <tr>
                    <th>給与</th>
                    <td>
                        <?php echo $job->_h('給与'); ?>
                    </td>
                </tr>
                <tr>
                    <th>職種</th>
                    <td><?php echo $job->_h('職種'); ?></td>
                </tr>
                <tr class="c-only -pct">
                    <th>勤務時間</th>
                    <td>
                        <?php echo $job->_h('勤務時間'); ?>
                    </td>
                </tr>
                <tr class="c-only -pct">
                    <th>休日休暇</th>
                    <td>
                        <?php echo $job->_h('休日休暇'); ?>
                    </td>
                </tr>
            </table>
        </li>
        <li>
            <div class="c-point-gray-box">
                <div class="c-point-gray-box__content">
                    <p><?php echo $job->_h('Point'); ?></p>
                </div>
            </div>
        </li>
    
    </ul>




    <div class="c-btn-wrap -triple-btns">
        <a href="<?php echo $url; ?>" class="c-basic-btn -arrow-r">お仕事詳細を見る</a>
        <a href="<?php echo $job->apply_url(); ?>" class="c-green-btn -arrow-r">応募する</a>
        <button type="button"
                id="<?php echo $job->job_no(); ?>"
                class="c-white-btn -icon-star js-star-btn <?php echo $in_keep_list ? 'is-active' : ''; ?>"
        ><?php echo $in_keep_list ? '気になる解除' : '気になる'; ?></button>
    </div>
</section>