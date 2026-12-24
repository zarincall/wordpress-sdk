<?php
/**
 * ZarinCall WordPress SDK
 * بارگذاری فایل صوتی
 *
 * @package  ZARINCALL
 * @version  1.1.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_voice_upload_base64')) {
    /**
     * بارگذاری فایل صوتی با محتوای Base64
     *
     * @param string $file_name        نام فایل همراه با پسوند
     * @param string $file_byte_base64 محتوای فایل به‌صورت Base64
     * @param int    $timeout          مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array شناسه‌ی فایل صوتی در $result['data']['VoiceID']
     */
    function zarincall_voice_upload_base64($file_name, $file_byte_base64, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Voice/UploadBase64', [
            'FileName'       => (string)$file_name,
            'FileByteBase64' => (string)$file_byte_base64,
        ], $timeout);
    }
}
