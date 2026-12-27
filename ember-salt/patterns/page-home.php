<?php
/**
 * Title: Home page
 * Slug: ember-salt/page-home
 * Categories: ember-pages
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

<!-- wp:group {"align":"full","className":"section section--tight","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--tight"><!-- wp:columns {"align":"wide","className":"facts"} -->
<div class="wp-block-columns alignwide facts"><!-- wp:column {"className":"fact reveal"} -->
<div class="wp-block-column fact reveal"><!-- wp:paragraph {"className":"fact__n"} -->
<p class="fact__n">01</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Pimento-wood fire</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Our hearth burns allspice wood from St. Elizabeth, the old way to smoke jerk.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"fact reveal reveal-d1"} -->
<div class="wp-block-column fact reveal reveal-d1"><!-- wp:paragraph {"className":"fact__n"} -->
<p class="fact__n">02</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Market every morning</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The menu bends to what the farmers and fishers bring in that day.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"fact reveal reveal-d2"} -->
<div class="wp-block-column fact reveal reveal-d2"><!-- wp:paragraph {"className":"fact__n"} -->
<p class="fact__n">03</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Sixty-eight seats</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A room for long dinners, plus a garden terrace under the guinep tree.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:group {"className":"section-head","layout":{"type":"constrained"}} -->
<div class="wp-block-group section-head"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Signature plates</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">What people come back for</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"section-lede"} -->
<p class="section-lede">Four dishes that never leave the menu. The rest changes with the market.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:ember/signature-dishes {"count":4,"align":"wide"} /-->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/menu/' ) ); ?>">See the full menu</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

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

<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:group {"className":"section-head","layout":{"type":"constrained"}} -->
<div class="wp-block-group section-head"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Every week</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">The rhythm of the house</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"cards"} -->
<div class="wp-block-columns alignwide cards"><!-- wp:column {"className":"card reveal"} -->
<div class="wp-block-column card reveal"><!-- wp:paragraph {"className":"card__kicker"} -->
<p class="card__kicker">Thursday</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Rum &amp; vinyl</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A rum flight, a record collection and the bar open late.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"card reveal reveal-d1"} -->
<div class="wp-block-column card reveal reveal-d1"><!-- wp:paragraph {"className":"card__kicker"} -->
<p class="card__kicker">Friday</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Off the boats</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Whatever the fishers land, grilled whole and sold until it runs out.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"card reveal reveal-d2"} -->
<div class="wp-block-column card reveal reveal-d2"><!-- wp:paragraph {"className":"card__kicker"} -->
<p class="card__kicker">Sunday</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Family table</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Lunch from noon, served in big bowls to share. Children eat free.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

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

<!-- wp:group {"align":"full","className":"section section--tight","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--tight"><!-- wp:group {"align":"wide","className":"cta-band","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide cta-band"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Tables go fast on Fridays and Saturdays</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"cta-band__title"} -->
<h2 class="wp-block-heading cta-band__title">Come hungry. We'll keep the fire going.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"section-lede"} -->
<p class="section-lede">Book ahead online in under a minute, or try the bar for walk-ins.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>">Reserve a table</a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/visit/' ) ); ?>">Hours &amp; directions</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:ember/business-info {"show":"open-now"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
