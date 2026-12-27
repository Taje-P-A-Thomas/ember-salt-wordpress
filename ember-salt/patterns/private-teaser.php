<?php
/**
 * Title: Private dining teaser
 * Slug: ember-salt/private-teaser
 * Categories: ember-sections
 */
?>
<!-- wp:group {"align":"full","className":"section section--alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--alt"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"private"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide private"><!-- wp:column {"verticalAlignment":"center","className":"private__copy"} -->
<div class="wp-block-column is-vertically-aligned-center private__copy"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Private dining</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Long tables, for the big nights</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Birthdays, launches, rehearsal dinners. From a chef's tasting for six to the whole restaurant for eighty, we'll plan the menu with you.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/private-dining/' ) ); ?>">Plan an event</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<?php
echo cw_image_block(
	'table',
	'A long table set for a private dinner',
	array(
		'class' => 'rounded reveal',
		'size'  => 'large',
		'align' => '',
	)
);
?>
</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
