/* WalkingYog — магические переходы между страницами.
 *
 * Ссылка, путь которой начинается с одного из WY_PORTAL.routes[].match
 * (или равен ему при exact: true),
 * открывается не сразу: поверх страницы играет короткий ролик (без звука),
 * а под ним грузится следующая страница. Ролик подгружается заранее, когда
 * курсор или палец оказывается на ссылке.
 *
 * Без ролика (сразу переход): клавиши Ctrl/Shift/⌘, ссылка в новой вкладке,
 * «меньше анимации» в системе, вид главной «Лёгкая».
 * Если ролик не начал играть за 0.9 с — показываем прелоадер и уходим.
 * full: true — ролик играет до конца (вход в Творческую лабораторию: в конце
 * ролика — её меню), нажатие или Esc пропускают; иначе ~2.6 с.
 */
(function () {
  "use strict";
  var cfg = window.WY_PORTAL || {};
  var routes = cfg.routes || [];
  if (!routes.length) return;

  var MAX_MS = 2600;   // столько играет ролик, потом открывается страница
  var reduced = !!(window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches);
  function lightMode() {
    try { return localStorage.getItem("wy_home_mode") === "light"; } catch (e) { return false; }
  }

  function routeFor(a) {
    if (!a || !a.href) return null;
    var url;
    try { url = new URL(a.href, location.href); } catch (e) { return null; }
    if (url.origin !== location.origin) return null;
    if (url.pathname === location.pathname && url.search === location.search) return null;
    for (var i = 0; i < routes.length; i++) {
      var r = routes[i], m = r.match;
      var hit = r.exact
        ? (url.pathname === m || url.pathname === m.replace(/\/$/, ""))
        : url.pathname.indexOf(m) === 0;
      if (hit) return { url: url.href, video: r.video, full: !!r.full };
    }
    return null;
  }

  // ---- заранее подгрузить ролик ----
  var warmed = {};
  function warm(video) {
    if (!video || warmed[video]) return;
    warmed[video] = true;
    var l = document.createElement("link");
    l.rel = "preload";
    l.as = "video";
    l.href = video;
    l.type = "video/mp4";
    document.head.appendChild(l);
  }
  function onIntent(e) {
    var a = e.target.closest && e.target.closest("a[href]");
    var r = routeFor(a);
    if (r) warm(r.video);
  }
  document.addEventListener("pointerover", onIntent, { passive: true });
  document.addEventListener("touchstart", onIntent, { passive: true });

  // ---- слой перехода ----
  var layer = null;
  function getLayer() {
    if (layer) return layer;
    layer = document.createElement("div");
    layer.className = "wy-portal";
    layer.setAttribute("aria-hidden", "true");
    layer.innerHTML = '<video class="wy-portal__video" muted playsinline preload="auto"></video>' +
      '<span class="wy-portal__skip">нажми, чтобы пропустить</span>' +
      (cfg.preloader ? '<img class="wy-portal__wait" alt="" src="' + cfg.preloader + '">' : "");
    document.body.appendChild(layer);
    return layer;
  }

  var going = false;
  function go(r) {
    if (going) return;
    going = true;
    var box = getLayer();
    var v = box.querySelector("video");
    var left = false;
    function leave() {
      if (left) return;
      left = true;
      location.href = r.url;
    }
    box.classList.add("is-on");
    // пока играет ролик, страница уже грузится
    var pf = document.createElement("link");
    pf.rel = "prefetch";
    pf.href = r.url;
    document.head.appendChild(pf);
    if (r.full) {
      // ролик целиком; нажатие или Esc — пропустить
      box.classList.add("is-full");
      box.addEventListener("pointerdown", leave, { once: true });
      document.addEventListener("keydown", function (e) { if (e.key === "Escape" || e.key === "Enter" || e.key === " ") leave(); });
    }
    v.src = r.video;
    var started = false;
    v.addEventListener("playing", function () {
      started = true;
      box.classList.add("is-playing");
      if (!r.full) setTimeout(leave, MAX_MS);
      else setTimeout(leave, 12000);   // страховка, если «ended» не придёт
    }, { once: true });
    v.addEventListener("ended", leave, { once: true });
    v.addEventListener("error", leave, { once: true });
    var p;
    try { p = v.play(); } catch (e) { p = null; }
    if (p && p.catch) p.catch(leave);
    setTimeout(function () {
      if (!started) {
        box.classList.add("is-waiting");
        setTimeout(leave, 400);
      }
    }, 900);
  }

  document.addEventListener("click", function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest && e.target.closest("a[href]");
    if (!a || (a.target && a.target !== "_self") || a.hasAttribute("download")) return;
    var r = routeFor(a);
    if (!r || reduced || lightMode()) return;
    e.preventDefault();
    go(r);
  });

  // назад из истории: страница из кэша — убрать слой
  window.addEventListener("pageshow", function (e) {
    if (e.persisted && layer) {
      layer.classList.remove("is-on", "is-playing", "is-waiting");
      going = false;
    }
  });
})();
