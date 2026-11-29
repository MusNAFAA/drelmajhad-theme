<?php defined( 'ABSPATH' ) || exit;
$elm_legal   = elm_page_by_path( 'mentions-legales' );
$elm_privacy = elm_privacy_url();
$elm_sw      = elm_switch_lang();
$elm_wa      = elm_wa_href();
?>
</main>
<footer class="site-footer">
	<div class="wrap site-footer__in">
		<div class="site-footer__id">
			<strong><?php te( 'doctor' ); ?></strong>
			<span><?php echo esc_html( t( 'specialty' ) . ', ' . t( 'city' ) . '. ' . t( 'disclaimer' ) ); ?></span>
		</div>
		<nav class="site-footer__links" aria-label="<?php echo esc_attr( t( 'legal_nav' ) ); ?>">
			<?php if ( $elm_legal ) : ?><a href="<?php echo esc_url( get_permalink( $elm_legal ) ); ?>"><?php te( 'legal' ); ?></a><?php endif; ?>
			<?php if ( $elm_privacy ) : ?><a href="<?php echo esc_url( $elm_privacy ); ?>"><?php te( 'privacy' ); ?></a><?php endif; ?>
			<?php if ( elm_opt( 'elm_facebook' ) ) : ?><a href="<?php echo esc_url( elm_opt( 'elm_facebook' ) ); ?>" rel="noopener">Facebook</a><?php endif; ?>
			<a href="<?php echo esc_url( $elm_sw['url'] ); ?>" lang="<?php echo esc_attr( $elm_sw['lang'] ); ?>" hreflang="<?php echo esc_attr( $elm_sw['lang'] ); ?>"><?php echo esc_html( $elm_sw['label'] ); ?></a>
		</nav>
	</div>
</footer>
<div class="callbar<?php echo $elm_wa ? '' : ' callbar--single'; ?>" role="group" aria-label="<?php echo esc_attr( t( 'contact_bar' ) ); ?>">
	<a class="callbar__tel" href="<?php echo esc_attr( elm_tel_href() ); ?>"><?php echo elm_icon( 'phone' ); // phpcs:ignore ?><?php te( 'call' ); ?></a>
	<?php if ( $elm_wa ) : ?><a class="callbar__wa" href="<?php echo esc_url( $elm_wa ); ?>" rel="noopener"><?php echo elm_icon( 'wa' ); // phpcs:ignore ?>WhatsApp</a><?php endif; ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
