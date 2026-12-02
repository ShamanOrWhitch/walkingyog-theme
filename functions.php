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


/* Yoga class: страница /yoga/, блок на главной, пункт меню, schema.org — inc/yoga.php */
if (file_exists(get_stylesheet_directory() . '/inc/yoga.php')) {
    require_once get_stylesheet_directory() . '/inc/yoga.php';
}

/* Творческая лаборатория и магические переходы порталом — inc/lab.php */
if (file_exists(get_stylesheet_directory() . '/inc/lab.php')) {
    require_once get_stylesheet_directory() . '/inc/lab.php';
}

/* Главное меню: только Yoga class, BCM4SA, Creative Lab, Jah Tales — inc/menu.php */
if (file_exists(get_stylesheet_directory() . '/inc/menu.php')) {
    require_once get_stylesheet_directory() . '/inc/menu.php';
}

/* Танці (Rasta Dance): /dance/, пункт меню, schema.org — inc/dance.php */
if (file_exists(get_stylesheet_directory() . '/inc/dance.php')) {
    require_once get_stylesheet_directory() . '/inc/dance.php';
}
/* Листалка йога ‹ › танці — только на этих страницах */
add_action('wp_enqueue_scripts', function () {
    $f = get_stylesheet_directory() . '/js/wyPager.js';
    if (file_exists($f) && (is_page('yoga') || is_page('dance'))) {
        wp_enqueue_script('wy-pager', get_stylesheet_directory_uri() . '/js/wyPager.js', [], filemtime($f), true);
    }
});

/* Кнопка «На главную» на всех страницах, кроме самой главной. */
add_action('wp_footer', function () {
    if (is_front_page() || is_home()) {
        return;
    }
    echo '<a class="wy-home-btn" href="' . esc_url(home_url('/')) . '" aria-label="На головну WalkingYog" title="На головну">'
       . '<span aria-hidden="true">⌂</span></a>';
});

/* Classes: /classes/ и пункт меню с ветками Yoga / Dance — inc/classes.php */
if (file_exists(get_stylesheet_directory() . '/inc/classes.php')) {
    require_once get_stylesheet_directory() . '/inc/classes.php';
}
