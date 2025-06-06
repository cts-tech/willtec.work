#! /bin/bash

SITE_URL='http://localhost:8058' #サイトURL
SITE_TITLE='ウイルタス' #サイトタイトル
ADMIN_USER='' #WP管理者ユーザー名
ADMIN_PASSWORD='' #WP管理者パスワード
ADMIN_EMAIL='tech@cho-tensha.jp' #WP管理者 メールアドレス
THEME_SLUG='ys-framework' #WPテーマslug
THEME_NAME='屋根修理フレームワーク' #テーマ名（日本語可）
THEME_AUTHOR='cho-tensha' #製作者

# インストールしておきたいプラグインをこの配列に入れておく
PLUGINS=("all-in-one-wp-migration")
 
# WordPressのインストール
#=======================
wp core install \
--url="${SITE_URL}" \
--title="${SITE_TITLE}" \
--admin_user="${ADMIN_USER}" \
--admin_password="${ADMIN_PASSWORD}" \
--admin_email="${ADMIN_EMAIL}" \
--allow-root

#WordPressアップデート
wp core update --allow-root
wp plugin update --all --allow-root
wp core language update --allow-root

# `siteurl` を `/cms` に変更
wp option update siteurl "${SITE_URL}/webapp" --allow-root

# 一旦パーマリンク構造をデフォルトの「投稿名」に設定
wp rewrite structure '/%postname%/' --allow-root

# パーマリンクを更新
wp rewrite flush --allow-root

# 一般設定
# =======================
# キャッチフレーズを空にする
wp option update blogdescription '' --allow-root
# 日本語
wp language core install --allow-root --activate ja
# タイムゾーンと日時表記
wp option update --allow-root timezone_string 'Asia/Tokyo'
wp option update --allow-root date_format 'Y年n月j日'
wp option update --allow-root time_format 'H:i'

# メディア 年月ベースのチェックを外す
wp option update uploads_use_yearmonth_folders 0 --allow-root

# 外観 未使用テーマの削除
# =======================
wp theme delete --allow-root twentytwentyone
wp theme delete --allow-root twentytwentythree
wp theme delete --allow-root twentytwentytwo

# ページ削除
wp post delete $(wp post list --post_type='page' --format=ids --allow-root)  --force --allow-root
wp post delete $(wp post list --post_type='post' --format=ids --allow-root)  --force --allow-root

# プラグインの削除、インストール、日本語化
# =======================
wp plugin delete --allow-root hello.php
wp plugin delete --allow-root akismet

for plugin in ${PLUGINS[@]}
do
  wp plugin install $plugin --activate --allow-root
  wp language plugin install $plugin ja --allow-root
done
