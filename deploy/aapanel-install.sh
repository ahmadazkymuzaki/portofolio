#!/usr/bin/env bash
set -e

echo "=================================================================="
echo " AHMAD AZKY MUZAKI PORTFOLIO CMS - FIRST-TIME AAPANEL BOOTSTRAP"
echo "=================================================================="

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$PROJECT_DIR"

if [ -f "$PROJECT_DIR/storage/installed.lock" ]; then
  echo "[NOTICE] Installation lock already exists (storage/installed.lock)."
  echo "To update an already installed site, run: bash deploy/aapanel-update.sh"
  exit 0
fi

# 1. Detect aaPanel PHP CLI binary (PHP 8.3 / 8.2 / 8.1 / 8.0)
PHP_BIN=""
for ver in 83 82 81 80; do
  if [ -x "/www/server/php/${ver}/bin/php" ]; then
    PHP_BIN="/www/server/php/${ver}/bin/php"
    break
  fi
done

if [ -z "$PHP_BIN" ]; then
  if command -v php >/dev/null 2>&1; then
    PHP_BIN="$(command -v php)"
  else
    echo "[ERROR] PHP 8.0+ binary not found. Install PHP 8.1 or 8.2 in aaPanel App Store."
    exit 1
  fi
fi

echo "[1/6] Using PHP binary: $PHP_BIN ($($PHP_BIN -r 'echo PHP_VERSION;'))"

# 2. Unlock aaPanel public/.user.ini open_basedir trap if restricted only to /public
if [ -f "$PROJECT_DIR/public/.user.ini" ]; then
  if grep -q "/public/" "$PROJECT_DIR/public/.user.ini" 2>/dev/null; then
    echo "[2/6] Adjusting aaPanel public/.user.ini open_basedir to allow Laravel root..."
    chattr -i "$PROJECT_DIR/public/.user.ini" 2>/dev/null || true
    echo "open_basedir=${PROJECT_DIR}/:/tmp/:/proc/" > "$PROJECT_DIR/public/.user.ini"
    chattr +i "$PROJECT_DIR/public/.user.ini" 2>/dev/null || true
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

# 4. Run Composer Install
COMPOSER_BIN=""
if command -v composer >/dev/null 2>&1; then
  COMPOSER_BIN="$(command -v composer)"
elif [ -f "/usr/bin/composer" ]; then
  COMPOSER_BIN="/usr/bin/composer"
else
  echo "Downloading composer.phar locally..."
  curl -sS https://getcomposer.org/installer | "$PHP_BIN"
  COMPOSER_BIN="$PROJECT_DIR/composer.phar"
fi

echo "[4/6] Installing PHP dependencies via Composer..."
"$PHP_BIN" "$COMPOSER_BIN" install --no-dev --optimize-autoloader --no-interaction

# 5. Generate APP_KEY & Create OS Storage Symlink (bypasses aaPanel PHP symlink() disable)
if ! grep -q "^APP_KEY=base64:" "$PROJECT_DIR/.env"; then
  echo "[5/6] Generating Laravel APP_KEY..."
  "$PHP_BIN" artisan key:generate --force --ansi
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
if id "www" >/dev/null 2>&1; then
  chown -R www:www "$PROJECT_DIR/storage" "$PROJECT_DIR/bootstrap/cache" "$PROJECT_DIR/.env" "$PROJECT_DIR/public/storage"
elif id "www-data" >/dev/null 2>&1; then
  chown -R www-data:www-data "$PROJECT_DIR/storage" "$PROJECT_DIR/bootstrap/cache" "$PROJECT_DIR/.env" "$PROJECT_DIR/public/storage"
fi

chmod -R 775 "$PROJECT_DIR/storage" "$PROJECT_DIR/bootstrap/cache"
chmod 660 "$PROJECT_DIR/.env"

"$PHP_BIN" artisan config:clear
"$PHP_BIN" artisan view:clear

echo "=================================================================="
echo " BOOTSTRAP READY!"
echo " Next Step (Runs ONCE only):"
echo " Open https://YOUR-DOMAIN/install in your browser to connect"
echo " MySQL, create your Admin account, seed content, and lock /install."
echo "=================================================================="
