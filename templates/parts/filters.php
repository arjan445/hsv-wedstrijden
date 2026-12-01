<?php
/**
 * Filterbalk van de agenda: drie uitklapmenu's (discipline, soort, locatie) en de actieve filters.
 * $args: keep (weergave/maand), filter (discipline/soort/locatie).
 *
 * @package hsv-wedstrijden
 */

$keep   = $args['keep'];
$filter = $args['filter'];
$groups = array(
	'discipline' => array( 'Discipline', 'Alle disciplines', get_terms( array( 'taxonomy' => 'hsv_discipline', 'hide_empty' => true ) ) ),
	'soort'      => array( 'Soort', 'Alle soorten', get_terms( array( 'taxonomy' => 'hsv_soort', 'hide_empty' => true ) ) ),
	'locatie'    => array( 'Locatie', 'Alle locaties', hsv_get_locaties( true ) ),
);
$url = function ( $key, $value ) use ( $keep, $filter ) {
	$f         = $filter;
	$f[ $key ] = $value;
	return hsv_agenda_url( array_merge( $keep, $f ) );
};
$active = array();
?>
<div class="hsv-fbar">
	<?php foreach ( $groups as $key => $g ) : ?>
		<?php
		$terms = is_wp_error( $g[2] ) ? array() : $g[2];
		if ( count( $terms ) < 2 ) {
			continue;
		}
		$current = null;
		foreach ( $terms as $t ) {
			if ( $filter[ $key ] === $t->slug ) {
				$current  = $t;
				$active[] = array( $key, $t );
			}
		}
		?>
		<details class="hsv-dd<?php echo $current ? ' is-set' : ''; ?>">
			<summary>
				<span class="hsv-dd-label"><?php echo esc_html( $g[0] ); ?></span>
				<?php if ( $current ) : ?><span class="hsv-dd-value"><?php echo esc_html( $current->name ); ?></span><?php endif; ?>
				<svg class="hsv-dd-caret" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</summary>
			<div class="hsv-dd-menu">
				<a class="hsv-dd-item<?php echo $current ? '' : ' is-active'; ?>" href="<?php echo esc_url( $url( $key, '' ) ); ?>"><span class="hsv-dd-mark" aria-hidden="true"></span><?php echo esc_html( $g[1] ); ?></a>
				<?php foreach ( $terms as $t ) : ?>
					<?php $color = 'locatie' === $key ? '' : (string) get_term_meta( $t->term_id, 'hsv_kleur', true ); ?>
					<a class="hsv-dd-item<?php echo $current && $current->term_id === $t->term_id ? ' is-active' : ''; ?>" href="<?php echo esc_url( $url( $key, $t->slug ) ); ?>">
						<span class="hsv-dd-mark" aria-hidden="true"></span>
						<?php if ( 'locatie' === $key ) : ?>
							<svg class="hsv-dd-pin" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11z" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="10" r="2.5" fill="currentColor"/></svg>
						<?php else : ?>
							<span class="hsv-dd-dot" style="background:<?php echo esc_attr( $color ? $color : '#e6e9dc' ); ?>"></span>
						<?php endif; ?>
						<?php echo esc_html( $t->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</details>
	<?php endforeach; ?>

	<?php if ( $active ) : ?>
		<a class="hsv-clear" href="<?php echo esc_url( hsv_agenda_url( $keep ) ); ?>"><span aria-hidden="true">×</span> wis filter<?php echo count( $active ) > 1 ? 's' : ''; ?></a>
	<?php endif; ?>
</div>
<script>
(function () {
	var dds = document.querySelectorAll('.hsv-dd');
	dds.forEach(function (d) {
		d.addEventListener('toggle', function () {
			if (d.open) { dds.forEach(function (o) { if (o !== d) { o.open = false; } }); }
		});
	});
	document.addEventListener('click', function (e) {
		dds.forEach(function (d) { if (d.open && !d.contains(e.target)) { d.open = false; } });
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') { dds.forEach(function (d) { if (d.open) { d.open = false; d.querySelector('summary').focus(); } }); }
	});
})();
</script>
