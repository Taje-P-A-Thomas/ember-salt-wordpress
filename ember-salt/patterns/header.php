<?php
/**
 * Title: Header
 * Slug: ember-salt/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 */
?>
<!-- wp:group {"align":"full","className":"site-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-header"><!-- wp:group {"align":"wide","className":"site-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide site-header__inner"><!-- wp:site-title {"level":0,"className":"brand"} /-->

<!-- wp:navigation {"overlayMenu":"mobile","className":"site-nav","layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:buttons {"className":"site-header__cta"} -->
<div class="wp-block-buttons site-header__cta"><!-- wp:button {"className":"is-small"} -->
<div class="wp-block-button is-small"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>">Reserve</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
