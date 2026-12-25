<?php
/**
 * ZarinCall WordPress SDK
 * دریافت اطلاعات پیام صوتی
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_message_get')) {
    /**
     * وضعیت ارسال و تعداد موفق و ناموفق یک پیام
     *
     * @param string $msg_id  شناسه‌ی پیام
     * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array اطلاعات پیام در $result['Data']
     */
    function zarincall_v2_message_get($msg_id, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_request('https://ws.zarincall.ir/apiv2/Message/Get', [
            'MsgID' => (string)$msg_id,
        ], $timeout);
    }
}
