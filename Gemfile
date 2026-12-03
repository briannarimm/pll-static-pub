source "https://rubygems.org"

# The github-pages gem uses the same Jekyll version and plugins as GitHub Pages.
# It needs Ruby 3.x. Ruby 4.0 does not work yet. See docs/getting-started.md.
gem "github-pages", "~> 233", group: :jekyll_plugins

# Needed by "jekyll serve" on Ruby 3.0 and later.
gem "webrick"

# Windows only.
platforms :mingw, :x64_mingw, :mswin, :jruby do
  gem "tzinfo", ">= 1", "< 3"
  gem "tzinfo-data"
end
gem "wdm", "~> 0.1", :platforms => [:mingw, :x64_mingw, :mswin]
