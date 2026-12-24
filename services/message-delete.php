<?php
/**
 * ZarinCall WordPress SDK
 * حذف پیام صوتی
 *
 * @package  ZARINCALL
 * @version  1.0.2
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_message_delete')) {
    /**
     * حذف یک پیام ارسالی
     *
     * @param string $msg_id  شناسه‌ی پیام
     * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (سرویس سبک، از تنظیم سراسری)
     * @return array این سرویس فیلد نتیجه ندارد؛ موفق بودن آن در $result['success'] است
     */
    function zarincall_message_delete($msg_id, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Message/Delete', [
            'MsgID' => (string)$msg_id,
        ], $timeout);
    }
}
