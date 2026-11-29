<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="section paper">
	<div class="wrap prose">
		<h1 class="h2"><?php te( '404_title' ); ?></h1>
		<p><?php te( '404_text' ); ?></p>
		<p><a class="btn btn--blue" href="<?php echo esc_url( elm_home() ); ?>"><?php te( '404_back' ); ?></a></p>
	</div>
</section>
<?php
get_footer();
