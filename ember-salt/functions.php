<?php
/**
 * Ember & Salt: concept restaurant theme by Tajé Thomas.
 * Shared engine in inc/core (forms, settings, blocks, setup); the restaurant itself in inc/restaurant.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define( 'CW_VER', '1.1.0' );
define( 'CW_PFX', 'ember' );
define( 'CW_NAME', 'Ember & Salt' );
define( 'CW_DIR', get_template_directory() );
define( 'CW_URI', get_template_directory_uri() );
define( 'CW_CHECK_PAGE', 'visit' );
define( 'CW_THEME_COLOR', '#141110' );

require CW_DIR . '/inc/core.php';
require CW_DIR . '/inc/restaurant.php';
require CW_DIR . '/inc/content.php';
