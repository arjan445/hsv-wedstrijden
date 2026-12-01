<?php
/**
 * Overzicht voor de pagina Wedstrijden: komende wedstrijden, actuele startlijsten en laatste uitslagen.
 * $args: aantal (komende wedstrijden), uitslagen (aantal).
 *
 * @package hsv-wedstrijden
 */

$komend = hsv_get_wedstrijden( array( 'limit' => (int) $args['aantal'], 'only_wedstrijden' => true ) );
$starts = hsv_get_wedstrijden( array( 'when' => 'upcoming', 'with_lists' => 'hsv_startlijst', 'limit' => 4 ) );
?>
<div class="hsv-overzicht">
	<section class="hsv-ov-block">
		<div class="hsv-ov-head">
			<h2>Komende wedstrijden</h2>
			<a class="hsv-link-strong" href="<?php echo esc_url( get_post_type_archive_link( 'hsv_wedstrijd' ) ); ?>">volledige agenda →</a>
		</div>
		<?php if ( $komend ) : ?>
			<div class="hsv-list">
				<?php
				foreach ( $komend as $p ) {
					hsv_template( 'parts/wedstrijd-rij.php', array( 'post' => $p ) );
				}
				?>
			</div>
		<?php else : ?>
			<p class="hsv-empty">Er staan op dit moment geen wedstrijden gepland.</p>
		<?php endif; ?>
	</section>

	<div class="hsv-ov-cols">
		<section class="hsv-ov-block">
			<div class="hsv-ov-head">
				<h2>Startlijsten</h2>
				<a class="hsv-link-strong" href="<?php echo esc_url( hsv_lists_overview_url( 'hsv_startlijst' ) ); ?>">alle startlijsten →</a>
			</div>
			<?php if ( $starts ) : ?>
				<?php
				foreach ( $starts as $p ) {
					hsv_template( 'parts/lijst-groep.php', array( 'post' => $p, 'type' => 'hsv_startlijst', 'heading' => 'h3' ) );
				}
				?>
			<?php else : ?>
				<p class="hsv-empty">Nog geen startlijsten voor de komende wedstrijden. Ze verschijnen meestal een paar dagen voor de wedstrijd.</p>
			<?php endif; ?>
		</section>

		<section class="hsv-ov-block">
			<div class="hsv-ov-head">
				<h2>Laatste uitslagen</h2>
				<a class="hsv-link-strong" href="<?php echo esc_url( hsv_lists_overview_url( 'hsv_uitslag' ) ); ?>">alle uitslagen →</a>
			</div>
			<?php hsv_template( 'parts/laatste-uitslagen.php', array( 'limit' => (int) $args['uitslagen'] ) ); ?>
		</section>
	</div>
</div>
