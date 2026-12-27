<?php
/**
 * Everything the theme builds on first activation: the restaurant's details, menu, images,
 * pages and header menu. Edit any of it afterwards in the dashboard.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cw_site_data() {
	$hours = array(
		'mon' => array(
			'open'   => '17:00',
			'close'  => '22:30',
			'closed' => true,
		),
		'tue' => array(
			'open'   => '17:00',
			'close'  => '22:30',
			'closed' => false,
		),
		'wed' => array(
			'open'   => '17:00',
			'close'  => '22:30',
			'closed' => false,
		),
		'thu' => array(
			'open'   => '17:00',
			'close'  => '22:30',
			'closed' => false,
		),
		'fri' => array(
			'open'   => '17:00',
			'close'  => '23:30',
			'closed' => false,
		),
		'sat' => array(
			'open'   => '17:00',
			'close'  => '23:30',
			'closed' => false,
		),
		'sun' => array(
			'open'   => '12:00',
			'close'  => '21:00',
			'closed' => false,
		),
	);

	$dish = function ( $title, $course, $price, $desc, $extra = array() ) {
		$meta = array( 'price' => $price );
		foreach ( array( 'diet', 'signature', 'price_alt' ) as $k ) {
			if ( isset( $extra[ $k ] ) ) {
				$meta[ $k ] = $extra[ $k ];
			}
		}
		return array(
			'type'    => 'ember_dish',
			'title'   => $title,
			'slug'    => sanitize_title( $title ),
			'excerpt' => $desc,
			'meta'    => $meta,
			'terms'   => array( 'ember_course' => $course ),
			'image'   => isset( $extra['image'] ) ? $extra['image'] : '',
		);
	};

	return array(
		'name'     => 'Ember & Salt',
		'tagline'  => 'Wood-fired Caribbean kitchen',
		'timezone' => 'America/Jamaica',
		'biz'      => array(
			'name'            => 'Ember & Salt',
			'phone'           => '(876) 555-0142',
			'whatsapp'        => '18765550142',
			'email'           => 'hello@emberandsalt.example',
			'address'         => '12 Lignum Vitae Lane',
			'city'            => 'Kingston',
			'country'         => 'Jamaica',
			'currency_symbol' => 'J$',
			'currency_code'   => 'JMD',
			'instagram'       => 'https://instagram.com/',
			'facebook'        => 'https://facebook.com/',
			'hours'           => $hours,
			'hours_note'      => 'Kitchen closes an hour before we do.',
		),
		'images'   => array(
			'hero-plate'     => 'Jerk chicken plated with charred lime and pickled scotch bonnet',
			'dish-jerk'      => 'Half jerk chicken over pimento wood',
			'dish-snapper'   => 'Whole escovitch snapper with pickled vegetables',
			'dish-oxtail'    => 'Braised oxtail with butter beans',
			'dish-callaloo'  => 'Callaloo and coconut soup',
			'dish-plantain'  => 'Caramelised sweet plantain',
			'dish-pepperpot' => 'Pepperpot soup in a clay bowl',
			'dish-salad'     => 'Market greens salad with mango',
			'drink-sorrel'   => 'Sorrel spritz with ginger and lime',
			'hearth'         => 'The open hearth with pimento wood burning',
			'market'         => 'Fresh produce from the morning market',
			'table'          => 'A long table set for a private dinner',
			'map'            => 'Map showing where Ember & Salt is',
		),
		'terms'    => array(
			'ember_course' => array(
				'starters' => 'Starters',
				'fire'     => 'From the fire',
				'mains'    => 'Mains',
				'sides'    => 'Sides',
				'desserts' => 'Desserts',
				'drinks'   => 'Drinks',
			),
		),
		'items'    => array(
			$dish(
				'Pepperpot soup',
				'starters',
				1600,
				'Slow-simmered callaloo, okra, salted beef and thyme, with a spinner dumpling.',
				array(
					'image' => 'dish-pepperpot',
					'diet'  => 'gf',
				)
			),
			$dish( 'Saltfish fritters', 'starters', 1400, 'Crisp stamp-and-go, pickled scotch bonnet mayo, lime.', array( 'diet' => 'spicy' ) ),
			$dish(
				'Callaloo & coconut',
				'starters',
				1500,
				'Silky callaloo soup, toasted coconut, chilli oil.',
				array(
					'image' => 'dish-callaloo',
					'diet'  => 'vg,gf',
				)
			),
			$dish( 'Ackee on hard dough toast', 'starters', 1700, 'Ackee, sweet peppers and smoked scallion on grilled hard dough bread.', array( 'diet' => 'v' ) ),
			$dish(
				'Half jerk chicken',
				'fire',
				3400,
				'Marinated for a day, smoked over pimento wood. Festival and our house pepper sauce.',
				array(
					'image'     => 'dish-jerk',
					'diet'      => 'gf,spicy',
					'signature' => '1',
					'price_alt' => 'Whole bird to share J$6,200',
				)
			),
			$dish(
				'Whole escovitch snapper',
				'fire',
				4800,
				'Fire-grilled, then dressed with pickled carrot, onion and scotch bonnet vinegar.',
				array(
					'image'     => 'dish-snapper',
					'diet'      => 'gf,spicy',
					'signature' => '1',
				)
			),
			$dish( 'Pimento-smoked pork belly', 'fire', 3900, 'Crackling, burnt pineapple glaze, pickled green papaya.', array( 'diet' => 'gf' ) ),
			$dish( 'Grilled spiny lobster', 'fire', 6900, 'Half lobster, garlic and thyme butter, charred lime. When the boats bring it in.' ),
			$dish(
				'Braised oxtail',
				'mains',
				4200,
				'Twelve-hour oxtail, butter beans, allspice gravy, rice and peas.',
				array(
					'image'     => 'dish-oxtail',
					'diet'      => 'gf',
					'signature' => '1',
				)
			),
			$dish( 'Curry goat', 'mains', 3800, 'Bone-in goat in a toasted Jamaican curry, roti on the side.', array( 'diet' => 'spicy' ) ),
			$dish( 'Ital run-down', 'mains', 3000, 'Pumpkin, cho-cho and breadfruit simmered down in spiced coconut milk.', array( 'diet' => 'vg,gf' ) ),
			$dish(
				'Sweet plantain',
				'sides',
				900,
				'Ripe plantain, caramelised in the pan, sea salt.',
				array(
					'image' => 'dish-plantain',
					'diet'  => 'vg,gf',
				)
			),
			$dish( 'Festival', 'sides', 700, 'Three sweet fried dumplings.', array( 'diet' => 'v' ) ),
			$dish( 'Rice & peas', 'sides', 800, 'Kidney beans, coconut, thyme and pimento.', array( 'diet' => 'vg,gf' ) ),
			$dish(
				'Market greens',
				'sides',
				1300,
				'Leaves from the morning market, mango, cashew and a lime dressing.',
				array(
					'image' => 'dish-salad',
					'diet'  => 'vg,gf,nuts',
				)
			),
			$dish( 'Rum & raisin bread pudding', 'desserts', 1500, 'Warm, with overproof rum butterscotch and vanilla ice cream.', array( 'diet' => 'v' ) ),
			$dish( 'Coconut grater cake ice cream', 'desserts', 1200, 'Pink-swirled grater cake churned into ice cream.', array( 'diet' => 'v,gf' ) ),
			$dish( 'Coffee pot de crème', 'desserts', 1400, 'Dark chocolate and Blue Mountain coffee custard, ginger shortbread.', array( 'diet' => 'v' ) ),
			$dish(
				'Sorrel spritz',
				'drinks',
				1300,
				'House sorrel, fresh ginger, lime and soda. Add white rum for J$500.',
				array(
					'image'     => 'drink-sorrel',
					'diet'      => 'vg,gf',
					'signature' => '1',
				)
			),
			$dish( 'Fiery ginger beer', 'drinks', 800, 'Brewed in-house, properly hot.', array( 'diet' => 'vg,gf' ) ),
			$dish( 'Island rum flight', 'drinks', 2900, 'Three aged Jamaican rums, from light to heavy pot still.', array( 'diet' => 'vg,gf' ) ),
		),
		'pages'    => array(
			'home'           => array(
				'title'    => 'Home',
				'pattern'  => 'page-home',
				'template' => 'page-full',
				'excerpt'  => 'Wood-fired Caribbean cooking in Kingston. Book a table at Ember & Salt.',
			),
			'menu'           => array(
				'title'    => 'Menu',
				'pattern'  => 'page-menu',
				'template' => 'page-full',
				'excerpt'  => 'The Ember & Salt menu: jerk from the fire, slow-braised mains, sides, desserts and drinks.',
			),
			'reservations'   => array(
				'title'    => 'Reservations',
				'pattern'  => 'page-reservations',
				'template' => 'page-full',
				'excerpt'  => 'See live availability and book a table at Ember & Salt.',
			),
			'private-dining' => array(
				'title'    => 'Private dining',
				'pattern'  => 'page-private-dining',
				'template' => 'page-full',
				'excerpt'  => 'Feast tables, chef\'s tastings and whole-restaurant evenings for 6 to 80 guests.',
			),
			'visit'          => array(
				'title'    => 'Visit',
				'pattern'  => 'page-visit',
				'template' => 'page-full',
				'excerpt'  => 'Opening hours, directions and how to reach Ember & Salt.',
			),
		),
		'front'    => 'home',
		'menu'     => array(
			array( 'Menu', 'menu' ),
			array( 'Reservations', 'reservations' ),
			array( 'Private dining', 'private-dining' ),
			array( 'Visit', 'visit' ),
		),
	);
}
