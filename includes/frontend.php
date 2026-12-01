<?php
/**
 * Voorkant: templates, styles, shortcodes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Plugin-templates gebruiken tenzij het thema een eigen versie heeft (in de themamap of in /hsv-wedstrijden/). */
add_filter( 'template_include', function ( $template ) {
	$map = array();
	if ( is_post_type_archive( 'hsv_wedstrijd' ) || is_tax( array( 'hsv_discipline', 'hsv_soort' ) ) ) {
		$map = array( 'archive-hsv_wedstrijd.php', 'archive-wedstrijd.php' );
	} elseif ( is_singular( 'hsv_wedstrijd' ) ) {
		$map = array( 'single-hsv_wedstrijd.php', 'single-wedstrijd.php' );
	} elseif ( is_post_type_archive( 'hsv_uitslag' ) ) {
		$map = array( 'archive-hsv_uitslag.php', 'archive-uitslagen.php' );
	} elseif ( is_singular( array( 'hsv_uitslag', 'hsv_startlijst' ) ) ) {
		$map = array( 'single-' . get_post_type() . '.php', 'single-lijst.php' );
	}
	if ( ! $map ) {
		return $template;
	}
	if ( basename( $template ) === $map[0] ) {
		return $template; // Thema heeft zelf een template in de hoofdmap.
	}
	return hsv_locate_template( $map[1] );
}, 20 );

/* Hoofdquery van archieven klein houden: de templates halen zelf hun data op. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( array( 'hsv_wedstrijd', 'hsv_uitslag' ) ) || $q->is_tax( array( 'hsv_discipline', 'hsv_soort' ) ) ) {
		$q->set( 'posts_per_page', 1 );
		$q->set( 'no_found_rows', true );
	}
} );

/* Archieven zonder berichten geven anders een 404. */
add_filter( 'pre_handle_404', function ( $handled, $q ) {
	if ( $q->is_post_type_archive( array( 'hsv_wedstrijd', 'hsv_uitslag' ) ) ) {
		return true;
	}
	return $handled;
}, 10, 2 );

/* Interne agenda-items (bijv. bestuursvergadering) zijn niet openbaar te bekijken. */
add_action( 'template_redirect', function () {
	if ( is_singular( 'hsv_wedstrijd' ) && '1' === get_post_meta( get_queried_object_id(), '_hsv_intern', true ) && ! current_user_can( 'edit_posts' ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}, 5 );

/* Losse startlijst/uitslag zonder tekst en foto's: direct door naar het bestand of de link (ook voor oude links). */
add_action( 'template_redirect', function () {
	if ( ! is_singular( array( 'hsv_startlijst', 'hsv_uitslag' ) ) || current_user_can( 'edit_posts' ) ) {
		return;
	}
	list( $href, $ext ) = hsv_list_item_target( hsv_list_item( get_queried_object() ) );
	if ( $ext ) {
		wp_redirect( $href, 302, 'HSV Wedstrijden' ); // phpcs:ignore WordPress.Security.SafeRedirect
		exit;
	}
}, 6 );

add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
	if ( 'hsv_wedstrijd' === $post_type ) {
		$args['meta_query'] = array( hsv_public_meta_query() );
	}
	return $args;
}, 10, 2 );

/* Interne items ook uit de sitemaps van Rank Math en Yoast houden. */
$hsv_sitemap_exclude = function ( $url, $type, $object ) {
	if ( 'post' === $type && $object instanceof WP_Post && 'hsv_wedstrijd' === $object->post_type && '1' === get_post_meta( $object->ID, '_hsv_intern', true ) ) {
		return false;
	}
	return $url;
};
add_filter( 'rank_math/sitemap/entry', $hsv_sitemap_exclude, 10, 3 );
add_filter( 'wpseo_sitemap_entry', $hsv_sitemap_exclude, 10, 3 );

/* Startlijsten niet indexeren (Rank Math / Yoast / WordPress). */
add_filter( 'wp_robots', function ( $robots ) {
	if ( is_singular( 'hsv_startlijst' ) ) {
		$robots['noindex'] = true;
	}
	return $robots;
} );

add_filter( 'wp_sitemaps_taxonomies', function ( $taxonomies ) {
	unset( $taxonomies['hsv_locatie'] );
	return $taxonomies;
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'hsv-wedstrijden', HSV_URL . 'assets/hsv.css', array(), HSV_VERSION );
	if ( ( is_post_type_archive( 'hsv_wedstrijd' ) || is_tax( array( 'hsv_discipline', 'hsv_soort' ) ) ) && 'maand' === hsv_agenda_state()['view'] && apply_filters( 'hsv_use_fullcalendar', true ) ) {
		wp_enqueue_script( 'fullcalendar', HSV_URL . 'assets/vendor/fullcalendar/index.global.min.js', array(), '6.1.22', true );
		wp_enqueue_script( 'fullcalendar-nl', HSV_URL . 'assets/vendor/fullcalendar/locale-nl.global.min.js', array( 'fullcalendar' ), '6.1.22', true );
		wp_enqueue_script( 'hsv-kalender', HSV_URL . 'assets/kalender.js', array( 'fullcalendar', 'fullcalendar-nl' ), HSV_VERSION, true );
	}
} );

/* Schema.org-gegevens voor Google op de wedstrijdpagina. */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'hsv_wedstrijd' ) ) {
		return;
	}
	$e = hsv_wedstrijd();
	if ( ! $e || ! $e['start'] ) {
		return;
	}
	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'SportsEvent',
		'name'        => $e['title'],
		'startDate'   => $e['start'],
		'endDate'     => $e['end'],
		'url'         => $e['url'],
		'eventStatus' => 'https://schema.org/EventScheduled',
		'location'    => array( '@type' => 'Place', 'name' => $e['location'] ? $e['location'] : get_bloginfo( 'name' ) ),
		'organizer'   => array( '@type' => 'SportsOrganization', 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ),
	);
	if ( has_post_thumbnail( $e['id'] ) ) {
		$data['image'] = get_the_post_thumbnail_url( $e['id'], 'large' );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $data ) . "</script>\n";
} );

/* ------------------------------------------------------------------
 * Shortcodes
 * [hsv_agenda aantal="5" discipline="springen" soort="knhs-wedstrijd" locatie="grote-hal" wedstrijden="ja"]
 * [hsv_uitslagen aantal="3"]   laatste wedstrijden met uitslag
 * [hsv_startlijsten weergave="alles|actueel|historie"]   actuele startlijsten en eerdere per jaar
 * [hsv_wedstrijden_overzicht aantal="6" uitslagen="5"]  komende wedstrijden, startlijsten en uitslagen
 * ---------------------------------------------------------------- */
add_shortcode( 'hsv_agenda', function ( $atts ) {
	$a = shortcode_atts( array( 'aantal' => 5, 'discipline' => '', 'soort' => '', 'locatie' => '', 'wedstrijden' => 'nee' ), $atts );
	$posts = hsv_get_wedstrijden( array(
		'limit'            => (int) $a['aantal'],
		'discipline'       => sanitize_title( $a['discipline'] ),
		'soort'            => sanitize_title( $a['soort'] ),
		'locatie'          => sanitize_title( $a['locatie'] ),
		'only_wedstrijden' => 'ja' === $a['wedstrijden'],
	) );
	if ( ! $posts ) {
		return '<div class="hsv"><p class="hsv-empty">Er staan op dit moment geen wedstrijden gepland.</p></div>';
	}
	$out = '<div class="hsv"><div class="hsv-list">';
	foreach ( $posts as $p ) {
		$out .= hsv_render( 'parts/wedstrijd-rij.php', array( 'post' => $p ) );
	}
	return $out . '</div></div>';
} );

add_shortcode( 'hsv_uitslagen', function ( $atts ) {
	$a = shortcode_atts( array( 'aantal' => 3 ), $atts );
	return '<div class="hsv">' . hsv_render( 'parts/laatste-uitslagen.php', array( 'limit' => (int) $a['aantal'] ) ) . '</div>';
} );

add_shortcode( 'hsv_startlijsten', function ( $atts ) {
	$a = shortcode_atts( array( 'weergave' => 'alles' ), $atts );
	$w = in_array( $a['weergave'], array( 'alles', 'actueel', 'historie' ), true ) ? $a['weergave'] : 'alles';
	return '<div class="hsv hsv-results">' . hsv_render( 'parts/startlijsten-overzicht.php', array( 'weergave' => $w ) ) . '</div>';
} );

add_shortcode( 'hsv_wedstrijden_overzicht', function ( $atts ) {
	$a = shortcode_atts( array( 'aantal' => 6, 'uitslagen' => 5 ), $atts );
	return '<div class="hsv">' . hsv_render( 'parts/overzicht.php', array( 'aantal' => max( 1, (int) $a['aantal'] ), 'uitslagen' => max( 1, (int) $a['uitslagen'] ) ) ) . '</div>';
} );
