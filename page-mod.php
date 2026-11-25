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
        <h1 class="wy-sheet__title"><?php the_title(); ?></h1>
        <div class="wy-sheet__content">
            <?php
            $raw = get_post_field('post_content', get_the_ID());
            if (trim(wp_strip_all_tags($raw)) === '') {
                // какой мод — по адресу страницы
                $slug = get_post_field('post_name', get_the_ID());
                get_template_part(strpos($slug, 'shaman') !== false ? 'template-parts/mod-shamanicall' : 'template-parts/mod-jah-bless');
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
