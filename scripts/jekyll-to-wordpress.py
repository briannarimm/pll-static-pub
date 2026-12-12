#!/usr/bin/env python3
"""Copies this Jekyll site into the WordPress version in wp-theme/.

It writes two files:
  wp-theme/import/pll-site.json                  pages, legal terms, and site settings (for Tools → Import PLL Content)
  wp-theme/wp-content/themes/pll/theme.json      colors, fonts, and widths from _data/theme.yml

How to run it, from the top folder of the site:
  1. bundle exec jekyll build
  2. python3 scripts/jekyll-to-wordpress.py

It needs Python 3 with three packages:
  python3 -m pip install --user pyyaml beautifulsoup4 markdown

See docs/wordpress.md.
"""

import argparse
import datetime
import html
import json
import os
import re
import sys

try:
    import markdown
    import yaml
    from bs4 import BeautifulSoup, NavigableString, Tag
except ImportError:
    sys.exit("This script needs three Python packages. Install them with:\n"
             "  python3 -m pip install --user pyyaml beautifulsoup4 markdown")


# --------------------------------------------------------------------------- helpers

def md(text, inline=False):
    """Markdown to HTML, with curly quotes, like the Jekyll site."""
    out = markdown.markdown(text or "", extensions=["smarty"]).strip()
    if inline:
        out = re.sub(r"^<p>(.*)</p>$", r"\1", out, flags=re.S)
    return out


def front_matter(path):
    with open(path, encoding="utf-8") as f:
        text = f.read()
    m = re.match(r"^---\s*\n(.*?)\n---\s*\n?(.*)$", text, re.S)
    if not m:
        return {}, text
    return (yaml.safe_load(m.group(1)) or {}), m.group(2)


def attrs_json(attrs):
    return (" " + json.dumps(attrs, ensure_ascii=False, separators=(",", ":"))) if attrs else ""


def wrap(name, inner, attrs=None):
    return "<!-- wp:%s%s -->\n%s\n<!-- /wp:%s -->" % (name, attrs_json(attrs), inner, name)


def inner_html(el):
    return "".join(str(c) for c in el.contents).strip()


# --------------------------------------------------------------------------- HTML to blocks

def list_block(el):
    ordered = el.name == "ol"
    attrs = {"ordered": True} if ordered else {}
    if ordered and el.get("start"):
        attrs["start"] = int(el["start"])
    items = []
    for li in el.find_all("li", recursive=False):
        parts = []
        nested = []
        for c in li.contents:
            if isinstance(c, Tag) and c.name in ("ul", "ol"):
                nested.append(list_block(c))
            elif isinstance(c, Tag) and c.name == "p":
                parts.append(inner_html(c))
            else:
                parts.append(str(c))
        text = "<br>".join(p.strip() for p in parts if p.strip()) if any(
            isinstance(c, Tag) and c.name == "p" for c in li.contents) else "".join(parts).strip()
        items.append(wrap("list-item", "<li>" + text + "".join(nested) + "</li>"))
    tag = "ol" if ordered else "ul"
    start = ' start="%d"' % attrs["start"] if "start" in attrs else ""
    return wrap("list", '<%s class="wp-block-list"%s>%s</%s>' % (tag, start, "\n\n".join(items), tag), attrs)


def table_block(el):
    def section(name):
        sec = el.find(name)
        if not sec:
            return ""
        rows = []
        for tr in sec.find_all("tr"):
            cells = "".join("<%s>%s</%s>" % (c.name, inner_html(c), c.name) for c in tr.find_all(["th", "td"]))
            rows.append("<tr>" + cells + "</tr>")
        return "<%s>%s</%s>" % (name, "".join(rows), name)
    body = section("thead") + section("tbody") + section("tfoot")
    if not body:
        body = "<tbody>" + "".join(str(tr) for tr in el.find_all("tr")) + "</tbody>"
    return wrap("table", '<figure class="wp-block-table"><table>%s</table></figure>' % body, {"hasFixedLayout": False})


def to_blocks(container):
    out = []
    for el in container.children:
        if isinstance(el, NavigableString):
            if el.strip():
                out.append(wrap("paragraph", "<p>%s</p>" % el.strip()))
            continue
        name = el.name
        classes = el.get("class", [])
        if name == "p":
            if "pll-stub-note" in classes:
                out.append(wrap("paragraph", '<p class="is-style-pll-stub-note">%s</p>' % inner_html(el), {"className": "is-style-pll-stub-note"}))
            else:
                out.append(wrap("paragraph", "<p>%s</p>" % inner_html(el)))
        elif name in ("h2", "h3", "h4", "h5", "h6"):
            level = int(name[1])
            anchor = ' id="%s"' % html.escape(el["id"], quote=True) if el.get("id") else ""
            attrs = {} if level == 2 else {"level": level}
            out.append(wrap("heading", '<%s class="wp-block-heading"%s>%s</%s>' % (name, anchor, inner_html(el), name), attrs))
        elif name in ("ul", "ol"):
            out.append(list_block(el))
        elif name == "blockquote":
            prompt = "pll-prompt" in classes
            inner = to_blocks(el)
            cls = "wp-block-quote is-style-pll-prompt" if prompt else "wp-block-quote"
            attrs = {"className": "is-style-pll-prompt"} if prompt else {}
            out.append(wrap("quote", '<blockquote class="%s">%s</blockquote>' % (cls, "\n\n".join(inner)), attrs))
        elif name == "table":
            out.append(table_block(el))
        elif name == "hr":
            out.append('<!-- wp:separator -->\n<hr class="wp-block-separator has-alpha-channel-opacity"/>\n<!-- /wp:separator -->')
        else:
            out.append(wrap("html", str(el)))
    return out


# --------------------------------------------------------------------------- pages

FLAGS = {
    "sidebar": ("pll_hide_sidebar", False),
    "subpages": ("pll_hide_subpages", False),
    "show_summary": ("pll_hide_summary", False),
    "breadcrumbs": ("pll_hide_breadcrumbs", False),
    "page_details": ("pll_hide_details", False),
}


def page_fields(fm):
    fields = {}
    if fm.get("related"):
        fields["pll_related"] = [{"title": str(r.get("title", "")), "url": str(r.get("url", ""))} for r in fm["related"]]
    if fm.get("nav_title") and fm.get("nav_title") != fm.get("title"):
        fields["pll_nav_title"] = str(fm["nav_title"])
    if fm.get("last_updated"):
        d = fm["last_updated"]
        fields["pll_last_updated"] = d.isoformat() if isinstance(d, (datetime.date, datetime.datetime)) else str(d)[:10]
    for key, (meta, off_value) in FLAGS.items():
        if key in fm and fm[key] == off_value:
            fields[meta] = "1"
    if fm.get("subpages_open"):
        fields["pll_open_subpages"] = "1"
    if fm.get("source_models"):
        fields["pll_source_models"] = "\n".join(str(s) for s in fm["source_models"])
    return fields


def rendered_content(site_dir, url):
    path = os.path.join(site_dir, url.strip("/"), "index.html")
    if not os.path.exists(path):
        return None
    with open(path, encoding="utf-8") as f:
        soup = BeautifulSoup(f.read(), "html.parser")
    c = soup.select_one("main .pll-content")
    return "\n\n".join(to_blocks(c)) if c else ""


def collect_pages(root, site_dir, featured):
    pages = []

    def add(src, url, content=None, extra_fields=None):
        fm, _ = front_matter(src)
        path = url.strip("/")
        body = content if content is not None else rendered_content(site_dir, url)
        if body is None:
            print("  Skipped (not in the built site): " + url)
            return
        fields = page_fields(fm)
        fields.update(extra_fields or {})
        if path.startswith("topics/") and path.count("/") == 1 and path.split("/")[1] in featured:
            fields["pll_featured"] = "1"
        pages.append({
            "path": path,
            "title": str(fm.get("title", os.path.basename(path))),
            "excerpt": str(fm.get("summary", "")),
            "content": body,
            "fields": fields,
        })

    # Home page.
    fm, _ = front_matter(os.path.join(root, "index.md"))
    home = rendered_content(site_dir, "/") or ""
    pages.append({"path": "home", "title": str(fm.get("title", "Home")), "excerpt": str(fm.get("summary", "")),
                  "content": home, "fields": page_fields(fm)})

    add(os.path.join(root, "topics", "index.html"), "/topics/", "<!-- wp:pll/topic-grid /-->")
    add(os.path.join(root, "glossary.html"), "/glossary/", "<!-- wp:pll/glossary /-->")

    for folder in ("about",):
        base = os.path.join(root, folder)
        for dirpath, _, files in os.walk(base):
            for name in sorted(files):
                if not name.endswith(".md"):
                    continue
                rel = os.path.relpath(os.path.join(dirpath, name), root)[:-3]
                url = "/" + (rel[: -len("index")] if rel.endswith("index") else rel + "/")
                add(os.path.join(dirpath, name), url)

    topics = os.path.join(root, "_topics")
    for dirpath, _, files in os.walk(topics):
        for name in sorted(files):
            if not name.endswith(".md"):
                continue
            rel = os.path.relpath(os.path.join(dirpath, name), topics)[:-3]
            add(os.path.join(dirpath, name), "/topics/" + rel + "/")
    return pages


# --------------------------------------------------------------------------- settings

def strftime_to_php(fmt):
    table = {"%B": "F", "%b": "M", "%-d": "j", "%d": "d", "%Y": "Y", "%y": "y", "%-m": "n", "%m": "m", "%A": "l", "%a": "D", "%e": "j"}
    for k, v in table.items():
        fmt = fmt.replace(k, v)
    return fmt


def settings(root, docs_url):
    s = yaml.safe_load(open(os.path.join(root, "_data", "site.yml"), encoding="utf-8")) or {}
    nav = yaml.safe_load(open(os.path.join(root, "_data", "navigation.yml"), encoding="utf-8")) or {}
    glossary = yaml.safe_load(open(os.path.join(root, "_data", "glossary.yml"), encoding="utf-8")) or {}

    def g(*keys, default=""):
        cur = s
        for k in keys:
            if not isinstance(cur, dict) or k not in cur:
                return default
            cur = cur[k]
        return default if cur is None else cur

    def site_url(value):
        # Files in the Jekyll site's assets folder are not in WordPress. Upload them in Media instead.
        value = str(value or "")
        return "" if value and not re.match(r"^(https?:)?//", value) and "assets/" in value else value

    out = {
        "signature_image": site_url(g("signature", "image")),
        "signature_alt": g("signature", "alt"),
        "signature_link": g("signature", "link", default="/"),
        "signature_height": g("signature", "height", default="56px"),
        "skip_link_label": g("skip_link_label", default="Skip to main content"),
        "topbar_links": [{"title": i.get("title", ""), "url": i.get("url", "")} for i in (g("topbar", "links", default=[]) or [])],
        "nav_items": [{"title": i["title"], "url": i["url"]} for i in nav.get("main", [])],
        "topics_page": "topics",
        "nav_label": nav.get("label", "Site pages"),
        "menu_button_label": nav.get("menu_button_label", "Menu"),
        "home_label": nav.get("home_label", "Home"),
        "quick_exit_enabled": g("quick_exit", "enabled", default=True),
        "quick_exit_url": g("quick_exit", "url", default="https://www.google.com"),
        "quick_exit_label": g("quick_exit", "label", default="Quick Exit"),
        "quick_exit_hint": g("quick_exit", "hint", default="leave this site now"),
        "search_enabled": g("search", "enabled", default=True),
        "search_label": g("search", "label", default="Search this site"),
        "home_headline": "\n".join(g("home", "headline", default=[])),
        "home_hero_image": site_url(g("home", "hero_image")),
        "home_hero_text": g("home", "hero_text"),
        "home_hero_button": g("home", "hero_button_label"),
        "home_hero_button_url": g("home", "hero_button_url", default="/topics/"),
        "home_begin_eyebrow": g("home", "begin_eyebrow"),
        "home_begin_title": g("home", "begin_title", default="Find a place to begin."),
        "home_welcome_eyebrow": g("home", "welcome_eyebrow"),
        "home_welcome_title": g("home", "welcome_title", default="Welcome"),
        "home_video_url": g("home", "video_embed_url"),
        "home_video_title": g("home", "video_title"),
        "home_welcome_text": md(g("home", "welcome_text")),
        "home_topics_eyebrow": g("home", "topics_eyebrow"),
        "home_topics_title": g("home", "topics_title", default="Research Topics"),
        "home_topic_buttons": int(g("home", "topic_buttons", default=3)),
        "home_view_all": g("home", "view_all_label", default="View All Topics"),
        "home_ask_eyebrow": g("home", "ask_eyebrow"),
        "home_ask_title": g("home", "ask_title", default="Ask Us"),
        "home_ask_text": md(g("home", "ask_text")),
        "home_explore_eyebrow": g("home", "explore_eyebrow"),
        "home_explore_title": g("home", "explore_title", default="Explore legal information."),
        "home_explore_card_eyebrow": g("home", "explore_card_eyebrow"),
        "home_explore_link": g("home", "explore_link_label", default="Explore"),
        "home_explore_cards": "\n".join(
            " | ".join(x for x in (str(c.get("title", "")), str(c.get("url", "")), site_url(c.get("image"))) if x)
            for c in (g("home", "explore_cards", default=[]) or [])),
        "home_connect_eyebrow": g("home", "connect_eyebrow"),
        "home_connect_title": g("home", "connect_title"),
        "home_connect_text": md(g("home", "connect_text")),
        "home_connect_image": site_url(g("home", "connect_image")),
        "home_connect_image_alt": g("home", "connect_image_alt"),
        "sidebar_enabled": g("sidebar", "enabled", default=True),
        "sidebar_label": g("sidebar", "label", default="More help"),
        "related_title": g("sidebar", "related_title", default="Related Pages"),
        "ask_enabled": g("sidebar", "ask_librarian", "enabled", default=True),
        "ask_title": g("sidebar", "ask_librarian", "title", default="Ask a Librarian"),
        "ask_text": md(g("sidebar", "ask_librarian", "text")),
        "disclaimer_enabled": g("sidebar", "disclaimer", "enabled", default=True),
        "disclaimer_title": g("sidebar", "disclaimer", "title", default="Disclaimer"),
        "disclaimer_text": md(g("sidebar", "disclaimer", "text")),
        "subpages_heading": g("subpages_heading", default="In this section"),
        "subpages_overview_label": g("subpages_overview_label", default="Overview:"),
        "subpages_open": bool(g("subpages_open", default=False)),
        "details_enabled": g("page_details", "enabled", default=True),
        "details_updated": g("page_details", "updated_label", default="Last Updated:"),
        "details_date_format": strftime_to_php(g("page_details", "date_format", default="%B %-d, %Y")),
        "details_show_url": g("page_details", "show_url", default=True),
        "details_show_print": g("page_details", "show_print", default=True),
        "details_print_label": g("page_details", "print_label", default="Print Page"),
        "glossary_intro": md(glossary.get("intro", "")),
        "footer_unit": g("footer", "unit"),
        "footer_unit_url": g("footer", "unit_url"),
        "footer_address": str(g("footer", "address")).strip(),
        "footer_email": g("footer", "email"),
        "footer_phone": g("footer", "phone"),
        "footer_image": site_url(g("footer", "image")),
        "footer_lines": "".join("<p>%s</p>" % md(line, inline=True) for line in g("footer", "lines", default=[])),
    }
    for item in nav.get("main", []):
        if item.get("featured_topics") and item.get("view_all_label"):
            out["view_all_label"] = item["view_all_label"]
    links = []
    for link in g("footer", "links", default=[]):
        url = link.get("url", "")
        if url.startswith("/docs"):
            if not docs_url:
                continue
            url = docs_url
        links.append({"title": link.get("title", ""), "url": url})
    out["footer_links"] = links

    terms = []
    for t in glossary.get("terms", []):
        terms.append({
            "term": t["term"],
            "definition": wrap("paragraph", "<p>%s</p>" % md(t.get("definition", ""), inline=True)),
            "see_also": t.get("see_also") or [],
        })
    return out, terms, [str(x) for x in nav.get("featured_topics", [])]


# --------------------------------------------------------------------------- theme.json

COLOR_NAMES = {
    "page_bg": "Page background", "text": "Body text", "heading": "Headings", "muted_text": "Muted text",
    "link": "Links", "link_hover": "Link hover", "rule": "Divider lines", "accent": "Accent",
    "accent_text": "Text on accent", "tint": "Tint", "tint_text": "Text on tint", "tint_link": "Links on tint",
    "masthead_bg": "Masthead background", "masthead_text": "Masthead text", "nav_bg": "Navigation bar",
    "nav_text": "Navigation text", "nav_active": "Navigation active", "search_bg": "Search box",
    "search_border": "Search box border", "search_text": "Search box text", "menu_bg": "Dropdown background",
    "menu_text": "Dropdown text", "menu_hover_bg": "Dropdown hover", "menu_border": "Dropdown border",
    "hero_bg": "Hero background", "card_bg": "Card background", "card_text": "Card text",
    "card_accent": "Card accent", "footer_bg": "Footer background", "footer_text": "Footer text",
    "footer_link": "Footer links", "focus": "Focus outline", "focus_on_dark": "Focus outline on dark",
    "quick_exit_bg": "Quick Exit background", "quick_exit_text": "Quick Exit text",
    "prompt_bg": "Writing prompt background", "prompt_border": "Writing prompt border",
}


def theme_json(root):
    t = yaml.safe_load(open(os.path.join(root, "_data", "theme.yml"), encoding="utf-8")) or {}
    colors = t.get("colors", {})
    palette, slug_for_hex, custom = [], {}, {}
    for key, value in colors.items():
        value = str(value)
        name = key.replace("_", "-")
        if re.match(r"^#[0-9A-Fa-f]{3,8}$", value):
            hx = value.upper()
            if hx not in slug_for_hex:
                slug_for_hex[hx] = name
                palette.append({"slug": name, "name": COLOR_NAMES.get(key, key.replace("_", " ").capitalize()), "color": hx})
            custom[name] = "var(--wp--preset--color--%s)" % slug_for_hex[hx]
        else:
            custom[name] = value
    layout = t.get("layout", {})
    custom.update({
        "ui-transform": t.get("ui_text_transform", "uppercase"),
        "list-style": t.get("list_style", "disc"),
        "content-width": layout.get("content_width", "1140px"),
        "sidebar-width": layout.get("sidebar_width", "300px"),
    })

    files_by_family = {}
    for f in t.get("font_files", []):
        files_by_family.setdefault(f["family"], []).append(f)
    families = []
    for slug, label in (("body", "Body"), ("heading", "Headings"), ("ui", "Menus and buttons"), ("hero", "Home page headline")):
        stack = t.get("fonts", {}).get(slug, "sans-serif")
        first = stack.split(",")[0].strip().strip('"').strip("'")
        fam = {"slug": slug, "name": label, "fontFamily": stack}
        faces = [{
            "fontFamily": first,
            "fontWeight": str(f.get("weight", "400")),
            "fontStyle": f.get("style", "normal"),
            "fontDisplay": "swap",
            "src": ["file:./assets/fonts/" + f["file"]],
        } for f in files_by_family.get(first, [])]
        # Each font file is listed once, on the first family that uses it.
        if faces and not any(ff.get("fontFace") and ff["fontFace"][0]["fontFamily"] == first for ff in families):
            fam["fontFace"] = faces
        families.append(fam)

    var = lambda kind, slug: "var(--wp--preset--%s--%s)" % (kind, slug)
    return {
        "$schema": "https://schemas.wp.org/wp/6.6/theme.json",
        "version": 3,
        "settings": {
            "appearanceTools": False,
            "color": {"palette": palette, "defaultPalette": False, "defaultGradients": False, "defaultDuotone": False, "custom": True},
            "typography": {"fontFamilies": families, "defaultFontSizes": False, "fluid": False, "customFontSize": True},
            "spacing": {"blockGap": None},
            "custom": {"pll": custom},
        },
        "styles": {
            "color": {"background": custom["page-bg"], "text": custom["text"]},
            "typography": {"fontFamily": var("font-family", "body"), "fontSize": "17px", "lineHeight": "1.6"},
            "elements": {
                "link": {"color": {"text": custom["link"]}, ":hover": {"color": {"text": custom["link-hover"]}}},
                "heading": {"color": {"text": custom["heading"]}, "typography": {"fontFamily": var("font-family", "heading"), "fontWeight": "700", "lineHeight": "1.15"}},
            },
        },
        "templateParts": [
            {"name": "header", "title": "Header", "area": "header"},
            {"name": "footer", "title": "Footer", "area": "footer"},
        ],
    }


# --------------------------------------------------------------------------- main

def main():
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("--root", default=".", help="the site's top folder (default: this folder)")
    ap.add_argument("--site", default="_site", help="the built site (default: _site)")
    ap.add_argument("--docs-url", default="", help="where the footer's Documentation link should go; leave empty to drop it")
    args = ap.parse_args()

    root = os.path.abspath(args.root)
    site_dir = os.path.join(root, args.site) if not os.path.isabs(args.site) else args.site
    if not os.path.isdir(site_dir):
        sys.exit("No built site in %s. Run: bundle exec jekyll build" % site_dir)
    config = yaml.safe_load(open(os.path.join(root, "_config.yml"), encoding="utf-8")) or {}

    opts, terms, featured = settings(root, args.docs_url)
    if not str(config.get("url", "")).strip():
        opts["details_show_url"] = False  # the Jekyll site hides the URL when it has no url
    pages = collect_pages(root, site_dir, featured)
    data = {
        "format": "pll-import",
        "version": 1,
        "generated": datetime.date.today().isoformat(),
        "site": {"name": config.get("title", ""), "description": config.get("description", "")},
        "front_page": "home",
        "settings": opts,
        "pages": sorted(pages, key=lambda p: (p["path"].count("/"), p["path"])),
        "terms": terms,
    }

    import_dir = os.path.join(root, "wp-theme", "import")
    theme_dir = os.path.join(root, "wp-theme", "wp-content", "themes", "pll")
    os.makedirs(import_dir, exist_ok=True)
    with open(os.path.join(import_dir, "pll-site.json"), "w", encoding="utf-8") as f:
        json.dump(data, f, ensure_ascii=False, indent=1)
        f.write("\n")
    if os.path.isdir(theme_dir):
        with open(os.path.join(theme_dir, "theme.json"), "w", encoding="utf-8") as f:
            json.dump(theme_json(root), f, ensure_ascii=False, indent="\t")
            f.write("\n")
    print("Wrote %d pages and %d legal terms to wp-theme/import/pll-site.json" % (len(pages), len(terms)))
    if os.path.isdir(theme_dir):
        print("Wrote wp-theme/wp-content/themes/pll/theme.json")


if __name__ == "__main__":
    main()
