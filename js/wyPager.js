/* Листание между занятиями (йога ‹ › танцы).
 * Свайп по странице влево — следующее занятие, вправо — предыдущее.
 * Стрелки ‹ › по краям делают то же по клику. Страница уезжает в сторону свайпа.
 * Вертикальная прокрутка и карта свайпом не задеваются. */
(function () {
  "use strict";
  var root = document.querySelector("[data-wy-pager]");
  if (!root) return;
  var prev = root.querySelector(".wy-pager__arrow--prev");
  var next = root.querySelector(".wy-pager__arrow--next");
  var going = false;

  function go(link, dir) {
    if (!link || going) return;
    going = true;
    root.classList.add(dir === "next" ? "is-leaving-left" : "is-leaving-right");
    setTimeout(function () { location.href = link.href; }, 260);
  }

  [prev, next].forEach(function (a) {
    if (!a) return;
    a.addEventListener("click", function (e) {
      if (e.ctrlKey || e.metaKey || e.shiftKey) return;
      e.preventDefault();
      go(a, a.getAttribute("data-dir"));
    });
  });

  var sx = 0, sy = 0, id = null;
  root.addEventListener("pointerdown", function (e) {
    if (e.button > 0 || e.target.closest("a, button, iframe, .wy-yoga__map, input, textarea")) return;
    id = e.pointerId; sx = e.clientX; sy = e.clientY;
  });
  root.addEventListener("pointerup", function (e) {
    if (e.pointerId !== id) return;
    id = null;
    var dx = e.clientX - sx, dy = e.clientY - sy;
    if (Math.abs(dx) < 70 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
    if (dx < 0) go(next, "next"); else go(prev, "prev");
  });
  root.addEventListener("pointercancel", function () { id = null; });

  document.addEventListener("keydown", function (e) {
    if (e.target.closest && e.target.closest("input, textarea")) return;
    if (e.key === "ArrowRight") go(next, "next");
    else if (e.key === "ArrowLeft") go(prev, "prev");
  });

  window.addEventListener("pageshow", function (e) {
    if (e.persisted) { going = false; root.classList.remove("is-leaving-left", "is-leaving-right"); }
  });
})();
