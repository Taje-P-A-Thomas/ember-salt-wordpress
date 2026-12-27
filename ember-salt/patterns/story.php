<?php
/**
 * Title: Kitchen story
 * Slug: ember-salt/story
 * Categories: ember-sections
 */
?>
<!-- wp:group {"align":"full","className":"section section--alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--alt"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"story"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide story"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<?php
echo cw_image_block(
	'hearth',
	'The open hearth with pimento wood burning',
	array(
		'class' => 'rounded reveal',
		'size'  => 'large',
		'align' => '',
	)
);
?>
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","className":"story__copy"} -->
<div class="wp-block-column is-vertically-aligned-center story__copy"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Our kitchen</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">The fire is the kitchen</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>There is no gas line at Ember &amp; Salt. Chef cooks every dish on the open hearth, over coals of pimento wood, the same allspice tree that gives jerk its perfume.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Slow things go on the edge of the fire overnight: oxtail, goat, the stock for pepperpot. Fast things go over the hottest coals: snapper, lobster, plantain.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>">Book a table by the hearth</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
