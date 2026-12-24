<?php
/**
 * ZarinCall WordPress SDK
 * هسته — تنها فایلی که درخواست HTTP ارسال می‌کند
 *
 * @package  ZARINCALL
 * @version  1.0.2
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/config.php';

// پیام پیش‌فرض خطا وقتی سرویس پیامی نداده باشد
if (!defined('ZARINCALL_DEFAULT_MESSAGE')) {
    define('ZARINCALL_DEFAULT_MESSAGE', 'درخواست ناموفق بود.');
}

if (!function_exists('zarincall_request')) {
    /**
     * ارسال درخواست به وب‌سرویس‌های زرین کال
     *
     * @param string $url     آدرس کامل و ثابت سرویس
     * @param array  $data    بدنه‌ی درخواست
     * @param int    $timeout مهلت پاسخ به ثانیه — از سرویس می‌آید (پیش‌فرض همان سرویس یا مقدار کاربر)
     * @return array success / code / message / data
     */
    function zarincall_request($url, array $data = [], $timeout = ZARINCALL_TIMEOUT)
    {
        // ۱) نمونه‌ی خروجی — قبل از try ساخته می‌شود و در هر شرایطی همین برگردانده می‌شود
        $result = zarincall_error(ZARINCALL_DEFAULT_MESSAGE);

        try {
            // ۲) ارتباط با سرور
            // wp_json_encode استثنا نمی‌دهد و در صورت شکست false برمی‌گرداند؛
            // بدنه‌ی خالی نباید ارسال شود، پس شکست encode هم به catch می‌رود
            // پارامترهای بدون مقدار حذف می‌شوند؛ (object) باعث می‌شود بدنه‌ی خالی {} باشد نه []
            $fields = array_filter($data, static function ($value) {
                return $value !== null;
            });
            $body = wp_json_encode((object)$fields, JSON_UNESCAPED_UNICODE);

            if ($body === false) {
                throw new RuntimeException('بدنه‌ی درخواست به JSON تبدیل نشد.');
            }

            $response = wp_remote_post($url, [
                'timeout'   => $timeout,
                'sslverify' => ZARINCALL_SSL_VERIFY,
                'headers'   => [
                    'Content-Type'  => 'application/json',
                    'Accept'        => 'application/json',
                    'Authorization' => 'Bearer ' . ZARINCALL_TOKEN,
                ],
                'body'      => $body,
            ]);

            // خطای اتصال → استثنا → catch
            if (is_wp_error($response)) {
                throw new RuntimeException($response->get_error_message());
            }

            // پاسخ سرور، با هر کد HTTP، به قالب استاندارد تبدیل می‌شود
            // JSON نامعتبر یا خارج از قالب → استثنا → catch
            $envelope = json_decode(wp_remote_retrieve_body($response), true, 512, JSON_THROW_ON_ERROR);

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
            $result['data']    = $output;

        } catch (Throwable $e) {
            // ۳) هر خطایی (اتصال، مهلت پاسخ، SSL، JSON نامعتبر) — فقط message پر می‌شود
            $result['message'] = $e->getMessage() !== '' ? $e->getMessage() : get_class($e);
        }

        // ۴) تنها نقطه‌ی بازگشت
        return $result;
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
