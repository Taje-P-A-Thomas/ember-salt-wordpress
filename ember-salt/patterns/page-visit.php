<?php
/**
 * Title: Visit page
 * Slug: ember-salt/page-visit
 * Categories: ember-pages
 */
?>
<!-- wp:group {"align":"full","className":"page-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull page-hero"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Visit</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"page-hero__title"} -->
<h1 class="wp-block-heading page-hero__title">Find your way to the fire</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lede"} -->
<p class="page-hero__lede">We're on Lignum Vitae Lane, two minutes from the park. Street parking after 5 PM, and a taxi rank at the corner.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section section--flush","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--flush"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%">
<?php
echo cw_image_block(
	'map',
	'Map showing where Ember & Salt is',
	array(
		'class' => 'rounded',
		'size'  => 'full',
		'align' => '',
	)
);
?>
</div>
<!-- /wp:column -->

<!-- wp:column {"className":"panel"} -->
<div class="wp-block-column panel"><!-- wp:heading {"level":3,"className":"footer-h"} -->
<h3 class="wp-block-heading footer-h">Address</h3>
<!-- /wp:heading -->

<!-- wp:ember/business-info {"show":"contact"} /-->

<!-- wp:ember/business-info {"show":"whatsapp"} /-->

<!-- wp:heading {"level":3,"className":"footer-h"} -->
<h3 class="wp-block-heading footer-h">Opening hours</h3>
<!-- /wp:heading -->

<!-- wp:ember/business-info {"show":"hours"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"36%"} -->
<div class="wp-block-column" style="flex-basis:36%"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Say hello</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Questions, press or gift cards</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Send us a note and someone from the team will reply the same day. For tables, the reservations page is quickest.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"panel"} -->
<div class="wp-block-column panel"><!-- wp:ember/contact-form {"topics":"General question, Gift cards, Press, Jobs","button":"Send message"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
