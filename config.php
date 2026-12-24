<?php
/**
 * ZarinCall WordPress SDK
 * تنظیمات؛ تنها فایلی که برای شروع کار باید ویرایش کنید
 *
 * @package  ZARINCALL
 * @version  1.1.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

// این ثابت‌ها را می‌توانید در wp-config.php تعریف کنید تا با به‌روزرسانی SDK از بین نروند
// این SDK فقط سمت سرور اجرا می‌شود؛ کلید نباید به مرورگر برسد

// کلید خود را از پنل کاربری https://my.zarincall.ir بسازید
if (!defined('ZARINCALL_TOKEN')) {
    define('ZARINCALL_TOKEN', 'YOUR_API_TOKEN');
}

// مقدار Timeout همه‌ی سرویس‌ها به ثانیه؛ در هر فراخوانی با آرگومان $timeout قابل تغییر است
if (!defined('ZARINCALL_TIMEOUT')) {
    define('ZARINCALL_TIMEOUT', 90);
}

// اعتبارسنجی SSL — فقط اگر سرور شما خطای گواهی می‌دهد این را false کنید.
// این تنظیم سراسری است و برای همه‌ی سرویس‌ها به‌صورت یکسان اعمال می‌شود.
if (!defined('ZARINCALL_SSL_VERIFY')) {
    define('ZARINCALL_SSL_VERIFY', true);
}

// آدرس سرویس ثابت است و در فایل‌های پوشه services تعریف شده است
