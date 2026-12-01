<?php
/**
 * Eén wedstrijd met zijn startlijsten of uitslagen (datumblok, titel, links).
 * $args: post (wedstrijd), type (hsv_startlijst|hsv_uitslag), heading (h2|h3).
 *
 * @package hsv-wedstrijden
 */

$e = hsv_wedstrijd( $args['post'] );
if ( ! $e ) {
	return;
}
$tag    = isset( $args['heading'] ) && 'h3' === $args['heading'] ? 'h3' : 'h2';
$anchor = 'hsv_uitslag' === $args['type'] ? '#uitslagen' : '#startlijsten';
?>
<section class="hsv-result-group">
	<div class="hsv-result-head">
		<div class="hsv-date" style="background:<?php echo esc_attr( $e['color'] ); ?>;color:<?php echo esc_attr( hsv_contrast( $e['color'] ) ); ?>">
			<span class="hsv-date-d<?php echo strlen( hsv_day_label( $e ) ) > 3 ? ' is-range' : ''; ?>"><?php echo esc_html( hsv_day_label( $e ) ); ?></span>
			<span class="hsv-date-m"><?php echo esc_html( hsv_date( $e['start'], 'M' ) ); ?></span>
		</div>
		<div>
			<?php if ( $e['kind'] ) : ?><div class="hsv-kind"><?php echo esc_html( $e['kind'] ); ?></div><?php endif; ?>
			<<?php echo $tag; // phpcs:ignore ?> class="hsv-row-title"><a href="<?php echo esc_url( $e['url'] . $anchor ); ?>"><?php echo esc_html( $e['title'] ); ?></a></<?php echo $tag; // phpcs:ignore ?>>
			<div class="hsv-row-meta"><?php echo esc_html( hsv_date_label( $e ) ); ?></div>
		</div>
	</div>
	<ul class="hsv-result-items">
		<?php foreach ( hsv_get_lists( $e['id'], $args['type'] ) as $u ) : $i = hsv_list_item( $u ); list( $href, $ext ) = hsv_list_item_target( $i ); ?>
			<li>
				<a href="<?php echo esc_url( $href ); ?>"<?php echo $ext ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $i['title'] ); ?><?php echo $ext ? ' <span class="hsv-ext" aria-hidden="true">↗</span>' : ''; ?></a>
				<span class="hsv-tags">
					<?php echo $i['file_url'] ? '<span>' . esc_html( strtoupper( $i['file_ext'] ) ) . '</span>' : ''; ?>
					<?php echo $i['link'] ? '<span>link</span>' : ''; ?>
					<?php echo $i['images'] ? '<span>' . count( $i['images'] ) . ' foto' . ( count( $i['images'] ) > 1 ? "'s" : '' ) . '</span>' : ''; ?>
				</span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
