/* Uncrown · Fly-through Work section. Glass project cards float along a path; scrolling flies the camera past them through gold particles. Data comes from template-parts/work-flythrough.php. */
(function () {
  var root = document.querySelector('[data-fly]');
  if (!root) return;
  var data = JSON.parse(root.querySelector('[data-fly-data]').textContent);
  var projects = data.projects;
  var stage = root.querySelector('.fx-stage'), track = root.querySelector('.fx-track'), view = root.querySelector('.fx-view'), world = root.querySelector('.fx-world');
  var back = root.querySelector('.fx-canvas:not(.is-front)'), front = root.querySelector('.fx-canvas.is-front');
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var GAP = 2600, Z0 = -1400;

  var el = function (cls, html) { var d = document.createElement('div'); d.className = cls; if (html) d.innerHTML = html; return d; };
  var tf = function (o) { return 'translate3d(' + (o.x || 0) + 'px,' + (o.y || 0) + 'px,' + (o.z || 0) + 'px)' + (o.ry ? ' rotateY(' + o.ry + 'deg)' : '') + (o.rx ? ' rotateX(' + o.rx + 'deg)' : '') + (o.rz ? ' rotateZ(' + o.rz + 'deg)' : ''); };
  var plane = function (parent, cls, w, h, o, html) {
    var p = el('fx-p ' + cls, html);
    p.style.width = w + 'px'; p.style.height = h + 'px';
    p.style.transform = tf({ x: (o.x || 0) - w / 2, y: (o.y || 0) - h / 2, z: o.z, ry: o.ry, rx: o.rx, rz: o.rz });
    parent.appendChild(p); return p;
  };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };

  // ---------- Scene ----------
  var title = plane(world, 'fx-title', 2400, 700, { y: -40, z: 0 }, '<b>' + esc(data.titleTop) + '</b><em>' + esc(data.titleSub) + '</em>');
  var cards = [];
  projects.forEach(function (p, i) {
    var side = i % 2 === 0 ? -1 : 1, film = !!p.film;
    var z = Z0 - i * GAP, x = film ? 0 : side * 420, ry = film ? 0 : -side * 14;
    var g = el('fx-g'); g.style.transform = tf({ x: x, y: 0, z: z, ry: ry }); world.appendChild(g);
    var w = film ? 1500 : 1180, h = film ? 860 : 740;
    var media = p.video ? '<video muted loop playsinline preload="none"' + (p.image ? ' poster="' + esc(p.image) + '"' : '') + ' data-src="' + esc(p.video) + '"></video>' : (p.image ? '<img src="' + esc(p.image) + '" alt="" loading="lazy">' : '<div class="fx-empty"><span>' + esc(p.short) + '</span></div>');
    var chips = (p.platforms || '').split('·').filter(function (s) { return s.trim(); }).map(function (s) { return '<i>' + esc(s.trim()) + '</i>'; }).join('');
    plane(g, 'fx-halo', w * 1.7, w * 1.7, { z: -260 });
    plane(g, 'fx-num', 900, 600, { x: -side * (w / 2 + 120), y: -h / 2 + 40, z: -420 }, esc(p.num));
    var c = plane(g, 'fx-card', w, h, { z: 0 }, '<span class="fx-tag">' + esc(p.kind) + '</span><div class="fx-media">' + media + '</div><div class="fx-info"><small>' + esc(p.num) + ' / ' + String(projects.length).padStart(2, '0') + '</small><strong>' + esc(p.short) + '</strong><span>' + chips + '</span></div>');
    c.setAttribute('data-open', i);
    if (p.phone) {
      var ph = plane(g, 'fx-phone', 260, 530, { x: side * (w / 2 + 60), y: 80, z: 220, rz: side * 4 }, '<video muted loop playsinline preload="none" data-src="' + esc(p.phone) + '"></video>');
      ph.setAttribute('data-open', i);
    }
    // Light trails sweeping past the card.
    for (var t = 0; t < 3; t++) plane(world, 'fx-trail', 1800, 4, { x: side * (900 + t * 140), y: -300 + t * 260, z: z + 600 - t * 300, ry: 90 });
    cards.push({ x: x, z: z, ry: ry, w: w, videos: g.querySelectorAll('video') });
  });
  // Load just the first frame of every video so cards ahead are never blank; only the current one plays.
  Array.prototype.forEach.call(world.querySelectorAll('video[data-src]'), function (v) { v.preload = 'metadata'; v.src = v.getAttribute('data-src') + '#t=0.1'; });
  var ZEND = Z0 - projects.length * GAP + 200;
  plane(world, 'fx-crown', 1100, 1100, { y: -80, z: ZEND }, '<img class="logo-for-dark" src="' + esc(data.logo) + '" alt=""><img class="logo-for-light" src="' + esc(data.logoLight || data.logo) + '" alt="">');

  // ---------- Camera stops ----------
  var stops = [], F;
  var fov = function () { var vw = stage.clientWidth, vh = stage.clientHeight; return { P: Math.max(560, Math.min(1150, vw * 0.8)), vw: vw, vh: vh }; };
  var buildStops = function () {
    F = fov();
    var mob = F.vw <= 760, frac = mob ? 0.92 : 0.62;
    var dStart = Math.max(1500, 2100 * F.P / (0.92 * F.vw));
    stops = [{ c: [0, 0, dStart], t: [0, 0, -2000] }];
    cards.forEach(function (c) {
      var d = c.w * F.P / (frac * F.vw);
      var rad = c.ry * Math.PI / 180, nx = Math.sin(rad), nz = Math.cos(rad);
      // Stand in front of the card, a little off-axis, so it sits slightly left of centre.
      var off = mob ? 0 : 140;
      stops.push({ c: [c.x + nx * d + off, 40, c.z + nz * d], t: [c.x + off * .35, 20, c.z] });
    });
    stops.push({ c: [0, -40, ZEND + 1900], t: [0, 170, ZEND] });
    view.style.setProperty('--p', F.P + 'px');
    track.style.height = (stops.length - 1) * 120 + 100 + 'vh';
    sizeCanvas();
  };
  var lerp = function (a, b, k) { return a + (b - a) * k; };
  var smooth = function (x) { x = Math.max(0, Math.min(1, x)); return x * x * (3 - 2 * x); };
  var cam = { C: [0, 0, 1500], yaw: 0, pitch: 0 };
  var cur = 0, target = 0, mx = 0, my = 0, cmx = 0, cmy = 0;
  var setCamera = function (s, time) {
    var i = Math.min(Math.floor(s), stops.length - 2); if (i < 0) i = 0;
    var k = Math.max(0, Math.min(1, s - i));
    var A = stops[i], B = stops[i + 1];
    var C = [lerp(A.c[0], B.c[0], k), lerp(A.c[1], B.c[1], k), lerp(A.c[2], B.c[2], k)];
    var T = [lerp(A.t[0], B.t[0], k), lerp(A.t[1], B.t[1], k), lerp(A.t[2], B.t[2], k)];
    // Mid-flight the camera banks a little, like flying between the cards.
    var bank = Math.sin(k * Math.PI) * (i % 2 ? 1 : -1) * (reduce ? 0 : 2.2);
    var drift = reduce ? 0 : Math.sin(time / 2800) * 10;
    T = [T[0] + drift + cmx * 80, T[1] + cmy * 40, T[2]];
    C = [C[0] + cmx * 40, C[1] + cmy * 20, C[2]];
    var dx = T[0] - C[0], dy = T[1] - C[1], dz = T[2] - C[2];
    var yaw = Math.atan2(-dx, -dz), pitch = Math.atan2(dy, Math.hypot(dx, dz));
    cam = { C: C, yaw: yaw, pitch: pitch, bank: bank };
    world.style.transform = 'translateZ(' + F.P + 'px) rotateZ(' + bank + 'deg) rotateX(' + (-pitch) + 'rad) rotateY(' + (-yaw) + 'rad) translate3d(' + (-C[0]) + 'px,' + (-C[1]) + 'px,' + (-C[2]) + 'px)';
    // The title fades out over the first move, whatever the screen size.
    var top = Math.max(0, Math.min(1, Math.min((C[2] - 300) / 800, 1 - s * 1.35)));
    title.style.opacity = top; title.style.visibility = top <= 0 ? 'hidden' : 'visible';
  };

  // ---------- Particles (drawn with the same camera) ----------
  var parts = [], N = 900, bctx = back.getContext('2d'), fctx = front.getContext('2d'), dpr = 1;
  var zMin = ZEND - 800, zMax = 2200;
  for (var q = 0; q < N; q++) parts.push({ x: (Math.random() - .5) * 5200, y: (Math.random() - .5) * 2600, z: zMin + Math.random() * (zMax - zMin), r: .6 + Math.random() * 2.2, tw: Math.random() * 6.28 });
  function sizeCanvas() {
    dpr = Math.min(2, window.devicePixelRatio || 1);
    [back, front].forEach(function (c) { c.width = Math.round(stage.clientWidth * dpr); c.height = Math.round(stage.clientHeight * dpr); });
  }
  var colors = function () { var s = getComputedStyle(root); return [s.getPropertyValue('--gold').trim() || '#ffd45c', s.getPropertyValue('--orange').trim() || '#e3990c']; };
  var palette = colors();
  var drawParticles = function (time) {
    var W = back.width, H = back.height, cx = W / 2, cy = H / 2, P = F.P * dpr;
    bctx.clearRect(0, 0, W, H); fctx.clearRect(0, 0, W, H);
    var cyaw = Math.cos(-cam.yaw), syaw = Math.sin(-cam.yaw), cp = Math.cos(-cam.pitch), sp = Math.sin(-cam.pitch);
    var cb = Math.cos(cam.bank * Math.PI / 180), sb = Math.sin(cam.bank * Math.PI / 180);
    for (var i = 0; i < parts.length; i++) {
      var pt = parts[i];
      var x = pt.x - cam.C[0], y = pt.y - cam.C[1], z = pt.z - cam.C[2];
      // Same order as the CSS transform: rotateY, then rotateX, then rotateZ.
      var x1 = x * cyaw + z * syaw, z1 = -x * syaw + z * cyaw;
      var y2 = y * cp - z1 * sp, z2 = y * sp + z1 * cp;
      var x3 = x1 * cb - y2 * sb, y3 = x1 * sb + y2 * cb;
      if (z2 > -40) continue;
      var sc = P / -z2, px = cx + x3 * sc, py = cy + y3 * sc;
      if (px < -50 || py < -50 || px > W + 50 || py > H + 50) continue;
      var near = -z2 < 520, rad = pt.r * sc * (near ? 2.4 : 1.4);
      var a = Math.max(0, Math.min(1, 1 - (-z2) / 6000)) * (.55 + .45 * Math.sin(time / 700 + pt.tw));
      var ctx = near ? fctx : bctx;
      ctx.globalAlpha = near ? a * .35 : a;
      ctx.fillStyle = i % 3 ? palette[0] : palette[1];
      ctx.beginPath(); ctx.arc(px, py, Math.max(.6, Math.min(rad, near ? 26 * dpr : 6 * dpr)), 0, 6.283); ctx.fill();
    }
    bctx.globalAlpha = fctx.globalAlpha = 1;
  };

  // ---------- Scroll → stop ----------
  var progress = function () {
    var r = track.getBoundingClientRect(), span = track.offsetHeight - stage.offsetHeight;
    var raw = Math.max(0, Math.min(1, -r.top / Math.max(1, span))) * (stops.length - 1);
    var i = Math.floor(raw), f = raw - i;
    return Math.min(stops.length - 1, i + smooth((f - 0.2) / 0.6));
  };

  // ---------- UI ----------
  var caption = root.querySelector('.fx-caption'), capCount = caption.querySelector('.fx-count'), capTag = caption.querySelector('.fx-tagline'), capOpen = caption.querySelector('.fx-open');
  var rail = root.querySelector('.fx-rail'), panel = root.querySelector('.fx-panel'), bar = root.querySelector('.fx-progress i');
  var shown = -1, openIdx = -1;
  buildStops();
  stops.forEach(function (s, i) {
    var b = document.createElement('button'); b.type = 'button';
    b.innerHTML = '<span>' + esc(i === 0 ? data.railStart : (i > projects.length ? data.railEnd : projects[i - 1].short)) + '</span><i></i>';
    b.addEventListener('click', function () { goTo(i); }); rail.appendChild(b);
  });
  var railBtns = rail.querySelectorAll('button');
  var titleHtml = function (s) { var w = String(s).split(' '); var last = w.pop(); return esc(w.join(' ')) + (w.length ? ' ' : '') + '<em>' + esc(last) + '</em>'; };
  var showCaption = function (k) {
    if (k === shown) return; shown = k;
    railBtns.forEach(function (b, i) { b.classList.toggle('is-on', i === k); });
    root.classList.toggle('is-moved', k > 0);
    root.classList.toggle('is-end', k === stops.length - 1);
    cards.forEach(function (c, i) {
      Array.prototype.forEach.call(c.videos, function (v) {
        if (i === k - 1) { var pr = v.play(); if (pr && pr.catch) pr.catch(function () {}); } else v.pause();
      });
    });
    caption.classList.add('is-swap');
    window.setTimeout(function () {
      if (k === 0 || k > projects.length) caption.classList.add('is-hidden');
      else {
        var p = projects[k - 1];
        caption.classList.remove('is-hidden');
        capCount.textContent = p.num + ' / ' + String(projects.length).padStart(2, '0') + ' · ' + p.kind;
        capTag.textContent = p.tagline; capOpen.setAttribute('data-open', k - 1);
      }
      caption.classList.remove('is-swap');
    }, 260);
  };
  var openPanel = function (i) {
    var p = projects[i]; openIdx = i;
    panel.querySelector('.fx-panel-media').innerHTML = (p.video ? '<video muted loop playsinline autoplay src="' + esc(p.video) + '"' + (p.image ? ' poster="' + esc(p.image) + '"' : '') + '></video>' : (p.image ? '<img src="' + esc(p.image) + '" alt="">' : '<div class="fx-empty"><span>' + esc(p.short) + '</span></div>')) + '<button type="button" class="fx-close" aria-label="Close" data-close>✕</button>';
    panel.querySelector('.fx-panel-body').innerHTML = '<p class="fx-count">' + esc(p.num) + ' · ' + esc(p.kind) + '</p><h3>' + esc(p.title) + '</h3><p class="fx-desc">' + esc(p.desc) + '</p>' +
      '<dl class="fx-rows">' + (p.platforms ? '<div><dt>' + esc(data.t.platforms) + '</dt><dd>' + esc(p.platforms) + '</dd></div>' : '') + (p.year ? '<div><dt>' + esc(data.t.year) + '</dt><dd>' + esc(p.year) + '</dd></div>' : '') + '</dl>' +
      (p.features && p.features.length ? '<ul class="fx-list">' + p.features.map(function (f) { return '<li>' + esc(f) + '</li>'; }).join('') + '</ul>' : '') +
      '<a class="fx-btn" href="' + esc(p.url) + '">' + esc(data.t.open) + ' →</a>';
    root.classList.add('is-panel'); panel.setAttribute('aria-hidden', 'false');
    var c = panel.querySelector('[data-close]'); if (c) c.focus({ preventScroll: true });
  };
  var closePanel = function () { if (openIdx < 0) return; openIdx = -1; root.classList.remove('is-panel'); panel.setAttribute('aria-hidden', 'true'); var v = panel.querySelector('video'); if (v) v.pause(); };
  var goTo = function (i) {
    var span = track.offsetHeight - stage.offsetHeight;
    window.scrollTo({ top: window.scrollY + track.getBoundingClientRect().top + span * (i / (stops.length - 1)), behavior: reduce ? 'auto' : 'smooth' });
  };
  root.addEventListener('click', function (e) {
    if (e.target.closest('[data-close]')) { closePanel(); return; }
    var o = e.target.closest('[data-open]');
    if (o) { var i = +o.getAttribute('data-open'); if (Math.round(cur) !== i + 1) goTo(i + 1); openPanel(i); }
  });
  document.addEventListener('keydown', function (e) {
    var r = track.getBoundingClientRect(); if (r.top > 0 || r.bottom < window.innerHeight) return;
    if (e.key === 'Escape') closePanel();
    else if (e.key === 'ArrowRight') { e.preventDefault(); goTo(Math.min(stops.length - 1, Math.round(cur) + 1)); }
    else if (e.key === 'ArrowLeft') { e.preventDefault(); goTo(Math.max(0, Math.round(cur) - 1)); }
  });
  stage.addEventListener('pointermove', function (e) { if (e.pointerType !== 'mouse') return; var r = stage.getBoundingClientRect(); mx = (e.clientX - r.left) / r.width - .5; my = (e.clientY - r.top) / r.height - .5; });
  stage.addEventListener('pointerleave', function () { mx = 0; my = 0; });
  window.addEventListener('resize', buildStops);
  new MutationObserver(function () { palette = colors(); }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });

  var lastRound = -1, running = true;
  var frame = function (time) {
    if (!running) return;
    target = progress();
    cur = reduce ? target : cur + (target - cur) * 0.075;
    if (Math.abs(target - cur) < 0.0005) cur = target;
    cmx += (mx - cmx) * 0.06; cmy += (my - cmy) * 0.06;
    setCamera(cur, time || 0); drawParticles(time || 0);
    if (bar) bar.parentNode.style.setProperty('--k', (cur / (stops.length - 1)).toFixed(4));
    var r = Math.round(cur);
    if (r !== lastRound) { lastRound = r; showCaption(r); if (openIdx >= 0 && r !== openIdx + 1) closePanel(); }
    window.requestAnimationFrame(frame);
  };
  if ('IntersectionObserver' in window) new IntersectionObserver(function (es) { es.forEach(function (en) { var was = running; running = en.isIntersecting; if (running && !was) window.requestAnimationFrame(frame); }); }, { rootMargin: '200px' }).observe(track);
  window.requestAnimationFrame(frame);
}());
