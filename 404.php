<?php
/* Страница 404 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<article class="wy-sheet wy-labsec">
    <h1 class="wy-sheet__title">Сайт медитирует.... (404)</h1>
    <p>такой страницы, Браме не преснилось, а Вишну пока не создал</p>
    <div class="wy-labsec__cards">
        <a class="wy-labsec__card" href="<?php echo esc_url(home_url('/')); ?>"><span class="wy-labsec__card-title">⌂ Главная</span></a>
        <a class="wy-labsec__card" href="<?php echo esc_url(home_url('/classes/')); ?>"><span class="wy-labsec__card-title">Занятия: йога и танцы</span></a>
        <a class="wy-labsec__card" href="<?php echo esc_url(home_url('/creative-lab/')); ?>"><span class="wy-labsec__card-title">Творческая лаборатория</span></a>
    </div>
</article>
<?php
get_footer();
