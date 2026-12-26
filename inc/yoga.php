<?php
/*
 * Yoga class — «Йога Бункер в Новобеличах».
 * Одно место для времени, адреса и ссылок: страница /yoga/ (page-yoga.php),
 * блок на главной (index.php), пункт анимированного меню и разметка для
 * поисковиков (schema.org + описание для Rank Math).
 */
defined('ABSPATH') || exit;

function wy_yoga_asset($file) {
    return file_exists(get_stylesheet_directory() . '/images/' . $file)
        ? get_stylesheet_directory_uri() . '/images/' . $file
        : '';
}

function wy_yoga_info() {
    $query = 'вулиця Олевська 3Г, Київ';
    $page  = get_page_by_path('yoga');
    $live  = $page && $page->post_status === 'publish';
    return [
        'name'         => 'Йога Бункер в Новобеличах',
        'when'         => 'Среда, 19:30',
        'when_uk'      => 'Середа, 19:30',
        'when_short'   => 'Ср 19:30',
        'day'          => 'Wednesday',
        'time'         => '19:30',
        'address'      => 'вул. Олевська, 3Г, Київ',
        'address_full' => 'вул. Олевська, 3Г, Київ, 02000',
        'street'       => 'вул. Олевська, 3Г',
        'city'         => 'Київ',
        'district'     => 'Новобіличі, Святошинський район',
        'postal'       => '02000',
        'instagram'    => 'https://www.instagram.com/yoga.tribalbunker/',
        'poster'       => get_stylesheet_directory_uri() . '/images/yoga-bunker.webp',
        // 16:9 шапка страницы и маленькая иконка для меню — появляются, когда файлы загружены
        'wide'         => wy_yoga_asset('yoga-wide.webp'),
        'icon'         => wy_yoga_asset('yoga-icon.webp'),
        'map'          => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($query),
        'route'        => 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($query),
        'embed'        => 'https://maps.google.com/maps?q=' . rawurlencode($query) . '&z=16&output=embed',
        'url'          => $live ? get_permalink($page) : home_url('/yoga/'),
        'page'         => $live ? $page : null,
    ];
}

function wy_yoga_description() {
    return 'Йога в Новобеличах (Киев): каждую среду в 19:30, вул. Олевська, 3Г. '
         . 'Йога Бункер — карта и маршрут на странице.';
}

function wy_is_yoga_page() {
    return is_page('yoga');
}

/* 1) Страница /yoga/ создаётся один раз, когда админ впервые откроет wp-admin.
 *    Если её потом удалить, заново она не появится. */
add_action('admin_init', function () {
    if (get_option('wy_yoga_page_created') || !current_user_can('publish_pages')) {
        return;
    }
    if (!get_page_by_path('yoga')) {
        wp_insert_post([
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Йога в Новобеличах',
            'post_name'    => 'yoga',
            'post_content' => '',
            'post_excerpt' => wy_yoga_description(),
        ]);
    }
    update_option('wy_yoga_page_created', 1, false);
});

/* 2) Пункт «Yoga class» в анимированном меню (плагин 0.5.0+, фильтр wya_menu_items),
 *    если в админке плагина ещё нет пункта со ссылкой на /yoga. */
add_filter('wya_menu_items', function ($items) {
    $yoga = wy_yoga_info();
    if (!$yoga['page']) {
        return $items;
    }
    foreach ((array) $items as $item) {
        if (!empty($item['url']) && stripos($item['url'], '/yoga') !== false) {
            return $items;
        }
    }
    $items[] = [
        'title'       => 'Yoga class',
        'url'         => $yoga['url'],
        'description' => $yoga['when_short'] . ' · Новобеличи',
        'icon'        => $yoga['icon'],
        'preview'     => $yoga['wide'] ?: $yoga['poster'],
        'external'    => 0,
        'new_tab'     => 0,
        'enabled'     => 1,
        'ring'        => 0,
        'order'       => 999,
    ];
    return $items;
});

/* 3) Поисковики: описание и картинка /yoga/ для Rank Math.
 *    Если в Rank Math для страницы заполнено своё — оно главнее. */
add_filter('rank_math/frontend/description', function ($desc) {
    if (!wy_is_yoga_page() || get_post_meta(get_queried_object_id(), 'rank_math_description', true)) {
        return $desc;
    }
    return wy_yoga_description();
});
function wy_yoga_title() {
    return 'Йога Бункер в Новобеличах — по средам в 19:30';
}

/* Заголовок для поиска и превью ссылок (Телеграм, Facebook…), если в Rank Math
 * для страницы не задан свой. */
add_filter('rank_math/frontend/title', function ($title) {
    if (!wy_is_yoga_page() || get_post_meta(get_queried_object_id(), 'rank_math_title', true)) {
        return $title;
    }
    return wy_yoga_title() . ' | WalkingYog';
});

/* Картинка превью ссылки = «Изображение записи» страницы /yoga/.
 * Rank Math сам берёт его для og:image с верными размерами. Ставим один раз
 * images/yoga-share.jpg (JPEG — Телеграм и соцсети показывают его надёжнее webp),
 * если у страницы ещё нет своего изображения. */
add_action('admin_init', function () {
    if (get_option('wy_yoga_share_v1') || !current_user_can('upload_files')) {
        return;
    }
    $page = get_page_by_path('yoga');
    $file = get_stylesheet_directory() . '/images/yoga-share.jpg';
    if (!$page || !file_exists($file)) {
        return;
    }
    if (!has_post_thumbnail($page)) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $tmp = wp_tempnam('yoga-share.jpg');
        if (!$tmp || !copy($file, $tmp)) {
            return;
        }
        $id = media_handle_sideload(['name' => 'yoga-bunker-novobelichi.jpg', 'tmp_name' => $tmp], $page->ID, wy_yoga_title());
        if (is_wp_error($id)) {
            @unlink($tmp);
            return;
        }
        update_post_meta($id, '_wp_attachment_image_alt', wy_yoga_title());
        set_post_thumbnail($page, $id);
    }
    update_option('wy_yoga_share_v1', 1, false);
});

/* 4) schema.org: еженедельное занятие по адресу — Google понимает «что, где, когда». */
add_action('wp_head', function () {
    if (!wy_is_yoga_page()) {
        return;
    }
    $yoga = wy_yoga_info();
    if (!defined('RANK_MATH_VERSION')) {
        echo '<meta name="description" content="' . esc_attr(wy_yoga_description()) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr(wy_yoga_title()) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr(wy_yoga_description()) . '">' . "\n";
        echo '<meta property="og:image" content="' . esc_url(get_stylesheet_directory_uri() . '/images/yoga-share.jpg') . '">' . "\n";
    }

    // Ближайшая среда 19:30 по Киеву — startDate; повтор каждую неделю — eventSchedule.
    $tz   = new DateTimeZone('Europe/Kyiv');
    $next = new DateTime('now', $tz);
    if (!($next->format('N') === '3' && $next->format('H:i') < $yoga['time'])) {
        $next->modify('next wednesday');
    }
    $hm = array_map('intval', explode(':', $yoga['time']));
    $next->setTime($hm[0], $hm[1]);

    $data = [
        '@context'            => 'https://schema.org',
        '@type'               => 'Event',
        'name'                => $yoga['name'],
        'description'         => wy_yoga_description(),
        'image'               => [get_stylesheet_directory_uri() . '/images/yoga-share.jpg', $yoga['poster']],
        'url'                 => $yoga['url'],
        'startDate'           => $next->format('c'),
        'eventStatus'         => 'https://schema.org/EventScheduled',
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        'eventSchedule'       => [
            '@type'            => 'Schedule',
            'repeatFrequency'  => 'P1W',
            'byDay'            => 'https://schema.org/' . $yoga['day'],
            'startTime'        => $yoga['time'],
            'scheduleTimezone' => 'Europe/Kyiv',
        ],
        'location'            => [
            '@type'   => 'Place',
            'name'    => $yoga['name'],
            'hasMap'  => $yoga['map'],
            'address' => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => $yoga['street'],
                'addressLocality' => $yoga['city'],
                'addressRegion'   => $yoga['district'],
                'postalCode'      => $yoga['postal'],
                'addressCountry'  => 'UA',
            ],
        ],
        'organizer'           => [
            '@type'  => 'Organization',
            'name'   => $yoga['name'],
            'url'    => $yoga['url'],
            'sameAs' => [$yoga['instagram']],
        ],
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
}, 20);
