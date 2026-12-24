<?php
/**
 * ZarinCall WordPress SDK
 * تنظیمات — تنها فایلی که برای شروع کار باید ویرایش کنید
 * (یا این ثابت‌ها را در wp-config.php تعریف کنید تا با به‌روزرسانی SDK از بین نروند)
 *
 * @package  ZARINCALL
 * @version  1.0.2
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

// کلید خود را از پنل کاربری https://my.zarincall.ir بسازید
if (!defined('ZARINCALL_TOKEN')) {
    define('ZARINCALL_TOKEN', 'YOUR_API_TOKEN');
}

// مهلت سراسری پاسخ به ثانیه — پیش‌فرض سرویس‌های سبک.
// هر سرویس پیش‌فرض خودش را دارد (سرویس‌های حجیم بیشتر) و در هر فراخوانی
// با آرگومان $timeout قابل تغییر است.
if (!defined('ZARINCALL_TIMEOUT')) {
    define('ZARINCALL_TIMEOUT', 30);
}

// اعتبارسنجی SSL — فقط اگر سرور شما خطای گواهی می‌دهد و فقط به‌صورت موقت این را false کنید.
// هشدار: خاموش کردن آن امنیت ارتباط را از بین می‌برد.
// این تنظیم سراسری است و برای همه‌ی سرویس‌ها به‌صورت یکسان اعمال می‌شود.
if (!defined('ZARINCALL_SSL_VERIFY')) {
    define('ZARINCALL_SSL_VERIFY', true);
}

// آدرس سرویس ثابت است و در فایل‌های پوشه services تعریف شده است
