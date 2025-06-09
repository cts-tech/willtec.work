<?php
$fn = array(
    '最終更新日' => function (): string {
        $dt = get_option('willtec_work_job_last_updated');
        return date('Y/m/d', $dt ?? time());
    }
);
?>
<header class="l-header">
    <div class="l-header__sp-head">
        <p><img src="/assets/img/common/logo_by.svg" alt="by WILLTEC お仕事情報サイト"></p>
        <span class="c-update -non-line"><?php echo $fn['最終更新日'](); ?> 更新</span>
    </div>
    <div class="l-header__content">
        <div class="l-header__heading">
            <a href="/" class="l-header__heading-logo">
                <span><img src="/assets/img/common/logo_tagline.svg" alt="あなたの未来をプラスに"></span>
                <span><img src="/assets/img/common/logo.svg" alt="WILL+（ウイルタス）"></span>
            </a>
            <span class="l-header__heading-text"><img src="/assets/img/common/logo_by.svg"
                                                      alt="by WILLTEC お仕事情報サイト"></span>
        </div>
        <nav class="l-header__navigation">
            <ul class="l-global-navigation">
                <li class="l-global-navigation__has-sub-nav">
                    <button type="button" class="l-global-navigation__link -search js-sub-nav-btn" aria-controls="sub-navigation" aria-expanded="true" aria-label="開く">
                        <span class="c-update"><?php echo $fn['最終更新日'](); ?> 更新</span><span
                                class="text">お仕事を探す</span>
                    </button>
                    <ul class="l-global-navigation__sub js-sub-nav" id="sub-navigation" aria-hidden="true">
                        <li><a href="/jobs/search/">条件を指定してお仕事を探す</a></li>
                        <li><a href="/jobs/development/">機械・電気電子エンジニア</a></li>
                        <li><a href="/jobs/manufacturing/">製造</a></li>
                        <li><a href="/jobs/software/">ITエンジニア</a></li>
                        <li><a href="/jobs/equipment/">軽作業、物流、設備管理</a></li>
                        <li><a href="/jobs/office/">バックオフィス</a></li>
                    </ul>
                </li>
                <li class="l-global-navigation__has-sp-search"><a href="/jobs/search/"
                                                                  class="l-global-navigation__link -sp-search">お仕事を探す</a>
                </li>
                <li><a href="/feature/" class="l-global-navigation__link -feature">お仕事特集</a></li>
                <li><a href="/about/" class="l-global-navigation__link -about">サイトについて</a></li>
                <li><a href="/media/" class="l-global-navigation__link -media">コラム</a></li>
                <li><a href="/jobs/keeplist/" class="l-global-navigation__link -keep">気になる求人</a></li>
                <li><a href="/contact/" class="l-global-navigation__link -contact">お問い合わせ</a></li>
            </ul>
        </nav>
    </div>

    <nav class="l-header__site-navigation">
        <div class="l-site-navigation">
            <div class="l-site-navigation__column">
                <ul class="l-site-navigation__list">
                    <li>
                        <a href="/" class="l-site-navigation__head-link">トップ</a>
                    </li>
                </ul>
                <ul class="l-site-navigation__list">
                    <li>
                        <p class="l-site-navigation__head-link -no-link -work">お仕事を探す</p>
                        <ul class="l-site-navigation__list -sub">
                            <li>
                                <a href="/jobs/search/" class="l-site-navigation__sub-link -work">お仕事検索</a>
                            </li>
                            <li>
                                <a href="/jobs/referral/" class="l-site-navigation__sub-link -work">エントリー</a>
                            </li>
                            <li>
                                <a href="/jobs/keeplist/" class="l-site-navigation__sub-link -work">気になる求人</a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <ul class="l-site-navigation__list">
                    <li>
                        <p class="l-site-navigation__head-link -no-link">職種から探す</p>
                        <ul class="l-site-navigation__list -sub">
                            <li>
                                <a href="/jobs/development/" class="l-site-navigation__sub-link">機械・電気電子<br class="c-only -sp">エンジニア</a>
                            </li>
                            <li>
                                <a href="/jobs/manufacturing/" class="l-site-navigation__sub-link">製造</a>
                            </li>
                            <li>
                                <a href="/jobs/software/" class="l-site-navigation__sub-link">ITエンジニア</a>
                            </li>
                            <li>
                                <a href="/jobs/equipment/" class="l-site-navigation__sub-link">軽作業、物流、<br class="c-only -sp">設備管理</a>
                            </li>
                            <li>
                                <a href="/jobs/office/" class="l-site-navigation__sub-link">バックオフィス</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
            <div class="l-site-navigation__column">
                <ul class="l-site-navigation__list">
                    <li>
                        <a href="/feature/" class="l-site-navigation__head-link">お仕事特集</a>
                    </li>
                </ul>
                <ul class="l-site-navigation__list">
                    <li>
                        <a href="/article/" class="l-site-navigation__head-link -sp-hide">お役立ちコンテンツ</a>
                        <button type="button" class="l-site-navigation__head-link -acc-btn -sp-show js-header-ac-btn" aria-controls="nav-1" aria-expanded="true" aria-label="開く">お役立ちコンテンツ</button>
                        <div class="l-site-navigation__sp-ac-panel" id="nav-1" aria-hidden="false">
                            <ul class="l-site-navigation__list -sub">
                                <li>
                                    <a href="/article/" class="l-site-navigation__sub-link -pc-hide">お役立ちコンテンツ トップ</a>
                                </li>
                                <li>
                                    <a href="/media/" class="l-site-navigation__sub-link">ウイルテックコラム</a>
                                </li>
                                <li>
                                    <a href="/article/craftsmanship/" class="l-site-navigation__sub-link">日本のモノづくり</a>
                                </li>
                                <li>
                                    <a href="/article/glossary/" class="l-site-navigation__sub-link">工場用語辞典</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
                <ul class="l-site-navigation__list">
                    <li>
                        <p class="l-site-navigation__head-link -no-link -sp-hide">その他</p>
                        <button type="button" class="l-site-navigation__head-link -acc-btn -sp-show js-header-ac-btn" aria-controls="nav-2" aria-expanded="true" aria-label="開く">その他</button>
                        <div class="l-site-navigation__sp-ac-panel" id="nav-2" aria-hidden="false">
                            <ul class="l-site-navigation__list -sub">
                                <li>
                                    <a href="/news/" class="l-site-navigation__sub-link">お知らせ</a>
                                </li>
                                <li>
                                    <a href="/sitemap/" class="l-site-navigation__sub-link">サイトマップ</a>
                                </li>
                                <li>
                                    <a href="/contact/" class="l-site-navigation__sub-link">お問い合わせ</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="l-site-navigation__column">
                <ul class="l-site-navigation__list">
                    <li>
                        <a href="/about/" class="l-site-navigation__head-link -sp-hide">サイトについて</a>
                        <button type="button" class="l-site-navigation__head-link -acc-btn -sp-show js-header-ac-btn" aria-controls="nav-3" aria-expanded="true" aria-label="開く">サイトについて</button>
                        <div class="l-site-navigation__sp-ac-panel" id="nav-3" aria-hidden="false">
                            <ul class="l-site-navigation__list -sub">
                                <li>
                                    <a href="/about/" class="l-site-navigation__sub-link -pc-hide">サイトについて トップ</a>
                                </li>
                                <li>
                                    <a href="/about/merit/" class="l-site-navigation__sub-link">ウイルテックで働くメリット</a>
                                </li>
                                <li>
                                    <a href="/about/benefit/" class="l-site-navigation__sub-link">福利厚生</a>
                                </li>
                                <li>
                                    <a href="/about/housing/" class="l-site-navigation__sub-link">社宅・寮</a>
                                </li>
                                <li>
                                    <a href="/about/safety/" class="l-site-navigation__sub-link">安全第一</a>
                                </li>
                                <li>
                                    <a href="/about/employee/" class="l-site-navigation__sub-link">請負と派遣の違い</a>
                                </li>
                                <li>
                                    <a href="/about/company/" class="l-site-navigation__sub-link">会社概要</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
                <ul class="l-site-navigation__list">
                    <li>
                        <a href="/guide/" class="l-site-navigation__head-link -sp-hide">はじめての方へ</a>
                        <button type="button" class="l-site-navigation__head-link -acc-btn -sp-show js-header-ac-btn" aria-controls="nav-4" aria-expanded="true" aria-label="開く">はじめての方へ</button>
                        <div class="l-site-navigation__sp-ac-panel" id="nav-4" aria-hidden="false">
                            <ul class="l-site-navigation__list -sub">
                                <li>
                                    <a href="/guide/" class="l-site-navigation__sub-link -pc-hide">はじめての方へ トップ</a>
                                </li>
                                <li>
                                    <a href="/guide/flow/" class="l-site-navigation__sub-link">応募の流れ</a>
                                </li>
                                <li>
                                    <a href="/guide/faq/" class="l-site-navigation__sub-link">よくあるご質問</a>
                                </li>
                                <li>
                                    <a href="/guide/web-interview/" class="l-site-navigation__sub-link">Web面接について</a>
                                </li>
                                <li>
                                    <a href="/guide/interview/"
                                       class="l-site-navigation__sub-link">常設面接会場のご案内</a>
                                </li>
                                <li>
                                    <a href="/guide/terms/" class="l-site-navigation__sub-link">ご利用規約</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

    </nav>
    <div class="l-header__menu-btn">
        <button class="l-menu-btn" type="button" aria-label="メニューを開く">
            <span class="line"></span><span class="line"></span><span class="line"></span>
            <span class="label">メニュー</span>
        </button>
    </div>
</header>
<div class="c-overlay -sub-nav"></div>