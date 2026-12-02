<?php
/*
 * Главное меню с головой: какие пункты показывать, в каком порядке и с какими
 * подписями. Настраивается в wp-admin: «Внешний вид → Меню с головой».
 * Пункт показывается, только если он есть в списке и включён; остальные
 * (опытные) пункты из админки плагина скрыты.
 */
defined('ABSPATH') || exit;

const WY_MENU_OPTION = 'wy_menu_lineup';

function wy_menu_defaults() {
    return [
        ['path' => '/classes',      'title' => 'Classes',      'description' => 'йога · танці',                       'on' => 1],
        ['path' => '/yoga',         'title' => 'Yoga class',   'description' => 'Ср 19:30 · Новобеличи',             'on' => 0],
        ['path' => '/dance',        'title' => 'Dance class',  'description' => 'Ср, Пт 18:00 · Rasta Dance',         'on' => 0],
        ['path' => '/bcm4sa',       'title' => 'BCM4SA',       'description' => 'игра',                               'on' => 1],
        ['path' => '/creative-lab', 'title' => 'Creative Lab', 'description' => 'игры · танцы · музыка · сказки',     'on' => 1],
        ['path' => '/jahtales',     'title' => 'Jah Tales',    'description' => 'Сказки Джа',                         'on' => 1],
    ];
}

function wy_menu_lineup() {
    $saved = get_option(WY_MENU_OPTION);
    // один раз: в уже сохранённый список добавляем Classes первым (йога и танцы — его ветки)
    if (is_array($saved) && $saved && !get_option('wy_menu_classes_added')) {
        $has = false;
        foreach ($saved as $r) { if (($r['path'] ?? '') === '/classes') { $has = true; } }
        if (!$has) {
            foreach ($saved as &$r) { if (in_array($r['path'] ?? '', ['/yoga', '/dance'], true)) { $r['on'] = 0; } }
            unset($r);
            array_unshift($saved, ['path' => '/classes', 'title' => 'Classes', 'description' => 'йога · танці', 'on' => 1]);
            update_option(WY_MENU_OPTION, $saved);
        }
        update_option('wy_menu_classes_added', 1, false);
    }
    return is_array($saved) && $saved ? $saved : wy_menu_defaults();
}

add_filter('wya_menu_items', function ($items) {
    $out = [];
    $order = 0;
    foreach (wy_menu_lineup() as $row) {
        if (empty($row['on']) || empty($row['path'])) {
            continue;
        }
        foreach ((array) $items as $item) {
            $p = rtrim((string) wp_parse_url($item['url'] ?? '', PHP_URL_PATH), '/');
            // Classes узнаём и по названию: пока нет /classes/, его ссылка ведёт на /yoga/
            $isClasses = $row['path'] === '/classes' && ($item['title'] ?? '') === 'Classes' && !empty($item['children']);
            if ($p !== rtrim($row['path'], '/') && !$isClasses) {
                continue;
            }
            if ($row['title'] !== '') {
                $item['title'] = $row['title'];
            }
            $item['description'] = $row['description'];
            $item['order']       = $order++;
            $item['ring']        = 0;
            $out[] = $item;
            break;
        }
    }
    return $out ?: $items;
}, 100);

/* ---------- wp-admin: Внешний вид → Меню с головой ---------- */
add_action('admin_menu', function () {
    add_theme_page('Меню с головой', 'Меню с головой', 'manage_options', 'wy-menu-lineup', 'wy_menu_admin_page');
    // то же самое — внутри «Меню анимации», где его и ищут
    add_submenu_page('walkingyog-animated-menu', 'Состав меню', 'Состав меню (тема)', 'manage_options', 'wy-menu-lineup-plugin', 'wy_menu_admin_page');
}, 20);

add_action('admin_init', function () {
    register_setting('wy_menu_lineup', WY_MENU_OPTION, [
        'type' => 'array',
        'sanitize_callback' => function ($in) {
            $rows = [];
            foreach ((array) $in as $r) {
                $path = '/' . trim(sanitize_text_field($r['path'] ?? ''), '/ ');
                if ($path === '/') {
                    continue;
                }
                $rows[] = [
                    'path'        => $path,
                    'title'       => sanitize_text_field($r['title'] ?? ''),
                    'description' => sanitize_text_field($r['description'] ?? ''),
                    'on'          => empty($r['on']) ? 0 : 1,
                    'pos'         => (int) ($r['pos'] ?? 99),
                ];
            }
            usort($rows, static function ($a, $b) { return $a['pos'] <=> $b['pos']; });
            return array_map(static function ($r) { unset($r['pos']); return $r; }, $rows);
        },
    ]);
});

function wy_menu_admin_page() {
    $rows = wy_menu_lineup();
    for ($i = 0; $i < 3; $i++) {
        $rows[] = ['path' => '', 'title' => '', 'description' => '', 'on' => 1];
    }
    ?>
    <div class="wrap">
        <h1>Меню с головой</h1>
        <p>Какие пункты показывать в анимированном меню на главной, в каком порядке и с какими подписями.
           Пункт находится по адресу ссылки (например <code>/yoga</code>): сам пункт с этим адресом должен быть
           в плагине «Меню анимации» или добавлен темой (йога, танцы, Creative Lab). Пункты, которых нет в списке
           или которые выключены, не показываются.</p>
        <form method="post" action="options.php">
            <?php settings_fields('wy_menu_lineup'); ?>
            <table class="widefat striped" style="max-width:980px">
                <thead><tr><th style="width:60px">Показ</th><th style="width:70px">Порядок</th><th>Адрес</th><th>Подпись</th><th>Описание</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $i => $r) : $n = WY_MENU_OPTION . '[' . $i . ']'; ?>
                    <tr>
                        <td><input type="checkbox" name="<?php echo esc_attr($n); ?>[on]" value="1" <?php checked(!empty($r['on'])); ?>></td>
                        <td><input type="number" name="<?php echo esc_attr($n); ?>[pos]" value="<?php echo (int) ($i + 1); ?>" min="1" max="99" style="width:60px"></td>
                        <td><input type="text" name="<?php echo esc_attr($n); ?>[path]" value="<?php echo esc_attr($r['path']); ?>" placeholder="/адрес" class="regular-text" style="width:160px"></td>
                        <td><input type="text" name="<?php echo esc_attr($n); ?>[title]" value="<?php echo esc_attr($r['title']); ?>" class="regular-text" style="width:180px"></td>
                        <td><input type="text" name="<?php echo esc_attr($n); ?>[description]" value="<?php echo esc_attr($r['description']); ?>" class="regular-text"></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <p class="description">Пустой адрес — строка не сохраняется. Чтобы удалить пункт, очистите адрес; чтобы спрятать — снимите «Показ».</p>
            <?php submit_button('Сохранить меню'); ?>
        </form>
    </div>
    <?php
}
