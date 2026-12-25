#!/usr/bin/env bash
set -e

echo "=================================================================="
echo " AHMAD AZKY MUZAKI PORTFOLIO CMS - AAPANEL SAFE UPDATE"
echo "=================================================================="

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
PROJECT_DIR="$(cd "$SCRIPT_DIR/.." && pwd)"
cd "$PROJECT_DIR"

PHP_BIN=""
ACTIVE_VER=""
for ver in 83 82 81 80; do
  if [ -x "/www/server/php/${ver}/bin/php" ]; then
    if "/www/server/php/${ver}/bin/php" -r "exit((extension_loaded('pdo_mysql') && extension_loaded('openssl')) ? 0 : 1);" 2>/dev/null; then
      PHP_BIN="/www/server/php/${ver}/bin/php"
      ACTIVE_VER="$ver"
      break
    fi
  fi
done
[ -z "$PHP_BIN" ] && PHP_BIN="$(command -v php)"

# Ensure aaPanel PHP upload_max_filesize >= 25M and post_max_size >= 30M for 20MB CMS uploads
if [ -n "$ACTIVE_VER" ] && [ -f "/www/server/php/${ACTIVE_VER}/etc/php.ini" ]; then
  PHP_INI="/www/server/php/${ACTIVE_VER}/etc/php.ini"
  NEEDS_RELOAD="$("$PHP_BIN" -r '
    $toBytes = function($val) {
      $val = trim($val);
      $last = strtolower($val[strlen($val)-1] ?? "");
      $num = (int)$val;
      if ($last === "g") return $num * 1073741824;
      if ($last === "m") return $num * 1048576;
      if ($last === "k") return $num * 1024;
      return $num;
    };
    echo ($toBytes(ini_get("upload_max_filesize")) < 20971520 || $toBytes(ini_get("post_max_size")) < 25165824) ? "yes" : "no";
  ' 2>/dev/null || echo "no")"

  if [ "$NEEDS_RELOAD" = "yes" ]; then
    echo "Raising PHP ${ACTIVE_VER} upload_max_filesize to 25M and post_max_size to 30M..."
    sed -i 's/^\s*upload_max_filesize\s*=.*/upload_max_filesize = 25M/' "$PHP_INI"
    sed -i 's/^\s*post_max_size\s*=.*/post_max_size = 30M/' "$PHP_INI"
    if [ -x "/etc/init.d/php-fpm-${ACTIVE_VER}" ]; then
      "/etc/init.d/php-fpm-${ACTIVE_VER}" reload || true
    fi
  fi
fi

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
"$PHP_BIN" artisan media:optimize || echo "[WARN] Photo optimization skipped, original photos are still served."
"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan config:cache
"$PHP_BIN" artisan route:cache
"$PHP_BIN" artisan view:cache

if id "www" >/dev/null 2>&1; then
  chown -R www:www "$PROJECT_DIR/storage" "$PROJECT_DIR/bootstrap/cache"
fi

echo "Update completed cleanly."
