<?php
/**
 * ZarinCall WordPress SDK
 * دریافت مشخصات فایل صوتی
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_voice_get')) {
    /**
     * مشخصات یک فایل صوتی ذخیره‌شده
     *
     * @param string $voice_id شناسه‌ی فایل صوتی
     * @param int    $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array مشخصات فایل صوتی در $result['Data']
     */
    function zarincall_v2_voice_get($voice_id, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_request('https://ws.zarincall.ir/apiv2/Voice/Get', [
            'VoiceID' => (string)$voice_id,
        ], $timeout);
    }
}
