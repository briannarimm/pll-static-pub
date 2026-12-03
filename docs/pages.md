---
title: Write and edit pages
summary: Add topics, edit text, set related pages, and edit the glossary.
---

## Where the pages are

The legal information pages are in the `_topics` folder. Each page is a text file that ends in `.md` (Markdown).

The folders set the web address and the menu structure:

| File | Web address |
| --- | --- |
| `_topics/family-law.md` | `/topics/family-law/` |
| `_topics/family-law/divorce.md` | `/topics/family-law/divorce/` |
| `_topics/family-law/child-support/modifying-child-support.md` | `/topics/family-law/child-support/modifying-child-support/` |

A page lists the pages one level below it automatically, under "In this section." A page that has its own sub-pages shows as a group that opens and closes.

Every list on the site is in alphabetical order by title: the "In this section" lists, the dropdown menus, the Research Topics page, and the documentation menu. To move a page in a list, change its title.

## The parts of a page

Each page starts with **front matter**: settings between two lines of three dashes. The page text comes after it.

```
---
title: "Modifying child support"
summary: "How to ask the court to change a child support order."
last_updated: 2026-12-02
related:
  - title: "Enforcing and collecting child support"
    url: /topics/family-law/child-support/enforcing-and-collecting-child-support/
  - title: "Child support calculator (state court website)"
    url: https://www.example.gov/child-support
---

## Overview

Write the page text here.
```

| Setting | What it does | Required? |
| --- | --- | --- |
| `title` | The page heading, and the name in menus and lists | Yes |
| `summary` | One sentence under the heading. Also shows in search results and on the Research Topics page. | Recommended |
| `last_updated` | The date in the "Last Updated" bar. Use the format YYYY-MM-DD. Change it each time you check or edit the page. | Recommended |
| `related` | The links under "Related Pages" in the sidebar. See below. | No |
| `nav_title` | A shorter name for menus and breadcrumbs. Lists still sort by `title`. | No |
| `sidebar: false` | Hides the sidebar on this page | No |
| `subpages: false` | Hides the "In this section" list | No |
| `subpages_open: true` | Opens all the groups in the "In this section" list | No |
| `show_summary: false` | Hides the summary under the heading | No |
| `search_exclude: true` | Leaves the page out of search results | No |
| `source_models` | Pages you used as models. The site does not show these. | No |

## Related pages (the sidebar)

The "Related Pages" links come from the `related` list in each page's front matter. Each item needs a `title` and a `url`.

- For a page on this site, start the `url` with `/`, such as `/topics/housing-law/evictions/`. The site adds the folder name (`baseurl`) for you.
- For a page on another site, use the full address, starting with `https://`.
- To show no related pages, delete the `related` list. The "Related Pages" heading then does not show.

The sidebar lists the related pages in alphabetical order by title. The starter pages link to two nearby pages. Change these links when you write the page.

The "Ask a Librarian" and "Disclaimer" boxes are the same on every page. Change them in `_data/site.yml`.

## Write the text

Use Markdown:

- `## Heading` for a section heading. Do not use `#`. The page title is the only top-level heading.
- `**bold**` for bold text.
- `[link text](https://example.org)` for a link. Make the link text say where the link goes. Do not use "click here."
- `- item` for a bulleted list, and `1. item` for a numbered list.

Each starter page has a note and writing prompts. Replace the prompts with your text. Then delete the note (the line that starts with `{: .pll-stub-note}` and the line after it) and each prompt (the line that starts with `> **Writing prompt:**` and the `{: .pll-prompt}` line after it).

## Add a page

1. Copy a page that is at the same level.
2. Rename the file. Use lowercase letters, numbers, and hyphens only, such as `rent-increases.md`. The file name becomes part of the web address.
3. Change the front matter and the text.
4. To put sub-pages under the new page, make a folder with the same name (without `.md`) and put the sub-pages in it.

## Move or delete a page

When you move or delete a page, its web address changes or stops working. Search all files for the old address (for example, `/topics/family-law/divorce/`) and fix each link, including `related` lists.

## The home page and the menus

- The home page text is in `_data/site.yml`, under `home`.
- The menu bar is in `_data/navigation.yml`. See [Change the settings](settings.md#the-menu-bar).

## The glossary

The Legal Terms Defined page comes from `_data/glossary.yml`. Each entry has a `term` and a `definition`. The page sorts the terms from A to Z for you.

```
  - term: Plaintiff
    definition: The person who starts a lawsuit.
    see_also: [Defendant]
```

The starter definitions are placeholders. Replace each one before you publish.
