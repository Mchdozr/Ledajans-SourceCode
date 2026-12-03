/* =====================================================================
   LEDAJANS — Yeni Görünüm Katmanı (UI 2027) · JS
   Sadece görünüm/animasyon. İçeriğe dokunmaz. Hata olursa sayfa eski haliyle kalır.
   ===================================================================== */
(function () {
  'use strict';
  var d = document, w = window, root = d.documentElement;
  var reduce = w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function ready(fn) { if (d.readyState !== 'loading') fn(); else d.addEventListener('DOMContentLoaded', fn); }


  /* 1) Üst ilerleme çubuğu */
  function progressBar() {
    var bar = d.createElement('div');
    bar.className = 'lx-progress';
    bar.setAttribute('aria-hidden', 'true');
    d.body.appendChild(bar);
    var ticking = false;
    function update() {
      var h = root.scrollHeight - w.innerHeight;
      bar.style.setProperty('--lx-p', h > 0 ? Math.min(1, w.scrollY / h) : 0);
      ticking = false;
    }
    w.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    update();
  }

  /* 2) Kaydırınca beliren içerik */
  var GROUPS = [
    // [kapsayıcı seçici, çocuk seçici]  → çocuklar sırayla (stagger) gelir
    ['.ledajans-indoor-features', '.ledajans-indoor-feature'],
    ['.ledajans-outdoor-features', '.ledajans-outdoor-feature'],
    ['.ledajans-projects-grid, [class*="ledajans-projects-list"]', '.ledajans-project-card'],
    ['.la-ir-hub-cards', '.la-ir-hub-card'],
    ['.la-or-hub-cards', '.la-or-hub-card'],
    ['.ledajans-iletisim-grid', ':scope > *'],
    ['.ledajans-ofis-grid, .ledajans-ofisler', '.ledajans-ofis-kart'],
    ['.control-cards-sections-grid', ':scope > *'],
    ['.ledajans-footer-grid', ':scope > *']
  ];
  var SINGLES = [
    '.control-cards-section', '.la-faq-item', 'details',
    '.ledajans-projects-header', '.ledajans-blog-header', '.ledajans-reviews-header',
    '.ledajans-home-marquee-title', '.ledajans-home-marquee-sub', '.ledajans-home-marquee-eyebrow',
    '.ledajans-ofis-kart', '.product-feature-item', '.product-service-item', '.lj-card', '.lj-top',
    '.lj-tabs', '.lj-table-wrap', '.post-content > *', '.elementor-widget-gva-heading-block',
    '.ledajans-projects-sector', '.ledajans-projects-copy-stat'
  ];
  var SIDES = [
    ['.ledajans-about-image-wrapper', 'lx-reveal-l'],
    ['.ledajans-indoor-image-wrapper', 'lx-reveal-r'],
    ['.ledajans-outdoor-image-wrapper', 'lx-reveal-l']
  ];

  function inHero(el) { return !!el.closest('.la1, .ledajans-blog-hero, .ledajans-iletisim-hero, .custom-breadcrumb, header, .lx-preview-bar, .swiper, .swiper-container, .gva-offcanvas, .canvas-mobile'); }
  function aboveFold(el) { var r = el.getBoundingClientRect(); return r.top < w.innerHeight * 0.92 && r.bottom > 0; }

  function reveal() {
    if (!('IntersectionObserver' in w)) return;
    var marked = [];
    function mark(el, extra, delay) {
      if (!el || el.classList.contains('lx-reveal') || inHero(el) || aboveFold(el)) return;
      el.classList.add('lx-reveal');
      if (extra) el.classList.add(extra);
      if (delay) el.style.setProperty('--lx-d', delay + 's');
      marked.push(el);
    }
    GROUPS.forEach(function (g) {
      d.querySelectorAll(g[0]).forEach(function (box) {
        var kids; try { kids = box.querySelectorAll(g[1]); } catch (e) { kids = box.children; }
        Array.prototype.forEach.call(kids, function (k, i) { mark(k, null, Math.min(i, 6) * 0.08); });
      });
    });
    SIDES.forEach(function (s) { d.querySelectorAll(s[0]).forEach(function (el) { mark(el, s[1]); }); });
    SINGLES.forEach(function (sel) {
      d.querySelectorAll(sel).forEach(function (el) {
        // Bir üstü zaten animasyonluysa iç içe animasyon yapma
        if (el.parentElement && el.parentElement.closest('.lx-reveal')) return;
        mark(el);
      });
    });

    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('lx-in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    marked.forEach(function (el) { io.observe(el); });

    // Güvenlik: 4 sn sonra hâlâ görünmeyen (ör. gizli sekme) öğe kalmasın
    w.addEventListener('load', function () {
      setTimeout(function () {
        marked.forEach(function (el) { if (aboveFold(el)) el.classList.add('lx-in'); });
      }, 400);
    });
  }

  /* 3) Kartlarda imleci takip eden hafif turuncu parlama */
  function cursorGlow() {
    if (w.matchMedia && !w.matchMedia('(hover: hover)').matches) return;
    var sel = '.ledajans-project-card, .ledajans-blog-card, .products-card-inner, .la-ir-hub-card, .la-or-hub-card, .lj-card, .ledajans-ofis-kart, .product-feature-item, .product-service-item, .ledajans-indoor-feature, .ledajans-outdoor-feature, .ledajans-projects-sector';
    d.querySelectorAll(sel).forEach(function (c) { c.classList.add('lx-glow'); });
    d.addEventListener('pointermove', function (e) {
      var c = e.target.closest && e.target.closest('.lx-glow');
      if (!c) return;
      var r = c.getBoundingClientRect();
      c.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      c.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }, { passive: true });
  }

  /* 4) "25 Yıllık Tecrübe" gibi büyük rakamları saydır */
  function countUp() {
    var cands = d.querySelectorAll('.ledajans-about-image-wrapper *, .ledajans-projects-copy-stat *');
    var nums = [];
    cands.forEach(function (el) {
      if (el.children.length) return;
      var t = (el.textContent || '').trim();
      if (/^\d{1,4}\+?$/.test(t)) nums.push(el);
    });
    if (!nums.length || !('IntersectionObserver' in w)) return;
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (en) {
        if (!en.isIntersecting) return;
        io.unobserve(en.target);
        var el = en.target, txt = el.textContent.trim(), plus = /\+$/.test(txt) ? '+' : '';
        var end = parseInt(txt, 10), t0 = null, dur = 1400;
        function step(ts) {
          if (!t0) t0 = ts;
          var p = Math.min(1, (ts - t0) / dur), e = 1 - Math.pow(1 - p, 4);
          el.textContent = Math.round(end * e) + plus;
          if (p < 1) requestAnimationFrame(step); else el.textContent = txt;
        }
        requestAnimationFrame(step);
      });
    }, { threshold: 0.6 });
    nums.forEach(function (n) { io.observe(n); });
  }


  /* 5) Bölüm başlıkları maske ile açılır */
  function titles() {
    if (!('IntersectionObserver' in w)) return;
    var sel = '.ledajans-projects-title, .ledajans-reviews-title, .ledajans-blog-title, .ledajans-home-marquee-title, .ledajans-about-title, .ledajans-indoor-title, .ledajans-outdoor-title, .ledajans-projects-faq > h2, .ledajans-projects-cta h2, .control-cards-title, .ledajans-projects-copy h2';
    var list = [];
    d.querySelectorAll(sel).forEach(function (el) {
      if (inHero(el) || aboveFold(el)) return;
      if (el.closest('.lx-reveal')) { el.closest('.lx-reveal').classList.add('lx-in'); }
      el.classList.add('lx-title'); list.push(el);
    });
    // Gizli (clip-path) başlık kendisi gözlenemez → kapsayıcısını gözle
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (en) {
        if (!en.isIntersecting) return;
        (en.target._lxTitles || []).forEach(function (t) { t.classList.add('lx-in'); });
        io.unobserve(en.target);
      });
    }, { rootMargin: '0px 0px -12% 0px', threshold: 0 });
    list.forEach(function (el) {
      var host = el.parentElement || el;
      (host._lxTitles = host._lxTitles || []).push(el);
      io.observe(host);
    });
  }

  /* 6) Paralaks: hero görseli ve iç/dış mekan görselleri */
  function parallax() {
    var items = [];
    d.querySelectorAll('.la1-poster').forEach(function (el) { items.push({ el: el, k: 0.22, hero: true }); });
    d.querySelectorAll('.ledajans-indoor-image-wrapper img, .ledajans-outdoor-image-wrapper img').forEach(function (el) { items.push({ el: el, k: -0.06 }); });
    if (!items.length) return;
    var ticking = false;
    function run() {
      var vh = w.innerHeight;
      items.forEach(function (it) {
        var r = it.el.getBoundingClientRect();
        if (r.bottom < -200 || r.top > vh + 200) return;
        var y = it.hero ? w.scrollY * it.k : ((r.top + r.height / 2) - vh / 2) * it.k;
        it.el.style.translate = '0 ' + y.toFixed(1) + 'px';
      });
      ticking = false;
    }
    w.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(run); } }, { passive: true });
    run();
  }

  /* Önizleme çubuğunda bulunulan sayfayı işaretle (canlıda bu çubuk yok) */
  function markPreviewBar() {
    var bar = d.querySelector('.lx-preview-bar');
    if (!bar) return;
    bar.querySelectorAll('a').forEach(function (a) {
      if (a.getAttribute('href') === location.pathname) a.classList.add('is-here');
    });
  }
  // Tüm tanımlar yüklendikten sonra başlat
  ready(function () {
    try {
      root.classList.add('lx-js');
      progressBar();
      if (!reduce) { reveal(); titles(); cursorGlow(); countUp(); parallax(); }
      markPreviewBar();
    } catch (e) {
      root.classList.remove('lx-js');
      if (w.console) console.warn('[ledajans-ui]', e);
    }
  });
})();
