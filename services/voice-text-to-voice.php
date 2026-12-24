<?php
/**
 * ZarinCall WordPress SDK
 * تبدیل متن به فایل صوتی
 *
 * @package  ZARINCALL
 * @version  1.0.0
 * @link     https://www.zarincall.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('zarincall_voice_text_to_voice')) {
    /**
     * ساخت فایل صوتی از متن با گوینده‌ی آقا یا خانم
     *
     * @param string $title       عنوان فایل صوتی
     * @param int    $gender      گوینده: آقا 1، خانم 2
     * @param string $text        متنی که به صوت تبدیل می‌شود
     * @param int    $save_days   مدت نگه‌داری فایل به روز؛ 0 یعنی فقط تبدیل
     * @param int    $speech_type موتور تبدیل: هوش مصنوعی 1، نسل قبل 2
     * @param int    $timeout     مهلت پاسخ به ثانیه؛ پیش‌فرض این سرویس ۱۲۰ ثانیه (پردازش زمان‌بر متن و دریافت فایل حجیم)
     * @return array فایل صوتی در $result['data']['VoiceID'] و $result['data']['VoiceBase64']
     */
    function zarincall_voice_text_to_voice($title, $gender, $text, $save_days, $speech_type, $timeout = 120)
    {
        return zarincall_request('https://ws.zarincall.ir/apiv2/Voice/TextToVoice', [
            'Title'      => (string)$title,
            'Gender'     => (int)$gender,
            'Text'       => (string)$text,
            'SaveDays'   => (int)$save_days,
            'SpeechType' => (int)$speech_type,
        ], $timeout);
    }
}
