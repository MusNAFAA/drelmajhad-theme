<?php defined( 'ABSPATH' ) || exit;
$elm_home = elm_home();
$elm_base = is_front_page() ? '' : $elm_home;
$elm_sw   = elm_switch_lang();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#contenu"><?php te( 'skip' ); ?></a>
<header class="site-header">
	<div class="wrap site-header__in">
		<a class="brand" href="<?php echo esc_url( $elm_home ); ?>">
			<span class="brand__name"><?php te( 'doctor' ); ?></span>
			<span class="brand__role"><?php te( 'role' ); ?></span>
		</a>
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="<?php echo esc_attr( t( 'menu' ) ); ?>"><?php echo elm_icon( 'menu' ); // phpcs:ignore ?></button>
		<nav id="site-nav" class="site-nav" aria-label="<?php echo esc_attr( t( 'main_nav' ) ); ?>">
			<a href="<?php echo esc_url( $elm_base . '#examens' ); ?>"><?php te( 'nav_exams' ); ?></a>
			<a href="<?php echo esc_url( $elm_base . '#cabinet' ); ?>"><?php te( 'nav_cabinet' ); ?></a>
			<a href="<?php echo esc_url( $elm_base . '#parcours' ); ?>"><?php te( 'nav_parcours' ); ?></a>
			<a href="<?php echo esc_url( $elm_base . '#contact' ); ?>"><?php te( 'nav_hours' ); ?></a>
			<a class="site-nav__lang" href="<?php echo esc_url( $elm_sw['url'] ); ?>" lang="<?php echo esc_attr( $elm_sw['lang'] ); ?>" hreflang="<?php echo esc_attr( $elm_sw['lang'] ); ?>" aria-label="<?php echo esc_attr( t( 'lang_switch' ) ); ?>"><?php echo esc_html( $elm_sw['label'] ); ?></a>
		</nav>
		<a class="btn btn--blue site-header__cta" href="<?php echo esc_attr( elm_tel_href() ); ?>"><?php echo elm_ltr( elm_opt( 'elm_tel' ) ); // phpcs:ignore ?></a>
	</div>
</header>
<main id="contenu">
