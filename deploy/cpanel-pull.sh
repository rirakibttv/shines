#!/usr/bin/env bash
set -Eeuo pipefail

APP_DIR="/home/amigo/shines-app"
WEB_ROOT="/home/amigo/public_html"
BRANCH="main"
PHP="/opt/alt/php84/usr/bin/php"
PHAR_EXTENSION="/opt/alt/php84/usr/lib64/php/modules/phar.so"
DOM_EXTENSION="/opt/alt/php84/usr/lib64/php/modules/dom.so"
FILEINFO_EXTENSION="/opt/alt/php84/usr/lib64/php/modules/fileinfo.so"
XMLWRITER_EXTENSION="/opt/alt/php84/usr/lib64/php/modules/xmlwriter.so"
COMPOSER_PHAR="/home/amigo/.local/bin/composer.phar"
DEPLOYED_FILE="$APP_DIR/storage/app/.deployed-commit"

run_php() {
    "$PHP" \
        -d "extension=$PHAR_EXTENSION" \
        -d "extension=$DOM_EXTENSION" \
        -d "extension=$FILEINFO_EXTENSION" \
        -d "extension=$XMLWRITER_EXTENSION" \
        "$@"
}

mkdir -p "$(dirname "$COMPOSER_PHAR")"

if [[ ! -d "$APP_DIR/.git" ]]; then
    git clone --depth=1 --branch "$BRANCH" https://github.com/rirakibttv/shines.git "$APP_DIR"
fi

cd "$APP_DIR"
git fetch --quiet --depth=1 origin "$BRANCH"
REMOTE_COMMIT="$(git rev-parse FETCH_HEAD)"
CURRENT_COMMIT="$(cat "$DEPLOYED_FILE" 2>/dev/null || true)"
if [[ "$REMOTE_COMMIT" == "$CURRENT_COMMIT" ]]; then
    exit 0
fi

git reset --hard "$REMOTE_COMMIT"

mkdir -p "$APP_DIR/storage/app/public" "$APP_DIR/storage/framework/cache/data" \
    "$APP_DIR/storage/framework/sessions" "$APP_DIR/storage/framework/views" \
    "$APP_DIR/bootstrap/cache"

if [[ ! -f "$COMPOSER_PHAR" ]]; then
    installer="$(mktemp)"
    trap 'rm -f "$installer"' EXIT
    curl --fail --silent --show-error --location https://getcomposer.org/installer --output "$installer"
    expected_sig="$(curl --fail --silent --show-error --location https://composer.github.io/installer.sig)"
    actual_sig="$(sha384sum "$installer" | awk '{print $1}')"
    [[ "$expected_sig" == "$actual_sig" ]] || { echo 'Composer installer signature check failed.' >&2; exit 1; }
    run_php "$installer" --install-dir="$(dirname "$COMPOSER_PHAR")" --filename=composer.phar --quiet
    rm -f "$installer"
    trap - EXIT
fi

if [[ ! -f "$APP_DIR/.env" ]]; then
    echo 'Missing production .env; deployment stopped before changing the live site.' >&2
    exit 1
fi

run_php "$APP_DIR/deploy/set-production-env.php" "$APP_DIR/.env"

run_php "$COMPOSER_PHAR" install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts
run_php artisan package:discover --ansi
run_php artisan vendor:publish --tag=laravel-assets --ansi --force
run_php artisan migrate --force
if [[ ! -f "$DEPLOYED_FILE" ]]; then
    run_php artisan db:seed --force
fi
run_php artisan config:cache
run_php artisan route:cache
run_php artisan view:cache

mkdir -p "$WEB_ROOT"
cp -a "$APP_DIR/public/." "$WEB_ROOT/"
cp /opt/alt/default_php_ini/php84.ini "$WEB_ROOT/php.ini"
cp "$APP_DIR/deploy/cpanel-index.php" "$WEB_ROOT/index.php"
cat > "$WEB_ROOT/.htaccess" <<'HTACCESS'
<FilesMatch "\\.(php|html)$">
    SetHandler application/x-httpd-alt-php84
</FilesMatch>

<FilesMatch "^\\.">
    Require all denied
</FilesMatch>

<Files "php.ini">
    Require all denied
</Files>

<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>
    RewriteEngine On
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
    RewriteCond %{HTTP:x-xsrf-token} .
    RewriteRule .* - [E=HTTP_X_XSRF_TOKEN:%{HTTP:X-XSRF-Token}]
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
HTACCESS

ln -sfn "$APP_DIR/storage/app/public" "$WEB_ROOT/storage"
printf '%s\n' "$REMOTE_COMMIT" > "$DEPLOYED_FILE"
echo "Deployed $REMOTE_COMMIT"
