<?php
/*
 * Classes — общая страница занятий /classes/ (йога и танцы). В меню её нет:
 * йога и танцы там отдельными пунктами.
 */
defined('ABSPATH') || exit;

function wy_classes_list() {
    $list = [];
    if (function_exists('wy_yoga_info')) {
        $y = wy_yoga_info();
        $list['yoga'] = ['title' => 'Yoga class', 'name' => 'Йога Бункер', 'when' => $y['when_uk'], 'signup' => $y['instagram'], 'url' => $y['url'], 'poster' => $y['poster'], 'ratio' => '864/1536'];
    }
    if (function_exists('wy_dance_info')) {
        $d = wy_dance_info();
        $list['dance'] = ['title' => 'Dance class', 'name' => 'Rasta Dance', 'when' => $d['when'], 'signup' => $d['signup'], 'url' => $d['url'], 'poster' => $d['poster'], 'ratio' => '1/1'];
    }
    return $list;
}

/* Когда идут занятия: для js/wyNext.js. $only — 'yoga', 'dance' или '' (все). */
function wy_class_slots($only = '', $lang = 'ru') {
    $num   = ['Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6, 'Sunday' => 7];
    $slots = [];
    if ($only !== 'dance' && function_exists('wy_yoga_info')) {
        $y = wy_yoga_info();
        $slots[] = ['name' => 'Йога', 'days' => [$num[$y['day']]], 'time' => $y['time']];
    }
    if ($only !== 'yoga' && function_exists('wy_dance_info')) {
        $d    = wy_dance_info();
        $days = [];
        foreach ($d['days'] as $day) {
            $days[] = $num[$day];
        }
        $slots[] = ['name' => $lang === 'uk' ? 'Танці' : 'Танцы', 'days' => $days, 'time' => $d['time']];
    }
    return $slots;
}

/* «Сегодня в 18:00»: метку заполняет js/wyNext.js, без скрипта она скрыта.
 * $text — что показать без скрипта; тогда метка видна сразу и с названием занятия. */
function wy_next_tag($only = '', $lang = 'ru', $text = '') {
    printf(
        '<span class="wy-next" data-wy-next="%s" data-lang="%s"%s>%s</span>',
        esc_attr(wp_json_encode(wy_class_slots($only, $lang), JSON_UNESCAPED_UNICODE)),
        esc_attr($lang),
        $text === '' ? ' hidden' : ' data-name',
        esc_html($text)
    );
}

add_action('wp_enqueue_scripts', function () {
    $f = get_stylesheet_directory() . '/js/wyNext.js';
    if (file_exists($f) && (is_front_page() || is_home() || is_page(['classes', 'yoga', 'dance']))) {
        wp_enqueue_script('wy-next', get_stylesheet_directory_uri() . '/js/wyNext.js', [], filemtime($f), true);
    }
});

add_action('admin_init', function () {
    if (get_option('wy_classes_page_created') || !current_user_can('publish_pages')) {
        return;
    }
    if (!get_page_by_path('classes')) {
        wp_insert_post([
            'post_type' => 'page', 'post_status' => 'publish',
            'post_title' => 'Заняття в ЙогаБункері', 'post_name' => 'classes', 'post_content' => '',
        ]);
    }
    update_option('wy_classes_page_created', 1, false);
});

/* В меню с головой Classes не выводится: йога и танцы — отдельные пункты. */
