#!/bin/sh
# Run on the live server, in /home/www/website:  ./deploy.sh
set -eu
cd "$(dirname "$0")"

if [ -f ../composer.phar ]; then COMPOSER="php ../composer.phar"
elif [ -f ../composer ]; then COMPOSER="php ../composer"
else COMPOSER="composer"; fi

git pull --ff-only
$COMPOSER install --no-dev --optimize-autoloader --no-interaction
php artisan down --retry=15
trap 'php artisan up' EXIT
php artisan migrate --force
[ -L public/storage ] || php artisan storage:link
php artisan optimize
