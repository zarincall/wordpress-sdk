<?php
/**
 * ZarinCall WordPress SDK
 * دریافت مانده‌ی اعتبار
 *
 * @package  ZARINCALL
 * @version  1.0.1
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_user_get_pulse')) {
    /**
     * مانده‌ی اعتبار حساب بر حسب پالس
     *
     * @param int $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (سرویس سبک، از تنظیم سراسری)
     * @return array مانده‌ی اعتبار در $result['data']['Pulse']
     */
    function zarincall_user_get_pulse($timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/User/GetPulse', [], $timeout);
    }
}
