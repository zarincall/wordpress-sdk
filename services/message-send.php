<?php
/**
 * ZarinCall WordPress SDK
 * ارسال پیام صوتی
 *
 * @package  ZARINCALL
 * @version  1.0.2
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_message_send')) {
    /**
     * ارسال پیام صوتی به یک یا چند گیرنده
     *
     * @param string $voice_id شناسه‌ی فایل صوتی
     * @param array  $numbers  شماره‌ی گیرندگان با صفر ابتدایی
     * @param int    $timeout  مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۱۲۰ ثانیه (ارسال تکی و گروهی)
     * @return array شناسه‌ی پیام در $result['data']['MsgID']
     */
    function zarincall_message_send($voice_id, $numbers, $timeout = 120)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Message/Send', [
            'VoiceId' => (string)$voice_id,
            'Numbers' => array_values((array)$numbers),
        ], $timeout);
    }
}
