/* ============================================================
   Digital Liberia — landing page animation enhancements
   Dependency-free, progressive enhancement.
   Everything here is OPTIONAL: the page is fully usable with
   JavaScript disabled, and all motion respects the user's
   "reduce motion" accessibility setting.
   ============================================================ */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia &&
    window.matchMedia('(pointer: fine)').matches;

  /* ---------- 1. Scroll progress bar + sticky header state ---------- */
  var progress = document.querySelector('.scroll-progress');
  var header = document.querySelector('.site-header');

  function onScroll() {
    var top = window.scrollY || document.documentElement.scrollTop;
    var height = document.documentElement.scrollHeight - window.innerHeight;
    var ratio = height > 0 ? top / height : 0;
    if (progress) progress.style.transform = 'scaleX(' + ratio + ')';
    if (header) header.classList.toggle('scrolled', top > 8);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- 2. Scroll-reveal via IntersectionObserver ---------- */
  var revealEls = document.querySelectorAll('.reveal-on-scroll');

  if ('IntersectionObserver' in window && !reduceMotion) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          // small per-item stagger based on its position in its group
          var siblings = entry.target.parentNode
            ? entry.target.parentNode.children : [];
          var idx = Array.prototype.indexOf.call(siblings, entry.target);
          entry.target.style.transitionDelay = Math.min(idx, 8) * 0.06 + 's';
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    // No observer support or reduced motion: just show everything.
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
  }

  /* ---------- 3. Custom cursor follower ---------- */
  var dot = document.querySelector('.cursor-dot');
  var ring = document.querySelector('.cursor-ring');

  if (finePointer && !reduceMotion && dot && ring) {
    var mx = window.innerWidth / 2, my = window.innerHeight / 2;
    var rx = mx, ry = my;
    var active = false;

    window.addEventListener('mousemove', function (e) {
      mx = e.clientX; my = e.clientY;
      dot.style.transform = 'translate(' + mx + 'px,' + my + 'px)';
      if (!active) {            // fade the cursor in on first move
        active = true;
        document.body.classList.add('cursor-active');
      }
    });

    // The ring eases toward the pointer for a trailing effect.
    (function trail() {
      rx += (mx - rx) * 0.18;
      ry += (my - ry) * 0.18;
      ring.style.transform = 'translate(' + rx + 'px,' + ry + 'px)';
      requestAnimationFrame(trail);
    })();

    // Grow the ring over interactive elements.
    var interactive = 'a, button, .card, .area-chip, .theme-switch, ' +
      '.btn, input, select, textarea, label, .pill';
    document.querySelectorAll(interactive).forEach(function (el) {
      el.addEventListener('mouseenter', function () {
        document.body.classList.add('cursor-hover');
      });
      el.addEventListener('mouseleave', function () {
        document.body.classList.remove('cursor-hover');
      });
    });

    // Click pulse.
    window.addEventListener('mousedown', function () {
      document.body.classList.add('cursor-down');
    });
    window.addEventListener('mouseup', function () {
      document.body.classList.remove('cursor-down');
    });

    document.addEventListener('mouseleave', function () {
      document.body.classList.remove('cursor-active');
    });
  }

  /* ---------- 4. Cursor-reactive parallax ---------- */
  var layers = document.querySelectorAll('[data-parallax]');

  if (finePointer && !reduceMotion && layers.length) {
    var px = 0, py = 0, tx = 0, ty = 0;

    window.addEventListener('mousemove', function (e) {
      tx = (e.clientX / window.innerWidth - 0.5);
      ty = (e.clientY / window.innerHeight - 0.5);
    });

    (function move() {
      px += (tx - px) * 0.08;
      py += (ty - py) * 0.08;
      layers.forEach(function (l) {
        var depth = parseFloat(l.getAttribute('data-parallax')) || 10;
        l.style.transform =
          'translate(' + (px * depth) + 'px,' + (py * depth) + 'px)';
      });
      requestAnimationFrame(move);
    })();
  }

  /* ---------- 5. Pointer-tracking glow on cards ---------- */
  if (finePointer && !reduceMotion) {
    document.querySelectorAll('.card').forEach(function (card) {
      card.addEventListener('mousemove', function (e) {
        var r = card.getBoundingClientRect();
        card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        card.style.setProperty('--my', (e.clientY - r.top) + 'px');
      });
    });
  }

  /* ---------- 6. Count-up on the hero stats ---------- */
  var stats = document.querySelectorAll('.hero-stats .stat strong');

  if (stats.length && !reduceMotion && 'IntersectionObserver' in window) {
    var countObserver = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        var raw = el.textContent.trim();           // e.g. "18+", "100%", "12"
        var num = parseInt(raw.replace(/\D/g, ''), 10);
        var suffix = raw.replace(/[0-9]/g, '');
        if (isNaN(num)) { obs.unobserve(el); return; }
        var start = null, dur = 1100;
        function tick(ts) {
          if (start === null) start = ts;
          var p = Math.min((ts - start) / dur, 1);
          var eased = 1 - Math.pow(1 - p, 3);       // easeOutCubic
          el.textContent = Math.round(num * eased) + suffix;
          if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
        obs.unobserve(el);
      });
    }, { threshold: 0.6 });

    stats.forEach(function (el) { countObserver.observe(el); });
  }
})();
