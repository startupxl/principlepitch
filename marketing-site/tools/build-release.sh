#!/usr/bin/env bash
# Build the principlepitch.com upload zip from the committed marketing-site/ folder.
# Usage (from anywhere in the repo): bash marketing-site/tools/build-release.sh
set -euo pipefail
root="$(git rev-parse --show-toplevel)"
cd "$root"
if [ -n "$(git status --porcelain -- marketing-site)" ]; then
  echo "marketing-site/ has uncommitted changes. Commit them first, so the zip matches git." >&2
  git status --short -- marketing-site >&2
  exit 1
fi
mkdir -p "Claude outputs"
out="Claude outputs/principlepitch-com-$(date +%F).zip"
git archive --format=zip -o "$out" HEAD:marketing-site
echo "Built $out ($(du -h "$out" | cut -f1)) from $(git rev-parse --short HEAD)"
