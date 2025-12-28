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

// Advanced Custom Fields: お知らせ投稿用カスタムフィールド
if (function_exists('acf_add_local_field_group')) {
    acf_add_local_field_group(array(
        'key' => 'group_news_fields',
        'title' => 'お知らせ設定',
        'fields' => array(
            array(
                'key' => 'field_pickup_order',
                'label' => 'ピックアップ順位',
                'name' => 'pickup_order',
                'type' => 'select',
                'instructions' => 'トップページのピックアップに表示する場合は順位を選択してください',
                'required' => 0,
                'choices' => array(
                    '' => 'なし',
                    '1' => '1番目',
                    '2' => '2番目',
                    '3' => '3番目',
                ),
                'default_value' => '',
                'allow_null' => 1,
                'return_format' => 'value',
            ),
            array(
                'key' => 'field_attachment_file',
                'label' => '添付ファイル',
                'name' => 'attachment_file',
                'type' => 'file',
                'instructions' => 'PDFなどのファイルを添付する場合はアップロードしてください',
                'required' => 0,
                'return_format' => 'array',
                'library' => 'all',
                'mime_types' => 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'post',
                ),
                array(
                    'param' => 'post_category',
                    'operator' => '==',
                    'value' => 'category:news',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
    ));
}
