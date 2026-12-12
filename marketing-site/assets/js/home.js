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

  initDemo();
})();
