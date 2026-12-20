<?php
/**
 * The restaurant: menu dishes, table reservations with live availability, private dining
 * enquiries and restaurant details for search engines.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Menu ---------- */

add_action( 'init', function () {
	register_post_type( 'ember_dish', array(
		'labels'       => array( 'name' => 'Menu', 'singular_name' => 'Dish', 'add_new_item' => 'Add a dish', 'edit_item' => 'Edit dish', 'all_items' => 'All dishes', 'menu_name' => 'Menu' ),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-carrot',
		'menu_position'=> 5,
		'supports'     => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
	) );
	register_taxonomy( 'ember_course', 'ember_dish', array(
		'labels'            => array( 'name' => 'Menu sections', 'singular_name' => 'Menu section', 'add_new_item' => 'Add a menu section' ),
		'hierarchical'      => true,
		'public'            => false,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
	) );
} );

function ember_diet_labels() {
	return array( 'v' => 'Vegetarian', 'vg' => 'Vegan', 'gf' => 'Gluten free', 'spicy' => 'Spicy', 'nuts' => 'Contains nuts' );
}

cw_field_box( 'ember_dish', 'Dish details', array(
	'price'     => array( 'label' => 'Price', 'type' => 'number', 'step' => '0.01', 'help' => 'Without the currency sign.' ),
	'price_alt' => array( 'label' => 'Second price (optional)', 'type' => 'text', 'placeholder' => 'e.g. Half portion $14' ),
	'diet'      => array( 'label' => 'Dietary tags', 'type' => 'checkboxes', 'options' => ember_diet_labels() ),
	'signature' => array( 'label' => 'Signature dish (shows on the home page)', 'type' => 'toggle' ),
	'sold_out'  => array( 'label' => 'Sold out today', 'type' => 'toggle' ),
) );

add_filter( 'manage_ember_dish_posts_columns', function ( $c ) {
	$c['ember_price'] = 'Price';
	return $c;
} );
add_action( 'manage_ember_dish_posts_custom_column', function ( $col, $id ) {
	if ( 'ember_price' === $col ) {
		echo esc_html( cw_money( cw_meta( $id, 'price', 0 ) ) ) . ( cw_meta( $id, 'signature' ) ? ' ★' : '' ) . ( cw_meta( $id, 'sold_out' ) ? ' · sold out' : '' );
	}
}, 10, 2 );

/** Menu sections in the order they were added. */
function ember_sections() {
	$t = get_terms( array( 'taxonomy' => 'ember_course', 'hide_empty' => true, 'orderby' => 'term_id' ) );
	return is_wp_error( $t ) ? array() : $t;
}

function ember_dishes( $args = array() ) {
	return get_posts( array_merge( array( 'post_type' => 'ember_dish', 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ), $args ) );
}

function ember_diet_badges( $id ) {
	$out = '';
	foreach ( array_filter( explode( ',', (string) cw_meta( $id, 'diet' ) ) ) as $tag ) {
		$labels = ember_diet_labels();
		if ( isset( $labels[ $tag ] ) ) {
			$out .= '<abbr class="diet diet--' . esc_attr( $tag ) . '" title="' . esc_attr( $labels[ $tag ] ) . '">' . esc_html( strtoupper( 'spicy' === $tag ? '🌶' : ( 'nuts' === $tag ? 'N' : $tag ) ) ) . '</abbr>';
		}
	}
	return $out;
}

/* The full menu, with a tab for each section. */
cw_block( 'menu', array(
	'title'       => 'Restaurant menu',
	'description' => 'Your menu from Menu in the dashboard, grouped by section with tabs.',
	'icon'        => 'grid',
	'align'       => array( 'wide', 'full' ),
	'default_align' => 'wide',
	'controls'    => array(
		'tabs'   => array( 'type' => 'toggle', 'label' => 'Show section tabs', 'default' => true ),
		'legend' => array( 'type' => 'toggle', 'label' => 'Show dietary key', 'default' => true ),
	),
	'render'      => function ( $a ) {
		$sections = ember_sections();
		if ( ! $sections ) {
			return '<div class="cw-empty">Add dishes under Menu in the dashboard and they will appear here.</div>';
		}
		$uid  = wp_unique_id( 'menu-' );
		$html = '<div class="ember-menu" data-cw-tabs>';
		if ( $a['tabs'] ) {
			$html .= '<div class="ember-menu__tabs" role="tablist" aria-label="Menu sections">';
			$html .= '<button type="button" role="tab" class="is-active" aria-selected="true" data-tab="all">Everything</button>';
			foreach ( $sections as $s ) {
				$html .= '<button type="button" role="tab" aria-selected="false" tabindex="-1" data-tab="' . esc_attr( $s->slug ) . '">' . esc_html( $s->name ) . '</button>';
			}
			$html .= '</div>';
		}
		$html .= '<div class="ember-menu__sections">';
		foreach ( $sections as $s ) {
			$dishes = ember_dishes( array( 'tax_query' => array( array( 'taxonomy' => 'ember_course', 'terms' => $s->term_id ) ) ) );
			$html  .= '<section class="ember-menu__section" data-panel="' . esc_attr( $s->slug ) . '" aria-labelledby="' . esc_attr( $uid . $s->slug ) . '">';
			$html  .= '<header class="ember-menu__head"><h3 id="' . esc_attr( $uid . $s->slug ) . '">' . esc_html( $s->name ) . '</h3>' . ( $s->description ? '<p>' . esc_html( $s->description ) . '</p>' : '' ) . '</header><ul class="ember-menu__list">';
			foreach ( $dishes as $d ) {
				$sold = cw_meta( $d->ID, 'sold_out' );
				$html .= '<li class="ember-dish' . ( $sold ? ' is-sold-out' : '' ) . '"><div class="ember-dish__line"><span class="ember-dish__name">' . esc_html( $d->post_title ) . ( cw_meta( $d->ID, 'signature' ) ? ' <span class="ember-dish__star" title="Signature dish">✦</span>' : '' ) . '</span><span class="ember-dish__dots" aria-hidden="true"></span><span class="ember-dish__price">' . ( $sold ? 'Sold out' : esc_html( cw_money( cw_meta( $d->ID, 'price', 0 ) ) ) ) . '</span></div>';
				$html .= '<p class="ember-dish__desc">' . esc_html( $d->post_excerpt ) . ' <span class="ember-dish__diet">' . ember_diet_badges( $d->ID ) . '</span></p>';
				if ( cw_meta( $d->ID, 'price_alt' ) ) {
					$html .= '<p class="ember-dish__alt">' . esc_html( cw_meta( $d->ID, 'price_alt' ) ) . '</p>';
				}
				$html .= '</li>';
			}
			$html .= '</ul></section>';
		}
		$html .= '</div>';
		if ( $a['legend'] ) {
			$html .= '<p class="ember-menu__legend">' . implode( '', array_map( function ( $k, $l ) {
				return '<span><abbr class="diet diet--' . esc_attr( $k ) . '">' . esc_html( strtoupper( 'spicy' === $k ? '🌶' : ( 'nuts' === $k ? 'N' : $k ) ) ) . '</abbr> ' . esc_html( $l ) . '</span>';
			}, array_keys( ember_diet_labels() ), ember_diet_labels() ) ) . '<span>✦ Signature dish</span></p>';
		}
		return $html . '</div>';
	},
) );

/* Signature dishes as photo cards. */
cw_block( 'signature-dishes', array(
	'title'       => 'Signature dishes',
	'description' => 'Dishes marked "Signature" under Menu, as photo cards.',
	'icon'        => 'star',
	'align'       => array( 'wide', 'full' ),
	'default_align' => 'wide',
	'controls'    => array( 'count' => array( 'type' => 'range', 'label' => 'How many', 'default' => 4, 'min' => 1, 'max' => 8 ) ),
	'render'      => function ( $a ) {
		$dishes = ember_dishes( array( 'numberposts' => max( 1, (int) $a['count'] ), 'meta_key' => '_cw_signature', 'meta_value' => '1' ) );
		if ( ! $dishes ) {
			return '<div class="cw-empty">Mark dishes as "Signature" under Menu to show them here.</div>';
		}
		$html = '<div class="ember-sig">';
		foreach ( $dishes as $i => $d ) {
			$course = cw_term_names( $d->ID, 'ember_course' );
			$html  .= '<article class="ember-sig__card reveal reveal-d' . ( $i % 4 ) . '"><div class="ember-sig__img">' . cw_post_image( $d->ID, 'large' ) . '</div><div class="ember-sig__body">';
			$html  .= '<p class="ember-sig__course">' . esc_html( $course ? $course[0] : '' ) . '</p><h3>' . esc_html( $d->post_title ) . '</h3><p>' . esc_html( $d->post_excerpt ) . '</p>';
			$html  .= '<p class="ember-sig__price">' . esc_html( cw_money( cw_meta( $d->ID, 'price', 0 ) ) ) . ' <span class="ember-dish__diet">' . ember_diet_badges( $d->ID ) . '</span></p></div></article>';
		}
		return $html . '</div>';
	},
) );

/* ---------- Reservations ---------- */

add_filter( 'cw_biz_defaults', function ( $d ) {
	return array_merge( $d, array( 'res_covers' => 24, 'res_party' => 8, 'res_ahead' => 60, 'res_last' => 60, 'res_notice' => 60 ) );
} );

add_filter( 'cw_biz_fields', function ( $f ) {
	$f['res_covers']   = array( 'Seats per time slot', 'number', 'Reservations stop for a time once this many guests are booked in that 30-minute slot.' );
	$f['res_party']    = array( 'Largest table bookable online', 'number', 'Bigger groups are asked to call or use Private dining.' );
	$f['res_ahead']    = array( 'Days ahead guests can book', 'number', '' );
	$f['res_last']     = array( 'Last seating (minutes before closing)', 'number', '' );
	$f['res_notice']   = array( 'Minimum notice (minutes)', 'number', 'How soon before a time it can still be booked online.' );
	return $f;
} );

/** Reservation settings with sensible fall-backs. */
function ember_res( $key ) {
	$defaults = array( 'res_covers' => 24, 'res_party' => 8, 'res_ahead' => 60, 'res_last' => 60, 'res_notice' => 60 );
	$v = (int) cw_biz( $key );
	return $v > 0 ? $v : $defaults[ $key ];
}

/** Bookable times on a date with seats left for a party. */
function ember_slots( $date, $party = 2 ) {
	$tz  = wp_timezone();
	$day = DateTime::createFromFormat( '!Y-m-d', $date, $tz );
	if ( ! $day ) {
		return array( 'closed' => true, 'slots' => array(), 'reason' => 'Please choose a date.' );
	}
	$today = new DateTime( 'today', $tz );
	$max   = ( clone $today )->modify( '+' . ember_res( 'res_ahead' ) . ' days' );
	if ( $day < $today || $day > $max ) {
		return array( 'closed' => true, 'slots' => array(), 'reason' => sprintf( 'We take reservations up to %d days ahead.', ember_res( 'res_ahead' ) ) );
	}
	$hours = cw_hours_for( strtolower( $day->format( 'D' ) ) );
	if ( ! $hours ) {
		return array( 'closed' => true, 'slots' => array(), 'reason' => 'We\'re closed on ' . $day->format( 'l' ) . 's.' );
	}
	$open  = DateTime::createFromFormat( 'Y-m-d H:i', $date . ' ' . $hours['open'], $tz );
	$close = DateTime::createFromFormat( 'Y-m-d H:i', $date . ' ' . $hours['close'], $tz );
	if ( $close <= $open ) {
		$close->modify( '+1 day' );
	}
	$last   = ( clone $close )->modify( '-' . ember_res( 'res_last' ) . ' minutes' );
	$cutoff = ( new DateTime( 'now', $tz ) )->modify( '+' . ember_res( 'res_notice' ) . ' minutes' );

	// Seats already taken, per time.
	$taken = array();
	foreach ( get_posts( array( 'post_type' => 'ember_booking', 'numberposts' => -1, 'meta_query' => array( array( 'key' => '_cw_date', 'value' => $date ) ) ) ) as $b ) {
		if ( in_array( get_post_meta( $b->ID, '_cw_status', true ), array( 'cancelled', 'no_show' ), true ) ) {
			continue;
		}
		$t = get_post_meta( $b->ID, '_cw_time', true );
		$taken[ $t ] = ( isset( $taken[ $t ] ) ? $taken[ $t ] : 0 ) + (int) get_post_meta( $b->ID, '_cw_party', true );
	}

	$slots = array();
	for ( $t = clone $open; $t <= $last; $t->modify( '+30 minutes' ) ) {
		$key  = $t->format( 'H:i' );
		$left = ember_res( 'res_covers' ) - ( isset( $taken[ $key ] ) ? $taken[ $key ] : 0 );
		$slots[] = array( 'time' => $key, 'label' => $t->format( 'g:i A' ), 'left' => max( 0, $left ), 'ok' => $t > $cutoff && $left >= $party );
	}
	$any = array_filter( $slots, function ( $s ) {
		return $s['ok'];
	} );
	return array( 'closed' => false, 'slots' => $slots, 'reason' => $any ? '' : 'Fully booked for that party size. Try another day or call us.' );
}

/** The next date with any bookable time (for the form's starting value). */
function ember_first_open_date() {
	for ( $i = 0; $i < 14; $i++ ) {
		$date = wp_date( 'Y-m-d', strtotime( "+$i days" ) );
		$s    = ember_slots( $date, 2 );
		if ( ! $s['closed'] && array_filter( $s['slots'], function ( $x ) {
			return $x['ok'];
		} ) ) {
			return $date;
		}
	}
	return cw_today();
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'ember/v1', '/slots', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'args'                => array(
			'date'  => array( 'required' => true, 'validate_callback' => function ( $v ) {
				return (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v );
			} ),
			'party' => array( 'default' => 2, 'sanitize_callback' => 'absint' ),
		),
		'callback'            => function ( WP_REST_Request $r ) {
			return ember_slots( $r['date'], max( 1, (int) $r['party'] ) );
		},
	) );
} );

cw_register_form( 'booking', array(
	'post_type' => 'ember_booking',
	'label'     => 'Reservations',
	'singular'  => 'Reservation',
	'icon'      => 'dashicons-calendar-alt',
	'statuses'  => array( 'new' => 'Requested', 'confirmed' => 'Confirmed', 'seated' => 'Seated', 'no_show' => 'No-show', 'cancelled' => 'Cancelled' ),
	'columns'   => array( 'date', 'time', 'party', 'phone' ),
	'fields'    => array(
		'date'     => array( 'label' => 'Date', 'type' => 'date', 'required' => true ),
		'time'     => array( 'label' => 'Time', 'required' => true, 'error' => 'Please pick a time.' ),
		'party'    => array( 'label' => 'Guests', 'type' => 'number', 'required' => true ),
		'name'     => array( 'label' => 'Name', 'required' => true, 'error' => 'Please tell us your name.' ),
		'email'    => array( 'label' => 'Email', 'type' => 'email', 'required' => true, 'error' => 'We send your confirmation here.' ),
		'phone'    => array( 'label' => 'Phone', 'required' => true, 'error' => 'In case we need to reach you on the day.' ),
		'occasion' => array( 'label' => 'Occasion' ),
		'notes'    => array( 'label' => 'Notes', 'type' => 'textarea' ),
	),
	'validate'  => function ( $d ) {
		$party = (int) $d['party'];
		if ( $party < 1 || $party > ember_res( 'res_party' ) ) {
			return new WP_Error( 'ember_party', sprintf( 'Online bookings are for 1 to %d guests. For bigger groups, please call us.', ember_res( 'res_party' ) ), array( 'fields' => array( 'party' => 'Choose 1 to ' . ember_res( 'res_party' ) . ' guests.' ) ) );
		}
		$avail = ember_slots( $d['date'], $party );
		if ( $avail['closed'] ) {
			return new WP_Error( 'ember_closed', $avail['reason'], array( 'fields' => array( 'date' => $avail['reason'] ) ) );
		}
		$ok = false;
		foreach ( $avail['slots'] as $s ) {
			if ( $s['time'] === $d['time'] && $s['ok'] ) {
				$ok = true;
			}
		}
		if ( ! $ok ) {
			return new WP_Error( 'ember_full', 'Sorry, that time was just taken. Please choose another.', array( 'fields' => array( 'time' => 'No longer available.' ) ) );
		}
		$d['party'] = $party;
		return $d;
	},
	'title'     => function ( $d ) {
		$when = DateTime::createFromFormat( 'Y-m-d H:i', $d['date'] . ' ' . $d['time'], wp_timezone() );
		return $d['name'] . ' · ' . $d['party'] . ' · ' . ( $when ? $when->format( 'D j M, g:i A' ) : $d['date'] );
	},
	'confirm'   => function ( $d ) {
		$when = DateTime::createFromFormat( 'Y-m-d H:i', $d['date'] . ' ' . $d['time'], wp_timezone() );
		return "Hi {$d['name']},\n\nThank you for booking with " . cw_biz( 'name' ) . ". Here's your request:\n\n" . $when->format( 'l j F Y' ) . ' at ' . $when->format( 'g:i A' ) . "\nTable for {$d['party']}\n\nWe'll confirm by email shortly. Need to change anything? Just reply or call " . cw_biz( 'phone' ) . ".\n\nSee you by the fire,\n" . cw_biz( 'name' );
	},
	'success'   => function ( $d ) {
		$when = DateTime::createFromFormat( 'Y-m-d H:i', $d['date'] . ' ' . $d['time'], wp_timezone() );
		return sprintf( 'Table for %d on %s at %s is requested. We\'ve emailed %s and will confirm shortly.', $d['party'], $when->format( 'l j F' ), $when->format( 'g:i A' ), $d['email'] );
	},
) );

cw_block( 'reservation-form', array(
	'title'       => 'Reservation form',
	'description' => 'Live table booking. Only times with free seats can be chosen; requests appear under Reservations.',
	'icon'        => 'calendar',
	'render'      => function () {
		$first = ember_first_open_date();
		$slots = ember_slots( $first, 2 );
		$max   = wp_date( 'Y-m-d', strtotime( '+' . ember_res( 'res_ahead' ) . ' days' ) );
		$party = array();
		for ( $i = 1; $i <= ember_res( 'res_party' ); $i++ ) {
			$party[ $i ] = $i . ( 1 === $i ? ' guest' : ' guests' );
		}
		$times = array();
		foreach ( $slots['slots'] as $s ) {
			if ( $s['ok'] ) {
				$times[ $s['time'] ] = $s['label'];
			}
		}
		$html  = '<form class="cw-form ember-res" data-cw-form="booking" data-ember-res novalidate>';
		$html .= '<div class="ember-res__when cw-form__wide">';
		$html .= cw_input( 'date', 'Date', array( 'type' => 'date', 'required' => true, 'value' => $first, 'attrs' => 'min="' . esc_attr( cw_today() ) . '" max="' . esc_attr( $max ) . '"' ) );
		$html .= cw_input( 'party', 'Guests', array( 'type' => 'select', 'required' => true, 'options' => $party, 'value' => 2 ) );
		$html .= '</div>';
		$html .= '<fieldset class="ember-res__times cw-f cw-f--full" data-field="time"><legend>Choose a time</legend><div class="ember-res__slots" data-slots>';
		foreach ( $slots['slots'] as $s ) {
			$html .= '<label class="ember-slot' . ( $s['ok'] ? '' : ' is-off' ) . '"><input type="radio" name="time" value="' . esc_attr( $s['time'] ) . '"' . ( $s['ok'] ? '' : ' disabled' ) . '><span>' . esc_html( $s['label'] ) . '</span></label>';
		}
		$html .= '</div><p class="ember-res__note" data-slots-note>' . esc_html( $slots['reason'] ) . '</p><span class="cw-f__error" role="alert"></span></fieldset>';
		$html .= cw_input( 'name', 'Name', array( 'required' => true, 'autocomplete' => 'name' ) );
		$html .= cw_input( 'phone', 'Phone', array( 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel' ) );
		$html .= cw_input( 'email', 'Email', array( 'type' => 'email', 'required' => true, 'autocomplete' => 'email', 'width' => 'full' ) );
		$html .= cw_input( 'occasion', 'Occasion', array( 'type' => 'select', 'options' => array( '' => 'Just dinner', 'Birthday' => 'Birthday', 'Anniversary' => 'Anniversary', 'Date night' => 'Date night', 'Business' => 'Business meal' ) ) );
		$html .= cw_input( 'notes', 'Allergies or requests', array( 'placeholder' => 'Allergies, high chair, outdoor table…' ) );
		$html .= cw_form_traps();
		$html .= '<div class="cw-form__foot"><button class="cw-btn" type="submit">Request table</button><p class="cw-form__fine">Tables for more than ' . (int) ember_res( 'res_party' ) . '? Call ' . esc_html( cw_biz( 'phone' ) ) . ' or see Private dining.</p></div>';
		$html .= '<p class="cw-form__status" aria-live="polite"></p></form>';
		return '<div class="ember-res-wrap">' . $html . '</div>';
	},
) );

/* ---------- Private dining ---------- */

cw_register_form( 'event', array(
	'post_type' => 'ember_event',
	'label'     => 'Private dining',
	'singular'  => 'Private dining enquiry',
	'icon'      => 'dashicons-groups',
	'statuses'  => array( 'new' => 'New', 'quoted' => 'Quote sent', 'booked' => 'Booked', 'declined' => 'Declined' ),
	'columns'   => array( 'date', 'guests', 'package' ),
	'fields'    => array(
		'name'    => array( 'label' => 'Name', 'required' => true ),
		'email'   => array( 'label' => 'Email', 'type' => 'email', 'required' => true ),
		'phone'   => array( 'label' => 'Phone' ),
		'date'    => array( 'label' => 'Preferred date', 'type' => 'date', 'required' => true ),
		'guests'  => array( 'label' => 'Guests', 'type' => 'number', 'required' => true ),
		'package' => array( 'label' => 'Package', 'type' => 'select', 'options' => array( 'Fire Feast table' => 1, 'Chef\'s tasting' => 1, 'Whole restaurant' => 1, 'Not sure yet' => 1 ) ),
		'message' => array( 'label' => 'Tell us about it', 'type' => 'textarea' ),
	),
	'validate'  => function ( $d ) {
		if ( $d['date'] < cw_today() ) {
			return new WP_Error( 'ember_past', 'Please choose a future date.', array( 'fields' => array( 'date' => 'Choose a future date.' ) ) );
		}
		if ( (int) $d['guests'] < 6 || (int) $d['guests'] > 80 ) {
			return new WP_Error( 'ember_guests', 'Private dining is for 6 to 80 guests.', array( 'fields' => array( 'guests' => 'Between 6 and 80 guests.' ) ) );
		}
		$d['guests'] = (int) $d['guests'];
		return $d;
	},
	'title'     => function ( $d ) {
		return $d['name'] . ' · ' . $d['guests'] . ' guests · ' . wp_date( 'j M Y', strtotime( $d['date'] ) );
	},
	'confirm'   => function ( $d ) {
		return "Hi {$d['name']},\n\nThanks for thinking of " . cw_biz( 'name' ) . " for your event. Our events team will send ideas and a quote within two working days.\n\n" . cw_biz( 'name' );
	},
	'success'   => 'Thank you! Our events team will send ideas and a quote within two working days.',
) );

cw_block( 'event-form', array(
	'title'  => 'Private dining enquiry form',
	'icon'   => 'users',
	'render' => function () {
		$html  = '<form class="cw-form" data-cw-form="event" novalidate>';
		$html .= cw_input( 'name', 'Name', array( 'required' => true, 'autocomplete' => 'name' ) );
		$html .= cw_input( 'email', 'Email', array( 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ) );
		$html .= cw_input( 'phone', 'Phone', array( 'type' => 'tel', 'autocomplete' => 'tel' ) );
		$html .= cw_input( 'date', 'Preferred date', array( 'type' => 'date', 'required' => true, 'attrs' => 'min="' . esc_attr( cw_today() ) . '"' ) );
		$html .= cw_input( 'guests', 'Guests', array( 'type' => 'number', 'required' => true, 'value' => 12, 'attrs' => 'min="6" max="80"' ) );
		$html .= cw_input( 'package', 'Package', array( 'type' => 'select', 'options' => array( 'Fire Feast table' => 'Fire Feast table (12–24)', 'Chef\'s tasting' => 'Chef\'s tasting (6–14)', 'Whole restaurant' => 'Whole restaurant (up to 80)', 'Not sure yet' => 'Not sure yet' ) ) );
		$html .= cw_input( 'message', 'Tell us about it', array( 'type' => 'textarea', 'width' => 'full', 'placeholder' => 'The occasion, timings, dietary needs, budget…' ) );
		$html .= cw_form_traps() . '<div class="cw-form__foot"><button class="cw-btn" type="submit">Send enquiry</button></div><p class="cw-form__status" aria-live="polite"></p></form>';
		return '<div class="cw-form-wrap">' . $html . '</div>';
	},
) );

/* ---------- Search engines ---------- */

add_filter( 'cw_og_image', function () {
	return cw_img( 'hero-plate', 'large' );
} );

add_filter( 'cw_schema', function ( $graph ) {
	$r = cw_schema_business( 'Restaurant' );
	$r['servesCuisine']       = array( 'Caribbean', 'Jamaican', 'Wood-fired' );
	$r['priceRange']          = '$$$';
	$r['acceptsReservations'] = home_url( '/reservations/' );
	$r['hasMenu']             = home_url( '/menu/' );
	$graph[] = $r;
	if ( is_page( 'menu' ) ) {
		$sections = array();
		foreach ( ember_sections() as $s ) {
			$items = array();
			foreach ( ember_dishes( array( 'tax_query' => array( array( 'taxonomy' => 'ember_course', 'terms' => $s->term_id ) ) ) ) as $d ) {
				$items[] = array( '@type' => 'MenuItem', 'name' => $d->post_title, 'description' => $d->post_excerpt, 'offers' => array( '@type' => 'Offer', 'price' => (string) cw_meta( $d->ID, 'price', 0 ), 'priceCurrency' => cw_biz( 'currency_code' ) ) );
			}
			$sections[] = array( '@type' => 'MenuSection', 'name' => $s->name, 'hasMenuItem' => $items );
		}
		$graph[] = array( '@type' => 'Menu', '@id' => home_url( '/menu/#menu' ), 'name' => cw_biz( 'name' ) . ' menu', 'hasMenuSection' => $sections );
	}
	return $graph;
} );
