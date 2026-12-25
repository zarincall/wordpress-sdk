<?php
/**
 * ZarinCall WordPress SDK
 * حذف پیام صوتی
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_message_delete')) {
    /**
     * حذف یک پیام ارسالی
     *
     * @param string $msg_id  شناسه‌ی پیام
     * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array این سرویس فیلد نتیجه ندارد؛ موفق بودن آن در $result['R_Success'] است
     */
    function zarincall_v2_message_delete($msg_id, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_request('https://ws.zarincall.ir/apiv2/Message/Delete', [
            'MsgID' => (string)$msg_id,
        ], $timeout);
    }
}
