<?php

// function outline_setting(){
//   add_menu_page('概要設定', '概要設定', 'manage_options', 'outline', 'outline_setting_page', 'dashicons-cover-image', 100);
// }
// add_action('admin_menu', 'outline_setting');

// function outline_setting_page(){
//   include 'outline.php';
// }
// function outline_register(){
//   register_setting('outline_group', 'outline_name');
//   register_setting('outline_group', 'outline_address');
//   register_setting('outline_group', 'outline_address_num');
//   register_setting('outline_group', 'outline_tel');
//   register_setting('outline_group', 'outline_fax');
//   register_setting('outline_group', 'outline_email');
//   register_setting('outline_group', 'outline_hours');
//   register_setting('outline_group', 'outline_holiday');
//   register_setting('outline_group', 'outline_tw');
//   register_setting('outline_group', 'outline_fb');
//   register_setting('outline_group', 'outline_ig');
//   register_setting('outline_group', 'outline_line');
//   register_setting('outline_group', 'outline_onlineshop');
// }
// add_action('admin_init', 'outline_register');

function remove_menus() {
    // remove_submenu_page('index.php', 'index.php');
    remove_submenu_page('index.php', 'update-core.php');
    remove_menu_page('edit.php');
    remove_menu_page('edit-comments.php');
    remove_submenu_page('edit.php', 'edit.php');
    remove_submenu_page('edit.php', 'post-new.php');
    remove_submenu_page('edit.php', 'edit-tags.php?taxonomy=category');
    remove_submenu_page('edit.php', 'edit-tags.php?taxonomy=post_tag');
    // remove_menu_page('upload.php');
    remove_submenu_page('upload.php', 'upload.php');
    remove_submenu_page('upload.php', 'media-new.php');
    // remove_submenu_page('themes.php', 'themes.php');
    remove_submenu_page('themes.php', 'customize.php?return=' . rawurlencode($_SERVER['REQUEST_URI']));
    remove_submenu_page('themes.php', 'nav-menus.php');
    remove_submenu_page('themes.php', 'theme-editor.php');
    remove_submenu_page('plugins.php', 'plugins.php');
    remove_submenu_page('plugins.php', 'plugin-install.php');
    remove_submenu_page('plugins.php', 'plugin-editor.php');
    // remove_submenu_page('users.php', 'users.php');
    // remove_submenu_page('users.php', 'user-new.php');
    // remove_submenu_page('users.php', 'profile.php');
    remove_submenu_page('tools.php', 'tools.php');
    remove_submenu_page('tools.php', 'export.php');
    remove_submenu_page('tools.php', 'site-health.php');
    remove_submenu_page('tools.php', 'export-personal-data.php');
    remove_submenu_page('tools.php', 'erase-personal-data.php');
    remove_submenu_page('options-general.php', 'options-writing.php');
    remove_submenu_page('options-general.php', 'options-discussion.php');
    remove_submenu_page('options-general.php', 'options-privacy.php');
    remove_menu_page('site-editor.php');

}
add_action('admin_menu', 'remove_menus', 999);


add_action('wp_dashboard_setup', function () {
    $tmp = [
        'wp_welcome_panel',
        'dashboard_right_now',
        'dashboard_activity',
        'dashboard_recent_comments',
        'dashboard_incoming_links',
        'dashboard_plugins',
        'dashboard_quick_press',
        'dashboard_recent_drafts',
        'dashboard_primary',
        'dashboard_secondary',
        'dashboard_site_health',
    ];
    foreach ($tmp as $v) {
        if ($v == 'wp_welcome_panel') {
            remove_action('welcome_panel', 'wp_welcome_panel');
        } else {
            global $wp_meta_boxes;
            unset($wp_meta_boxes['dashboard']['normal']['core'][$v]);
            unset($wp_meta_boxes['dashboard']['side']['core'][$v]);
        }
    }
});
function my_custom_dashboard_widgets() {
    global $wp_meta_boxes;
    wp_add_dashboard_widget('custom_editlink_widget', 'ご相談窓口', 'editlink_text');
}
function editlink_text() {
    include 'address.php';
}
add_action('wp_dashboard_setup', 'my_custom_dashboard_widgets');

// ##### セキュリティ対策：ここから

// 不要なメタタグ等を削除
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'feed_links_extra', 3);

// js/cssの読み込み時にWPのバージョンをパラメータに付加しない
function remove_src_wp_ver($dep) {
    $dep->default_version = '';
}
add_action('wp_default_scripts', 'remove_src_wp_ver');
add_action('wp_default_styles', 'remove_src_wp_ver');

// feed内のWPのバージョンを削除
foreach (array('rss2_head', 'commentsrss2_head', 'rss_head', 'rdf_header', 'atom_head', 'comments_atom_head', 'opml_head', 'app_head') as $action) {
    remove_action($action, 'the_generator');
}

// コメント用のフィードを停止
function comment_feed_remove() {
    if (is_comment_feed()) {
        remove_action('do_feed_rdf', 'do_feed_rdf');
        remove_action('do_feed_rss', 'do_feed_rss');
        remove_action('do_feed_rss2', 'do_feed_rss2');
        remove_action('do_feed_atom', 'do_feed_atom');
    }
}
add_action('parse_query', 'comment_feed_remove');

function dequeue_plugins_style() {
    wp_dequeue_style('wp-block-library');
}
add_action('wp_enqueue_scripts', 'dequeue_plugins_style', 9999);

function register_javascript() {
    wp_deregister_script('wp-embed');
    wp_deregister_script('comment-reply');
}
add_action('wp_enqueue_scripts', 'register_javascript');

add_action( 'wp_enqueue_scripts', 'remove_my_global_styles' );
function remove_my_global_styles() {
	wp_dequeue_style( 'global-styles' );
}

// ##### セキュリティ対策：ここまで