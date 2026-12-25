<?php
/**
 * ZarinCall WordPress SDK
 * انتقال اعتبار به کاربر
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_user_transfer_pulse')) {
    /**
     * انتقال پالس از حساب کسب‌وکار به کاربر زیرمجموعه
     *
     * @param string $user_id      شناسه‌ی کاربر گیرنده‌ی اعتبار
     * @param int    $pulse_amount مقدار پالس برای انتقال
     * @param string $description  شرح انتقال
     * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array این سرویس فیلد نتیجه ندارد؛ موفق بودن آن در $result['R_Success'] است
     */
    function zarincall_v2_user_transfer_pulse($user_id, $pulse_amount, $description, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_request('https://ws.zarincall.ir/apiv2/User/TransferPulse', [
            'UserID'      => (string)$user_id,
            'PulseAmount' => (int)$pulse_amount,
            'Description' => (string)$description,
        ], $timeout);
    }
}
