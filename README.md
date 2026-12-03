# People's Law Library template

A free website template for a People's Law Library: a public website with free legal information, organized by topic, from a law library or legal aid organization.

**[See the demo site](https://briannarimm.github.io/pll-static-pub/)** · **[Read the documentation](https://briannarimm.github.io/pll-static-pub/docs/)**

The template uses [Jekyll](https://jekyllrb.com/). Jekyll makes a static site: a folder of plain HTML, CSS, and JavaScript files. You can host it on GitHub Pages or on any web server, with no database.

## What it includes

- Starter pages for 19 legal topics, each with an outline and writing prompts
- A left sidebar on each page: Ask a Librarian, Related Pages, and a disclaimer
- Menus and "In this section" lists that update when you add pages
- Search, with no plugins and no outside service
- A Quick Exit button
- A Legal Terms Defined (glossary) page
- Colors, fonts, and text that you change in settings files, not in code
- Built to meet WCAG 2.2 AA

## Quick start

You need Ruby 3.3 and Bundler. Ruby 4.0 does not work with the `github-pages` gem yet. See [Get started](docs/getting-started.md).

```
git clone https://github.com/briannarimm/pll-static-pub.git my-pll
cd my-pll
bundle install
bundle exec jekyll serve
```

Then open the address that the terminal shows.

Next steps:

1. [Get started](docs/getting-started.md)
2. [Write and edit pages](docs/pages.md)
3. [Change the settings](docs/settings.md)
4. [Change the colors and fonts](docs/design.md)
5. [Publish the site](docs/publishing.md)
6. [Get updates from the template](docs/updating.md)
7. [Accessibility](docs/accessibility.md)

## Credits

The topic outline is modeled on the [Iowa People's Law Library](https://www.peopleslawiowa.org/) and the [Maryland People's Law Library](https://www.peoples-law.org/). This template is not affiliated with either site.

## Licenses

- Code: [MIT License](LICENSE)
- Starter text, glossary, and documentation: [CC0 1.0](LICENSE-CONTENT) (public domain)
- Fonts: [SIL Open Font License 1.1](assets/fonts/OFL.txt) (Open Sans, Montserrat, STIX Two Text)
