# Changelog

This file lists the changes to the template. When a change adds a setting, the entry names the file and the setting. Each new setting has a default, so your site still works if you do not add it.

To copy template changes into your site, see [docs/updating.md](docs/updating.md).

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
