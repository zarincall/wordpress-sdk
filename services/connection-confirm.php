<?php
/**
 * ZarinCall WordPress SDK
 * تایید نشست
 *
 * @package  ZARINCALL
 * @version  1.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_connection_confirm')) {
    /**
     * تایید توکن موقت با کد پیامک‌شده و دریافت شناسه‌ی نشست
     *
     * @param string $token       توکن موقت دریافت‌شده از Connection/New
     * @param string $verify_code کد پیامک‌شده به کاربر
     * @param int    $timeout     مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (سرویس سبک، از تنظیم سراسری)
     * @return array شناسه‌ی نشست در $result['data']['ID']
     */
    function zarincall_connection_confirm($token, $verify_code, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Connection/Confirm', [
            'Token'      => (string)$token,
            'VerifyCode' => (string)$verify_code,
        ], $timeout);
    }
}
