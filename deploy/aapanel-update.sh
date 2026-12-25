#!/usr/bin/env bash
set -e

echo "=================================================================="
echo " AHMAD AZKY MUZAKI PORTFOLIO CMS - AAPANEL SAFE UPDATE"
echo "=================================================================="

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$PROJECT_DIR"

PHP_BIN=""
for ver in 83 82 81 80; do
  if [ -x "/www/server/php/${ver}/bin/php" ]; then
    PHP_BIN="/www/server/php/${ver}/bin/php"
    break
  fi
done
[ -z "$PHP_BIN" ] && PHP_BIN="$(command -v php)"

COMPOSER_BIN="$(command -v composer || echo "$PROJECT_DIR/composer.phar")"

git pull origin main
"$PHP_BIN" "$COMPOSER_BIN" install --no-dev --optimize-autoloader --no-interaction
"$PHP_BIN" artisan migrate --force
"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan config:cache
"$PHP_BIN" artisan route:cache
"$PHP_BIN" artisan view:cache

if id "www" >/dev/null 2>&1; then
  chown -R www:www "$PROJECT_DIR/storage" "$PROJECT_DIR/bootstrap/cache"
fi

echo "Update completed cleanly."
