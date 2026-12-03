# LEDAJANS — Yeni Görünüm Önizlemesi (canlıya alınmadı)

Sadece **görünüm** değişir: metinler, görseller ve içerik aynı kalır. Ana renk `#f46f2c` korunur.

## Bilgisayarında görmek için

```bash
git fetch origin claude/admiring-ramanujan-ubw4wv
git checkout claude/admiring-ramanujan-ubw4wv
python3 tasarim-onizleme/server.py
```

Tarayıcıda **http://localhost:8080** adresini aç. Altta çıkan çubuktan 5 örnek sayfa arasında geçiş yapabilirsin:

| Sayfa | Adres |
|---|---|
| Anasayfa | http://localhost:8080/ |
| İç Mekan LED Ekran | http://localhost:8080/ic-mekan-led-ekran/ |
| Rental Ekran | http://localhost:8080/rental-ekran/ |
| Blog yazısı | http://localhost:8080/led-ekran-nasil-secilir-rehber/ |
| İletişim | http://localhost:8080/iletisim/ |

- **Eski / yeni karşılaştırma:** çubuktaki "Eski görünüm" butonu (ya da adrese `?ui=off` ekle).
- Sunucu sayfaları canlı siteden okur; **canlıya hiçbir şey yazmaz**, form gönderimleri kapalıdır.
- Gereken tek şey Python 3 (ek paket yok) ve internet.

## Dosyalar

- `ui/ledajans-ui.css` — tüm görünüm değişiklikleri (renk, köşe, gölge, hover, animasyon)
- `ui/ledajans-ui.js` — kaydırınca belirme, üst ilerleme çubuğu, kartlarda ışık, sayaç
- `server.py` — önizleme sunucusu (canlıya taşınmaz)

## Canlıya alma (Cursor'da, .env dosyası olan bilgisayarda)

Header turuncu kalır (onaylandı). Diğer tüm görünüm değişiklikleri tek eklentide:

```bash
python3 scripts/build-ui-2027-plugin.py      # tasarim-onizleme/ui → wordpress-ui-2027.php
python3 scripts/install-ui-2027-plugin.py    # eklentiyi yükler ve etkinleştirir
```

Sonra site önbelleğini (LiteSpeed/WP Rocket vb.) temizle.
**Geri almak:** WP Admin → Eklentiler → "LEDAJANS UI 2027" → Devre dışı bırak.
