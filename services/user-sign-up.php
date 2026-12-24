<?php
/**
 * ZarinCall WordPress SDK
 * ثبت‌نام کاربر
 *
 * @package  ZARINCALL
 * @version  1.0.1
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_user_sign_up')) {
    /**
     * ثبت‌نام کاربر زیرمجموعه‌ی کسب‌وکار
     *
     * @param string      $mobile     شماره‌ی موبایل با صفر ابتدایی
     * @param string|null $domain     دامنه‌ی کسب‌وکار؛ از پشتیبانی زرین کال دریافت می‌شود؛ اختیاری
     * @param string|null $owner_code کد کاربر معرف؛ اختیاری
     * @param string|null $first_name نام؛ اختیاری
     * @param string|null $last_name  نام خانوادگی؛ اختیاری
     * @param string|null $company    نام شرکت یا کسب‌وکار؛ اختیاری
     * @param string|null $email      نشانی ایمیل؛ اختیاری
     * @param int         $timeout    مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (سرویس سبک، از تنظیم سراسری)
     * @return array شناسه‌ی کاربر در $result['data']['ID']
     */
    function zarincall_user_sign_up(
        $mobile,
        $domain = null,
        $owner_code = null,
        $first_name = null,
        $last_name = null,
        $company = null,
        $email = null,
        $timeout = ZARINCALL_TIMEOUT
    ) {
        return zarincall_request('https://ws.zarincall.ir/apiv2/User/SignUp', [
            'Mobile'    => (string)$mobile,
            'Domain'    => $domain,
            'OwnerCode' => $owner_code,
            'FirstName' => $first_name,
            'LastName'  => $last_name,
            'Company'   => $company,
            'Email'     => $email,
        ], $timeout);
    }
}
