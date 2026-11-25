<?php
/*
 * ShamanICall / Зов шамана — зеркало страницы мода с gamer-mods.ru
 * (в Украине тот сайт закрыт). Текст автора (JahShaman), обложка, видео.
 * Источник: снимок web.archive.org от 19.11.2024.
 */
defined('ABSPATH') || exit;

$img = get_stylesheet_directory_uri() . '/images/';

// Порядок = приоритет. Пустая ссылка — кнопка не показывается.
$downloads = [
    ['Bethesda.net', 'ShamanICall — основная', 'https://creations.bethesda.net/en/fallout4/details/a14c4643-8613-48cd-93c7-a00f2deef25d/ShamanICall_____________'],
    ['Google Диск', 'папка, 108 МБ, зеркало', 'https://drive.google.com/drive/folders/12aHlKcRgb6oVrHH11GslgANexQQK7LMn'],
];
$downloads = array_values(array_filter($downloads, static function ($d) { return $d[2] !== ''; }));

$videos = [
    ['Зов шамана', 'EB3n9jxLV-k', 0],
    ['ShamanICall в игре', 'PcRIihPb2gw', 0],
    ['ShamanICall в игре', 'S8OR4I-gTIA', 0],
];
?>
<div class="wy-mod__hero">
    <img class="wy-mod__cover" src="<?php echo esc_url($img . 'shamanicall-cover.webp'); ?>" alt="ShamanICall — Зов шамана, Fallout 4" width="742" height="742">
    <div>
        <p class="wy-mod__kicker">Fallout 4 · радио · версия 0.8b · 108 МБ</p>
        <p class="wy-mod__lead">Зов шамана. #Zen #Koan #Meditation — экспериментальные эхо, музыкальные шаманские притчи и звуки вокруг, собранные в коробочку мода.</p>
        <p>Это второе радио — авторски чистое и самодостаточное, по просьбам слушателей <a href="<?php echo esc_url(home_url('/creative-lab/gameplay/fallout-4-jah-bless/')); ?>">Радио Jah Bless</a>. На этот раз только музыка личного производства, вернее — в обработке то, что звучит вокруг.</p>
        <ul class="wy-mod__facts">
            <li><strong>Автор:</strong> JahShaman</li>
            <li><strong>Требования:</strong> Fallout 4</li>
        </ul>
        <?php if ($downloads) : ?>
            <div class="wy-mod__downloads">
                <?php foreach ($downloads as $d) : ?>
                    <a class="wy-mod__dl" href="<?php echo esc_url($d[2]); ?>" target="_blank" rel="noopener">
                        <span class="wy-mod__dl-name">⬇ <?php echo esc_html($d[0]); ?></span>
                        <span class="wy-mod__dl-note"><?php echo esc_html($d[1]); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<section class="wy-mod__block">
    <h2>Обновление</h2>
    <p>Ребаланс двух треков внутри — и буду ещё гайки крутить )) Добавил нотку Вегаса.</p>

    <h2>Установка</h2>
    <ol>
        <li>Скачать архив 7z и установить через менеджер модов, активировать. Или распаковать в папку Data и подключить в плагинах <code>SmanICall.esp</code>.</li>
    </ol>

    <h2>Если залипло</h2>
    <p>Команды для перезагрузки мода на крайний случай: <code>StopQuest ShamanicallRadio</code>, затем <code>StartQuest ShamanicallRadio</code>.</p>
    <p>О тишине и залипаниях пишите — буду чинить.</p>
</section>

<h2>Видео</h2>
<div class="wy-mod__videos">
    <?php foreach ($videos as $v) :
        $src = 'https://www.youtube-nocookie.com/embed/' . rawurlencode($v[1]) . '?autoplay=1' . ($v[2] ? '&start=' . (int) $v[2] : ''); ?>
        <figure class="wy-mod__video">
            <button type="button" class="wy-yt" data-src="<?php echo esc_url($src); ?>" aria-label="Смотреть: <?php echo esc_attr($v[0]); ?>" style="background-image:url('https://i.ytimg.com/vi/<?php echo esc_attr($v[1]); ?>/hqdefault.jpg')">
                <span class="wy-yt__play" aria-hidden="true">▶</span>
            </button>
            <figcaption><?php echo esc_html($v[0]); ?></figcaption>
        </figure>
    <?php endforeach; ?>
</div>

<h2>Отзывы и обсуждение</h2>
<ul>
    <li><a href="https://gamer-mods.ru/load/fallout_4/kvesty/shamanicall/147-1-0-16157" target="_blank" rel="noopener">Gamer-mods — оригинальная страница и комментарии</a> (в Украине сайт закрыт)</li>
    <li><a href="https://web.archive.org/web/2024/https://gamer-mods.ru/load/fallout_4/kvesty/shamanicall/147-1-0-16157" target="_blank" rel="noopener">Копия страницы в веб-архиве</a> — открывается везде</li>
</ul>

<script>
(function () {
  if (window.__wyYt) return;
  window.__wyYt = 1;
  document.addEventListener("click", function (e) {
    var b = e.target.closest && e.target.closest(".wy-yt");
    if (!b) return;
    var f = document.createElement("iframe");
    f.src = b.getAttribute("data-src");
    f.title = b.getAttribute("aria-label");
    f.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen";
    f.allowFullscreen = true;
    f.className = "wy-yt__frame";
    b.replaceWith(f);
  });
})();
</script>
