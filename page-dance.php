<?php
/**
 * Template Name: Dance Class
 * Template Post Type: page
 *
 * «Rasta Dance» — страница /dance/. Свайп влево/вправо и стрелки ‹ › — к йоге.
 * Данные — inc/dance.php.
 */
if (!function_exists('wy_dance_info')) {
    get_template_part('page');
    return;
}
get_header();
$d = wy_dance_info();
?>
<article class="wy-sheet wy-yoga wy-dance" data-wy-pager>
    <?php get_template_part('template-parts/class-pager', null, ['current' => 'dance']); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <h1 class="wy-sheet__title"><?php the_title(); ?></h1>

    <div class="wy-yoga__grid">
        <!-- афиша = кнопка видео: нажатие запускает ролик на её месте -->
        <button type="button" class="wy-playposter" data-video="https://walkingyog.com/wp-content/uploads/2026/12/dance-class.mp4" aria-label="Дивитися відео заняття Rasta Dance">
            <img class="wy-yoga__poster" src="<?php echo esc_url($d['poster']); ?>" alt="Rasta Dance — Hip-Hop та Break Dance, 5–14 років" width="900" height="900" fetchpriority="high">
            <span class="wy-playposter__btn" aria-hidden="true">▶</span>
            <span class="wy-playposter__hint">Дивитися заняття</span>
        </button>

        <div class="wy-yoga__info">
            <p class="wy-mod__kicker">Dance class 🔥</p>
            <p class="wy-dance__lead">Набір танцювальних груп всіх віків <strong>Rasta Dance</strong></p>
            <ul class="wy-dance__styles">
                <?php foreach ($d['styles'] as $s) : ?><li><?php echo esc_html($s); ?></li><?php endforeach; ?>
                <li>та ін.</li>
            </ul>
            <p class="wy-yoga__when"><?php echo esc_html($d['when']); ?><?php if (function_exists('wy_next_tag')) wy_next_tag('dance', 'uk'); ?></p>
            <p class="wy-dance__ages"><?php echo esc_html($d['ages']); ?> · кожен знайде свій стиль</p>
            <p class="wy-yoga__address">📍 <?php echo esc_html($d['address']); ?> — студія ЙогаБункер</p>
            <p class="wy-dance__safe">🛡 Безпечні заняття в укритті</p>

            <p class="wy-signup">Запис: <a href="<?php echo esc_url($d['signup']); ?>" target="_blank" rel="noopener"><?php echo esc_html($d['signup_name']); ?></a></p>

            <p class="wy-yoga__actions">
                <a class="wy-yoga__btn" href="<?php echo esc_url($d['signup']); ?>" target="_blank" rel="noopener">Записатися</a>
                <?php if ($d['route']) : ?><a class="wy-yoga__btn wy-yoga__btn--ghost" href="<?php echo esc_url($d['route']); ?>" target="_blank" rel="noopener">Прокласти маршрут</a><?php endif; ?>
                <?php if ($d['map']) : ?><a class="wy-yoga__btn wy-yoga__btn--ghost" href="<?php echo esc_url($d['map']); ?>" target="_blank" rel="noopener">Google Maps</a><?php endif; ?>
            </p>

            <?php if ($d['embed']) : ?>
                <div class="wy-yoga__map">
                    <iframe src="<?php echo esc_url($d['embed']); ?>" title="Карта: <?php echo esc_attr($d['address']); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            <?php endif; ?>

            <?php if (trim(wp_strip_all_tags(get_post_field('post_content', get_the_ID()))) !== '') : ?>
                <div class="wy-sheet__content"><?php the_content(); ?></div>
            <?php endif; ?>
        </div>
    </div>
<?php endwhile; endif; ?>
</article>
<script>
/* афиша → видео на том же месте */
(function () {
  var b = document.querySelector(".wy-playposter");
  if (!b) return;
  b.addEventListener("click", function () {
    var v = document.createElement("video");
    v.src = b.getAttribute("data-video");
    v.controls = true;
    v.autoplay = true;
    v.playsInline = true;
    v.className = "wy-yoga__poster wy-playposter__video";
    b.replaceWith(v);
    var p = v.play();
    if (p && p.catch) p.catch(function () {});
  });
})();
</script>
<?php get_template_part('template-parts/donate-box'); ?>
<?php
get_footer();
