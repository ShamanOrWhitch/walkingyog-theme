<?php
/**
 * Template Name: Lab Section
 * Template Post Type: page
 *
 * Раздел Творческой лаборатории (Gameplay, Танцы, Музыка). Какой раздел —
 * по адресу страницы (gameplay / dance / music). Карточки — в inc/lab.php,
 * текст из редактора страницы — над ними. Сверху — свой угол картины лаборатории.
 */
if (!function_exists('wy_lab_sections')) {
    get_template_part('page');
    return;
}
get_header();
$lab      = wy_lab_info();
$sections = wy_lab_sections();
$slug     = get_post_field('post_name', get_queried_object_id());
$section  = $sections[$slug] ?? null;
$zone     = $lab['zones'][$section['zone'] ?? $slug] ?? null;
$back     = $section['parent'] ?? [$lab['title'], home_url('/creative-lab/')];
?>
<article class="wy-sheet wy-labsec" style="--wy-lab-img:url('<?php echo esc_url($lab['image']); ?>')">
    <?php if ($zone) : ?>
        <div class="wy-labsec__art wy-lab__zone--<?php echo esc_attr($zone['pos']); ?>" aria-hidden="true"></div>
    <?php endif; ?>
    <p class="wy-labsec__back"><a href="<?php echo esc_url($back[1]); ?>">← <?php echo esc_html($back[0]); ?></a></p>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <?php if ($section) : ?><p class="wy-mod__kicker"><?php echo esc_html($section['kicker']); ?></p><?php endif; ?>
        <h1 class="wy-sheet__title"><?php the_title(); ?></h1>
        <?php if ($section) : ?><p class="wy-labsec__lead"><?php echo esc_html($section['lead']); ?></p><?php endif; ?>
        <?php if (trim(wp_strip_all_tags(get_post_field('post_content', get_the_ID()))) !== '') : ?>
            <div class="wy-sheet__content"><?php the_content(); ?></div>
        <?php endif; ?>
    <?php endwhile; endif; ?>

    <?php if ($section && !empty($section['cards'])) : ?>
        <div class="wy-labsec__cards">
            <?php foreach ($section['cards'] as $c) :
                $ext = !empty($c['url']) && strpos($c['url'], home_url()) !== 0; ?>
                <?php if (!empty($c['url'])) : ?>
                    <a class="wy-labsec__card" href="<?php echo esc_url($c['url']); ?>"<?php echo $ext ? ' target="_blank" rel="noopener"' : ''; ?>>
                <?php else : ?>
                    <div class="wy-labsec__card is-soon">
                <?php endif; ?>
                    <span class="wy-labsec__card-title"><?php echo esc_html($c['title']); ?></span>
                    <?php if (!empty($c['text'])) : ?><span class="wy-labsec__card-text"><?php echo esc_html($c['text']); ?></span><?php endif; ?>
                    <?php if (empty($c['url'])) : ?><span class="wy-labsec__soon">скоро</span><?php endif; ?>
                <?php echo !empty($c['url']) ? '</a>' : '</div>'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</article>
<?php get_template_part('template-parts/donate-box'); ?>
<?php get_footer();
