# Changelog

This file lists the changes to the template. When a change adds a setting, the entry names the file and the setting. Each new setting has a default, so your site still works if you do not add it.

To copy template changes into your site, see [docs/updating.md](docs/updating.md).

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
