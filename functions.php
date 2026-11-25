<?php
// Safety
if (!defined('ABSPATH')) exit;

// Custom styles
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style(
    'custom-core',
    get_stylesheet_directory_uri() . '/core.css',
    [],
    time()
  );
});

add_action('wp_enqueue_scripts', function () {

    // основной стиль темы (если есть)
    wp_enqueue_style(
        'theme-style',
        get_stylesheet_uri(),
        [],
        filemtime(get_stylesheet_directory() . '/style.css')
    );

    // core.css — НАШ БАЗОВЫЙ СЛОЙ
    wp_enqueue_style(
        'core-style',
        get_stylesheet_directory_uri() . '/css/core.css',
        ['theme-style'], // зависит от style.css
        filemtime(get_stylesheet_directory() . '/css/core.css')
    );

    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();

    $sheet = $dir . '/css/sheet.css';
    if (file_exists($sheet)) {
        wp_enqueue_style(
            'wy-sheet',
            $uri . '/css/sheet.css',
            ['core-style'],
            filemtime($sheet)
        );
    }

    $levels_css = $dir . '/css/wy-levels.css';
    if (file_exists($levels_css)) {
        wp_enqueue_style(
            'wy-levels',
            $uri . '/css/wy-levels.css',
            ['core-style'],
            filemtime($levels_css)
        );
    }

    $levels_js = $dir . '/js/wyLevels.js';
    if (file_exists($levels_js)) {
        wp_enqueue_script(
            'wy-levels',
            $uri . '/js/wyLevels.js',
            [],
            filemtime($levels_js),
            true
        );
    }

});
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style(
    'namaste-local',
    get_stylesheet_directory_uri() . '/fonts/namaste.css',
    [],
    '1.0'
  );
});

add_shortcode('wy_cell', function ($atts, $content = null) {
    $atts = shortcode_atts(array(
        'lane' => '',
        'title' => '',
    ), $atts, 'wy_cell');
    $lane = $atts['lane'] !== '' ? ' data-lane="' . esc_attr($atts['lane']) . '"' : '';
    $title = $atts['title'] !== '' ? '<h2 class="wy-cell__title">' . esc_html($atts['title']) . '</h2>' : '';
    return '<section class="wy-cell" data-stick' . $lane . '>' . $title . '<div class="wy-cell__body">' . do_shortcode($content) . '</div></section>';
});

add_shortcode('wy_levels', function ($atts, $content = null) {
    return '<div class="wy-levels" data-wy-levels tabindex="0">' . do_shortcode($content) . '</div>';
});

/*
 * Yoga class (page-yoga.php).
 * 1) The /yoga/ page is created once, the first time an admin opens wp-admin.
 *    If it was deleted later, it is not recreated.
 * 2) The animated menu plugin (0.5.0+, filter wya_menu_items) gets a
 *    "Yoga class" item, unless the admin already added one with /yoga in its URL.
 */
add_action('admin_init', function () {
    if (get_option('wy_yoga_page_created') || !current_user_can('publish_pages')) {
        return;
    }
    if (!get_page_by_path('yoga')) {
        wp_insert_post([
            'post_type'   => 'page',
            'post_status' => 'publish',
            'post_title'  => 'Yoga',
            'post_name'   => 'yoga',
            'post_content'=> '',
        ]);
    }
    update_option('wy_yoga_page_created', 1, false);
});

add_filter('wya_menu_items', function ($items) {
    $page = get_page_by_path('yoga');
    if (!$page || $page->post_status !== 'publish') {
        return $items;
    }
    foreach ((array) $items as $item) {
        if (!empty($item['url']) && stripos($item['url'], '/yoga') !== false) {
            return $items;
        }
    }
    $items[] = [
        'title'       => 'Yoga class',
        'url'         => get_permalink($page),
        'description' => 'Ср 19:30 · Новобеличи',
        'icon'        => '',
        'preview'     => get_stylesheet_directory_uri() . '/images/yoga-bunker.webp',
        'external'    => 0,
        'new_tab'     => 0,
        'enabled'     => 1,
        'ring'        => 0,
        'order'       => 999,
    ];
    return $items;
});
