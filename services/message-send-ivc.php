<?php
/**
 * ZarinCall WordPress SDK
 * ارسال پیام صوتی تعاملی
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_message_send_ivc')) {
    /**
     * تماس تعاملی با دریافت عدد از مخاطب و ارسال پیامک
     *
     * @param string $voice_id شناسه‌ی فایل صوتی
     * @param array  $numbers  شماره‌ی گیرندگان با صفر ابتدایی
     * @param int    $digit    عددی که مخاطب شماره‌گیری می‌کند
     * @param string $sms      متن پیامک تعاملی
     * @param int    $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array شناسه‌ی پیام در $result['MsgID']
     */
    function zarincall_v2_message_send_ivc($voice_id, $numbers, $digit, $sms, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_request('https://ws.zarincall.ir/apiv2/Message/SendIVC', [
            'VoiceId' => (string)$voice_id,
            'Numbers' => array_values((array)$numbers),
            'Digit'   => (int)$digit,
            'Sms'     => (string)$sms,
        ], $timeout);
    }
}

if (!function_exists('zarincall_v2_message_send_ivc_get')) {
    /**
     * تماس تعاملی با متد GET
     *
     * در متد GET، کلید در آدرس ارسال می‌شود و ممکن است در لاگ سرور یا پروکسی بماند؛ نسخه‌ی POST پیشنهاد می‌شود.
     *
     * @param string      $voice_id شناسه‌ی فایل صوتی
     * @param string      $numbers  شماره‌ی گیرنده با صفر ابتدایی
     * @param int         $digit    عددی که مخاطب شماره‌گیری می‌کند
     * @param string|null $sms      متن پیامک تعاملی؛ اختیاری
     * @param int         $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array شناسه‌ی پیام در $result['MsgID']
     */
    function zarincall_v2_message_send_ivc_get($voice_id, $numbers, $digit, $sms = null, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_send('GET', 'https://ws.zarincall.ir/apiv2/Message/SendIVC', [
            'apikey'  => ZARINCALL_TOKEN,
            'voiceId' => (string)$voice_id,
            'numbers' => (string)$numbers,
            'digit'   => (int)$digit,
            'sms'     => $sms,
        ], $timeout);
    }
}
