<?php
/**
 * Agenda: lijst, maand of bezetting; filter op discipline, soort en locatie.
 *
 * @package hsv-wedstrijden
 */

get_header();
$s      = hsv_agenda_state();
$keep   = array(
	'weergave' => $s['view'],
	'maand'    => 'maand' === $s['view'] ? $s['ym'] : '',
);
$filter = array( 'discipline' => $s['disc'], 'soort' => $s['soort'], 'locatie' => $s['locatie'] );
?>
<div class="hsv hsv-agenda">
	<div class="hsv-wrap">
		<header class="hsv-page-head">
			<div>
				<h1>Agenda</h1>
				<p class="hsv-lead"><?php echo esc_html( apply_filters( 'hsv_agenda_intro', 'Wedstrijden, trainingen en activiteiten op onze accommodatie.' ) ); ?></p>
			</div>
			<a class="hsv-link-strong" href="<?php echo esc_url( hsv_ical_url() ); ?>">+ zet de agenda in je telefoon</a>
		</header>

		<div class="hsv-toolbar">
			<?php if ( 'bezetting' !== $s['view'] ) : ?>
				<?php hsv_template( 'parts/filters.php', array( 'keep' => $keep, 'filter' => $filter ) ); ?>
			<?php else : ?>
				<p class="hsv-lead">Wanneer zijn de hal, het buitenparcours en de kantine bezet?</p>
			<?php endif; ?>
			<div class="hsv-switch" role="group" aria-label="Weergave">
				<a class="<?php echo 'maand' === $s['view'] ? 'is-active' : ''; ?>" href="<?php echo hsv_agenda_url( array_merge( array( 'weergave' => 'maand' ), $filter ) ); // phpcs:ignore ?>">Maand</a>
				<a class="<?php echo 'lijst' === $s['view'] ? 'is-active' : ''; ?>" href="<?php echo hsv_agenda_url( array_merge( array( 'weergave' => 'lijst' ), $filter ) ); // phpcs:ignore ?>">Lijst</a>
				<?php if ( hsv_get_locaties() ) : ?>
					<a class="<?php echo 'bezetting' === $s['view'] ? 'is-active' : ''; ?>" href="<?php echo hsv_agenda_url( array( 'weergave' => 'bezetting' ) ); // phpcs:ignore ?>">Bezetting</a>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( 'bezetting' === $s['view'] ) : ?>
			<?php hsv_template( 'parts/bezetting.php', $s ); ?>
		<?php elseif ( 'maand' === $s['view'] ) : ?>
			<?php hsv_template( apply_filters( 'hsv_use_fullcalendar', true ) ? 'parts/kalender.php' : 'parts/maand.php', $s ); ?>
		<?php else : ?>
			<?php $hsv_items = hsv_get_wedstrijden( $filter ); ?>
			<?php if ( $hsv_items ) : ?>
				<div class="hsv-list">
					<?php
					$month = '';
					foreach ( $hsv_items as $p ) {
						$m = substr( (string) get_post_meta( $p->ID, '_hsv_start', true ), 0, 7 );
						if ( $m !== $month ) {
							$month = $m;
							echo '<h2 class="hsv-month-label">' . esc_html( ucfirst( hsv_date( $m . '-01', 'F Y' ) ) ) . '</h2>';
						}
						hsv_template( 'parts/wedstrijd-rij.php', array( 'post' => $p ) );
					}
					?>
				</div>
			<?php else : ?>
				<p class="hsv-empty">Er staat niets gepland<?php echo array_filter( $filter ) ? ' voor dit filter' : ''; ?>.</p>
			<?php endif; ?>
		<?php endif; ?>

		<p class="hsv-more"><a class="hsv-link-strong" href="<?php echo esc_url( get_post_type_archive_link( 'hsv_uitslag' ) ); ?>">Afgelopen wedstrijden en uitslagen →</a></p>
	</div>
</div>
<?php
get_footer();
