<?php
/**
 * ZarinCall WordPress SDK
 * هسته؛ تنها فایلی که درخواست HTTP ارسال می‌کند
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/config.php';

// پیشوند zarincall_v2_ توابع این نسخه را از نسخه‌ی 1 در افزونه‌های دیگر همان سایت جدا می‌کند

// پیام پیش‌فرض خطا پیش از دریافت پاسخ سرور
if (!defined('ZARINCALL_DEFAULT_MESSAGE')) {
    define('ZARINCALL_DEFAULT_MESSAGE', 'درخواست ناموفق بود.');
}

if (!function_exists('zarincall_v2_send')) {
    /**
     * ارسال درخواست GET یا POST به وب‌سرویس‌های زرین کال
     *
     * @param string $method  متد HTTP
     * @param string $url     آدرس کامل و ثابت سرویس
     * @param array  $data    ورودی سرویس؛ در POST بدنه‌ی JSON و در GET پارامترهای آدرس
     * @param int    $timeout مقدار Timeout به ثانیه
     * @return array فیلدهای پاسخ با همان نام OpenAPI
     */
    function zarincall_v2_send($method, $url, array $data = [], $timeout = ZARINCALL_TIMEOUT)
    {
        // ۱) نمونه‌ی خروجی — قبل از try ساخته می‌شود و در هر شرایطی همین برگردانده می‌شود
        $result = zarincall_v2_error(ZARINCALL_DEFAULT_MESSAGE);

        try {
            // ۲) ارتباط با سرور
            // پارامترهای بدون مقدار حذف می‌شوند؛ (object) باعث می‌شود بدنه‌ی خالی {} باشد نه []
            $fields = array_filter($data, static function ($value) {
                return $value !== null;
            });
            $args = [
                'timeout'   => $timeout,
                'sslverify' => ZARINCALL_SSL_VERIFY,
                'headers'   => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Bearer ' . ZARINCALL_TOKEN,
                ],
            ];

            // درخواست GET بدنه و هدر Content-Type ندارد
            if ($method === 'GET') {
                $query = http_build_query($fields, '', '&', PHP_QUERY_RFC3986);
                $reply = wp_remote_get($query === '' ? $url : $url . '?' . $query, $args);
            } else {
                $args['headers']['Content-Type'] = 'application/json';
                $args['body'] = wp_json_encode((object)$fields, JSON_UNESCAPED_UNICODE);

                // تابع wp_json_encode در صورت شکست استثنا نمی‌دهد و false برمی‌گرداند
                if ($args['body'] === false) {
                    throw new RuntimeException('بدنه‌ی درخواست به JSON تبدیل نشد.');
                }
                $reply = wp_remote_post($url, $args);
            }

            // خطای اتصال → استثنا → catch
            if (is_wp_error($reply)) {
                throw new RuntimeException($reply->get_error_message());
            }
            $response = wp_remote_retrieve_body($reply);

            // پاسخ سرور، با هر کد HTTP، همان‌طور که رسیده برگردانده می‌شود
            // JSON نامعتبر یا بدون R_Success → استثنا → catch
            // تنها پاسخ متنی، Connection/Check است که با ok شروع می‌شود؛ متن آن در R_Message می‌آید
            $text    = trim($response, "\" \r\n");
            $is_text = substr($url, -17) === '/Connection/Check' && strpos($text, 'ok') === 0;
            $answer  = $is_text
                ? ['R_Success' => true, 'R_Code' => 0, 'R_Error' => null, 'R_Message' => $text]
                : json_decode($response, true, 512, JSON_THROW_ON_ERROR);

            if (!is_array($answer) || !is_bool($answer['R_Success'] ?? null)) {
                throw new UnexpectedValueException('پاسخ سرور قالب استاندارد ندارد.');
            }

            // پر کردن result — آخرین دستور داخل try
            $result = $answer;

        } catch (Throwable $e) {
            // ۳) هر خطایی (اتصال، Timeout، SSL، JSON نامعتبر) — فقط R_Message پر می‌شود
            // متن خطای وردپرس ممکن است آدرس کامل را داشته باشد؛ پارامترهای آن، از جمله کلید، حذف می‌شود
            $error = preg_replace('/\?\S*/', '', $e->getMessage());
            $result['R_Message'] = $error !== '' ? $error : get_class($e);
        }

        // ۴) تنها نقطه‌ی بازگشت
        return $result;
    }
}

if (!function_exists('zarincall_v2_request')) {
    /**
     * ارسال درخواست POST؛ امضا و خروجی این تابع در همه‌ی نسخه‌های 2 ثابت می‌ماند
     *
     * @param string $url     آدرس کامل و ثابت سرویس
     * @param array  $data    بدنه‌ی درخواست
     * @param int    $timeout مقدار Timeout به ثانیه
     * @return array فیلدهای پاسخ با همان نام OpenAPI
     */
    function zarincall_v2_request($url, array $data = [], $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_send('POST', $url, $data, $timeout);
    }
}

if (!function_exists('zarincall_v2_error')) {
    /**
     * ساخت خروجی خطا با همان فیلدهای وضعیت OpenAPI
     *
     * @param string $message متن خطا
     * @param int    $code    کد خطا
     * @return array فیلدهای پاسخ با همان نام OpenAPI
     */
    function zarincall_v2_error($message, $code = 0)
    {
        return [
            'R_Success' => false,
            'R_Code'    => $code,
            'R_Error'   => null,
            'R_Message' => $message,
        ];
    }
}
