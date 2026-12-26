<?php
/**
 * Template Name: Yoga Class
 * Template Post Type: page
 *
 * Страница занятий «Йога Бункер в Новобеличах». WordPress сам берёт этот файл
 * для страницы со slug `yoga` (адрес /yoga/). Время, адрес и ссылки — в
 * wy_yoga_info() в functions.php (оттуда же главная, меню и schema.org).
 * Текст из редактора страницы, если он есть, выводится под картой.
 */
if (!function_exists('wy_yoga_info')) {
    // inc/yoga.php ещё не загружен — обычная страница вместо ошибки
    get_template_part('page');
    return;
}
get_header();
$yoga = wy_yoga_info();
?>
<article class="wy-sheet wy-yoga" data-wy-pager>
    <?php get_template_part('template-parts/class-pager', null, ['current' => 'yoga']); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <h1 class="wy-sheet__title"><?php the_title(); ?></h1>

    <?php if ($yoga['wide']) : ?>
    <!-- Одна афиша на экран: широкий экран — 16:9, вертикальный — 9:16. Браузер скачивает только нужную. -->
    <div class="wy-yoga__grid wy-yoga__grid--hero">
        <picture class="wy-yoga__art">
            <source media="(orientation: landscape) and (min-width: 721px)" srcset="<?php echo esc_url($yoga['wide']); ?>" width="886" height="498">
            <img class="wy-yoga__poster" src="<?php echo esc_url($yoga['poster']); ?>" alt="Йога Бункер в Новобеличах по средам" width="864" height="1536" fetchpriority="high">
        </picture>
    <?php else : ?>
    <div class="wy-yoga__grid">
        <img class="wy-yoga__poster" src="<?php echo esc_url($yoga['poster']); ?>" alt="Йога Бункер в Новобеличах по средам" loading="lazy" width="864" height="1536">
    <?php endif; ?>

        <div class="wy-yoga__info">
            <p class="wy-mod__kicker">Yoga class 🙏</p>
            <p class="wy-yoga__when"><?php echo esc_html($yoga['when']); ?><?php if (function_exists('wy_next_tag')) wy_next_tag('yoga'); ?></p>
            <p>Welcome! Йога в Новобеличах (Новобіличі, Святошинский район Киева) — практика каждую среду, приходи.</p>
            <p class="wy-yoga__address">📍 <?php echo esc_html($yoga['address']); ?></p>
            <p class="wy-signup">Запись: <a href="<?php echo esc_url($yoga['instagram']); ?>" target="_blank" rel="noopener">@yoga.tribalbunker</a></p>

            <p class="wy-yoga__actions">
                <a class="wy-yoga__btn" href="<?php echo esc_url($yoga['route']); ?>" target="_blank" rel="noopener">Проложить маршрут</a>
                <a class="wy-yoga__btn wy-yoga__btn--ghost" href="<?php echo esc_url($yoga['map']); ?>" target="_blank" rel="noopener">Открыть в Google Maps</a>
                <a class="wy-yoga__btn wy-yoga__btn--ghost" href="<?php echo esc_url($yoga['instagram']); ?>" target="_blank" rel="noopener">Instagram</a>
            </p>

            <figure class="wy-class-video" style="--ar:480/820">
                <video controls playsinline preload="none" poster="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/yoga-class-poster.webp'); ?>" width="480" height="820">
                    <source src="https://walkingyog.com/wp-content/uploads/2026/12/yoga-class.mp4#t=1" type="video/mp4">
                </video>
                <figcaption>Як проходить заняття йогою в Йога Бункері</figcaption>
            </figure>

            <div class="wy-yoga__map">
                <iframe src="<?php echo esc_url($yoga['embed']); ?>" title="Карта: <?php echo esc_attr($yoga['address']); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>

            <h2 class="wy-yoga__h2">Как нас найти</h2>
            <ul class="wy-yoga__facts">
                <li><strong>Когда:</strong> каждую среду, 19:30</li>
                <li><strong>Где:</strong> <?php echo esc_html($yoga['address_full']); ?> (Новобеличи / Новобіличі)</li>
                <li><strong>Новости и вопросы:</strong> <a href="<?php echo esc_url($yoga['instagram']); ?>" target="_blank" rel="noopener">@yoga.tribalbunker</a></li>
            </ul>
            <p class="wy-yoga__uk" lang="uk">Йога в Новобіличах, Київ: щосереди о 19:30, вул. Олевська, 3Г.</p>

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
