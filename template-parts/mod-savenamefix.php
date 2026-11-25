<?php
/*
 * FO4 SaveNameFix — плагин F4SE против вылетов из-за имён сохранений.
 * Источник: README репозитория github.com/ShamanOrWhitch/FO4-SaveNameFix.
 * Мод ещё в тесте — это сказано на странице.
 */
defined('ABSPATH') || exit;

$downloads = [
    ['GitHub', 'FO4SaveNameFix.zip, релиз v1', 'https://github.com/ShamanOrWhitch/FO4-SaveNameFix/releases/download/v1/FO4SaveNameFix.zip'],
];
?>
<div class="wy-mod__hero wy-mod__hero--text">
    <div>
        <p class="wy-mod__kicker">Fallout 4 · плагин F4SE · v1 · <span class="wy-mod__beta">в тесте</span></p>
        <p class="wy-mod__lead">Патч от вылетов из-за имён сохранений. В русской версии игра даёт файлам сохранений длинные имена с «хвостом» <code>SM…</code>, и на них Fallout 4 падает при запуске. Плагин срезает хвост — сохранения получают короткие имена.</p>
        <div class="wy-mod__rename">
            <p><strong>Было:</strong> <code>Exitsave0_00000000SM4A4168436F7265_Commonwealth_000311_20260825000949_4_2.f4se</code></p>
            <p><strong>Стало:</strong> <code>Exitsave0.f4se</code></p>
        </div>
        <p>То же для <code>.fos</code>, <code>Autosave2</code>, <code>Autosave3</code>. Новые сохранения сразу пишутся как <code>Exitsave0.fos</code> и <code>Autosave1.fos</code>. Радио Jah Bless патч не трогает.</p>
        <div class="wy-mod__downloads">
            <?php foreach ($downloads as $d) : ?>
                <a class="wy-mod__dl" href="<?php echo esc_url($d[2]); ?>">
                    <span class="wy-mod__dl-name">⬇ <?php echo esc_html($d[0]); ?></span>
                    <span class="wy-mod__dl-note"><?php echo esc_html($d[1]); ?></span>
                </a>
            <?php endforeach; ?>
            <a class="wy-mod__dl" href="https://github.com/ShamanOrWhitch/FO4-SaveNameFix" target="_blank" rel="noopener">
                <span class="wy-mod__dl-name">Исходники</span>
                <span class="wy-mod__dl-note">репозиторий на GitHub</span>
            </a>
        </div>
    </div>
</div>

<section class="wy-mod__block">
    <h2>Требования</h2>
    <p>Fallout 4 и F4SE 0.7.x под твою версию игры (1.11.240). Батник не нужен: игру поднимает <code>f4se_loader.exe</code>, он сам грузит плагин.</p>

    <h2>Куда класть</h2>
    <ol>
        <li>Скачать <code>FO4SaveNameFix.zip</code>.</li>
        <li>Открыть папку, где лежит <code>Fallout4.exe</code> (это не «Документы»).</li>
        <li>Скопировать туда папку <code>Data</code> из архива. Должно получиться <code>Data\F4SE\Plugins\FO4SaveNameFix.dll</code>.</li>
        <li>Запускать игру через <code>f4se_loader.exe</code> в той же папке — не через лаунчер Bethesda и не через батник.</li>
    </ol>
    <p>Сохранения лежат в <code>Документы\My Games\Fallout4\Saves</code>, а игра — в другой папке: плагин стоит рядом с игрой и оттуда правит файлы в Документах. После входа в главное меню хвост <code>SM</code> у сохранений уже срезан.</p>

    <h2>Проверить</h2>
    <p>Лог: <code>Документы\My Games\Fallout4\F4SE\FO4SaveNameFix.log</code>.</p>
    <p class="wy-mod__note">Мод ещё тестируется. Сделай копию папки Saves перед первым запуском. О проблемах — пиши, буду чинить.</p>
</section>
