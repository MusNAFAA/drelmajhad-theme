<?php
/**
 * Gabarit de repli.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="section">
	<div class="wrap prose">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				the_title( '<h1 class="h2">', '</h1>' );
				the_content();
			endwhile;
		else :
			echo '<h1 class="h2">' . esc_html( t( '404_title' ) ) . '</h1>';
		endif;
		?>
	</div>
</section>
<?php
get_footer();
