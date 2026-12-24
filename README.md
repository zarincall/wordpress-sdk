# زرین کال – SDK رسمی وردپرس

## ۱. معرفی زرین کال

**زرین کال** پلتفرم تخصصی **پیام صوتی، تماس تعاملی و هوشمند و ارسال کد تایید تلفنی (OTP)** برای کسب‌وکارهاست و همه‌ی این سرویس‌ها را از طریق **یک وب‌سرویس RESTful** در اختیار نرم‌افزار شما می‌گذارد.

### ویژگی‌های کلیدی

- **کد تایید تلفنی (OTP)** روی موبایل و تلفن ثابت
- **کد تایید با پیش‌اعلان صوتی (OTP2)** برای پخش نام برند یا نکات امنیتی پیش از کد
- **پیام صوتی تکی و گروهی** برای اطلاع‌رسانی و کمپین‌های تلفنی
- **تماس تعاملی** با شماره‌گیری مخاطب و پاسخ پیامکی
- **تماس هوشمند**؛ تبدیل متن به صوت با هوش مصنوعی و برقراری تماس
- **شروع رایگان با ۱۰۰ تماس هدیه** از پنل `https://my.zarincall.ir`
- **کلید به تعداد نامحدود** و امکان **محدودیت IP برای هر کلید**
- احراز هویت استاندارد **Bearer Token** و ورودی و خروجی **JSON**
- **نمونه‌کد آماده برای زبان‌های برنامه‌نویسی** در `https://ws.zarincall.ir/code`
- **محیط تست و مدل‌های JSON** در `https://ws.zarincall.ir/test` و **OpenAPI** در `https://ws.zarincall.ir/json`
- **مستندات Postman** در `https://documenter.getpostman.com/view/15680541/TzRPjUYw`
- **۱۱ سال سابقه**، **بیش از ۱۲٬۰۰۰ کسب‌وکار** و **پایداری ۹۹.۹٪**

## ۲. ثبت‌نام و دریافت کلید

1. **ثبت‌نام**: در پنل کاربری `https://my.zarincall.ir` حساب رایگان بسازید. حساب جدید **۱۰۰ تماس هدیه** دارد.
2. **ساخت کلید**: وارد پنل `https://my.zarincall.ir` شوید و از منوی **وب سرویس ← کلیدها** کلید بسازید. تعداد کلیدها **نامحدود** است و برای هر کلید می‌توانید **محدودیت IP** تعیین کنید.
3. **قرار دادن کلید در SDK**: کلید را کپی و با `define('ZARINCALL_TOKEN', '...')` در `wp-config.php` (یا `config.php`) تعریف کنید، سپس به بخش ۳ «شروع سریع» بروید. مانده‌ی اعتبار نیز در پنل `https://my.zarincall.ir` و با سرویس `User/GetPulse` دیده می‌شود.

> برای هر سایت یک کلید مجزا بسازید و پس از تحویل پروژه کلید را حذف کنید تا مالک سایت کلید خودش را بسازد.

## ۳. شروع سریع — افزودن SDK به افزونه‌ی خودتان

**این SDK افزونه نیست و از پیشخوان نصب نمی‌شود.** یک پوشه‌ی کتابخانه‌ای است که داخل افزونه (یا قالب) خودتان قرار می‌گیرد.

پیش‌نیاز: وردپرس ۶ به بالا و PHP 7.4 به بالا.

1. در `https://my.zarincall.ir` ثبت‌نام کنید و کلید بسازید.
2. فایل zip را از `https://github.com/zarincall/wordpress-sdk/releases` دانلود کنید و پوشه‌ی `zarincall/` داخل آن را در پوشه‌ی افزونه‌ی خود کپی کنید. اگر مخزن را clone می‌کنید، نام پوشه را به `zarincall` تغییر دهید.
3. کلید را در `wp-config.php`، پیش از خط `require_once ABSPATH . 'wp-settings.php';`، تعریف کنید (یا `config.php` را ویرایش کنید).
4. نمونه کد شروع سریع را در فایل اصلی افزونه‌ی خود قرار دهید و اجرا کنید.

سه ثابت تنظیمات کنار هم تعریف می‌شوند و فقط اولی ضروری است:

```php
define('ZARINCALL_TOKEN', 'YOUR_API_TOKEN'); // کلید شما
define('ZARINCALL_TIMEOUT', 30);             // مهلت سراسری پاسخ به ثانیه
define('ZARINCALL_SSL_VERIFY', true);        // اعتبارسنجی SSL
```

### نمونه کد شروع سریع

شماره‌ی خودتان را جایگزین کنید:

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-send-otp.php';

add_action('admin_post_my_plugin_first_call', function () {
    if (!current_user_can('manage_options')) {
        wp_die('دسترسی غیرمجاز');
    }
    $result = zarincall_message_send_otp('482915', '09120000000');
    if (!$result['success']) {
        wp_die(esc_html($result['message']));
    }
    echo 'تماس ثبت شد. شناسه‌ی پیام: ' . esc_html($result['data']['MsgID']);
});
```

پس از ورود به پیشخوان، نشانی `/wp-admin/admin-post.php?action=my_plugin_first_call` را در سایت خود باز کنید. این کد تماس واقعی برقرار می‌کند و فقط برای اولین آزمایش است؛ در فرم‌های نهایی nonce را نیز بررسی کنید (بخش ۱۰).

### احراز هویت

احراز هویت با استاندارد **Bearer Token** انجام می‌شود.

- کلید را در پنل کاربری `https://my.zarincall.ir` از منوی **وب سرویس ← کلیدها** و به تعداد نامحدود می‌سازید.
- فقط `ZARINCALL_TOKEN` را در `wp-config.php` (یا `config.php`) تعریف می‌کنید. SDK آن را به‌صورت خودکار در هدر `Authorization: Bearer {token}` همه‌ی درخواست‌ها قرار می‌دهد و هیچ تابع سرویسی پارامتر توکن ندارد.
- کلید نامعتبر یا تنظیم‌نشده با `success = false` و `code = 403` برمی‌گردد (بخش ۹).
- محدودیت IP برای هر کلید از همان پنل قابل تنظیم است.
- توکن هرگز نباید به JavaScript یا پاسخ REST برسد.

### مهلت پاسخ (timeout)

ثابت `ZARINCALL_TIMEOUT` مهلت سراسری سرویس‌های سبک به ثانیه است و مانند توکن در `wp-config.php` قابل تعریف است. هر سرویس پیش‌فرض خودش را در امضای تابع دارد و سرویس‌های حجیم مهلت بیشتری دارند. در هر فراخوانی نیز می‌توانید مهلت را با آرگومان آخر تغییر دهید:

```php
$result = zarincall_message_send_otp('482915', '09120000000', 10); // ۱۰ ثانیه
```

وقتی مهلت تمام شود، همان آرایه‌ی استاندارد با `success = false` و متن خطا در `message` برمی‌گردد و هیچ استثنا یا `wp_die` ای رخ نمی‌دهد.

### اعتبارسنجی SSL

ثابت `ZARINCALL_SSL_VERIFY` به‌صورت پیش‌فرض `true` است و گواهی سرور `ws.zarincall.ir` را از طریق آرگومان `sslverify` تابع `wp_remote_post` بررسی می‌کند. این تنظیم سراسری است، برای همه‌ی توابع یکسان اعمال می‌شود و در هر فراخوانی قابل تغییر نیست.

اگر هاست شما خطای گواهی می‌دهد، راه‌حل درست به‌روزرسانی گواهی‌های هاست است. فقط در صورت ناچاری و **فقط به‌صورت موقت** آن را `false` کنید.

> **هشدار:** خاموش کردن اعتبارسنجی SSL امنیت ارتباط را از بین می‌برد.

## ۴. قرارداد خروجی

همه‌ی توابع همیشه یک آرایه با همین چهار کلید برمی‌گردانند:

| کلید | نوع | توضیح |
|---|---|---|
| `success` | bool | فقط وقتی `true` است که سرویس درخواست را با موفقیت انجام داده باشد |
| `code` | int | کد نتیجه‌ی سرویس |
| `message` | string یا null | پیام سرویس؛ در حالت خطا هرگز خالی نیست |
| `data` | array یا null | فیلدهای نتیجه‌ی سرویس؛ در حالت خطا `null` است |

> **همیشه اول `success` را بررسی کنید، سپس در صورت `null` نبودن `data`، مقدار آن را بخوانید.**

الگوی استاندارد مدیریت خطا:

```php
$result = zarincall_user_get_pulse();
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$pulse = $result['data'] !== null ? (int)$result['data']['Pulse'] : 0;
echo 'مانده‌ی اعتبار: ' . esc_html(number_format_i18n($pulse));
```

در هر شرایطی، از جمله خطای شبکه، پاسخ غیر ۲۰۰ و پاسخ غیرقابل تبدیل، همین آرایه برمی‌گردد و هیچ استثنایی پرتاب نمی‌شود. اگر خطایی رخ داده باشد، متن آن در `message` است.

## ۵. فهرست کامل وب‌سرویس‌ها

| سرویس | نام فارسی | شرح مختصر | پیاده‌سازی |
|---|---|---|---|
| `Connection/New` | ایجاد نشست | ایجاد توکن موقت برای اتصال سامانه‌ی شما به زرین کال | [connection-new.php](services/connection-new.php) |
| `Connection/Confirm` | تایید نشست | تایید توکن موقت با کد پیامک‌شده و دریافت شناسه‌ی نشست | [connection-confirm.php](services/connection-confirm.php) |
| `Connection/IsValid` | بررسی اعتبار نشست | بررسی معتبر بودن یک نشست | [connection-is-valid.php](services/connection-is-valid.php) |
| `Connection/Terminate` | پایان نشست | خاتمه دادن به یک نشست | [connection-terminate.php](services/connection-terminate.php) |
| `Message/Send` | ارسال پیام صوتی | ارسال پیام صوتی به یک یا چند گیرنده | [message-send.php](services/message-send.php) |
| `Message/SendIVC` | ارسال پیام صوتی تعاملی | تماس تعاملی با دریافت عدد از مخاطب و ارسال پیامک | [message-send-ivc.php](services/message-send-ivc.php) |
| `Message/SendSmart` | ارسال پیام صوتی هوشمند | تبدیل متن اختصاصی هر گیرنده به صوت و برقراری تماس | [message-send-smart.php](services/message-send-smart.php) |
| `Message/SendOTP` | ارسال کد تایید تلفنی (OTP) | خواندن کد تایید برای گیرنده با تماس تلفنی | [message-send-otp.php](services/message-send-otp.php) |
| `Message/SendOTP2` | ارسال کد تایید با پیش‌اعلان (OTP2) | پخش پیام صوتی دلخواه پیش از خواندن کد تایید | [message-send-otp2.php](services/message-send-otp2.php) |
| `Message/Delete` | حذف پیام صوتی | حذف یک پیام ارسالی | [message-delete.php](services/message-delete.php) |
| `Message/Get` | دریافت اطلاعات پیام صوتی | وضعیت ارسال و تعداد موفق و ناموفق یک پیام | [message-get.php](services/message-get.php) |
| `User/GetPulse` | دریافت مانده‌ی اعتبار | مانده‌ی اعتبار حساب بر حسب پالس | [user-get-pulse.php](services/user-get-pulse.php) |
| `User/TransferPulse` | انتقال اعتبار به کاربر | انتقال پالس از حساب کسب‌وکار به کاربر زیرمجموعه | [user-transfer-pulse.php](services/user-transfer-pulse.php) |
| `User/SignUp` | ثبت‌نام کاربر | ثبت‌نام کاربر زیرمجموعه‌ی کسب‌وکار | [user-sign-up.php](services/user-sign-up.php) |
| `Voice/UploadBase64` | بارگذاری فایل صوتی | بارگذاری فایل صوتی با محتوای Base64 | [voice-upload-base64.php](services/voice-upload-base64.php) |
| `Voice/Get` | دریافت مشخصات فایل صوتی | مشخصات یک فایل صوتی ذخیره‌شده | [voice-get.php](services/voice-get.php) |
| `Voice/Delete` | حذف فایل صوتی | حذف یک فایل صوتی ذخیره‌شده | [voice-delete.php](services/voice-delete.php) |
| `Voice/List` | فهرست فایل‌های صوتی | فهرست صفحه‌بندی‌شده‌ی فایل‌های صوتی حساب | [voice-list.php](services/voice-list.php) |
| `Voice/Download` | دریافت محتوای فایل صوتی | دریافت نام و محتوای Base64 فایل صوتی | [voice-download.php](services/voice-download.php) |
| `Voice/TextToVoice` | تبدیل متن به فایل صوتی | ساخت فایل صوتی از متن با گوینده‌ی آقا یا خانم | [voice-text-to-voice.php](services/voice-text-to-voice.php) |

## ۶. راهنمای هر سرویس

ترتیب ردیف‌های هر جدول، همان ترتیب آرگومان‌های تابع است. نمونه‌کدها را داخل یک hook یا endpoint افزونه‌ی خود قرار دهید.

### ایجاد نشست — Connection/New

ایجاد توکن موقت برای اتصال سامانه‌ی شما به زرین کال.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `BusinessID` | string | بله | شناسه‌ی کسب‌وکار؛ از پشتیبانی زرین کال دریافت می‌شود | `8f16d3a9-7c25-4e80-b9f4-2ad05c6e7b13` |
| `UserID` | string | بله | شناسه‌ی کاربر | `5e8b1c70-42fa-4d39-9b06-f1a7d3c8e264` |
| `Mobile` | string | بله | شماره‌ی موبایل کاربر با صفر ابتدایی | `09120000000` |
| `Description` | string | بله | شرح اتصال | `اتصال فروشگاه اینترنتی` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/connection-new.php';

$result = zarincall_connection_new('8f16d3a9-7c25-4e80-b9f4-2ad05c6e7b13', '5e8b1c70-42fa-4d39-9b06-f1a7d3c8e264', '09120000000', 'اتصال فروشگاه اینترنتی');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$token = $result['data']['Token'];
```

نمونه خروجی `data`:

```json
{
  "Token": "F4B8D260-3E9A-4C17-A6D5-71C0E82B9F34"
}
```

نکته‌ها:

- پس از این مرحله، کد پیامک‌شده را با همین توکن به `Connection/Confirm` بدهید.

### تایید نشست — Connection/Confirm

تایید توکن موقت با کد پیامک‌شده و دریافت شناسه‌ی نشست.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `Token` | string | بله | توکن موقت دریافت‌شده از `Connection/New` | `F4B8D260-3E9A-4C17-A6D5-71C0E82B9F34` |
| `VerifyCode` | string | بله | کد پیامک‌شده به کاربر | `482915` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/connection-confirm.php';

$result = zarincall_connection_confirm('F4B8D260-3E9A-4C17-A6D5-71C0E82B9F34', '482915');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$session_id = $result['data']['ID'];
```

نمونه خروجی `data`:

```json
{
  "ID": "d2904fa8-6b3c-47e1-a5d8-0c7be91f3546"
}
```

نکته‌ها:

- شناسه‌ی نشست را برای `Connection/IsValid` و `Connection/Terminate` نگه دارید.

### بررسی اعتبار نشست — Connection/IsValid

بررسی معتبر بودن یک نشست.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `ID` | string | بله | شناسه‌ی نشست | `d2904fa8-6b3c-47e1-a5d8-0c7be91f3546` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/connection-is-valid.php';

$result = zarincall_connection_is_valid('d2904fa8-6b3c-47e1-a5d8-0c7be91f3546');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
echo 'نشست معتبر است.';
```

خروجی `data` در این سرویس همیشه `null` است؛ `success` نتیجه را نشان می‌دهد.

### پایان نشست — Connection/Terminate

خاتمه دادن به یک نشست.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `UserID` | string | بله | شناسه‌ی کاربر | `5e8b1c70-42fa-4d39-9b06-f1a7d3c8e264` |
| `ID` | string | بله | شناسه‌ی نشست | `d2904fa8-6b3c-47e1-a5d8-0c7be91f3546` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/connection-terminate.php';

$result = zarincall_connection_terminate('5e8b1c70-42fa-4d39-9b06-f1a7d3c8e264', 'd2904fa8-6b3c-47e1-a5d8-0c7be91f3546');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
echo 'نشست پایان یافت.';
```

خروجی `data` در این سرویس همیشه `null` است؛ `success` نتیجه را نشان می‌دهد.

### ارسال پیام صوتی — Message/Send

ارسال پیام صوتی به یک یا چند گیرنده.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `VoiceId` | string | بله | شناسه‌ی فایل صوتی | `A7C41E52-90D3-4B6F-8E15-3D2F60B9C874` |
| `Numbers` | array | بله | شماره‌ی گیرندگان با صفر ابتدایی | `["09120000000", "02100000000"]` |

مهلت پیش‌فرض این سرویس ۱۲۰ ثانیه است؛ دلیل: ارسال تکی و گروهی.

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-send.php';

$result = zarincall_message_send('A7C41E52-90D3-4B6F-8E15-3D2F60B9C874', ['09120000000', '02100000000']);
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$msg_id = $result['data']['MsgID'];
```

نمونه خروجی `data`:

```json
{
  "MsgID": "C35F08B6-1D7E-4A92-B4F0-68E9A2D5137C"
}
```

نکته‌ها:

- شماره‌ها رشته‌اند و با صفر ابتدایی نوشته می‌شوند: موبایل `09120000000` و تلفن ثابت `02100000000`.
- شناسه‌ی فایل صوتی را از `Voice/UploadBase64` یا `Voice/TextToVoice` دریافت کنید.
- این سرویس تماس واقعی برقرار می‌کند و از اعتبار حساب شما مصرف می‌شود. پیش از فراخوانی، ورودی را بررسی کنید.

### ارسال پیام صوتی تعاملی — Message/SendIVC

تماس تعاملی با دریافت عدد از مخاطب و ارسال پیامک.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `VoiceId` | string | بله | شناسه‌ی فایل صوتی | `A7C41E52-90D3-4B6F-8E15-3D2F60B9C874` |
| `Numbers` | array | بله | شماره‌ی گیرندگان با صفر ابتدایی | `["09120000000", "02100000000"]` |
| `Digit` | integer | بله | عددی که مخاطب شماره‌گیری می‌کند | `5` |
| `Sms` | string | بله | متن پیامک تعاملی | `درخواست شما ثبت شد.` |

مهلت پیش‌فرض این سرویس ۱۲۰ ثانیه است؛ دلیل: ارسال تکی و گروهی.

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-send-ivc.php';

$result = zarincall_message_send_ivc('A7C41E52-90D3-4B6F-8E15-3D2F60B9C874', ['09120000000', '02100000000'], 5, 'درخواست شما ثبت شد.');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$msg_id = $result['data']['MsgID'];
```

نمونه خروجی `data`:

```json
{
  "MsgID": "C35F08B6-1D7E-4A92-B4F0-68E9A2D5137C"
}
```

نکته‌ها:

- شماره‌ها رشته‌اند و با صفر ابتدایی نوشته می‌شوند: موبایل `09120000000` و تلفن ثابت `02100000000`.
- این سرویس تماس واقعی برقرار می‌کند و از اعتبار حساب شما مصرف می‌شود. پیش از فراخوانی، ورودی را بررسی کنید.

### ارسال پیام صوتی هوشمند — Message/SendSmart

تبدیل متن اختصاصی هر گیرنده به صوت و برقراری تماس.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `Data` | array | بله | فهرست پیام‌ها؛ فیلدهای هر عضو در جدول بعد آمده است | `[[...], [...]]` |

فیلدهای هر عضو `Data`:

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `Text` | string | بله | متن پیام صوتی | `سفارش شما ارسال شد.` |
| `Number` | string | بله | شماره‌ی موبایل یا تلفن ثابت گیرنده با صفر ابتدایی | `09120000000` |
| `Gender` | integer | بله | گوینده: آقا `1`، خانم `2` | `2` |
| `SpeechType` | integer | بله | موتور تبدیل: هوش مصنوعی `1`، نسل قبل `2` | `1` |
| `Digit` | integer | بله | عددی که مخاطب شماره‌گیری می‌کند | `5` |
| `Sms` | string | خیر | متن پیامک تعاملی | `درخواست شما ثبت شد.` |

مهلت پیش‌فرض این سرویس ۱۲۰ ثانیه است؛ دلیل: تبدیل متن به صوت و ارسال گروهی.

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-send-smart.php';

$result = zarincall_message_send_smart([
    ['Text' => 'سفارش شما ارسال شد.', 'Number' => '09120000000', 'Gender' => 2, 'SpeechType' => 1, 'Digit' => 5],
    ['Text' => 'نوبت شما ثبت شد.', 'Number' => '02100000000', 'Gender' => 1, 'SpeechType' => 1, 'Digit' => 5],
]);
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$msg_ids = $result['data']['MsgIDs'];
```

نمونه خروجی `data`:

```json
{
  "MsgIDs": [
    "C35F08B6-1D7E-4A92-B4F0-68E9A2D5137C",
    "0E62B9D7-5A14-4F83-9C2B-D7F1386A40E5"
  ]
}
```

نکته‌ها:

- شماره‌ها رشته‌اند و با صفر ابتدایی نوشته می‌شوند: موبایل `09120000000` و تلفن ثابت `02100000000`.
- فیلد `Digit` برای هر گیرنده اجباری است. اگر به `Sms` نیاز ندارید، این کلید را در آن عضو ننویسید.
- این سرویس تماس واقعی برقرار می‌کند و از اعتبار حساب شما مصرف می‌شود. پیش از فراخوانی، ورودی را بررسی کنید.

### ارسال کد تایید تلفنی (OTP) — Message/SendOTP

خواندن کد تایید برای گیرنده با تماس تلفنی.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `Code` | string | بله | کد تاییدی که برای گیرنده خوانده می‌شود | `482915` |
| `Number` | string | بله | شماره‌ی موبایل یا تلفن ثابت گیرنده با صفر ابتدایی | `09120000000` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-send-otp.php';

$result = zarincall_message_send_otp('482915', '09120000000');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$msg_id = $result['data']['MsgID'];
```

نمونه خروجی `data`:

```json
{
  "MsgID": "C35F08B6-1D7E-4A92-B4F0-68E9A2D5137C"
}
```

نکته‌ها:

- شماره‌ها رشته‌اند و با صفر ابتدایی نوشته می‌شوند: موبایل `09120000000` و تلفن ثابت `02100000000`.
- کد را سمت سرور و با `random_int` بسازید؛ نمونه‌ی کامل در بخش ۷ آمده است.
- این سرویس تماس واقعی برقرار می‌کند و از اعتبار حساب شما مصرف می‌شود. پیش از فراخوانی، ورودی را بررسی کنید.

### ارسال کد تایید با پیش‌اعلان (OTP2) — Message/SendOTP2

پخش پیام صوتی دلخواه پیش از خواندن کد تایید.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `VoiceId` | string | بله | شناسه‌ی فایل صوتی پیش‌اعلان | `A7C41E52-90D3-4B6F-8E15-3D2F60B9C874` |
| `Code` | string | بله | کد تاییدی که برای گیرنده خوانده می‌شود | `482915` |
| `Number` | string | بله | شماره‌ی موبایل یا تلفن ثابت گیرنده با صفر ابتدایی | `09120000000` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-send-otp2.php';

$result = zarincall_message_send_otp2('A7C41E52-90D3-4B6F-8E15-3D2F60B9C874', '482915', '09120000000');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$msg_id = $result['data']['MsgID'];
```

نمونه خروجی `data`:

```json
{
  "MsgID": "C35F08B6-1D7E-4A92-B4F0-68E9A2D5137C"
}
```

نکته‌ها:

- شماره‌ها رشته‌اند و با صفر ابتدایی نوشته می‌شوند: موبایل `09120000000` و تلفن ثابت `02100000000`.
- این سرویس تماس واقعی برقرار می‌کند و از اعتبار حساب شما مصرف می‌شود. پیش از فراخوانی، ورودی را بررسی کنید.

### حذف پیام صوتی — Message/Delete

حذف یک پیام ارسالی.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `MsgID` | string | بله | شناسه‌ی پیام | `C35F08B6-1D7E-4A92-B4F0-68E9A2D5137C` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-delete.php';

$result = zarincall_message_delete('C35F08B6-1D7E-4A92-B4F0-68E9A2D5137C');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
echo 'پیام حذف شد.';
```

خروجی `data` در این سرویس همیشه `null` است؛ `success` نتیجه را نشان می‌دهد.

نکته‌ها:

- این سرویس پیام را از حساب شما حذف می‌کند. پیش از فراخوانی، شناسه را بررسی کنید.

### دریافت اطلاعات پیام صوتی — Message/Get

وضعیت ارسال و تعداد موفق و ناموفق یک پیام.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `MsgID` | string | بله | شناسه‌ی پیام | `C35F08B6-1D7E-4A92-B4F0-68E9A2D5137C` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-get.php';

$result = zarincall_message_get('C35F08B6-1D7E-4A92-B4F0-68E9A2D5137C');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$message = $result['data']['Data'];
echo 'موفق: ' . (int)$message['RecSuccess'] . '، ناموفق: ' . (int)$message['RecFailed'];
```

نمونه خروجی `data`:

```json
{
  "Data": {
    "MsgID": "C35F08B6-1D7E-4A92-B4F0-68E9A2D5137C",
    "VoiceID": "A7C41E52-90D3-4B6F-8E15-3D2F60B9C874",
    "Title": "پیام خوش‌آمد",
    "AddDate": "2026-03-21T09:00:00",
    "AddDateFarsi": "1405/1/1 09:00:00",
    "ScheduleDate": "2026-03-21T09:00:00",
    "ScheduleDateFarsi": "1405/1/1 09:00:00",
    "RecCount": 50,
    "SendStatus": 3,
    "SendDate": "2026-03-21T09:02:00",
    "SendDateFarsi": "1405/1/1 09:02:00",
    "RecSuccess": 48,
    "RecFailed": 2,
    "SendDes": null
  }
}
```

نکته‌ها:

- مقدار `SendStatus` یکی از اعداد `0`، `1`، `2`، `3`، `4`، `5`، `6` و `8` است.
- فیلد `RecCount` تعداد درخواست، `RecSuccess` تعداد موفق و `RecFailed` تعداد ناموفق است.

### دریافت مانده‌ی اعتبار — User/GetPulse

مانده‌ی اعتبار حساب بر حسب پالس.

این سرویس پارامتر ورودی ندارد.

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/user-get-pulse.php';

$result = zarincall_user_get_pulse();
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$pulse = (int)$result['data']['Pulse'];
```

نمونه خروجی `data`:

```json
{
  "Pulse": 25000
}
```

نکته‌ها:

- این سرویس هیچ تماسی برقرار نمی‌کند و برای بررسی درستی کلید نیز مناسب است.

### انتقال اعتبار به کاربر — User/TransferPulse

انتقال پالس از حساب کسب‌وکار به کاربر زیرمجموعه.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `UserID` | string | بله | شناسه‌ی کاربر گیرنده‌ی اعتبار | `5e8b1c70-42fa-4d39-9b06-f1a7d3c8e264` |
| `PulseAmount` | integer | بله | مقدار پالس برای انتقال | `5000` |
| `Description` | string | بله | شرح انتقال | `شارژ ماهانه` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/user-transfer-pulse.php';

$result = zarincall_user_transfer_pulse('5e8b1c70-42fa-4d39-9b06-f1a7d3c8e264', 5000, 'شارژ ماهانه');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
echo 'اعتبار منتقل شد.';
```

خروجی `data` در این سرویس همیشه `null` است؛ `success` نتیجه را نشان می‌دهد.

نکته‌ها:

- این سرویس اعتبار واقعی حساب شما را منتقل می‌کند. پیش از فراخوانی، شناسه‌ی کاربر و مقدار را بررسی کنید.

### ثبت‌نام کاربر — User/SignUp

ثبت‌نام کاربر زیرمجموعه‌ی کسب‌وکار.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `Mobile` | string | بله | شماره‌ی موبایل با صفر ابتدایی | `09120000000` |
| `Domain` | string | خیر | دامنه‌ی کسب‌وکار؛ از پشتیبانی زرین کال دریافت می‌شود | `zarincall.ir` |
| `OwnerCode` | string | خیر | کد کاربر معرف | `uc1000` |
| `FirstName` | string | خیر | نام | `نام کاربر` |
| `LastName` | string | خیر | نام خانوادگی | `نام خانوادگی کاربر` |
| `Company` | string | خیر | نام شرکت یا کسب‌وکار | `نام کسب‌وکار` |
| `Email` | string | خیر | نشانی ایمیل | `info@zarincall.ir` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/user-sign-up.php';

$result = zarincall_user_sign_up(
    '09120000000', 'zarincall.ir', null, 'نام کاربر', 'نام خانوادگی کاربر', 'نام کسب‌وکار', 'info@zarincall.ir'
);
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$user_id = $result['data']['ID'];
```

نمونه خروجی `data`:

```json
{
  "ID": "5e8b1c70-42fa-4d39-9b06-f1a7d3c8e264"
}
```

نکته‌ها:

- برای پارامتری که مقدار ندارد `null` بنویسید؛ SDK آن را ارسال نمی‌کند.

### بارگذاری فایل صوتی — Voice/UploadBase64

بارگذاری فایل صوتی با محتوای Base64.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `FileName` | string | بله | نام فایل همراه با پسوند | `welcome.wav` |
| `FileByteBase64` | string | بله | محتوای فایل به‌صورت Base64 | `UklGRiQAAABXQVZF...` |

مهلت پیش‌فرض این سرویس ۱۲۰ ثانیه است؛ دلیل: ارسال فایل حجیم.

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/voice-upload-base64.php';

$path   = plugin_dir_path(__FILE__) . 'welcome.wav';
$result = zarincall_voice_upload_base64('welcome.wav', base64_encode(file_get_contents($path)));
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$voice_id = $result['data']['VoiceID'];
```

نمونه خروجی `data`:

```json
{
  "VoiceID": "A7C41E52-90D3-4B6F-8E15-3D2F60B9C874"
}
```

نکته‌ها:

- محتوای Base64 را با `base64_encode(file_get_contents($path))` از فایل روی سرور بسازید.

### دریافت مشخصات فایل صوتی — Voice/Get

مشخصات یک فایل صوتی ذخیره‌شده.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `VoiceID` | string | بله | شناسه‌ی فایل صوتی | `A7C41E52-90D3-4B6F-8E15-3D2F60B9C874` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/voice-get.php';

$result = zarincall_voice_get('A7C41E52-90D3-4B6F-8E15-3D2F60B9C874');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$voice = $result['data']['Data'];
echo esc_html($voice['Title']) . ' - ' . (int)$voice['Duration'] . ' ثانیه';
```

نمونه خروجی `data`:

```json
{
  "Data": {
    "VoiceID": "A7C41E52-90D3-4B6F-8E15-3D2F60B9C874",
    "AddDate": "2026-03-21T09:00:00",
    "AddDateFarsi": "1405/1/1 09:00:00",
    "Title": "پیام خوش‌آمد",
    "Duration": 18,
    "VoiceStatus": 2,
    "MediaTypeName": "audio/mpeg",
    "DataSize": 288044,
    "StoreForEver": false
  }
}
```

نکته‌ها:

- فیلد `Duration` به ثانیه و `DataSize` به بایت است. مقدار `VoiceStatus` یکی از اعداد `0`، `2` و `3` است.

### حذف فایل صوتی — Voice/Delete

حذف یک فایل صوتی ذخیره‌شده.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `VoiceID` | string | بله | شناسه‌ی فایل صوتی | `A7C41E52-90D3-4B6F-8E15-3D2F60B9C874` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/voice-delete.php';

$result = zarincall_voice_delete('A7C41E52-90D3-4B6F-8E15-3D2F60B9C874');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
echo 'فایل صوتی حذف شد.';
```

خروجی `data` در این سرویس همیشه `null` است؛ `success` نتیجه را نشان می‌دهد.

نکته‌ها:

- این سرویس فایل صوتی را از حساب شما حذف می‌کند. پیش از فراخوانی، شناسه را بررسی کنید.

### فهرست فایل‌های صوتی — Voice/List

فهرست صفحه‌بندی‌شده‌ی فایل‌های صوتی حساب.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `AddDateFrom` | string | خیر | ثبت‌شده از این تاریخ میلادی | `2026-03-21T00:00:00` |
| `AddDateTo` | string | خیر | ثبت‌شده تا این تاریخ میلادی | `2026-04-20T23:59:59` |
| `VoiceStatus` | integer | خیر | وضعیت فایل صوتی: `0`، `2` یا `3` | `2` |
| `Page` | integer | خیر | شماره‌ی صفحه؛ پیش‌فرض `1` | `1` |
| `PageSize` | integer | خیر | تعداد در هر صفحه؛ پیش‌فرض `100` | `100` |
| `Search` | string | خیر | کلیدواژه‌ی جستجو | `خوش‌آمد` |

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/voice-list.php';

$result = zarincall_voice_list();
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
foreach ($result['data']['DataList'] ?? [] as $voice) {
    echo esc_html($voice['Title']) . '<br>';
}
```

نمونه خروجی `data`:

```json
{
  "DataList": [
    {
      "VoiceID": "A7C41E52-90D3-4B6F-8E15-3D2F60B9C874",
      "AddDate": "2026-03-21T09:00:00",
      "AddDateFarsi": "1405/1/1 09:00:00",
      "Title": "پیام خوش‌آمد",
      "Duration": 18,
      "VoiceStatus": 2,
      "MediaTypeName": "audio/mpeg",
      "DataSize": 288044,
      "StoreForEver": false
    }
  ]
}
```

نکته‌ها:

- همه‌ی پارامترها اختیاری‌اند؛ بدون آرگومان، صفحه‌ی اول با ۱۰۰ فایل برمی‌گردد.

### دریافت محتوای فایل صوتی — Voice/Download

دریافت نام و محتوای Base64 فایل صوتی.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `VoiceId` | string | بله | شناسه‌ی فایل صوتی | `A7C41E52-90D3-4B6F-8E15-3D2F60B9C874` |

مهلت پیش‌فرض این سرویس ۱۲۰ ثانیه است؛ دلیل: دریافت فایل حجیم.

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/voice-download.php';

$result = zarincall_voice_download('A7C41E52-90D3-4B6F-8E15-3D2F60B9C874');
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$file  = $result['data'];
$saved = wp_upload_bits($file['FileName'], null, base64_decode($file['FileByteBase64']));
```

نمونه خروجی `data`:

```json
{
  "FileName": "welcome.wav",
  "FileByteBase64": "UklGRiQAAABXQVZF..."
}
```

نکته‌ها:

- محتوای فایل با `base64_decode` به فایل صوتی تبدیل می‌شود.

### تبدیل متن به فایل صوتی — Voice/TextToVoice

ساخت فایل صوتی از متن با گوینده‌ی آقا یا خانم.

| نام | نوع | اجباری | توضیح | نمونه‌مقدار |
|---|---|---|---|---|
| `Title` | string | بله | عنوان فایل صوتی | `پیام خوش‌آمد` |
| `Gender` | integer | بله | گوینده: آقا `1`، خانم `2` | `2` |
| `Text` | string | بله | متنی که به صوت تبدیل می‌شود | `به فروشگاه ما خوش آمدید.` |
| `SaveDays` | integer | بله | مدت نگه‌داری فایل به روز؛ `0` یعنی فقط تبدیل | `7` |
| `SpeechType` | integer | بله | موتور تبدیل: هوش مصنوعی `1`، نسل قبل `2` | `1` |

مهلت پیش‌فرض این سرویس ۱۲۰ ثانیه است؛ دلیل: پردازش زمان‌بر متن و دریافت فایل حجیم.

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/voice-text-to-voice.php';

$result = zarincall_voice_text_to_voice('پیام خوش‌آمد', 2, 'به فروشگاه ما خوش آمدید.', 7, 1);
if (!$result['success']) {
    wp_die(esc_html($result['message']));
}
$voice_id = $result['data']['VoiceID'];
```

نمونه خروجی `data`:

```json
{
  "VoiceID": "A7C41E52-90D3-4B6F-8E15-3D2F60B9C874",
  "VoiceBase64": null
}
```

نکته‌ها:

- با `SaveDays` بزرگ‌تر از صفر، فایل در حساب شما نگه‌داری می‌شود و `VoiceID` برمی‌گردد.
- با `SaveDays = 0` فایل نگه‌داری نمی‌شود و محتوای آن در `VoiceBase64` برمی‌گردد.

## ۷. سناریوهای پرکاربرد

در هر سه سناریو، ورودی پیش از ارسال بررسی می‌شود، هر مرحله فقط یک فراخوانی دارد و پس از `success === false` پیام نمایش داده می‌شود و برنامه متوقف می‌شود. هیچ فراخوانی به‌صورت خودکار تکرار نمی‌شود.

### سناریوی ۱: ورود با کد تایید تلفنی

کد با `random_int` در سرور ساخته و با `set_transient` به مدت ۲ دقیقه نگه‌داری می‌شود. ارسال مجدد به همان شماره تا ۲ دقیقه ممکن نیست و هر کد فقط یک بار بررسی می‌شود.

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-send-otp.php';
add_action('wp_ajax_nopriv_my_plugin_send_otp', function () {
    check_ajax_referer('my_plugin_otp');
    $number = sanitize_text_field(wp_unslash($_POST['number'] ?? ''));
    if (!preg_match('/^0\d{10}$/', $number)) { wp_send_json_error('شماره معتبر نیست.'); }
    $id = md5($number);
    if (get_transient('my_plugin_lock_' . $id)) { wp_send_json_error('برای ارسال مجدد ۲ دقیقه صبر کنید.'); }
    $code = (string)random_int(100000, 999999);
    set_transient('my_plugin_lock_' . $id, 1, 2 * MINUTE_IN_SECONDS);
    set_transient('my_plugin_otp_' . $id, $code, 2 * MINUTE_IN_SECONDS);
    $result = zarincall_message_send_otp($code, $number);
    if (!$result['success']) { wp_send_json_error(esc_html($result['message'])); }
    wp_send_json_success('کد تایید با تماس تلفنی ارسال شد.');
});
add_action('wp_ajax_nopriv_my_plugin_verify_otp', function () {
    check_ajax_referer('my_plugin_otp');
    $key   = 'my_plugin_otp_' . md5(sanitize_text_field(wp_unslash($_POST['number'] ?? '')));
    $input = sanitize_text_field(wp_unslash($_POST['code'] ?? ''));
    $code  = (string)get_transient($key);
    delete_transient($key); // هر کد فقط یک بار بررسی می‌شود
    if ($code === '' || !hash_equals($code, $input)) { wp_send_json_error('کد نادرست یا منقضی است.'); }
    // شماره تایید شد؛ کاربر را در همین نقطه وارد سایت کنید
    wp_send_json_success('شماره تایید شد.');
});
```

> **هشدار:** کد تایید را هرگز در پاسخ AJAX یا REST و در لاگ برنگردانید.

### سناریوی ۲: پیام صوتی از روی متن

متن به فایل صوتی تبدیل، پیام ارسال و `MsgID` نگه‌داری می‌شود. وضعیت پیام در یک درخواست جداگانه دریافت می‌شود.

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/voice-text-to-voice.php';
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-send.php';
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-get.php';
add_action('admin_post_my_plugin_send_voice', function () {
    check_admin_referer('my_plugin_voice');
    if (!current_user_can('manage_options')) { wp_die('دسترسی غیرمجاز'); }
    $text   = sanitize_textarea_field(wp_unslash($_POST['text'] ?? ''));
    $number = sanitize_text_field(wp_unslash($_POST['number'] ?? ''));
    if ($text === '' || !preg_match('/^0\d{10}$/', $number)) { wp_die('متن یا شماره معتبر نیست.'); }
    $voice = zarincall_voice_text_to_voice('پیام سایت', 2, $text, 7, 1); // نگه‌داری فایل: ۷ روز
    if (!$voice['success']) { wp_die(esc_html($voice['message'])); }
    $sent = zarincall_message_send($voice['data']['VoiceID'], [$number]);
    if (!$sent['success']) { wp_die(esc_html($sent['message'])); }
    update_user_meta(get_current_user_id(), 'my_plugin_msg_id', $sent['data']['MsgID']);
    echo 'پیام صوتی ارسال شد.';
});
add_action('admin_post_my_plugin_voice_status', function () {
    check_admin_referer('my_plugin_voice');
    if (!current_user_can('manage_options')) { wp_die('دسترسی غیرمجاز'); }
    $msg_id = get_user_meta(get_current_user_id(), 'my_plugin_msg_id', true);
    $status = zarincall_message_get($msg_id);
    if (!$status['success']) { wp_die(esc_html($status['message'])); }
    echo 'تعداد موفق: ' . (int)$status['data']['Data']['RecSuccess'];
});
```

### سناریوی ۳: بررسی مانده‌ی اعتبار پیش از ارسال گروهی

حداقل اعتبار را متناسب با برنامه‌ی خود تعیین کنید. شماره‌ها در فرم، هر کدام در یک خط وارد می‌شوند.

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/user-get-pulse.php';
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-send.php';

add_action('admin_post_my_plugin_send_group', function () {
    check_admin_referer('my_plugin_group');
    if (!current_user_can('manage_options')) { wp_die('دسترسی غیرمجاز'); }
    $voice_id = sanitize_text_field(wp_unslash($_POST['voice_id'] ?? ''));
    $lines    = explode("\n", sanitize_textarea_field(wp_unslash($_POST['numbers'] ?? '')));
    $numbers  = preg_grep('/^0\d{10}$/', array_unique(array_map('trim', $lines)));
    if ($voice_id === '' || !$numbers) { wp_die('فایل صوتی یا شماره‌ی معتبر وارد نشده است.'); }

    $balance = zarincall_user_get_pulse();
    if (!$balance['success']) { wp_die(esc_html($balance['message'])); }

    $minimum = 1000; // حداقل اعتبار برنامه‌ی شما به پالس
    if ((int)$balance['data']['Pulse'] < $minimum) { wp_die('اعتبار برای ارسال گروهی کافی نیست.'); }

    $sent = zarincall_message_send($voice_id, $numbers);
    if (!$sent['success']) { wp_die(esc_html($sent['message'])); }
    echo 'ارسال گروهی ثبت شد. شناسه‌ی پیام: ' . esc_html($sent['data']['MsgID']);
});
```

## ۸. بررسی اتصال و کلید

این دو گام هیچ تماسی برقرار نمی‌کنند.

**گام ۱ — مسیر شبکه.** دستور زیر را روی سرور سایت اجرا کنید:

```bash
curl https://ws.zarincall.ir/apiv2/Connection/Check
```

پاسخ متنی که با `ok` شروع می‌شود یعنی سرور در دسترس است. این سرویس به کلید نیاز ندارد، پس درستی کلید را نشان نمی‌دهد. پاسخ آن JSON نیست و از هسته‌ی SDK فراخوانی نمی‌شود.

**گام ۲ — درستی کلید.** این کد را برای دکمه‌ی «بررسی اتصال» در صفحه‌ی تنظیمات افزونه‌ی خود به کار ببرید:

```php
require_once plugin_dir_path(__FILE__) . 'zarincall/services/user-get-pulse.php';

add_action('admin_init', function () {
    if (!isset($_POST['my_plugin_check']) || !current_user_can('manage_options')) {
        return;
    }
    check_admin_referer('my_plugin_check');
    $result = zarincall_user_get_pulse();
    $text   = $result['success']
        ? 'کلید معتبر است. مانده‌ی اعتبار: ' . (int)$result['data']['Pulse']
        : $result['message'] . ' (کد ' . $result['code'] . ')';
    add_settings_error('my_plugin', 'zarincall_check', esc_html($text), $result['success'] ? 'success' : 'error');
});
```

پیام با `settings_errors('my_plugin')` در همان صفحه نمایش داده می‌شود. موفق بودن یعنی کلید معتبر است و مانده‌ی اعتبار در `Pulse` برمی‌گردد. کد `403` یعنی کلید نامعتبر است یا IP سرور مجاز نیست.

## ۹. مدیریت خطا

فقط `success` را بررسی کنید:

- مقدار `success = true` یعنی پاسخ پردازش شده و قابل استفاده است و نتیجه در `data` قرار دارد.
- هر مقدار دیگری یعنی درخواست ناموفق بوده است؛ دلیل در `message` و معادل عددی همان دلیل در `code` است.
- مقدار `code = 403` یعنی مشکل کلید یا محدودیت IP آن.

کد HTTP در خروجی این SDK وجود ندارد و همه‌ی پاسخ‌ها، حتی ۴۰۳، با همان قالب چهارکلیدی برمی‌گردند.

| خطای رایج | راه‌حل |
|---|---|
| کلید تعریف نشده است | `ZARINCALL_TOKEN` را در `wp-config.php`، پیش از بارگذاری `wp-settings.php`، تعریف کنید |
| مسیر خروجی هاست اشتراکی بسته است | از پشتیبانی هاست بخواهید دسترسی خروجی به `ws.zarincall.ir` روی پورت 443 را باز کند |
| خطای SSL در هاست‌های قدیمی | گواهی‌های هاست را به‌روزرسانی کنید؛ خاموش کردن `ZARINCALL_SSL_VERIFY` راه‌حل درست نیست |
| افزونه‌ی امنیتی درخواست خروجی را مسدود می‌کند | دامنه‌ی `ws.zarincall.ir` را در آن افزونه مجاز کنید |
| اعتبار حساب کافی نیست | مانده‌ی اعتبار را پیش از ارسال با `User/GetPulse` یا در `https://my.zarincall.ir` بررسی کنید |

> **از حلقه‌ی بی‌نهایت پرهیز کنید.** اگر پاسخ `success` نبود، دوباره تلاش نکنید. حلقه‌ی مدیریت‌نشده هم منابع سرور را مصرف می‌کند و هم برای شما هزینه دارد.

## ۱۰. نکات امنیتی و عملیاتی وردپرس

- توکن را فقط در `wp-config.php` نگه دارید و هرگز در `wp_options` عمومی، فایل قالب یا مخزن گیت قرار ندهید.
- توابع SDK را فقط سمت سرور اجرا کنید؛ توکن هرگز نباید به JavaScript یا پاسخ REST برسد.
- هر endpoint یا `admin-ajax` که SDK را صدا می‌زند باید `nonce` و `current_user_can` را بررسی کند. در فرم ورود که کاربر هنوز وارد نشده است، `nonce` و محدودیت زمانی ارسال را به کار ببرید.
- پس از تحویل پروژه کلید را حذف کنید تا مالک سایت کلید خودش را بسازد؛ مسئولیت تماس‌ها با مالک کلید است.
- روی فرم‌ها قفل ضد ارسال دوباره بگذارید.
- ورودی کاربر را پیش از ارسال با توابع `sanitize_*` وردپرس پاک‌سازی و قالب آن را بررسی کنید.
- همه‌ی توابع داخل `function_exists` تعریف شده‌اند تا با افزونه‌های دیگری که همین SDK را دارند تداخل نکنند. در این حالت ثابت‌های تنظیمات نیز میان آن افزونه‌ها مشترک است؛ به همین دلیل تعریف کلید در `wp-config.php` توصیه می‌شود.

## ۱۱. پشتیبانی و منابع

- وب‌سایت: `https://www.zarincall.ir`
- پنل کاربری: `https://my.zarincall.ir`
- نمونه‌کد سایر زبان‌ها: `https://ws.zarincall.ir/code`
- محیط تست: `https://ws.zarincall.ir/test`
- مستند OpenAPI: `https://ws.zarincall.ir/json`
- مستندات Postman: `https://documenter.getpostman.com/view/15680541/TzRPjUYw`
- مخزن: `https://github.com/zarincall`
- تعرفه‌ها: `https://www.zarincall.ir/pricing/`
- تلفن: `90009955`
- ایمیل: `info@zarincall.ir`
- نشانی: تهران، خیابان مطهری، پلاک ۲۸
- شبکه‌های اجتماعی: تلگرام `https://t.me/zarincall`، بله `https://ble.ir/zarincall`، روبیکا `https://rubika.ir/zarincall`، اینستاگرام `https://instagram.com/zarincall`، لینکدین `https://linkedin.com/company/zarincall`
