@echo off
chcp 65001 >nul
echo ================================================
echo   نظام إدارة المواقع - النشر
echo ================================================
echo.

echo [1/6] تثبيت الحزم...
call composer install --optimize-autoloader --no-dev --no-interaction

echo [2/6] إعداد البيئة...
if not exist .env (
    copy .env.production .env
)

echo [3/6] توليد المفتاح...
php artisan key:generate --force

echo [4/6] تشغيل الترحيلات...
php artisan migrate --force

echo [5/6] بذر البيانات الأولية...
php artisan db:seed --force

echo [6/6] تحسين الأداء...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo.
echo ================================================
echo   تم النشر بنجاح!
echo   اسم المستخدم: admin
echo   رمز الدخول: 1234
echo ================================================
pause
