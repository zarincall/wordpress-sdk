<?php
/**
 * ZarinCall WordPress SDK
 * فهرست فایل‌های صوتی
 *
 * @package  ZARINCALL
 * @version  1.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_voice_list')) {
    /**
     * فهرست صفحه‌بندی‌شده‌ی فایل‌های صوتی حساب
     *
     * @param string|null $add_date_from ثبت‌شده از این تاریخ میلادی؛ اختیاری
     * @param string|null $add_date_to   ثبت‌شده تا این تاریخ میلادی؛ اختیاری
     * @param int|null    $voice_status  وضعیت فایل صوتی: 0، 2 یا 3؛ اختیاری
     * @param int         $page          شماره‌ی صفحه؛ پیش‌فرض 1
     * @param int         $page_size     تعداد در هر صفحه؛ پیش‌فرض 100
     * @param string|null $search        کلیدواژه‌ی جستجو؛ اختیاری
     * @param int         $timeout       مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۳۰ ثانیه (سرویس سبک، از تنظیم سراسری)
     * @return array فهرست فایل‌های صوتی در $result['data']['DataList']
     */
    function zarincall_voice_list(
        $add_date_from = null,
        $add_date_to = null,
        $voice_status = null,
        $page = 1,
        $page_size = 100,
        $search = null,
        $timeout = ZARINCALL_TIMEOUT
    ) {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Voice/List', [
            'AddDateFrom' => $add_date_from,
            'AddDateTo'   => $add_date_to,
            'VoiceStatus' => $voice_status === null ? null : (int)$voice_status,
            'Page'        => (int)$page,
            'PageSize'    => (int)$page_size,
            'Search'      => $search,
        ], $timeout);
    }
}
