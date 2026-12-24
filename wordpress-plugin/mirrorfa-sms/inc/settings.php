<?php
/**
 * Plugin-owned SMS settings (option mirrorfa_sms_settings) + one-time
 * migration from the theme panel's mirrorfa_options['sms'].
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mf_sms_defaults() {
	return array(
		'api_base'              => 'https://sms.manooch.site',
		'api_token'             => '',
		'line'                  => '50002014251274',
		'sign_key'              => '',
		'admin_phone'           => '',
		'auto_enabled'          => '',
		'auto_prereg_on'        => '1',
		'auto_prereg_text'      => "ثبت‌نام شما در MIRRORFA ثبت شد، {name} عزیز.\nکد پیگیری: {ref}\nکارشناسان ما به‌زودی با شما تماس می‌گیرند.",
		'auto_prereg_admin_on'  => '',
		'auto_prereg_admin_text'=> "پیش‌ثبت‌نام جدید MIRRORFA\nنام: {name}\nشماره: {phone}\nکد: {ref}",
		'auto_contact_on'       => '1',
		'auto_contact_text'     => "پیام جدید از سایت MIRRORFA\nنام: {name}\nراه ارتباطی: {contact}\nشماره: {phone}\nموضوع: {topic}\nپیام: {message}",
		'auto_reply_on'         => '',
		'auto_reply_text'       => "سلام {name}؛ پیام شما با موضوع «{topic}» دریافت شد.\nبه‌زودی پشتیبانی MIRRORFA پاسخ می‌دهد.",
	);
}

/** Merged settings: defaults + saved values. */
function mf_sms_settings() {
	$stored = get_option( 'mirrorfa_sms_settings', array() );
	$stored = is_array( $stored ) ? $stored : array();
	return array_merge( mf_sms_defaults(), $stored );
}

function mf_sms_get( $key ) {
	$s = mf_sms_settings();
	return isset( $s[ $key ] ) ? (string) $s[ $key ] : '';
}

/** Sanitize + persist settings submitted by the plugin's settings page. */
function mf_sms_save( $input ) {
	$input = is_array( $input ) ? $input : array();
	$flags = array( 'auto_enabled', 'auto_prereg_on', 'auto_prereg_admin_on', 'auto_contact_on', 'auto_reply_on' );
	$clean = array();
	foreach ( mf_sms_defaults() as $k => $d ) {
		$raw = isset( $input[ $k ] ) ? $input[ $k ] : '';
		if ( false !== strpos( $k, '_text' ) ) {
			$clean[ $k ] = sanitize_textarea_field( (string) $raw );
		} elseif ( in_array( $k, $flags, true ) ) {
			$clean[ $k ] = ( '1' === (string) $raw ) ? '1' : '';
		} else {
			$clean[ $k ] = sanitize_text_field( trim( (string) $raw ) );
		}
	}
	update_option( 'mirrorfa_sms_settings', $clean, false );
	return $clean;
}

/**
 * One-time migration: copy whatever was saved in the theme panel
 * (mirrorfa_options['sms']) into the plugin's own option.
 */
function mf_sms_migrate() {
	if ( get_option( 'mirrorfa_sms_migrated' ) ) {
		return;
	}
	$all = get_option( 'mirrorfa_options', array() );
	if ( is_array( $all ) && isset( $all['sms'] ) && is_array( $all['sms'] ) ) {
		$ov = array();
		foreach ( array_keys( mf_sms_defaults() ) as $k ) {
			if ( array_key_exists( $k, $all['sms'] ) && is_scalar( $all['sms'][ $k ] ) ) {
				$ov[ $k ] = (string) $all['sms'][ $k ];
			}
		}
		if ( $ov ) {
			update_option( 'mirrorfa_sms_settings', array_merge( mf_sms_defaults(), $ov ), false );
		}
	}
	update_option( 'mirrorfa_sms_migrated', '1', false );
}
