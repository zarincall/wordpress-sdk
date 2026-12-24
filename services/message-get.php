<?php
/**
 * ZarinCall WordPress SDK
 * دریافت اطلاعات پیام صوتی
 *
 * @package  ZARINCALL
 * @version  1.1.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_message_get')) {
    /**
     * وضعیت ارسال و تعداد موفق و ناموفق یک پیام
     *
     * @param string $msg_id  شناسه‌ی پیام
     * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array اطلاعات پیام در $result['data']['Data']
     */
    function zarincall_message_get($msg_id, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Message/Get', [
            'MsgID' => (string)$msg_id,
        ], $timeout);
    }
}
