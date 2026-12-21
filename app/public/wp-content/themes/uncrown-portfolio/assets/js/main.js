/* Uncrown Portfolio interactions. Everything degrades to a fully visible static page. */
(function () {
  'use strict';

  var root = document.documentElement;
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var hasIO = 'IntersectionObserver' in window;
  if (!reduceMotion) root.classList.add('has-motion');
  if (!reduceMotion && hasIO) root.classList.add('has-reveal');

  function clamp(v, a, b) { return Math.min(b, Math.max(a, v)); }

  /* ---------- Theme ---------- */
  var themeButton = document.querySelector('[data-theme-toggle]');
  var xmasOn = root.getAttribute('data-xmas') === '1';
  var themeOrder = xmasOn ? ['dark', 'light', 'christmas'] : ['dark', 'light'];
  var themeNames = { dark: 'dark mode', light: 'light mode', christmas: 'Christmas mode' };
  function nextTheme(t) { var i = themeOrder.indexOf(t); return themeOrder[(i + 1) % themeOrder.length]; }
  function applyTheme(theme) {
    var t = themeOrder.indexOf(theme) > -1 ? theme : 'dark';
    root.setAttribute('data-theme', t);
    if (themeButton) themeButton.setAttribute('aria-label', 'Switch to ' + themeNames[nextTheme(t)]);
    document.dispatchEvent(new CustomEvent('og:theme'));
  }
  applyTheme(root.getAttribute('data-theme'));
  if (themeButton) {
    if (xmasOn) themeButton.setAttribute('title', 'Dark / light / Christmas mode');
    themeButton.addEventListener('click', function () {
      var next = nextTheme(root.getAttribute('data-theme'));
      applyTheme(next);
      try { window.localStorage.setItem('ctp-theme', next); } catch (e) { /* storage unavailable */ }
    });
  }

  /* ---------- Menu ---------- */
  var menuButton = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.primary-nav');
  function setMenu(open) {
    if (!nav || !menuButton) return;
    nav.classList.toggle('is-open', open);
    document.body.classList.toggle('nav-open', open);
    menuButton.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  if (menuButton && nav) {
    menuButton.addEventListener('click', function () { setMenu(!nav.classList.contains('is-open')); });
    nav.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
  }

  /* ---------- Header, progress bar, process, pinned work (one scroll loop) ---------- */
  var header = document.querySelector('[data-header]');
  var progress = document.querySelector('.scroll-progress');
  var process = document.querySelector('[data-process]');
  var processWrap = process ? process.querySelector('.process-wrap') : null;
  var processSteps = process ? process.querySelectorAll('.process-step') : [];
  var pin = document.querySelector('[data-work-pin]');
  var track = pin ? pin.querySelector('[data-work-track]') : null;
  var pinDistance = 0;
  var lastY = window.scrollY;
  var ticking = false;

  function layoutPin() {
    if (!pin || !track) return;
    pin.classList.remove('is-pinned');
    pin.style.height = '';
    track.style.setProperty('--x', 0);
    var desktop = window.innerWidth >= 1024;
    if (reduceMotion || !desktop) return;
    var distance = track.scrollWidth - window.innerWidth;
    if (distance < 80) return;
    pinDistance = distance;
    pin.classList.add('is-pinned');
    pin.style.height = (window.innerHeight + distance) + 'px';
  }

  function onScroll() {
    ticking = false;
    var y = window.scrollY;
    var max = document.documentElement.scrollHeight - window.innerHeight;
    if (progress) progress.style.setProperty('--progress', max > 0 ? (y / max).toFixed(4) : 0);
    if (header) {
      header.classList.toggle('is-scrolled', y > 20);
      var menuOpen = nav && nav.classList.contains('is-open');
      if (!menuOpen && y > 300 && y > lastY + 4) header.classList.add('is-hidden');
      else if (y < lastY - 4 || y < 300) header.classList.remove('is-hidden');
    }
    lastY = y;

    if (processWrap && !reduceMotion) {
      var r = processWrap.getBoundingClientRect();
      var vh = window.innerHeight;
      var p = clamp((vh * 0.8 - r.top) / (r.height + vh * 0.25), 0, 1);
      processWrap.style.setProperty('--p', p.toFixed(4));
      for (var i = 0; i < processSteps.length; i++) {
        processSteps[i].classList.toggle('is-lit', p >= (i / processSteps.length) + 0.02);
      }
    }

    if (pin && pin.classList.contains('is-pinned')) {
      var pr = pin.getBoundingClientRect();
      var x = clamp(-pr.top, 0, pinDistance);
      track.style.setProperty('--x', x.toFixed(1));
    }
  }
  function requestScroll() { if (!ticking) { ticking = true; window.requestAnimationFrame(onScroll); } }
  window.addEventListener('scroll', requestScroll, { passive: true });
  window.addEventListener('resize', function () { layoutPin(); requestScroll(); });
  window.addEventListener('load', function () { layoutPin(); requestScroll(); });
  layoutPin();
  onScroll();

  /* ---------- Reveal on scroll ---------- */
  var revealables = document.querySelectorAll('[data-reveal]');
  if (root.classList.contains('has-reveal')) {
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { entry.target.classList.add('is-in'); revealObserver.unobserve(entry.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
    revealables.forEach(function (el) { revealObserver.observe(el); });
  } else {
    revealables.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* ---------- Counters ---------- */
  var counters = document.querySelectorAll('[data-counter]');
  function countUp(el) {
    var target = parseInt(el.getAttribute('data-counter'), 10) || 0;
    if (reduceMotion || target === 0) { el.textContent = String(target); return; }
    var start = null, dur = 1400;
    function tick(t) {
      if (!start) start = t;
      var k = Math.min((t - start) / dur, 1);
      el.textContent = String(Math.round(target * (1 - Math.pow(1 - k, 4))));
      if (k < 1) window.requestAnimationFrame(tick);
    }
    window.requestAnimationFrame(tick);
  }
  if (hasIO && !reduceMotion) {
    var countObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { countUp(entry.target); countObserver.unobserve(entry.target); }
      });
    }, { threshold: 0.5 });
    counters.forEach(function (c) { c.textContent = '0'; countObserver.observe(c); });
  }

  /* ---------- 3D tilt + spotlight ---------- */
  if (finePointer && !reduceMotion) {
    document.querySelectorAll('[data-tilt]').forEach(function (el) {
      var max = el.classList.contains('hero-mark') ? 14 : 7;
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect();
        var px = (e.clientX - r.left) / r.width;
        var py = (e.clientY - r.top) / r.height;
        el.style.setProperty('--ry', ((px - 0.5) * max).toFixed(2) + 'deg');
        el.style.setProperty('--rx', ((0.5 - py) * max).toFixed(2) + 'deg');
        el.style.setProperty('--mx', (px * 100).toFixed(1) + '%');
        el.style.setProperty('--my', (py * 100).toFixed(1) + '%');
      });
      el.addEventListener('pointerleave', function () {
        el.style.setProperty('--rx', '0deg');
        el.style.setProperty('--ry', '0deg');
      });
    });

    /* Magnetic buttons */
    document.querySelectorAll('[data-magnetic]').forEach(function (el) {
      var strength = el.classList.contains('hello-button') ? 0.35 : 0.22;
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect();
        var dx = e.clientX - (r.left + r.width / 2);
        var dy = e.clientY - (r.top + r.height / 2);
        el.style.transform = 'translate(' + (dx * strength).toFixed(1) + 'px,' + (dy * strength).toFixed(1) + 'px)';
      });
      el.addEventListener('pointerleave', function () { el.style.transform = ''; });
    });
  }

  /* ---------- Active nav link ---------- */
  var navLinks = nav ? nav.querySelectorAll('a[href*="#"]') : [];
  if (hasIO && navLinks.length) {
    var map = {};
    navLinks.forEach(function (a) {
      var id = a.getAttribute('href').split('#')[1];
      var section = id && document.getElementById(id);
      if (section) map[id] = a;
    });
    var sectionObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        var link = map[entry.target.id];
        if (link) link.classList.toggle('is-current', entry.isIntersecting);
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    Object.keys(map).forEach(function (id) { sectionObserver.observe(document.getElementById(id)); });
  }

  /* ---------- Project filters ---------- */
  var filterButtons = document.querySelectorAll('.project-filter');
  var projectCards = document.querySelectorAll('.project-card, .project-row');
  filterButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      var filter = button.getAttribute('data-filter') || 'all';
      filterButtons.forEach(function (b) {
        var on = b === button;
        b.classList.toggle('is-active', on);
        b.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      projectCards.forEach(function (card) {
        var cats = (card.getAttribute('data-categories') || '').split(/\s+/);
        card.hidden = !(filter === 'all' || cats.indexOf(filter) !== -1);
      });
      if (track) track.scrollLeft = 0;
      layoutPin();
      requestScroll();
    });
  });

  /* ---------- Contact form recipient field ---------- */
  var contactType = document.getElementById('ctp_contact_type');
  var memberField = document.querySelector('.contact-member-field');
  var memberSelect = document.getElementById('ctp_member_id');
  function updateRecipient() {
    if (!contactType || !memberField || !memberSelect) return;
    var individual = contactType.value === 'individual';
    memberField.hidden = !individual;
    memberSelect.required = individual;
    if (!individual) memberSelect.value = '';
  }
  if (contactType) { contactType.addEventListener('change', updateRecipient); updateRecipient(); }

  /* ---------- Cinematic scroll intro ----------
     Scroll position drives a camera fly-through of the scenes, a particle warp between them,
     and letter-by-letter headlines. Smoothed with a lerp so it feels filmed rather than scrolled. */
  var story = document.querySelector('[data-story]');
  if (story && !reduceMotion) {
    story.classList.add('is-live');
    var stageEl = story.querySelector('[data-story-stage]');
    var stage = stageEl && window.UncrownScenes ? window.UncrownScenes.create(stageEl) : null;
    var sceneNames = stageEl ? (stageEl.getAttribute('data-scenes') || '').split(',') : [];
    var clock = 0;
    var texts = story.querySelectorAll('[data-story-text]');
    var counter = story.querySelector('[data-story-count]');
    var rail = story.querySelector('[data-story-rail]');
    var cue = story.querySelector('[data-story-cue]');
    var skip = story.querySelector('.story-skip');
    var pCanvas = story.querySelector('[data-story-particles]');
    var steps = texts.length;
    var last = steps - 1;
    var sceneOf = [];
    for (var si = 0; si < steps; si++) sceneOf.push(si < sceneNames.length ? sceneNames[si] : 'orbits');
    var cur = 0, target = 0, lastTarget = 0, velocity = 0, warp = 0, storyVisible = true, storyRaf = 0;
    var px = 0, py = 0, tpx = 0, tpy = 0;
    function smooth(x) { x = clamp(x, 0, 1); return x * x * (3 - 2 * x); }
    // The intro is a film on one screen: `target` is driven by the player below, not by scrolling.
    function readTarget() {}

    /* Particle warp field (2D canvas, projected 3D points). */
    var pctx = pCanvas && pCanvas.getContext('2d');
    var parts = [], pw = 0, ph = 0, pdpr = 1;
    function sizeParticles() {
      if (!pctx) return;
      pdpr = Math.min(window.devicePixelRatio || 1, 1.5);
      pw = pCanvas.clientWidth; ph = pCanvas.clientHeight;
      pCanvas.width = Math.round(pw * pdpr); pCanvas.height = Math.round(ph * pdpr);
      pctx.setTransform(pdpr, 0, 0, pdpr, 0, 0);
      var n = pw < 700 ? 220 : 420;
      parts = [];
      for (var i = 0; i < n; i++) parts.push({ x: (Math.random() * 2 - 1) * 1.6, y: (Math.random() * 2 - 1) * 1.0, z: Math.random() });
    }
    function drawParticles(dt) {
      if (!pctx) return;
      pctx.clearRect(0, 0, pw, ph);
      var cx = pw / 2 + px * 30, cy = ph * 0.44 + py * 20, f = Math.min(pw, ph) * 0.55;
      var speed = 0.05 + warp * 1.9;
      var streak = 0.004 + warp * 0.22;
      pctx.globalCompositeOperation = 'lighter';
      pctx.lineCap = 'round';
      for (var i = 0; i < parts.length; i++) {
        var q = parts[i];
        q.z -= dt * speed;
        if (q.z <= 0.03) { q.z = 1; q.x = (Math.random() * 2 - 1) * 1.6; q.y = (Math.random() * 2 - 1) * 1.0; }
        var x1 = cx + (q.x / q.z) * f, y1 = cy + (q.y / q.z) * f;
        var z0 = Math.min(1, q.z + streak);
        var x0 = cx + (q.x / z0) * f, y0 = cy + (q.y / z0) * f;
        var a = (1 - q.z) * (0.35 + warp * 0.9);
        if (a <= 0.01 || x1 < -50 || x1 > pw + 50 || y1 < -50 || y1 > ph + 50) continue;
        pctx.strokeStyle = 'rgba(255,' + (170 + Math.round(70 * (1 - q.z))) + ',' + (40 + Math.round(120 * warp * (1 - q.z))) + ',' + Math.min(1, a).toFixed(3) + ')';
        pctx.lineWidth = (1 - q.z) * 2.2 + 0.3;
        pctx.beginPath(); pctx.moveTo(x0, y0); pctx.lineTo(x1, y1); pctx.stroke();
      }
      pctx.globalCompositeOperation = 'source-over';
    }

    function renderStory(dt) {
      cur += (target - cur) * Math.min(1, dt * 7);
      velocity += (Math.abs(target - lastTarget) / Math.max(dt, 0.001) - velocity) * 0.1;
      lastTarget = target;
      px += (tpx - px) * 0.06; py += (tpy - py) * 0.06;

      var s = Math.min(cur * (steps - 0.35), steps - 0.35);
      var k = Math.min(Math.floor(s), last);
      var t = s - k;
      var u = k < last ? smooth((t - 0.68) / 0.32) : 0;

      clock += dt;
      if (stage) {
        stage.clear();
        stage.draw(sceneOf[k], clock, t, 1.02 + 0.14 * t + u * 0.7, 1 - u * 0.999, px, py);
        if (k < last && u > 0) stage.draw(sceneOf[k + 1], clock, 0, 0.82 + 0.2 * u, u, px, py);
        stage.flash(u * (1 - u) * 4);
        if (!story.classList.contains('is-drawn')) story.classList.add('is-drawn');
      }

      for (var j = 0; j < texts.length; j++) {
        var tin = 0, tout = 0;
        if (j < k) { tin = 1; tout = 1; }
        else if (j === k) {
          tin = smooth((t - 0.04) / 0.36);
          tout = j === last ? 0 : smooth((t - 0.6) / 0.26);
        }
        var te = texts[j];
        te.style.setProperty('--in', tin.toFixed(3));
        te.style.setProperty('--out', tout.toFixed(3));
        te.classList.toggle('is-active', tin > 0.6 && tout < 0.4);
        te.setAttribute('aria-hidden', tin > 0.6 && tout < 0.4 ? 'false' : 'true');
      }

      var flight = u * (1 - u) * 4;
      warp += (Math.max(flight, Math.min(velocity * 0.9, 0.6)) - warp) * 0.12;
      if (counter) counter.textContent = (k + 1 < 10 ? '0' : '') + (k + 1);
      story.classList.toggle('at-final', k === last);
      if (rail) rail.style.transform = 'scaleY(' + cur.toFixed(4) + ')';
      if (cue) cue.style.opacity = clamp((cur - 0.94) * 16, 0, 1).toFixed(3);
      if (skip) skip.style.opacity = cur > 0.92 ? '0' : '1';
      drawParticles(dt);
    }

    var lastT = 0;
    function storyLoop(now) {
      var dt = lastT ? Math.min((now - lastT) / 1000, 0.05) : 0.016;
      lastT = now;
      readTarget();
      renderStory(dt);
      storyRaf = storyVisible ? window.requestAnimationFrame(storyLoop) : 0;
    }
    function startStory() { if (!storyRaf && storyVisible) { lastT = 0; storyRaf = window.requestAnimationFrame(storyLoop); } }

    sizeParticles();
    if (stage) stage.resize();
    readTarget(); cur = target; renderStory(0.016);
    window.addEventListener('resize', function () { sizeParticles(); if (stage) stage.resize(); });
    if (finePointer) {
      story.addEventListener('pointermove', function (e) {
        tpx = e.clientX / window.innerWidth - 0.5; tpy = e.clientY / window.innerHeight - 0.5;
      });
    }
    if (hasIO) {
      new IntersectionObserver(function (entries) {
        storyVisible = entries[0].isIntersecting && !document.hidden;
        startStory();
      }).observe(story);
    }
    document.addEventListener('visibilitychange', function () { storyVisible = !document.hidden; startStory(); });
    startStory();

    /* Player: the intro plays scenes 1 → 6 by itself on one screen, holding on each headline, and
       ends on the final scene. Home, Skip intro, a hash link or scrolling away all land on scene 6. */
    var playBtn = story.querySelector('[data-story-play]');
    var GLIDE = 1.5, HOLD = 2.3;
    var span = steps - 0.35;
    var playing = false, apRaf = 0, apLast = 0, phase = 'hold', phaseT = 0, segFrom = 0, segTo = 0, nextIdx = 0;
    function stopAt(i) { return i >= last ? 1 : (i + 0.45) / span; }
    function ease(x) { return x < 0.5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2; }
    function atEnd() { return target >= 0.999; }
    function setUi() {
      story.classList.toggle('is-autoplaying', playing);
      if (!playBtn) return;
      var label = playing ? 'data-label-pause' : (atEnd() ? 'data-label-replay' : 'data-label-play');
      playBtn.setAttribute('aria-pressed', playing ? 'true' : 'false');
      playBtn.querySelector('[data-play-label]').textContent = playBtn.getAttribute(label);
    }
    function nextStop() {
      for (var i = 0; i < steps; i++) { if (stopAt(i) > target + 0.004) return i; }
      return -1;
    }
    function apLoop(now) {
      var dt = apLast ? Math.min((now - apLast) / 1000, 0.05) : 0.016;
      apLast = now;
      apRaf = 0; // cleared every frame so a finished or paused film can always be started again
      if (!playing) return;
      phaseT += dt;
      if (phase === 'hold') {
        if (phaseT >= HOLD) {
          nextIdx = nextStop();
          if (nextIdx < 0) { finish(); return; }
          phase = 'glide'; phaseT = 0; segFrom = target; segTo = stopAt(nextIdx);
        }
      } else {
        var x = Math.min(1, phaseT / GLIDE);
        target = segFrom + (segTo - segFrom) * ease(x);
        if (x >= 1) {
          if (nextIdx >= last) { finish(); return; }
          phase = 'hold'; phaseT = 0;
        }
      }
      apRaf = window.requestAnimationFrame(apLoop);
    }
    function play(fromStart) {
      if (apRaf) { window.cancelAnimationFrame(apRaf); apRaf = 0; }
      if (fromStart || atEnd()) { target = 0; cur = 0; }
      playing = true; phase = 'hold'; phaseT = fromStart || target < 0.01 ? HOLD - 0.5 : HOLD * 0.4;
      apLast = 0; setUi(); startStory();
      apRaf = window.requestAnimationFrame(apLoop);
    }
    function pause() { playing = false; setUi(); }
    function finish() { playing = false; target = 1; setUi(); startStory(); }

    if (playBtn) {
      playBtn.hidden = false;
      playBtn.addEventListener('click', function () { if (playing) pause(); else play(atEnd()); });
    }
    if (skip) {
      skip.addEventListener('click', function (e) { e.preventDefault(); finish(); });
    }
    // Any link to #home (the Home button, the logo) shows the final scene, never a replay.
    document.addEventListener('click', function (e) {
      var a = e.target.closest && e.target.closest('a[href]');
      if (!a) return;
      var href = a.getAttribute('href') || '';
      if (href === '#home' || /\/#home$/.test(href) && a.pathname === window.location.pathname) finish();
    });
    window.addEventListener('hashchange', function () { if (window.location.hash === '#home') finish(); });
    // Scrolling past the intro skips to the end, so coming back shows scene 6.
    window.addEventListener('scroll', function () {
      if (playing && window.scrollY > story.offsetTop + window.innerHeight * 0.35) finish();
    }, { passive: true });

    var autoplayOn = story.hasAttribute('data-autoplay');
    var cameFromLink = !!window.location.hash;
    var startedLow = window.scrollY > story.offsetTop + 40;
    if (autoplayOn && !cameFromLink && !startedLow) {
      target = 0; cur = 0;
      window.setTimeout(function () { if (!atEnd()) play(true); }, 500);
    } else {
      target = 1; cur = 1;
    }
    renderStory(0.016);
    setUi();
  }

  /* ---------- Project demo videos on cards: hover to play (mouse), play while in view (touch) ---------- */
  var cardVideos = document.querySelectorAll('[data-card-video]');
  function loadVideo(v) { if (!v.src) { v.src = v.getAttribute('data-src'); v.muted = true; } }
  function playVideo(v) {
    loadVideo(v);
    var pr = v.play();
    if (pr && pr.catch) pr.catch(function () {});
    v.classList.add('is-playing');
  }
  function stopVideo(v) { v.pause(); v.classList.remove('is-playing'); }
  if (cardVideos.length && !reduceMotion) {
    cardVideos.forEach(function (v) {
      var card = v.closest('.project-card');
      if (finePointer && card) {
        card.addEventListener('pointerenter', function () { playVideo(v); });
        card.addEventListener('pointerleave', function () { stopVideo(v); });
        card.addEventListener('focusin', function () { playVideo(v); });
        card.addEventListener('focusout', function () { stopVideo(v); });
      }
    });
    if (!finePointer && hasIO) {
      var cardObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) { if (entry.intersectionRatio >= 0.6) playVideo(entry.target); else stopVideo(entry.target); });
      }, { threshold: [0, 0.6] });
      cardVideos.forEach(function (v) { cardObserver.observe(v); });
    }
  }

  /* ---------- Project page: devices fly together, marquee slides, pinned app switcher ---------- */
  var stageEl = document.querySelector('[data-stage]');
  var marquee = document.querySelector('[data-marquee] .marquee-track');
  if ((stageEl || marquee) && !reduceMotion) {
    var landingTick = false;
    var updateLanding = function () {
      landingTick = false;
      var vh = window.innerHeight;
      if (stageEl) {
        var r = stageEl.getBoundingClientRect();
        var p = clamp((vh - r.top) / (vh * 0.75), 0, 1);
        p = 1 - Math.pow(1 - p, 3);
        stageEl.style.setProperty('--p', p.toFixed(4));
        var main = stageEl.querySelector('.stage-main');
        if (main) main.style.setProperty('--p', p.toFixed(4));
      }
      if (marquee) marquee.style.setProperty('--mx', (window.scrollY * 0.45).toFixed(1));
    };
    updateLanding();
    window.addEventListener('scroll', function () { if (!landingTick) { landingTick = true; window.requestAnimationFrame(updateLanding); } }, { passive: true });
    window.addEventListener('resize', updateLanding);
  }

  var pfSection = document.querySelector('[data-platforms]');
  if (pfSection && hasIO) {
    var pfPanels = pfSection.querySelectorAll('[data-pf-panel]');
    var pfDevices = pfSection.querySelectorAll('[data-pf-device]');
    var setPlatform = function (n) {
      pfPanels.forEach(function (el) { el.classList.toggle('is-active', el.getAttribute('data-pf-panel') === n); });
      pfDevices.forEach(function (el) {
        var on = el.getAttribute('data-pf-device') === n;
        el.classList.toggle('is-active', on);
        var v = el.querySelector('video');
        if (v && !on) v.pause();
        if (v && on && !reduceMotion) { var pr = v.play(); if (pr && pr.catch) pr.catch(function () {}); }
      });
    };
    var pfObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) setPlatform(e.target.getAttribute('data-pf-panel')); });
    }, { rootMargin: '-45% 0px -45% 0px' });
    pfPanels.forEach(function (el) { pfObserver.observe(el); });
  }

  /* Any app recording in a device frame plays only while it is on screen (and never for reduced motion). */
  var autoVideos = document.querySelectorAll('[data-auto-video]');
  if (autoVideos.length && hasIO && !reduceMotion) {
    var avObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        var v = e.target;
        var pf = v.closest('[data-pf-device]');
        if (pf && !pf.classList.contains('is-active')) { v.pause(); return; }
        if (v.getAttribute('data-sound') === 'on') { if (!e.isIntersecting) v.pause(); return; }
        if (e.isIntersecting) { v.muted = true; var pr = v.play(); if (pr && pr.catch) pr.catch(function () {}); } else v.pause();
      });
    }, { threshold: 0.2 });
    autoVideos.forEach(function (v) { avObserver.observe(v); });
  }

  /* ---------- Cinematic hero video (loaded only when motion is welcome) ---------- */
  var heroVideo = document.querySelector('[data-hero-video]');
  if (heroVideo) {
    var conn = navigator.connection || {};
    var saveData = conn.saveData || /(^|-)2g$/.test(conn.effectiveType || '');
    if (!reduceMotion && !saveData) {
      heroVideo.src = heroVideo.getAttribute('data-src');
      heroVideo.muted = true;
      heroVideo.playbackRate = 0.8;
      heroVideo.addEventListener('playing', function () { heroVideo.classList.add('is-playing'); });
      heroVideo.addEventListener('loadeddata', function () { heroVideo.playbackRate = 0.8; });
      var tryPlay = function () { var p = heroVideo.play(); if (p && p.catch) p.catch(function () {}); };
      tryPlay();
      if (hasIO) {
        new IntersectionObserver(function (entries) {
          if (entries[0].isIntersecting) tryPlay(); else heroVideo.pause();
        }, { threshold: 0.05 }).observe(heroVideo);
      }
      document.addEventListener('visibilitychange', function () { if (document.hidden) heroVideo.pause(); else tryPlay(); });
    }
  }

  /* ---------- Hero signal field (canvas) ---------- */
  document.querySelectorAll('canvas[data-signal]').forEach(function (canvas) {
    var ctx = canvas.getContext('2d');
    if (!ctx) return;
    var w = 0, h = 0, dpr = 1, t = 0, raf = 0, visible = true;
    var mouse = { x: -9999, y: -9999, tx: -9999, ty: -9999 };
    var colors = {};
    var LINES = 22;

    function readColors() {
      var cs = getComputedStyle(root);
      colors.a = cs.getPropertyValue('--signal-a').trim() || '#33d6ff';
      colors.b = cs.getPropertyValue('--signal-b').trim() || '#2f5bff';
      colors.alpha = root.getAttribute('data-theme') === 'light' ? 0.32 : 0.5;
    }
    function resize() {
      var r = canvas.getBoundingClientRect();
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      w = r.width; h = r.height;
      canvas.width = Math.round(w * dpr); canvas.height = Math.round(h * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    function draw() {
      ctx.clearRect(0, 0, w, h);
      var grad = ctx.createLinearGradient(0, 0, w, 0);
      grad.addColorStop(0, colors.a);
      grad.addColorStop(1, colors.b);
      ctx.strokeStyle = grad;
      mouse.x += (mouse.tx - mouse.x) * 0.08;
      mouse.y += (mouse.ty - mouse.y) * 0.08;
      var step = Math.max(6, w / 160);
      for (var i = 0; i < LINES; i++) {
        var k = i / (LINES - 1);
        var base = h * (0.42 + k * 0.5);
        var amp = 18 + k * 46;
        var freq = 0.0016 + k * 0.0009;
        var speed = 0.5 + k * 0.6;
        ctx.globalAlpha = colors.alpha * (0.25 + 0.75 * Math.sin(Math.PI * k));
        ctx.lineWidth = 1;
        ctx.beginPath();
        for (var x = -step; x <= w + step; x += step) {
          var y = base
            + Math.sin(x * freq + t * speed + i * 0.35) * amp
            + Math.sin(x * freq * 2.3 - t * speed * 0.7 + i) * amp * 0.25;
          var dx = x - mouse.x, dy = y - mouse.y;
          var d2 = dx * dx + dy * dy;
          y -= Math.exp(-d2 / 26000) * 70 * (dy < 0 ? -1 : 1) * 0.6;
          if (x === -step) ctx.moveTo(x, y); else ctx.lineTo(x, y);
        }
        ctx.stroke();
      }
      ctx.globalAlpha = 1;
    }
    function loop() {
      t += 0.012;
      draw();
      raf = visible ? window.requestAnimationFrame(loop) : 0;
    }
    function start() { if (!raf && visible && !reduceMotion) raf = window.requestAnimationFrame(loop); }

    readColors(); resize(); draw();
    window.addEventListener('resize', function () { resize(); draw(); });
    document.addEventListener('og:theme', function () { readColors(); draw(); });
    if (reduceMotion) return;
    var host = canvas.parentElement;
    host.addEventListener('pointermove', function (e) {
      var r = canvas.getBoundingClientRect();
      mouse.tx = e.clientX - r.left; mouse.ty = e.clientY - r.top;
      if (mouse.x < -5000) { mouse.x = mouse.tx; mouse.y = mouse.ty; }
    });
    host.addEventListener('pointerleave', function () { mouse.tx = -9999; mouse.ty = -9999; });
    if (hasIO) {
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting && !document.hidden;
        start();
      }).observe(canvas);
    }
    document.addEventListener('visibilitychange', function () { visible = !document.hidden; start(); });
    start();
  });

  /* ---------- Work chapters: each project lands like a short film ---------- */
  var chapters = Array.prototype.slice.call(document.querySelectorAll('[data-chapter]'));
  if (chapters.length) {
    var chapterTick = false;
    var updateChapters = function () {
      chapterTick = false;
      var vh = window.innerHeight;
      chapters.forEach(function (ch) {
        var pinEl = ch.querySelector('[data-chapter-pin]');
        var sticky = pinEl.querySelector('.chapter-sticky');
        var r = pinEl.getBoundingClientRect();
        var travel = pinEl.offsetHeight - vh;
        var p = reduceMotion || travel <= 0 ? 1 : clamp(-r.top / travel, 0, 1);
        sticky.style.setProperty('--p', p.toFixed(4));
      });
    };
    var requestChapters = function () { if (!chapterTick) { chapterTick = true; window.requestAnimationFrame(updateChapters); } };
    // Fit the landed frame to each video's real shape (no cropping), centred in the space above the title.
    var layoutChapter = function (ch) {
      var sticky = ch.querySelector('.chapter-sticky');
      var media = ch.querySelector('.chapter-media');
      if (!sticky || !media) return;
      var mw = media.videoWidth || media.naturalWidth || 16, mh = media.videoHeight || media.naturalHeight || 9;
      var ar = mw / mh;
      var vw = sticky.clientWidth, vh = sticky.clientHeight;
      var mobile = vw <= 900;
      var gutter = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--gutter')) || 24;
      var maxW = Math.min(vw - gutter * 2, 1280 - gutter * 2);
      var titleWrap = ch.querySelector('.chapter-title-wrap');
      var top = vh * (mobile ? 0.13 : 0.09);
      // Keep the whole video above the project name so the title never covers it.
      var bottomSpace = Math.max(vh * (mobile ? 0.3 : 0.2), titleWrap ? (vh - titleWrap.getBoundingClientRect().top + sticky.getBoundingClientRect().top) + 18 : 0);
      var availH = vh - top - bottomSpace;
      var w = Math.min(maxW, availH * ar), h = w / ar;
      var it = top + (availH - h) / 2, il = (vw - w) / 2, ib = vh - it - h;
      sticky.style.setProperty('--it', it.toFixed(1) + 'px');
      sticky.style.setProperty('--il', il.toFixed(1) + 'px');
      sticky.style.setProperty('--ib', ib.toFixed(1) + 'px');
    };
    var layoutChapters = function () { chapters.forEach(layoutChapter); };
    chapters.forEach(function (ch) {
      var media = ch.querySelector('.chapter-media');
      if (!media) return;
      media.addEventListener('loadedmetadata', function () { layoutChapter(ch); });
      media.addEventListener('load', function () { layoutChapter(ch); });
    });
    window.addEventListener('resize', layoutChapters);
    layoutChapters();
    window.addEventListener('scroll', requestChapters, { passive: true });
    window.addEventListener('resize', requestChapters);
    updateChapters();

    // Demo videos only play while on screen.
    if ('IntersectionObserver' in window) {
      var chapterVideoObs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          var v = entry.target;
          if (entry.isIntersecting && !reduceMotion) { var pr = v.play(); if (pr && pr.catch) pr.catch(function () {}); }
          else v.pause();
        });
      }, { threshold: 0.15 });
      document.querySelectorAll('[data-chapter-video]').forEach(function (v) { chapterVideoObs.observe(v); });
    }
  }

  /* ---------- Screen sliders inside each chapter ---------- */
  document.querySelectorAll('[data-slider]').forEach(function (slider) {
    var trackEl = slider.querySelector('[data-slider-track]');
    var slides = Array.prototype.slice.call(slider.querySelectorAll('[data-slide]'));
    var prev = slider.querySelector('[data-slider-prev]');
    var next = slider.querySelector('[data-slider-next]');
    var count = slider.querySelector('[data-slider-count]');
    var current = -1, inView = false;
    var playCurrent = function () {
      slides.forEach(function (sl, i) {
        var v = sl.querySelector('[data-slide-video]');
        if (!v) return;
        if (i === current && inView && !reduceMotion) {
          if (!v.getAttribute('src') && v.getAttribute('data-src')) v.src = v.getAttribute('data-src');
          var pr = v.play(); if (pr && pr.catch) pr.catch(function () {});
        } else if (!v.paused) v.pause();
      });
    };
    var setCurrent = function (i) {
      if (i === current) return;
      current = i;
      slides.forEach(function (sl, k) { sl.classList.toggle('is-current', k === i); });
      if (count) count.textContent = (i + 1) + ' / ' + slides.length;
      if (prev) prev.disabled = i <= 0;
      if (next) next.disabled = i >= slides.length - 1;
      playCurrent();
    };
    var nearest = function () {
      var left = trackEl.scrollLeft, best = 0, bestD = Infinity;
      slides.forEach(function (sl, i) { var d = Math.abs(sl.offsetLeft - slides[0].offsetLeft - left); if (d < bestD) { bestD = d; best = i; } });
      return best;
    };
    var go = function (i) {
      i = clamp(i, 0, slides.length - 1);
      trackEl.scrollTo({ left: slides[i].offsetLeft - slides[0].offsetLeft, behavior: reduceMotion ? 'auto' : 'smooth' });
      setCurrent(i);
    };
    var st = 0;
    trackEl.addEventListener('scroll', function () { window.clearTimeout(st); st = window.setTimeout(function () { setCurrent(nearest()); }, 90); }, { passive: true });
    if (prev) prev.addEventListener('click', function () { go(current - 1); });
    if (next) next.addEventListener('click', function () { go(current + 1); });
    trackEl.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); go(current + 1); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); go(current - 1); }
    });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) { inView = entries[0].isIntersecting; playCurrent(); }, { threshold: 0.25 }).observe(trackEl);
    }
    setCurrent(0);
  });

  /* ---------- Skill numbers count up as their bars fill ---------- */
  var countTargets = document.querySelectorAll('[data-count-to]');
  if (countTargets.length && 'IntersectionObserver' in window && !reduceMotion) {
    var countSkill = function (el) {
      var to = parseInt(el.getAttribute('data-count-to'), 10) || 0;
      var row = el.closest('[style*="--i"]');
      var idx = row ? parseInt(getComputedStyle(row).getPropertyValue('--i'), 10) || 0 : 0;
      var startAt = null, dur = 1300, delay = 150 + idx * 110;
      var tick = function (t) {
        if (startAt === null) startAt = t + delay;
        var k = clamp((t - startAt) / dur, 0, 1);
        var cv = String(Math.round(to * (1 - Math.pow(1 - k, 3)))); el.textContent = el.hasAttribute('data-pad') && cv.length < 2 ? '0' + cv : cv;
        if (k < 1) window.requestAnimationFrame(tick);
      };
      window.requestAnimationFrame(tick);
    };
    var skillCountObs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { countSkill(entry.target); skillCountObs.unobserve(entry.target); }
      });
    }, { threshold: 0.2 });
    countTargets.forEach(function (el) { el.textContent = '0'; skillCountObs.observe(el); });
  }

  /* ---------- Opening a member card ---------- */
  // Browsers that support page morphing (cross-document view transitions) grow the photo into the profile.
  // Others get a gold curtain that covers the page, then lifts on the profile page.
  var canMorph = 'onpagereveal' in window && window.CSS && CSS.supports && CSS.supports('view-transition-name: a');
  var curtainKey = 'uc-curtain';
  var makeCurtain = function () {
    var c = document.createElement('div');
    c.className = 'uc-curtain';
    c.setAttribute('aria-hidden', 'true');
    document.body.appendChild(c);
    return c;
  };
  try {
    if (!reduceMotion && window.sessionStorage.getItem(curtainKey)) {
      window.sessionStorage.removeItem(curtainKey);
      var arriving = makeCurtain();
      arriving.style.transition = 'none';
      arriving.classList.add('is-covering');
      window.requestAnimationFrame(function () {
        window.requestAnimationFrame(function () {
          arriving.style.transition = '';
          arriving.classList.add('is-leaving');
          window.setTimeout(function () { arriving.remove(); }, 700);
        });
      });
    }
  } catch (err) { /* storage blocked: no curtain */ }

  var rosterGrid = document.querySelector('.roster-grid');
  document.querySelectorAll('[data-member-card]').forEach(function (card) {
    var link = card.querySelector('.member-card-link');
    if (!link) return;
    link.addEventListener('click', function (e) {
      if (reduceMotion || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      e.preventDefault();
      var href = link.href;
      var r = link.getBoundingClientRect();
      var ripple = document.createElement('span');
      ripple.className = 'member-ripple';
      ripple.style.left = ((e.clientX || r.left + r.width / 2) - r.left) + 'px';
      ripple.style.top = ((e.clientY || r.top + r.height / 2) - r.top) + 'px';
      link.appendChild(ripple);
      card.classList.add('is-opening');
      if (rosterGrid) rosterGrid.classList.add('has-opening');
      if (canMorph) {
        window.setTimeout(function () { window.location.href = href; }, 380);
      } else {
        var leaving = makeCurtain();
        window.setTimeout(function () { leaving.classList.add('is-covering'); }, 220);
        window.setTimeout(function () {
          try { window.sessionStorage.setItem(curtainKey, '1'); } catch (err) {}
          window.location.href = href;
        }, 780);
      }
    });
  });
  // Coming back with the browser's Back button: undo the "opening" state.
  window.addEventListener('pageshow', function (e) {
    if (!e.persisted) return;
    document.querySelectorAll('.member-card.is-opening').forEach(function (c) { c.classList.remove('is-opening'); });
    document.querySelectorAll('.member-ripple, .uc-curtain').forEach(function (n) { n.remove(); });
    if (rosterGrid) rosterGrid.classList.remove('has-opening');
  });

  /* ---------- Film player: muted preview, then "Watch with sound" plays it from the start ---------- */
  document.querySelectorAll('[data-cinema]').forEach(function (frame) {
    var v = frame.querySelector('video');
    var btn = frame.querySelector('[data-cinema-play]');
    if (!v || !btn) return;
    btn.addEventListener('click', function () {
      v.setAttribute('data-sound', 'on');
      v.loop = false; v.muted = false; v.controls = true;
      try { v.currentTime = 0; } catch (err) {}
      var pr = v.play(); if (pr && pr.catch) pr.catch(function () {});
      frame.classList.add('is-playing');
      v.focus();
    });
    v.addEventListener('ended', function () { frame.classList.remove('is-playing'); v.removeAttribute('data-sound'); v.controls = false; v.muted = true; v.loop = true; });
  });
  // Arriving from "Watch the film": scroll to the film and start it with sound when the browser allows.
  if (window.location.hash === '#film') {
    var filmBtn = document.querySelector('#film [data-cinema-play]');
    if (filmBtn) window.setTimeout(function () { filmBtn.focus({ preventScroll: true }); }, 600);
  }

  /* ---------- Contact composer: recipient cards, topics, counter, send ---------- */
  document.querySelectorAll('[data-composer]').forEach(function (form) {
    var typeIn = form.querySelector('[data-contact-type]');
    var idIn = form.querySelector('[data-member-id]');
    var toName = form.querySelector('[data-to-name]');
    var radios = form.querySelectorAll('input[name="recipient"]');
    var syncRecipient = function () {
      var picked = form.querySelector('input[name="recipient"]:checked');
      if (!picked) return;
      var team = picked.value === 'team';
      typeIn.value = team ? 'team' : 'individual';
      idIn.value = team ? '' : picked.value;
      if (toName) {
        toName.textContent = picked.getAttribute('data-recipient-name');
        toName.classList.remove('is-pop'); void toName.offsetWidth; toName.classList.add('is-pop');
      }
    };
    radios.forEach(function (r) { r.addEventListener('change', syncRecipient); });
    syncRecipient();

    var subject = form.querySelector('#ctp_contact_subject');
    form.querySelectorAll('[data-topic]').forEach(function (chip) {
      chip.addEventListener('click', function () {
        form.querySelectorAll('[data-topic]').forEach(function (c) { c.classList.toggle('is-on', c === chip); c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
        if (subject && (!subject.value || subject.getAttribute('data-from-topic') === '1')) {
          subject.value = chip.getAttribute('data-topic');
          subject.setAttribute('data-from-topic', '1');
        }
        if (subject) subject.focus();
      });
    });
    if (subject) subject.addEventListener('input', function () { subject.removeAttribute('data-from-topic'); });

    var msg = form.querySelector('[data-counted]');
    var count = form.querySelector('[data-count]');
    if (msg && count) { var upd = function () { count.textContent = msg.value.length; }; msg.addEventListener('input', upd); upd(); }

    form.addEventListener('submit', function () {
      var btn = form.querySelector('.composer-send');
      if (btn) { btn.classList.add('is-sending'); var l = btn.querySelector('[data-send-label]'); if (l) l.textContent = 'Sending…'; }
    });
  });

  /* ---------- All projects: play each demo while it is on screen ---------- */
  if ('IntersectionObserver' in window && !reduceMotion) {
    var rowObs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        var v = entry.target;
        if (entry.isIntersecting) { var pr = v.play(); if (pr && pr.catch) pr.catch(function () {}); } else v.pause();
      });
    }, { threshold: 0.4 });
    document.querySelectorAll('[data-row-video]').forEach(function (v) { rowObs.observe(v); });
  }

  /* ---------- Team expertise tabs ---------- */
  document.querySelectorAll('[data-expertise]').forEach(function (box) {
    var tabs = Array.prototype.slice.call(box.querySelectorAll('[role="tab"]'));
    var show = function (tab, focus) {
      tabs.forEach(function (t) {
        var on = t === tab;
        t.classList.toggle('is-active', on);
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.tabIndex = on ? 0 : -1;
        var panel = document.getElementById(t.getAttribute('aria-controls'));
        if (!panel) return;
        panel.hidden = !on;
        panel.classList.toggle('is-active', on);
        if (on) { panel.classList.remove('is-entering'); void panel.offsetWidth; panel.classList.add('is-entering'); }
      });
      if (focus) tab.focus();
      // Keep the chosen member centred in the sideways tab strip (only the strip scrolls, never the page).
      var strip = tab.parentElement;
      if (strip && strip.scrollWidth > strip.clientWidth) strip.scrollTo({ left: tab.offsetLeft - (strip.clientWidth - tab.offsetWidth) / 2, behavior: reduceMotion ? 'auto' : 'smooth' });
    };
    tabs.forEach(function (tab, i) {
      tab.addEventListener('click', function () { show(tab, false); });
      tab.addEventListener('keydown', function (e) {
        var k = e.key, j = -1;
        if (k === 'ArrowDown' || k === 'ArrowRight') j = (i + 1) % tabs.length;
        if (k === 'ArrowUp' || k === 'ArrowLeft') j = (i - 1 + tabs.length) % tabs.length;
        if (k === 'Home') j = 0; if (k === 'End') j = tabs.length - 1;
        if (j > -1) { e.preventDefault(); show(tabs[j], true); }
      });
    });
  });
  /* ---------- Startup intro: scenes 1–5, then the crown reveal hands the logo to the hero ---------- */
  (function () {
    var intro = document.querySelector('[data-intro]');
    if (!intro) return;
    var root = document.documentElement;
    var scenes = Array.prototype.slice.call(intro.querySelectorAll('[data-intro-scene]'));
    var labels = Array.prototype.slice.call(intro.querySelectorAll('[data-intro-label]'));
    var segs = Array.prototype.slice.call(intro.querySelectorAll('[data-intro-seg]'));
    var countEl = intro.querySelector('[data-intro-count]');
    var timeline = intro.querySelector('.ui-timeline');
    var skipBtn = intro.querySelector('[data-intro-skip]');
    var pauseBtn = intro.querySelector('[data-intro-pause]');
    var pauseLabel = pauseBtn ? pauseBtn.querySelector('[data-pause-label]') : null;
    var fixedStyle = intro.getAttribute('data-style');
    var LEN = parseInt(intro.getAttribute('data-len'), 10) || 4000;
    var REVEAL = 2700, FLY = 1100;
    var running = false, paused = false, clock = 0, last = 0, raf = 0, events = [], opener = null, endTimer = 0;

    var pickStyle = function () {
      if (fixedStyle !== 'random') return fixedStyle;
      var prev = '', pool, pick;
      try { prev = localStorage.getItem('ctp-intro-last') || ''; } catch (e) {}
      pool = ['dark', 'colour', 'mix'].filter(function (s) { return s !== prev; });
      pick = pool[Math.floor(Math.random() * pool.length)];
      try { localStorage.setItem('ctp-intro-last', pick); } catch (e) {}
      return pick;
    };
    var setPaused = function (on) {
      paused = on;
      intro.classList.toggle('is-paused', on);
      if (pauseBtn) {
        pauseBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
        if (pauseLabel) pauseLabel.textContent = pauseBtn.getAttribute(on ? 'data-label-resume' : 'data-label-pause');
      }
    };
    var tick = function (now) {
      if (!running) { raf = 0; return; }
      if (!last) last = now;
      var dt = Math.min(now - last, 100);
      last = now;
      if (!paused) clock += dt;
      while (events.length && events[0].t <= clock) events.shift().fn();
      raf = window.requestAnimationFrame(tick);
    };
    var reset = function () {
      intro.classList.add('is-resetting');
      intro.classList.remove('is-ending', 'is-flying', 'is-fading', 'no-flight');
      scenes.forEach(function (s) { s.classList.remove('is-shown', 'is-current', 'is-gone'); });
      segs.forEach(function (s) { s.classList.remove('is-shown'); });
      labels.forEach(function (l) { l.classList.remove('is-current', 'is-done'); });
      if (timeline) timeline.style.setProperty('--k', 0);
      if (countEl) countEl.textContent = '01';
      setPaused(false);
      void intro.offsetWidth;
      intro.classList.remove('is-resetting');
    };
    var show = function (k) {
      scenes.forEach(function (s, i) {
        if (i === k) s.classList.add('is-shown', 'is-current');
        else if (i < k) { s.classList.remove('is-current'); s.classList.add('is-gone'); }
      });
      if (segs[k]) segs[k].classList.add('is-shown');
      labels.forEach(function (l, i) { l.classList.toggle('is-current', i === k); l.classList.toggle('is-done', i < k); });
      if (timeline) timeline.style.setProperty('--k', k);
      if (countEl) countEl.textContent = (k + 1 < 10 ? '0' : '') + (k + 1);
    };
    // Where the hero logo sits, so the finale logo can match its size and fly onto it.
    var measure = function () {
      var mark = document.querySelector('.spot-mark');
      var vw = window.innerWidth, vh = window.innerHeight;
      var cy = vh * (vw <= 760 ? 0.40 : 0.44);
      if (!mark) { intro.classList.add('no-flight'); return; }
      var r = mark.getBoundingClientRect();
      var w = mark.offsetWidth || r.width;
      var mx = r.left + r.width / 2, my = r.top + r.height / 2;
      intro.style.setProperty('--fw', Math.round(w) + 'px');
      intro.style.setProperty('--fx', Math.round(mx - vw / 2) + 'px');
      intro.style.setProperty('--fy', Math.round(my - cy) + 'px');
      intro.classList.toggle('no-flight', my > vh * 0.92 || my < 0);
    };
    var closeOverlay = function () {
      running = false;
      window.clearTimeout(endTimer);
      intro.classList.remove('is-open'); intro.hidden = true;
      root.classList.remove('uc-intro-play', 'uc-intro-lock', 'uc-intro-handoff');
      root.classList.add('uc-intro-done');
      document.removeEventListener('keydown', onKey);
      reset();
      if (opener) { opener.focus({ preventScroll: true }); opener = null; }
    };
    var ending = function () {
      measure();
      root.classList.add('uc-intro-handoff');
      intro.classList.add('is-ending');
    };
    var fly = function () {
      measure();
      intro.classList.add('is-flying');
      root.classList.remove('uc-intro-play', 'uc-intro-lock');
      try { sessionStorage.setItem('ctp-intro-seen', '1'); } catch (e) {}
    };
    var skip = function () {
      if (!running) return;
      events = [];
      try { sessionStorage.setItem('ctp-intro-seen', '1'); } catch (e) {}
      intro.classList.add('is-fading');
      root.classList.remove('uc-intro-play', 'uc-intro-lock', 'uc-intro-handoff');
      endTimer = window.setTimeout(closeOverlay, 480);
    };
    var onKey = function (e) {
      if (e.key === 'Escape') { skip(); }
      else if (e.key === ' ' || e.code === 'Space') { if (document.activeElement && document.activeElement.tagName === 'BUTTON') return; e.preventDefault(); setPaused(!paused); }
    };
    var play = function () {
      window.clearTimeout(endTimer);
      reset();
      intro.setAttribute('data-style', pickStyle());
      intro.style.setProperty('--len', (LEN / 1000) + 's');
      intro.hidden = false;
      intro.classList.add('is-open');
      root.classList.add('uc-intro-lock');
      root.classList.remove('uc-intro-done');
      window.ctpIntroStarted = true;
      measure();
      var end = 120 + scenes.length * LEN;
      events = [];
      scenes.forEach(function (s, i) { events.push({ t: 120 + i * LEN, fn: function () { show(i); } }); });
      events.push({ t: end, fn: ending });
      events.push({ t: end + REVEAL, fn: fly });
      events.push({ t: end + REVEAL + FLY, fn: closeOverlay });
      clock = 0; last = 0; running = true;
      document.addEventListener('keydown', onKey);
      if (!raf) raf = window.requestAnimationFrame(tick);
      if (skipBtn) skipBtn.focus({ preventScroll: true });
    };
    if (skipBtn) skipBtn.addEventListener('click', skip);
    if (pauseBtn) pauseBtn.addEventListener('click', function () { setPaused(!paused); });
    document.querySelectorAll('[data-intro-play]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        opener = btn;
        root.style.scrollBehavior = 'auto'; window.scrollTo(0, 0); root.style.scrollBehavior = '';
        play();
      });
    });
    if (root.classList.contains('uc-intro-play')) play();
  }());
}());

/* CV sheet: "Download CV (PDF)" opens the print dialog, where visitors choose Save as PDF. */
(function () {
  var btns = document.querySelectorAll('[data-cv-print]');
  Array.prototype.forEach.call(btns, function (b) {
    b.addEventListener('click', function () {
      document.querySelectorAll('[data-reveal]').forEach(function (el) { el.classList.add('is-in'); });
      window.print();
    });
  });
}());
