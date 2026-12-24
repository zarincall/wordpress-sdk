<?php
/**
 * ZarinCall WordPress SDK
 * حذف فایل صوتی
 *
 * @package  ZARINCALL
 * @version  1.0.2
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_voice_delete')) {
    /**
     * حذف یک فایل صوتی ذخیره‌شده
     *
     * @param string $voice_id شناسه‌ی فایل صوتی
     * @param int    $timeout  مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (سرویس سبک، از تنظیم سراسری)
     * @return array این سرویس فیلد نتیجه ندارد؛ موفق بودن آن در $result['success'] است
     */
    function zarincall_voice_delete($voice_id, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Voice/Delete', [
            'VoiceID' => (string)$voice_id,
        ], $timeout);
    }
}
