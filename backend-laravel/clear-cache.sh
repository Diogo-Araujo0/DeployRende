#!/bin/bash
set -e

php artisan route:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan optimize:clear

php artisan filament:assets

php artisan config:cache
php artisan route:cache
php artisan view:cache
