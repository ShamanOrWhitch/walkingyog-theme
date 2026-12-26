<?php
/*
 * Dance class — «Rasta Dance» в ЙогаБункере (то же место, что и йога).
 * Страница /dance/ (page-dance.php), пункт меню, превью ссылок и schema.org.
 */
defined('ABSPATH') || exit;

function wy_dance_info() {
    $page = get_page_by_path('dance');
    $live = $page && $page->post_status === 'publish';
    $yoga = function_exists('wy_yoga_info') ? wy_yoga_info() : [];
    return [
        'name'       => 'Rasta Dance — танцювальні групи в Новобіличах',
        'title'      => 'Rasta Dance — Hip-Hop та Break Dance, середа та п’ятниця о 18:00',
        'when'       => 'Середа та п’ятниця, 18:00',
        'when_ru'    => 'Среда и пятница, 18:00',
        'when_short' => 'Ср, Пт 18:00',
        'days'       => ['Wednesday', 'Friday'],
        'time'       => '18:00',
        'ages'       => '5–14 років · групи для всіх віків',
        'styles'     => ['Hip-Hop', 'Break Dance', 'Popping', 'Locking', 'C-Walk', 'Krump', 'Robot Dance', 'Tutting', 'Top Rock'],
        'address'    => $yoga['address'] ?? 'вул. Олевська, 3Г, Київ',
        'poster'     => get_stylesheet_directory_uri() . '/images/dance-rasta.webp',
        'share'      => get_stylesheet_directory_uri() . '/images/dance-share.jpg',
        'icon'       => get_stylesheet_directory_uri() . '/images/dance-icon.webp',
        'signup'     => 'https://www.instagram.com/yoga.tribalbunker/',   // запис
        'signup_name' => '@yoga.tribalbunker',
        'map'        => $yoga['map'] ?? '',
        'route'      => $yoga['route'] ?? '',
        'embed'      => $yoga['embed'] ?? '',
        'url'        => $live ? get_permalink($page) : home_url('/dance/'),
        'page'       => $live ? $page : null,
    ];
}

function wy_dance_description() {
    return 'Набір танцювальних груп всіх віків Rasta Dance: Hip-Hop, Break Dance, C-Walk, Tutting, Krump та ін. '
         . 'Діти 5–14 років і дорослі. Середа та п’ятниця о 18:00, вул. Олевська, 3Г — студія ЙогаБункер, безпечно в укритті.';
}

/* Страница /dance/ создаётся один раз при заходе в wp-admin. */
add_action('admin_init', function () {
    if (get_option('wy_dance_page_created') || !current_user_can('publish_pages')) {
        return;
    }
    if (!get_page_by_path('dance')) {
        wp_insert_post([
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Rasta Dance — танці в Новобіличах',
            'post_name'    => 'dance',
            'post_content' => '',
            'post_excerpt' => wy_dance_description(),
        ]);
    }
    update_option('wy_dance_page_created', 1, false);
});

/* Пункт «Dance class» в меню с головой. */
add_filter('wya_menu_items', function ($items) {
    $d = wy_dance_info();
    if (!$d['page']) {
        return $items;
    }
    foreach ((array) $items as $item) {
        if (!empty($item['url']) && stripos($item['url'], '/dance') !== false) {
            return $items;
        }
    }
    $items[] = [
        'title' => 'Dance class', 'url' => $d['url'], 'description' => $d['when_short'] . ' · Rasta Dance',
        'icon' => $d['icon'], 'preview' => $d['poster'],
        'external' => 0, 'new_tab' => 0, 'enabled' => 1, 'ring' => 0, 'order' => 997,
    ];
    return $items;
});

/* Превью ссылок и поиск. */
function wy_is_dance_page() {
    return is_page('dance');
}
add_filter('rank_math/frontend/title', function ($t) {
    if (!wy_is_dance_page() || get_post_meta(get_queried_object_id(), 'rank_math_title', true)) {
        return $t;
    }
    return wy_dance_info()['title'] . ' | WalkingYog';
});
add_filter('rank_math/frontend/description', function ($d) {
    if (!wy_is_dance_page() || get_post_meta(get_queried_object_id(), 'rank_math_description', true)) {
        return $d;
    }
    return wy_dance_description();
});
/* Картинка превью: «Изображение записи» страницы, ставится один раз. */
add_action('admin_init', function () {
    if (get_option('wy_dance_share_v1') || !current_user_can('upload_files')) {
        return;
    }
    $page = get_page_by_path('dance');
    $file = get_stylesheet_directory() . '/images/dance-share.jpg';
    if (!$page || !file_exists($file)) {
        return;
    }
    if (!has_post_thumbnail($page)) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $tmp = wp_tempnam('dance-share.jpg');
        if (!$tmp || !copy($file, $tmp)) {
            return;
        }
        $id = media_handle_sideload(['name' => 'rasta-dance-novobilychi.jpg', 'tmp_name' => $tmp], $page->ID, wy_dance_info()['title']);
        if (is_wp_error($id)) {
            @unlink($tmp);
            return;
        }
        set_post_thumbnail($page, $id);
    }
    update_option('wy_dance_share_v1', 1, false);
});
add_action('wp_head', function () {
    if (!wy_is_dance_page()) {
        return;
    }
    $d = wy_dance_info();
    if (!defined('RANK_MATH_VERSION')) {
        echo '<meta name="description" content="' . esc_attr(wy_dance_description()) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($d['title']) . '">' . "\n";
        echo '<meta property="og:image" content="' . esc_url($d['share']) . '">' . "\n";
    }
    $tz   = new DateTimeZone('Europe/Kyiv');
    $next = new DateTime('now', $tz);
    for ($i = 0; $i < 8; $i++) {
        if (in_array($next->format('l'), $d['days'], true) && ($i > 0 || $next->format('H:i') < $d['time'])) {
            break;
        }
        $next->modify('+1 day');
    }
    $next->setTime(18, 0);
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'Event',
        'name' => $d['name'],
        'description' => wy_dance_description(),
        'image' => [$d['share']],
        'url' => $d['url'],
        'startDate' => $next->format('c'),
        'eventStatus' => 'https://schema.org/EventScheduled',
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        'eventSchedule' => [
            '@type' => 'Schedule', 'repeatFrequency' => 'P1W',
            'byDay' => array_map(static function ($x) { return 'https://schema.org/' . $x; }, $d['days']),
            'startTime' => $d['time'], 'scheduleTimezone' => 'Europe/Kyiv',
        ],
        'location' => [
            '@type' => 'Place', 'name' => 'ЙогаБункер', 'hasMap' => $d['map'],
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'вул. Олевська, 3Г', 'addressLocality' => 'Київ', 'postalCode' => '02000', 'addressCountry' => 'UA'],
        ],
        'audience' => ['@type' => 'PeopleAudience', 'suggestedMinAge' => 5],
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
}, 20);
