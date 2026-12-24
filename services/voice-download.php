<?php
/**
 * ZarinCall WordPress SDK
 * دریافت محتوای فایل صوتی
 *
 * @package  ZARINCALL
 * @version  1.1.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_voice_download')) {
    /**
     * دریافت نام و محتوای Base64 فایل صوتی
     *
     * @param string $voice_id شناسه‌ی فایل صوتی
     * @param int    $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نام و محتوای فایل در $result['data']['FileName'] و $result['data']['FileByteBase64']
     */
    function zarincall_voice_download($voice_id, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Voice/Download', [
            'VoiceId' => (string)$voice_id,
        ], $timeout);
    }
}
