#!/usr/bin/env bash
set -Eeuo pipefail

APP_DIR="/home/amigo/shines-app"
WEB_ROOT="/home/amigo/public_html"
BRANCH="main"
PHP="/opt/alt/php83/usr/bin/php"
COMPOSER_PHAR="/home/amigo/.local/bin/composer.phar"
DEPLOYED_FILE="$APP_DIR/storage/app/.deployed-commit"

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
    "$PHP" "$installer" --install-dir="$(dirname "$COMPOSER_PHAR")" --filename=composer.phar --quiet
    rm -f "$installer"
    trap - EXIT
fi

if [[ ! -f "$APP_DIR/.env" ]]; then
    echo 'Missing production .env; deployment stopped before changing the live site.' >&2
    exit 1
fi

"$PHP" - "$APP_DIR/.env" <<'PHP'
<?php
$path = $argv[1];
$contents = file_get_contents($path);
if ($contents === false) {
    fwrite(STDERR, "Unable to read production environment file.\n");
    exit(1);
}
$settings = [
    'APP_NAME' => 'Amigo Shines',
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'APP_URL' => 'https://www.amigoshines.com',
    'APP_TIMEZONE' => 'Asia/Dhaka',
];
foreach ($settings as $key => $value) {
    $pattern = '/^'.preg_quote($key, '/').'=.*/m';
    if (preg_match($pattern, $contents)) {
        $contents = preg_replace($pattern, $key.'='.$value, $contents, 1);
    } else {
        $contents = rtrim($contents, "\r\n")."\n{$key}={$value}\n";
    }
}
if (file_put_contents($path, $contents, LOCK_EX) === false) {
    fwrite(STDERR, "Unable to write production environment file.\n");
    exit(1);
}
PHP

"$PHP" "$COMPOSER_PHAR" install --no-dev --no-interaction --prefer-dist --optimize-autoloader
"$PHP" artisan migrate --force
if [[ ! -f "$DEPLOYED_FILE" ]]; then
    "$PHP" artisan db:seed --force
fi
"$PHP" artisan config:cache
"$PHP" artisan route:cache
"$PHP" artisan view:cache

mkdir -p "$WEB_ROOT"
cp -a "$APP_DIR/public/." "$WEB_ROOT/"
cp "$APP_DIR/deploy/cpanel-index.php" "$WEB_ROOT/index.php"
cat > "$WEB_ROOT/.htaccess" <<'HTACCESS'
<FilesMatch "\\.(php|html)$">
    SetHandler application/x-httpd-alt-php83
</FilesMatch>

<FilesMatch "^\\.">
    Require all denied
</FilesMatch>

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
