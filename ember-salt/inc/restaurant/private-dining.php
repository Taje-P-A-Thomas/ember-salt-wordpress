<?php
/**
 * Private dining enquiries and restaurant details for search engines.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Private dining ---------- */

cw_register_form(
	'event',
	array(
		'post_type' => 'ember_event',
		'label'     => 'Private dining',
		'singular'  => 'Private dining enquiry',
		'icon'      => 'dashicons-groups',
		'statuses'  => array(
			'new'      => 'New',
			'quoted'   => 'Quote sent',
			'booked'   => 'Booked',
			'declined' => 'Declined',
		),
		'columns'   => array( 'date', 'guests', 'package' ),
		'fields'    => array(
			'name'    => array(
				'label'    => 'Name',
				'required' => true,
			),
			'email'   => array(
				'label'    => 'Email',
				'type'     => 'email',
				'required' => true,
			),
			'phone'   => array( 'label' => 'Phone' ),
			'date'    => array(
				'label'    => 'Preferred date',
				'type'     => 'date',
				'required' => true,
			),
			'guests'  => array(
				'label'    => 'Guests',
				'type'     => 'number',
				'required' => true,
			),
			'package' => array(
				'label'   => 'Package',
				'type'    => 'select',
				'options' => array(
					'Fire Feast table' => 1,
					'Chef\'s tasting'  => 1,
					'Whole restaurant' => 1,
					'Not sure yet'     => 1,
				),
			),
			'message' => array(
				'label' => 'Tell us about it',
				'type'  => 'textarea',
			),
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
	)
);

cw_block(
	'event-form',
	array(
		'title'  => 'Private dining enquiry form',
		'icon'   => 'users',
		'render' => function () {
			$html  = '<form class="cw-form" data-cw-form="event" novalidate>';
			$html .= cw_input(
				'name',
				'Name',
				array(
					'required'     => true,
					'autocomplete' => 'name',
				)
			);
			$html .= cw_input(
				'email',
				'Email',
				array(
					'type'         => 'email',
					'required'     => true,
					'autocomplete' => 'email',
				)
			);
			$html .= cw_input(
				'phone',
				'Phone',
				array(
					'type'         => 'tel',
					'autocomplete' => 'tel',
				)
			);
			$html .= cw_input(
				'date',
				'Preferred date',
				array(
					'type'     => 'date',
					'required' => true,
					'attrs'    => 'min="' . esc_attr( cw_today() ) . '"',
				)
			);
			$html .= cw_input(
				'guests',
				'Guests',
				array(
					'type'     => 'number',
					'required' => true,
					'value'    => 12,
					'attrs'    => 'min="6" max="80"',
				)
			);
			$html .= cw_input(
				'package',
				'Package',
				array(
					'type'    => 'select',
					'options' => array(
						'Fire Feast table' => 'Fire Feast table (12–24)',
						'Chef\'s tasting'  => 'Chef\'s tasting (6–14)',
						'Whole restaurant' => 'Whole restaurant (up to 80)',
						'Not sure yet'     => 'Not sure yet',
					),
				)
			);
			$html .= cw_input(
				'message',
				'Tell us about it',
				array(
					'type'        => 'textarea',
					'width'       => 'full',
					'placeholder' => 'The occasion, timings, dietary needs, budget…',
				)
			);
			$html .= cw_form_traps() . '<div class="cw-form__foot"><button class="cw-btn" type="submit">Send enquiry</button></div><p class="cw-form__status" aria-live="polite"></p></form>';
			return '<div class="cw-form-wrap">' . $html . '</div>';
		},
	)
);

/* ---------- Search engines ---------- */

add_filter(
	'cw_og_image',
	function () {
		return cw_img( 'hero-plate', 'large' );
	}
);

add_filter(
	'cw_schema',
	function ( $graph ) {
		$r                        = cw_schema_business( 'Restaurant' );
		$r['servesCuisine']       = array( 'Caribbean', 'Jamaican', 'Wood-fired' );
		$r['priceRange']          = '$$$';
		$r['acceptsReservations'] = home_url( '/reservations/' );
		$r['hasMenu']             = home_url( '/menu/' );
		$graph[]                  = $r;
		if ( is_page( 'menu' ) ) {
			$sections = array();
			foreach ( ember_sections() as $s ) {
				$items = array();
				foreach ( ember_dishes(
					array(
						'tax_query' => array(
							array(
								'taxonomy' => 'ember_course',
								'terms'    => $s->term_id,
							),
						),
					)
				) as $d ) {
					$items[] = array(
						'@type'       => 'MenuItem',
						'name'        => $d->post_title,
						'description' => $d->post_excerpt,
						'offers'      => array(
							'@type'         => 'Offer',
							'price'         => (string) cw_meta( $d->ID, 'price', 0 ),
							'priceCurrency' => cw_biz( 'currency_code' ),
						),
					);
				}
				$sections[] = array(
					'@type'       => 'MenuSection',
					'name'        => $s->name,
					'hasMenuItem' => $items,
				);
			}
			$graph[] = array(
				'@type'          => 'Menu',
				'@id'            => home_url( '/menu/#menu' ),
				'name'           => cw_biz( 'name' ) . ' menu',
				'hasMenuSection' => $sections,
			);
		}
		return $graph;
	}
);
