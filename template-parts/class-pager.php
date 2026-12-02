<?php
/*
 * Листалка между занятиями: йога ‹ › танцы. Стрелки по краям экрана и свайп
 * влево/вправо по странице (js/wyPager.js). $args['current'] — 'yoga' | 'dance'.
 */
defined('ABSPATH') || exit;
$current = $args['current'] ?? 'yoga';
$pages = [
    'yoga'  => ['Йога', home_url('/yoga/')],
    'dance' => ['Танці', home_url('/dance/')],
];
$keys = array_keys($pages);
$i    = array_search($current, $keys, true);
$prev = $keys[($i - 1 + count($keys)) % count($keys)];
$next = $keys[($i + 1) % count($keys)];
?>
<nav class="wy-pager" aria-label="Заняття">
    <a class="wy-pager__arrow wy-pager__arrow--prev" href="<?php echo esc_url($pages[$prev][1]); ?>" data-dir="prev" rel="prev">‹ <span><?php echo esc_html($pages[$prev][0]); ?></span></a>
    <span class="wy-pager__mid">
    <a class="wy-pager__home" href="<?php echo esc_url(home_url('/')); ?>">⌂ Головна</a>
    <span class="wy-pager__dots" aria-hidden="true">
        <?php foreach ($keys as $k) : ?><i class="<?php echo $k === $current ? 'is-on' : ''; ?>"></i><?php endforeach; ?>
    </span>
    </span>
    <a class="wy-pager__arrow wy-pager__arrow--next" href="<?php echo esc_url($pages[$next][1]); ?>" data-dir="next" rel="next"><span><?php echo esc_html($pages[$next][0]); ?></span> ›</a>
</nav>
