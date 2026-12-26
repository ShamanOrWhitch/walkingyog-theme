<?php
/**
 * Та же шкатулка, что на главной. Не ссылка на bcm4sa.
 */
if (!defined('ABSPATH')) {
    exit;
}
// 448 px, 36 КБ вместо PNG на 1,6 МБ: шкатулка на экране 70 px
$img = get_stylesheet_directory_uri() . '/images/donate-box.webp';
?>
<a class="wy-chest" href="<?php echo esc_url(home_url('/donatik')); ?>" aria-label="Донат">
    <img src="<?php echo esc_url($img); ?>" alt="">
</a>
