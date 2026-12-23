<?php
/**
 * MIRRORFA SMS — Manooch web-service integration.
 *
 * REST routes (namespace mirrorfa/v1, reached via /?rest_route=... so plain
 * permalinks work too):
 *   GET  /sms/status   — public capability probe (no secrets exposed)
 *   POST /sms/prereg   — pre-registration auto messages (public, throttled)
 *   POST /sms/contact  — contact-form alert + optional auto-reply (public, throttled)
 *   POST /sms/test     — panel test send (admins only)
 *   POST /sms/callback — inbound webhook, HMAC-SHA256 via X-Manooch-Signature
 *
 * All credentials (token, line, signing key) live only in wp_options via the
 * MIRRORFA panel — never in the repository.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mf_sms_get( $key ) {
	return (string) mf_get( $key, '', 'sms' );
}

/** Persian/Arabic digits → Latin. */
function mf_sms_digits( $value ) {
	$value = (string) $value;
	$fa    = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' );
	$en    = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$value = str_replace( $fa, $en, $value );
	return preg_replace( '/\D+/', '', $value );
}

/** Normalize to Iranian mobile format 09xxxxxxxxx — '' when invalid. */
function mf_sms_phone( $value ) {
	$d = mf_sms_digits( $value );
	if ( 12 === strlen( $d ) && 0 === strpos( $d, '98' ) ) {
		$d = '0' . substr( $d, 2 );
	} elseif ( 13 === strlen( $d ) && 0 === strpos( $d, '0098' ) ) {
		$d = '0' . substr( $d, 4 );
	} elseif ( 10 === strlen( $d ) && 0 === strpos( $d, '9' ) ) {
		$d = '0' . $d;
	}
	return preg_match( '/^09\d{9}$/', $d ) ? $d : '';
}

/** Replace {vars} inside a message template. */
function mf_sms_render( $template, $vars ) {
	$map = array();
	foreach ( $vars as $k => $v ) {
		$map[ '{' . $k . '}' ] = (string) $v;
	}
	return strtr( (string) $template, $map );
}

/** Remember the last send result for the panel status box. */
function mf_sms_last( $status, $msg ) {
	update_option(
		'mirrorfa_sms_last',
		array(
			'status' => $status,
			'msg'    => mb_substr( (string) $msg, 0, 300 ),
			'time'   => current_time( 'mysql' ),
		),
		false
	);
}

/**
 * Send one SMS via the Manooch API (POST {base}/api/v1/messages).
 *
 * @return array|WP_Error Provider response body on success, WP_Error on failure.
 */
function mf_sms_send( $to, $text ) {
	$base  = rtrim( mf_sms_get( 'api_base' ), '/' );
	$token = mf_sms_get( 'api_token' );
	$line  = mf_sms_get( 'line' );
	$to    = mf_sms_phone( $to );

	if ( '' === $to ) {
		return new WP_Error( 'sms_bad_phone', 'شماره مقصد معتبر نیست (انتظار: 09xxxxxxxxx).' );
	}
	if ( '' === $base || '' === $token ) {
		return new WP_Error( 'sms_not_configured', 'وب‌سرویس پیامک در پنل MIRRORFA تنظیم نشده است (توکن خالی است).' );
	}

	$res = wp_remote_post(
		$base . '/api/v1/messages',
		array(
			'timeout' => 20,
			'headers' => array(
				'Authorization' => 'Bearer ' . $token,
				'Content-Type'  => 'application/json',
			),
			'body'    => wp_json_encode(
				array(
					'to'   => array( $to ),
					'text' => (string) $text,
					'line' => $line,
				)
			),
		)
	);

	if ( is_wp_error( $res ) ) {
		mf_sms_last( 'error', $res->get_error_message() );
		return $res;
	}

	$code = (int) wp_remote_retrieve_response_code( $res );
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	$body = is_array( $body ) ? $body : array();

	if ( $code < 200 || $code >= 300 ) {
		$err = isset( $body['error'] ) ? $body['error'] : ( isset( $body['message'] ) ? $body['message'] : 'HTTP ' . $code );
		mf_sms_last( 'error', (string) $err );
		return new WP_Error( 'sms_http_' . $code, (string) $err );
	}

	$cost = isset( $body['cost'] ) ? $body['cost'] : '';
	mf_sms_last( 'ok', 'ارسال موفق به ' . $to . ( '' !== $cost ? ' · هزینه ' . $cost : '' ) );
	return $body;
}

/** Simple per-IP throttle for the public endpoints (60 seconds). */
function mf_sms_throttle( $bucket ) {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'cli';
	$k  = 'mf_sms_th_' . md5( $bucket . '|' . $ip );
	if ( get_transient( $k ) ) {
		return false;
	}
	set_transient( $k, 1, 60 );
	return true;
}

/** Callback address shown in the panel (works with plain permalinks). */
function mf_sms_callback_url() {
	return home_url( '/?rest_route=/mirrorfa/v1/sms/callback' );
}

/**
 * Verify X-Manooch-Signature: "sha256=" + hex HMAC-SHA256(raw body, signing key).
 */
function mf_sms_verify_signature( $raw, $sig, $key ) {
	$sig = trim( (string) $sig );
	$key = trim( (string) $key );
	if ( '' === $sig || '' === $key ) {
		return false;
	}
	$sig  = preg_replace( '/^sha256=/i', '', $sig );
	$calc = hash_hmac( 'sha256', (string) $raw, $key );
	return hash_equals( strtolower( $calc ), strtolower( $sig ) );
}

/* ------------------------------------------------------------------ REST */

function mf_sms_register_routes() {
	$public = array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
	);
	register_rest_route( 'mirrorfa/v1', '/sms/status', array(
		'methods'             => 'GET',
		'callback'            => 'mf_sms_cb_status',
		'permission_callback' => '__return_true',
	) );
	register_rest_route( 'mirrorfa/v1', '/sms/prereg', array_merge( $public, array( 'callback' => 'mf_sms_cb_prereg' ) ) );
	register_rest_route( 'mirrorfa/v1', '/sms/contact', array_merge( $public, array( 'callback' => 'mf_sms_cb_contact' ) ) );
	register_rest_route( 'mirrorfa/v1', '/sms/callback', array_merge( $public, array( 'callback' => 'mf_sms_cb_callback' ) ) );
	register_rest_route( 'mirrorfa/v1', '/sms/test', array(
		'methods'             => 'POST',
		'callback'            => 'mf_sms_cb_test',
		'permission_callback' => 'mf_sms_cb_test_auth',
	) );
}
add_action( 'rest_api_init', 'mf_sms_register_routes' );

function mf_sms_cb_status() {
	return rest_ensure_response(
		array(
			'ok'         => true,
			'hasToken'   => '' !== mf_sms_get( 'api_token' ),
			'auto'       => '1' === mf_sms_get( 'auto_enabled' ),
			'hasSignKey' => '' !== mf_sms_get( 'sign_key' ),
			'callback'   => mf_sms_callback_url(),
		)
	);
}

function mf_sms_cb_test_auth() {
	return current_user_can( 'manage_options' );
}

function mf_sms_cb_prereg( WP_REST_Request $request ) {
	if ( ! mf_sms_throttle( 'prereg' ) ) {
		return rest_ensure_response( array( 'ok' => false, 'error' => 'rate-limited', 'sent' => 0 ) );
	}
	if ( '1' !== mf_sms_get( 'auto_enabled' ) || '1' !== mf_sms_get( 'auto_prereg_on' ) ) {
		return rest_ensure_response( array( 'ok' => true, 'skipped' => true, 'sent' => 0 ) );
	}

	$data  = $request->get_json_params();
	$name  = isset( $data['name'] ) ? sanitize_text_field( $data['name'] ) : '';
	$ref   = isset( $data['ref'] ) ? sanitize_text_field( $data['ref'] ) : '';
	$phone = mf_sms_phone( isset( $data['phone'] ) ? $data['phone'] : '' );
	if ( '' === $phone ) {
		return rest_ensure_response( array( 'ok' => false, 'error' => 'bad-phone', 'sent' => 0 ) );
	}

	$vars = array(
		'name'  => $name,
		'phone' => $phone,
		'ref'   => $ref,
		'site'  => 'MIRRORFA',
	);
	$sent = 0;
	$errs = array();

	$user_msg = mf_sms_render( mf_sms_get( 'auto_prereg_text' ), $vars );
	if ( '' !== trim( $user_msg ) ) {
		$r = mf_sms_send( $phone, $user_msg );
		if ( is_wp_error( $r ) ) {
			$errs[] = $r->get_error_message();
		} else {
			++$sent;
		}
	}

	$admin = mf_sms_phone( mf_sms_get( 'admin_phone' ) );
	if ( '1' === mf_sms_get( 'auto_prereg_admin_on' ) && '' !== $admin ) {
		$msg = mf_sms_render( mf_sms_get( 'auto_prereg_admin_text' ), $vars );
		if ( '' !== trim( $msg ) ) {
			$r = mf_sms_send( $admin, $msg );
			if ( is_wp_error( $r ) ) {
				$errs[] = $r->get_error_message();
			} else {
				++$sent;
			}
		}
	}

	return rest_ensure_response(
		array(
			'ok'    => $sent > 0,
			'sent'  => $sent,
			'error' => $errs ? implode( ' | ', $errs ) : '',
		)
	);
}

function mf_sms_cb_contact( WP_REST_Request $request ) {
	if ( ! mf_sms_throttle( 'contact' ) ) {
		return rest_ensure_response( array( 'ok' => false, 'error' => 'rate-limited', 'sent' => 0 ) );
	}
	if ( '1' !== mf_sms_get( 'auto_enabled' ) ) {
		return rest_ensure_response( array( 'ok' => true, 'skipped' => true, 'sent' => 0 ) );
	}

	$data   = $request->get_json_params();
	$name   = isset( $data['name'] ) ? sanitize_text_field( $data['name'] ) : '';
	$contact = isset( $data['contact'] ) ? sanitize_text_field( $data['contact'] ) : '';
	$topic  = isset( $data['topic'] ) ? sanitize_text_field( $data['topic'] ) : '';
	$message = isset( $data['message'] ) ? sanitize_textarea_field( $data['message'] ) : '';
	$phone  = mf_sms_phone( isset( $data['phone'] ) ? $data['phone'] : '' );

	$vars = array(
		'name'    => $name,
		'contact' => $contact,
		'phone'   => $phone,
		'topic'   => $topic,
		'message' => $message,
		'site'    => 'MIRRORFA',
	);
	$sent = 0;
	$errs = array();

	$admin = mf_sms_phone( mf_sms_get( 'admin_phone' ) );
	if ( '1' === mf_sms_get( 'auto_contact_on' ) && '' !== $admin ) {
		$msg = mf_sms_render( mf_sms_get( 'auto_contact_text' ), $vars );
		if ( '' !== trim( $msg ) ) {
			$r = mf_sms_send( $admin, $msg );
			if ( is_wp_error( $r ) ) {
				$errs[] = $r->get_error_message();
			} else {
				++$sent;
			}
		}
	}

	if ( '1' === mf_sms_get( 'auto_reply_on' ) && '' !== $phone ) {
		$msg = mf_sms_render( mf_sms_get( 'auto_reply_text' ), $vars );
		if ( '' !== trim( $msg ) ) {
			$r = mf_sms_send( $phone, $msg );
			if ( is_wp_error( $r ) ) {
				$errs[] = $r->get_error_message();
			} else {
				++$sent;
			}
		}
	}

	return rest_ensure_response(
		array(
			'ok'    => $sent > 0,
			'sent'  => $sent,
			'error' => $errs ? implode( ' | ', $errs ) : '',
		)
	);
}

function mf_sms_cb_test( WP_REST_Request $request ) {
	$data  = $request->get_json_params();
	$phone = isset( $data['phone'] ) ? $data['phone'] : '';
	$text  = isset( $data['text'] ) ? sanitize_textarea_field( $data['text'] ) : '';
	if ( '' === trim( $text ) ) {
		$text = 'تست پیامک MIRRORFA — اتصال وب‌سرویس سالم است.';
	}
	$r = mf_sms_send( $phone, $text );
	if ( is_wp_error( $r ) ) {
		return rest_ensure_response( array( 'ok' => false, 'error' => $r->get_error_message() ) );
	}
	return rest_ensure_response(
		array(
			'ok'     => true,
			'cost'   => isset( $r['cost'] ) ? $r['cost'] : '',
			'status' => isset( $r['status'] ) ? $r['status'] : '',
		)
	);
}

function mf_sms_cb_callback( WP_REST_Request $request ) {
	$raw = $request->get_body();
	$sig = $request->get_header( 'x-manooch-signature' );
	if ( ! mf_sms_verify_signature( $raw, $sig, mf_sms_get( 'sign_key' ) ) ) {
		return new WP_Error( 'sms_bad_signature', 'امضا معتبر نیست.', array( 'status' => 401 ) );
	}

	$data  = json_decode( $raw, true );
	$data  = is_array( $data ) ? $data : array();
	$entry = array(
		'id'   => isset( $data['id'] ) ? sanitize_text_field( $data['id'] ) : '',
		'from' => isset( $data['from'] ) ? sanitize_text_field( $data['from'] ) : ( isset( $data['sender'] ) ? sanitize_text_field( $data['sender'] ) : ( isset( $data['source'] ) ? sanitize_text_field( $data['source'] ) : '?' ) ),
		'text' => isset( $data['text'] ) ? sanitize_textarea_field( $data['text'] ) : ( isset( $data['message'] ) ? sanitize_textarea_field( $data['message'] ) : '' ),
		'time' => current_time( 'mysql' ),
	);
	if ( '' === trim( $entry['text'] ) ) {
		// Unknown payload shape — keep a truncated raw copy so nothing is lost.
		$entry['text'] = mb_substr( wp_json_encode( $data ), 0, 400 );
	}

	$inbox = get_option( 'mirrorfa_sms_inbox', array() );
	$inbox = is_array( $inbox ) ? $inbox : array();
	array_unshift( $inbox, $entry );
	$inbox = array_slice( $inbox, 0, 20 );
	update_option( 'mirrorfa_sms_inbox', $inbox, false );

	return rest_ensure_response( array( 'received' => true ) );
}
