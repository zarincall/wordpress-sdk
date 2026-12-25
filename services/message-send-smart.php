<?php
/**
 * ZarinCall WordPress SDK
 * ارسال پیام صوتی هوشمند
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_message_send_smart')) {
    /**
     * تبدیل متن اختصاصی هر گیرنده به صوت و برقراری تماس
     *
     * @param array $data    فهرست پیام‌ها؛ هر عضو آرایه‌ای با کلیدهای Text، Number، Gender، SpeechType و Digit (اجباری) و Sms (اختیاری)
     * @param int   $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array شناسه‌ی پیام‌ها در $result['MsgIDs']
     */
    function zarincall_v2_message_send_smart($data, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_request('https://ws.zarincall.ir/apiv2/Message/SendSmart', [
            'Data' => array_values((array)$data),
        ], $timeout);
    }
}
