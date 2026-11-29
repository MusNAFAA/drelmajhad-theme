<?php
/**
 * Page simple (mentions légales, confidentialité).
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article class="section">
		<div class="wrap prose">
			<?php the_title( '<h1 class="h2">', '</h1>' ); ?>
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;
get_footer();
