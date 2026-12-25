<?php
/**
 * ZarinCall WordPress SDK
 * پایان نشست
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_v2_connection_terminate')) {
    /**
     * خاتمه دادن به یک نشست
     *
     * @param string $user_id شناسه‌ی کاربر
     * @param string $id      شناسه‌ی نشست
     * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array این سرویس فیلد نتیجه ندارد؛ موفق بودن آن در $result['R_Success'] است
     */
    function zarincall_v2_connection_terminate($user_id, $id, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_v2_request('https://ws.zarincall.ir/apiv2/Connection/Terminate', [
            'UserID' => (string)$user_id,
            'ID'     => (string)$id,
        ], $timeout);
    }
}
