<?php
/*
 * Classes — общая страница занятий /classes/ (йога и танцы) и пункт меню
 * «Classes» с ветками Yoga class и Dance class.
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

/* Пункт «Classes» с ветками Yoga / Dance. */
add_filter('wya_menu_items', function ($items) {
    // пункт есть всегда: пока страницы /classes/ нет, он ведёт на первое занятие
    $page = get_page_by_path('classes');
    $list = wy_classes_list();
    $url  = ($page && $page->post_status === 'publish') ? get_permalink($page) : (reset($list)['url'] ?? home_url('/yoga/'));
    $children = [];
    foreach ($list as $c) {
        $children[] = ['title' => $c['title'], 'url' => $c['url'], 'description' => $c['when']];
    }
    $items[] = [
        'title' => 'Classes', 'url' => $url, 'description' => 'йога · танці',
        'icon' => '', 'preview' => '', 'external' => 0, 'new_tab' => 0, 'enabled' => 1,
        'ring' => 0, 'order' => 990, 'children' => $children,
    ];
    return $items;
});
