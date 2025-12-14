<?php
// テーマのセットアップ
function koza_theme_setup()
{
    // タイトルタグのサポートを追加（WordPress 4.4以降の推奨方法）
    add_theme_support('title-tag');

    // HTML5マークアップのサポート
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'koza_theme_setup');

function remove_editor_from_theater_post_type()
{
    // カスタム投稿タイプ「劇場情報」のスラッグが 'theater' である場合にエディタを非表示にする
    remove_post_type_support('theater', 'editor');
}
add_action('init', 'remove_editor_from_theater_post_type');
