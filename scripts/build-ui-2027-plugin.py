#!/usr/bin/env python3
"""tasarim-onizleme/ui/*.css|js dosyalarından WordPress eklentisi üretir:
   wordpress-ui-2027.php  (LEDAJANS UI 2027 — yeni görünüm katmanı)
Çalıştır: python3 scripts/build-ui-2027-plugin.py
"""
import os
import re

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
UI = os.path.join(ROOT, "tasarim-onizleme", "ui")
OUT = os.path.join(ROOT, "wordpress-ui-2027.php")
VERSION = "2.0.0"

css = open(os.path.join(UI, "ledajans-ui.css"), encoding="utf-8").read()
js = open(os.path.join(UI, "ledajans-ui.js"), encoding="utf-8").read()

# Önizleme çubuğu stilleri canlıda gereksiz → çıkar
css = re.sub(r"/\* ---------- 12\. Önizleme çubuğu.*?(?=/\* ---------- 13\.)", "", css, flags=re.S)
for marker in ("\nCSS;", "\nJS;"):
    assert marker not in css and marker not in js, marker

php = f"""<?php
/**
 * Plugin Name: LEDAJANS UI 2027
 * Description: Yeni görünüm katmanı — animasyon, kartlar, butonlar, tipografi. İçerik/görsel değiştirmez. Header turuncu kalır.
 * Version: {VERSION}
 * Author: LEDAJANS
 *
 * Kaynak: tasarim-onizleme/ui/ (bu dosya scripts/build-ui-2027-plugin.py ile üretilir, elle düzenleme)
 * Geri almak için: Eklentiler → LEDAJANS UI 2027 → Devre dışı bırak.
 */

if (!defined('ABSPATH')) {{
    exit;
}}

add_action('wp_enqueue_scripts', function () {{
    if (is_admin()) {{
        return;
    }}
    $css = <<<'CSS'
{css}
CSS;
    $js = <<<'JS'
{js}
JS;
    wp_register_style('ledajans-ui-2027', false, array(), '{VERSION}');
    wp_enqueue_style('ledajans-ui-2027');
    wp_add_inline_style('ledajans-ui-2027', $css);
    wp_register_script('ledajans-ui-2027', '', array(), '{VERSION}', true);
    wp_enqueue_script('ledajans-ui-2027');
    wp_add_inline_script('ledajans-ui-2027', $js);
}}, 999);
"""
open(OUT, "w", encoding="utf-8").write(php)
print("yazildi:", OUT, len(php), "byte")
