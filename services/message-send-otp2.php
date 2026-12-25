<?php
/**
 * ZarinCall WordPress SDK
 * ارسال کد تایید با پیش‌اعلان (OTP2)
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_message_send_otp2')) {
    /**
     * پخش پیام صوتی دلخواه پیش از خواندن کد تایید
     *
     * @param string $voice_id شناسه‌ی فایل صوتی پیش‌اعلان
     * @param string $code     کد تاییدی که برای گیرنده خوانده می‌شود
     * @param string $number   شماره‌ی موبایل یا تلفن ثابت گیرنده با صفر ابتدایی
     * @param int    $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array شناسه‌ی پیام در $result['MsgID']
     */
    function zarincall_v2_message_send_otp2($voice_id, $code, $number, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_request('https://ws.zarincall.ir/apiv2/Message/SendOTP2', [
            'VoiceId' => (string)$voice_id,
            'Code'    => (string)$code,
            'Number'  => (string)$number,
        ], $timeout);
    }
}
