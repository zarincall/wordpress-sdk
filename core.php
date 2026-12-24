<?php
/**
 * ZarinCall WordPress SDK
 * هسته؛ تنها فایلی که درخواست HTTP ارسال می‌کند
 *
 * @package  ZARINCALL
 * @version  1.1.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/config.php';

// پیام پیش‌فرض خطا وقتی سرویس پیامی نداده باشد
if (!defined('ZARINCALL_DEFAULT_MESSAGE')) {
    define('ZARINCALL_DEFAULT_MESSAGE', 'درخواست ناموفق بود.');
}

if (!function_exists('zarincall_send')) {
    /**
     * ارسال درخواست GET یا POST به وب‌سرویس‌های زرین کال
     *
     * @param string $method  متد HTTP
     * @param string $url     آدرس کامل و ثابت سرویس
     * @param array  $data    ورودی سرویس؛ در POST بدنه‌ی JSON و در GET پارامترهای آدرس
     * @param int    $timeout مقدار Timeout به ثانیه
     * @return array success / code / message / data
     */
    function zarincall_send($method, $url, array $data = [], $timeout = ZARINCALL_TIMEOUT)
    {
        // ۱) نمونه‌ی خروجی — قبل از try ساخته می‌شود و در هر شرایطی همین برگردانده می‌شود
        $result = zarincall_error(ZARINCALL_DEFAULT_MESSAGE);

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

            // پاسخ سرور، با هر کد HTTP، به قالب استاندارد تبدیل می‌شود
            // JSON نامعتبر یا خارج از قالب → استثنا → catch
            // تنها پاسخ متنی، Connection/Check است که با ok شروع می‌شود و فیلد R_Success ندارد
            $text     = trim($response, "\" \r\n");
            $is_text  = substr($url, -17) === '/Connection/Check' && strpos($text, 'ok') === 0;
            $envelope = $is_text ? ['R_Success' => true] : json_decode($response, true, 512, JSON_THROW_ON_ERROR);

            if (!is_array($envelope) || !array_key_exists('R_Success', $envelope)) {
                throw new UnexpectedValueException('پاسخ سرور قالب استاندارد ندارد.');
            }

            $success = $envelope['R_Success'] === true;
            $code    = (int)($envelope['R_Code'] ?? 0);
            $message = (string)($envelope['R_Message'] ?? '');

            // اگر پیام خالی بود، متن خطای سرویس جای آن می‌نشیند
            if ($message === '') {
                $message = (string)($envelope['R_Error'] ?? '');
            }

            // کاربر هرگز نباید خطای بی‌پیام ببیند
            if ($message === '') {
                $message = $success ? null : ZARINCALL_DEFAULT_MESSAGE;
            }

            // هر فیلدی به‌جز چهار فیلد وضعیت، نتیجه‌ی سرویس است
            unset($envelope['R_Success'], $envelope['R_Code'], $envelope['R_Error'], $envelope['R_Message']);
            $output = $success && $envelope !== [] ? $envelope : null;

            // پر کردن result — آخرین دستور داخل try
            $result['success'] = $success;
            $result['code']    = $code;
            $result['message'] = $message;
            $result['data']    = $is_text ? $text : $output;

        } catch (Throwable $e) {
            // ۳) هر خطایی (اتصال، Timeout، SSL، JSON نامعتبر) — فقط message پر می‌شود
            // متن خطای وردپرس ممکن است آدرس کامل را داشته باشد؛ پارامترهای آن، از جمله کلید، حذف می‌شود
            $error = preg_replace('/\?\S*/', '', $e->getMessage());
            $result['message'] = $error !== '' ? $error : get_class($e);
        }

        // ۴) تنها نقطه‌ی بازگشت
        return $result;
    }
}

if (!function_exists('zarincall_request')) {
    /**
     * ارسال درخواست POST؛ امضا و خروجی این تابع ثابت می‌ماند
     *
     * @param string $url     آدرس کامل و ثابت سرویس
     * @param array  $data    بدنه‌ی درخواست
     * @param int    $timeout مقدار Timeout به ثانیه
     * @return array success / code / message / data
     */
    function zarincall_request($url, array $data = [], $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_send('POST', $url, $data, $timeout);
    }
}

if (!function_exists('zarincall_error')) {
    /**
     * ساخت خروجی خطا با همان ساختار پاسخ موفق
     *
     * @param string $message متن خطا
     * @param int    $code    کد خطا
     * @return array success / code / message / data
     */
    function zarincall_error($message, $code = 0)
    {
        return [
            'success' => false,
            'code'    => $code,
            'message' => $message,
            'data'    => null,
        ];
    }
}
