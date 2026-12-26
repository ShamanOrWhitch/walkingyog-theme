/* Ближайшее занятие: «сегодня в 18:00», «завтра в 19:30», «в среду в 19:30».
 * Считается в браузере по киевскому времени: страница может лежать в кэше.
 * Без скрипта остаётся обычное расписание. Данные — wy_next_tag() в inc/classes.php. */
(function () {
  "use strict";
  var WORDS = {
    ru: { now: "сегодня", next: "завтра", at: " в ", days: ["", "в понедельник", "во вторник", "в среду", "в четверг", "в пятницу", "в субботу", "в воскресенье"] },
    uk: { now: "сьогодні", next: "завтра", at: " о ", days: ["", "у понеділок", "у вівторок", "у середу", "у четвер", "у п’ятницю", "у суботу", "у неділю"] }
  };

  /* день недели (1 — понедельник) и минуты от полуночи в Киеве */
  function kyiv(date) {
    var p = {};
    // Europe/Kiev, а не Kyiv: новое имя старые браузеры не знают
    new Intl.DateTimeFormat("en-US", { timeZone: "Europe/Kiev", weekday: "short", hour: "2-digit", minute: "2-digit", hourCycle: "h23" })
      .formatToParts(date).forEach(function (x) { p[x.type] = x.value; });
    return {
      day: ["", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"].indexOf(p.weekday),
      min: (+p.hour % 24) * 60 + +p.minute
    };
  }

  /* slots: [{name, days: [3, 5], time: "18:00"}] → ближайшее {name, time, day, wait, left} */
  function find(slots, now) {
    var best = null;
    slots.forEach(function (s) {
      var hm = s.time.split(":"), start = +hm[0] * 60 + +hm[1];
      s.days.forEach(function (d) {
        var wait = (d - now.day + 7) % 7;
        if (wait === 0 && start <= now.min) wait = 7;
        var left = wait * 1440 + start - now.min;
        if (!best || left < best.left) best = { name: s.name, time: s.time, day: d, wait: wait, left: left };
      });
    });
    return best;
  }

  function say(n, lang) {
    var w = WORDS[lang] || WORDS.ru;
    return (n.wait === 0 ? w.now : n.wait === 1 ? w.next : w.days[n.day]) + w.at + n.time;
  }

  function paint() {
    var now;
    try { now = kyiv(new Date()); } catch (e) { return; }
    if (now.day < 1) return;
    document.querySelectorAll("[data-wy-next]").forEach(function (el) {
      var n;
      try { n = find(JSON.parse(el.getAttribute("data-wy-next")), now); } catch (e) { return; }
      if (!n) return;
      var text = say(n, el.getAttribute("data-lang"));
      el.textContent = el.hasAttribute("data-name") ? n.name + " · " + text : text.charAt(0).toUpperCase() + text.slice(1);
      el.classList.toggle("is-today", n.wait === 0);
      el.hidden = false;
    });
  }

  window.WY_Next = { kyiv: kyiv, find: find, say: say };
  paint();
  setInterval(paint, 60000);
  document.addEventListener("visibilitychange", function () { if (!document.hidden) paint(); });
})();
