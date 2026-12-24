<?php
/**
 * ZarinCall WordPress SDK
 * ارسال پیام صوتی هوشمند
 *
 * @package  ZARINCALL
 * @version  1.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_message_send_smart')) {
    /**
     * تبدیل متن اختصاصی هر گیرنده به صوت و برقراری تماس
     *
     * @param array $data    فهرست پیام‌ها؛ هر عضو آرایه‌ای با کلیدهای Text، Number، Gender و SpeechType (اجباری) و Digit و Sms (اختیاری)
     * @param int   $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۱۲۰ ثانیه (تبدیل متن به صوت و ارسال گروهی)
     * @return array شناسه‌ی پیام‌ها در $result['data']['MsgIDs']
     */
    function zarincall_message_send_smart($data, $timeout = 120)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Message/SendSmart', [
            'Data' => array_values((array)$data),
        ], $timeout);
    }
}
