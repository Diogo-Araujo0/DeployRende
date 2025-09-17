@echo off
echo Clearing Laravel caches and optimizing...

cd /d "%~dp0"

echo.
echo Clearing route cache...
php artisan route:clear

echo.
echo Clearing config cache...
php artisan config:clear

echo.
echo Clearing application cache...
php artisan cache:clear

echo.
echo Clearing view cache...
php artisan view:clear


php artisan optimize:clear

php artisan config:cache

php artisan route:cache

php artisan view:cache

pause 