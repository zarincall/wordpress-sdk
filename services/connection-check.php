<?php
/**
 * ZarinCall WordPress SDK
 * بررسی اتصال
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_connection_check')) {
    /**
     * بررسی در دسترس بودن سرور زرین کال
     *
     * @param int $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array متن پاسخ سرور در $result['R_Message']
     */
    function zarincall_v2_connection_check($timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_send('GET', 'https://ws.zarincall.ir/apiv2/Connection/Check', [], $timeout);
    }
}
