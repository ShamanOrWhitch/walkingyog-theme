<?php
/**
 * Template Name: Classes
 * Template Post Type: page
 *
 * /classes/ — все занятия в ЙогаБункере: афиши йоги и танцев, общий адрес и карта.
 */
if (!function_exists('wy_classes_list')) {
    get_template_part('page');
    return;
}
get_header();
$list = wy_classes_list();
$y    = function_exists('wy_yoga_info') ? wy_yoga_info() : [];
?>
<article class="wy-sheet wy-classes">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <h1 class="wy-sheet__title"><?php the_title(); ?></h1>
    <p class="wy-classes__lead">Київ, Новобіличі · вул. Олевська, 3Г · студія ЙогаБункер · безпечно в укритті</p>

    <div class="wy-classes__cards">
        <?php foreach ($list as $c) : ?>
            <a class="wy-classes__card" href="<?php echo esc_url($c['url']); ?>">
                <img src="<?php echo esc_url($c['poster']); ?>" alt="<?php echo esc_attr($c['name']); ?>" loading="lazy" style="aspect-ratio:<?php echo esc_attr($c['ratio']); ?>">
                <span class="wy-classes__name"><?php echo esc_html($c['title']); ?></span>
                <span class="wy-classes__when"><?php echo esc_html($c['when']); ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($y['embed'])) : ?>
        <p class="wy-yoga__actions">
            <a class="wy-yoga__btn" href="<?php echo esc_url($y['instagram']); ?>" target="_blank" rel="noopener">Записатися · @yoga.tribalbunker</a>
            <a class="wy-yoga__btn wy-yoga__btn--ghost" href="<?php echo esc_url($y['route']); ?>" target="_blank" rel="noopener">Прокласти маршрут</a>
        </p>
        <div class="wy-yoga__map" style="max-width:1100px">
            <iframe src="<?php echo esc_url($y['embed']); ?>" title="Карта: вул. Олевська, 3Г" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
    <?php endif; ?>
<?php endwhile; endif; ?>
</article>
<?php get_footer();
