<?php
/**
 * Accueil (page unique) : hero, examens, cabinet, parcours, horaires et accès.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$elm_status = elm_open_status();
$elm_wa     = elm_wa_href();
$elm_today  = (int) current_datetime()->format( 'N' );
?>

<section class="hero paper">
	<div class="wrap hero__in">
		<div class="hero__text">
			<p class="status<?php echo $elm_status['open'] ? ' status--open' : ''; ?>"><span class="status__dot" aria-hidden="true"></span><span><?php echo $elm_status['text']; // phpcs:ignore -- échappé dans elm_open_status ?></span></p>
			<h1 class="hero__title"><?php te( 'hero_title' ); ?></h1>
			<p class="hero__lead"><?php te( 'hero_lead' ); ?></p>
			<div class="hero__actions">
				<a class="btn btn--blue btn--lg" href="<?php echo esc_attr( elm_tel_href() ); ?>"><?php te( 'call' ); ?></a>
				<?php if ( $elm_wa ) : ?><a class="btn btn--ghost btn--lg" href="<?php echo esc_url( $elm_wa ); ?>" rel="noopener"><?php te( 'whatsapp' ); ?></a><?php endif; ?>
			</div>
			<p class="hero__note"><?php te( 'rdv_note' ); ?></p>
		</div>
		<figure class="hero__portrait">
			<?php echo elm_asset_img( 'dr-amine-el-majhad-portrait.webp', 'portrait_alt', array( 'width' => 693, 'height' => 866, 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore ?>
			<figcaption><strong><?php te( 'doctor' ); ?></strong><?php te( 'portrait_cap' ); ?></figcaption>
		</figure>
	</div>
	<?php echo elm_trace(); // phpcs:ignore ?>
</section>

<section id="examens" class="section">
	<div class="wrap split">
		<div>
			<h2 class="h2"><?php te( 'exams_title' ); ?></h2>
			<p class="intro"><?php te( 'exams_intro' ); ?></p>
		</div>
		<ul class="exams">
			<?php foreach ( elm_exams() as $elm_e ) : ?>
				<li class="exams__item"><h3><?php echo esc_html( $elm_e[0] ); ?></h3><p><?php echo esc_html( $elm_e[1] ); ?></p></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section id="cabinet" class="section section--dark">
	<div class="wrap">
		<div class="section__head">
			<h2 class="h2"><?php te( 'cabinet_title' ); ?></h2>
			<p><?php te( 'cabinet_text' ); ?></p>
		</div>
		<div class="gallery">
			<?php
			echo elm_asset_img( 'couloir-ecg.webp', 'alt_couloir', array( 'class' => 'gallery__main', 'width' => 1024, 'height' => 678 ) ); // phpcs:ignore
			echo elm_asset_img( 'salle-examen.webp', 'alt_examen', array( 'width' => 1024, 'height' => 678 ) ); // phpcs:ignore
			echo elm_asset_img( 'salle-attente.webp', 'alt_attente', array( 'width' => 1024, 'height' => 678 ) ); // phpcs:ignore
			echo elm_asset_img( 'salle-examen-2.webp', 'alt_examen2', array( 'width' => 1024, 'height' => 678 ) ); // phpcs:ignore
			echo elm_asset_img( 'docteur-cabinet.webp', 'alt_docteur', array( 'class' => 'gallery__dr', 'width' => 1024, 'height' => 678 ) ); // phpcs:ignore
			?>
		</div>
		<?php if ( elm_opt( 'elm_hadith' ) ) : ?>
			<figure class="hadith">
				<blockquote lang="ar" dir="rtl">أَلا وإنَّ في الجَسَدِ مُضْغَةً، إذا صَلَحَتْ صَلَحَ الجَسَدُ كُلُّهُ، وإذا فَسَدَتْ فَسَدَ الجَسَدُ كُلُّهُ، أَلا وهي <span class="hadith__heart">القَلْبُ</span></blockquote>
				<figcaption>
					<?php if ( t( 'hadith_tr' ) ) : ?><span class="hadith__tr"><?php te( 'hadith_tr' ); ?></span><?php endif; ?>
					<span class="hadith__src"><?php te( 'hadith_src' ); ?></span>
				</figcaption>
			</figure>
		<?php endif; ?>
	</div>
</section>

<section id="parcours" class="section">
	<div class="wrap split">
		<div class="parcours__head">
			<h2 class="h2"><?php te( 'parcours_title' ); ?></h2>
			<?php echo elm_asset_img( 'dr-amine-el-majhad-cabinet.webp', 'alt_dr_pro', array( 'class' => 'parcours__photo', 'width' => 766, 'height' => 958 ) ); // phpcs:ignore ?>
		</div>
		<dl class="parcours">
			<?php foreach ( elm_parcours() as $elm_p ) : ?>
				<div class="parcours__row"><dt><?php echo esc_html( $elm_p[0] ); ?></dt><dd><?php echo esc_html( $elm_p[1] ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section id="contact" class="section paper section--contact">
	<div class="wrap contact">
		<div class="card">
			<h2 class="h3"><?php te( 'hours_title' ); ?></h2>
			<table class="hours">
				<?php for ( $elm_d = 1; $elm_d <= 7; $elm_d++ ) : ?>
					<tr<?php echo $elm_d === $elm_today ? ' class="is-today"' : ''; ?>>
						<th scope="row"><?php te( 'day_' . $elm_d ); ?><?php if ( $elm_d === $elm_today ) : ?><span class="hours__today">, <?php te( 'today_mark' ); ?></span><?php endif; ?></th>
						<td<?php echo elm_hours( $elm_d ) ? '' : ' class="is-closed"'; ?>><?php echo elm_hours_html( $elm_d ); // phpcs:ignore ?></td>
					</tr>
				<?php endfor; ?>
			</table>
		</div>
		<div class="access">
			<h2 class="h3"><?php te( 'access_title' ); ?></h2>
			<address><?php echo esc_html( elm_opt( 'elm_adresse', true ) ); ?></address>
			<div class="map" data-map="<?php echo esc_url( elm_opt( 'elm_map_embed' ) ); ?>">
				<p><?php te( 'map_note' ); ?></p>
				<button class="btn btn--ghost map__btn" type="button" data-title="<?php echo esc_attr( t( 'map_title' ) ); ?>"><?php te( 'map_show' ); ?></button>
			</div>
			<div class="access__actions">
				<a class="btn btn--blue" href="<?php echo esc_url( elm_opt( 'elm_maps_url' ) ); ?>" rel="noopener"><?php echo elm_icon( 'pin' ); // phpcs:ignore ?><?php te( 'directions' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_attr( elm_tel_href() ); ?>"><?php echo elm_icon( 'phone' ); // phpcs:ignore ?><?php echo elm_ltr( elm_opt( 'elm_tel' ) ); // phpcs:ignore ?></a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
