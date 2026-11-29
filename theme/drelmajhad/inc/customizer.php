<?php
/**
 * Customizer : section « Cabinet ».
 */
defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', function ( WP_Customize_Manager $wp ) {
	$wp->add_section( 'elm_cabinet', array(
		'title'       => 'Cabinet',
		'priority'    => 30,
		'description' => 'Coordonnées et horaires : ils doivent correspondre exactement à la fiche Google Business.',
	) );

	$d    = elm_defaults();
	$text = array(
		'elm_tel'        => 'Téléphone fixe',
		'elm_whatsapp'   => 'WhatsApp (mobile ; vide = bouton masqué)',
		'elm_email'      => 'E-mail public (facultatif ; la boîte doit exister)',
		'elm_adresse_fr' => 'Adresse (FR)',
		'elm_adresse_ar' => 'Adresse (AR)',
		'elm_h_1'        => 'Horaires lundi (ex. 09:30-16:00 ; vide = fermé)',
		'elm_h_2'        => 'Horaires mardi',
		'elm_h_3'        => 'Horaires mercredi',
		'elm_h_4'        => 'Horaires jeudi',
		'elm_h_5'        => 'Horaires vendredi',
		'elm_h_6'        => 'Horaires samedi',
		'elm_h_7'        => 'Horaires dimanche',
		'elm_maps_url'   => 'Lien Google Maps (itinéraire)',
		'elm_map_embed'  => "URL d'intégration de la carte (chargée au clic)",
		'elm_lat'        => 'Latitude',
		'elm_lng'        => 'Longitude',
		'elm_rdv_url'    => 'Lien de prise de rendez-vous en ligne (facultatif)',
		'elm_facebook'   => 'Page Facebook (facultatif)',
		'elm_gtag'       => 'Balise Google Analytics (G-…), jamais chargée pour les connectés',
	);
	$urls = array( 'elm_maps_url', 'elm_map_embed', 'elm_rdv_url', 'elm_facebook' );
	foreach ( $text as $id => $label ) {
		$is_url = in_array( $id, $urls, true );
		$wp->add_setting( $id, array(
			'default'           => $d[ $id ] ?? '',
			'sanitize_callback' => $is_url ? 'esc_url_raw' : ( 'elm_email' === $id ? 'sanitize_email' : 'sanitize_text_field' ),
		) );
		$wp->add_control( $id, array(
			'label'   => $label,
			'section' => 'elm_cabinet',
			'type'    => $is_url ? 'url' : ( 'elm_email' === $id ? 'email' : 'text' ),
		) );
	}
	$wp->add_setting( 'elm_hadith', array( 'default' => '1', 'sanitize_callback' => 'absint' ) );
	$wp->add_control( 'elm_hadith', array(
		'label'   => 'Afficher le hadith du cabinet (section Le cabinet)',
		'section' => 'elm_cabinet',
		'type'    => 'checkbox',
	) );
} );
