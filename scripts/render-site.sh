#!/bin/sh
set -eu

export GLAM_STATIC_SITE=1
publish_dir=${1:-dist}
mkdir -p "$publish_dir"
cp -R assets "$publish_dir/"
php -d display_errors=stderr index.php > "$publish_dir/index.html"

for page in about services gallery packages contact; do
  mkdir -p "$publish_dir/$page"
  php -d display_errors=stderr "$page.php" > "$publish_dir/$page/index.html"
done
