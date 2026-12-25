#!/usr/bin/env bash
set -e

echo "=================================================================="
echo " AHMAD AZKY MUZAKI PORTFOLIO CMS - FIRST-TIME AAPANEL BOOTSTRAP"
echo "=================================================================="

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
PROJECT_DIR="$(cd "$SCRIPT_DIR/.." && pwd)"
cd "$PROJECT_DIR"

if [ -f "$PROJECT_DIR/storage/installed.lock" ]; then
  echo "[NOTICE] Installation lock already exists (storage/installed.lock)."
  echo "To update an already installed site, run: bash deploy/aapanel-update.sh"
  exit 0
fi

# 1. Detect healthy aaPanel PHP CLI binary (supports PHP_VER=82 override)
PHP_BIN=""
WARN_PHP_BIN=""
FALLBACK_PHP=""

if [ -n "${PHP_VER:-}" ] && [ -x "/www/server/php/${PHP_VER}/bin/php" ]; then
  VER_LIST="${PHP_VER}"
else
  VER_LIST="83 82 81 80"
fi

for ver in $VER_LIST; do
  candidate="/www/server/php/${ver}/bin/php"
  if [ -x "$candidate" ]; then
    [ -z "$FALLBACK_PHP" ] && FALLBACK_PHP="$candidate"
    STARTUP_ERR="$("$candidate" -r "echo 'ok';" 2>&1 >/dev/null || true)"
    if "$candidate" -r "exit((extension_loaded('pdo_mysql') && extension_loaded('openssl') && extension_loaded('mbstring') && extension_loaded('fileinfo')) ? 0 : 1);" 2>/dev/null; then
      if [ -z "$STARTUP_ERR" ]; then
        PHP_BIN="$candidate"
        break
      elif [ -z "$WARN_PHP_BIN" ]; then
        WARN_PHP_BIN="$candidate"
      fi
    fi
  fi
done

if [ -z "$PHP_BIN" ]; then
  if [ -n "$WARN_PHP_BIN" ]; then
    PHP_BIN="$WARN_PHP_BIN"
  elif [ -n "$FALLBACK_PHP" ]; then
    PHP_BIN="$FALLBACK_PHP"
  elif command -v php >/dev/null 2>&1; then
    PHP_BIN="$(command -v php)"
  else
    echo "[ERROR] PHP 8.0+ binary not found. Install PHP 8.2 or 8.3 in aaPanel App Store."
    exit 1
  fi
fi

PHP_VERSION_STR="$("$PHP_BIN" -r 'echo PHP_VERSION;' 2>/dev/null)"
echo "[1/6] Using PHP binary: $PHP_BIN ($PHP_VERSION_STR)"

MISSING_EXT="$("$PHP_BIN" -r '
  $req = ["pdo_mysql", "openssl", "mbstring", "fileinfo", "xml"];
  $miss = [];
  foreach ($req as $e) { if (!extension_loaded($e)) $miss[] = $e; }
  echo implode(", ", $miss);
' 2>/dev/null || true)"

if [ -n "$MISSING_EXT" ]; then
  echo "------------------------------------------------------------------"
  echo "[ERROR] Selected PHP ($PHP_BIN) is missing required extensions:"
  echo "        $MISSING_EXT"
  echo "Fix in aaPanel:"
  echo "  - Open aaPanel > App Store > install PHP 8.2 (default config), then run:"
  echo "    PHP_VER=82 bash deploy/aapanel-install.sh"
  echo "------------------------------------------------------------------"
  exit 1
fi

# Prepend selected PHP bin folder to PATH so Composer subcommands (@php artisan) use the same PHP
export PATH="$(dirname "$PHP_BIN"):$PATH"
export COMPOSER_ALLOW_SUPERUSER=1
export COMPOSER_NO_INTERACTION=1

# 2. Unlock aaPanel public/.user.ini open_basedir trap if restricted only to /public
if [ -f "$PROJECT_DIR/public/.user.ini" ]; then
  if grep -q "/public/" "$PROJECT_DIR/public/.user.ini" 2>/dev/null; then
    echo "[2/6] Adjusting aaPanel public/.user.ini open_basedir to allow Laravel root..."
    chattr -i "$PROJECT_DIR/public/.user.ini" 2>/dev/null || true
    echo "open_basedir=${PROJECT_DIR}/:/tmp/:/proc/" > "$PROJECT_DIR/public/.user.ini"
    chattr +i "$PROJECT_DIR/public/.user.ini" 2>/dev/null || true
  else
    echo "[2/6] Existing public/.user.ini already permits project root."
  fi
else
  echo "[2/6] No restrictive public/.user.ini detected."
fi

# 3. Prepare .env from .env.example
if [ ! -f "$PROJECT_DIR/.env" ]; then
  echo "[3/6] Creating .env from .env.example..."
  cp "$PROJECT_DIR/.env.example" "$PROJECT_DIR/.env"
else
  echo "[3/6] Existing .env file found."
fi

# 4. Always use standalone composer.phar (never Ubuntu /usr/bin/composer apt wrapper)
COMPOSER_PHAR="$PROJECT_DIR/composer.phar"
if [ ! -f "$COMPOSER_PHAR" ]; then
  echo "[4/6] Downloading standalone composer.phar..."
  if command -v curl >/dev/null 2>&1; then
    curl -fsSL https://getcomposer.org/download/latest-stable/composer.phar -o "$COMPOSER_PHAR"
  elif command -v wget >/dev/null 2>&1; then
    wget -qO "$COMPOSER_PHAR" https://getcomposer.org/download/latest-stable/composer.phar
  else
    echo "[ERROR] Neither curl nor wget is installed on the OS to download composer.phar."
    exit 1
  fi
fi

echo "[4/6] Installing PHP dependencies via standalone composer.phar..."
"$PHP_BIN" "$COMPOSER_PHAR" install --no-dev --optimize-autoloader --no-interaction

# 5. Generate APP_KEY & Create OS Storage Symlink
if ! grep -q "^APP_KEY=base64:" "$PROJECT_DIR/.env"; then
  echo "[5/6] Generating Laravel APP_KEY..."
  "$PHP_BIN" artisan key:generate --force --ansi
else
  echo "[5/6] APP_KEY already present in .env."
fi

mkdir -p "$PROJECT_DIR/storage/app/public/media"
mkdir -p "$PROJECT_DIR/storage/app/backups"
mkdir -p "$PROJECT_DIR/storage/framework/cache/data"
mkdir -p "$PROJECT_DIR/storage/framework/sessions"
mkdir -p "$PROJECT_DIR/storage/framework/views"
mkdir -p "$PROJECT_DIR/bootstrap/cache"

ln -sfn "$PROJECT_DIR/storage/app/public" "$PROJECT_DIR/public/storage"

# 6. Set aaPanel www:www Ownership & Permissions
echo "[6/6] Setting file ownership (www:www) and writable permissions..."
chmod 755 "$PROJECT_DIR" "$PROJECT_DIR/public"

if id "www" >/dev/null 2>&1; then
  chown -R www:www "$PROJECT_DIR/storage" "$PROJECT_DIR/bootstrap/cache" "$PROJECT_DIR/.env"
  chown -h www:www "$PROJECT_DIR/public/storage" 2>/dev/null || true
elif id "www-data" >/dev/null 2>&1; then
  chown -R www-data:www-data "$PROJECT_DIR/storage" "$PROJECT_DIR/bootstrap/cache" "$PROJECT_DIR/.env"
  chown -h www-data:www-data "$PROJECT_DIR/public/storage" 2>/dev/null || true
fi

chmod -R 775 "$PROJECT_DIR/storage" "$PROJECT_DIR/bootstrap/cache"
chmod 664 "$PROJECT_DIR/.env"

"$PHP_BIN" artisan config:clear 2>/dev/null || true
"$PHP_BIN" artisan view:clear 2>/dev/null || true

DOMAIN_GUESS="$(basename "$PROJECT_DIR")"

echo "=================================================================="
echo " BOOTSTRAP COMPLETED!"
echo " Active CLI PHP : $PHP_BIN ($PHP_VERSION_STR)"
echo " Next Step (Runs ONCE only):"
echo "   1. In aaPanel > Website > ${DOMAIN_GUESS} > Site directory:"
echo "      - Uncheck Anti-XSS attack (open_basedir)"
echo "      - Set Running directory to /public and Save"
echo "   2. In aaPanel > Website > ${DOMAIN_GUESS} > URL rewrite:"
echo "      - Choose 'laravel5' and Save"
echo "   3. Open https://${DOMAIN_GUESS}/install in your browser"
echo "      to connect MySQL, create your Admin account, and lock /install."
echo "=================================================================="
