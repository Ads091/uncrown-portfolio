/* Christmas mode: snow, lights under the menu, a Santa hat on the logo, snow caps on team cards and a greeting.
   Everything is added only while html[data-theme="christmas"] and removed again when the visitor switches back. */
(function () {
  'use strict';
  var root = document.documentElement;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var added = [];
  var canvas = null, ctx = null, flakes = [], raf = 0, running = false;

  function el(tag, cls, html) { var n = document.createElement(tag); n.className = cls; n.setAttribute('aria-hidden', 'true'); if (html) n.innerHTML = html; added.push(n); return n; }

  var CAP = '<svg viewBox="0 0 300 20" preserveAspectRatio="none"><path d="M0 12 Q 8 2 24 6 Q 40 0 58 7 Q 76 1 96 6 Q 116 -1 138 6 Q 160 0 180 7 Q 200 1 222 6 Q 244 0 262 7 Q 282 2 300 8 L300 14 Q 290 20 276 14 Q 262 19 246 13 Q 232 18 214 12 Q 196 19 176 13 Q 150 19 128 13 Q 100 19 80 13 Q 50 19 28 14 Q 12 19 0 14 Z" fill="#fff"/></svg>';
  var HAT = '<svg viewBox="0 0 60 50"><path d="M6 38 C 14 14, 30 4, 46 10 C 52 12, 54 22, 50 30 C 46 22, 40 20, 34 22 C 28 26, 26 32, 26 38 Z" fill="#d7192f"/><path d="M6 38 C 14 14, 30 4, 46 10 C 40 10, 30 16, 24 38 Z" fill="#9e0d1c" opacity=".45"/><rect x="2" y="34" width="30" height="10" rx="5" fill="#fff"/><circle cx="51" cy="32" r="6" fill="#fff"/></svg>';
  var TREE = '<svg viewBox="0 0 24 24"><path d="M12 2l3 5h-2l3 5h-2l4 6H6l4-6H8l3-5H9z" fill="#3ddc84"/><rect x="11" y="18" width="2" height="4" fill="#8b5a2b"/><circle cx="12" cy="2.5" r="1.6" fill="#f5c542"/><circle cx="10" cy="11" r="1" fill="#ff4d5e"/><circle cx="14" cy="15" r="1" fill="#f5c542"/></svg>';

  function lights() {
    var cols = ['#ff4d5e', '#f5c542', '#3ddc84', '#5ab4ff', '#ff9f40'];
    var s = '<svg viewBox="0 0 1000 22" preserveAspectRatio="none"><path d="M0 2 Q 25 14 50 2';
    for (var k = 1; k < 20; k++) s += ' T ' + (50 + k * 50) + ' 2';
    s += '" fill="none" stroke="#2e4a3a" stroke-width="1.6" vector-effect="non-scaling-stroke"/>';
    for (var j = 0; j < 20; j++) {
      var cx = 25 + j * 50, col = cols[j % 5];
      s += '<g class="xm-bulb" style="animation-delay:' + ((j % 5) * 0.3) + 's"><rect x="' + (cx - 2) + '" y="7" width="4" height="4" fill="#2e4a3a"/><ellipse cx="' + cx + '" cy="15" rx="4.2" ry="6" fill="' + col + '"/><circle cx="' + cx + '" cy="15" r="11" fill="' + col + '" opacity=".22"/></g>';
    }
    return s + '</svg>';
  }

  function resize() { if (!canvas) return; var d = Math.min(window.devicePixelRatio || 1, 2); canvas.width = innerWidth * d; canvas.height = innerHeight * d; }
  function frame(t) {
    if (!running) return;
    var w = canvas.width, h = canvas.height, d = Math.min(window.devicePixelRatio || 1, 2);
    ctx.clearRect(0, 0, w, h);
    for (var i = 0; i < flakes.length; i++) {
      var f = flakes[i];
      f.y += f.s; if (f.y > 1.02) { f.y = -0.02; f.x = Math.random(); }
      var px = (f.x + Math.sin(t / 2200 + f.p) * 0.012) * w, py = f.y * h;
      ctx.beginPath(); ctx.fillStyle = 'rgba(255,255,255,' + (0.35 + f.r / 5) + ')'; ctx.arc(px, py, f.r * d, 0, 6.283); ctx.fill();
    }
    raf = requestAnimationFrame(frame);
  }
  function startSnow() {
    canvas = el('canvas', 'xm-snow'); document.body.appendChild(canvas); ctx = canvas.getContext('2d');
    var n = Math.round(Math.min(150, innerWidth / 9));
    flakes = []; for (var i = 0; i < n; i++) flakes.push({ x: Math.random(), y: Math.random(), r: Math.random() * 2.3 + 0.6, s: Math.random() * 0.0011 + 0.0004, p: Math.random() * 6.28 });
    resize(); window.addEventListener('resize', resize);
    if (reduce) { running = true; frame(0); running = false; return; }
    running = true; raf = requestAnimationFrame(frame);
  }
  document.addEventListener('visibilitychange', function () {
    if (!canvas || reduce) return;
    if (document.hidden) { running = false; cancelAnimationFrame(raf); } else if (!running) { running = true; raf = requestAnimationFrame(frame); }
  });

  function on() {
    if (added.length) return;
    startSnow();
    var bar = document.querySelector('.header-bar');
    if (bar) bar.appendChild(el('div', 'xm-lights', lights()));
    var brand = document.querySelector('.site-brand');
    if (brand) brand.appendChild(el('span', 'xm-hat', HAT));
    Array.prototype.forEach.call(document.querySelectorAll('.member-card'), function (c) { c.appendChild(el('span', 'xm-cap', CAP)); });
    var eyebrow = document.querySelector('.spot-eyebrow');
    if (eyebrow) {
      var g = el('p', 'xm-greet', TREE + '<span>Merry Christmas &amp; a Happy New Year from Team Uncrown</span>');
      g.removeAttribute('aria-hidden');
      eyebrow.parentNode.insertBefore(g, eyebrow);
    }
  }
  function off() {
    running = false; cancelAnimationFrame(raf); window.removeEventListener('resize', resize); canvas = null;
    added.forEach(function (n) { if (n.parentNode) n.parentNode.removeChild(n); }); added = [];
  }
  function sync() { if (root.getAttribute('data-theme') === 'christmas') on(); else off(); }
  document.addEventListener('og:theme', sync);
  sync();
}());
