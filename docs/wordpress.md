---
title: The WordPress version
summary: Set up the WordPress version of this site, edit it, and hand it off for hosting.
---

The `wp-theme` folder holds a WordPress version of this site. It has the same pages, menus, sidebar, glossary, Quick Exit button, colors, and fonts as the Jekyll site.

The WordPress version has three parts:

| Part | Where it is | What it does |
| --- | --- | --- |
| The **People's Law Library** theme | `wp-theme/wp-content/themes/pll/` | The layout, colors, and fonts. It is a block theme. |
| The **PLL Core** plugin | `wp-theme/wp-content/plugins/pll-core/` | The site's features: settings, menus, breadcrumbs, "In this section" lists, the left sidebar, the glossary, Quick Exit, search, and the importer. |
| The import file | `wp-theme/import/pll-site.json` | Every page, every legal term, and the site settings. |

The theme and plugin need nothing else. They do not need any other plugins.

## Set up the site in WordPress Studio

These steps use [WordPress Studio](https://developer.wordpress.com/studio/), with the site's folder set to `wp-theme`.

1. Open the site's admin pages (**WP Admin** in Studio).
2. Go to **Plugins**. Find **PLL Core** and click **Activate**.
3. Go to **Appearance → Themes**. Find **People's Law Library** and click **Activate**.
4. Go to **Tools → Import PLL Content**. Choose `import/pll-site.json` and click **Import**.

The importer also does these things:

- sets the site title and tagline,
- fills in **Settings → People's Law Library**,
- makes the "Home" page the home page,
- turns on page-name URLs (**Settings → Permalinks → Post name**), so pages have the same addresses as on the Jekyll site.

You can also import from a terminal. In the `wp-theme` folder, type:

```sh
studio wp pll import import/pll-site.json
```

### Clean up

WordPress adds a few sample items to every new site. You can delete them:

- **Posts → All Posts**: "Hello world!"
- **Pages → All Pages**: "Sample Page" and the "Privacy Policy" draft.

### Add your images

Image files are not in the import file. Add them yourself:

- **Logo or signature**: upload it in **Media → Add New Media File**. Copy its **File URL**. Paste it into **Settings → People's Law Library → Signature or logo image**.
- **Home page photo**: upload it the same way, then paste its URL into **Home page → Hero photo**.
- **Other home page photos** (optional): for a link tile, add the photo's URL to the end of the tile's line in **Home page → Link tiles**, as `Title | URL | Image URL`. For the contact section, use **Home page → Contact section photo**.
- **Footer photo** (optional): paste its URL into **Footer → Photo behind the address**.
- **Favicon**: go to **Settings → General → Site Icon**.

## Where things are

| On the Jekyll site | In WordPress |
| --- | --- |
| `_topics/` pages | **Pages**. A page's place in the site is its **Parent** (in the page settings on the right). |
| `summary:` | The page's **Excerpt** (in the page settings on the right). |
| `related:`, `last_updated:`, `sidebar: false`, and the other front matter | The **People's Law Library** box under the page text. If you don't see it, open **Meta Boxes** at the bottom of the editor. |
| `_data/site.yml` | **Settings → People's Law Library** |
| `_data/navigation.yml` | **Settings → People's Law Library → Navigation bar**. To feature a topic, tick **Featured topic** on that topic's page. |
| `_data/glossary.yml` | **Legal Terms** in the admin menu |
| `_data/theme.yml` | **Appearance → Editor → Styles**, or `theme.json` in the theme folder |
| `_config.yml` title and description | **Settings → General** |

## Edit pages

Edit a page in **Pages → All Pages**. Each paragraph, heading, list, or table is a "block."

- **Writing prompts** are quote blocks with the **Writing prompt** style. To add one, add a Quote block, then choose **Writing prompt** under **Styles** in the block settings.
- **The starter-page note** is a paragraph with the **Starter-page note** style.
- **Related Pages**: in the People's Law Library box, type one link per line, like this: `Find a Lawyer | /topics/how-do-i/finding-a-lawyer/`
- **Last updated**: change the date in the People's Law Library box when you review a page.

Lists are always A to Z: the "In this section" lists, dropdown menus, featured topics, the topic list, Related Pages, footer links, and the glossary. The only list in your own order is the menu bar.

## Change the colors and fonts

Go to **Appearance → Editor → Styles**. Changes there are saved in the WordPress database, not in the theme files.

To change the theme files instead, edit `wp-theme/wp-content/themes/pll/theme.json`:

- `settings.color.palette`: the colors.
- `settings.custom.pll`: which color each part of the site uses. Each one points to a palette color.
- `settings.typography.fontFamilies`: the fonts. The font files are in the theme's `assets/fonts` folder.

Check every text color against its background. The contrast ratio must be 4.5:1 or more.

## Copy changes from the Jekyll site

If you change the Jekyll site and want the same changes in WordPress, make a new import file:

1. Install three Python packages, once: `python3 -m pip install --user pyyaml beautifulsoup4 markdown`
2. Build the Jekyll site: `bundle exec jekyll build`
3. Make the files: `python3 scripts/jekyll-to-wordpress.py`

This writes a new `wp-theme/import/pll-site.json` and a new `theme.json`. Then import the file again. To replace pages that are already in WordPress, tick **Replace pages and terms that already exist**. That deletes any changes you made to those pages in WordPress.

## What Git keeps

The `.gitignore` file keeps only these parts of `wp-theme` in Git:

- `wp-theme/wp-content/themes/pll/`
- `wp-theme/wp-content/plugins/pll-core/`
- `wp-theme/import/`

WordPress itself, the database, and uploaded images stay on your computer. Jekyll skips the `wp-theme` folder (it is listed under `exclude:` in `_config.yml`).

## Hosting

The theme and plugin are ordinary folders of code. A host puts them in `wp-content/themes/` and `wp-content/plugins/`. They do not change any files on the server, so they work on hosts that do not allow changes to files on the live site, where code is added through Git or Composer.

The pages and settings are in the WordPress database, not in the theme or plugin. To move them to the live site, do one of these:

- Run the importer on the live site with the same import file.
- Export the site from Studio and give the export to the host.

## Get updates from the template

`scripts/update-from-template.sh` copies the theme and plugin from the template, like the rest of the template files. It keeps your own `theme.json` and your own `wp-theme/import/` folder.
