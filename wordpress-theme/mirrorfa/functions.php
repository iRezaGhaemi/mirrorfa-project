<?php
/**
 * MIRRORFA theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MF_VER', '1.0.2' );
define( 'MF_DIR', get_stylesheet_directory() );
define( 'MF_URI', get_stylesheet_directory_uri() );

function mf_asset( $path ) {
	return MF_URI . '/' . ltrim( $path, '/' );
}

if ( ! function_exists( 'A' ) ) {
	/**
	 * Short alias for esc_attr() — used inside HTML attributes in templates.
	 */
	function A( $text ) {
		return esc_attr( $text );
	}
}

function mf_fonts_url() {
	return add_query_arg(
		array(
			'family' => 'Vazirmatn:wght@100..900',
			'display' => 'swap',
		),
		'https://fonts.googleapis.com/css2'
	);
}

require_once MF_DIR . '/inc/options.php';
require_once MF_DIR . '/inc/defaults.php';
require_once MF_DIR . '/inc/admin.php';
require_once MF_DIR . '/inc/sms.php';

/**
 * Front-end assets: original CSS + JS, theme overrides.
 */
function mf_enqueue_assets() {
	// The original design system (site.css: @font-face Shazde + full layout)
	// MUST load — style.css only carries the theme header.
	wp_enqueue_style( 'mirrorfa-style', get_stylesheet_uri(), array(), MF_VER );
	wp_enqueue_style( 'mirrorfa-site', mf_asset( 'assets/css/site.css' ), array( 'mirrorfa-style' ), MF_VER );
	wp_enqueue_style( 'mirrorfa-theme', mf_asset( 'assets/css/theme.css' ), array( 'mirrorfa-site' ), MF_VER );

	wp_enqueue_script( 'mirrorfa-site', mf_asset( 'assets/js/site.js' ), array(), MF_VER, true );
}
add_action( 'wp_enqueue_scripts', 'mf_enqueue_assets' );

/**
 * Extra data globals for the site script (asset base + panel config).
 */
function mf_print_site_config() {
	printf(
		'<script>window.MF_URI = %s; window.SITE_CONFIG = %s;</script>' . "\n",
		wp_json_encode( MF_URI ),
		wp_json_encode( mf_site_config() )
	);
}
add_action( 'wp_print_footer_scripts', 'mf_print_site_config', 5 );

/**
 * Data-attribute hints for footer links (prereg modal / config links).
 */
function mf_link_attrs( $url ) {
	if ( '#prereg' === $url ) {
		return ' data-open-prereg';
	}
	if ( '#telegram' === $url ) {
		return ' data-cfg-link="telegramUrl"';
	}
	if ( '#instagram' === $url ) {
		return ' data-cfg-link="instagramUrl"';
	}
	return '';
}

/**
 * Full HTML head: language, RTL, favicon, theme color, title.
 */
function mf_head_extras() {
	?>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="<?php echo esc_attr( mf_get( 'theme_color' ) ); ?>">
	<meta name="description" content="<?php echo esc_attr( wp_strip_all_tags( mf_get( 'meta_desc', 'MIRRORFA — مرجع آموزش، سیگنال و سرمایه‌گذاری' ) ) ); ?>">
	<meta property="og:type" content="website">
	<meta property="og:title" content="<?php echo esc_attr( mf_get( 'meta_title' ) ); ?>">
	<meta property="og:site_name" content="MIRRORFA">
	<meta property="og:image" content="<?php echo esc_url( home_url( '/favicon-32.png' ) ); ?>">
	<meta name="twitter:card" content="summary">
	<meta name="twitter:title" content="<?php echo esc_attr( mf_get( 'meta_title' ) ); ?>">
	<link rel="icon" href="<?php echo esc_url( home_url( '/' . ltrim( (string) mf_get( 'favicon_ico', 'favicon.ico' ), '/' ) ) ); ?>" sizes="any">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( home_url( '/' . ltrim( (string) mf_get( 'favicon_png', 'favicon-32.png' ), '/' ) ) ); ?>">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( home_url( '/' . ltrim( (string) mf_get( 'apple_icon', 'apple-touch-icon.png' ), '/' ) ) ); ?>">
	<link rel="canonical" href="<?php echo esc_url( home_url( '/' ) ); ?>">
	<?php
}
add_action( 'wp_head', 'mf_head_extras', 1 );

/**
 * Body classes.
 */
function mf_body_classes( $classes ) {
	$classes[] = 'home';
	$classes[] = 'mirrorfa';
	return $classes;
}
add_filter( 'body_class', 'mf_body_classes' );

/**
 * Site URL / feed defaults for WP core.
 */
function mf_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'mf_theme_setup' );
