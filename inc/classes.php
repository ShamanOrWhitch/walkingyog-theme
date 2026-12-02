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
        $list['yoga'] = ['title' => 'Yoga class', 'name' => 'Йога Бункер', 'when' => $y['when'], 'url' => $y['url'], 'poster' => $y['poster'], 'ratio' => '864/1536'];
    }
    if (function_exists('wy_dance_info')) {
        $d = wy_dance_info();
        $list['dance'] = ['title' => 'Dance class', 'name' => 'Rasta Dance', 'when' => $d['when'], 'url' => $d['url'], 'poster' => $d['poster'], 'ratio' => '1/1'];
    }
    return $list;
}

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
