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
    <p class="wy-classes__lead">Київ, Новобіличі · студія ЙогаБункер · безпечно в укритті</p>

    <!-- Коли, запис і дорога — на першому екрані телефону; афіша веде на сторінку заняття -->
    <div class="wy-classes__cards">
        <?php foreach ($list as $key => $c) : ?>
            <section class="wy-classes__card">
                <a class="wy-classes__poster" href="<?php echo esc_url($c['url']); ?>">
                    <img src="<?php echo esc_url($c['poster']); ?>" alt="<?php echo esc_attr($c['name']); ?>" style="aspect-ratio:<?php echo esc_attr($c['ratio']); ?>">
                </a>
                <div class="wy-classes__text">
                    <h2 class="wy-classes__name"><a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['name']); ?></a></h2>
                    <p class="wy-classes__when"><?php echo esc_html($c['when']); ?></p>
                    <?php wy_next_tag($key, 'uk'); ?>
                    <p class="wy-classes__go">
                        <a class="wy-yoga__btn" href="<?php echo esc_url($c['signup']); ?>" target="_blank" rel="noopener">Записатися</a>
                        <a class="wy-classes__more" href="<?php echo esc_url($c['url']); ?>">Докладніше</a>
                    </p>
                </div>
            </section>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($y['route'])) : ?>
        <a class="wy-classes__route" href="<?php echo esc_url($y['route']); ?>" target="_blank" rel="noopener">
            <span>📍 <?php echo esc_html($y['address']); ?></span>
            <strong>Прокласти маршрут ›</strong>
        </a>
        <div class="wy-yoga__map wy-classes__map">
            <iframe src="<?php echo esc_url($y['embed']); ?>" title="Карта: <?php echo esc_attr($y['address']); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
    <?php endif; ?>
<?php endwhile; endif; ?>
</article>
<?php get_footer();
