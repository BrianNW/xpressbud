<?php
if (!defined('ABSPATH')) exit;

/** Built-in homepage copy. Every key is editable via ACF on the front page. */
function xb_home_defaults() {
	return [
		'topbar_text'        => 'Free 1/8th with first orders · FREE XpressPost shipping over $175',

		'hero_badge'         => 'Serving all of Canada for over 5 years',
		'hero_line1'         => 'Buy weed online at',
		'hero_line2'         => 'the lowest prices.',
		'hero_subtitle'      => 'Your trusted destination to buy weed online with fast, discreet delivery across Canada. AA to AAAA craft flower, edibles, concentrates and more — <strong>free 1/8th with your first order</strong>.',
		'hero_cta_primary'   => 'Shop the menu',
		'hero_cta_ghost'     => '$79 ounces',
		'stat_1_value'       => '5+',
		'stat_1_label'       => 'years serving Canada',
		'stat_2_value'       => '$79',
		'stat_2_label'       => 'budget ounces',
		'stat_3_value'       => '$175+',
		'stat_3_label'       => 'free express shipping',

		'cats_eyebrow'       => 'The menu',
		'cats_heading'       => 'Every shelf,',
		'cats_highlight'     => 'one poster wall.',
		'cats_text'          => 'Eleven categories deep — budget ounces to psilocybin. Pick a shelf and start browsing.',

		'best_eyebrow'       => 'Best sellers',
		'best_heading'       => 'Most wanted,',
		'best_highlight'     => 'most reordered.',
		'best_intro'         => 'The flower, edibles and concentrates Canada keeps coming back for. Stocked fresh, priced low and shipped discreetly to every province.',

		'quality_big'        => 'Quality cannabis products. Quick delivery. Low prices.',
		'quality_text'       => 'When it comes to cannabis, taste matters. From gourmet-level gummies to AAAA craft flower, our lineup has something for every taste bud — backed by hundreds of reviews and happy customers across Canada.',

		'exp_eyebrow'        => 'Coast to coast',
		'exp_heading'        => 'Experience the best in',
		'exp_highlight'      => 'cannabis delivery.',
		'exp_text'           => 'Concerned about buying cannabis online? We bring a level of professional commerce, responsibility and innovation into a sector that before very recently didn\'t even exist. Nobody does this better than us in this industry.',
		'feature_1_title'    => 'Money-back guarantee',
		'feature_1_text'     => 'It\'s hard to put a money-back guarantee on consumables — but in our vision it exists. Free returns, no drama.',
		'feature_2_title'    => 'Discreet XpressPost',
		'feature_2_text'     => 'Every order ships vacuum-sealed and discreetly via XpressPost, as fast as possible.',
		'feature_3_title'    => 'Delivery guaranteed',
		'feature_3_text'     => 'If your mail order is lost in transit, we send a replacement package free of charge.',
		'feature_4_title'    => 'Trusted for 5+ years',
		'feature_4_text'     => 'Customer service that doesn\'t disappear the moment you hit checkout.',

		'reviews_eyebrow'    => 'Customer reviews',
		'reviews_heading'    => 'Canada\'s favourite',
		'reviews_highlight'  => 'mail-order bud.',

		'how_eyebrow'        => 'How to order',
		'how_heading'        => 'Your order in',
		'how_highlight'      => 'three steps.',
		'step_1_title'       => 'Fill your cart',
		'step_1_text'        => 'Start shopping for your favourite products and add them to your cart.',
		'step_2_title'       => 'Check out',
		'step_2_text'        => 'Proceed to checkout. Optionally create an account and join our affiliate program to collect rewards.',
		'step_3_title'       => 'Sit tight',
		'step_3_text'        => 'Your order ships discreetly via XpressPost. That simple!',

		'new_eyebrow'        => 'New arrivals',
		'new_heading'        => 'Fresh drops,',
		'new_highlight'      => 'fresh highs.',
		'new_intro'          => 'New strains and treats land every week — including Fresh Drop Friday deals while they last.',

		'disp_eyebrow'       => 'Online dispensary',
		'disp_heading'       => 'The #1 online dispensary',
		'disp_highlight'     => 'from Vancouver to Toronto.',
		'disp_text'          => 'We offer a wide range of high-end products — from cost-effective budget buds to premium craft flower — shipping to virtually all provinces. Discover why we\'re consistently rated one of Canada\'s top cannabis delivery services.',
		'choose_heading'     => 'Why choose us when buying weed online?',
		'choose_1'           => 'An extensive range of cannabis strains, edibles and accessories.',
		'choose_2'           => 'Competitive pricing without compromising on quality.',
		'choose_3'           => 'Your privacy is our priority.',
		'choose_4'           => 'We serve every province and city across the nation.',

		'faq_heading'        => 'Buying weed online, answered.',
		'faq_1_q'            => 'Is it legal to buy weed online in Canada?',
		'faq_1_a'            => 'Yes — adults of legal age can order cannabis online. We verify age and ship discreetly to every province and territory.',
		'faq_2_q'            => 'How does shipping work?',
		'faq_2_a'            => 'Orders are vacuum-sealed in plain, smell-proof packaging and sent via Canada Post XpressPost. Shipping is free on orders over $175.',
		'faq_3_q'            => 'What\'s the free 1/8th deal?',
		'faq_3_a'            => 'Every first order gets a free eighth (3.5g) of flower on us. It\'s added to your package automatically — no code needed.',
		'faq_4_q'            => 'What if my package gets lost?',
		'faq_4_a'            => 'We guarantee delivery. If your mail order is lost in transit, we send a replacement package free of charge.',
		'faq_5_q'            => 'How do I pay for my order?',
		'faq_5_a'            => 'Checkout takes under a minute. Create an account to track orders and join the affiliate program to collect rewards.',

		'cta_eyebrow'        => 'Ready when you are',
		'cta_heading'        => 'Ready to make',
		'cta_highlight'      => 'your order?',

		'seo_title'          => 'Buy Weed Online At The Lowest Prices In Canada | Xpressbud',
		'seo_description'    => 'Buy weed online at Canada\'s premier mail-order dispensary. $79 ounces, a free 1/8th with first orders & free XpressPost shipping over $175. AA-AAAA flower, edibles, concentrates & vapes.',
	];
}

/**
 * Default product cards. 'section' splits them between the Best Sellers and
 * New Arrivals shelves. Images are bundled theme assets; the Products manager
 * (or an ACF repeater) overrides these entirely.
 */
function xb_product($name, $cat, $price, $image, $section, $badge = '', $link = '') {
	return compact('name', 'cat', 'price', 'image', 'section', 'badge', 'link');
}

function xb_default_products() {
	$p = 'products/';
	return [
		xb_product('Mango Kush', 'Indica', '$9.00 – $140.00', $p . 'mango-kush.jpg', 'best-sellers', 'Top seller'),
		xb_product('Blue God', 'Indica', '$7.00 – $119.00', $p . 'blue-god.jpg', 'best-sellers'),
		xb_product('Girl Scout Cookies', 'Sativa', '$8.00 – $145.00', $p . 'girl-scout-cookies.jpg', 'best-sellers'),
		xb_product('Bliss Tropical Mix Gummies 250mg', 'Edibles', '$22.00', $p . 'bliss-gummies.jpg', 'best-sellers', 'Sale'),
		xb_product('Purple Candy', 'Indica', '$6.80 – $123.19', $p . 'purple-candy.jpg', 'best-sellers'),
		xb_product('Pineapple Express Kief', 'Concentrates', '$20.00 – $60.00', $p . 'pineapple-kief.jpg', 'best-sellers'),
		xb_product('Atomic Wheelchair Minis 100mg', 'Edibles', '$18.00', $p . 'atomic-gummies.jpg', 'best-sellers'),
		xb_product('God\'s Green Crack', 'Indica', '$5.50 – $99.00', $p . 'gods-green-crack.jpg', 'best-sellers', '$79 oz'),
		xb_product('Frank N\' Stein Sour Keys 500mg', 'Edibles', '$22.00', $p . 'fs-sour-keys.jpg', 'new-arrivals', 'New'),
		xb_product('Frank N\' Stein Peach Hearts 500mg', 'Edibles', '$22.00', $p . 'fs-peach-hearts.jpg', 'new-arrivals', 'New'),
		xb_product('Frank N\' Stein Gummy Bears 500mg', 'Edibles', '$22.00', $p . 'fs-gummy-bears.jpg', 'new-arrivals', 'New'),
		xb_product('Vape Ape Cart — Grape Ape 1ml', 'Vapes', '$35.00', $p . 'grape-ape-cart.jpg', 'new-arrivals'),
		xb_product('Gorilla Cookies', 'Hybrid', '$70.00 – $90.00', $p . 'gorilla-cookies.jpg', 'new-arrivals', 'Fresh drop'),
		xb_product('Pink Kush', 'Indica', '$70.00 – $90.00', $p . 'pink-kush.jpg', 'new-arrivals', 'Fresh drop'),
	];
}

function xb_default_reviews() {
	return [
		['quote' => 'The best flower out there — guaranteed highest high and relaxation. Hard to beat for the price.', 'author' => 'Marcus T.', 'context' => 'Verified buyer', 'rating' => 5],
		['quote' => 'Luv these, great Root Beer taste. Precise dosing every single time.', 'author' => 'Jenna R.', 'context' => 'Bliss Gummies', 'rating' => 5],
		['quote' => 'Such a nice calming strain. Super pretty to smell and taste.', 'author' => 'Devon K.', 'context' => 'Purple Candy', 'rating' => 5],
		['quote' => 'Ordered Tuesday night, XpressPost had it to me Thursday. Discreet box, zero smell.', 'author' => 'Chris P.', 'context' => 'Verified buyer', 'rating' => 5],
		['quote' => 'The $79 ounces are unbeatable value. This is my third order this year.', 'author' => 'Sam W.', 'context' => 'Budget ounces', 'rating' => 5],
		['quote' => 'Free 1/8th on my first order was a nice touch. Customer service answered within the hour.', 'author' => 'Alex M.', 'context' => 'Verified buyer', 'rating' => 5],
	];
}

/** Shop category cards on the homepage. */
function xb_default_categories() {
	return [
		['icon' => 'leaf',    'title' => 'Flower & strains', 'text' => 'AA to AAAA craft flower: indica, sativa and hybrid.', 'link' => '/all-strains/'],
		['icon' => 'sparkle', 'title' => 'Edibles',          'text' => 'Gummies, chocolates and treats, precisely dosed.',   'link' => '/edibles/'],
		['icon' => 'drop',    'title' => 'Concentrates',     'text' => 'Kief, shatter, hash and extracts that hit.',         'link' => '/concentrates/'],
		['icon' => 'zap',     'title' => 'Vapes',            'text' => '1ml carts and disposables, strain-specific.',        'link' => '/vapes/'],
		['icon' => 'pill',    'title' => 'CBD',              'text' => 'Oils, gummies and topicals — all the calm.',         'link' => '/cbd/'],
		['icon' => 'dna',     'title' => 'Psilocybin',       'text' => 'Capsules and dried for the curious.',                'link' => '/psilocybin/'],
	];
}

/**
 * Category poster cards below the hero (photo grid).
 * Images live in assets/img/ — "categories/" shots are the site's own banners.
 */
function xb_default_posters() {
	return [
		['name' => 'Indica',       'tag' => 'AAA+ flower',          'link' => '/indica/',       'img' => 'categories/indica.jpg'],
		['name' => 'Sativa',       'tag' => 'Daytime picks',        'link' => '/sativa/',       'img' => 'categories/sativa.jpg'],
		['name' => 'Hybrid',       'tag' => 'Best of both',         'link' => '/hybrid/',       'img' => 'categories/hybrid.jpg'],
		['name' => 'Edibles',      'tag' => 'Gummies & treats',     'link' => '/edibles/',      'img' => 'categories/edibles.jpg'],
		['name' => 'Concentrates', 'tag' => 'Shatter · kief · oil', 'link' => '/concentrates/', 'img' => 'categories/concentrates.jpg'],
		['name' => 'Vapes',        'tag' => 'Carts & pens',         'link' => '/vapes/',        'img' => 'categories/vapes.jpg'],
		['name' => 'CBD',          'tag' => 'All calm, no high',    'link' => '/cbd/',          'img' => 'categories/cbd.jpg'],
		['name' => 'Hash',         'tag' => 'Old-school pressed',   'link' => '/hash/',         'img' => 'categories/hash.jpg'],
		['name' => 'Psilocybin',   'tag' => 'Caps & dried',         'link' => '/psilocybin/',   'img' => 'categories/psilocybin.jpg'],
		['name' => '$79 Ounces',   'tag' => 'Budget oz deals',      'link' => '/79oz/',         'img' => 'products/master-kush.jpg'],
		['name' => 'All Strains',  'tag' => 'Every strain we stock','link' => '/all-strains/',  'img' => 'categories/all-strains.jpg'],
	];
}

/**
 * Poster rows for the category grid: ACF "poster" repeater rows take priority,
 * then the bundled defaults above.
 */
function xb_get_posters(): array {
	$pid = (int) get_option('page_on_front');
	if (function_exists('have_rows') && $pid && have_rows('poster', $pid)) {
		$rows = [];
		while (have_rows('poster', $pid)) {
			the_row();
			$name = get_sub_field('name');
			if (!$name) continue;
			$img  = get_sub_field('image');
			$src  = is_array($img) ? ($img['url'] ?? '') : (is_numeric($img) ? wp_get_attachment_image_url((int) $img, 'large') : (string) $img);
			$rows[] = ['name' => $name, 'tag' => get_sub_field('tag'), 'link' => get_sub_field('link'), 'src' => $src];
		}
		if ($rows) return $rows;
	}
	return array_map(function ($p) {
		$p['src'] = xb_img($p['img']);
		return $p;
	}, xb_default_posters());
}
