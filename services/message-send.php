<?php
/**
 * ZarinCall WordPress SDK
 * ارسال پیام صوتی
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_message_send')) {
    /**
     * ارسال پیام صوتی به یک یا چند گیرنده
     *
     * @param string $voice_id شناسه‌ی فایل صوتی
     * @param array  $numbers  شماره‌ی گیرندگان با صفر ابتدایی
     * @param int    $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array شناسه‌ی پیام در $result['MsgID']
     */
    function zarincall_v2_message_send($voice_id, $numbers, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_request('https://ws.zarincall.ir/apiv2/Message/Send', [
            'VoiceId' => (string)$voice_id,
            'Numbers' => array_values((array)$numbers),
        ], $timeout);
    }
}

if (!function_exists('zarincall_v2_message_send_get')) {
    /**
     * ارسال پیام صوتی با متد GET
     *
     * در متد GET، کلید در آدرس ارسال می‌شود و ممکن است در لاگ سرور یا پروکسی بماند؛ نسخه‌ی POST پیشنهاد می‌شود.
     *
     * @param string $voice_id شناسه‌ی فایل صوتی
     * @param string $numbers  شماره‌ی گیرنده با صفر ابتدایی
     * @param int    $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array شناسه‌ی پیام در $result['MsgID']
     */
    function zarincall_v2_message_send_get($voice_id, $numbers, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_send('GET', 'https://ws.zarincall.ir/apiv2/Message/Send', [
            'apikey'  => ZARINCALL_TOKEN,
            'voiceId' => (string)$voice_id,
            'numbers' => (string)$numbers,
        ], $timeout);
    }
}
