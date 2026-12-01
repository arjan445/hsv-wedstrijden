<?php
/**
 * /uitslagen/: alle wedstrijden met uitslagen, per jaar.
 *
 * @package hsv-wedstrijden
 */

get_header();

global $wpdb;
$ids   = hsv_wedstrijd_ids_with( 'hsv_uitslag' );
$years = array();
if ( $ids ) {
	$in    = implode( ',', array_map( 'intval', $ids ) );
	$years = $wpdb->get_col( "SELECT DISTINCT SUBSTR(meta_value,1,4) y FROM {$wpdb->postmeta} WHERE meta_key = '_hsv_start' AND post_id IN ($in) ORDER BY y DESC" ); // phpcs:ignore
}
$year = isset( $_GET['jaar'] ) ? preg_replace( '/\D/', '', wp_unslash( $_GET['jaar'] ) ) : ''; // phpcs:ignore
if ( ! in_array( $year, $years, true ) ) {
	$year = $years ? $years[0] : '';
}
$hsv_items = $year ? hsv_get_wedstrijden( array( 'when' => 'all', 'year' => $year, 'with_uitslagen' => true ) ) : array();
usort( $hsv_items, function ( $a, $b ) {
	return strcmp( get_post_meta( $b->ID, '_hsv_start', true ), get_post_meta( $a->ID, '_hsv_start', true ) );
} );
?>
<div class="hsv hsv-results">
	<div class="hsv-wrap">
		<header class="hsv-page-head">
			<div>
				<h1>Uitslagen</h1>
				<p class="hsv-lead">Uitslagen van wedstrijden bij onze vereniging.</p>
			</div>
			<a class="hsv-link-strong" href="<?php echo esc_url( get_post_type_archive_link( 'hsv_wedstrijd' ) ); ?>">naar de agenda →</a>
		</header>

		<?php if ( count( $years ) > 1 ) : ?>
			<nav class="hsv-filters hsv-toolbar" aria-label="Jaar">
				<?php foreach ( $years as $y ) : ?>
					<a class="hsv-chip<?php echo $y === $year ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'jaar', $y, get_post_type_archive_link( 'hsv_uitslag' ) ) ); ?>"><?php echo esc_html( $y ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( $hsv_items ) : ?>
			<?php
			foreach ( $hsv_items as $p ) {
				hsv_template( 'parts/lijst-groep.php', array( 'post' => $p, 'type' => 'hsv_uitslag' ) );
			}
			?>
		<?php else : ?>
			<p class="hsv-empty">Er zijn nog geen uitslagen gepubliceerd.</p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
