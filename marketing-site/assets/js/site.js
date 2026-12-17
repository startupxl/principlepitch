/* Principle Pitch — site-wide behaviour.
   Content is fully visible without JS. Hidden start states only apply under html.js, and motion is skipped for reduced-motion visitors. */
(function () {
  'use strict';
  var d = document, w = window, root = d.documentElement;
  var reduce = w.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var canHover = w.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var hasIO = 'IntersectionObserver' in w;
  root.classList.add('js');
  d.body.classList.remove('js-off');

  /* ---------- nav, burger, sticky CTA ---------- */
  var nav = d.getElementById('nav'), burger = d.getElementById('burger'), links = d.getElementById('navlinks');
  var sticky = d.getElementById('stickycta'), hero = d.getElementById('top'), finalSec = d.querySelector('.final');
  function onScroll() {
    if (nav) nav.classList.toggle('is-scrolled', w.scrollY > 8);
    if (sticky) {
      var pastHero = hero ? hero.getBoundingClientRect().bottom < 0 : w.scrollY > 520;
      var nearEnd = finalSec ? finalSec.getBoundingClientRect().top < w.innerHeight : false;
      sticky.classList.toggle('show', pastHero && !nearEnd);
    }
  }
  w.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  if (burger && links) {
    burger.addEventListener('click', function () { var o = links.classList.toggle('open'); burger.setAttribute('aria-expanded', o ? 'true' : 'false'); });
    links.addEventListener('click', function (e) { if (e.target.closest('a')) { links.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); } });
    d.addEventListener('keydown', function (e) { if (e.key === 'Escape' && links.classList.contains('open')) { links.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); burger.focus(); } });
  }

  /* ---------- reveal with per-child stagger ---------- */
  var reveals = d.querySelectorAll('.reveal');
  reveals.forEach(function (el) {
    if (el.style.getPropertyValue('--d')) return;
    var sibs = el.parentElement ? [].filter.call(el.parentElement.children, function (c) { return c.classList.contains('reveal'); }) : [];
    el.style.setProperty('--d', Math.min(Math.max(sibs.indexOf(el), 0), 6) * 0.07 + 's');
  });
  function revealAll() { reveals.forEach(function (el) { el.classList.add('in'); }); }
  try {
    if (hasIO && !reduce) {
      var io = new IntersectionObserver(function (es) {
        es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
      }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
      reveals.forEach(function (el) { io.observe(el); });
    } else revealAll();
  } catch (e) { revealAll(); }   // never leave content hidden because an observer failed

  /* ---------- count-up: "72+", "13", "5 min" count from 0 once ---------- */
  function countUp(el, dur) {
    var txt = el.textContent.trim(), m = txt.match(/^(\D*)(\d+(?:\.\d+)?)(.*)$/);
    if (!m) return;
    var pre = m[1], end = parseFloat(m[2]), post = m[3], dec = (m[2].split('.')[1] || '').length, t0 = null;
    el.setAttribute('aria-label', txt);
    (function step(t) {
      if (t0 === null) t0 = t;
      var k = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - k, 3);
      el.textContent = pre + (end * e).toFixed(dec) + post;
      if (k < 1) w.requestAnimationFrame(step); else el.textContent = txt;
    })(performance.now());
  }
  w.PP = w.PP || {};
  w.PP.countUp = countUp;
  try {
    if (hasIO && !reduce) {
      var co = new IntersectionObserver(function (es) {
        es.forEach(function (e) { if (e.isIntersecting) { co.unobserve(e.target); countUp(e.target, 1300); } });
      }, { threshold: 0.6 });
      d.querySelectorAll('[data-count]').forEach(function (el) { co.observe(el); });
    }
  } catch (e) {}   // optional polish: a failure here must not stop consent/analytics below

  /* ---------- pause CSS loops while off screen ---------- */
  try {
    if (hasIO) {
      var lo = new IntersectionObserver(function (es) {
        es.forEach(function (e) { e.target.classList.toggle('is-offscreen', !e.isIntersecting); });
      }, { rootMargin: '80px 0px' });
      d.querySelectorAll('[data-loop]').forEach(function (el) { lo.observe(el); });
    }
  } catch (e) {}   // optional polish: a failure here must not stop consent/analytics below

  /* ---------- tilt + magnetic (fine pointers only) ---------- */
  if (!reduce && canHover) {
    d.querySelectorAll('.tilt').forEach(function (c) {
      c.addEventListener('pointermove', function (e) {
        var r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        c.style.transform = 'perspective(900px) rotateY(' + (x * 5) + 'deg) rotateX(' + (-y * 5) + 'deg) translateY(-3px)';
      });
      c.addEventListener('pointerleave', function () { c.style.transform = ''; });
    });
    d.querySelectorAll('.magnetic').forEach(function (b) {
      b.addEventListener('pointermove', function (e) {
        var r = b.getBoundingClientRect();
        b.style.transform = 'translate(' + ((e.clientX - r.left - r.width / 2) * 0.18) + 'px,' + ((e.clientY - r.top - r.height / 2) * 0.28) + 'px)';
      });
      b.addEventListener('pointerleave', function () { b.style.transform = ''; });
    });
  }

  /* ---------- consent: nothing loads before Accept ---------- */
  var KEY = 'pp_consent', box = d.getElementById('consent');
  function get() { try { var v = JSON.parse(localStorage.getItem(KEY) || 'null'); return v && Date.now() - v.t < 15552e6 ? v.v : null; } catch (e) { return null; } }
  function put(v) { try { localStorage.setItem(KEY, JSON.stringify({ v: v, t: Date.now() })); } catch (e) {} }
  function load(src) { var s = d.createElement('script'); s.async = true; s.src = src; s.nonce = PP.nonce; d.head.appendChild(s); return s; }
  function grant() {
    if (w.PP.ga) { gtag('consent', 'update', { analytics_storage: 'granted' }); load('https://www.googletagmanager.com/gtag/js?id=' + PP.ga); gtag('js', new Date()); gtag('config', PP.ga); }
    if (w.PP.clarity) { (function (c, l, a, r, i, t, y) { c[a] = c[a] || function () { (c[a].q = c[a].q || []).push(arguments); }; t = l.createElement(r); t.async = 1; t.src = 'https://www.clarity.ms/tag/' + i; t.nonce = PP.nonce; y = l.getElementsByTagName(r)[0]; y.parentNode.insertBefore(t, y); })(w, d, 'clarity', 'script', PP.clarity); }
  }
  var c = get(); if (c === 'accept') grant(); else if (c == null && box) box.hidden = false;
  function choose(v) { put(v); if (box) box.hidden = true; if (v === 'accept') grant(); }
  var a = d.getElementById('cc-accept'), r = d.getElementById('cc-reject'), o = d.getElementById('cc-open');
  if (a) a.addEventListener('click', function () { choose('accept'); });
  if (r) r.addEventListener('click', function () { choose('reject'); });
  if (o) o.addEventListener('click', function () { if (box) box.hidden = false; });

  /* ---------- analytics events (only after consent) ---------- */
  w.PP.track = function (name, params) { if (w.PP.ga && get() === 'accept' && typeof gtag === 'function') gtag('event', name, params || {}); };
  d.addEventListener('click', function (e) { var t = e.target.closest('[data-track]'); if (t) w.PP.track('cta_click', { cta: t.getAttribute('data-track') }); });
})();
