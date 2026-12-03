---
title: Get started
order: 2
summary: Install the tools and see the site on your computer.
---

## What you need

- **Ruby 3.3.** GitHub Pages builds sites with Ruby 3.3. Ruby 4.0 does not work with the `github-pages` gem yet. See [Install Ruby 3.3](#install-ruby-33) below.
- **Bundler**, which installs the other parts. After you install Ruby, run `gem install bundler`.
- **Git**, to copy the template and save versions of your work.
- A text editor, such as [Visual Studio Code](https://code.visualstudio.com/).

## Make your own copy

1. On GitHub, open the template repository and select **Use this template**, or fork it. You can also download it as a ZIP file.
2. Copy your new repository to your computer with `git clone`.

## Install Ruby 3.3

Your computer may already have a different version of Ruby. A version manager lets you use Ruby 3.3 for this site and keep your other version for other work.

On a Mac, with [Homebrew](https://brew.sh/):

1. Install rbenv, the version manager:

   ```
   brew install rbenv
   rbenv init
   ```

2. Close the terminal and open a new one.
3. Install Ruby 3.3. To see the newest 3.3 version, run `rbenv install --list`. Then install it, for example:

   ```
   rbenv install 3.3.10
   ```

4. In the site folder, choose that version for this folder only:

   ```
   rbenv local 3.3.10
   ```

   This makes a `.ruby-version` file. rbenv uses it whenever you are in this folder.

5. Check: `ruby -v` must show 3.3. Then run `gem install bundler`.

On Windows, install Ruby 3.3 "with Devkit" from [RubyInstaller](https://rubyinstaller.org/).

If `bundle install` tries to install `github-pages` version 15 or `jekyll` version 1.4, you are using the wrong Ruby version. Stop it with Ctrl+C and check `ruby -v`.

## See the site on your computer

1. Open a terminal in the site folder.
2. Install the parts the site needs. You only do this once, and again if `Gemfile` changes:

   ```
   bundle install
   ```

3. Start the preview:

   ```
   bundle exec jekyll serve
   ```

4. Open the address that the terminal shows, such as `http://127.0.0.1:4000/pll-static-pub/`.
5. When you save a file, the preview updates in a few seconds. Reload the page to see the change. If you change `_config.yml`, stop the preview (press Ctrl+C) and start it again.

## Make the site yours

Do these steps in this order:

1. In `_config.yml`, change `title`, `description`, `url`, and `baseurl`. See [Publish the site](publishing.md) for what to put in `url` and `baseurl`.
2. In `_data/site.yml`, change the contact details, the footer, and the home page text. See [Change the settings](settings.md).
3. In `_data/theme.yml`, change the colors. See [Change the colors and fonts](design.md).
4. Replace `[State]` in the starter pages with the name of your state. Most editors can do this in all files at once ("Find in files").
5. Write your pages. See [Write and edit pages](pages.md).
