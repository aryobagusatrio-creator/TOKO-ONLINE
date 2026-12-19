#!/bin/sh
set -e
[ -f .env ] || cp .env.example .env
if ! grep -q '^APP_KEY=base64:' .env && [ -z "${APP_KEY:-}" ]; then php artisan key:generate --force; fi
php artisan migrate --force
php artisan db:seed --force
exec php artisan serve --host=0.0.0.0 --port=8000 --no-reload
