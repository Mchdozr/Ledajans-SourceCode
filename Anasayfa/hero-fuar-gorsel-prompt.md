# Hero arka plan görseli — üretim prompt'ları

Araç önerisi: Midjourney v7, Adobe Firefly Image 4, ChatGPT (GPT-image) veya Google Imagen.
"LEDAJANS" yazısını AI bazen bozar → bozuk çıkarsa yazıyı Photoshop/Canva'da logo PNG'si ile üstüne koy.

## Masaüstü — 1920x1080 (16:9)
```
Photorealistic wide shot of a large modern indoor trade fair hall, one premium exhibition stand in the
foreground slightly right of center: a two-storey modular booth with a matte black and warm walnut wood
structure, a large curved fine-pitch LED video wall showing an abstract orange and deep blue light wave
animation, an illuminated suspended truss header with the brand name "LEDAJANS" in bold orange letters,
warm orange accent LED strips, glossy dark epoxy floor with reflections, a small meeting area with white
chairs. Background: other fair booths and aisles heavily blurred (shallow depth of field, bokeh), cool
grey-blue ambient light, high ceiling with hanging spotlights. Left 40% of the frame darker and calm
(negative space for headline text). Cinematic lighting, 35mm lens, f/2.8, ultra detailed, 8k, no people
in focus, no other logos, no text except LEDAJANS.
--ar 16:9
```

## Mobil — 768x1024 (3:4, dikey)
Aynı prompt; sonuna şunu ekle:
```
Vertical composition, the LEDAJANS stand centered in the lower half, top half darker for text overlay.
--ar 3:4
```

## Negatif prompt (destekleyen araçlarda)
```
distorted text, misspelled logo, extra logos, watermark, people faces, cartoon, low resolution, overexposed
```

## Teslim
- Masaüstü: `hero-fuar-stand-1920.webp` (WebP, kalite ~75, < 250 KB)
- Mobil: `hero-fuar-stand-mobile.webp` (WebP, kalite ~70, < 120 KB)
- Ortası (başlık alanı) çok parlak olmasın; widget zaten üstüne koyu gölge katmanı koyuyor.
