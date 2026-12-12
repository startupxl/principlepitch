(function(){
  'use strict';
  var d=document,root=d.documentElement,reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  root.classList.add('js');d.body.classList.remove('js-off');
  var nav=d.getElementById('nav'),burger=d.getElementById('burger'),links=d.getElementById('navlinks');
  function onScroll(){nav.classList.toggle('scrolled',scrollY>24);var s=d.getElementById('stickycta');if(s){var near=scrollY<500||(innerHeight+scrollY>d.body.scrollHeight-700);s.classList.toggle('show',!near)}}
  addEventListener('scroll',onScroll,{passive:true});onScroll();
  if(burger)burger.addEventListener('click',function(){var o=links.classList.toggle('open');burger.setAttribute('aria-expanded',o)});
  if(links)links.addEventListener('click',function(e){if(e.target.tagName==='A')links.classList.remove('open')});

  /* scroll reveal */
  var els=d.querySelectorAll('.reveal');
  if('IntersectionObserver' in window&&!reduce){
    var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{threshold:.12,rootMargin:'0px 0px -6% 0px'});
    els.forEach(function(el){io.observe(el)});
  }else els.forEach(function(el){el.classList.add('in')});

  /* count-up */
  d.querySelectorAll('[data-count]').forEach(function(el){
    var raw=el.dataset.count,m=raw.match(/^(\D*)(\d+)(.*)$/);if(!m||reduce)return;
    var pre=m[1],end=+m[2],suf=m[3],done=false;
    new IntersectionObserver(function(es,o){if(es[0].isIntersecting&&!done){done=true;o.disconnect();var t0=performance.now();(function f(t){var p=Math.min((t-t0)/1200,1),v=Math.round(end*(1-Math.pow(1-p,3)));el.textContent=pre+v+suf;if(p<1)requestAnimationFrame(f)})(t0)}},{threshold:.6}).observe(el);
  });

  /* tilt + magnetic (pointer devices only) */
  if(!reduce&&matchMedia('(hover:hover)').matches){
    d.querySelectorAll('.tilt').forEach(function(c){
      c.addEventListener('pointermove',function(e){var r=c.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;c.style.transform='perspective(900px) rotateY('+x*6+'deg) rotateX('+-y*6+'deg) translateY(-4px)'});
      c.addEventListener('pointerleave',function(){c.style.transform=''});
    });
    d.querySelectorAll('.magnetic').forEach(function(b){
      b.addEventListener('pointermove',function(e){var r=b.getBoundingClientRect();b.style.transform='translate('+((e.clientX-r.left-r.width/2)*.18)+'px,'+((e.clientY-r.top-r.height/2)*.28)+'px)'});
      b.addEventListener('pointerleave',function(){b.style.transform=''});
    });
  }

  /* consent: nothing loads before Accept */
  var KEY='pp_consent',box=d.getElementById('consent');
  function get(){try{var v=JSON.parse(localStorage.getItem(KEY)||'null');return v&&Date.now()-v.t<15552e6?v.v:null}catch(e){return null}}
  function put(v){try{localStorage.setItem(KEY,JSON.stringify({v:v,t:Date.now()}))}catch(e){}}
  function load(src,attrs){var s=d.createElement('script');s.async=true;s.src=src;s.nonce=PP.nonce;d.head.appendChild(s);return s}
  function grant(){
    if(window.PP.ga){gtag('consent','update',{analytics_storage:'granted'});load('https://www.googletagmanager.com/gtag/js?id='+PP.ga);gtag('js',new Date());gtag('config',PP.ga)}
    if(window.PP.clarity){(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src='https://www.clarity.ms/tag/'+i;t.nonce=PP.nonce;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y)})(window,d,'clarity','script',PP.clarity)}
  }
  var c=get();if(c==='accept')grant();else if(c==null&&box)box.hidden=false;
  function choose(v){put(v);box.hidden=true;if(v==='accept')grant()}
  var a=d.getElementById('cc-accept'),r=d.getElementById('cc-reject'),o=d.getElementById('cc-open');
  if(a)a.onclick=function(){choose('accept')};if(r)r.onclick=function(){choose('reject')};if(o)o.onclick=function(){box.hidden=false};

  /* GA4 events (only fire if gtag loaded after consent) */
  d.addEventListener('click',function(e){var t=e.target.closest('[data-track]');if(t&&window.PP.ga&&c==='accept'||(t&&window.PP.ga&&get()==='accept'))gtag('event','cta_click',{cta:t.dataset.track})});
})();
