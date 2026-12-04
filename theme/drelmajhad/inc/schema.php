<?php
/**
 * Données structurées schema.org : Physician (cardiologue), adresse et horaires de la fiche Google.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', function () {
	if ( ! is_front_page() ) {
		return;
	}
	$days  = array( 1 => 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' );
	$hours = array();
	foreach ( $days as $n => $name ) {
		foreach ( elm_hours( $n ) as $r ) {
			$hours[] = array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => $name,
				'opens'     => $r[0],
				'closes'    => $r[1],
			);
		}
	}
	$data = array(
		'@context'                  => 'https://schema.org',
		'@type'                     => 'Physician',
		'@id'                       => home_url( '/#cabinet' ),
		'name'                      => 'Dr Amine El Majhad',
		'alternateName'             => array( 'Dr El Majhad Amine', 'الدكتور أمين المجهد' ),
		'medicalSpecialty'          => 'Cardiovascular',
		'description'               => 'Cardiologie et maladies vasculaires à Témara',
		'url'                       => elm_home(),
		'image'                     => ELM_URI . '/assets/img/dr-amine-el-majhad-portrait.webp',
		'telephone'                 => '+' . elm_intl( elm_opt( 'elm_tel' ) ),
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Appartement 5, 1er étage, Bd Dr Abdelkrim Al Khateb, lot 3124, Al Wifak',
			'addressLocality' => 'Témara',
			'addressCountry'  => 'MA',
		),
		'geo'                       => array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => (float) elm_opt( 'elm_lat' ),
			'longitude' => (float) elm_opt( 'elm_lng' ),
		),
		'openingHoursSpecification' => $hours,
		'hasMap'                    => elm_opt( 'elm_maps_url' ),
		'availableService'          => array_map( function ( $e ) {
			return array( '@type' => 'MedicalProcedure', 'name' => $e[0] );
		}, elm_exams() ),
		'sameAs'                    => array_values( array_filter( array( elm_opt( 'elm_facebook' ) ) ) ),
		'availableLanguage'         => array( 'fr', 'ar' ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
} );
