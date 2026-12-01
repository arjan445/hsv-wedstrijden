<?php
/**
 * Startlijsten: actueel (lopende en komende wedstrijden) en historie per jaar.
 * $args: weergave (alles|actueel|historie).
 *
 * @package hsv-wedstrijden
 */

$weergave = isset( $args['weergave'] ) ? $args['weergave'] : 'alles';
$type     = 'hsv_startlijst';

if ( 'historie' !== $weergave ) :
	$actueel = hsv_get_wedstrijden( array( 'when' => 'upcoming', 'with_lists' => $type ) );
	?>
	<section class="hsv-lists-block">
		<?php if ( 'alles' === $weergave ) : ?><h2 class="hsv-block-title">Actuele startlijsten</h2><?php endif; ?>
		<?php if ( $actueel ) : ?>
			<?php
			foreach ( $actueel as $p ) {
				hsv_template( 'parts/lijst-groep.php', array( 'post' => $p, 'type' => $type, 'heading' => 'h3' ) );
			}
			?>
		<?php else : ?>
			<p class="hsv-empty">Er zijn op dit moment geen startlijsten voor komende wedstrijden. Startlijsten verschijnen meestal een paar dagen voor de wedstrijd.</p>
		<?php endif; ?>
	</section>
	<?php
endif;

if ( 'actueel' !== $weergave ) :
	global $wpdb;
	$ids   = hsv_wedstrijd_ids_with( $type );
	$years = array();
	if ( $ids ) {
		$in    = implode( ',', array_map( 'intval', $ids ) );
		$years = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT SUBSTR(meta_value,1,4) y FROM {$wpdb->postmeta} WHERE meta_key = '_hsv_end' AND meta_value < %s AND post_id IN ($in) ORDER BY y DESC", hsv_today() ) ); // phpcs:ignore
	}
	$year = isset( $_GET['jaar'] ) ? preg_replace( '/\D/', '', wp_unslash( $_GET['jaar'] ) ) : ''; // phpcs:ignore
	if ( ! in_array( $year, $years, true ) ) {
		$year = $years ? $years[0] : '';
	}
	$past = $year ? hsv_get_wedstrijden( array( 'when' => 'past', 'year' => $year, 'with_lists' => $type ) ) : array();
	?>
	<section class="hsv-lists-block" id="eerder">
		<h2 class="hsv-block-title">Eerdere startlijsten</h2>
		<?php if ( count( $years ) > 1 ) : ?>
			<nav class="hsv-filters hsv-toolbar" aria-label="Jaar">
				<?php foreach ( $years as $y ) : ?>
					<a class="hsv-chip<?php echo $y === $year ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'jaar', $y ) . '#eerder' ); ?>"><?php echo esc_html( $y ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
		<?php if ( $past ) : ?>
			<?php
			foreach ( $past as $p ) {
				hsv_template( 'parts/lijst-groep.php', array( 'post' => $p, 'type' => $type, 'heading' => 'h3' ) );
			}
			?>
		<?php else : ?>
			<p class="hsv-empty">Nog geen eerdere startlijsten.</p>
		<?php endif; ?>
	</section>
	<?php
endif;
