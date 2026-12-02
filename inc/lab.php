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
                'text'  => 'BCM4SA и моды для Fallout 4 и Project Zomboid',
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
                'url'   => home_url('/dance/'),   // страница занятий Rasta Dance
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
            // section — у карточки есть своя страница-раздел с модами (ветка в меню)
            'cards'  => [
                ['title' => 'BCM4SA', 'text' => 'Best Crew Missions 4 Star Atlas — космический симулятор и мини-игры.', 'url' => home_url('/bcm4sa/')],
                ['title' => 'Fallout 4', 'text' => 'Два радио и патч сохранений.', 'url' => home_url('/creative-lab/gameplay/fallout-4/'), 'section' => 'fallout-4'],
                ['title' => 'Project Zomboid', 'text' => 'Музыка Jah People в мире зомби.', 'url' => home_url('/creative-lab/gameplay/project-zomboid/'), 'section' => 'project-zomboid'],
            ],
        ],
        // разделы игр: родитель — Gameplay, картинка — угол Gameplay
        'fallout-4' => [
            'kicker' => 'Gameplay · Fallout 4',
            'lead'   => 'Мои моды для Fallout 4: два радио и патч, который чинит вылеты из-за имён сохранений.',
            'zone'   => 'gameplay',
            'parent' => ['Gameplay', home_url('/creative-lab/gameplay/')],
            'cards'  => [
                ['title' => 'Радио Jah Bless', 'text' => 'Живой ведущий, Roots Reggae, Dub, притчи. Full Edition, 19+ часов.', 'url' => home_url('/creative-lab/gameplay/fallout-4/jah-bless/')],
                ['title' => 'ShamanICall / Зов шамана', 'text' => 'Второе радио: шаманские эхо, притчи и звуки вокруг.', 'url' => home_url('/creative-lab/gameplay/fallout-4/shamanicall/')],
                ['title' => 'SaveNameFix', 'text' => 'Патч F4SE: короткие имена сохранений, без вылетов. В тесте.', 'url' => home_url('/creative-lab/gameplay/fallout-4/savenamefix/')],
            ],
        ],
        'project-zomboid' => [
            'kicker' => 'Gameplay · Project Zomboid',
            'lead'   => 'Мои моды для Project Zomboid.',
            'zone'   => 'gameplay',
            'parent' => ['Gameplay', home_url('/creative-lab/gameplay/')],
            'cards'  => [
                ['title' => 'Jah People True Music v2', 'text' => 'Сказки, притчи, Dub, Ambient, Reggae, мантры — на радио и кассетах.', 'url' => home_url('/creative-lab/gameplay/project-zomboid/jah-people-true-music/')],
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
    if (get_option('wy_lab_pages_v3') || !current_user_can('publish_pages')) {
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
    $make('music', 'Музыка', $lab->ID, 'page-lab-section.php');
    if ($gameplay && !is_wp_error($gameplay)) {
        $fo4 = $make('fallout-4', 'Fallout 4', $gameplay, 'page-lab-section.php');
        $pz  = $make('project-zomboid', 'Project Zomboid', $gameplay, 'page-lab-section.php');
        if ($fo4 && !is_wp_error($fo4)) {
            // страницы модов из прошлой раскладки (прямо в Gameplay) переносим в Fallout 4
            foreach (['fallout-4-jah-bless' => 'jah-bless', 'fallout-4-shamanicall' => 'shamanicall'] as $old => $new) {
                $p = get_page_by_path(get_page_uri($gameplay) . '/' . $old);
                if ($p && !get_page_by_path(get_page_uri($fo4) . '/' . $new)) {
                    wp_update_post(['ID' => $p->ID, 'post_parent' => $fo4, 'post_name' => $new]);
                }
            }
            $make('jah-bless', 'Радио Jah Bless', $fo4, 'page-mod.php');
            $make('shamanicall', 'ShamanICall / Зов шамана', $fo4, 'page-mod.php');
            $make('savenamefix', 'SaveNameFix — вылеты из-за имён сохранений', $fo4, 'page-mod.php');
        }
        if ($pz && !is_wp_error($pz)) {
            $make('jah-people-true-music', 'Jah People True Music v2', $pz, 'page-mod.php');
        }
    }
    update_option('wy_lab_pages_v3', 1, false);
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
function wy_lab_tree_node($c, $sections) {
    $ext  = !empty($c['url']) && strpos($c['url'], home_url()) !== 0;
    $node = ['title' => $c['title'], 'url' => $c['url'] ?? '', 'new_tab' => $ext ? 1 : 0];
    if (!empty($c['section']) && !empty($sections[$c['section']]['cards'])) {
        foreach ($sections[$c['section']]['cards'] as $k) {
            $node['children'][] = wy_lab_tree_node($k, $sections);
        }
    }
    return $node;
}

function wy_lab_tree() {
    $lab      = wy_lab_info();
    $sections = wy_lab_sections();
    $tree     = [];
    foreach ($lab['zones'] as $key => $z) {
        $node = ['title' => $z['title'], 'url' => $z['url'], 'children' => []];
        // ветки как в лаборатории: Gameplay → игры → моды, Музыка → площадки;
        // Танцы — сразу страница Rasta Dance (/dance/), без веток
        if ($key !== 'dance') {
            foreach ($sections[$key]['cards'] ?? [] as $c) {
                $node['children'][] = wy_lab_tree_node($c, $sections);
            }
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
        // точный адрес /creative-lab, а не любой похожий (опытные пункты вида /creative-lab-old)
        if (rtrim((string) wp_parse_url($item['url'] ?? '', PHP_URL_PATH), '/') === '/creative-lab') {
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
