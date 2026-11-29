<?php
/**
 * Intégration Polylang + pont REST (langue / traduction_de).
 */
defined( 'ABSPATH' ) || exit;

/**
 * Pont REST : `langue` (fr|ar) et `traduction_de` (ID du contenu source),
 * pour créer les contenus FR et AR et les lier par l'API.
 */
add_action( 'rest_api_init', function () {
	if ( ! function_exists( 'pll_set_post_language' ) ) {
		return;
	}
	foreach ( array( 'post', 'page' ) as $type ) {
		register_rest_field( $type, 'langue', array(
			'get_callback'    => function ( $obj ) {
				return pll_get_post_language( $obj['id'], 'slug' );
			},
			'update_callback' => function ( $value, $post ) {
				if ( in_array( $value, pll_languages_list( array( 'fields' => 'slug' ) ), true ) ) {
					pll_set_post_language( $post->ID, $value );
				}
			},
			'schema'          => array( 'type' => 'string', 'context' => array( 'view', 'edit' ) ),
		) );
		register_rest_field( $type, 'traduction_de', array(
			'get_callback'    => function ( $obj ) {
				return pll_get_post_translations( $obj['id'] );
			},
			'update_callback' => function ( $value, $post ) {
				$source = (int) $value;
				if ( ! $source || ! get_post( $source ) ) {
					return;
				}
				$tr       = pll_get_post_translations( $source );
				$src_lang = pll_get_post_language( $source, 'slug' );
				if ( $src_lang ) {
					$tr[ $src_lang ] = $source;
				}
				$lang = pll_get_post_language( $post->ID, 'slug' );
				if ( $lang ) {
					$tr[ $lang ] = $post->ID;
				}
				pll_save_post_translations( $tr );
			},
			'schema'          => array( 'context' => array( 'view', 'edit' ) ),
		) );
	}
} );
