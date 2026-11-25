<?php
/**
 * Template Name: Yoga Class
 * Template Post Type: page
 *
 * Страница занятий йогой «Йога Бункер». WordPress сам берёт этот файл для
 * страницы со slug `yoga` (адрес /yoga/); для другой страницы шаблон можно
 * выбрать в редакторе. Афиша, время, адрес и карта — ниже в $yoga.
 * Текст из редактора страницы, если он есть, выводится под картой.
 */
get_header();

$yoga = [
    'kicker'    => 'Yoga class 🙏',
    'when'      => 'Среда, 19:30',
    'welcome'   => 'Welcome! Приходи на практику в Новобеличах.',
    'address'   => 'вул. Олевська, 3Г, Київ',
    'map_query' => 'вулиця Олевська 3Г, Київ',
    'instagram' => 'https://www.instagram.com/yoga.tribalbunker/',
    'poster'    => get_stylesheet_directory_uri() . '/images/yoga-bunker.webp',
];
$map_link  = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($yoga['map_query']);
$map_embed = 'https://maps.google.com/maps?q=' . rawurlencode($yoga['map_query']) . '&z=16&output=embed';
?>
<article class="wy-sheet wy-yoga">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <h1 class="wy-sheet__title"><?php the_title(); ?></h1>

    <div class="wy-yoga__grid">
        <img class="wy-yoga__poster" src="<?php echo esc_url($yoga['poster']); ?>" alt="Йога Бункер в Новобеличах по средам" loading="lazy" width="864" height="1536">

        <div class="wy-yoga__info">
            <p class="wy-mod__kicker"><?php echo esc_html($yoga['kicker']); ?></p>
            <p class="wy-yoga__when"><?php echo esc_html($yoga['when']); ?></p>
            <p><?php echo esc_html($yoga['welcome']); ?></p>
            <p class="wy-yoga__address">📍 <?php echo esc_html($yoga['address']); ?></p>

            <p class="wy-yoga__actions">
                <a class="wy-yoga__btn" href="<?php echo esc_url($map_link); ?>" target="_blank" rel="noopener">Открыть в Google Maps</a>
                <a class="wy-yoga__btn wy-yoga__btn--ghost" href="<?php echo esc_url($yoga['instagram']); ?>" target="_blank" rel="noopener">Instagram</a>
            </p>

            <div class="wy-yoga__map">
                <iframe src="<?php echo esc_url($map_embed); ?>" title="Карта: <?php echo esc_attr($yoga['address']); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>

            <?php if (trim(wp_strip_all_tags(get_post_field('post_content', get_the_ID()))) !== '') : ?>
                <div class="wy-sheet__content"><?php the_content(); ?></div>
            <?php endif; ?>
        </div>
    </div>
<?php endwhile; endif; ?>
</article>
<?php get_template_part('template-parts/donate-box'); ?>
<?php
get_footer();
