<?php
/**
 * ZarinCall WordPress SDK
 * حذف فایل صوتی
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_voice_delete')) {
    /**
     * حذف یک فایل صوتی ذخیره‌شده
     *
     * @param string $voice_id شناسه‌ی فایل صوتی
     * @param int    $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array این سرویس فیلد نتیجه ندارد؛ موفق بودن آن در $result['R_Success'] است
     */
    function zarincall_v2_voice_delete($voice_id, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_request('https://ws.zarincall.ir/apiv2/Voice/Delete', [
            'VoiceID' => (string)$voice_id,
        ], $timeout);
    }
}
