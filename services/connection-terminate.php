<?php
/**
 * ZarinCall WordPress SDK
 * پایان نشست
 *
 * @package  ZARINCALL
 * @version  1.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_connection_terminate')) {
    /**
     * خاتمه دادن به یک نشست
     *
     * @param string $user_id شناسه‌ی کاربر
     * @param string $id      شناسه‌ی نشست
     * @param int    $timeout مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (سرویس سبک، از تنظیم سراسری)
     * @return array این سرویس فیلد نتیجه ندارد؛ موفق بودن آن در $result['success'] است
     */
    function zarincall_connection_terminate($user_id, $id, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Connection/Terminate', [
            'UserID' => (string)$user_id,
            'ID'     => (string)$id,
        ], $timeout);
    }
}
