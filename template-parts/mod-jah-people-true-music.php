<?php
/*
 * Project Zomboid — Jah People True Music v2 (Steam Workshop 2872706687).
 * Описание и данные — со страницы мастерской Steam (автор — JahShaman).
 */
defined('ABSPATH') || exit;

$img = get_stylesheet_directory_uri() . '/images/';
$steam = 'https://steamcommunity.com/sharedfiles/filedetails/?id=2872706687';
?>
<div class="wy-mod__hero">
    <img class="wy-mod__cover" src="<?php echo esc_url($img . 'zomboid-jahpeople.webp'); ?>" alt="Jah People True Music — Project Zomboid" width="256" height="256">
    <div>
        <p class="wy-mod__kicker">Project Zomboid · Build 41 · музыка · v2</p>
        <p class="wy-mod__lead">Сказки, притчи, Dub, Ambient, Reggae, мантры, «Аэростаты» — Гайдук, Гребенщиков. Музыка Jah People для мира Project Zomboid, версия с починкой после 41.78+.</p>
        <ul class="wy-mod__facts">
            <li><strong>Автор:</strong> JahShaman</li>
            <li><strong>Workshop ID:</strong> 2872706687 · <strong>Mod ID:</strong> <code>truemusicJah</code></li>
            <li><strong>Требования:</strong> Project Zomboid Build 41 (версия починена под 41.78+)</li>
        </ul>
        <div class="wy-mod__downloads">
            <a class="wy-mod__dl" href="<?php echo esc_url($steam); ?>" target="_blank" rel="noopener">
                <span class="wy-mod__dl-name">⬇ Steam Workshop</span>
                <span class="wy-mod__dl-note">подписаться в мастерской</span>
            </a>
        </div>
    </div>
</div>

<section class="wy-mod__block">
    <h2>Установка</h2>
    <ol>
        <li>Открыть страницу мода в мастерской Steam и нажать «Подписаться» — Steam скачает мод сам.</li>
        <li>В Project Zomboid: «Моды» → включить <strong>Jah People True Music</strong>.</li>
        <li>В сохранённом мире моды включаются в настройках мира перед загрузкой.</li>
    </ol>
    <p class="wy-mod__note">Отзывы и обсуждение — <a href="<?php echo esc_url($steam); ?>" target="_blank" rel="noopener">на странице мастерской Steam</a>.</p>
</section>
