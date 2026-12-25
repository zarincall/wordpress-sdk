<?php
/**
 * ZarinCall WordPress SDK
 * نمونه استفاده داخل افزونه — این فایل را در افزونه‌ی خود کپی نکنید؛ فقط الگوی آن را ببینید
 *
 * @package  ZARINCALL
 * @version  2.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

// ۱. SDK را از مسیر افزونه‌ی خودتان بارگذاری کنید
require_once plugin_dir_path(__FILE__) . 'zarincall/services/message-send-otp.php';

// ۲. داخل یک hook، shortcode یا REST endpoint فراخوانی کنید
add_action('admin_post_my_plugin_send_otp', function () {

    // بررسی دسترسی و nonce با افزونه‌ی میزبان است
    if (!current_user_can('manage_options') || !check_admin_referer('my_plugin_send_otp')) {
        wp_die('دسترسی غیرمجاز');
    }

    $number = sanitize_text_field(wp_unslash($_POST['number'] ?? ''));

    // قالب شماره پیش از ارسال بررسی می‌شود
    if (!preg_match('/^0\d{10}$/', $number)) {
        wp_die('شماره‌ی واردشده معتبر نیست.');
    }

    // کد سمت سرور ساخته و با انقضای ۲ دقیقه نگه‌داری می‌شود
    $code = (string)random_int(100000, 999999);
    set_transient('my_plugin_otp_' . md5($number), $code, 2 * MINUTE_IN_SECONDS);

    $result = zarincall_v2_message_send_otp($code, $number);

    if (!$result['R_Success']) {
        wp_die(esc_html($result['R_Message'] ?? $result['R_Error'] ?? '') . ' (R_Code: ' . (int)$result['R_Code'] . ')');
    }

    echo 'کد تایید با تماس تلفنی ارسال شد.';
});
