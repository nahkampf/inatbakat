# Inåt Bakåt

Laravel 13, PHP 8.6, MariaDB 11.8. Plain CSS, no Node build step.

## Local development

    cp .env.example .env
    docker compose up -d --build
    docker compose exec web composer install
    docker compose exec web php artisan key:generate
    docker compose exec web php artisan migrate
    docker compose exec web php artisan storage:link
    docker compose exec web php artisan admin:create you@example.com

- Site: http://localhost:8090 (admin at `/admin`)
- Caught mail: http://localhost:8025
- Tests: `docker compose exec web php artisan test`

Never run tests while config is cached (after `artisan optimize`): they would ignore the
in-memory test database and **wipe the real one**. Run `php artisan optimize:clear` first.

## Live server: first time

Check first that PHP has what is needed, and that uploads of phone photos fit:

    php -m | grep -E 'gd|mbstring|pdo_mysql|exif|dom|xml'
    php -r 'var_dump(function_exists("imagewebp"));'

The web server's `upload_max_filesize` and `post_max_size` should be at least 12M
(the command line can report different values than the web server).

Web root is `/home/www/website/public`; Composer is in `/home/www`.

    cd /home/www
    git clone <repo-url> website      # website/ must be empty
    cd website
    cp .env.example .env              # then edit, see below
    php ../composer.phar install --no-dev --optimize-autoloader
    php artisan key:generate
    php artisan migrate --force
    php artisan storage:link
    php artisan optimize
    php artisan admin:create you@example.com

`storage/` and `bootstrap/cache/` must be writable by the web server's PHP user.

After the first deploy, `curl -I` all three domains over http and https, plus `/robots.txt`
and `/sitemap.xml` (nginx may try to serve those itself). The http to https redirect only
works if nginx sends `X-Forwarded-Proto`.

Change these in the live `.env`:

    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://xn--intbakt-fxae.se
    SESSION_SECURE_COOKIE=true
    DB_HOST= / DB_DATABASE= / DB_USERNAME= / DB_PASSWORD=
    MAIL_HOST= / MAIL_PORT= / MAIL_USERNAME= / MAIL_PASSWORD=
    MAIL_SCHEME=smtps                 # port 465; use smtp for port 587

In production every other host name is 301-redirected to `APP_URL`, and so is plain http when
nginx reports it (see above).

## Deploy

    ./deploy.sh

After editing `.env` on the server, run `php artisan optimize` again (config is cached).

## Back up

Not in git: the database, `.env` and uploaded images in `storage/app/public/`.
