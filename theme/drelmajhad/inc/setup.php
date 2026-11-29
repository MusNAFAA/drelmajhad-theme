<?php
/**
 * Supports du thème, styles, langue et direction.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'elm', get_stylesheet_uri(), array(), ELM_VER );
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}, 20 );

/** Langue courante : 'fr' ou 'ar'. */
function elm_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$l = pll_current_language( 'slug' );
		if ( $l ) {
			return 'ar' === $l ? 'ar' : 'fr';
		}
	}
	return ( 0 === strpos( determine_locale(), 'ar' ) ) ? 'ar' : 'fr';
}

function elm_is_rtl() {
	return 'ar' === elm_lang();
}

/** Direction RTL sur <html> pour l'arabe. */
add_filter( 'language_attributes', function ( $output ) {
	if ( elm_is_rtl() && false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
} );

/** Retire les emojis et les liens inutiles du <head>. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
} );

/** Jamais indexé hors production (staging.*) ou tant que la vitrine provisoire est active. */
add_filter( 'wp_robots', function ( $robots ) {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) ) : '';
	if ( 0 === strpos( $host, 'staging.' ) || file_exists( WPMU_PLUGIN_DIR . '/elm-vitrine-provisoire.php' ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
		unset( $robots['max-image-preview'] );
	}
	return $robots;
} );
