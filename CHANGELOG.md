# Changelog

This file lists the changes to the template. When a change adds a setting, the entry names the file and the setting. Each new setting has a default, so your site still works if you do not add it.

To copy template changes into your site, see [docs/updating.md](docs/updating.md).

## 1.4.1 – 2026-12-12

- **Quick Exit** is now a round button in the bottom right corner of the window. It stays there as the page scrolls. It is no longer in the top bar or the footer.
- Quick Exit opens its page in the same tab. It no longer opens a second tab as well.
- **Top bar.** The bar now holds only the organization links and scrolls away with the page. With no links, there is no bar.
- **Page details bar.** The page's URL now shows even when `url` in `_config.yml` is empty. `page_details.show_url: false` still hides it.
- WordPress: theme and plugin are version 1.1.1. The import file now turns on **Show the page URL**.

## 1.4.0 – 2026-12-11

New look, modeled on missouri.edu. The Jekyll site and the WordPress theme change together.

- **Top bar.** A dark bar above the masthead holds optional organization links (`topbar.links` in `_data/site.yml`) and the Quick Exit button. The bar stays at the top of the window, so Quick Exit is always in reach. Quick Exit also shows in the footer.
- **Masthead.** The signature or logo, the site title, the menu, and the search box are now on one row. `masthead_bg` and `masthead_text` in `_data/theme.yml` color the whole row. `nav_bg` and `nav_text` now color the top bar, and `nav_active` is the bar under the current menu item.
- **Menu.** The starter menu no longer has a "Home" item. The site title goes to the home page. To take it out of your site, delete it from `main` in `_data/navigation.yml`.
- **Home page.** A full-width photo with the headline, a line of text (`home.hero_text`), and a button (`home.hero_button_label`, `home.hero_button_url`). Below it: the three cards in their own section (`home.begin_eyebrow`, `home.begin_title`, and `welcome_eyebrow`, `topics_eyebrow`, `ask_eyebrow`), link tiles (`home.explore_cards`, with an optional `image` for each), and an optional dark contact section (`home.connect_title`, `connect_text`, `connect_image`). The home page headline is now the page's `<h1>`.
- **Footer.** The address is larger, with an optional photo behind it (`footer.image`). Links and notices sit below it.
- **Type.** Menus, buttons, and labels use Open Sans. The home page headline uses STIX Two Text in bold italic. `fonts.ui` and `fonts.hero` in `_data/theme.yml` set these. The Montserrat file is still in `assets/fonts`, but `font_files` no longer lists it.
- **Sizes.** Page text is 17px, headings are larger, and `layout.content_width` is 1248px.
- `hero_overlay` is darker (`rgba(0,0,0,.6)`), so white text is readable on any photo. It also shades the footer photo.
- WordPress: the PLL Masthead block now holds the menu and search box, so the header template part has one block. A header that still has both blocks shows the menu once. **Settings → People's Law Library** has the new top bar, home page, and footer fields. Theme and plugin are version 1.1.0.

## 1.3.0 – 2026-12-03

- Added a WordPress version of the site in `wp-theme/`: the People's Law Library block theme (`wp-theme/wp-content/themes/pll/`), the PLL Core plugin (`wp-theme/wp-content/plugins/pll-core/`), and an import file with every page, legal term, and setting (`wp-theme/import/pll-site.json`). See [docs/wordpress.md](docs/wordpress.md).
- Added `scripts/jekyll-to-wordpress.py`, which makes a new import file and `theme.json` from this site.
- `_config.yml` now lists `wp-theme` under `exclude:`, and `.gitignore` keeps only the theme, plugin, and import file from `wp-theme`.
- `scripts/update-from-template.sh` now keeps your own `wp-theme/import/` folder and `theme.json`.

## 1.2.0 – 2026-12-03

- Removed the "Steps to take" section from the starter pages. Step-by-step instructions come too close to legal advice.
- Merged 18 separate "What is…", "Overview of…", and "Introduction to…" starter pages into their parent pages, under the parent's Overview heading. Links to the removed pages now go to the parent.

## 1.1.0 – 2026-12-02

- Every list is now in alphabetical order by title: "In this section" lists, dropdown menus, featured topics, the home page topic buttons, the Research Topics page, the documentation menu, Related Pages in the sidebar, footer links, and "See also" links in the glossary.
- `scripts/update-from-template.sh` now keeps your own `CNAME` file (custom domain).
- Removed the `order` front matter setting. You can delete `order:` lines from your pages. The site ignores them.

## 1.0.1 – 2026-12-02

- `Gemfile` now requires `github-pages` version 233. Bundler can no longer fall back to a very old version.
- The docs now say to use Ruby 3.3, and explain how to install it with rbenv.

## 1.0.0 – 2026-12-02

First release.

- Layouts for the home page, topic pages, search, glossary, docs, and the 404 page.
- Settings files: `_data/site.yml`, `_data/theme.yml`, `_data/navigation.yml`, and `_data/glossary.yml`.
- A left sidebar on topic pages with "Ask a Librarian", "Related Pages" (from each page's `related` front matter), and "Disclaimer".
- Automatic "In this section" lists with groups that open and close.
- Search that runs in the browser, with no plugins.
- A Quick Exit button.
- Breadcrumbs and a "Last Updated" bar.
- Starter pages for 19 topics.
- Open Sans, Montserrat, and STIX Two Text fonts, stored in the site.
- `scripts/update-from-template.sh`, to copy template updates into your site.
