<?php
/**
 * LEDAJANS — IMEEF'26 Fuar Davetiyesi Kartı (anasayfa, soldan kayarak gelir)
 *
 * Kurulum:
 *  1) Görseli WP Medya'ya yükle, URL'sini aşağıdaki LEDAJANS_FUAR_IMG sabitine yaz.
 *  2) WP Code Snippets → Add New → tür: PHP → bu kodu yapıştır →
 *     "Only run on site front-end" → Kaydet ve etkinleştir.
 *  3) Önbellek eklentisini (LiteSpeed/WP Rocket vb.) temizle.
 *
 * Davranış:
 *  - Sadece anasayfada, HER açılışta gösterilir (çerez/localStorage yok).
 *  - Sayfa yüklendikten ~1.2 sn sonra ekranın solundan sağa kayarak gelir.
 *  - Kapat (×) butonu veya ESC ile kapanır; tıklanınca iletişim sayfasına gider.
 *  - Fuar bitince (7 Aralık 2026 00:00 İstanbul) otomatik olarak gösterilmez.
 *  - Sayfa "load" olduktan sonra eklendiği için LCP/Lighthouse'u etkilemez.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LEDAJANS_FUAR_IMG', 'https://ledajans.com/wp-content/uploads/2026/11/imeef26-fuar-davetiyesi.webp' ); // ← kendi görsel URL'n
define( 'LEDAJANS_FUAR_LINK', 'https://ledajans.com/iletisim/' ); // kart tıklanınca gidilecek sayfa
define( 'LEDAJANS_FUAR_BITIS', '2026-12-07 00:00:00' );          // bu tarihten sonra kart gösterilmez

add_action( 'wp_footer', function () {
	if ( ! is_front_page() || is_admin() ) {
		return;
	}
	$bitis = new DateTime( LEDAJANS_FUAR_BITIS, new DateTimeZone( 'Europe/Istanbul' ) );
	if ( new DateTime( 'now', new DateTimeZone( 'Europe/Istanbul' ) ) >= $bitis ) {
		return;
	}
	?>
<style id="la-fuar-css">
.la-fuar{position:fixed;left:20px;bottom:20px;z-index:99999;width:290px;max-width:calc(100vw - 40px);
	border-radius:16px;overflow:visible;transform:translateX(calc(-100% - 40px));opacity:0;
	transition:transform .9s cubic-bezier(.16,1,.3,1),opacity .6s ease;pointer-events:none}
.la-fuar.is-open{transform:translateX(0);opacity:1;pointer-events:auto}
.la-fuar.is-closing{transform:translateX(calc(-100% - 40px));opacity:0;transition-duration:.5s}
.la-fuar__link{display:block;border-radius:16px;overflow:hidden;line-height:0;
	box-shadow:0 18px 50px rgba(0,0,0,.45),0 0 0 2px rgba(255,120,0,.85),0 0 28px rgba(255,120,0,.35);
	transition:transform .3s ease,box-shadow .3s ease}
.la-fuar__link:hover{transform:translateY(-4px);
	box-shadow:0 24px 60px rgba(0,0,0,.5),0 0 0 2px #ff7a00,0 0 40px rgba(255,120,0,.55)}
.la-fuar__img{display:block;width:100%;height:auto;aspect-ratio:513/768}
.la-fuar__close{position:absolute;top:-12px;right:-12px;width:34px;height:34px;border-radius:50%;
	border:2px solid #ff7a00;background:#111;color:#fff;font:700 20px/1 Arial,sans-serif;cursor:pointer;
	display:flex;align-items:center;justify-content:center;padding:0;box-shadow:0 4px 12px rgba(0,0,0,.4);
	transition:background .2s,transform .2s}
.la-fuar__close:hover,.la-fuar__close:focus-visible{background:#ff7a00;transform:rotate(90deg);outline:none}
@media (max-width:767px){
	.la-fuar{width:190px;left:12px;bottom:12px}
	.la-fuar__close{width:30px;height:30px;font-size:18px;top:-10px;right:-10px}
}
@media (prefers-reduced-motion:reduce){.la-fuar,.la-fuar__link{transition:opacity .3s ease}}
</style>
<script id="la-fuar-js">
(function () {
	'use strict';
	function init() {
		if (document.getElementById('la-fuar')) return;
		var box = document.createElement('aside');
		box.id = 'la-fuar';
		box.className = 'la-fuar';
		box.setAttribute('role', 'complementary');
		box.setAttribute('aria-label', "IMEEF'26 fuar davetiyesi");
		box.innerHTML =
			'<button type="button" class="la-fuar__close" aria-label="Kapat">&times;</button>' +
			'<a class="la-fuar__link" href="<?php echo esc_url( LEDAJANS_FUAR_LINK ); ?>">' +
			'<img class="la-fuar__img" src="<?php echo esc_url( LEDAJANS_FUAR_IMG ); ?>" width="513" height="768" decoding="async" ' +
			'alt="IMEEF\'26 Fuar Davetiyesi – LED Ajans standı, 3-6 Aralık 2026, Yenikapı Fuar Merkezi İstanbul"></a>';

		var img = box.querySelector('img');
		function show() {
			document.body.appendChild(box);
			requestAnimationFrame(function () {
				requestAnimationFrame(function () { box.classList.add('is-open'); });
			});
		}
		function close() {
			box.classList.remove('is-open');
			box.classList.add('is-closing');
			document.removeEventListener('keydown', onKey);
			setTimeout(function () { if (box.parentNode) box.parentNode.removeChild(box); }, 600);
		}
		function onKey(e) { if (e.key === 'Escape') close(); }

		box.querySelector('.la-fuar__close').addEventListener('click', function (e) {
			e.preventDefault();
			e.stopPropagation();
			close();
		});
		document.addEventListener('keydown', onKey);

		// Görsel yüklenince göster (yarım görsel kayarak gelmesin)
		var shown = false;
		function go() { if (shown) return; shown = true; setTimeout(show, 1200); }
		img.addEventListener('load', go);
		img.addEventListener('error', function () { shown = true; }); // görsel yoksa hiç gösterme
		if (img.complete && img.naturalWidth) go();
	}
	if (document.readyState === 'complete') init();
	else window.addEventListener('load', init);
})();
</script>
	<?php
}, 99 );
