<?php
/**
 * Supports du thème, styles, scripts, polices, balise Google, métas.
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
	wp_enqueue_script( 'elm', ELM_URI . '/assets/js/main.js', array(), ELM_VER, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}, 20 );

/** Police préchargée, couleur du navigateur, favicon. */
add_action( 'wp_head', function () {
	$file = elm_is_rtl() ? 'vazirmatn-arabic-wght-normal.woff2' : 'instrument-sans-latin-standard-normal.woff2';
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( ELM_URI . '/assets/fonts/' . $file ) );
	echo '<meta name="theme-color" content="#0E1A3A">' . "\n";
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( ELM_URI . '/assets/favicon.svg' ) );
	}
}, 1 );

/** Retire les emojis et les liens inutiles du <head>. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
} );

/** Jamais indexé hors production (staging.*) ni tant que la vitrine provisoire est active. */
function elm_noindex() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) ) : '';
	return 0 === strpos( $host, 'staging.' ) || file_exists( WPMU_PLUGIN_DIR . '/elm-vitrine-provisoire.php' );
}
add_filter( 'wp_robots', function ( $robots ) {
	if ( elm_noindex() ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
		unset( $robots['max-image-preview'] );
	}
	return $robots;
} );

/** Balise Google (G-… de préférence), jamais chargée pour les utilisateurs connectés. */
function elm_gtag_id() {
	$id = strtoupper( trim( (string) elm_opt( 'elm_gtag' ) ) );
	return preg_match( '/^(GT|G)-[A-Z0-9]+$/', $id ) ? $id : '';
}
add_action( 'wp_head', function () {
	$id = elm_gtag_id();
	if ( ! $id || is_user_logged_in() ) {
		return;
	}
	printf( '<script async src="https://www.googletagmanager.com/gtag/js?id=%s"></script>' . "\n", esc_attr( $id ) );
	printf( "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','%s');</script>\n", esc_js( $id ) );
}, 2 );

/** Direction RTL sur <html> pour l'arabe. */
add_filter( 'language_attributes', function ( $output ) {
	if ( elm_is_rtl() && false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
} );

add_filter( 'body_class', function ( $c ) {
	$c[] = 'lang-' . elm_lang();
	return $c;
} );

/** Titres d'onglet. */
add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_front_page() ) {
		return array( 'title' => t( 'doctor' ), 'tagline' => t( 'role' ) );
	}
	$parts['site'] = t( 'doctor' );
	unset( $parts['tagline'] );
	return $parts;
} );
add_filter( 'document_title_separator', function () {
	return '—';
} );

/** Méta description, Open Graph (aperçu WhatsApp) et carte Twitter. */
add_action( 'wp_head', function () {
	$ar   = 'ar' === elm_lang();
	$desc = is_front_page() ? t( 'meta_desc' ) : ( is_singular() && has_excerpt() ? get_the_excerpt() : '' );
	$desc = wp_strip_all_tags( (string) $desc );
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	$og = array(
		'og:type'        => 'website',
		'og:site_name'   => t( 'doctor' ),
		'og:locale'      => $ar ? 'ar_MA' : 'fr_MA',
		'og:title'       => is_front_page() ? t( 'doctor' ) . ' — ' . t( 'role' ) : wp_get_document_title(),
		'og:description' => $desc,
		'og:url'         => is_singular() && ! is_front_page() ? get_permalink() : elm_home(),
		'og:image'       => ELM_URI . '/assets/img/og-drelmajhad.jpg',
	);
	foreach ( $og as $k => $v ) {
		if ( $v ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $k ), esc_attr( $v ) );
		}
	}
	echo '<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}, 3 );
