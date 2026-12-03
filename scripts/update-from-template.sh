#!/bin/sh
# Copies template updates from the "upstream" remote into this site.
# Keeps this site's own files (settings, pages, docs, and brand files) as they are.
# See docs/updating.md before you use it.
set -e

BRANCH="${1:-main}"

# This site's own files. Template updates never change these.
KEEP="_config.yml _data _topics docs index.md about assets/brand README.md LICENSE LICENSE-CONTENT NOTICE CNAME wp-theme/import wp-theme/wp-content/themes/pll/theme.json"

if ! git remote get-url upstream >/dev/null 2>&1; then
  echo "There is no remote named upstream. See docs/updating.md."
  exit 1
fi
if [ -n "$(git status --porcelain)" ]; then
  echo "You have changes that are not committed. Commit them first."
  exit 1
fi

git fetch upstream

FIRST=""
if ! git merge-base HEAD "upstream/$BRANCH" >/dev/null 2>&1; then
  FIRST="--allow-unrelated-histories"
fi

if ! git merge --no-commit --no-ff $FIRST -X theirs "upstream/$BRANCH"; then
  echo "Git could not merge some files. They are listed above."
fi

for p in $KEEP; do
  if git cat-file -e "HEAD:$p" 2>/dev/null; then
    git restore --source=HEAD --staged --worktree -- "$p"
  elif git ls-files --error-unmatch "$p" >/dev/null 2>&1 || [ -e "$p" ]; then
    git rm -r -q -f --cached -- "$p" >/dev/null 2>&1 || true
    rm -rf -- "$p"
  fi
done

echo
echo "The template update is ready but not committed."
echo "1. Read CHANGELOG.md for new settings, and add them to your _data files."
echo "2. Preview the site: bundle exec jekyll serve"
echo "3. If it looks right: git commit -m \"Update from template\""
echo "   To cancel instead:  git merge --abort"
