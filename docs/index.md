---
title: Documentation
summary: How to set up, edit, style, and publish a People's Law Library site.
---

This template builds a People's Law Library website: a public website with free legal information, organized by topic. It uses [Jekyll](https://jekyllrb.com/), a program that turns plain-text files into a website.

You do not need to know how to code to edit the pages. You need to know how to edit text files and, for some tasks, how to type commands in a terminal.

## Documentation pages

- [Accessibility](accessibility.md): keep the site usable for everyone.
- [Change the colors and fonts](design.md): make the site match your organization.
- [Change the settings](settings.md): change the site name, contact details, footer, sidebar, and menus.
- [Get started](getting-started.md): install the tools and see the site on your computer.
- [Get updates from the template](updating.md): copy improvements from this template into your own site.
- [Publish the site](publishing.md): put the site on GitHub Pages or on another web server.
- [The WordPress version](wordpress.md): set up the same site in WordPress, edit it there, and hand it off for hosting.
- [Write and edit pages](pages.md): add topics, edit text, and change the related pages in the sidebar.

## How the files are organized

| Folder or file | What it holds | Do you edit it? |
| --- | --- | --- |
| `_topics/` | The legal information pages | Yes |
| `_data/site.yml` | Contact details, footer, sidebar, home page text, and features | Yes |
| `_data/theme.yml` | Colors, fonts, and widths | Yes |
| `_data/navigation.yml` | The menu bar | Yes |
| `_data/glossary.yml` | The Legal Terms Defined page | Yes |
| `_config.yml` | Site title and address | Yes, once |
| `assets/brand/` | Your logo, favicon, and photos | Yes |
| `index.md`, `about/` | The home page and About pages | Yes |
| `docs/` | These instructions | If you want |
| `wp-theme/` | The WordPress version: theme, plugin, and import file. See [The WordPress version](wordpress.md). | Only `theme.json` and `import/` |
| `_layouts/`, `_includes/`, `_sass/`, `assets/js/`, `assets/css/`, `assets/fonts/` | The template | No. Changes here are lost when you [get updates](updating.md). |

## Licenses

- The code is under the MIT License (`LICENSE`).
- The starter text, these docs, and the glossary are dedicated to the public domain under CC0 1.0 (`LICENSE-CONTENT`). You can copy and change them with no credit.
- The fonts are under the SIL Open Font License 1.1 (`assets/fonts/OFL.txt`).
