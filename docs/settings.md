---
title: Change the settings
summary: Change the site name, contact details, footer, sidebar, home page, menus, and features.
---

Most settings are in the `_data` folder. Each setting has a default. If you delete a setting, the site uses the default, so a missing setting does not break the site.

The files use YAML. Follow these rules:

- Keep the spaces at the start of each line. Use spaces, not tabs.
- If a value contains a colon followed by a space (`: `), or starts with `[`, `{`, `*`, `&`, `!`, `%`, `@`, or a quotation mark, put the whole value in double quotation marks.
- A line that starts with `#` is a comment. The site ignores it.
- For text that has more than one line, type `|` after the colon. Then put the text on the next lines, indented by two more spaces.

## Site title and address (`_config.yml`)

| Setting | What it does |
| --- | --- |
| `title` | The site name in the masthead and in browser tabs |
| `description` | A short description for search engines |
| `url` | The server address, such as `https://example.org`. No slash at the end. |
| `baseurl` | The folder the site is in on that server, such as `/pll-static-pub`. Use `""` if the site is at the top level. |

Stop and restart `bundle exec jekyll serve` after you change `_config.yml`.

## Site settings (`_data/site.yml`)

| Group | Settings |
| --- | --- |
| `signature` | A logo or signature in the masthead: `image` (path to the file), `alt` (a text description), `link`, and `height` |
| `favicon`, `apple_touch_icon` | The small icon in the browser tab |
| `noindex` | `true` asks search engines not to list the site. Use it for test sites. |
| `topbar` | The dark bar above the masthead: `links` is a list of links, each with a `title` and a `url`. Leave it empty to hide the bar. |
| `quick_exit` | The Quick Exit button: `enabled`, `url` (where it goes), `label`, and `hint` (extra words for screen readers). It is a round button in the bottom right corner of the window, and it stays there as the page scrolls. |
| `search` | `enabled`, the `label` in the search box, and `include_docs` (`false` leaves these docs out of search results) |
| `home` | The home page. See "The home page" below. |
| `sidebar` | The left column on topic pages: `ask_librarian` and `disclaimer` (each has `enabled`, `title`, and `text`), and `related_title` |
| `subpages_heading`, `subpages_open` | The "In this section" list |
| `page_details` | The "Last Updated" bar: labels, `date_format`, and whether to show the page's URL (`show_url`) and the Print Page button (`show_print`) |
| `footer` | `unit` and `unit_url` (who owns the site), `address`, `email`, `phone`, `image` (an optional photo behind the address), `lines` (text such as copyright notices), and `links` |

### The Quick Exit button

The Quick Exit button helps a person leave the site fast, for example if someone who could hurt them walks in. When a person selects it, the Quick Exit page (Google by default) opens in the same tab and replaces the current page, so the Back button does not return to that page. The site cannot clear the browser history: pages the person opened earlier in the same tab are still behind the Back button, and every page is still in the history list. Tell readers about private browsing on your safety pages.

### The home page

The home page has up to five parts, from top to bottom. Each small label above a heading (an "eyebrow") is optional. Set it to `""` to hide it.

| Part | Settings in `home` |
| --- | --- |
| Photo and headline | `hero_image`, the `headline` lines, `hero_text` (one or two sentences), and the button: `hero_button_label` and `hero_button_url` |
| Three cards | `begin_eyebrow` and `begin_title` for the section. Welcome card: `welcome_eyebrow`, `welcome_title`, `welcome_text`, `video_embed_url`. Research Topics card: `topics_eyebrow`, `topics_title`, `topic_buttons` (how many featured topics to show as buttons, A to Z), `view_all_label`. Ask Us card: `ask_eyebrow`, `ask_title`, `ask_text`. |
| Link tiles | `explore_eyebrow`, `explore_title`, `explore_card_eyebrow`, `explore_link_label`, and `explore_cards`: a list of tiles, each with a `title`, a `url`, and an optional `image`. Delete `explore_cards` to hide this part. |
| Contact section | `connect_eyebrow`, `connect_title`, `connect_text`, `connect_image`, and `connect_image_alt`. It shows when `connect_title` has text. With no `connect_text`, it repeats `ask_text`. |
| Your own text | Anything you write in `index.md`, below the front matter |

Photos on tiles are decoration, so they have no text description. Use photos that are about 800 pixels wide for tiles, and at least 1600 pixels wide for the hero and the footer.

### The home page video

To show a video on the home page, set `video_embed_url` to the video's embed address, such as `https://www.youtube-nocookie.com/embed/VIDEO-ID`, and set `video_title` to a short description. The video must have captions.

## The menu bar

The menu bar is set in `_data/navigation.yml`.

Each item in `main` has a `title` and a `url`. To give an item a dropdown menu, add one of these:

| Setting | What the dropdown shows |
| --- | --- |
| `children_from: /topics/how-do-i/` | The pages one level below that page, automatically |
| `featured_topics: true` | The topics listed in `featured_topics`, then a "View all topics" link |
| `children:` | A list that you write, each item with a `title` and a `url`. The menu shows them in alphabetical order. |

`featured_topics` is a list of topic folder names from `_topics`, such as `family-law`. The menu and the home page show them in alphabetical order by title. The home page shows the first three as buttons (set `topic_buttons` in `_data/site.yml` to change how many).

## Brand files (`assets/brand/`)

Put your logo, favicon, and home page photo in `assets/brand/`. Then type their paths in `_data/site.yml`, such as `/assets/brand/logo.svg`. The site adds the `baseurl` for you.
