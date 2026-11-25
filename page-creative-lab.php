<?php
/**
 * Template Name: Creative Lab
 * Template Post Type: page
 *
 * Творческая лаборатория: одна картинка, разрезанная на 4 зоны-ссылки.
 * На компьютере зоны складываются в цельную картину 2×2; на телефоне идут
 * друг под другом, каждая — свой угол картины. Наведение «оживляет» зону
 * (свет, движение, а если задан clip — короткий ролик). Переход — порталом.
 * Настройки — inc/lab.php. WordPress берёт этот файл сам для страницы
 * со slug creative-lab.
 */
if (!function_exists('wy_lab_info')) {
    get_template_part('page');
    return;
}
get_header();
$lab = wy_lab_info();
?>
<article class="wy-lab" style="--wy-lab-img:url('<?php echo esc_url($lab['image']); ?>')">
    <h1 class="wy-lab__title"><?php echo esc_html($lab['title']); ?></h1>
    <nav class="wy-lab__map" aria-label="<?php echo esc_attr($lab['title']); ?>">
        <?php foreach ($lab['zones'] as $key => $z) : ?>
            <a class="wy-lab__zone wy-lab__zone--<?php echo esc_attr($z['pos']); ?>" href="<?php echo esc_url($z['url']); ?>" data-zone="<?php echo esc_attr($key); ?>">
                <?php if (!empty($z['clip'])) : ?>
                    <video class="wy-lab__clip" data-src="<?php echo esc_url($z['clip']); ?>" muted loop playsinline preload="none" aria-hidden="true"></video>
                <?php endif; ?>
                <span class="wy-lab__label">
                    <span class="wy-lab__name"><?php echo esc_html($z['title']); ?></span>
                    <span class="wy-lab__text"><?php echo esc_html($z['text']); ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </nav>
    <?php /* Текст из редактора страницы здесь не выводится: на сайте в нём
             лежит старый CSS, вставленный как текст. Карта — вся страница. */ ?>
</article>
<script>
/* Ролик зоны: грузится только при первом наведении, играет пока курсор над зоной. */
(function () {
  var zones = document.querySelectorAll(".wy-lab__zone");
  Array.prototype.forEach.call(zones, function (zone) {
    var v = zone.querySelector(".wy-lab__clip");
    if (!v) return;
    zone.addEventListener("pointerenter", function () {
      if (!v.src) v.src = v.getAttribute("data-src");
      var p = v.play();
      if (p && p.catch) p.catch(function () {});
    });
    zone.addEventListener("pointerleave", function () { v.pause(); });
  });
})();
</script>
<?php get_footer();
