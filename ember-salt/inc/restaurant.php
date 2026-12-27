<?php
/**
 * The restaurant: menu dishes, table reservations with live availability, private dining
 * enquiries and restaurant details for search engines.
 *
 * The code lives in inc/restaurant/, one file per part, loaded below in this order.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require CW_DIR . '/inc/restaurant/menu.php';
require CW_DIR . '/inc/restaurant/reservations.php';
require CW_DIR . '/inc/restaurant/private-dining.php';
