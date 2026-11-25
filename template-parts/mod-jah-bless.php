<?php
/*
 * Радио «Jah Bless» — зеркало страницы мода с gamer-mods.ru (в Украине тот
 * сайт закрыт). Текст автора (JahShaman), ссылки на скачивание, видео.
 * Чужие отзывы не копируем — ссылки на оригинальные обсуждения внизу.
 * Источник: снимок web.archive.org от 18.06.2026. Ссылки скачивания —
 * общая папка, автор перезаливает в неё архив, поэтому адреса не меняются.
 */
defined('ABSPATH') || exit;

$img = get_stylesheet_directory_uri() . '/images/';
$up  = 'https://walkingyog.com/wp-content/uploads/';

// Порядок = приоритет. Первая кнопка — главная (зелёная).
// Пустая ссылка — кнопка не показывается.
$downloads = [
    ['Bethesda.net', 'Jah Bless Reggae Radio — Full Edition', 'https://creations.bethesda.net/en/fallout4/details/302db235-4da2-4979-8778-5538afc87815/Jah_Bless_Reggae_Radio__Full_Edition_Fallout_4'],
    ['Google Drive', 'Full Edition, 700+ МБ, зеркало', 'https://drive.google.com/file/d/1N19YL4fmyLp1xQn7GOPwZMPl_6s3gMhY/view?usp=drive_link'],
    ['Яндекс Диск', 'Full Edition, зеркало', 'https://disk.yandex.ru/d/ucldnOOj-3XTnw'],
];
$downloads = array_values(array_filter($downloads, static function ($d) { return $d[2] !== ''; }));

// подпись => id ролика YouTube (+ секунда начала)
$videos = [
    ['Звёзды, ночь, красота — трек 59 заменён (он и застревал)', 'oxlJKK9B1q0', 0],
    ['Обычные расклады по утру', '4bBQwxgqBHs', 0],
    ['Тест мода 1.14b в игре. 60 трек — старая версия', 'HnIDRzKc0-o', 0],
    ['Jah Alien & JahBot', 'iHgvY_EEs9k', 23],
    ['Верстак', 'l9HFcf7SbSw', 0],
    ['JahBot Addon', 'utqKfkP2KMc', 13],
    ['Бета-тест Jah Bless Radio с лором', 'FfC042sqc9c', 0],
    ['7 трек — тестирование с названием «Радио Jah Bless»', 'Q0rRhK_pD9Q', 0],
    ['Альфа-тестирование первой версии', 'y7gBNW-ACzM', 0],
    ['Старая версия 25 трека', '0INyFRebnt4', 0],
    ['Фикс залипания 44 трека', 'LjW3nQ1pESg', 10],
    ['Видео мода', 'wpErsBXzv7U', 0],
    ['Видео мода', 'IGo7aSNRYd0', 0],
];
?>
<div class="wy-mod__hero">
    <img class="wy-mod__cover" src="<?php echo esc_url($img . 'jahbless-cover.webp'); ?>" alt="Радио Jah Bless — Fallout 4" width="742" height="662">
    <div>
        <p class="wy-mod__kicker">Fallout 4 · звук и озвучка · версия 1.32b · 700+ МБ</p>
        <p class="wy-mod__lead">Радио с живым ведущим: Roots Reggae, Dub, притчи, растаманские сказки… Свободно от мата, и не было его тут никогда. Версия на 19+ часов. <strong>Full Edition.</strong></p>
        <ul class="wy-mod__facts">
            <li><strong>Автор:</strong> JahShaman</li>
            <li><strong>Частота в Пип-бое:</strong> 101,55</li>
            <li><strong>Язык:</strong> русский, английский, украинский, International. Голос ведущего в основном на русском, треки на разных языках</li>
            <li><strong>Требования:</strong> Fallout 4 (работает и с новой, и со старой версией)</li>
        </ul>
        <div class="wy-mod__downloads">
            <?php foreach ($downloads as $d) : ?>
                <a class="wy-mod__dl" href="<?php echo esc_url($d[2]); ?>" target="_blank" rel="noopener">
                    <span class="wy-mod__dl-name">⬇ <?php echo esc_html($d[0]); ?></span>
                    <span class="wy-mod__dl-note"><?php echo esc_html($d[1]); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<section class="wy-mod__block">
    <h2>Что нового</h2>
    <a class="wy-mod__pic wy-mod__pic--right" href="<?php echo esc_url($up . '2024/09/Sweetness.jpg'); ?>" target="_blank" rel="noopener"><img src="<?php echo esc_url($up . '2024/09/Sweetness.jpg'); ?>" alt="It’s 420 Somewhere" width="1024" height="1024" loading="lazy"></a>
    <p>Ребалансировал второе радио — <a href="<?php echo esc_url(home_url('/creative-lab/gameplay/fallout-4-shamanicall/')); ?>"><strong>ShamanICall / Зов шамана</strong></a>.</p>
    <p>Предупреждаю: при прослушивании возможны эмоциональные всплески смеха, рекомендация — отпускать.</p>
    <p>Обновление 26.09.24: перезалил (17 трек), лучше везде перезакачать. Плюс несколько новых обновлений Jah Bless.</p>
    <p>Любителям саундтрека Невады Country Roads — «West JahMaker» Ж8=D понравится )) Медитация, кому сказать: «Как дела?»</p>
    <p>Берегите ушки: поднял звук на 4 dB. Тесты — <a href="https://www.twitch.tv/walkingyog" target="_blank" rel="noopener">на Твиче</a>.</p>
    <p>Ещё появилось радио <strong>Wisdom</strong> — с включением разгадываю головоломку CK. Может, есть идеи?</p>
</section>

<section class="wy-mod__block">
    <a class="wy-mod__pic wy-mod__pic--left" href="<?php echo esc_url($up . '2024/08/photo_2024-08-22_20-09-56.jpg'); ?>" target="_blank" rel="noopener"><img src="<?php echo esc_url($up . '2024/08/photo_2024-08-22_20-09-56.jpg'); ?>" alt="История регги: от Mento и Ska до Dub и Roots" width="970" height="1280" loading="lazy"></a>
    <p>Для тех, кто успел скачать версию JahBlessRadio 1.0b: <em>Automatron EyeBot Companions (v1.6a)</em> пока без изменений. Это отдельный компаньон, совместимый с радио: бот создаётся на станке роботов.</p>
    <p>Работает и с новой версией Fallout 4, и со старой. Качество 96 кб, расширение xwm внутри, оптимизировано под Пип-бой. <strong>Частота 101,55.</strong></p>
    <p class="wy-mod__note">Используются сторонние треки — только для частного некоммерческого использования. Babylon control possible )</p>
    <p class="wy-mod__note">Файл в папке постоянно обновляю: смотри размер — если стал больше, значит, добавилось вкусного звуко-веса. По ссылкам расшарена папка, в которую я перезаписываю архив JahBlessRadio.7z, чтобы путь не менялся при каждом обновлении.</p>


    <h2>Установка</h2>
    <ol>
        <li>Скачать архив 7z и установить через менеджер модов, активировать. Или распаковать в папку Data и подключить в плагинах <code>JahBlessRadio.esp</code>.</li>
        <li><em>Automatron EyeBot Companions (v1.6a)</em> подключается до радио — тогда текущее радио в верстаке роботов будет Jah Bless. Внутри мода есть скрипт для Глазобота на нужную частоту.</li>
    </ol>
</section>

<a class="wy-mod__pic wy-mod__pic--wide" href="<?php echo esc_url($up . '2024/04/420.jpg'); ?>" target="_blank" rel="noopener"><img src="<?php echo esc_url($up . '2024/04/420.jpg'); ?>" alt="4:20 · 2024" width="1280" height="528" loading="lazy"></a>

<h2>Если ничего не звучит</h2>
<p>Обычно у всех всё нормально даже без FOSE. Если ничего не звучит — надо подождать… Если не помогло:</p>
<ul>
    <li>Перезапуск мода командами в консоли: <code>StopQuest JahBlessRadioQuest</code>, затем <code>StartQuest JahBlessRadioQuest</code>.</li>
    <li>Залип трек или тишина — выключить радио в Пип-бое и прыгнуть по карте.</li>
    <li>Крайний случай: загрузить игру без мода JahBlessRadio, сохраниться, ещё раз загрузиться и сохраниться. Потом включить мод и загрузить это сохранение — записи о моде обнуляются, и он работает с чистого листа.</li>
    <li>Если игре не видна папка Sound: в <code>Documents/My Games/Fallout4/Fallout4Custom.ini</code> (или Fallout4.ini) добавить строку <code>sResourceDataDirsFinal=STRINGS\, SOUND\</code>. Я предпочитаю отдельный Fallout4Custom.ini.</li>
</ul>
<p>Мод сделан совместно с <strong>LEXA</strong> (Ёжик в тумане) — спасибо ему за основу шафла.</p>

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
<p>Отзывы игроков живут на страницах, где мод опубликован, — переносить чужие комментарии сюда не будем:</p>
<ul>
    <li><a href="https://gamer-mods.ru/load/fallout_4/zvuki/radio_jah_bless/145-1-0-15733" target="_blank" rel="noopener">Gamer-mods — оригинальная страница и 45 комментариев</a> (в Украине сайт закрыт)</li>
    <li><a href="https://web.archive.org/web/2026/https://gamer-mods.ru/load/fallout_4/zvuki/radio_jah_bless/145-1-0-15733" target="_blank" rel="noopener">Копия страницы gamer-mods в веб-архиве</a> — открывается везде</li>
</ul>

<script>
/* Видео грузится только по нажатию: страница остаётся лёгкой. */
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
