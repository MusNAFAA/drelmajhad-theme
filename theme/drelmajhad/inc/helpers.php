<?php
/**
 * Fonctions utilitaires.
 */
defined( 'ABSPATH' ) || exit;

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

/** Valeurs par défaut du Customizer (section Cabinet) — alignées sur la fiche Google du 29/11/2026. */
function elm_defaults() {
	return array(
		'elm_tel'        => '05 37 62 72 82',
		'elm_whatsapp'   => '06 46 56 45 24',
		'elm_email'      => '',
		'elm_adresse_fr' => 'Appartement 5, 1er étage, Bd Dr Abdelkrim Al Khateb, lot 3124, Al Wifak, Témara',
		'elm_adresse_ar' => 'الشقة 5، الطابق الأول، شارع الدكتور عبد الكريم الخطيب، تجزئة 3124، الوفاق، تمارة',
		'elm_h_1'        => '09:30-16:00',
		'elm_h_2'        => '09:30-16:00',
		'elm_h_3'        => '09:30-13:00',
		'elm_h_4'        => '09:30-16:00',
		'elm_h_5'        => '09:30-16:00',
		'elm_h_6'        => '',
		'elm_h_7'        => '',
		'elm_maps_url'   => 'https://maps.google.com/?cid=14065710152865922579',
		'elm_map_embed'  => 'https://maps.google.com/maps?q=33.9255514,-6.9293633&z=17&output=embed',
		'elm_lat'        => '33.9255514',
		'elm_lng'        => '-6.9293633',
		'elm_rdv_url'    => '',
		'elm_facebook'   => '',
		'elm_gtag'       => '',
		'elm_hadith'     => '1',
	);
}

/** Lit une option du Customizer. Si $bilingual, ajoute _fr ou _ar selon la langue. */
function elm_opt( $key, $bilingual = false ) {
	if ( $bilingual ) {
		$key .= '_' . elm_lang();
	}
	$d = elm_defaults();
	return get_theme_mod( $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

/** Enveloppe un fragment (horaires, numéros) pour qu'il ne s'inverse pas en arabe. */
function elm_ltr( $text ) {
	return '<span class="ltr" dir="ltr">' . esc_html( $text ) . '</span>';
}

/** Numéro au format international pour tel: et wa.me. */
function elm_intl( $number ) {
	$digits = preg_replace( '/\D+/', '', (string) $number );
	if ( 0 === strpos( $digits, '0' ) ) {
		$digits = '212' . substr( $digits, 1 );
	}
	return $digits;
}

function elm_tel_href() {
	return 'tel:+' . elm_intl( elm_opt( 'elm_tel' ) );
}

function elm_wa_href() {
	$n = elm_opt( 'elm_whatsapp' );
	return $n ? 'https://wa.me/' . elm_intl( $n ) : '';
}

/** Heure affichée : « 9h30 » en français, « 9:30 » en arabe. */
function elm_time( $hm ) {
	list( $h, $m ) = array_map( 'intval', explode( ':', $hm ) );
	return 'ar' === elm_lang() ? sprintf( '%d:%02d', $h, $m ) : sprintf( '%dh%02d', $h, $m );
}

/** Plages horaires d'un jour (1 = lundi … 7 = dimanche) : [ ['09:30','16:00'], … ]. */
function elm_hours( $day ) {
	$raw = trim( (string) elm_opt( 'elm_h_' . (int) $day ) );
	$out = array();
	if ( '' === $raw ) {
		return $out;
	}
	foreach ( explode( ',', $raw ) as $range ) {
		$p = array_map( 'trim', explode( '-', $range ) );
		if ( 2 === count( $p ) && preg_match( '/^\d{1,2}:\d{2}$/', $p[0] ) && preg_match( '/^\d{1,2}:\d{2}$/', $p[1] ) ) {
			$out[] = array( sprintf( '%05s', $p[0] ), sprintf( '%05s', $p[1] ) );
		}
	}
	return $out;
}

/** Plages d'un jour en HTML (enveloppées LTR). */
function elm_hours_html( $day ) {
	$ranges = elm_hours( $day );
	if ( ! $ranges ) {
		return esc_html( t( 'closed' ) );
	}
	$parts = array();
	foreach ( $ranges as $r ) {
		$parts[] = elm_ltr( elm_time( $r[0] ) . ' – ' . elm_time( $r[1] ) );
	}
	return implode( ' ' . esc_html( t( 'and' ) ) . ' ', $parts );
}

/** Statut d'ouverture actuel (fuseau du site, Africa/Casablanca). */
function elm_open_status() {
	$now = current_datetime();
	$day = (int) $now->format( 'N' );
	$hm  = $now->format( 'H:i' );
	foreach ( elm_hours( $day ) as $r ) {
		if ( $hm >= $r[0] && $hm < $r[1] ) {
			return array( 'open' => true, 'text' => sprintf( esc_html( t( 'open_today' ) ), elm_ltr( elm_time( $r[0] ) ), elm_ltr( elm_time( $r[1] ) ) ) );
		}
	}
	for ( $i = 0; $i < 7; $i++ ) {
		$d = ( ( $day - 1 + $i ) % 7 ) + 1;
		foreach ( elm_hours( $d ) as $r ) {
			if ( 0 === $i && $hm >= $r[0] ) {
				continue;
			}
			$when = 0 === $i ? t( 'today' ) : ( 1 === $i ? t( 'tomorrow' ) : mb_strtolower( t( 'day_' . $d ) ) );
			return array( 'open' => false, 'text' => sprintf( esc_html( t( 'opens_at' ) ), esc_html( $when ), elm_ltr( elm_time( $r[0] ) ) ) );
		}
	}
	return array( 'open' => false, 'text' => esc_html( t( 'closed_now' ) ) );
}

/** URL de l'accueil dans la langue courante. */
function elm_home() {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}

/** Image fournie avec le thème. */
function elm_asset_img( $file, $alt_key, $attrs = array() ) {
	$a = array_merge( array( 'loading' => 'lazy', 'decoding' => 'async' ), $attrs );
	$html = '';
	foreach ( $a as $k => $v ) {
		$html .= sprintf( ' %s="%s"', esc_attr( $k ), esc_attr( $v ) );
	}
	return sprintf( '<img src="%s" alt="%s"%s>', esc_url( ELM_URI . '/assets/img/' . $file ), esc_attr( t( $alt_key ) ), $html );
}

/** Icône SVG en ligne. */
function elm_icon( $name ) {
	$p = array(
		'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'wa'    => '<path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 21l2.1-5.4A8.4 8.4 0 1 1 21 11.5z"/>',
		'menu'  => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'pin'   => '<circle cx="12" cy="10" r="3"/><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/>',
	);
	return '<svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( $p[ $name ] ?? '' ) . '</svg>';
}

/** Tracé ECG à boucle en cœur (signature, d'après le couloir du cabinet). */
function elm_trace() {
	$d = 'M0 120 L120 120 Q127 111 134 120 L144 120 L148 129 L155 50 L162 140 L168 120 L186 120 Q200 104 214 120 L330 120 Q337 111 344 120 L354 120 L358 129 L365 50 L372 140 L378 120 L396 120 Q410 104 424 120 L560 120 C526 96 520 58 541 54 C553 52 560 63 560 70 C560 63 567 52 579 54 C600 58 594 96 560 120 L640 120 Q647 111 654 120 L664 120 L668 129 L675 40 L682 140 L688 120 L706 120 Q720 104 734 120 L880 120 Q887 111 894 120 L904 120 L908 129 L915 50 L922 140 L928 120 L946 120 Q960 104 974 120 L1110 120 Q1117 111 1124 120 L1134 120 L1138 129 L1145 50 L1152 140 L1158 120 L1176 120 Q1190 104 1204 120 L1330 120 Q1337 111 1344 120 L1354 120 L1358 129 L1365 57 L1372 140 L1378 120 L1396 120 Q1410 104 1424 120 L1440 120';
	return '<svg class="trace" viewBox="0 0 1440 160" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path class="trace__line" d="' . $d . '"/><circle class="trace__beat" cx="675" cy="40" r="6"/></svg>';
}
