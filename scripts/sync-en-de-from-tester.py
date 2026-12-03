#!/usr/bin/env python3
"""Tester EN/DE Elementor icerigini canli mevcut URL'lere yazar.

Turkce sayfalara dokunmaz. Slug degistirmez. tester.ledajans.com birakmaz.
Kullanim: python scripts/sync-en-de-from-tester.py [--apply] [--ids 1140]
"""
from __future__ import annotations

import argparse
import html
import json
import os
import re
import sys
from urllib.parse import urlparse

import requests

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
LIVE = "https://ledajans.com"
TESTER = "https://tester.ledajans.com"
BACKUP = os.path.join(ROOT, "AGENT-HUB", "_lang-sync-backup")
UA = {"User-Agent": "LEDAJANS-Lang-Sync/1.0", "Content-Type": "application/json"}


def load_auth() -> tuple[str, str]:
    data: dict[str, str] = {}
    with open(os.path.join(ROOT, ".env"), encoding="utf-8-sig") as handle:
        for line in handle:
            line = line.strip()
            if not line or line.startswith("#") or "=" not in line:
                continue
            key, _, value = line.partition("=")
            data[key.strip()] = value.strip().strip("\"'")
    user = data.get("WP_USERNAME", "")
    password = data.get("WP_APP_PASSWORD", "").replace(" ", "")
    if not user or not password:
        raise SystemExit("HATA: .env WP kimligi yok")
    return user, password


def path_of(link: str) -> str:
    path = urlparse(link).path or "/"
    if not path.endswith("/"):
        path += "/"
    return path


def is_lang(path: str) -> bool:
    return path.startswith("/en/") or path.startswith("/de/")


def list_pages(site: str, auth) -> list[dict]:
    rows: list[dict] = []
    page = 1
    while True:
        response = requests.get(
            f"{site}/wp-json/wp/v2/pages",
            params={"per_page": 100, "page": page, "status": "publish", "_fields": "id,link,slug"},
            auth=auth,
            headers=UA,
            timeout=60,
        )
        response.raise_for_status()
        batch = response.json()
        if not batch:
            break
        rows.extend(batch)
        total = int(response.headers.get("X-WP-TotalPages") or 1)
        if page >= total:
            break
        page += 1
    return rows


def get_page(site: str, auth, pid: int) -> dict:
    response = requests.get(
        f"{site}/wp-json/wp/v2/pages/{pid}",
        params={"context": "edit"},
        auth=auth,
        headers=UA,
        timeout=90,
    )
    response.raise_for_status()
    return response.json()


def replace_url(text: str, src: str, dst: str) -> str:
    text = text.replace(src, dst)
    text = text.replace(src.replace("/", "\\/"), dst.replace("/", "\\/"))
    return text


def rewrite(text: str, path_map: dict[str, str]) -> str:
    text = replace_url(text, "https://tester.ledajans.com", LIVE)
    text = replace_url(text, "http://tester.ledajans.com", LIVE)
    text = text.replace("//tester.ledajans.com", "//ledajans.com")
    pairs = [(src, dst) for src, dst in path_map.items() if src != dst and src not in ("/en/", "/de/")]
    for src, dst in sorted(pairs, key=lambda item: len(item[0]), reverse=True):
        text = replace_url(text, LIVE + src, LIVE + dst)
        text = replace_url(text, src, dst)
    text = re.sub(
        r"https://ledajans\.com/en/(?=[\"'\s?#\\]|$)",
        "https://ledajans.com/en/home-en/",
        text,
    )
    text = re.sub(
        r"https:\\/\\/ledajans\.com\\/en\\/(?=[\"'\\]|$)",
        "https:\\/\\/ledajans.com\\/en\\/home-en\\/",
        text,
    )
    text = re.sub(
        r"https://ledajans\.com/de/(?=[\"'\s?#\\]|$)",
        "https://ledajans.com/de/home-de/",
        text,
    )
    text = re.sub(
        r"https:\\/\\/ledajans\.com\\/de\\/(?=[\"'\\]|$)",
        "https:\\/\\/ledajans.com\\/de\\/home-de\\/",
        text,
    )
    text = re.sub(r'(href=["\'])/en/(["\'])', r"\1/en/home-en/\2", text)
    text = re.sub(r'(href=["\'])/de/(["\'])', r"\1/de/home-de/\2", text)
    return text


def clean_meta(value: str) -> str:
    return html.unescape(value or "").strip()


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--apply", action="store_true")
    parser.add_argument("--ids", default="", help="Virgulle sinirli sayfa id")
    args = parser.parse_args()
    only = {int(part) for part in args.ids.split(",") if part.strip()}
    auth = load_auth()

    live_rows = list_pages(LIVE, auth)
    test_rows = list_pages(TESTER, auth)
    live_by_id = {row["id"]: row for row in live_rows}
    test_by_id = {row["id"]: row for row in test_rows}
    targets = [row for row in live_rows if is_lang(path_of(row["link"]))]
    if only:
        targets = [row for row in targets if row["id"] in only]

    path_map: dict[str, str] = {}
    blocked = []
    for row in targets:
        tester = test_by_id.get(row["id"])
        if not tester:
            blocked.append((row["id"], path_of(row["link"]), "testerda yok"))
            continue
        tester_path = path_of(tester["link"])
        live_path = path_of(row["link"])
        if not is_lang(tester_path):
            blocked.append((row["id"], live_path, f"tester yolu dil degil: {tester_path}"))
            continue
        path_map[tester_path] = live_path

    print(f"hedef {len(targets)} yol_haritasi {len(path_map)} engel {len(blocked)}")
    for item in blocked:
        print("ENGEL", item)
    print("YOL FARKI")
    for src, dst in sorted(path_map.items()):
        if src != dst:
            print(f"  {src} -> {dst}")

    changed = 0
    skipped = 0
    failed = 0
    unknown_paths: set[str] = set()
    live_paths = {path_of(row["link"]) for row in live_rows}
    os.makedirs(BACKUP, exist_ok=True)

    for row in targets:
        pid = row["id"]
        if any(item[0] == pid for item in blocked):
            failed += 1
            continue
        live = get_page(LIVE, auth, pid)
        tester = get_page(TESTER, auth, pid)
        live_path = path_of(live.get("link") or row["link"])
        if not is_lang(live_path):
            print("ATLA turkce", pid, live_path)
            failed += 1
            continue
        raw_el = (tester.get("meta") or {}).get("_elementor_data")
        el_text = raw_el if isinstance(raw_el, str) else ""
        use_elementor = len(el_text) > 20 and el_text not in ("[]", "null")
        title = clean_meta((tester.get("title") or {}).get("raw") or "")
        meta_in = tester.get("meta") or {}
        meta_out: dict[str, str] = {}
        body_key = "elementor"
        new_body = ""
        live_body = ""
        if use_elementor:
            new_body = rewrite(el_text, path_map)
            live_body = (live.get("meta") or {}).get("_elementor_data") or ""
            json.loads(new_body)
            meta_out["_elementor_data"] = new_body
            meta_out["_elementor_edit_mode"] = "builder"
        else:
            body_key = "content"
            new_body = rewrite(((tester.get("content") or {}).get("raw") or ""), path_map)
            live_body = (live.get("content") or {}).get("raw") or ""
            if not new_body.strip():
                print("ATLA icerik yok", pid, live_path)
                failed += 1
                continue
        new_body = re.sub(
            r'<meta[^>]+name=["\']robots["\'][^>]*noindex[^>]*>',
            "",
            new_body,
            flags=re.I,
        )
        if "tester.ledajans.com" in new_body:
            print("ATLA tester host kaldi", pid, live_path)
            failed += 1
            continue
        if re.search(r"/en/home-en/[a-z0-9]", new_body) or re.search(r"/de/home-de/[a-z0-9]", new_body):
            print("ATLA anasayfa oneki bozuldu", pid, live_path)
            failed += 1
            continue
        if use_elementor:
            json.loads(new_body)
            meta_out["_elementor_data"] = new_body
        for key in ("rank_math_title", "rank_math_description", "rank_math_focus_keyword"):
            value = clean_meta(str(meta_in.get(key) or ""))
            value = rewrite(value, path_map)
            if value and "tester.ledajans.com" not in value and "noindex" not in value.lower():
                meta_out[key] = value
        live_meta = live.get("meta") or {}
        meta_same = all(
            clean_meta(str(live_meta.get(key) or "")) == meta_out.get(key, "")
            for key in ("rank_math_title", "rank_math_description", "rank_math_focus_keyword")
            if key in meta_out
        )
        same = (
            new_body == live_body
            and clean_meta((live.get("title") or {}).get("raw") or "") == title
            and meta_same
        )
        for found in re.findall(r"https://ledajans\.com(/(?:en|de)/[a-z0-9-]{6,}/)", new_body):
            if found not in live_paths:
                unknown_paths.add(found)
        if same:
            skipped += 1
            print("AYNI", pid, live_path)
            continue
        changed += 1
        print("YAZ", body_key, pid, live_path, len(live_body), "->", len(new_body), "title", title[:70])
        if not args.apply:
            continue
        backup = {
            "id": pid,
            "link": live.get("link"),
            "title": (live.get("title") or {}).get("raw"),
            "content": (live.get("content") or {}).get("raw"),
            "meta": {
                "_elementor_data": (live.get("meta") or {}).get("_elementor_data"),
                "rank_math_title": (live.get("meta") or {}).get("rank_math_title"),
                "rank_math_description": (live.get("meta") or {}).get("rank_math_description"),
                "rank_math_focus_keyword": (live.get("meta") or {}).get("rank_math_focus_keyword"),
            },
        }
        with open(os.path.join(BACKUP, f"{pid}.json"), "w", encoding="utf-8") as handle:
            json.dump(backup, handle, ensure_ascii=False)
        payload: dict = {"title": title, "meta": meta_out}
        if not use_elementor:
            payload["content"] = new_body
        response = requests.post(
            f"{LIVE}/wp-json/wp/v2/pages/{pid}",
            json=payload,
            auth=auth,
            headers=UA,
            timeout=180,
        )
        if response.status_code not in (200, 201):
            failed += 1
            print("HATA", pid, response.status_code, response.text[:240])
            continue
        saved = path_of(response.json().get("link") or "")
        if saved != live_path:
            print("URL KAYDI", pid, live_path, "->", saved)
            failed += 1

    if unknown_paths:
        print("CANLIDA OLMAYAN IC LINK", len(unknown_paths))
        for path in sorted(unknown_paths):
            print(" ", path)

    if args.apply and changed:
        cache = requests.delete(f"{LIVE}/wp-json/elementor/v1/cache", auth=auth, headers=UA, timeout=60)
        print("elementor_cache", cache.status_code)

    mode = "APPLY" if args.apply else "DRY-RUN"
    print(f"{mode} yazilacak {changed} ayni {skipped} hata {failed}")
    return 1 if failed else 0


if __name__ == "__main__":
    sys.exit(main())
