<?php
/**
 * ZarinCall WordPress SDK
 * بررسی اتصال
 *
 * @package  ZARINCALL
 * @version  1.1.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_connection_check')) {
    /**
     * بررسی در دسترس بودن سرور زرین کال
     *
     * @param int $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array متن پاسخ سرور در $result['data']
     */
    function zarincall_connection_check($timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_send('GET', 'https://ws.zarincall.ir/apiv2/Connection/Check', [], $timeout);
    }
}
