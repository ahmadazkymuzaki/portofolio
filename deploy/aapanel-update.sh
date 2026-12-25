#!/usr/bin/env bash
set -e

echo "=================================================================="
echo " AHMAD AZKY MUZAKI PORTFOLIO CMS - AAPANEL SAFE UPDATE"
echo "=================================================================="

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
PROJECT_DIR="$(cd "$SCRIPT_DIR/.." && pwd)"
cd "$PROJECT_DIR"

PHP_BIN=""
for ver in 83 82 81 80; do
  if [ -x "/www/server/php/${ver}/bin/php" ]; then
    if "/www/server/php/${ver}/bin/php" -r "exit((extension_loaded('pdo_mysql') && extension_loaded('openssl')) ? 0 : 1);" 2>/dev/null; then
      PHP_BIN="/www/server/php/${ver}/bin/php"
      break
    fi
  fi
done
[ -z "$PHP_BIN" ] && PHP_BIN="$(command -v php)"

export PATH="$(dirname "$PHP_BIN"):$PATH"
export COMPOSER_ALLOW_SUPERUSER=1
export COMPOSER_NO_INTERACTION=1

COMPOSER_PHAR="$PROJECT_DIR/composer.phar"
if [ ! -f "$COMPOSER_PHAR" ]; then
  if command -v curl >/dev/null 2>&1; then
    curl -fsSL https://getcomposer.org/download/latest-stable/composer.phar -o "$COMPOSER_PHAR"
  else
    wget -qO "$COMPOSER_PHAR" https://getcomposer.org/download/latest-stable/composer.phar
  fi
fi

git pull origin main
"$PHP_BIN" "$COMPOSER_PHAR" install --no-dev --optimize-autoloader --no-interaction
"$PHP_BIN" artisan migrate --force
"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan config:cache
"$PHP_BIN" artisan route:cache
"$PHP_BIN" artisan view:cache

if id "www" >/dev/null 2>&1; then
  chown -R www:www "$PROJECT_DIR/storage" "$PROJECT_DIR/bootstrap/cache"
fi

echo "Update completed cleanly."
