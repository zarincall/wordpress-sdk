<?php
/**
 * ZarinCall WordPress SDK
 * دریافت محتوای فایل صوتی
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_voice_download')) {
    /**
     * دریافت نام و محتوای Base64 فایل صوتی
     *
     * @param string $voice_id شناسه‌ی فایل صوتی
     * @param int    $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نام و محتوای فایل در $result['FileName'] و $result['FileByteBase64']
     */
    function zarincall_v2_voice_download($voice_id, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_request('https://ws.zarincall.ir/apiv2/Voice/Download', [
            'VoiceId' => (string)$voice_id,
        ], $timeout);
    }
}
