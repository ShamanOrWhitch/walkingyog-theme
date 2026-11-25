<?php
/*
 * Творческая лаборатория — /creative-lab/ и её четыре зоны.
 * Всё, что про лабораторию, настраивается здесь: разделы, ссылки, ролики.
 *
 *   page-creative-lab.php   — карта лаборатории (4 зоны на одной картинке)
 *   page-lab-section.php    — страница раздела (Gameplay, Танцы, Музыка)
 *   js/wyPortal.js          — магический переход: ролик поверх, потом страница
 */
defined('ABSPATH') || exit;

function wy_lab_uri($path) {
    return get_stylesheet_directory_uri() . '/' . ltrim($path, '/');
}

/* Ролик перехода и, по желанию, «оживляющий» ролик для каждой зоны.
 * clip — короткий mp4 без звука (до ~480 px, до ~500 КБ), играет при наведении
 * на зону. Пустая строка — зона оживает только светом и движением. */
function wy_lab_info() {
    return [
        'title'  => 'Творческая лаборатория',
        'image'  => wy_lab_uri('images/lab.webp'),
        'portal' => wy_lab_uri('media/portal-640.mp4'),
        'zones'  => [
            'gameplay' => [
                'title' => 'Gameplay',
                'text'  => 'Мои игры и моды: BCM4SA, два радио для Fallout 4, Project Zomboid',
                'url'   => home_url('/creative-lab/gameplay/'),
                'clip'  => '',
                'pos'   => 'tl',
            ],
            'tales' => [
                'title' => 'Сказки',
                'text'  => 'Сказки Джа — плеер и истории',
                'url'   => home_url('/jahtales/'),
                'clip'  => '',
                'pos'   => 'tr',
            ],
            'dance' => [
                'title' => 'Танцы',
                'text'  => 'Танцы, практики движения, видео',
                'url'   => home_url('/creative-lab/dance/'),
                'clip'  => '',
                'pos'   => 'bl',
            ],
            'music' => [
                'title' => 'Музыка',
                'text'  => 'ShamanOrWitch на всех площадках',
                'url'   => home_url('/creative-lab/music/'),
                'clip'  => '',
                'pos'   => 'br',
            ],
        ],
    ];
}

/* Содержимое разделов. Текст из редактора страницы (если есть) идёт над карточками. */
function wy_lab_sections() {
    return [
        'gameplay' => [
            'kicker' => 'Gameplay',
            'lead'   => 'Игры, которые я делаю, и моды, которые я выпускаю.',
            'cards'  => [
                ['title' => 'BCM4SA', 'text' => 'Best Crew Missions 4 Star Atlas — космический симулятор и мини-игры.', 'url' => home_url('/bcm4sa/')],
                ['title' => 'Fallout 4 — Радио Jah Bless', 'text' => 'Радио с живым ведущим: Roots Reggae, Dub, притчи. Full Edition, 19+ часов эфира.', 'url' => home_url('/creative-lab/gameplay/fallout-4-jah-bless/')],
                ['title' => 'Fallout 4 — ShamanICall / Зов шамана', 'text' => 'Второе радио: шаманские эхо, притчи и звуки вокруг. #Zen #Koan #Meditation.', 'url' => home_url('/creative-lab/gameplay/fallout-4-shamanicall/')],
                ['title' => 'Project Zomboid', 'text' => 'Мои моды для Project Zomboid.', 'url' => ''],
            ],
        ],
        'dance' => [
            'kicker' => 'Танцы',
            'lead'   => 'Танец как практика: видео, занятия и встречи. Страница наполняется.',
            'cards'  => [
                ['title' => 'Йога Бункер', 'text' => 'Практика в Новобеличах, по средам в 19:30.', 'url' => home_url('/yoga/')],
                ['title' => 'YouTube WalkingYog', 'text' => 'Видео с практик и танцев.', 'url' => 'https://www.youtube.com/@WalkingYog'],
            ],
        ],
        'music' => [
            'kicker' => 'Музыка',
            'lead'   => 'ShamanOrWitch — слушай там, где тебе удобно.',
            'cards'  => [
                ['title' => '🎧 Spotify', 'url' => 'https://open.spotify.com/artist/3AhCSHtdfK8fmTBqGXAts1'],
                ['title' => '🌊 SoundCloud', 'url' => 'https://soundcloud.com/jah-shaman/sets'],
                ['title' => '🎶 Deezer', 'url' => 'https://www.deezer.com/en/profile/6655306301'],
                ['title' => '🎵 Anghami', 'url' => 'https://open.anghami.com/rEj690dgfXb'],
                ['title' => '🍎 Apple Music', 'url' => 'https://music.apple.com/il/artist/shamanorwitch/1838926179'],
                ['title' => '🔴 YouTube Music', 'url' => 'https://music.youtube.com/playlist?list=PLdZQQfOk25DkP-m5sFXU-U6u_S3zIyI0w'],
            ],
        ],
    ];
}

/* Страницы разделов создаются один раз, когда админ откроет wp-admin.
 * Удалённую потом страницу заново не создаём. */
add_action('admin_init', function () {
    if (get_option('wy_lab_pages_v2') || !current_user_can('publish_pages')) {
        return;
    }
    $lab = get_page_by_path('creative-lab');
    if (!$lab) {
        return; // сначала нужна сама лаборатория
    }
    $make = function ($slug, $title, $parent, $template) {
        $path = $parent ? get_page_uri($parent) . '/' . $slug : $slug;
        if (get_page_by_path($path)) {
            return get_page_by_path($path)->ID;
        }
        $id = wp_insert_post([
            'post_type'   => 'page',
            'post_status' => 'publish',
            'post_title'  => $title,
            'post_name'   => $slug,
            'post_parent' => $parent,
        ]);
        if ($id && !is_wp_error($id)) {
            update_post_meta($id, '_wp_page_template', $template);
        }
        return $id;
    };
    $gameplay = $make('gameplay', 'Gameplay', $lab->ID, 'page-lab-section.php');
    $make('dance', 'Танцы', $lab->ID, 'page-lab-section.php');
    $make('music', 'Музыка', $lab->ID, 'page-lab-section.php');
    if ($gameplay && !is_wp_error($gameplay)) {
        $make('fallout-4-jah-bless', 'Fallout 4 — Радио Jah Bless', $gameplay, 'page-mod.php');
        $make('fallout-4-shamanicall', 'Fallout 4 — ShamanICall / Зов шамана', $gameplay, 'page-mod.php');
    }
    update_option('wy_lab_pages_v2', 1, false);
});

/* Магический переход на всём сайте: ссылки в лабораторию и её разделы
 * открываются через ролик портала. */
add_action('wp_enqueue_scripts', function () {
    $file = get_stylesheet_directory() . '/js/wyPortal.js';
    if (!file_exists($file)) {
        return;
    }
    wp_enqueue_script('wy-portal', wy_lab_uri('js/wyPortal.js'), [], filemtime($file), true);
    $lab = wy_lab_info();
    wp_localize_script('wy-portal', 'WY_PORTAL', [
        'routes' => [
            // путь ссылки (начало) => ролик перехода
            // вход в саму лабораторию: ролик целиком, в его конце — меню лаборатории
            ['match' => '/creative-lab/', 'exact' => true, 'full' => true, 'video' => $lab['portal']],
            // разделы лаборатории: короткий кусок портала
            ['match' => '/creative-lab', 'video' => $lab['portal']],
        ],
        'preloader' => 'https://walkingyog.com/wp-content/uploads/2025/12/downloader.gif',
    ]);
}, 20);

/* Пункт «Creative Lab» в анимированном меню с деревом веток (плагин 0.6.0+):
 * наведение раскрывает 4 зоны, наведение на зону — её страницы.
 * Если в админке плагина уже есть пункт со ссылкой на /creative-lab — дерево
 * прикрепляется к нему, второй пункт не добавляется. */
function wy_lab_tree() {
    $lab      = wy_lab_info();
    $sections = wy_lab_sections();
    $tree     = [];
    foreach ($lab['zones'] as $key => $z) {
        $node = ['title' => $z['title'], 'url' => $z['url'], 'children' => []];
        foreach ($sections[$key]['cards'] ?? [] as $c) {
            $ext = !empty($c['url']) && strpos($c['url'], home_url()) !== 0;
            $node['children'][] = [
                'title'   => $c['title'],
                'url'     => $c['url'] ?? '',
                'new_tab' => $ext ? 1 : 0,
            ];
        }
        if (!$node['children']) {
            unset($node['children']);
        }
        $tree[] = $node;
    }
    return $tree;
}

add_filter('wya_menu_items', function ($items) {
    $lab  = wy_lab_info();
    $tree = wy_lab_tree();
    foreach ((array) $items as $i => $item) {
        if (!empty($item['url']) && stripos($item['url'], '/creative-lab') !== false) {
            if (empty($items[$i]['children'])) {
                $items[$i]['children'] = $tree;
            }
            return $items;
        }
    }
    $items[] = [
        'title'       => 'Creative Lab',
        'url'         => home_url('/creative-lab/'),
        'description' => 'игры · танцы · музыка · сказки',
        'icon'        => '',
        'preview'     => $lab['image'],
        'external'    => 0,
        'new_tab'     => 0,
        'enabled'     => 1,
        'ring'        => 0,
        'order'       => 998,
        'children'    => $tree,
    ];
    return $items;
}, 20);
