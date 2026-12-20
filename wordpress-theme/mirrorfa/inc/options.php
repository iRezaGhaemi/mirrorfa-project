<?php
/**
 * MIRRORFA options: storage, defaults merge, sanitization, SITE_CONFIG.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitized HTML allowed in rich fields (FAQ answers, disclaimers…).
 */
function mf_allowed_html() {
	return array(
		'strong'  => array( 'style' => true, 'class' => true ),
		'em'      => array(),
		'b'       => array(),
		'i'       => array(),
		'u'       => array(),
		'span'    => array( 'class' => true, 'style' => true ),
		'br'      => array(),
		'a'       => array( 'href' => true, 'target' => true, 'rel' => true, 'class' => true ),
		'ul'      => array(),
		'ol'      => array(),
		'li'      => array(),
		'p'       => array(),
		'h3'      => array(),
		'h4'      => array(),
		'mono'    => array(),
		'en'      => array(),
		'code'    => array(),
	);
}

/**
 * Get one option value.
 *
 * @param string $key     Field key.
 * @param mixed  $default Optional fallback.
 * @param string $section Optional section/tab name (disambiguates shared keys).
 */
function mf_get( $key, $default = null, $section = null ) {
	$all      = mf_all();
	$defaults = mf_defaults();

	if ( $section ) {
		if ( isset( $all[ $section ] ) && array_key_exists( $key, $all[ $section ] ) ) {
			return $all[ $section ][ $key ];
		}
		if ( isset( $defaults[ $section ][ $key ] ) ) {
			return $defaults[ $section ][ $key ];
		}
	} else {
		// Flat search across sections (saved first, then defaults).
		foreach ( $all as $sec_values ) {
			if ( is_array( $sec_values ) && array_key_exists( $key, $sec_values ) ) {
				return $sec_values[ $key ];
			}
		}
		foreach ( $defaults as $sec_values ) {
			if ( is_array( $sec_values ) && array_key_exists( $key, $sec_values ) ) {
				return $sec_values[ $key ];
			}
		}
	}

	return null !== $default ? $default : '';
}

/**
 * Get a repeater list from a section.
 */
function mf_list( $key, $section = '' ) {
	$v = $section ? mf_get( $key, null, $section ) : mf_get( $key );
	return is_array( $v ) ? array_values( $v ) : array();
}

/**
 * Saved options merged over defaults, section by section.
 */
function mf_all() {
	$saved   = get_option( 'mirrorfa_options', array() );
	$saved   = is_array( $saved ) ? $saved : array();
	$defaults = mf_defaults();
	$out     = array();

	foreach ( $defaults as $section => $fields ) {
		$out[ $section ] = is_array( $fields ) ? $fields : array();
	}
	foreach ( $saved as $section => $fields ) {
		if ( ! is_array( $fields ) ) {
			continue;
		}
		if ( ! isset( $out[ $section ] ) ) {
			$out[ $section ] = array();
		}
		$out[ $section ] = array_merge( $out[ $section ], $fields );
	}

	return $out;
}

/**
 * Sanitize a (nested) values tree against a field schema.
 */
function mf_sanitize_tree( $input, $fields ) {
	$clean = array();
	if ( ! is_array( $input ) || ! is_array( $fields ) ) {
		return $clean;
	}

	foreach ( $fields as $key => $field ) {
		$type = isset( $field['type'] ) ? $field['type'] : 'text';
		if ( ! array_key_exists( $key, $input ) ) {
			// An order list is always normalized to a complete list, even when absent.
			if ( 'order' === $type ) {
				$clean[ $key ] = array();
				$allowed       = isset( $field['allowed'] ) ? array_values( $field['allowed'] ) : array();
				foreach ( $allowed as $slug ) {
					$clean[ $key ][] = $slug;
				}
			}
			continue;
		}
		$raw = $input[ $key ];

		if ( 'repeater' === $type ) {
			$clean[ $key ] = array();
			if ( is_array( $raw ) ) {
				$sub = isset( $field['fields'] ) ? $field['fields'] : array();
				foreach ( array_values( $raw ) as $row ) {
					if ( ! is_array( $row ) ) {
						continue;
					}
					$clean[ $key ][] = mf_sanitize_tree( $row, $sub );
				}
			}
			continue;
		}

		if ( 'checkbox' === $type ) {
			$clean[ $key ] = ( isset( $raw ) && '1' === $raw ) ? '1' : '';
			continue;
		}

		if ( 'order' === $type ) {
			$allowed = isset( $field['allowed'] ) ? array_values( $field['allowed'] ) : array();
			$clean[ $key ] = array();
			if ( is_array( $raw ) ) {
				foreach ( $raw as $slug ) {
					$slug = sanitize_key( (string) $slug );
					if ( in_array( $slug, $allowed, true ) && ! in_array( $slug, $clean[ $key ], true ) ) {
						$clean[ $key ][] = $slug;
					}
				}
			}
			// Sections can be reordered but never removed — append any missing slug.
			foreach ( $allowed as $slug ) {
				if ( ! in_array( $slug, $clean[ $key ], true ) ) {
					$clean[ $key ][] = $slug;
				}
			}
			continue;
		}

		if ( ! is_scalar( $raw ) ) {
			continue;
		}

		switch ( $type ) {
			case 'textarea_html':
				$clean[ $key ] = wp_kses( (string) $raw, mf_allowed_html() );
				break;
			case 'textarea':
				$clean[ $key ] = sanitize_textarea_field( (string) $raw );
				break;
			case 'url':
				$clean[ $key ] = esc_url_raw( trim( (string) $raw ) );
				break;
			case 'email':
				$clean[ $key ] = sanitize_email( (string) $raw );
				break;
			case 'number':
				$clean[ $key ] = (string) floatval( $raw );
				break;
			case 'color':
				$clean[ $key ] = sanitize_hex_color( (string) $raw );
				break;
			case 'image':
			case 'video':
				$clean[ $key ] = esc_url_raw( trim( (string) $raw ) );
				break;
			case 'select':
				$opts = isset( $field['options'] ) ? $field['options'] : array();
				$val  = (string) $raw;
				$clean[ $key ] = array_key_exists( $val, $opts ) ? $val : '';
				break;
			default:
				$clean[ $key ] = sanitize_text_field( (string) $raw );
				break;
		}
	}

	return $clean;
}

/**
 * Build window.SITE_CONFIG for the front-end script (from panel options).
 */
function mf_site_config() {
	// Playback URL preference: uploaded file first, iframe embed as fallback.
	$play_url = function ( $row ) {
		$file = isset( $row['video_url'] ) ? trim( (string) $row['video_url'] ) : '';
		if ( $file ) {
			return $file;
		}
		return isset( $row['embed_url'] ) ? trim( (string) $row['embed_url'] ) : '';
	};

	$videos = array();
	foreach ( mf_list( 'videos', 'tutorials' ) as $v ) {
		$videos[] = array(
			'badge'     => isset( $v['badge'] ) ? $v['badge'] : '',
			'title'     => isset( $v['title'] ) ? $v['title'] : '',
			'desc'      => isset( $v['desc'] ) ? $v['desc'] : '',
			'duration'  => isset( $v['duration'] ) ? $v['duration'] : '',
			'videoUrl'  => $play_url( $v ),
			'points'    => isset( $v['points'] ) ? array_values( array_filter( array_map( 'trim', explode( "\n", (string) $v['points'] ) ) ) ) : array(),
		);
	}

	$testimonials = array();
	foreach ( mf_list( 'items', 'testimonials' ) as $t ) {
		$testimonials[] = array(
			'name'        => isset( $t['name'] ) ? $t['name'] : '',
			'role'        => isset( $t['role'] ) ? $t['role'] : '',
			'avatar'      => isset( $t['avatar'] ) ? $t['avatar'] : '',
			'cover'       => isset( $t['cover'] ) ? $t['cover'] : '',
			'amount'      => isset( $t['amount'] ) ? $t['amount'] : '',
			'pct'         => isset( $t['pct'] ) ? $t['pct'] : '',
			'duration'    => isset( $t['duration'] ) ? $t['duration'] : '',
			'cooperation' => isset( $t['cooperation'] ) ? $t['cooperation'] : '',
			'quote'       => isset( $t['quote'] ) ? $t['quote'] : '',
			'videoUrl'    => $play_url( $t ),
		);
	}

	$trades = array();
	foreach ( mf_list( 'trades', 'live' ) as $t ) {
		$trades[] = array(
			'date'        => isset( $t['date'] ) ? $t['date'] : '',
			'title'       => isset( $t['title'] ) ? $t['title'] : '',
			'pair'        => isset( $t['pair'] ) ? $t['pair'] : '',
			'duration'    => isset( $t['duration'] ) ? $t['duration'] : '',
			'resultType'  => isset( $t['result_type'] ) ? $t['result_type'] : 'win',
			'resultLabel' => isset( $t['result_label'] ) ? $t['result_label'] : '',
			'summary'     => isset( $t['summary'] ) ? $t['summary'] : '',
			'videoUrl'    => $play_url( $t ),
			'cover'       => isset( $t['cover'] ) ? $t['cover'] : '',
		);
	}

	$notifications = array();
	foreach ( mf_list( 'notifications', 'hero' ) as $n ) {
		$notifications[] = array(
			'name'   => isset( $n['name'] ) ? $n['name'] : '',
			'avatar' => isset( $n['avatar'] ) ? $n['avatar'] : '',
			'note'   => isset( $n['note'] ) ? $n['note'] : '',
			'amount' => isset( $n['amount'] ) ? $n['amount'] : '',
			'pct'    => isset( $n['pct'] ) ? $n['pct'] : '',
			'time'   => isset( $n['time'] ) ? $n['time'] : '',
		);
	}

	return array(
		'copyTradeUrl'       => mf_get( 'copy_trade_url', '', 'general' ),
		'copyProfitUserPct'  => mf_get( 'copy_user_pct', '', 'general' ),
		'copyProfitFeePct'   => mf_get( 'copy_fee_pct', '', 'general' ),
		'copyRiskPerTrade'   => mf_get( 'copy_risk', '', 'general' ),
		'copyMaxDrawdown'    => mf_get( 'copy_dd', '', 'general' ),
		'preRegEndpoint'     => mf_get( 'prereg_endpoint', '', 'general' ),
		'brokerName'         => mf_get( 'broker_name', '', 'general' ),
		'brokerSubtitle'     => mf_get( 'broker_subtitle', '', 'general' ),
		'brokerInitial'      => mf_get( 'broker_initial', '', 'general' ),
		'brokerSignupUrl'    => mf_get( 'broker_signup_url', '', 'general' ),
		'brokerAccountType'  => mf_get( 'broker_account_type', '', 'general' ),
		'brokerMinDeposit'   => mf_get( 'broker_min_deposit', '', 'general' ),
		'liveTradeUrl'       => mf_get( 'live_url', '', 'live' ) ? mf_get( 'live_url', '', 'live' ) : mf_get( 'live_url', '', 'general' ),
		'liveScheduleText'   => mf_get( 'live_schedule', '', 'general' ),
		'telegramUrl'        => mf_get( 'telegram_url', '', 'general' ),
		'telegramHandle'     => mf_get( 'telegram_handle', '', 'general' ),
		'instagramUrl'       => mf_get( 'instagram_url', '', 'general' ),
		'instagramHandle'    => mf_get( 'instagram_handle', '', 'general' ),
		'email'              => mf_get( 'email', '', 'general' ),
		'formEndpoint'       => mf_get( 'form_endpoint', '', 'general' ),
		'videos'             => $videos,
		'testimonials'       => $testimonials,
		'recentLiveTrades'   => $trades,
		'notifications'      => $notifications,
		'appIcon'            => mf_get( 'logo', '', 'general' ),
		'liveCovers'         => array(
			MF_URI . '/assets/asset-8.webp',
			MF_URI . '/assets/asset-9.webp',
			MF_URI . '/assets/asset-10.webp',
			MF_URI . '/assets/asset-11.webp',
			MF_URI . '/assets/asset-12.webp',
		),
	);
}
