<?php
/*
 * Главное меню с головой — только эти пункты и в этом порядке.
 * Остальные (опытные) пункты из админки плагина не показываются.
 * Ключ — начало пути ссылки; title/description задают подпись.
 * Добавить пункт в меню = добавить строку сюда.
 */
defined('ABSPATH') || exit;

function wy_menu_lineup() {
    return [
        '/yoga'         => ['title' => 'Yoga class',   'description' => 'Ср 19:30 · Новобеличи'],
        '/bcm4sa'       => ['title' => 'BCM4SA',       'description' => 'игра'],
        '/creative-lab' => ['title' => 'Creative Lab', 'description' => 'игры · танцы · музыка · сказки'],
        '/jahtales'     => ['title' => 'Jah Tales',    'description' => 'Сказки Джа'],
    ];
}

add_filter('wya_menu_items', function ($items) {
    $out = [];
    $order = 0;
    foreach (wy_menu_lineup() as $path => $label) {
        foreach ((array) $items as $item) {
            $p = rtrim((string) wp_parse_url($item['url'] ?? '', PHP_URL_PATH), '/');
            if ($p !== rtrim($path, '/')) {
                continue;
            }
            $item['title']       = $label['title'];
            $item['description'] = $label['description'];
            $item['order']       = $order++;
            $item['ring']        = 0;
            $out[] = $item;
            break;
        }
    }
    return $out ?: $items;
}, 100);   // после пунктов йоги и лаборатории
