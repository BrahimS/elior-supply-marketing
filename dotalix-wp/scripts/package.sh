#!/usr/bin/env bash
# Package theme + mu-plugin and export the database with production URLs.
set -euo pipefail

cd "$(dirname "$0")/.."
LOCAL_URL="${LOCAL_URL:-http://localhost:8888/dotalix}"
PROD_URL="${PROD_URL:-https://dotalix.fr}"
WP="${WP:-wp}"
STAMP="$(date +%Y%m%d-%H%M)"
mkdir -p build

(cd wp-content && zip -qr "../build/dotalix-code-$STAMP.zip" themes/dotalix mu-plugins/dotalix-site.php mu-plugins/dotalix-site -x '*.DS_Store')
$WP search-replace "$LOCAL_URL" "$PROD_URL" --all-tables --export="build/dotalix-db-$STAMP.sql" --quiet

echo "build/dotalix-code-$STAMP.zip"
echo "build/dotalix-db-$STAMP.sql"
