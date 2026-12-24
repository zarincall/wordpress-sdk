<?php
/**
 * ZarinCall WordPress SDK
 * دریافت مانده‌ی اعتبار
 *
 * @package  ZARINCALL
 * @version  1.1.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_user_get_pulse')) {
    /**
     * مانده‌ی اعتبار حساب بر حسب پالس
     *
     * @param int $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array مانده‌ی اعتبار در $result['data']['Pulse']
     */
    function zarincall_user_get_pulse($timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/User/GetPulse', [], $timeout);
    }
}
