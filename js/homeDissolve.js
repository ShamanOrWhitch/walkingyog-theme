/* WalkingYog — смена роликов на главной.
 *
 * Между переходами ролик играет обычным <video>: браузер декодирует его
 * аппаратно, WebGL не работает вообще. Переход выбирается случайно:
 * лёгкие CSS-переходы (fade, slide, zoom, iris, wipe) и иногда фрактальный
 * разлёт плоскости на Three.js — его частота задана в профиле устройства
 * (detectProfile: ПК 20%, планшет 10%, телефон 0%) и видеочипе (detectGpu:
 * дискретная NVIDIA/AMD — полный разлёт; сильная встройка — реже и легче;
 * Intel HD/UHD, мобильные и программный рендер — разлёта нет).
 * Three.js и GSAP подгружаются лишь тогда, когда разлёт впервые нужен.
 * Если разлёт идёт медленно (кадр дольше ~34 мс), он выключается до конца визита.
 *
 * Сборка всегда идёт в СЛЕДУЮЩИЙ ролик, и переход не стартует, пока
 * следующий ролик не загружен и не дал живой кадр.
 */
(function () {
  "use strict";

  // Геометрия старой WebGL-сцены: плоскость 80×125 перед камерой fov 45 на z=150.
  // Видео-слои повторяют её кадрирование, чтобы разлёт и обычный ролик совпадали.
  var CAM_Z = 150, FOV = 45, PLANE_W = 80, PLANE_H = 125;
  var VIS_H = 2 * CAM_Z * Math.tan(FOV / 2 * Math.PI / 180);

  var SIMPLE = ["fade", "slide", "zoom", "iris", "wipe"];

  /* Видеочип по имени из WebGL (WEBGL_debug_renderer_info).
   * tier: "high" — дискретная NVIDIA / AMD; "mid" — сильная встройка
   * (Intel Iris Xe / Arc, AMD Radeon Graphics / Vega в процессоре, Apple M);
   * "low" — слабая встройка, мобильные и программный рендер; "unknown" —
   * браузер имя скрыл (тогда решают ядра и память).
   * Контекст временный: после чтения сразу освобождается. */
  function detectGpu() {
    var info = { vendor: "", renderer: "", tier: "unknown", software: false };
    try {
      var c = document.createElement("canvas");
      var gl = c.getContext("webgl", { powerPreference: "high-performance", failIfMajorPerformanceCaveat: false }) || c.getContext("experimental-webgl");
      if (!gl) { info.tier = "low"; info.software = true; return info; }
      var ext = gl.getExtension("WEBGL_debug_renderer_info");
      info.vendor = String(ext ? gl.getParameter(ext.UNMASKED_VENDOR_WEBGL) : gl.getParameter(gl.VENDOR) || "");
      info.renderer = String(ext ? gl.getParameter(ext.UNMASKED_RENDERER_WEBGL) : gl.getParameter(gl.RENDERER) || "");
      var lose = gl.getExtension("WEBGL_lose_context");
      if (lose) lose.loseContext();
    } catch (e) {
      return info;
    }
    var r = (info.renderer + " " + info.vendor).toLowerCase();
    if (/swiftshader|llvmpipe|softpipe|software|microsoft basic render/.test(r)) {
      info.tier = "low"; info.software = true;
    } else if (/geforce|rtx|gtx|quadro|tesla|nvidia/.test(r)) {
      // мобильные GeForce MX — уровень встройки
      info.tier = /\bmx\s?\d{3}/.test(r) ? "mid" : "high";
    } else if (/radeon/.test(r)) {
      // "Radeon(TM) Graphics", "Vega 8" и т.п. — встройка в процессоре
      info.tier = /radeon\s*(\(tm\)\s*)?(graphics|vega)|vega\s?\d+\b|\d{3,4}m\b/.test(r) && !/\brx\b|\bpro\b|r9|r7/.test(r) ? "mid" : "high";
    } else if (/apple m\d|apple gpu/.test(r)) {
      info.tier = "mid";
    } else if (/iris|arc\b|intel.*arc/.test(r)) {
      info.tier = /arc/.test(r) ? "high" : "mid";
    } else if (/intel|hd graphics|uhd graphics|mali|adreno|powervr|videocore|tegra/.test(r)) {
      info.tier = "low";
    }
    return info;
  }

  function detectProfile() {
    var ua = navigator.userAgent || "";
    var w = Math.min(window.innerWidth || 1280, (window.screen && window.screen.width) || 1280);
    var touch = (navigator.maxTouchPoints || 0) > 0;
    var phone = /iPhone|iPod|Android.+Mobile|Windows Phone|IEMobile|BlackBerry/i.test(ua) || (touch && w <= 760);
    var tablet = !phone && (/iPad|Tablet/i.test(ua) || (/Android/i.test(ua) && !/Mobile/i.test(ua)) || (touch && w > 760 && w <= 1180));
    // Слабое железо и «меньше анимации» в системе — разлёт не включаем совсем.
    var cores = navigator.hardwareConcurrency || 0;
    var memory = navigator.deviceMemory || 0;
    var lowPower = !!((cores && cores <= 4) || (memory && memory <= 4));
    var reduced = !!(window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches);

    // Сетка, амплитуда и DPR — исходные профили темы, без изменений:
    // десктоп сохраняет сетку 40×70, реже только на телефоне и планшете.
    // fractalChance — как часто вместо лёгкого перехода выпадает разлёт.
    var p;
    if (phone) {
      p = { name: "phone", segX: 24, segY: 42, amplitude: 64, pixelRatioCap: 1.25, antialias: false, fractalChance: 0 };
    } else if (tablet) {
      p = { name: "tablet", segX: 32, segY: 56, amplitude: 72, pixelRatioCap: 1.5, antialias: false, fractalChance: 0.1 };
    } else {
      p = { name: "desktop", segX: 40, segY: 70, amplitude: 80, pixelRatioCap: 2, antialias: true, fractalChance: 0.2 };
    }
    // Главное условие для разлёта — видеочип.
    var gpu = detectGpu();
    p.gpu = gpu.renderer || "unknown";
    p.gpuTier = gpu.tier;
    if (gpu.tier === "low") {
      lowPower = true;                       // слабая встройка / программный рендер
    } else if (gpu.tier === "high") {
      lowPower = false;                      // дискретная NVIDIA / AMD: ядра и память не важны
    } else if (gpu.tier === "mid" && p.name === "desktop") {
      // сильная встройка: разлёт реже и легче
      p.fractalChance = 0.1;
      p.pixelRatioCap = 1.25;
      p.antialias = false;
      p.segX = 32;
      p.segY = 56;
    }
    p.lowPower = lowPower;
    p.reduced = reduced;
    return p;
  }

  var scriptCache = {};
  function loadScript(src) {
    if (!src) return Promise.reject(new Error("no src"));
    if (!scriptCache[src]) {
      scriptCache[src] = new Promise(function (resolve, reject) {
        var s = document.createElement("script");
        s.src = src;
        s.async = true;
        s.onload = resolve;
        s.onerror = reject;
        document.head.appendChild(s);
      });
    }
    return scriptCache[src];
  }

  function makeLayer(container, before) {
    var v = document.createElement("video");
    v.className = "wy-hd-layer";
    v.muted = true;
    v.defaultMuted = true;
    v.playsInline = true;
    v.setAttribute("playsinline", "");
    v.setAttribute("webkit-playsinline", "");
    v.setAttribute("aria-hidden", "true");
    v.loop = true;
    v.preload = "auto";
    v.crossOrigin = "anonymous";
    v.setAttribute("crossorigin", "anonymous");
    // Не display:none: невидимый слой держим через opacity, чтобы кадры декодировались.
    v.style.cssText = "position:absolute;object-fit:fill;opacity:0;z-index:1;pointer-events:none;will-change:opacity,transform;";
    container.insertBefore(v, before);
    return v;
  }

  function waitForFrame(video, timeout) {
    timeout = timeout || 10000;
    return new Promise(function (resolve) {
      var finished = false;
      function done(ok) {
        if (finished) return;
        finished = true;
        resolve(!!ok);
      }
      var timer = setTimeout(function () { done(video.readyState >= 2); }, timeout);
      function armed() {
        var p;
        try { p = video.play(); } catch (e) { p = null; }
        var after = function () {
          if (video.readyState < 2) {
            video.addEventListener("loadeddata", function () { clearTimeout(timer); done(true); }, { once: true });
            return;
          }
          if (typeof video.requestVideoFrameCallback === "function") {
            video.requestVideoFrameCallback(function () { clearTimeout(timer); done(true); });
          } else {
            clearTimeout(timer);
            requestAnimationFrame(function () { done(true); });
          }
        };
        if (p && typeof p.then === "function") p.then(after).catch(after);
        else after();
      }
      if (video.readyState >= 2) armed();
      else {
        video.addEventListener("canplay", armed, { once: true });
        video.addEventListener("error", function () { clearTimeout(timer); done(false); }, { once: true });
      }
    });
  }

  function play(video) {
    var p;
    try { p = video.play(); } catch (e) { p = null; }
    if (p && typeof p.catch === "function") p.catch(function () {});
  }

  window.WY_HomeDissolve_Start = function (opts) {
    opts = opts || {};
    var videos = (opts.videos || []).filter(Boolean);
    var canvas = document.getElementById(opts.canvasId || "dissolve-canvas");
    if (!canvas || !videos.length) return;
    var container = canvas.parentElement;
    if (getComputedStyle(container).position === "static") container.style.position = "relative";

    var profile = detectProfile();
    var fractalChance = opts.fractalChance != null ? opts.fractalChance : profile.fractalChance;
    var fractalAllowed = opts.fractal !== false && !profile.lowPower && !profile.reduced && fractalChance > 0;
    var libs = opts.libs || {};

    canvas.style.position = "absolute";
    canvas.style.inset = "0";
    canvas.style.width = "100%";
    canvas.style.height = "100%";
    canvas.style.zIndex = "3";
    canvas.style.opacity = "0";
    canvas.style.pointerEvents = "none";

    var layers = [makeLayer(container, canvas), makeLayer(container, canvas)];
    var slotClip = [-1, -1];
    var shown = 0;
    var currentIndex = 0;
    var phase = "boot";
    var lastKind = "";
    var busy = false;
    var paused = false;   // лёгкий вид главной: ролики стоят, переходов нет

    function fitLayers() {
      // clientWidth/Height — без transform: во время поворота рамки rect врёт
      var r = { width: container.clientWidth, height: container.clientHeight };
      var aspect = r.width / Math.max(1, r.height);
      var w = PLANE_W / (VIS_H * aspect) * 100;
      var h = PLANE_H / VIS_H * 100;
      layers.forEach(function (v) {
        v.style.width = w.toFixed(3) + "%";
        v.style.height = h.toFixed(3) + "%";
        v.style.left = ((100 - w) / 2).toFixed(3) + "%";
        v.style.top = ((100 - h) / 2).toFixed(3) + "%";
      });
    }
    fitLayers();
    window.addEventListener("resize", fitLayers, { passive: true });

    function publish() {
      var next = layers[1 - shown];
      window.WY_DISSOLVE_STATE = {
        phase: phase,
        kind: lastKind,
        profile: profile.name,
        lowPower: profile.lowPower,
        gpu: profile.gpu,
        gpuTier: profile.gpuTier,
        fractalAllowed: fractalAllowed,
        currentIndex: currentIndex,
        shownSlot: shown,
        clipCount: videos.length,
        nextIndex: (currentIndex + 1) % videos.length,
        nextReadyState: next.readyState,
        nextTime: next.currentTime || 0,
        nextPaused: next.paused,
        shownTime: layers[shown].currentTime || 0,
        shownReady: layers[shown].readyState,
        shownPaused: layers[shown].paused,
        webgl: !!fx
      };
    }

    function ensureSlot(slot, index, hold) {
      var v = layers[slot];
      var src = videos[index];
      if (slotClip[slot] !== index || v.getAttribute("src") !== src || v.error) {   // v.error: прошлая загрузка сорвалась
        slotClip[slot] = index;
        try { v.pause(); } catch (e) {}
        v.src = src;
        v.load();
      } else if (v.readyState >= 2 && (hold ? v.paused : !v.paused)) {
        return Promise.resolve(true);
      }
      return waitForFrame(v).then(function (ok) {
        if (ok && hold) {
          try { v.pause(); } catch (e) {}
          try { v.currentTime = 0; } catch (e2) {}
        }
        return ok;
      });
    }

    function pickKind() {
      if (profile.reduced) return "fade";
      if (fractalAllowed && lastKind !== "fractal" && Math.random() < fractalChance) return "fractal";
      var pool = SIMPLE.filter(function (k) { return k !== lastKind; });
      return pool[Math.floor(Math.random() * pool.length)];
    }

    // ---------- лёгкие переходы: только opacity / transform / clip-path ----------

    function simpleFrames(kind) {
      var dir = Math.random() < 0.5 ? 1 : -1;
      switch (kind) {
        case "slide":
          return {
            dur: 1100, ease: "cubic-bezier(.2,.7,.2,1)",
            next: [{ opacity: 1, transform: "translateX(" + (100 * dir) + "%)" }, { opacity: 1, transform: "translateX(0)" }],
            cur: [{ transform: "translateX(0)", opacity: 1 }, { transform: "translateX(" + (-35 * dir) + "%)", opacity: 0.35 }]
          };
        case "zoom":
          return {
            dur: 1300, ease: "ease-out",
            next: [{ opacity: 0, transform: "scale(1.14)" }, { opacity: 1, transform: "scale(1)" }],
            cur: [{ transform: "scale(1)" }, { transform: "scale(.94)" }]
          };
        case "iris":
          return {
            dur: 1200, ease: "cubic-bezier(.4,0,.2,1)",
            next: [{ opacity: 1, clipPath: "circle(0% at 50% 42%)" }, { opacity: 1, clipPath: "circle(100% at 50% 42%)" }],
            cur: null
          };
        case "wipe":
          return {
            dur: 1000, ease: "cubic-bezier(.4,0,.2,1)",
            next: dir > 0
              ? [{ opacity: 1, clipPath: "inset(100% 0 0 0)" }, { opacity: 1, clipPath: "inset(0 0 0 0)" }]
              : [{ opacity: 1, clipPath: "inset(0 0 100% 0)" }, { opacity: 1, clipPath: "inset(0 0 0 0)" }],
            cur: null
          };
        default:
          return {
            dur: 1400, ease: "ease-in-out",
            next: [{ opacity: 0 }, { opacity: 1 }],
            cur: null
          };
      }
    }

    function runSimple(kind, curV, nextV) {
      var f = simpleFrames(kind);
      curV.style.zIndex = "1";
      nextV.style.zIndex = "2";
      if (typeof nextV.animate !== "function") {
        nextV.style.opacity = "1";
        return Promise.resolve();
      }
      var anims = [nextV.animate(f.next, { duration: f.dur, easing: f.ease, fill: "both" })];
      if (f.cur) anims.push(curV.animate(f.cur, { duration: f.dur, easing: f.ease, fill: "both" }));
      return Promise.all(anims.map(function (a) { return a.finished.catch(function () {}); })).then(function () {
        nextV.style.opacity = "1";
        anims.forEach(function (a) { try { a.cancel(); } catch (e) {} });
      });
    }

    // ---------- фрактальный разлёт (Three.js), создаётся по требованию ----------

    var fx = null;

    function ensureFractal() {
      if (fx) return Promise.resolve(fx);
      var need = [];
      if (typeof THREE === "undefined") need.push(loadScript(libs.three));
      if (typeof gsap === "undefined") need.push(loadScript(libs.gsap));
      return Promise.all(need).then(function () {
        if (typeof THREE === "undefined" || typeof gsap === "undefined") throw new Error("libs missing");
        var renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: profile.antialias, powerPreference: "high-performance" });
        var scene = new THREE.Scene();
        var camera = new THREE.PerspectiveCamera(FOV, 1, 0.1, 1000);
        camera.position.z = CAM_Z;
        var geo = new THREE.PlaneGeometry(PLANE_W, PLANE_H, profile.segX, profile.segY);
        var mat = new THREE.MeshBasicMaterial({ transparent: true, opacity: 1, side: THREE.DoubleSide });
        scene.add(new THREE.Mesh(geo, mat));
        var pos = geo.attributes.position;
        var orig = new Float32Array(pos.array);
        var textures = layers.map(function (v) {
          var t = new THREE.VideoTexture(v);
          t.minFilter = THREE.LinearFilter;
          t.magFilter = THREE.LinearFilter;
          t.generateMipmaps = false;
          return t;
        });
        fx = { renderer: renderer, scene: scene, camera: camera, mat: mat, pos: pos, orig: orig, textures: textures };
        return fx;
      });
    }

    // Цель — не ниже 45 кадров/с. Уровень 0 — максимум профиля; если разлёт
    // не держит 45 fps, следующий идёт с чёткостью 1.0, затем разлёт выключается.
    var FRAME_BUDGET = 1000 / 45;
    var fxQuality = 0;

    function runFractal(curSlot, nextSlot) {
      return ensureFractal().then(function (f) {
        var rect = { width: container.clientWidth, height: container.clientHeight };
        var dprCap = fxQuality === 0 ? profile.pixelRatioCap : 1;
        f.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, dprCap));
        f.renderer.setSize(Math.max(1, rect.width), Math.max(1, rect.height), false);
        f.camera.aspect = rect.width / Math.max(1, rect.height);
        f.camera.updateProjectionMatrix();

        var curV = layers[curSlot], nextV = layers[nextSlot];
        var pos = f.pos.array, orig = f.orig;
        var offsets = new Float32Array(orig.length);
        for (var n = 0; n < offsets.length; n++) offsets[n] = (Math.random() - 0.5) * profile.amplitude;
        function spread(t) {
          for (var k = 0; k < pos.length; k++) pos[k] = orig[k] + offsets[k] * t;
          f.pos.needsUpdate = true;
        }

        spread(0);
        f.mat.map = f.textures[curSlot];
        f.mat.opacity = 1;
        f.mat.needsUpdate = true;

        // кадры считаем, чтобы выключить разлёт на слабом железе
        var running = true, frames = 0, slow = 0, last = performance.now();
        (function loop(now) {
          if (!running) return;
          requestAnimationFrame(loop);
          // скрытая вкладка сама душит кадры — такие не считаем
          if (now && document.visibilityState === "visible") {
            var dt = now - last;
            if (dt < 1000) {
              frames++;
              if (dt > FRAME_BUDGET + 2) slow++;
            }
          }
          if (now) last = now;
          if (f.mat.map) f.mat.map.needsUpdate = true;
          f.renderer.render(f.scene, f.camera);
        })();

        f.renderer.render(f.scene, f.camera);
        canvas.style.opacity = "1";
        curV.style.opacity = "0";

        var duration = 2.4, leadIn = opts.leadIn != null ? opts.leadIn : 1;
        setTimeout(function () {
          try { if (nextV.currentTime > 0.35) nextV.currentTime = 0; } catch (e) {}
          play(nextV);
        }, Math.max(0, (duration - leadIn) * 1000));

        return new Promise(function (resolve) {
          var settled = false;
          function finish(aborted) {
            if (settled) return;
            settled = true;
            clearTimeout(watchdog);
            gsap.killTweensOf(f.mat);
            gsap.killTweensOf(state);
            nextV.style.zIndex = "2";
            nextV.style.opacity = "1";
            play(nextV);
            // один кадр поверх, затем гасим холст и останавливаем WebGL
            requestAnimationFrame(function () {
              canvas.style.opacity = "0";
              running = false;
              if (aborted || (frames > 20 && slow / frames > 0.3)) {
                fxQuality++;
                if (fxQuality >= 2) fractalAllowed = false;
              }
              resolve();
            });
            setTimeout(function () { canvas.style.opacity = "0"; running = false; }, 400);
          }
          // страховка: кадры почти не идут (слабая машина, фоновая вкладка) — не держим холст
          var watchdog = setTimeout(function () { finish(true); }, 8000);
          var state = { t: 0 };
          gsap.to(f.mat, { opacity: 0, delay: 1.6, duration: 1.6, ease: "power2.out" });
          gsap.to(state, {
            t: 1, duration: duration, ease: "power4.out",
            onUpdate: function () { spread(state.t); },
            onComplete: assemble
          });
          var swapped = false, waits = 0;
          function assemble() {
            if (swapped) return;
            if ((nextV.currentTime < 0.85 || nextV.readyState < 2) && waits < 6) {
              waits++;
              play(nextV);
              setTimeout(assemble, 250);
              return;
            }
            swapped = true;
            phase = "assemble";
            gsap.killTweensOf(f.mat);
            f.mat.map = f.textures[nextSlot];
            f.mat.needsUpdate = true;
            gsap.to(f.mat, { opacity: 1, duration: 0.8, ease: "power2.inOut" });
            var back = { r: 0 };
            gsap.to(back, {
              r: 1, duration: 0.9, ease: "power2.inOut",
              onUpdate: function () { spread(1 - back.r); },
              onComplete: function () { finish(false); }
            });
          }
        });
      });
    }

    // ---------- общий цикл ----------

    function transition(kind) {
      if (busy || paused || videos.length < 2) return Promise.resolve(false);
      kind = kind || pickKind();
      var nextIndex = (currentIndex + 1) % videos.length;
      var curSlot = shown, nextSlot = 1 - shown;
      return ensureSlot(nextSlot, nextIndex, true).then(function (ready) {
        if (!ready || busy) return false;
        busy = true;
        lastKind = kind;
        phase = kind;
        publish();
        var curV = layers[curSlot], nextV = layers[nextSlot];

        var run;
        if (kind === "fractal") {
          run = runFractal(curSlot, nextSlot).catch(function () {
            fractalAllowed = false;
            canvas.style.opacity = "0";
            curV.style.opacity = "1";
            play(nextV);
            return runSimple("fade", curV, nextV);
          });
        } else {
          try { nextV.currentTime = 0; } catch (e) {}
          play(nextV);
          run = runSimple(kind, curV, nextV);
        }

        return run.then(function () {
          curV.style.opacity = "0";
          curV.style.zIndex = "1";
          try { curV.pause(); } catch (e) {}
          shown = nextSlot;
          currentIndex = nextIndex;
          phase = "play";
          busy = false;
          publish();
          ensureSlot(curSlot, (currentIndex + 1) % videos.length, true);
          return true;
        });
      });
    }

    var chain = Promise.resolve();
    function requestDissolve(kind) {
      var run = chain.then(function () { return transition(kind); }, function () { return transition(kind); });
      chain = run.then(function () {}, function () {});
      return run;
    }

    ensureSlot(0, 0, false).then(function (ok) {
      if (opts.onFirst) opts.onFirst(ok);
      if (!ok) return;
      layers[0].style.opacity = "1";
      layers[0].style.zIndex = "2";
      shown = 0;
      currentIndex = 0;
      phase = "play";
      if (paused) { try { layers[0].pause(); } catch (e) {} }
      publish();
      // второй ролик не спорит с первым за сеть; единственный ролик второй раз не качаем
      if (videos.length > 1) {
        setTimeout(function () {
          if (!busy && !paused && slotClip[1 - shown] < 0) ensureSlot(1 - shown, (currentIndex + 1) % videos.length, true);
        }, opts.nextDelay || 0);
      }

      // на мощном компьютере заранее, в простое, подгружаем библиотеки разлёта
      if (fractalAllowed) {
        var idle = window.requestIdleCallback || function (cb) { return setTimeout(cb, 4000); };
        idle(function () { ensureFractal().catch(function () { fractalAllowed = false; }); });
      }

      if (opts.auto !== false && videos.length > 1) {
        var first = opts.firstDelay != null ? opts.firstDelay : 12000;
        var gapMin = opts.intervalMin != null ? opts.intervalMin : 45000;
        var jitter = opts.intervalJitter != null ? opts.intervalJitter : 20000;
        var timer = null;
        function arm(ms) {
          clearTimeout(timer);
          timer = setTimeout(function () {
            requestDissolve().then(function (did) {
              arm(did ? (gapMin + Math.random() * jitter) : 3000);
            });
          }, ms);
        }
        arm(first);
      }
    });

    setInterval(function () { if (!busy) publish(); }, 1000);

    window.wy_next_dissolve = requestDissolve;
    window.wy_set_video = function (index) {
      index = ((index % videos.length) + videos.length) % videos.length;
      var slot = shown;
      return ensureSlot(slot, index, false).then(function (ok) {
        if (!ok) return false;
        currentIndex = index;
        phase = "play";
        publish();
        layers[slot].style.opacity = "1";
        layers[slot].style.zIndex = "2";
        if (videos.length > 1) ensureSlot(1 - slot, (index + 1) % videos.length, true);
        return true;
      });
    };
    window.wy_home_pause = function () {
      paused = true;
      layers.forEach(function (v) { try { v.pause(); } catch (e) {} });
    };
    window.wy_home_resume = function () {
      if (!paused) return;
      paused = false;
      if (!busy) play(layers[shown]);
    };
    window.wy_home_relayout = fitLayers;
    window.wy_render_profile = profile;
    publish();
  };
})();
