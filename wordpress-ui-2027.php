<?php
/**
 * Plugin Name: LEDAJANS UI 2027
 * Description: Yeni görünüm katmanı — animasyon, kartlar, butonlar, tipografi. İçerik/görsel değiştirmez. Header turuncu kalır.
 * Version: 2.0.0
 * Author: LEDAJANS
 *
 * Kaynak: tasarim-onizleme/ui/ (bu dosya scripts/build-ui-2027-plugin.py ile üretilir, elle düzenleme)
 * Geri almak için: Eklentiler → LEDAJANS UI 2027 → Devre dışı bırak.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_enqueue_scripts', function () {
    if (is_admin()) {
        return;
    }
    $css = <<<'CSS'
/* =====================================================================
   LEDAJANS — Yeni Görünüm Katmanı (UI 2027) · v1
   Sadece görünüm: metin, görsel ve içerik DEĞİŞMEZ.
   Ana renk korunur: #f46f2c
   Canlıya alırken: Görünüm → Özelleştir → Ek CSS  (veya Code Snippets → CSS)
   ===================================================================== */

:root {
  --lx-o: #f46f2c;
  --lx-o-2: #ff8b52;
  --lx-o-3: #d9571a;
  --lx-o-soft: rgba(244, 111, 44, .10);
  --lx-o-glow: rgba(244, 111, 44, .38);
  --lx-ink: #0b0f16;
  --lx-ink-2: #141a24;
  --lx-ink-3: #1d2533;
  --lx-text: #4a5262;
  --lx-head: #0f1522;
  --lx-line: rgba(15, 21, 34, .08);
  --lx-line-2: rgba(15, 21, 34, .14);
  --lx-bg: #ffffff;
  --lx-bg-2: #f6f7fa;
  --lx-r: 20px;
  --lx-r-sm: 12px;
  --lx-shadow-1: 0 1px 2px rgba(15, 21, 34, .04), 0 4px 14px rgba(15, 21, 34, .05);
  --lx-shadow-2: 0 2px 6px rgba(15, 21, 34, .05), 0 18px 40px -12px rgba(15, 21, 34, .18);
  --lx-shadow-o: 0 10px 30px -8px var(--lx-o-glow);
  --lx-ease: cubic-bezier(.16, 1, .3, 1);
  --lx-ease-2: cubic-bezier(.65, 0, .35, 1);
  --lx-grad: linear-gradient(135deg, #ff8b52 0%, #f46f2c 45%, #e3561a 100%);
}

/* ---------- 0. Genel ---------- */
html { scroll-behavior: smooth; scroll-padding-top: 90px; }
body {
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  text-rendering: optimizeLegibility;
  color: var(--lx-text);
}
::selection { background: var(--lx-o); color: #fff; }
:focus-visible { outline: 2px solid var(--lx-o) !important; outline-offset: 3px; border-radius: 6px; }
html { scrollbar-color: var(--lx-o) #eceef2; scrollbar-width: thin; }
::-webkit-scrollbar { width: 10px; height: 10px; }
::-webkit-scrollbar-track { background: #eceef2; }
::-webkit-scrollbar-thumb { background: linear-gradient(var(--lx-o-2), var(--lx-o-3)); border-radius: 10px; border: 2px solid #eceef2; }

body h1, body h2, body h3 { letter-spacing: -.022em; text-wrap: balance; }
body h4, body h5 { letter-spacing: -.01em; }
body p { text-wrap: pretty; }
body img { transition: transform .9s var(--lx-ease), filter .6s var(--lx-ease); }

body a { transition: color .25s var(--lx-ease), background-color .25s var(--lx-ease), border-color .25s var(--lx-ease), box-shadow .35s var(--lx-ease), transform .35s var(--lx-ease); }

/* Sayfa açılışı: yumuşak giriş */
@keyframes lx-page-in { from { opacity: 0; } to { opacity: 1; } }
.wrapper-page { animation: lx-page-in .6s var(--lx-ease) both; }

/* Üstte kaydırma ilerleme çubuğu */
.lx-progress {
  position: fixed; inset: 0 0 auto 0; height: 3px; z-index: 100000; pointer-events: none;
  background: linear-gradient(90deg, rgba(255,255,255,.75), #fff); transform-origin: 0 50%; transform: scaleX(var(--lx-p, 0));
  box-shadow: 0 0 10px rgba(255, 255, 255, .6);
}

/* ---------- 1. Header: TURUNCU KALIR (sitenin mevcut rengi) ----------
   Sadece menü hover çizgisi, açılır menü ve geçişler iyileştirildi. */

/* Menü linkleri: alttan büyüyen beyaz çizgi */
body .gva-main-menu > li > a { position: relative; }
body .gva-main-menu > li > a::after {
  content: ""; position: absolute; left: 50%; right: 50%; bottom: -8px; height: 2px; border-radius: 2px;
  background: #fff; transition: left .35s var(--lx-ease), right .35s var(--lx-ease);
}
body .gva-main-menu > li:hover > a::after,
body .gva-main-menu > li.current-menu-item > a::after,
body .gva-main-menu > li.current-menu-parent > a::after,
body .gva-main-menu > li.current_page_item > a::after { left: 14%; right: 14%; }

/* Açılır menü: yüzen kart */
body .gva-main-menu .submenu-inner,
body .gva-main-menu .sub-menu {
  border-radius: 16px !important; border: 1px solid var(--lx-line) !important;
  box-shadow: 0 24px 60px -20px rgba(11, 15, 22, .35), 0 2px 8px rgba(11, 15, 22, .06) !important;
  padding: 10px !important; overflow: hidden;
}
body .gva-main-menu li:hover > .submenu-inner,
body .gva-main-menu li:hover > .sub-menu { animation: lx-drop .35s var(--lx-ease) both; }
@keyframes lx-drop { from { opacity: 0; transform: translateY(10px) scale(.98); } to { opacity: 1; transform: none; } }
body .gva-main-menu .submenu-inner li a,
body .gva-main-menu .sub-menu li a { border-radius: 10px; padding-left: 14px !important; transition: background .25s, color .25s, padding .3s var(--lx-ease); }
body .gva-main-menu .submenu-inner li a:hover,
body .gva-main-menu .sub-menu li a:hover { background: var(--lx-o-soft); color: var(--lx-o) !important; padding-left: 20px !important; }

/* Header telefonları */
body .ledajans-header-phone-row { transition: transform .3s var(--lx-ease), opacity .3s; }
body .ledajans-header-phone-row:hover { transform: translateX(-3px); }

/* ---------- 2. Butonlar ---------- */
body .la1-btn-primary,
body .ledajans-projects-btn:not(.ledajans-projects-btn-outline),
body .lj-btn-primary,
body .ledajans-hizli-buton:first-child,
body .product-phone-button,
body .wpcf7-submit,
body button[type="submit"],
body .elementor-button.lx-primary {
  position: relative; overflow: hidden; isolation: isolate;
  background: var(--lx-grad) !important; border-color: transparent !important; color: #fff !important;
  border-radius: 999px !important;
  box-shadow: 0 6px 18px -6px var(--lx-o-glow), inset 0 1px 0 rgba(255, 255, 255, .25);
  transition: transform .35s var(--lx-ease), box-shadow .35s var(--lx-ease), filter .3s !important;
}
body .la1-btn-primary::before,
body .ledajans-projects-btn:not(.ledajans-projects-btn-outline)::before,
body .lj-btn-primary::before,
body .product-phone-button::before,
body .elementor-button::before {
  content: ""; position: absolute; inset: 0; z-index: -1;
  background: linear-gradient(110deg, transparent 30%, rgba(255, 255, 255, .45) 50%, transparent 70%);
  transform: translateX(-120%); transition: transform .8s var(--lx-ease);
}
body .la1-btn-primary:hover::before,
body .ledajans-projects-btn:not(.ledajans-projects-btn-outline):hover::before,
body .lj-btn-primary:hover::before,
body .product-phone-button:hover::before,
body .elementor-button:hover::before { transform: translateX(120%); }
body .la1-btn-primary:hover,
body .ledajans-projects-btn:not(.ledajans-projects-btn-outline):hover,
body .lj-btn-primary:hover,
body .product-phone-button:hover,
body .wpcf7-submit:hover,
body button[type="submit"]:hover,
body .elementor-button:hover {
  transform: translateY(-2px); box-shadow: 0 14px 30px -8px var(--lx-o-glow), inset 0 1px 0 rgba(255, 255, 255, .25);
  filter: saturate(1.08);
}
body .la1-btn-primary:active, body .wpcf7-submit:active, body .elementor-button:active { transform: translateY(0) scale(.98); }

/* Elementor butonları: rengi korunur, sadece parlama + yükselme */
body .elementor-button { position: relative; overflow: hidden; isolation: isolate; border-radius: 999px !important;
  transition: transform .35s var(--lx-ease), box-shadow .35s var(--lx-ease), background-color .3s, border-color .3s !important; }

/* İkincil (çerçeveli) butonlar */
body .ledajans-projects-btn-outline,
body .la1-btn-ghost,
body .la1-play {
  border-radius: 999px !important; -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px);
  background: rgba(255, 255, 255, .06) !important; border: 1px solid rgba(255, 255, 255, .35) !important;
  transition: background .3s, border-color .3s, transform .35s var(--lx-ease) !important;
}
body .ledajans-projects-btn-outline:hover,
body .la1-btn-ghost:hover,
body .la1-play:hover { background: rgba(255, 255, 255, .14) !important; border-color: #fff !important; transform: translateY(-2px); }
body .la1-play { width: 52px; padding: 0 !important; }

/* "Hemen her sektördeyiz" listesi */
body a.ledajans-about-link { transition: color .25s, transform .35s var(--lx-ease) !important; display: inline-block; }
body a.ledajans-about-link:hover { color: var(--lx-o) !important; transform: translateX(4px); }

/* Etiket / rozet pill'leri */
body .ledajans-home-marquee-eyebrow,
body .ledajans-indoor-tag,
body .ledajans-outdoor-tag,
body .ledajans-ofis-badge,
body .la-ir-hub-card-badge,
body .lj-badge,
body .ledajans-project-category {
  border-radius: 999px !important; letter-spacing: .08em;
}
body .ledajans-indoor-tag,
body .ledajans-outdoor-tag { transition: transform .3s var(--lx-ease), background .3s, color .3s; }
body .ledajans-indoor-tag:hover,
body .ledajans-outdoor-tag:hover { transform: translateY(-2px); background: var(--lx-o) !important; color: #fff !important; }
body .ledajans-indoor-tag:hover *, body .ledajans-outdoor-tag:hover * { color: #fff !important; }

/* ---------- 3. Anasayfa hero ---------- */
body .la1.ledajans-hero { overflow: hidden; }
@keyframes lx-kenburns { from { transform: scale(1.08); } to { transform: scale(1); } }
body .la1-poster, body .la1-mobile img { animation: lx-kenburns 9s var(--lx-ease) both; transform-origin: 60% 45%; }
body .la1-shade { background: radial-gradient(120% 80% at 50% 45%, rgba(11, 15, 22, .25), rgba(11, 15, 22, .78)) , linear-gradient(180deg, rgba(11,15,22,.15), rgba(11,15,22,.55)) !important; }
body .la1.ledajans-hero::after {
  content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 120px; z-index: 1; pointer-events: none;
  background: linear-gradient(180deg, transparent, rgba(11, 15, 22, .35));
}
@keyframes lx-rise { from { opacity: 0; transform: translateY(26px); filter: blur(6px); } to { opacity: 1; transform: none; filter: none; } }
body .la1-copy > * { animation: lx-rise 1s var(--lx-ease) both; }
body .la1-copy > *:nth-child(1) { animation-delay: .15s; }
body .la1-copy > *:nth-child(2) { animation-delay: .3s; }
body .la1-copy > *:nth-child(3) { animation-delay: .45s; }
body .la1-copy > *:nth-child(4) { animation-delay: .6s; }
body .la1-copy > *:nth-child(5) { animation-delay: .75s; }
body .la1 h1 { text-shadow: 0 6px 40px rgba(0, 0, 0, .45); }
body .la1-copy::before { background: var(--lx-grad) !important; width: 56px !important; height: 3px !important; border-radius: 3px; }

/* ---------- 4. İç sayfa başlık alanı ---------- */
body .ledajans-blog-hero,
body .ledajans-iletisim-hero,
body .custom-breadcrumb { position: relative; overflow: hidden; isolation: isolate; }
body .ledajans-blog-hero-overlay,
body .ledajans-iletisim-hero-overlay {
  background: linear-gradient(100deg, rgba(11, 15, 22, .92) 0%, rgba(11, 15, 22, .72) 45%, rgba(11, 15, 22, .35) 100%) !important;
}
body .ledajans-blog-hero::after,
body .ledajans-iletisim-hero::after,
body .custom-breadcrumb::after {
  content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 3px; z-index: 3;
  background: linear-gradient(90deg, var(--lx-o), var(--lx-o-2) 40%, transparent);
}
body .ledajans-blog-hero::before,
body .ledajans-iletisim-hero::before {
  content: ""; position: absolute; z-index: 1; width: 520px; height: 520px; right: -140px; top: -240px; border-radius: 50%;
  background: radial-gradient(circle, rgba(244, 111, 44, .35), transparent 65%); pointer-events: none;
  animation: lx-float 12s ease-in-out infinite alternate;
}
@keyframes lx-float { from { transform: translate(0, 0); } to { transform: translate(-60px, 40px); } }
body .ledajans-blog-hero-inner,
body .ledajans-iletisim-hero-icerik { position: relative; z-index: 2; }
body .ledajans-blog-hero-content > *,
body .ledajans-iletisim-hero-icerik > *,
body .breadcrumb-container-inner > * { animation: lx-rise .9s var(--lx-ease) both; }
body .ledajans-blog-hero-content > *:nth-child(2),
body .ledajans-iletisim-hero-icerik > *:nth-child(2) { animation-delay: .15s; }
body .ledajans-blog-hero-title,
body .ledajans-iletisim-hero-baslik { letter-spacing: -.03em !important; }
body .ledajans-blog-hero-subtitle a { text-decoration-color: rgba(255,255,255,.35) !important; text-underline-offset: 4px; }
body .ledajans-blog-hero-subtitle a:hover { color: var(--lx-o-2) !important; text-decoration-color: var(--lx-o) !important; }
body .custom-breadcrumb .breadcrumb {
  display: inline-flex; gap: 6px; padding: 8px 18px !important; border-radius: 999px;
  background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .16);
  -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px);
}

/* ---------- 5. Kartlar: tek tip, yumuşak gölge, hover'da yükselme ---------- */
body .ledajans-home-cert-card,
body .ledajans-brand-card,
body .ledajans-project-card,
body .ledajans-blog-card,
body .products-card-inner,
body .ledajans-indoor-feature,
body .ledajans-outdoor-feature,
body .la-ir-hub-card,
body .la-or-hub-card,
body .lj-card,
body .ledajans-ofis-kart,
body .ledajans-projects-sector,
body .ledajans-review-card,
body .control-cards-section {
  border-radius: var(--lx-r) !important;
  border: 1px solid var(--lx-line) !important;
  box-shadow: var(--lx-shadow-1) !important;
  transition: transform .5s var(--lx-ease), box-shadow .5s var(--lx-ease), border-color .4s var(--lx-ease) !important;
  will-change: transform;
}
body .ledajans-home-cert-card:hover,
body .ledajans-brand-card:hover,
body .ledajans-project-card:hover,
body .ledajans-blog-card:hover,
body .products-card-inner:hover,
body .ledajans-indoor-feature:hover,
body .ledajans-outdoor-feature:hover,
body .la-ir-hub-card:hover,
body .la-or-hub-card:hover,
body .lj-card:hover,
body .ledajans-ofis-kart:hover,
body .ledajans-projects-sector:hover,
body .product-feature-item:hover,
body .product-service-item:hover,
body .ledajans-review-card:hover {
  transform: translateY(-6px);
  box-shadow: var(--lx-shadow-2), 0 0 0 1px rgba(244, 111, 44, .22) !important;
  border-color: rgba(244, 111, 44, .35) !important;
}
body .control-cards-section:hover { border-color: rgba(244, 111, 44, .28) !important; box-shadow: var(--lx-shadow-2) !important; }

/* Ürün özellik satırları (küçük, satır tipi) */
body .product-feature-item,
body .product-service-item {
  border-radius: 12px !important; border: 1px solid var(--lx-line) !important; box-shadow: none !important;
  transition: border-color .3s, background-color .3s, transform .4s var(--lx-ease) !important;
}
body .product-feature-item:hover,
body .product-service-item:hover { border-color: rgba(244, 111, 44, .4) !important; background-color: #fff8f4 !important; transform: translateX(4px); }

/* Kart üst çizgisi (sertifika & marka kartlarında turuncu çizgiyi gradient yap) */
body .ledajans-home-cert-card,
body .ledajans-brand-card { overflow: hidden; position: relative; }
body .ledajans-home-cert-card::before,
body .ledajans-brand-card::before {
  content: ""; position: absolute; left: 0; right: 0; top: 0; height: 3px; background: var(--lx-grad);
  transform: scaleX(.25); transform-origin: 0 50%; transition: transform .6s var(--lx-ease); z-index: 2;
}
body .ledajans-home-cert-card:hover::before,
body .ledajans-brand-card:hover::before { transform: scaleX(1); }
body .ledajans-brand-card img { filter: grayscale(.35) contrast(1.02); opacity: .9; }
body .ledajans-brand-card:hover img { filter: none; opacity: 1; transform: scale(1.06); }

/* Görselli kartlarda zoom */
body .ledajans-project-image-wrap,
body .ledajans-blog-card-image,
body .products-card-inner .image,
body .products-card-inner figure,

body .ledajans-project-card:hover img,
body .ledajans-blog-card:hover img,
body .products-card-inner:hover img,
body .gallery-two__single:hover img,
body .ledajans-footer-gallery a:hover img { transform: scale(1.07); }
body .ledajans-project-image-wrap::after,
body .ledajans-blog-card-image::after {
  content: ""; position: absolute; inset: 0; pointer-events: none;
  background: linear-gradient(180deg, transparent 55%, rgba(11, 15, 22, .35)); opacity: 0; transition: opacity .5s var(--lx-ease);
}
body .ledajans-project-image-wrap,
body .ledajans-blog-card-image { position: relative; }
body .ledajans-project-card:hover .ledajans-project-image-wrap::after,
body .ledajans-blog-card:hover .ledajans-blog-card-image::after { opacity: 1; }

/* "Detay / Devamını Oku" linkleri: ok kayması */
body .ledajans-project-link,
body .ledajans-blog-card-link,
body .la-ir-hub-card-cta,
body .la-or-hub-card-cta { display: inline-flex; align-items: center; gap: 6px; font-weight: 700; }
body .ledajans-blog-card-link .arrow,
body .ledajans-blog-card-link i,
body .ledajans-project-link i { transition: transform .35s var(--lx-ease); }
body .ledajans-blog-card:hover .ledajans-blog-card-link .arrow,
body .ledajans-blog-card:hover .ledajans-blog-card-link i,
body .ledajans-project-card:hover .ledajans-project-link i { transform: translateX(5px); }
body .ledajans-project-title, body .ledajans-blog-card-title { transition: color .3s; }
body .ledajans-project-card:hover .ledajans-project-title,
body .ledajans-blog-card:hover .ledajans-blog-card-title { color: var(--lx-o) !important; }

/* İkon kutuları */
body .ledajans-indoor-feature-icon,
body .ledajans-outdoor-feature-icon,
body .product-feature-icon,
body .product-service-icon,
body .ledajans-projects-sector-icon,
body .product-contact-info-icon,
body .ledajans-footer-contact-icon {
  border-radius: 14px !important; background: var(--lx-grad) !important; color: #fff !important;
  box-shadow: 0 8px 18px -8px var(--lx-o-glow);
  transition: transform .5s var(--lx-ease);
}
body .ledajans-footer-contact-icon { background: rgba(244, 111, 44, .14) !important; color: var(--lx-o) !important; box-shadow: none; }
body .ledajans-indoor-feature:hover .ledajans-indoor-feature-icon,
body .ledajans-outdoor-feature:hover .ledajans-outdoor-feature-icon,
body .product-feature-item:hover .product-feature-icon,
body .product-service-item:hover .product-service-icon,
body .ledajans-projects-sector:hover .ledajans-projects-sector-icon { transform: rotate(-8deg) scale(1.08); }
body .ledajans-indoor-feature-icon *, body .ledajans-outdoor-feature-icon *,
body .product-feature-icon *, body .product-service-icon * { color: #fff !important; fill: currentColor; }

/* Proje filtre butonları */
body .ledajans-projects-filter-btn {
  border-radius: 999px !important; border: 1px solid var(--lx-line-2) !important; background: #fff !important;
  font-weight: 600; transition: all .35s var(--lx-ease) !important;
}
body .ledajans-projects-filter-btn:hover { border-color: var(--lx-o) !important; color: var(--lx-o) !important; transform: translateY(-1px); }
body .ledajans-projects-filter-btn.active,
body .ledajans-projects-filter-btn.is-active { background: var(--lx-grad) !important; color: #fff !important; border-color: transparent !important; box-shadow: var(--lx-shadow-o); }

/* Slider okları: turuncu yuvarlak, hover'da büyür */
body .swiper-button-prev, body .swiper-button-next,
body [class*="-arrow-prev"], body [class*="-arrow-next"],
body .ledajans-reviews-prev, body .ledajans-reviews-next, body .ledajans-blog-prev, body .ledajans-blog-next,
body .product-slider-nav button {
  border-radius: 50% !important; box-shadow: 0 10px 24px -10px var(--lx-o-glow) !important;
  transition: transform .35s var(--lx-ease), box-shadow .35s, filter .3s !important;
}
body .swiper-button-prev:hover, body .swiper-button-next:hover,
body [class*="-arrow-prev"]:hover, body [class*="-arrow-next"]:hover,
body .ledajans-reviews-prev:hover, body .ledajans-reviews-next:hover, body .ledajans-blog-prev:hover, body .ledajans-blog-next:hover,
body .product-slider-nav button:hover { transform: scale(1.1); filter: brightness(1.06); }
body .swiper-pagination-bullet { transition: width .4s var(--lx-ease), background .3s; border-radius: 999px !important; }
body .swiper-pagination-bullet-active { width: 26px !important; background: var(--lx-o) !important; }

/* ---------- 6. Bölüm başlıkları ---------- */
/* Kayan sertifika / marka bantlarında kenarları yumuşak soldur */
body :has(> .ledajans-home-certs__track),
body :has(> .ledajans-brands-track) {
  -webkit-mask-image: linear-gradient(90deg, transparent, #000 7%, #000 93%, transparent);
  mask-image: linear-gradient(90deg, transparent, #000 7%, #000 93%, transparent);
}
body .ledajans-home-certs__track:hover,
body .ledajans-brands-track:hover { animation-play-state: paused !important; }

/* Koyu "Benzer bir proje" bandı: yavaşça gezinen turuncu ışık */
body .ledajans-projects-cta { position: relative; overflow: hidden; isolation: isolate; }
body .ledajans-projects-cta::before {
  content: ""; position: absolute; z-index: 0; width: 60vw; height: 60vw; max-width: 900px; max-height: 900px;
  left: -10%; top: -60%; border-radius: 50%; pointer-events: none;
  background: radial-gradient(closest-side, rgba(244, 111, 44, .28), transparent);
  animation: lx-drift 16s ease-in-out infinite alternate;
}
body .ledajans-projects-cta::after {
  content: ""; position: absolute; inset: 0; z-index: 0; pointer-events: none; opacity: .35;
  background-image: radial-gradient(rgba(255, 255, 255, .12) 1px, transparent 1px); background-size: 22px 22px;
  -webkit-mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%); mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
}
body .ledajans-projects-cta-inner { position: relative; z-index: 1; }
@keyframes lx-drift { from { transform: translate(0, 0); } to { transform: translate(70%, 35%); } }
body .ledajans-projects-title,
body .ledajans-blog-header h2,
body .ledajans-reviews-header h2,
body .ledajans-home-marquee-title,
body .gsc-heading .title { letter-spacing: -.03em !important; }
body .ledajans-home-marquee-eyebrow {
  background: var(--lx-o-soft) !important; border: 1px solid rgba(244, 111, 44, .25) !important; color: var(--lx-o) !important;
}

/* ---------- 7. Ürün sayfaları ---------- */
body .product-sidebar-link {
  border-radius: 12px !important; position: relative; transition: background .3s, color .3s, padding .4s var(--lx-ease), box-shadow .35s !important;
}
body .product-sidebar-link:hover { background: var(--lx-o-soft) !important; color: var(--lx-o) !important; padding-left: 22px !important; }
body .product-sidebar-link.active {
  background: var(--lx-grad) !important; color: #fff !important; box-shadow: var(--lx-shadow-o) !important;
}
body .product-slide img, body .product-slide { border-radius: var(--lx-r); }
body .control-cards-content-section-title { position: relative; padding-left: 14px !important; border-left: 0 !important; }
body .control-cards-content-section-title::before {
  content: ""; position: absolute; left: 0; top: .15em; bottom: .15em; width: 4px; border-radius: 4px; background: var(--lx-grad);
}
body .control-cards-highlight {
  border-radius: 14px !important; border-left: 0 !important; position: relative; overflow: hidden;
  background: linear-gradient(90deg, rgba(244, 111, 44, .10), rgba(244, 111, 44, .03)) !important;
}
body .control-cards-highlight::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: var(--lx-grad); }
body .control-cards-list-item::marker { color: var(--lx-o); }

/* Rental sekmeleri / tablolar */
body .lj-tab-btn { border-radius: 999px !important; transition: all .35s var(--lx-ease) !important; }
body .lj-tab-btn.active, body .lj-tab-btn[aria-selected="true"] { background: var(--lx-grad) !important; color: #fff !important; border-color: transparent !important; box-shadow: var(--lx-shadow-o); }
body .lj-table-wrap, body .lj-table-scroll { border-radius: 16px !important; }
body .lj-table tbody tr { transition: background .25s; }
body .lj-table tbody tr:hover { background: var(--lx-o-soft) !important; }
body .lj-alert { border-radius: 14px !important; }

/* SSS */
body .la-faq-item, body details {
  border-radius: 16px !important; border: 1px solid var(--lx-line) !important; transition: border-color .3s, box-shadow .4s var(--lx-ease) !important; overflow: hidden;
}
body .la-faq-item:hover, body details:hover { border-color: rgba(244, 111, 44, .35) !important; box-shadow: var(--lx-shadow-1); }
body details[open], body .la-faq-item.active, body .la-faq-item.open { border-color: rgba(244, 111, 44, .45) !important; box-shadow: var(--lx-shadow-2) !important; }
body details > summary { cursor: pointer; transition: color .25s; }
body details > summary:hover { color: var(--lx-o); }
body details[open] > *:not(summary) { animation: lx-rise .5s var(--lx-ease) both; }
body .la-faq-icon { transition: transform .4s var(--lx-ease); }

/* ---------- 8. Blog yazısı ---------- */
body.single-post .post-thumbnail img, body.single-post .wp-post-image { border-radius: var(--lx-r); }
body.single-post .post-content h2, body.single-post .post-content h3 { scroll-margin-top: 100px; }
body.single-post .post-block-small { border-radius: 14px; padding: 8px; margin-left: -8px; transition: background .3s; }
body.single-post .post-block-small:hover { background: rgba(244, 111, 44, .06); }
body.single-post .post-block-small img { border-radius: 10px; }
body.single-post .wp-sidebar .widget, body.single-post .sidebar .widget { border-radius: var(--lx-r) !important; }

/* ---------- 9. Formlar ---------- */
body input[type="text"], body input[type="email"], body input[type="tel"], body input[type="search"],
body select, body textarea, body .form-control {
  border-radius: 14px !important; border: 1px solid var(--lx-line-2) !important; background-color: #fbfbfc !important;
  transition: border-color .25s, box-shadow .3s var(--lx-ease), background-color .25s !important;
}
body input:hover, body select:hover, body textarea:hover { border-color: rgba(244, 111, 44, .45) !important; }
body input:focus, body select:focus, body textarea:focus, body .form-control:focus {
  border-color: var(--lx-o) !important; background-color: #fff !important; outline: none !important;
  box-shadow: 0 0 0 4px rgba(244, 111, 44, .15) !important;
}
body .ledajans-hizli-buton { border-radius: 999px !important; transition: transform .35s var(--lx-ease), box-shadow .35s !important; }
body .ledajans-hizli-buton:hover { transform: translateY(-2px); box-shadow: 0 12px 26px -10px rgba(0, 0, 0, .5); }
body .ledajans-iletisim iframe, body iframe[src*="google.com/maps"] { border-radius: var(--lx-r) !important; filter: saturate(.85) contrast(1.02); }

/* ---------- 10. Footer ---------- */
body footer.ledajans-footer { position: relative; overflow: hidden; background: var(--lx-ink) !important; }
body footer.ledajans-footer::before {
  content: ""; position: absolute; left: 50%; top: 0; width: 70%; height: 1px; transform: translateX(-50%);
  background: linear-gradient(90deg, transparent, var(--lx-o), transparent);
}
body footer.ledajans-footer::after {
  content: ""; position: absolute; left: 50%; top: -260px; width: 900px; height: 420px; transform: translateX(-50%);
  background: radial-gradient(closest-side, rgba(244, 111, 44, .14), transparent); pointer-events: none;
}
body .ledajans-footer-inner { position: relative; z-index: 1; }
body .ledajans-footer-title { position: relative; padding-bottom: 12px; }
body .ledajans-footer-title::after { content: ""; position: absolute; left: 0; bottom: 0; width: 28px; height: 2px; border-radius: 2px; background: var(--lx-grad); }
body .ledajans-footer-link { display: inline-block; transition: color .25s, transform .35s var(--lx-ease) !important; }
body .ledajans-footer-link:hover { transform: translateX(5px); color: var(--lx-o-2) !important; }
body .ledajans-footer-gallery img { transition: transform .6s var(--lx-ease), box-shadow .4s, filter .4s; }
body .ledajans-footer-gallery a:hover img { box-shadow: 0 0 0 2px var(--lx-o), 0 10px 24px -8px var(--lx-o-glow); filter: saturate(1.15); }
body .ledajans-footer-socials a { transition: transform .35s var(--lx-ease), color .25s !important; }
body .ledajans-footer-socials a:hover { transform: translateY(-3px); color: var(--lx-o) !important; }

/* Sabit WhatsApp / FAB */
body .la-fab-menu a, body .chaty-widget .chaty-channel, body [class*="whatsapp"] .chaty-i-trigger {
  transition: transform .35s var(--lx-ease), box-shadow .35s !important;
}

/* ---------- 10c. Bölüm başlıkları altına turuncu çizgi ---------- */
body .ledajans-home-marquee-title::after,
body .ledajans-projects-title::after,
body .ledajans-reviews-title::after,
body .ledajans-blog-title::after {
  content: ""; display: block; width: 44px; height: 3px; border-radius: 3px; margin: 14px auto 0;
  background: var(--lx-grad); transition: width .8s var(--lx-ease);
}
body .lx-in .ledajans-projects-title::after, body .ledajans-projects-header.lx-in .ledajans-projects-title::after { width: 72px; }
body .ledajans-about-title, body .ledajans-indoor-title, body .ledajans-outdoor-title { letter-spacing: -.035em !important; }

/* Açık zeminli bölümlere ince nokta deseni + turuncu hale */
body .ledajans-about, body .ledajans-projects, body .ledajans-reviews { position: relative; isolation: isolate; }
body .ledajans-about::before, body .ledajans-reviews::before {
  content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none;
  background-image: radial-gradient(rgba(15, 21, 34, .07) 1px, transparent 1px); background-size: 24px 24px;
  -webkit-mask-image: linear-gradient(180deg, transparent, #000 25%, #000 75%, transparent); mask-image: linear-gradient(180deg, transparent, #000 25%, #000 75%, transparent);
}
body .ledajans-about::after {
  content: ""; position: absolute; z-index: -1; width: 640px; height: 640px; left: -220px; top: 10%; border-radius: 50%; pointer-events: none;
  background: radial-gradient(closest-side, rgba(244, 111, 44, .10), transparent);
}
body .ledajans-about-badge { box-shadow: var(--lx-shadow-2) !important; animation: lx-bob 5s ease-in-out infinite; }
@keyframes lx-bob { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
body .ledajans-about-image, body .ledajans-indoor-image img, body .ledajans-outdoor-image img { transition: transform 1.2s var(--lx-ease); }
body .ledajans-indoor-image-wrapper:hover img, body .ledajans-outdoor-image-wrapper:hover img { transform: scale(1.03); }
body .ledajans-outdoor-image-wrapper, body .ledajans-outdoor-image { border-radius: 24px; }

/* Yorum kartları */
body .ledajans-review-card { background: #fff !important; }
body .ledajans-review-quote { color: var(--lx-o) !important; opacity: .55; }
body .ledajans-review-avatar { background: var(--lx-grad) !important; box-shadow: 0 6px 14px -6px var(--lx-o-glow); }

/* ---------- 10d. Blog makale tipografisi ---------- */
body .ledajans-seo-article { border-radius: 24px !important; border: 1px solid var(--lx-line) !important; box-shadow: var(--lx-shadow-1); background: #fff !important; }
body .ledajans-seo-article p, body .ledajans-seo-article li { line-height: 1.8 !important; }
body .ledajans-seo-article h2 { position: relative; padding-bottom: 12px; }
body .ledajans-seo-article h2:not(:first-child) { padding-left: 16px; padding-bottom: 0; }
body .ledajans-seo-article h2:not(:first-child)::before {
  content: ""; position: absolute; left: 0; top: .2em; bottom: .2em; width: 4px; border-radius: 4px; background: var(--lx-grad);
}
body .ledajans-seo-article ul:first-of-type { background: var(--lx-bg-2); border: 1px solid var(--lx-line); border-radius: 16px; padding: 14px 18px 14px 36px !important; }
body .ledajans-seo-article ul li::marker { color: var(--lx-o); }
body .ledajans-seo-article a:not(.ledajans-seo-cta) { text-decoration: underline; text-decoration-color: rgba(244, 111, 44, .3); text-underline-offset: 3px; text-decoration-thickness: 2px; }
body .ledajans-seo-article a:not(.ledajans-seo-cta):hover { text-decoration-color: var(--lx-o); }
body .ledajans-seo-article table { border-radius: 14px; overflow: hidden; border: 1px solid var(--lx-line); border-collapse: separate !important; border-spacing: 0; }
body .ledajans-seo-article thead tr { background: var(--lx-ink) !important; }
body .ledajans-seo-article thead th { color: #fff !important; border-color: transparent !important; }
body .ledajans-seo-article tbody tr:nth-child(even) { background: #fafbfc; }
body .ledajans-seo-article tbody tr:hover { background: var(--lx-o-soft); }
body .ledajans-seo-article a.ledajans-seo-cta { border-radius: 999px !important; background: var(--lx-grad) !important; transition: transform .35s var(--lx-ease), box-shadow .35s !important; }
body .ledajans-seo-article a.ledajans-seo-cta:hover { transform: translateY(-2px); box-shadow: 0 14px 30px -8px var(--lx-o-glow) !important; }
body.single-post .post-block-small a, body.single-post .sidebar a { text-decoration: none !important; }
body.single-post .entry-title { letter-spacing: -.03em; }

/* ---------- 11. Kaydırınca beliren içerik (JS ekler) ---------- */
.lx-js .lx-reveal {
  opacity: 0; transform: translateY(28px);
  transition: opacity .9s var(--lx-ease), transform .9s var(--lx-ease);
  transition-delay: var(--lx-d, 0s);
}
.lx-js .lx-reveal.lx-in { opacity: 1; transform: none; }
.lx-js .lx-reveal-l { transform: translateX(-36px); }
.lx-js .lx-reveal-r { transform: translateX(36px); }
.lx-js .lx-reveal-zoom { transform: scale(.94); }

/* İmleç takipli parlama (kartlarda) */
.lx-glow { position: relative; }
.lx-glow::after {
  content: ""; position: absolute; inset: 0; border-radius: inherit; pointer-events: none; opacity: 0;
  background: radial-gradient(380px circle at var(--mx, 50%) var(--my, 50%), rgba(244, 111, 44, .10), transparent 45%);
  transition: opacity .4s;
}
.lx-glow:hover::after { opacity: 1; }

/* ---------- 13. Mobil ---------- */
@media (max-width: 1024px) {
  body .gva-offcanvas-content, body .canvas-mobile .gva-offcanvas-content { border-radius: 0 22px 22px 0; }
  body .gva-mobile-menu a { border-radius: 10px; }
}
@media (max-width: 767px) {
  :root { --lx-r: 16px; }
  body .ledajans-project-card:hover, body .ledajans-blog-card:hover, body .products-card-inner:hover { transform: none; }
}

/* ---------- 14. Hareket hassasiyeti ---------- */
@media (prefers-reduced-motion: reduce) {
  html { scroll-behavior: auto; }
  *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
  .lx-js .lx-reveal { opacity: 1 !important; transform: none !important; }
}

/* =====================================================================
   v2 — CESUR KATMAN: LED piksel motifi, bölüm bölüm yeniden tasarım
   ===================================================================== */
:root {
  --lx-led: radial-gradient(circle at 50% 50%, rgba(244, 111, 44, .55) 0 1.1px, transparent 1.6px);
  --lx-led-w: radial-gradient(circle at 50% 50%, rgba(255, 255, 255, .16) 0 1px, transparent 1.5px);
}

/* ---- Başlık tipografisi: daha iri, daha sıkı ---- */
body .ledajans-home-marquee-title,
body .ledajans-projects-title,
body .ledajans-reviews-title,
body .ledajans-blog-title,
body .ledajans-projects-faq > h2,
body .ledajans-projects-cta h2 { font-weight: 800 !important; letter-spacing: -.04em !important; }
body .ledajans-projects-title, body .ledajans-reviews-title, body .ledajans-blog-title { font-size: clamp(2.1rem, 4.2vw, 3.4rem) !important; line-height: 1.05 !important; }
body .ledajans-home-marquee-title { font-size: clamp(1.8rem, 3vw, 2.5rem) !important; }

/* ================= HERO ================= */
body .la1.ledajans-hero { isolation: isolate; }
/* LED panel dokusu */
body .la1-shade::after {
  content: ""; position: absolute; inset: 0; pointer-events: none;
  background-image: var(--lx-led-w); background-size: 7px 7px;
  -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 50%, transparent 30%, #000 85%);
  mask-image: radial-gradient(ellipse 70% 60% at 50% 50%, transparent 30%, #000 85%);
  opacity: .55;
}
/* Yavaşça aşağı kayan tarama ışığı */
body .la1-shade::before {
  content: ""; position: absolute; left: 0; right: 0; height: 38%; top: -40%; pointer-events: none;
  background: linear-gradient(180deg, transparent, rgba(244, 111, 44, .09) 50%, transparent);
  animation: lx-scan 7s linear infinite;
}
@keyframes lx-scan { to { top: 110%; } }
body .la1-stage::before {
  content: ""; position: absolute; z-index: -1; left: 50%; top: 50%; width: min(900px, 90vw); height: 420px;
  transform: translate(-50%, -50%); border-radius: 50%; pointer-events: none;
  background: radial-gradient(closest-side, rgba(244, 111, 44, .22), transparent);
  filter: blur(10px); animation: lx-breathe 6s ease-in-out infinite;
}
body .la1-stage { position: relative; z-index: 2; }
@keyframes lx-breathe { 0%, 100% { opacity: .6; transform: translate(-50%, -50%) scale(1); } 50% { opacity: 1; transform: translate(-50%, -50%) scale(1.08); } }
body .la1 h1 { font-size: clamp(2.6rem, 5.6vw, 5.2rem) !important; font-weight: 800 !important; letter-spacing: -.045em !important; line-height: 1.02 !important; }
body .la1-lead { font-size: clamp(1rem, 1.35vw, 1.2rem) !important; color: rgba(255, 255, 255, .82) !important; }
body .la1-btn { min-height: 56px; padding-left: 30px !important; padding-right: 30px !important; letter-spacing: .06em; }
body .la1-play { width: 56px !important; height: 56px; }
body .la1-play::after {
  content: ""; position: absolute; inset: -6px; border-radius: 50%; border: 2px solid rgba(255, 255, 255, .45);
  animation: lx-ping 2.2s var(--lx-ease) infinite; pointer-events: none;
}
body .la1-play { position: relative; }
@keyframes lx-ping { from { transform: scale(.85); opacity: 1; } to { transform: scale(1.45); opacity: 0; } }
body .la1-proof {
  display: inline-flex !important; align-items: center; gap: 10px; padding: 10px 20px !important; border-radius: 999px;
  background: rgba(255, 255, 255, .07); border: 1px solid rgba(255, 255, 255, .16) !important;
  -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); color: rgba(255, 255, 255, .9) !important;
}
body .la1-proof::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: #2bd576; box-shadow: 0 0 0 4px rgba(43, 213, 118, .2); animation: lx-blink 2s ease-in-out infinite; }
@keyframes lx-blink { 50% { box-shadow: 0 0 0 7px rgba(43, 213, 118, 0); } }
/* Aşağı kaydır göstergesi */
body .la1.ledajans-hero::before {
  content: ""; position: absolute; z-index: 3; left: 50%; bottom: 26px; width: 26px; height: 42px; margin-left: -13px;
  border: 2px solid rgba(255, 255, 255, .5); border-radius: 14px; pointer-events: none;
  background: radial-gradient(circle, #fff 0 2.5px, transparent 3px) 50% 8px / 6px 6px no-repeat;
  animation: lx-mouse 1.8s var(--lx-ease) infinite;
}
@keyframes lx-mouse { 0% { background-position: 50% 8px; } 70%, 100% { background-position: 50% 24px; } }
@media (max-width: 900px) { body .la1.ledajans-hero::before { display: none; } }

/* ================= SERTİFİKALAR: koyu LED bant ================= */
body .ledajans-home-certs {
  position: relative; isolation: isolate; overflow: hidden;
  background: var(--lx-ink) !important; padding-top: 72px !important; padding-bottom: 72px !important;
}
body .ledajans-home-certs::before {
  content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none;
  background-image: var(--lx-led); background-size: 9px 9px; opacity: .35;
  -webkit-mask-image: linear-gradient(90deg, #000, transparent 30%, transparent 70%, #000); mask-image: linear-gradient(90deg, #000, transparent 30%, transparent 70%, #000);
}
body .ledajans-home-certs::after {
  content: ""; position: absolute; z-index: -1; left: 50%; top: -200px; width: 900px; height: 400px; transform: translateX(-50%);
  background: radial-gradient(closest-side, rgba(244, 111, 44, .25), transparent); pointer-events: none;
}
body .ledajans-home-certs .ledajans-home-marquee-title { color: #fff !important; }
body .ledajans-home-certs .ledajans-home-marquee-sub { color: rgba(255, 255, 255, .6) !important; }
body .ledajans-home-certs .ledajans-home-marquee-eyebrow { background: rgba(244, 111, 44, .14) !important; border-color: rgba(244, 111, 44, .4) !important; color: var(--lx-o-2) !important; }
body .ledajans-home-cert-card { background: #fff !important; border-color: rgba(255, 255, 255, .1) !important; box-shadow: 0 18px 40px -18px rgba(0, 0, 0, .7) !important; }
body .ledajans-home-cert-card:hover { box-shadow: 0 24px 50px -16px rgba(0, 0, 0, .8), 0 0 0 2px var(--lx-o) !important; }

/* ================= MARKALAR ================= */
body .ledajans-brands, body section:has(> .ledajans-brands-slider) { background: linear-gradient(180deg, #fff, var(--lx-bg-2)) !important; }
body .ledajans-brand-card { background: #fff !important; }

/* ================= HAKKIMIZDA ================= */
body .ledajans-about-image-container { position: relative; }
body .ledajans-about-image-container::before {
  content: ""; position: absolute; z-index: 0; inset: -18px; border-radius: 50%;
  border: 2px dashed rgba(244, 111, 44, .45); animation: lx-spin 40s linear infinite; pointer-events: none;
}
body .ledajans-about-image-container::after {
  content: ""; position: absolute; z-index: -1; width: 200px; height: 200px; right: -30px; bottom: -30px;
  background-image: var(--lx-led); background-size: 12px 12px; opacity: .9; pointer-events: none;
}
@keyframes lx-spin { to { transform: rotate(360deg); } }
body .ledajans-about-image { position: relative; z-index: 1; }
body .ledajans-about-badge {
  background: rgba(255, 255, 255, .85) !important; -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px);
  border: 1px solid rgba(244, 111, 44, .35) !important; border-radius: 20px !important; z-index: 2;
}
body .ledajans-about-badge-number {
  background: var(--lx-grad); -webkit-background-clip: text; background-clip: text; color: transparent !important; font-weight: 800 !important;
}
body .ledajans-about-title { font-weight: 800 !important; }
body .ledajans-about-title .highlight {
  background: var(--lx-grad); -webkit-background-clip: text; background-clip: text; color: transparent !important;
}
body .ledajans-about-links { gap: 10px !important; }
body a.ledajans-about-link {
  display: flex !important; align-items: center; gap: 10px; padding: 12px 16px !important; border-radius: 14px !important;
  background: #fff; border: 1px solid var(--lx-line); box-shadow: var(--lx-shadow-1); font-weight: 600; color: var(--lx-head) !important;
  transition: transform .4s var(--lx-ease), border-color .3s, box-shadow .4s, color .3s !important;
}
body a.ledajans-about-link::after { content: "→"; margin-left: auto; color: var(--lx-o); opacity: 0; transform: translateX(-6px); transition: all .35s var(--lx-ease); }
body a.ledajans-about-link:hover { transform: translateY(-2px) !important; border-color: rgba(244, 111, 44, .45); box-shadow: var(--lx-shadow-2); color: var(--lx-o) !important; }
body a.ledajans-about-link:hover::after { opacity: 1; transform: none; }
body a.ledajans-about-link .dot, body a.ledajans-about-link > span:first-child { flex: none; }

/* ================= İÇ / DIŞ MEKAN ================= */
body .ledajans-indoor-title, body .ledajans-outdoor-title {
  font-weight: 800 !important; font-size: clamp(2.4rem, 4.6vw, 4rem) !important; line-height: 1 !important;
  color: var(--lx-head) !important; position: relative; padding-bottom: 18px;
}
body .ledajans-indoor-title::after, body .ledajans-outdoor-title::after {
  content: ""; position: absolute; left: 0; bottom: 0; width: 72px; height: 5px; border-radius: 5px; background: var(--lx-grad);
}
body .ledajans-indoor-image-wrapper, body .ledajans-outdoor-image-wrapper { position: relative; isolation: isolate; }
/* İç mekan: şeffaf ürün görseli → arkada turuncu ışık halesi + LED noktaları */
body .ledajans-indoor-image-wrapper::before {
  content: ""; position: absolute; z-index: -1; inset: 5%; border-radius: 50%; pointer-events: none;
  background: radial-gradient(closest-side, rgba(244, 111, 44, .30), rgba(244, 111, 44, .08) 60%, transparent);
}
body .ledajans-indoor-image-wrapper::after {
  content: ""; position: absolute; z-index: -2; width: 42%; height: 42%; left: 0; top: 2%; pointer-events: none;
  background-image: var(--lx-led); background-size: 12px 12px;
  -webkit-mask-image: radial-gradient(closest-side, #000, transparent); mask-image: radial-gradient(closest-side, #000, transparent);
}
/* Dış mekan: fotoğrafın arkasında kaydırılmış turuncu çerçeve */
body .ledajans-outdoor-image-wrapper::before {
  content: ""; position: absolute; z-index: -1; inset: 26px 26px -26px -26px; border-radius: 28px; pointer-events: none;
  background: var(--lx-grad);
}
body .ledajans-outdoor-image-wrapper::after {
  content: ""; position: absolute; z-index: -2; width: 40%; height: 40%; right: -40px; top: -40px; pointer-events: none;
  background-image: var(--lx-led); background-size: 12px 12px;
}
body .ledajans-outdoor-image-wrapper img { border-radius: 24px; box-shadow: 0 30px 60px -20px rgba(11, 15, 22, .45); }
body .ledajans-indoor-feature, body .ledajans-outdoor-feature { background: #fff !important; position: relative; overflow: hidden; }
body .ledajans-indoor-feature::before, body .ledajans-outdoor-feature::before {
  content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: var(--lx-grad);
  transform: scaleY(0); transform-origin: top; transition: transform .5s var(--lx-ease);
}
body .ledajans-indoor-feature:hover::before, body .ledajans-outdoor-feature:hover::before { transform: scaleY(1); }
body .ledajans-indoor-tag, body .ledajans-outdoor-tag { background: #fff !important; box-shadow: var(--lx-shadow-1); }

/* ================= ÜRÜNLER (kaydırıcı kartları) ================= */
body .products-card-inner {
  border-radius: 24px !important; border: 1px solid var(--lx-line) !important; box-shadow: var(--lx-shadow-1) !important; position: relative;
}
body .products-card-inner > div:first-child {
  background: radial-gradient(120% 90% at 50% 0%, #fff 0%, #f3f4f7 100%) !important; position: relative;
}
body .products-card-inner > div:first-child::after {
  content: ""; position: absolute; inset: 0; pointer-events: none; opacity: 0; transition: opacity .5s;
  background-image: var(--lx-led); background-size: 10px 10px;
  -webkit-mask-image: linear-gradient(0deg, #000, transparent 70%); mask-image: linear-gradient(0deg, #000, transparent 70%);
}
body .products-card-inner:hover > div:first-child::after { opacity: .5; }
body .products-card-inner::after {
  content: ""; position: absolute; left: 24px; right: 24px; bottom: 0; height: 3px; border-radius: 3px 3px 0 0; background: var(--lx-grad);
  transform: scaleX(0); transition: transform .5s var(--lx-ease);
}
body .products-card-inner:hover::after { transform: scaleX(1); }
body .products-card-inner h3 { color: var(--lx-head) !important; letter-spacing: -.02em; transition: color .3s; }
body .products-card-inner:hover h3 { color: var(--lx-o) !important; }

/* ================= PROJELER ================= */
body .ledajans-project-card { border-radius: 22px !important; overflow: hidden; background: #fff !important; }
body .ledajans-project-image-wrap::after { opacity: .6 !important; background: linear-gradient(180deg, transparent 50%, rgba(11, 15, 22, .55)) !important; }
body .ledajans-project-card:hover .ledajans-project-image-wrap::after { opacity: 1 !important; }
body .ledajans-project-category {
  background: rgba(11, 15, 22, .55) !important; color: #fff !important; border: 1px solid rgba(255, 255, 255, .25);
  -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); z-index: 2;
}
body .ledajans-project-category::before { content: ""; display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: var(--lx-o); margin-right: 6px; vertical-align: middle; }
body .ledajans-project-title { font-weight: 800 !important; letter-spacing: -.02em; }
body .ledajans-project-link { color: var(--lx-o) !important; }

/* Sektör kartları: dev numaralar */
body .ledajans-projects-sector { position: relative; overflow: hidden; background: #fff !important; }
body .ledajans-projects-sector-icon {
  width: auto !important; height: auto !important; background: none !important; box-shadow: none !important;
  font-size: 3rem !important; font-weight: 800 !important; line-height: 1 !important; letter-spacing: -.05em;
  color: transparent !important; -webkit-text-stroke: 1.5px var(--lx-o); padding: 0 !important; margin-bottom: 10px; display: block;
  transition: color .4s, transform .5s var(--lx-ease) !important;
}
body .ledajans-projects-sector:hover .ledajans-projects-sector-icon { color: var(--lx-o) !important; transform: translateY(-3px) !important; }
body .ledajans-projects-sector strong { font-size: 1.1rem; color: var(--lx-head); }

/* Koyu "referans neden önemli" kartı */
body .ledajans-projects-copy { position: relative; overflow: hidden; isolation: isolate; border-radius: 28px !important; }
body .ledajans-projects-copy::after {
  content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none; opacity: .45;
  background-image: var(--lx-led-w); background-size: 8px 8px;
  -webkit-mask-image: linear-gradient(135deg, transparent 40%, #000); mask-image: linear-gradient(135deg, transparent 40%, #000);
}
body .ledajans-projects-copy-stat { transition: transform .4s var(--lx-ease), border-color .3s, background .3s !important; }
body .ledajans-projects-copy-stat:hover { transform: translateY(-3px); border-color: rgba(244, 111, 44, .6) !important; background: rgba(244, 111, 44, .12) !important; }

/* CTA bandı: LED doku daha belirgin */
body .ledajans-projects-cta::after { background-image: var(--lx-led) !important; background-size: 10px 10px !important; opacity: .28 !important; }
body .ledajans-projects-cta h2 { font-size: clamp(2.2rem, 4.4vw, 3.6rem) !important; line-height: 1.04 !important; }

/* ================= SSS ================= */
body .ledajans-projects-faq > h2 { font-size: clamp(2rem, 3.4vw, 2.8rem) !important; }
body details { background: #fff !important; padding: 0 !important; }
body details > summary {
  list-style: none; position: relative; padding: 20px 64px 20px 24px !important; font-weight: 700; font-size: 1.02rem; color: var(--lx-head);
}
body details > summary::-webkit-details-marker { display: none; }
body details > summary::marker { content: ""; }
body details > summary::after {
  content: "+"; position: absolute; right: 18px; top: 50%; width: 32px; height: 32px; margin-top: -16px; border-radius: 50%;
  display: grid; place-items: center; font: 500 22px/1 system-ui, sans-serif; color: var(--lx-o);
  background: var(--lx-o-soft); transition: transform .45s var(--lx-ease), background .3s, color .3s;
}
body details[open] > summary::after { transform: rotate(135deg); background: var(--lx-o); color: #fff; }
body details > *:not(summary) { padding: 0 24px 20px !important; margin: 0 !important; }

/* ================= YORUMLAR ================= */
body .ledajans-review-card { position: relative; overflow: hidden; border-radius: 24px !important; }
body .ledajans-review-card::before {
  content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; background: var(--lx-grad);
}
body .ledajans-review-quote { position: absolute !important; right: 18px; top: 14px; transform: scale(2.6); transform-origin: top right; opacity: .12 !important; }
body .ledajans-review-stars svg { filter: drop-shadow(0 2px 6px rgba(244, 111, 44, .45)); }
body .ledajans-review-name { color: var(--lx-head) !important; font-weight: 800 !important; }

/* ================= BLOG KARTLARI ================= */
body .ledajans-blog-card { border-radius: 24px !important; overflow: hidden; }
body .ledajans-blog-card-date {
  display: inline-block; padding: 5px 12px; border-radius: 999px; background: var(--lx-o-soft); color: var(--lx-o) !important; font-weight: 700; font-size: .75rem !important;
}
body .ledajans-blog-card-title { font-weight: 800 !important; letter-spacing: -.02em; }

/* ================= FOOTER ================= */
body footer.ledajans-footer { padding-top: 90px !important; }
body .ledajans-footer-inner::before {
  content: ""; position: absolute; right: -40px; top: -60px; width: 360px; height: 260px; pointer-events: none;
  background-image: var(--lx-led); background-size: 11px 11px; opacity: .35;
  -webkit-mask-image: radial-gradient(closest-side, #000, transparent); mask-image: radial-gradient(closest-side, #000, transparent);
}
body .ledajans-footer-socials a {
  width: 40px; height: 40px; display: inline-grid !important; place-items: center; border-radius: 12px;
  background: rgba(255, 255, 255, .06); border: 1px solid rgba(255, 255, 255, .1);
}
body .ledajans-footer-socials a:hover { background: var(--lx-o) !important; color: #fff !important; border-color: transparent; }

/* ================= İÇ SAYFA HERO'LARI ================= */
body .ledajans-blog-hero, body .ledajans-iletisim-hero { min-height: 340px; display: flex; align-items: center; }
body .ledajans-blog-hero-inner, body .ledajans-iletisim-hero-icerik { width: 100%; }
body .ledajans-blog-hero-overlay::after, body .ledajans-iletisim-hero-overlay::after {
  content: ""; position: absolute; inset: 0; pointer-events: none;
  background-image: var(--lx-led-w); background-size: 7px 7px; opacity: .7;
  -webkit-mask-image: linear-gradient(90deg, transparent 35%, #000); mask-image: linear-gradient(90deg, transparent 35%, #000);
}
body .ledajans-blog-hero-title, body .ledajans-iletisim-hero-baslik { font-size: clamp(2.4rem, 5vw, 4.2rem) !important; font-weight: 800 !important; line-height: 1.02 !important; }
body .ledajans-blog-hero-title::before, body .ledajans-iletisim-hero-baslik::before {
  content: ""; display: block; width: 56px; height: 4px; border-radius: 4px; background: var(--lx-grad); margin-bottom: 18px;
}

/* ================= ÜRÜN SAYFASI İÇERİĞİ ================= */
body .control-cards-content { counter-reset: lxsec; }
body .control-cards-title { font-weight: 800 !important; letter-spacing: -.035em !important; font-size: clamp(1.7rem, 2.6vw, 2.3rem) !important; border-bottom: 0 !important; position: relative; padding-bottom: 16px !important; }
body .control-cards-title::after { content: ""; position: absolute; left: 0; bottom: 0; width: 80px; height: 4px; border-radius: 4px; background: var(--lx-grad); }
body .control-cards-section { position: relative; counter-increment: lxsec; padding: 26px 84px 26px 28px !important; background: #fff !important; }
body .control-cards-section::after {
  content: counter(lxsec, decimal-leading-zero); position: absolute; right: 22px; top: 14px;
  font: 800 2.4rem/1 "Kumbh Sans", sans-serif; letter-spacing: -.05em; color: transparent;
  -webkit-text-stroke: 1px rgba(244, 111, 44, .35); pointer-events: none;
}
body .control-cards-content-section-title { font-size: 1.15rem !important; font-weight: 800 !important; color: var(--lx-head) !important; }
body .product-sidebar-link { font-weight: 600; }
body .product-sidebar-link.active::after { content: "→"; position: absolute; right: 16px; }

/* ================= İLETİŞİM ================= */
body .ledajans-iletisim-sol {
  background: #fff; border: 1px solid var(--lx-line); border-radius: 28px; padding: 32px !important;
  box-shadow: 0 30px 60px -30px rgba(11, 15, 22, .25);
}
body .ledajans-iletisim-baslik, body .ledajans-iletisim > h2 { font-weight: 800 !important; letter-spacing: -.035em !important; }
body .ledajans-ofis-kart { position: relative; overflow: hidden; }
body .ledajans-ofis-kart::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; background: var(--lx-grad); transform: scaleX(.2); transform-origin: left; transition: transform .6s var(--lx-ease); }
body .ledajans-ofis-kart:hover::before { transform: scaleX(1); }
body .ledajans-ofis-isim { font-weight: 800 !important; color: var(--lx-head) !important; font-size: 1.15rem !important; }

/* ================= BLOG YAZISI ================= */
body.single-post .wp-sidebar, body.single-post .sidebar { position: sticky; top: 100px; }
body.single-post .entry-title { font-size: clamp(1.8rem, 3vw, 2.6rem) !important; font-weight: 800 !important; line-height: 1.1 !important; }
body.single-post .post-block-small .entry-title, body.single-post .sidebar .entry-title, body.single-post .wp-sidebar .entry-title { font-size: 15px !important; line-height: 1.35 !important; font-weight: 700 !important; letter-spacing: -.01em; }
body .ledajans-seo-article > h2:first-child { font-size: clamp(1.6rem, 2.4vw, 2.1rem) !important; letter-spacing: -.03em; }
body .ledajans-seo-article > p:first-of-type { font-size: 1.08rem; color: var(--lx-head) !important; }

/* ---- Başlıklar maske ile açılır (JS .lx-title ekler) ---- */
.lx-js .lx-title { clip-path: inset(0 0 100% 0); transform: translateY(24px); transition: clip-path 1.1s var(--lx-ease), transform 1.1s var(--lx-ease); }
.lx-js .lx-title.lx-in { clip-path: inset(0 0 -10% 0); transform: none; }

@media (max-width: 767px) {
  body .ledajans-outdoor-image-wrapper::before { inset: 14px 14px -14px -14px; }
  body .control-cards-section { padding: 22px 18px !important; }
  body .control-cards-section::after { font-size: 1.5rem; right: 12px; top: 10px; opacity: .6; }
  body .ledajans-iletisim-sol { padding: 20px !important; border-radius: 20px; }
  body .ledajans-blog-hero, body .ledajans-iletisim-hero { min-height: 260px; }
}
@media (prefers-reduced-motion: reduce) { .lx-js .lx-title { clip-path: none !important; transform: none !important; } }

CSS;
    $js = <<<'JS'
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

JS;
    wp_register_style('ledajans-ui-2027', false, array(), '2.0.0');
    wp_enqueue_style('ledajans-ui-2027');
    wp_add_inline_style('ledajans-ui-2027', $css);
    wp_register_script('ledajans-ui-2027', '', array(), '2.0.0', true);
    wp_enqueue_script('ledajans-ui-2027');
    wp_add_inline_script('ledajans-ui-2027', $js);
}, 999);
