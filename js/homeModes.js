/* WalkingYog — вид главной страницы.
 *
 * Три вида, как слайды по горизонтали:
 *   light ←  full  → wide
 *   «Лёгкая»   «Полная»   «16:9»
 * full  — вертикальное видео 9:16 с эффектами (как было);
 * wide  — широкий экран 16:9 для ПК: ролик по центру, по бокам мягкая
 *         подсветка из цветов кадра (крошечный холст 32×18, без второго видео);
 * light — без видео: ролики не скачиваются, страница сразу с контентом.
 *
 * Поворот телефона набок сам включает 16:9, обратно — возвращает прежний вид.
 * На компьютере по умолчанию остаётся вертикальная «Полная».
 * Переключение: свайп по видео влево/вправо (палец или мышь), кнопки внизу
 * слева. Вертикальная прокрутка страницы свайпом не мешает. Выбор запоминается
 * в браузере гостя. Начальный вид ставит inline-скрипт в index.php.
 */
(function () {
  "use strict";

  var MODES = ["light", "full", "wide"];
  var LABEL = { light: "Лёгкая", full: "Полная", wide: "16:9" };
  var TITLE = {
    light: "Лёгкая: без видео, быстро",
    full: "Полная: видео с эффектами",
    wide: "16:9: широкий экран для компьютера"
  };
  var KEY = "wy_home_mode";
  var html = document.documentElement;

  function boot() {
    var box = document.getElementById("video-container");
    if (!box) return;
    var mode = MODES.indexOf(window.WY_HOME_MODE) >= 0 ? window.WY_HOME_MODE : "full";

    // ---- кнопки ----
    var bar = document.createElement("div");
    bar.className = "wy-modes";
    bar.setAttribute("role", "radiogroup");
    bar.setAttribute("aria-label", "Вид главной страницы");
    var buttons = {};
    MODES.forEach(function (m) {
      var b = document.createElement("button");
      b.type = "button";
      b.className = "wy-modes__btn";
      b.textContent = LABEL[m];
      b.title = TITLE[m];
      b.setAttribute("role", "radio");
      b.addEventListener("click", function () { set(m); });
      bar.appendChild(b);
      buttons[m] = b;
    });
    var toast = document.createElement("div");
    toast.className = "wy-modes__toast";
    toast.setAttribute("aria-live", "polite");
    document.body.appendChild(bar);
    document.body.appendChild(toast);

    // ---- подсветка для 16:9 ----
    var amb = document.createElement("canvas");
    amb.className = "wy-hd-ambient";
    amb.width = 32;
    amb.height = 18;
    amb.setAttribute("aria-hidden", "true");
    box.insertBefore(amb, box.firstChild);
    var ctx = amb.getContext("2d");

    function shownLayer() {
      var best = null;
      Array.prototype.forEach.call(box.querySelectorAll(".wy-hd-layer"), function (v) {
        if (v.style.opacity !== "1" || v.readyState < 2) return;
        if (!best || (+v.style.zIndex || 0) > (+best.style.zIndex || 0)) best = v;
      });
      if (best) return best;
      var pic = box.querySelector(".wy-home-poster");   // ролик не включён — цвета с картинки
      return pic && pic.complete && pic.naturalWidth ? pic : null;
    }
    setInterval(function () {
      if (mode !== "wide" || document.hidden || !ctx) return;
      var v = shownLayer();
      if (!v) return;
      try { ctx.drawImage(v, 0, 0, amb.width, amb.height); } catch (e) {}
    }, 250);

    // ---- переключение ----
    var toastTimer = null;
    function paint() {
      MODES.forEach(function (m) {
        buttons[m].classList.toggle("is-on", m === mode);
        buttons[m].setAttribute("aria-checked", m === mode ? "true" : "false");
      });
    }

    var reduced = !!(window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches);

    // «Поворот» кадра при смене 9:16 ↔ 16:9: контейнер разворачивается на 90°.
    function turn(from, to) {
      if (reduced || typeof box.animate !== "function") return;
      var toWide = to === "wide", fromWide = from === "wide";
      if (toWide === fromWide || from === "light" || to === "light") return;
      var deg = toWide ? -90 : 90;
      box.animate([
        { transform: "translate(-50%,-50%) rotate(" + deg + "deg) scale(.6)", opacity: 0.4 },
        { transform: "translate(-50%,-50%) rotate(0deg) scale(1)", opacity: 1 }
      ], { duration: 520, easing: "cubic-bezier(.2,.8,.2,1)" });
    }

    // save = false — смена от поворота телефона: выбор гостя не перезаписываем.
    function set(m, save) {
      if (MODES.indexOf(m) < 0 || m === mode) return;
      var from = mode;
      html.classList.remove("wy-mode-" + mode);
      mode = m;
      window.WY_HOME_MODE = m;
      html.classList.add("wy-mode-" + m);
      if (save !== false) {
        try { localStorage.setItem(KEY, m); } catch (e) {}
        rotated = false;
      }
      turn(from, m);

      if (m === "light") {
        if (window.wy_home_pause) window.wy_home_pause();
      } else {
        // сам повернулся телефон (save === false) — это не просьба качать ролики
        if (window.WY_HomeVideosStart && (save !== false || window.WY_HomeAutoplay)) window.WY_HomeVideosStart();
        if (window.wy_home_resume) window.wy_home_resume();
      }
      // размеры контейнера сменились — пересчитать слои видео и меню
      requestAnimationFrame(function () {
        if (window.wy_home_relayout) window.wy_home_relayout();
        window.dispatchEvent(new Event("resize"));
      });
      paint();
      toast.textContent = TITLE[m];
      toast.classList.add("is-on");
      clearTimeout(toastTimer);
      toastTimer = setTimeout(function () { toast.classList.remove("is-on"); }, 1600);
    }

    function step(dir) {
      var i = MODES.indexOf(mode) + dir;
      if (i >= 0 && i < MODES.length) set(MODES[i]);
    }

    // ---- свайп: палец/мышь влево — следующий вид (→ 16:9), вправо — к лёгкой ----
    function swipeable(el) {
      var sx = 0, sy = 0, id = null;
      el.addEventListener("pointerdown", function (e) {
        if (e.button > 0 || e.target.closest("button, a")) return;
        id = e.pointerId; sx = e.clientX; sy = e.clientY;
      });
      el.addEventListener("pointerup", function (e) {
        if (e.pointerId !== id) return;
        id = null;
        var dx = e.clientX - sx, dy = e.clientY - sy;
        if (Math.abs(dx) < 60 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
        step(dx < 0 ? 1 : -1);
      });
      el.addEventListener("pointercancel", function () { id = null; });
    }
    swipeable(box);
    swipeable(bar);

    // ---- поворот телефона/планшета: лёг набок — 16:9, встал обратно — прежний вид ----
    // На компьютере ничего само не меняется: по умолчанию остаётся вертикальная «Полная».
    var rotated = false, before = mode;
    var landscape = window.matchMedia && window.matchMedia("(orientation: landscape) and (max-height: 600px) and (pointer: coarse)");
    function onTurn() {
      if (!landscape) return;
      if (landscape.matches) {
        if (mode === "full") { before = mode; rotated = true; set("wide", false); }
      } else if (rotated) {
        rotated = false;
        set(before, false);
      }
    }
    if (landscape) {
      if (landscape.addEventListener) landscape.addEventListener("change", onTurn);
      else if (landscape.addListener) landscape.addListener(onTurn);
      onTurn();
    }

    paint();
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot);
  else boot();
})();
