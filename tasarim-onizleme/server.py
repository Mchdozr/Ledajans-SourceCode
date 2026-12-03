#!/usr/bin/env python3
"""
LEDAJANS — Yeni görünüm önizleme sunucusu (canlıya HİÇBİR ŞEY yazmaz).

Çalıştır:   python3 tasarim-onizleme/server.py        →  http://localhost:8080
Port:       python3 tasarim-onizleme/server.py 9000

Nasıl çalışır:
- Sayfaları ve dosyaları ledajans.com'dan anlık okur (yalnızca GET).
- HTML sayfalara yeni tasarım katmanını (ui/ledajans-ui.css + ui/ledajans-ui.js) ekler.
- Linkleri localhost'a çevirir; böylece site içinde gezinirken önizleme bozulmaz.
- POST istekleri (form gönderimi) engellenir → önizlemeden yanlışlıkla mesaj gitmez.
- Adres çubuğuna ?ui=off eklersen sayfanın ŞU ANKİ (eski) halini görürsün.
  Sağ alttaki "Yeni / Eski" anahtarı da aynı işi yapar.
"""
import gzip
import http.server
import os
import socketserver
import sys
import urllib.error
import urllib.request
from urllib.parse import urlsplit, parse_qs

LIVE = "https://ledajans.com"
HERE = os.path.dirname(os.path.abspath(__file__))
UI_DIR = os.path.join(HERE, "ui")
PORT = int(sys.argv[1]) if len(sys.argv) > 1 else 8080
CACHE = {}  # statik dosyalar için bellek önbelleği

SAMPLE_PAGES = [
    ("/", "Anasayfa"),
    ("/ic-mekan-led-ekran/", "İç Mekan LED Ekran"),
    ("/rental-ekran/", "Rental Ekran"),
    ("/led-ekran-nasil-secilir-rehber/", "Blog yazısı"),
    ("/iletisim/", "İletişim"),
]

HOP = {"connection", "keep-alive", "transfer-encoding", "content-encoding", "content-length",
       "strict-transport-security", "content-security-policy", "alt-svc", "set-cookie"}


def inject(html: str, port: int, ui_on: bool) -> str:
    local = f"http://localhost:{port}"
    for v in (LIVE, "https://www.ledajans.com", "//ledajans.com", "https:\\/\\/ledajans.com"):
        html = html.replace(v, local if not v.startswith("https:\\/") else local.replace("/", "\\/"))
    if not ui_on:
        badge = (
            '<a href="?ui=on" style="position:fixed;right:16px;bottom:16px;z-index:2147483000;'
            'background:#111;color:#fff;font:600 13px/1 system-ui;padding:12px 16px;border-radius:999px;'
            'border:2px solid #f46f2c;text-decoration:none">ESKİ görünüm · Yeniye geç →</a>'
        )
        return html.replace("</body>", badge + "</body>", 1)
    head = (
        '<link rel="preconnect" href="https://fonts.googleapis.com">'
        '<link rel="stylesheet" href="/__ui/ledajans-ui.css">'
    )
    pages = "".join(f'<a href="{p}">{n}</a>' for p, n in SAMPLE_PAGES)
    body = (
        f'<nav class="lx-preview-bar" aria-label="Önizleme">{pages}'
        '<a class="lx-preview-old" href="?ui=off">Eski görünüm</a></nav>'
        '<script src="/__ui/ledajans-ui.js" defer></script>'
    )
    html = html.replace("</head>", head + "</head>", 1)
    return html.replace("</body>", body + "</body>", 1)


class Handler(http.server.BaseHTTPRequestHandler):
    protocol_version = "HTTP/1.1"

    def log_message(self, fmt, *args):
        if "__ui" in self.path or self.path.endswith((".html", "/")):
            sys.stderr.write("  " + (fmt % args) + "\n")

    def send(self, code, body: bytes, ctype: str, extra=None):
        self.send_response(code)
        self.send_header("Content-Type", ctype)
        self.send_header("Content-Length", str(len(body)))
        self.send_header("Cache-Control", "no-store" if "html" in ctype or "__ui" in self.path else "public, max-age=3600")
        for k, v in (extra or {}).items():
            self.send_header(k, v)
        self.end_headers()
        if self.command != "HEAD":
            self.wfile.write(body)

    def do_POST(self):
        self.send(403, b'{"error":"Onizleme: form gonderimi kapali."}', "application/json")

    def do_HEAD(self):
        self.do_GET()

    def do_GET(self):
        parts = urlsplit(self.path)
        if parts.path.startswith("/__ui/"):
            name = os.path.basename(parts.path)
            fp = os.path.join(UI_DIR, name)
            if not os.path.isfile(fp):
                return self.send(404, b"yok", "text/plain")
            ctype = "text/css" if name.endswith(".css") else "application/javascript"
            with open(fp, "rb") as f:
                return self.send(200, f.read(), ctype + "; charset=utf-8")

        q = parse_qs(parts.query)
        ui_on = q.get("ui", ["on"])[0] != "off"
        upstream_q = "&".join(p for p in parts.query.split("&") if p and not p.startswith("ui="))
        url = LIVE + parts.path + ("?" + upstream_q if upstream_q else "")

        if url in CACHE:
            code, body, ctype = CACHE[url]
            return self.send(code, body, ctype)
        req = urllib.request.Request(url, headers={
            "User-Agent": "Mozilla/5.0 (LEDAJANS tasarim onizleme)",
            "Accept": self.headers.get("Accept", "*/*"),
            "Accept-Encoding": "gzip",
        })
        try:
            with urllib.request.urlopen(req, timeout=30) as r:
                code, ctype, raw = r.status, r.headers.get("Content-Type", ""), r.read()
                if r.headers.get("Content-Encoding") == "gzip":
                    raw = gzip.decompress(raw)
        except urllib.error.HTTPError as e:
            code, ctype, raw = e.code, e.headers.get("Content-Type", "text/html"), e.read()
            if e.headers.get("Content-Encoding") == "gzip":
                raw = gzip.decompress(raw)
        except Exception as e:  # ağ hatası
            return self.send(502, f"Canli siteye ulasilamadi: {e}".encode(), "text/plain; charset=utf-8")

        if "text/html" in ctype:
            html = raw.decode("utf-8", "replace")
            return self.send(code, inject(html, PORT, ui_on).encode("utf-8"), "text/html; charset=utf-8")
        if any(t in ctype for t in ("css", "javascript", "json")):
            txt = raw.decode("utf-8", "replace").replace(LIVE, f"http://localhost:{PORT}")
            txt = txt.replace("https:\\/\\/ledajans.com", f"http:\\/\\/localhost:{PORT}")
            raw = txt.encode("utf-8")
        if code == 200 and ("/wp-content/" in parts.path or "/wp-includes/" in parts.path):
            CACHE[url] = (code, raw, ctype)
        self.send(code, raw, ctype or "application/octet-stream")


class Server(socketserver.ThreadingMixIn, http.server.HTTPServer):
    daemon_threads = True
    allow_reuse_address = True


if __name__ == "__main__":
    print(f"\n  LEDAJANS yeni görünüm önizlemesi →  http://localhost:{PORT}\n")
    for p, n in SAMPLE_PAGES:
        print(f"   • {n:22s} http://localhost:{PORT}{p}")
    print("\n  Eski görünüm için adrese ?ui=off ekleyin. Durdurmak: Ctrl+C\n")
    Server(("0.0.0.0", PORT), Handler).serve_forever()
