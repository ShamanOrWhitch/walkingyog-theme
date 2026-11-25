<?php
/**
 * Template Name: Mod Page Full
 * Template Post Type: page
 *
 * Полная ширина под страницу мода. Автор темы не печатается.
 * Текст, требования и ссылки — из редактора страницы.
 * Если страница пустая, показывается полное зеркало страницы «Радио Jah Bless»
 * с gamer-mods (template-parts/mod-jah-bless.php): в Украине gamer-mods закрыт.
 * Отзывы с gamer-mods сюда не копируются — на них ведут ссылки.
 */
get_header();
?>
<article class="wy-sheet wy-mod">
<?php
if (have_posts()) {
    while (have_posts()) {
        the_post();
        ?>
        <?php $parent = wp_get_post_parent_id(get_the_ID()); if ($parent) : ?>
            <p class="wy-labsec__back"><a href="<?php echo esc_url(get_permalink($parent)); ?>">← <?php echo esc_html(get_the_title($parent)); ?></a></p>
        <?php endif; ?>
        <h1 class="wy-sheet__title"><?php the_title(); ?></h1>
        <div class="wy-sheet__content">
            <?php
            $raw = get_post_field('post_content', get_the_ID());
            if (trim(wp_strip_all_tags($raw)) === '') {
                // какой мод — по адресу страницы: template-parts/mod-<slug>.php
                $slug = get_post_field('post_name', get_the_ID());
                $slug = preg_replace('/^fallout-4-/', '', $slug);   // старые адреса
                $part = locate_template('template-parts/mod-' . $slug . '.php') ? $slug : 'jah-bless';
                get_template_part('template-parts/mod-' . $part);
            } else {
                the_content();
            }
            ?>
        </div>
        <?php
    }
}
?>
</article>
<?php get_template_part('template-parts/donate-box'); ?>
<?php
get_footer();
