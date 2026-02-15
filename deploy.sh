#!/bin/bash
# ================================================
# Construction Manager - Production Deployment
# ================================================

echo "🏗️ نظام إدارة المواقع - بدء النشر..."

# Check PHP version
php_version=$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')
echo "✅ PHP Version: $php_version"

# Install dependencies (production)
echo "📦 تثبيت الحزم..."
composer install --optimize-autoloader --no-dev --no-interaction

# Environment setup
if [ ! -f .env ]; then
    echo "📝 إنشاء ملف البيئة..."
    cp .env.production .env
fi

# Generate key
echo "🔑 توليد مفتاح التطبيق..."
php artisan key:generate --force

# Run migrations
echo "🗃️ تشغيل الترحيلات..."
php artisan migrate --force

# Seed database (only on first deploy)
if [ "$1" = "--seed" ]; then
    echo "🌱 بذر البيانات..."
    php artisan db:seed --force
fi

# Cache config/routes/views
echo "⚡ تحسين الأداء..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permissions
echo "🔒 ضبط الصلاحيات..."
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

echo ""
echo "✅ تم النشر بنجاح!"
echo "📌 بيانات الدخول الافتراضية:"
echo "   اسم المستخدم: admin"
echo "   رمز الدخول: 1234"
echo ""
echo "⚠️ تذكر تغيير رمز الدخول فوراً بعد أول تسجيل دخول!"
