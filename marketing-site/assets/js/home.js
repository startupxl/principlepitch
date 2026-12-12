/* Principle Pitch — homepage interactions. One init per section; each is a no-op when its section is hidden. */
(function () {
  'use strict';
  var d = document, w = window;
  var reduce = w.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasIO = 'IntersectionObserver' in w;

  /* Run fn once when el is at least `ratio` visible (immediately without IntersectionObserver). */
  function onceVisible(el, ratio, fn) {
    if (!hasIO) { fn(); return; }
    var io = new IntersectionObserver(function (es) {
      if (es[0].isIntersecting) { io.disconnect(); fn(); }
    }, { threshold: ratio });
    io.observe(el);
  }

  /* ---------- mess -> structure demo: plays once ---------- */
  function initDemo() {
    var demo = d.getElementById('demo');
    if (!demo) return;
    var time = demo.querySelector('[data-time-from]');
    if (reduce) { demo.classList.add('is-playing'); return; }
    onceVisible(demo.querySelector('.demo-board') || demo, 0.35, function () {
      demo.classList.add('is-playing');
      if (!time) return;
      var finalTxt = time.textContent, from = parseFloat(time.getAttribute('data-time-from')), m = finalTxt.match(/^(\D*)(\d+(?:\.\d+)?)(.*)$/);
      if (!m || isNaN(from)) return;
      var to = parseFloat(m[2]), pre = m[1], post = m[3];
      time.setAttribute('aria-label', finalTxt);
      time.textContent = pre + from + post;
      w.setTimeout(function () {
        var t0 = null;
        (function step(t) {
          if (t0 === null) t0 = t;
          var k = Math.min(1, (t - t0) / 1200), e = 1 - Math.pow(1 - k, 3);
          time.textContent = pre + Math.round(from + (to - from) * e) + post;
          if (k < 1) w.requestAnimationFrame(step); else time.textContent = finalTxt;
        })(performance.now());
      }, 2600);
    });
  }

  /* ---------- framework picker: filter + FLIP reorder ---------- */
  function initPicker() {
    var root = d.getElementById('picker');
    if (!root) return;
    var chips = [].slice.call(root.querySelectorAll('.chip'));
    var grid = root.querySelector('.picker-grid');
    var live = root.querySelector('[aria-live]');
    if (!chips.length || !grid) return;
    var cards = [].slice.call(grid.children);   // original order, used as the tie-break

    function select(chip, announce, focus) {
      var g = chip.getAttribute('data-group');
      chips.forEach(function (c) {
        var on = c === chip;
        c.setAttribute('aria-pressed', on ? 'true' : 'false');
        c.tabIndex = on ? 0 : -1;
      });
      if (focus) chip.focus();
      var first = {};
      if (!reduce) cards.forEach(function (c, i) { var r = c.getBoundingClientRect(); first[i] = [r.left, r.top]; });
      var match = function (c) { return (' ' + c.getAttribute('data-groups') + ' ').indexOf(' ' + g + ' ') > -1; };
      cards.slice().sort(function (a, b) { return (match(b) - match(a)) || (cards.indexOf(a) - cards.indexOf(b)); })
        .forEach(function (c) { grid.appendChild(c); c.classList.toggle('is-match', match(c)); c.classList.toggle('is-dim', !match(c)); });
      if (!reduce && grid.animate) cards.forEach(function (c, i) {
        var r = c.getBoundingClientRect(), dx = first[i][0] - r.left, dy = first[i][1] - r.top;
        if (dx || dy) c.animate([{ transform: 'translate(' + dx + 'px,' + dy + 'px)' }, { transform: 'none' }], { duration: 650, easing: 'cubic-bezier(.6,0,.2,1)' });
      });
      if (announce && live) live.textContent = chip.textContent + ': ' + chip.getAttribute('data-names');
    }

    chips.forEach(function (c, i) {
      c.addEventListener('click', function () { select(c, true, false); if (w.PP && w.PP.track) w.PP.track('picker_select', { group: c.getAttribute('data-group') }); });
      c.addEventListener('keydown', function (e) {
        var k = e.key, n = chips.length, j = null;
        if (k === 'ArrowRight' || k === 'ArrowDown') j = (i + 1) % n;
        else if (k === 'ArrowLeft' || k === 'ArrowUp') j = (i - 1 + n) % n;
        else if (k === 'Home') j = 0;
        else if (k === 'End') j = n - 1;
        if (j === null) return;
        e.preventDefault();
        select(chips[j], true, true);
      });
    });
    var start = chips.filter(function (c) { return c.getAttribute('aria-pressed') === 'true'; })[0] || chips[0];
    select(start, false, false);
  }

  initDemo();
  initPicker();
})();
