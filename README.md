# نظام إدارة مواقع البناء - Construction Manager

نظام إدارة شامل لشركات المقاولات لمتابعة العمالة اليومية والمعدات عبر مواقع متعددة.

## المميزات

### المميزات الأساسية
- 🔐 **تسجيل دخول آمن** - اسم مستخدم + رمز دخول (PIN) مكون من 4 أرقام
- 📍 **اختيار الموقع** - اختيار إلزامي للموقع بعد تسجيل الدخول
- 👷 **تسجيل العمالة اليومية** - عدادات بسيطة للعمال والحرفيين
- 🔧 **معدات الموقع** - عرض المعدات المتوفرة في كل موقع
- 🔄 **التحويلات** - إرسال واستلام المعدات بين المواقع
- 📊 **لوحة تحكم المسؤول** - إحصائيات وتقارير شاملة

### مميزات التصميم
- 🌙 **وضع داكن** مريح واحترافي
- 📱 **تصميم متجاوب** Mobile-First
- 🇸🇦 **واجهة عربية** كاملة مع RTL
- 🎨 خط **Cairo** العربي الاحترافي

## المتطلبات التقنية

| المكون | الإصدار |
|--------|---------|
| PHP | 8.2+ |
| MySQL | 8.0+ |
| Composer | 2.x |
| Laravel | 11.x |

## التثبيت

### 1. استنساخ المشروع

```bash
git clone <repo-url> construction-manager
cd construction-manager
```

### 2. تثبيت الحزم

```bash
composer install
```

### 3. إعداد البيئة

```bash
cp .env.example .env
php artisan key:generate
```

عدّل ملف `.env` بإعدادات قاعدة البيانات:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=construction_manager
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. إنشاء قاعدة البيانات

```sql
CREATE DATABASE construction_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. تشغيل الترحيلات

```bash
php artisan migrate
```

### 6. بذر البيانات الأولية

```bash
php artisan db:seed
```

### 7. تشغيل الخادم المحلي

```bash
php artisan serve
```

افتح المتصفح على: http://localhost:8000

## بيانات الدخول الافتراضية

| اسم المستخدم | الرمز | الدور |
|-------------|------|-------|
| admin | 1234 | مسؤول |

## هيكل قاعدة البيانات

```
users              - حسابات المستخدمين
sites              - مواقع البناء
user_sites         - ربط المستخدمين بالمواقع
daily_workforce    - سجل العمالة اليومية
tools              - قائمة الأدوات الرئيسية
site_tools         - مخزون المعدات في كل موقع
tool_transfers     - سجل التحويلات
tool_transfer_items- عناصر التحويل
```

## هيكل المشروع

```
construction-manager/
├── app/
│   ├── Exceptions/          # معالجة الأخطاء
│   ├── Http/
│   │   ├── Controllers/     # المتحكمات
│   │   │   └── Admin/       # متحكمات المسؤول
│   │   ├── Middleware/       # الوسيطات
│   │   └── Requests/        # طلبات التحقق
│   ├── Models/              # النماذج
│   └── Providers/           # مزودو الخدمات
├── bootstrap/               # ملفات التمهيد
├── config/                  # الإعدادات
├── database/
│   ├── migrations/          # الترحيلات
│   └── seeders/             # البذارات
├── public/
│   ├── css/app.css          # التنسيقات
│   └── js/app.js            # السكريبتات
├── resources/views/         # القوالب
│   ├── admin/               # صفحات المسؤول
│   ├── auth/                # صفحات الدخول
│   ├── errors/              # صفحات الأخطاء
│   ├── layouts/             # القوالب الرئيسية
│   ├── sites/               # صفحات المواقع
│   ├── tools/               # صفحات المعدات
│   ├── transfers/           # صفحات التحويلات
│   └── workforce/           # صفحات العمالة
├── routes/web.php           # المسارات
├── .env.example             # نموذج البيئة
└── composer.json            # حزم المشروع
```

## الأمان

- ✅ PIN مشفر باستخدام `Hash::make`
- ✅ حماية CSRF على جميع النماذج
- ✅ Middleware للتحقق من الدور
- ✅ Middleware للتحقق من اختيار الموقع
- ✅ Form Requests للتحقق من المدخلات
- ✅ Foreign Keys مع ON DELETE CASCADE
- ✅ Transactions للعمليات المعقدة
- ✅ لا يوجد عناصر تجريبية

## النشر للإنتاج

### الاستضافة المشتركة / cPanel

1. ارفع الملفات للخادم
2. أنشئ قاعدة بيانات MySQL
3. عدّل `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

4. شغّل:

```bash
composer install --optimize-autoloader --no-dev
php artisan key:generate
php artisan migrate --force
php artisan db:seed
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

5. وجّه DocumentRoot إلى مجلد `public/`

### VPS / Laravel Forge

1. أنشئ موقع جديد
2. عدّل أوامر النشر
3. تأكد من إعدادات Nginx/Apache
4. فعّل SSL

## الدعم

للمساعدة أو الإبلاغ عن مشاكل، تواصل مع فريق التطوير.

## الرخصة

MIT License
