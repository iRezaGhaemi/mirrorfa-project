<?php
/**
 * Plugin Name: MIRRORFA — پیامک و پیش‌ثبت‌نام
 * Description: وب‌سرویس پیامک مانوچ (Manooch) + لیست پیش‌ثبت‌نام‌ها؛ مستقل از قالب، با منوی اختصاصی در وردپرس.
 * Version: 1.0.2
 * Author: MIRRORFA
 * Text Domain: mirrorfa-sms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MF_SMS_VER', '1.0.2' );
define( 'MF_SMS_DIR', __DIR__ );
define( 'MF_SMS_URL', plugin_dir_url( __FILE__ ) );

require_once MF_SMS_DIR . '/inc/settings.php';
require_once MF_SMS_DIR . '/inc/sms.php';
require_once MF_SMS_DIR . '/admin/pages.php';

register_activation_hook( __FILE__, 'mf_sms_activate' );
function mf_sms_activate() {
	mf_sms_migrate();
	mf_prereg_ensure_table();
}

// Safety net when activation already ran (or after re-upload).
mf_sms_migrate();
