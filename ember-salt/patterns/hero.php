<?php
/**
 * Title: Home hero
 * Slug: ember-salt/hero
 * Categories: ember-sections
 */
?>
<!-- wp:group {"align":"full","className":"ember-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull ember-hero"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"ember-hero__cols"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide ember-hero__cols"><!-- wp:column {"verticalAlignment":"center","className":"ember-hero__copy"} -->
<div class="wp-block-column is-vertically-aligned-center ember-hero__copy"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Wood-fired Caribbean kitchen · Kingston</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"ember-hero__title"} -->
<h1 class="wp-block-heading ember-hero__title">Island flavours, <em>cooked over open flame.</em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ember-hero__lede"} -->
<p class="ember-hero__lede">Jerk that rests a whole day in its marinade. Snapper straight off the boats. Every plate meets the pimento-wood fire before it reaches your table.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>">Reserve a table</a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/menu/' ) ); ?>">See the menu</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:ember/business-info {"show":"open-now"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","className":"ember-hero__media"} -->
<div class="wp-block-column is-vertically-aligned-center ember-hero__media">
<?php
echo cw_image_block(
	'hero-plate',
	'Jerk chicken plated with charred lime and pickled scotch bonnet',
	array(
		'class' => 'ember-hero__img',
		'size'  => 'large',
		'align' => '',
	)
);
?>
</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
