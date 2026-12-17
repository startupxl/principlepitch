/* Principle Pitch — homepage interactions. One init per section; each is a no-op when its section is hidden. */
(function () {
  'use strict';
  var d = document, w = window;
  d.documentElement.classList.add('js-home');   /* home start states (home.css) only apply once this file runs */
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
      if (!reduce) cards.forEach(function (c, i) { var r = c.getBoundingClientRect(); first[i] = [r.left, r.top, r.width]; });
      var match = function (c) { return (' ' + c.getAttribute('data-groups') + ' ').indexOf(' ' + g + ' ') > -1; };
      cards.slice().sort(function (a, b) { return (match(b) - match(a)) || (cards.indexOf(a) - cards.indexOf(b)); })
        .forEach(function (c) { grid.appendChild(c); c.classList.toggle('is-match', match(c)); c.classList.toggle('is-dim', !match(c)); });
      if (!reduce && grid.animate) cards.forEach(function (c, i) {
        var r = c.getBoundingClientRect(), dx = first[i][0] - r.left, dy = first[i][1] - r.top;
        if (!r.width) return;   // now hidden (phones): nothing to animate
        if (!first[i][2]) { c.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 300, easing: 'ease-out' }); return; }   // was display:none (phones): fade in, don't fly in from 0,0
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

  /* ---------- coach chat: bubbles appear one by one, once ---------- */
  function initChat() {
    var chat = d.querySelector('[data-chat]');
    if (!chat) return;
    var bubbles = [].slice.call(chat.querySelectorAll('.bubble'));
    var typing = chat.querySelector('.typing');
    if (reduce || !bubbles.length) { chat.classList.add('is-done'); return; }
    onceVisible(chat, 0.4, function () {
      var i = 0;
      (function next() {
        if (i >= bubbles.length) { if (typing) typing.classList.remove('is-on'); chat.classList.add('is-done'); return; }
        var b = bubbles[i++], bot = b.classList.contains('bubble--bot');
        if (bot && typing) {
          b.parentNode.insertBefore(typing, b);
          typing.classList.add('is-on');
          w.setTimeout(function () { typing.classList.remove('is-on'); b.classList.add('is-shown'); w.setTimeout(next, 500); }, 600);
        } else { b.classList.add('is-shown'); w.setTimeout(next, 700); }
      })();
    });
  }

  /* ---------- pricing: monthly / annual toggle ---------- */
  function initPricing() {
    var root = d.getElementById('pricing');
    var group = root && root.querySelector('.billing');
    if (!group) return;
    var btns = [].slice.call(group.querySelectorAll('button'));
    var prices = [].slice.call(root.querySelectorAll('.price'));
    var ctas = [].slice.call(root.querySelectorAll('.plan-cta'));
    ctas.forEach(function (a) { a.setAttribute('data-href', a.getAttribute('href')); });

    function withAnnual(href) {
      if (/^(mailto:|tel:|#)/.test(href)) return href;
      var hash = '', k = href.indexOf('#');
      if (k > -1) { hash = href.slice(k); href = href.slice(0, k); }
      return href + (href.indexOf('?') > -1 ? '&' : '?') + 'billing=annual' + hash;
    }
    function set(annual) {
      btns.forEach(function (b) { b.setAttribute('aria-pressed', (b.getAttribute('data-billing') === 'annual') === annual ? 'true' : 'false'); });
      prices.forEach(function (p) {
        var txt = annual ? (p.getAttribute('data-annual') || p.getAttribute('data-monthly')) : p.getAttribute('data-monthly');
        var note = p.closest('.plan').querySelector('.annual-note');
        var swap = function () {
          p.textContent = txt;
          if (note) { var n = annual && p.hasAttribute('data-annual') ? note.getAttribute('data-note') : ''; note.textContent = n; note.hidden = !n; }
          p.classList.remove('is-swapping');
        };
        if (reduce) swap(); else { p.classList.add('is-swapping'); w.setTimeout(swap, 200); }
      });
      ctas.forEach(function (a) { var h = a.getAttribute('data-href'); a.setAttribute('href', annual ? withAnnual(h) : h); });
    }
    btns.forEach(function (b) { b.addEventListener('click', function () { set(b.getAttribute('data-billing') === 'annual'); }); });
  }

  /* One failing section must not leave another stuck in its hidden start state. */
  function safe(fn, fallback) { try { fn(); } catch (e) { try { fallback(); } catch (e2) {} if (w.console) console.error(e); } }
  function show(sel, cls) { var el = d.querySelector(sel); if (el) el.classList.add(cls); }
  safe(initDemo, function () { show('#demo', 'is-playing'); });
  safe(initPicker, function () {});
  safe(initChat, function () { show('[data-chat]', 'is-done'); });
  safe(initPricing, function () {});
})();
