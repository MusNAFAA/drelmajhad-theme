<?php
/**
 * Gabarit de repli (squelette technique, avant intégration de la maquette).
 */
defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<main class="elm-wip">
	<div>
		<p><strong>Dr Amine El Majhad</strong> — <?php echo esc_html( 'ar' === elm_lang() ? 'أمراض القلب والشرايين' : 'Cardiologie et maladies vasculaires' ); ?></p>
		<?php
		while ( have_posts() ) :
			the_post();
			the_title( '<h1>', '</h1>' );
			the_content();
		endwhile;
		?>
	</div>
</main>
<?php wp_footer(); ?>
</body>
</html>
