/* Modern motion: scroll reveals, count-ups, cursor glow, photo parallax,
   magnetic buttons and 3D card tilt. Skipped for people who ask their
   device for reduced motion. The page works fully without this file. */
(function () {
  'use strict';

  var root = document.documentElement;
  if (!root.classList.contains('motion')) return; // reduced motion, or no JS
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var lerp = function (a, b, t) { return a + (b - a) * t; };

  /* ---------- Scroll progress bar ---------- */
  var bar = document.createElement('div');
  bar.className = 'scroll-bar';
  document.body.appendChild(bar);
  function updateBar() {
    var max = document.documentElement.scrollHeight - innerHeight;
    bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, scrollY / max) : 0) + ')';
  }
  addEventListener('scroll', updateBar, { passive: true });
  updateBar();

  /* ---------- Reveal on scroll ---------- */
  // [selector, stagger between siblings (s)]
  var groups = [
    ['.section .label, .section h2, .sec-head > div > p, .split .lead, .cta > div', 0],
    ['.problem', .08], ['.acc-item', .08], ['.about-photo', 0], ['.cred', .06], ['.about-lead, .creds-title, .about-copy > p', .05],
    ['.result-card', .08], ['.sec-foot', 0], ['.ai-chat', 0], ['.ai-bubble', .25], ['.ai-copy > *', .06], ['.ai-checks li', .06], ['.quote-card', .1],
    ['.stats > div', .1], ['.brand-tile', .04], ['.step', .12], ['.cta .btn', 0],
    ['.page-head > *', .1], ['.booking-grid > *', .12], ['.legal > *', .03],
    ['.wwd-media', 0], ['.wwd-copy > *', .08], ['.wwd-services li', .08], ['.wwd-connected h2, .wwd-flow', .1], ['.wwd-partner-intro > *', .08], ['.wwd-team > *', .1], ['.wwd-closing h2', 0]
  ];
  var items = [];
  groups.forEach(function (g) {
    var seen = new Map();
    document.querySelectorAll(g[0]).forEach(function (el) {
      if (el.closest('.hero')) return;
      var parent = el.parentNode, i = seen.get(parent) || 0;
      seen.set(parent, i + 1);
      el.style.setProperty('--d', Math.min(i * g[1], .8) + 's');
      el.classList.add('rv');
      items.push(el);
    });
  });
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target;
        io.unobserve(el);
        el.classList.add('rv-in');
        el.classList.remove('rv');
        // Hand transforms back to the element's own hover effects afterwards
        setTimeout(function () { el.classList.remove('rv-in'); el.style.removeProperty('--d'); }, 1400);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: .12 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.remove('rv'); });
  }

  /* ---------- Count up numbers ("17 years") ---------- */
  function countUp(el) {
    var m = el.textContent.match(/^(\D*)(\d+)(.*)$/);
    if (!m) return;
    var end = +m[2], start = null, dur = 1400;
    function step(t) {
      if (start === null) start = t;
      var p = Math.min(1, (t - start) / dur), eased = 1 - Math.pow(1 - p, 3);
      el.textContent = m[1] + Math.round(end * eased) + m[3];
      if (p < 1) requestAnimationFrame(step);
    }
    el.textContent = m[1] + '0' + m[3];
    requestAnimationFrame(step);
  }
  var counters = document.querySelectorAll('.hero .stat strong, .stats strong');
  if ('IntersectionObserver' in window) {
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        co.unobserve(en.target);
        // Hero numbers wait for their entrance animation
        setTimeout(function () { countUp(en.target); }, en.target.closest('.hero') ? 700 : 0);
      });
    }, { threshold: .6 });
    counters.forEach(function (el) { co.observe(el); });
  }

  if (!finePointer) return; // everything below follows the mouse

  /* ---------- Cursor glow + ring ---------- */
  var glow = document.createElement('div'), ring = document.createElement('div');
  glow.className = 'cursor-glow';
  ring.className = 'cursor-ring';
  document.body.appendChild(glow);
  document.body.appendChild(ring);
  var mouse = { x: innerWidth / 2, y: innerHeight / 3 }, g = { x: mouse.x, y: mouse.y }, r = { x: mouse.x, y: mouse.y };
  var hasMoved = false;
  addEventListener('mousemove', function (e) {
    mouse.x = e.clientX; mouse.y = e.clientY;
    if (!hasMoved) { hasMoved = true; root.classList.add('cursor-on'); r.x = g.x = mouse.x; r.y = g.y = mouse.y; }
  }, { passive: true });
  document.addEventListener('mouseleave', function () { root.classList.remove('cursor-on'); hasMoved = false; });
  document.addEventListener('mouseover', function (e) {
    ring.classList.toggle('is-link', !!e.target.closest('a, button, label, summary, input, textarea, select'));
  });
  document.addEventListener('mousedown', function () { ring.classList.add('is-down'); });
  document.addEventListener('mouseup', function () { ring.classList.remove('is-down'); });

  /* ---------- Hero parallax (photo and side text follow the mouse) ---------- */
  var hero = document.querySelector('.hero');
  var layers = hero ? [
    [hero.querySelector('.arch'), -14, 1],      // [element, strength px, tilt]
    [hero.querySelector('.hero-side.left'), 10, 0],
    [hero.querySelector('.hero-side.right'), 10, 0],
    [hero.querySelector('.spin'), -8, 0]
  ].filter(function (l) { return l[0]; }) : [];
  var par = { x: 0, y: 0 }, parTarget = { x: 0, y: 0 };
  if (hero) {
    hero.addEventListener('mousemove', function (e) {
      var b = hero.getBoundingClientRect();
      parTarget.x = (e.clientX - b.left) / b.width - .5;
      parTarget.y = (e.clientY - b.top) / b.height - .5;
    });
    hero.addEventListener('mouseleave', function () { parTarget.x = parTarget.y = 0; });
  }

  function frame() {
    g.x = lerp(g.x, mouse.x, .12); g.y = lerp(g.y, mouse.y, .12);
    r.x = lerp(r.x, mouse.x, .3); r.y = lerp(r.y, mouse.y, .3);
    glow.style.transform = 'translate3d(' + g.x + 'px,' + g.y + 'px,0)';
    ring.style.transform = 'translate3d(' + r.x + 'px,' + r.y + 'px,0)';

    par.x = lerp(par.x, parTarget.x, .08); par.y = lerp(par.y, parTarget.y, .08);
    layers.forEach(function (l) {
      var tx = par.x * l[1] * 2, ty = par.y * l[1] * 1.4;
      l[0].style.transform = 'translate3d(' + tx.toFixed(2) + 'px,' + ty.toFixed(2) + 'px,0)'
        + (l[2] ? ' rotateY(' + (par.x * 6).toFixed(2) + 'deg) rotateX(' + (-par.y * 4).toFixed(2) + 'deg)' : '');
    });
    requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);

  /* ---------- Magnetic buttons ---------- */
  document.querySelectorAll('.btn, .talk, .spin').forEach(function (btn) {
    if (btn.classList.contains('spin')) return; // the spinning badge already moves with the hero
    btn.addEventListener('mousemove', function (e) {
      var b = btn.getBoundingClientRect();
      var x = (e.clientX - b.left - b.width / 2) * .22, y = (e.clientY - b.top - b.height / 2) * .32;
      btn.style.transform = 'translate(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px)';
    });
    btn.addEventListener('mouseleave', function () { btn.style.transform = ''; });
  });

  /* ---------- 3D tilt cards ---------- */
  document.querySelectorAll('.step, .about-photo, .brand-tile, .panel, .result-card, .quote-card, .wwd-team-card').forEach(function (card) {
    var max = card.classList.contains('brand-tile') ? 10 : 7;
    card.classList.add('tilt');
    card.addEventListener('mousemove', function (e) {
      var b = card.getBoundingClientRect();
      var x = (e.clientX - b.left) / b.width - .5, y = (e.clientY - b.top) / b.height - .5;
      card.style.transform = 'perspective(900px) rotateX(' + (-y * max).toFixed(2) + 'deg) rotateY(' + (x * max).toFixed(2) + 'deg) translateY(-4px)';
      card.style.setProperty('--gx', (x + .5) * 100 + '%');
      card.style.setProperty('--gy', (y + .5) * 100 + '%');
    });
    card.addEventListener('mouseleave', function () { card.style.transform = ''; });
  });
})();
