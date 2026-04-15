<?php
include 'admin/settings.php';
function twpp_setup_theme() {
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'twpp_setup_theme');

function theme_enqueue_styles() {
    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/css/app.css',
        [],
        '1.0'
    );
}
add_action('wp_enqueue_scripts', 'theme_enqueue_styles');

function theme_enqueue_scripts() {
    wp_enqueue_script(
        'main-js',
        get_template_directory_uri() . '/js/main.js',
        [],
        '1.0',
        true 
    );
}
add_action('wp_enqueue_scripts', 'theme_enqueue_scripts');

function custom_pagination() {
    global $wp_query;
    $paged = max(1, get_query_var('paged'));
    $max   = $wp_query->max_num_pages;
    if ($max <= 1) return;
    echo '<nav class="nav-pagination" aria-label="ページネーション">';
    echo '<ol class="nav-pagination__inner">';
    // 最初のページ
    if ($paged > 1) {
        echo '<li class="nav-pagination__item">';
        echo '<a href="' . esc_url(get_pagenum_link(1)) . '" class="nav-pagination__btn-first" aria-label="最初のページへ">≪</a>';
        echo '</li>';
    }
    // 前のページ
    if ($paged > 1) {
        echo '<li class="nav-pagination__item">';
        echo '<a href="' . esc_url(get_pagenum_link($paged - 1)) . '" class="nav-pagination__btn-prev" rel="prev" aria-label="前のページへ">＜</a>';
        echo '</li>';
    }
    // 表示範囲
    $range = 2;
    $start = max(1, $paged - $range);
    $end   = min($max, $paged + $range);
    // 調整
    if ($paged <= $range) {
        $end = min($max, 5);
    } elseif ($paged + $range > $max) {
        $start = max(1, $max - 4);
    }
    // 先頭ページ + ドット
    if ($start > 1) {
        echo '<li class="nav-pagination__item">';
        echo '<a href="' . esc_url(get_pagenum_link(1)) . '" class="nav-pagination__btn" aria-label="1ページ目へ">1</a>';
        echo '</li>';

        if ($start > 2) {
            echo '<li class="nav-pagination__item">';
            echo '<span class="nav-pagination__btn-dot" aria-hidden="true">…</span>';
            echo '</li>';
        }
    }
    // ページ番号
    for ($i = $start; $i <= $end; $i++) {
        echo '<li class="nav-pagination__item">';

        if ($i == $paged) {
            echo '<span class="nav-pagination__btn-current" aria-current="page">' . $i . '</span>';
        } else {
            echo '<a href="' . esc_url(get_pagenum_link($i)) . '" class="nav-pagination__btn" aria-label="' . $i . 'ページ目へ">' . $i . '</a>';
        }
        echo '</li>';
    }
    // 末尾ドット + 最後ページ
    if ($end < $max) {
        if ($end < $max - 1) {
            echo '<li class="nav-pagination__item">';
            echo '<span class="nav-pagination__btn-dot" aria-hidden="true">…</span>';
            echo '</li>';
        }
        echo '<li class="nav-pagination__item">';
        echo '<a href="' . esc_url(get_pagenum_link($max)) . '" class="nav-pagination__btn" aria-label="' . $max . 'ページ目へ">' . $max . '</a>';
        echo '</li>';
    }
    // 次のページ
    if ($paged < $max) {
        echo '<li class="nav-pagination__item">';
        echo '<a href="' . esc_url(get_pagenum_link($paged + 1)) . '" class="nav-pagination__btn-next" rel="next" aria-label="次のページへ">＞</a>';
        echo '</li>';
    }
    // 最後のページ
    if ($paged < $max) {
        echo '<li class="nav-pagination__item">';
        echo '<a href="' . esc_url(get_pagenum_link($max)) . '" class="nav-pagination__btn-last" aria-label="最後のページへ">≫</a>';
        echo '</li>';
    }
    echo '</ol>';
    echo '</nav>';
}

SCF::add_options_page(
    '自己点検管理',    // ページタイトル
    '自己点検管理',    // メニュータイトル
    'manage_options',         // 権限（管理者）
    'studyabroad-setting',  // メニュースラッグ（任意の英数字）
    'dashicons-format-image', // アイコン（dashicons名）
    40                        // メニューの表示位置（例：20は設定メニューの少し下）
);
SCF::add_options_page(
    '課程修了者管理',    // ページタイトル
    '課程修了者管理',    // メニュータイトル
    'manage_options',         // 権限（管理者）
    'proficiency-setting',  // メニュースラッグ（任意の英数字）
    'dashicons-format-image', // アイコン（dashicons名）
    41                        // メニューの表示位置（例：20は設定メニューの少し下）
);

add_action('wp_dashboard_setup', 'custom_memo_dashboard_widget');

function custom_memo_dashboard_widget() {
    wp_add_dashboard_widget(
        'custom_memo_widget',
        '休暇期間',
        'custom_memo_widget_display'
    );
}
function custom_memo_widget_display() {
    if ( isset($_POST['custom_memo_nonce']) && wp_verify_nonce($_POST['custom_memo_nonce'], 'save_custom_memo')) {
        update_option('custom_dashboard_memo', wp_kses_post($_POST['custom_dashboard_memo']));
        echo '<p style="color:green;">保存しました。</p>';
    }
        $memo = get_option('custom_dashboard_memo', '');
    ?>
        <form method="post">
            <?php wp_nonce_field('save_custom_memo', 'custom_memo_nonce'); ?>

            <textarea
                name="custom_dashboard_memo"
                style="width:100%;aspect-ratio: 3 / 1;"
            ><?php echo esc_textarea($memo); ?></textarea>

            <p>
                <input type="submit" class="button button-primary" value="保存">
            </p>
        </form>
    <?php
}