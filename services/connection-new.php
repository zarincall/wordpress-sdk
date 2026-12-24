<?php
/**
 * ZarinCall WordPress SDK
 * ایجاد نشست
 *
 * @package  ZARINCALL
 * @version  1.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_connection_new')) {
    /**
     * ایجاد توکن موقت برای اتصال سامانه‌ی شما به زرین کال
     *
     * @param string $business_id شناسه‌ی کسب‌وکار؛ از پشتیبانی زرین کال دریافت می‌شود
     * @param string $user_id     شناسه‌ی کاربر
     * @param string $mobile      شماره‌ی موبایل کاربر با صفر ابتدایی
     * @param string $description شرح اتصال
     * @param int    $timeout     مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (سرویس سبک، از تنظیم سراسری)
     * @return array توکن موقت در $result['data']['Token']
     */
    function zarincall_connection_new($business_id, $user_id, $mobile, $description, $timeout = ZARINCALL_TIMEOUT)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Connection/New', [
            'BusinessID'  => (string)$business_id,
            'UserID'      => (string)$user_id,
            'Mobile'      => (string)$mobile,
            'Description' => (string)$description,
        ], $timeout);
    }
}
