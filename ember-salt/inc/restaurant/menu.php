<?php
/**
 * The menu: dishes with sections, dietary tags, a second price and a sold-out switch.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Menu ---------- */

add_action(
	'init',
	function () {
		register_post_type(
			'ember_dish',
			array(
				'labels'        => array(
					'name'          => 'Menu',
					'singular_name' => 'Dish',
					'add_new_item'  => 'Add a dish',
					'edit_item'     => 'Edit dish',
					'all_items'     => 'All dishes',
					'menu_name'     => 'Menu',
				),
				'public'        => false,
				'show_ui'       => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-carrot',
				'menu_position' => 5,
				'supports'      => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
			)
		);
		register_taxonomy(
			'ember_course',
			'ember_dish',
			array(
				'labels'            => array(
					'name'          => 'Menu sections',
					'singular_name' => 'Menu section',
					'add_new_item'  => 'Add a menu section',
				),
				'hierarchical'      => true,
				'public'            => false,
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
			)
		);
	}
);

function ember_diet_labels() {
	return array(
		'v'     => 'Vegetarian',
		'vg'    => 'Vegan',
		'gf'    => 'Gluten free',
		'spicy' => 'Spicy',
		'nuts'  => 'Contains nuts',
	);
}

cw_field_box(
	'ember_dish',
	'Dish details',
	array(
		'price'     => array(
			'label' => 'Price',
			'type'  => 'number',
			'step'  => '0.01',
			'help'  => 'Without the currency sign.',
		),
		'price_alt' => array(
			'label'       => 'Second price (optional)',
			'type'        => 'text',
			'placeholder' => 'e.g. Half portion $14',
		),
		'diet'      => array(
			'label'   => 'Dietary tags',
			'type'    => 'checkboxes',
			'options' => ember_diet_labels(),
		),
		'signature' => array(
			'label' => 'Signature dish (shows on the home page)',
			'type'  => 'toggle',
		),
		'sold_out'  => array(
			'label' => 'Sold out today',
			'type'  => 'toggle',
		),
	)
);

add_filter(
	'manage_ember_dish_posts_columns',
	function ( $c ) {
		$c['ember_price'] = 'Price';
		return $c;
	}
);
add_action(
	'manage_ember_dish_posts_custom_column',
	function ( $col, $id ) {
		if ( 'ember_price' === $col ) {
			echo esc_html( cw_money( cw_meta( $id, 'price', 0 ) ) ) . ( cw_meta( $id, 'signature' ) ? ' ★' : '' ) . ( cw_meta( $id, 'sold_out' ) ? ' · sold out' : '' );
		}
	},
	10,
	2
);

/** Menu sections in the order they were added. */
function ember_sections() {
	$t = get_terms(
		array(
			'taxonomy'   => 'ember_course',
			'hide_empty' => true,
			'orderby'    => 'term_id',
		)
	);
	return is_wp_error( $t ) ? array() : $t;
}

function ember_dishes( $args = array() ) {
	return get_posts(
		array_merge(
			array(
				'post_type'   => 'ember_dish',
				'numberposts' => -1,
				'orderby'     => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
			),
			$args
		)
	);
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
cw_block(
	'menu',
	array(
		'title'         => 'Restaurant menu',
		'description'   => 'Your menu from Menu in the dashboard, grouped by section with tabs.',
		'icon'          => 'grid',
		'align'         => array( 'wide', 'full' ),
		'default_align' => 'wide',
		'controls'      => array(
			'tabs'   => array(
				'type'    => 'toggle',
				'label'   => 'Show section tabs',
				'default' => true,
			),
			'legend' => array(
				'type'    => 'toggle',
				'label'   => 'Show dietary key',
				'default' => true,
			),
		),
		'render'        => function ( $a ) {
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
				$dishes = ember_dishes(
					array(
						'tax_query' => array(
							array(
								'taxonomy' => 'ember_course',
								'terms'    => $s->term_id,
							),
						),
					)
				);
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
				$html .= '<p class="ember-menu__legend">' . implode(
					'',
					array_map(
						function ( $k, $l ) {
							return '<span><abbr class="diet diet--' . esc_attr( $k ) . '">' . esc_html( strtoupper( 'spicy' === $k ? '🌶' : ( 'nuts' === $k ? 'N' : $k ) ) ) . '</abbr> ' . esc_html( $l ) . '</span>';
						},
						array_keys( ember_diet_labels() ),
						ember_diet_labels()
					)
				) . '<span>✦ Signature dish</span></p>';
			}
			return $html . '</div>';
		},
	)
);

/* Signature dishes as photo cards. */
cw_block(
	'signature-dishes',
	array(
		'title'         => 'Signature dishes',
		'description'   => 'Dishes marked "Signature" under Menu, as photo cards.',
		'icon'          => 'star',
		'align'         => array( 'wide', 'full' ),
		'default_align' => 'wide',
		'controls'      => array(
			'count' => array(
				'type'    => 'range',
				'label'   => 'How many',
				'default' => 4,
				'min'     => 1,
				'max'     => 8,
			),
		),
		'render'        => function ( $a ) {
			$dishes = ember_dishes(
				array(
					'numberposts' => max( 1, (int) $a['count'] ),
					'meta_key'    => '_cw_signature',
					'meta_value'  => '1',
				)
			);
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
	)
);
