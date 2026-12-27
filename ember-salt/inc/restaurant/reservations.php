<?php
/**
 * Table reservations with live availability: seats per slot, party size, notice,
 * last seating, and the reservation form.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Reservations ---------- */

add_filter(
	'cw_biz_defaults',
	function ( $d ) {
		return array_merge(
			$d,
			array(
				'res_covers' => 24,
				'res_party'  => 8,
				'res_ahead'  => 60,
				'res_last'   => 60,
				'res_notice' => 60,
			)
		);
	}
);

add_filter(
	'cw_biz_fields',
	function ( $f ) {
		$f['res_covers'] = array( 'Seats per time slot', 'number', 'Reservations stop for a time once this many guests are booked in that 30-minute slot.' );
		$f['res_party']  = array( 'Largest table bookable online', 'number', 'Bigger groups are asked to call or use Private dining.' );
		$f['res_ahead']  = array( 'Days ahead guests can book', 'number', '' );
		$f['res_last']   = array( 'Last seating (minutes before closing)', 'number', '' );
		$f['res_notice'] = array( 'Minimum notice (minutes)', 'number', 'How soon before a time it can still be booked online.' );
		return $f;
	}
);

/** Reservation settings with sensible fall-backs. */
function ember_res( $key ) {
	$defaults = array(
		'res_covers' => 24,
		'res_party'  => 8,
		'res_ahead'  => 60,
		'res_last'   => 60,
		'res_notice' => 60,
	);
	$v        = (int) cw_biz( $key );
	return $v > 0 ? $v : $defaults[ $key ];
}

/** Bookable times on a date with seats left for a party. */
function ember_slots( $date, $party = 2 ) {
	$tz  = wp_timezone();
	$day = DateTime::createFromFormat( '!Y-m-d', $date, $tz );
	if ( ! $day ) {
		return array(
			'closed' => true,
			'slots'  => array(),
			'reason' => 'Please choose a date.',
		);
	}
	$today = new DateTime( 'today', $tz );
	$max   = ( clone $today )->modify( '+' . ember_res( 'res_ahead' ) . ' days' );
	if ( $day < $today || $day > $max ) {
		return array(
			'closed' => true,
			'slots'  => array(),
			'reason' => sprintf( 'We take reservations up to %d days ahead.', ember_res( 'res_ahead' ) ),
		);
	}
	$hours = cw_hours_for( strtolower( $day->format( 'D' ) ) );
	if ( ! $hours ) {
		return array(
			'closed' => true,
			'slots'  => array(),
			'reason' => 'We\'re closed on ' . $day->format( 'l' ) . 's.',
		);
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
	foreach ( get_posts(
		array(
			'post_type'   => 'ember_booking',
			'numberposts' => -1,
			'meta_query'  => array(
				array(
					'key'   => '_cw_date',
					'value' => $date,
				),
			),
		)
	) as $b ) {
		if ( in_array( get_post_meta( $b->ID, '_cw_status', true ), array( 'cancelled', 'no_show' ), true ) ) {
			continue;
		}
		$t           = get_post_meta( $b->ID, '_cw_time', true );
		$taken[ $t ] = ( isset( $taken[ $t ] ) ? $taken[ $t ] : 0 ) + (int) get_post_meta( $b->ID, '_cw_party', true );
	}

	$slots = array();
	for ( $t = clone $open; $t <= $last; $t->modify( '+30 minutes' ) ) {
		$key     = $t->format( 'H:i' );
		$left    = ember_res( 'res_covers' ) - ( isset( $taken[ $key ] ) ? $taken[ $key ] : 0 );
		$slots[] = array(
			'time'  => $key,
			'label' => $t->format( 'g:i A' ),
			'left'  => max( 0, $left ),
			'ok'    => $t > $cutoff && $left >= $party,
		);
	}
	$any = array_filter(
		$slots,
		function ( $s ) {
			return $s['ok'];
		}
	);
	return array(
		'closed' => false,
		'slots'  => $slots,
		'reason' => $any ? '' : 'Fully booked for that party size. Try another day or call us.',
	);
}

/** The next date with any bookable time (for the form's starting value). */
function ember_first_open_date() {
	for ( $i = 0; $i < 14; $i++ ) {
		$date = wp_date( 'Y-m-d', strtotime( "+$i days" ) );
		$s    = ember_slots( $date, 2 );
		if ( ! $s['closed'] && array_filter(
			$s['slots'],
			function ( $x ) {
				return $x['ok'];
			}
		) ) {
			return $date;
		}
	}
	return cw_today();
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'ember/v1',
			'/slots',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array(
					'date'  => array(
						'required'          => true,
						'validate_callback' => function ( $v ) {
							return (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v );
						},
					),
					'party' => array(
						'default'           => 2,
						'sanitize_callback' => 'absint',
					),
				),
				'callback'            => function ( WP_REST_Request $r ) {
					return ember_slots( $r['date'], max( 1, (int) $r['party'] ) );
				},
			)
		);
	}
);

cw_register_form(
	'booking',
	array(
		'post_type' => 'ember_booking',
		'label'     => 'Reservations',
		'singular'  => 'Reservation',
		'icon'      => 'dashicons-calendar-alt',
		'statuses'  => array(
			'new'       => 'Requested',
			'confirmed' => 'Confirmed',
			'seated'    => 'Seated',
			'no_show'   => 'No-show',
			'cancelled' => 'Cancelled',
		),
		'columns'   => array( 'date', 'time', 'party', 'phone' ),
		'fields'    => array(
			'date'     => array(
				'label'    => 'Date',
				'type'     => 'date',
				'required' => true,
			),
			'time'     => array(
				'label'    => 'Time',
				'required' => true,
				'error'    => 'Please pick a time.',
			),
			'party'    => array(
				'label'    => 'Guests',
				'type'     => 'number',
				'required' => true,
			),
			'name'     => array(
				'label'    => 'Name',
				'required' => true,
				'error'    => 'Please tell us your name.',
			),
			'email'    => array(
				'label'    => 'Email',
				'type'     => 'email',
				'required' => true,
				'error'    => 'We send your confirmation here.',
			),
			'phone'    => array(
				'label'    => 'Phone',
				'required' => true,
				'error'    => 'In case we need to reach you on the day.',
			),
			'occasion' => array( 'label' => 'Occasion' ),
			'notes'    => array(
				'label' => 'Notes',
				'type'  => 'textarea',
			),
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
	)
);

cw_block(
	'reservation-form',
	array(
		'title'       => 'Reservation form',
		'description' => 'Live table booking. Only times with free seats can be chosen; requests appear under Reservations.',
		'icon'        => 'calendar',
		'render'      => function () {
			$first = ember_first_open_date();
			$slots = ember_slots( $first, 2 );
			$max   = wp_date( 'Y-m-d', strtotime( '+' . ember_res( 'res_ahead' ) . ' days' ) );
			$party     = array();
			$party_max = ember_res( 'res_party' );
			for ( $i = 1; $i <= $party_max; $i++ ) {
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
			$html .= cw_input(
				'date',
				'Date',
				array(
					'type'     => 'date',
					'required' => true,
					'value'    => $first,
					'attrs'    => 'min="' . esc_attr( cw_today() ) . '" max="' . esc_attr( $max ) . '"',
				)
			);
			$html .= cw_input(
				'party',
				'Guests',
				array(
					'type'     => 'select',
					'required' => true,
					'options'  => $party,
					'value'    => 2,
				)
			);
			$html .= '</div>';
			$html .= '<fieldset class="ember-res__times cw-f cw-f--full" data-field="time"><legend>Choose a time</legend><div class="ember-res__slots" data-slots>';
			foreach ( $slots['slots'] as $s ) {
				$html .= '<label class="ember-slot' . ( $s['ok'] ? '' : ' is-off' ) . '"><input type="radio" name="time" value="' . esc_attr( $s['time'] ) . '"' . ( $s['ok'] ? '' : ' disabled' ) . '><span>' . esc_html( $s['label'] ) . '</span></label>';
			}
			$html .= '</div><p class="ember-res__note" data-slots-note>' . esc_html( $slots['reason'] ) . '</p><span class="cw-f__error" role="alert"></span></fieldset>';
			$html .= cw_input(
				'name',
				'Name',
				array(
					'required'     => true,
					'autocomplete' => 'name',
				)
			);
			$html .= cw_input(
				'phone',
				'Phone',
				array(
					'type'         => 'tel',
					'required'     => true,
					'autocomplete' => 'tel',
				)
			);
			$html .= cw_input(
				'email',
				'Email',
				array(
					'type'         => 'email',
					'required'     => true,
					'autocomplete' => 'email',
					'width'        => 'full',
				)
			);
			$html .= cw_input(
				'occasion',
				'Occasion',
				array(
					'type'    => 'select',
					'options' => array(
						''            => 'Just dinner',
						'Birthday'    => 'Birthday',
						'Anniversary' => 'Anniversary',
						'Date night'  => 'Date night',
						'Business'    => 'Business meal',
					),
				)
			);
			$html .= cw_input( 'notes', 'Allergies or requests', array( 'placeholder' => 'Allergies, high chair, outdoor table…' ) );
			$html .= cw_form_traps();
			$html .= '<div class="cw-form__foot"><button class="cw-btn" type="submit">Request table</button><p class="cw-form__fine">Tables for more than ' . (int) ember_res( 'res_party' ) . '? Call ' . esc_html( cw_biz( 'phone' ) ) . ' or see Private dining.</p></div>';
			$html .= '<p class="cw-form__status" aria-live="polite"></p></form>';
			return '<div class="ember-res-wrap">' . $html . '</div>';
		},
	)
);
