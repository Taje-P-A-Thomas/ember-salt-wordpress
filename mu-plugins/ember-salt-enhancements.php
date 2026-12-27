<?php
/**
 * Plugin Name: Ember & Salt enhancements
 * Description: Menu button beside Reserve on phones, readable button text, headings in order, and no footer social icons that lead nowhere. Built by Taje Thomas.
 * Version: 1.1.0
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Footer social icons: the demo links point at the bare Instagram and Facebook home pages, so hide them until real profiles are set.
add_filter(
	'option_ember_biz',
	function ( $biz ) {
		if ( ! is_array( $biz ) ) {
			return $biz;
		}
		foreach ( array( 'instagram', 'facebook', 'tiktok' ) as $net ) {
			if ( ! empty( $biz[ $net ] ) && preg_match( '#^https?://(www\.)?(instagram|facebook|tiktok)\.com/?$#i', $biz[ $net ] ) ) {
				$biz[ $net ] = '';
			}
		}
		return $biz;
	}
);

// Home page facts (01 to 03) sit straight under the main heading, so make them second-level headings, styled as before.
add_filter(
	'render_block_core/columns',
	function ( $html, $block ) {
		if ( empty( $block['attrs']['className'] ) || strpos( $block['attrs']['className'], 'facts' ) === false ) {
			return $html;
		}
		return str_replace( array( '<h3 class="wp-block-heading">', '</h3>' ), array( '<h2 class="wp-block-heading fact__title">', '</h2>' ), $html );
	},
	10,
	2
);

// Phones: keep the menu button at the right edge, beside Reserve. Buttons: a deeper ember so the white text is easy to read.
add_action(
	'wp_head',
	function () {
		echo '<style id="ember-salt-enhancements">@media (max-width:781px){.site-header__inner .site-header__cta{margin-left:auto}.site-header__inner .site-nav{order:3}}'
		. '.wp-block-button__link,.wp-element-button{background-color:#c94a20}.wp-block-button__link:hover,.wp-element-button:hover{background-color:#b8431d}'
		. '.fact .fact__title{font-size:1.45rem;margin:0 0 .5rem}</style>';
	},
	30
);
