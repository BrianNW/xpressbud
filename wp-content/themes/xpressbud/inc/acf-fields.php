<?php
if (!defined('ABSPATH')) exit;

/**
 * ACF field groups, registered in code (works with ACF Free and Pro, no JSON
 * import needed). Field names are flat so they can also be read as plain post
 * meta when ACF is inactive. Repeaters require ACF Pro; everything else works
 * on the free version.
 */

function xb_home_field_schema() {
	$s = [
		'Top bar' => [
			'topbar_text' => ['text', 'Announcement text', 'The slim strip above the navigation.'],
		],
		'Hero' => [
			'hero_badge'       => ['text', 'Badge'],
			'hero_line1'       => ['text', 'Headline line 1'],
			'hero_line2'       => ['text', 'Headline line 2 (italic accent)'],
			'hero_subtitle'    => ['textarea', 'Subtitle', 'Allows <strong>.'],
			'hero_image'       => ['image', 'Hero image', 'Right-hand photo inside the arch frame. Leave empty to use the built-in photo.'],
			'hero_cta_primary' => ['text', 'Primary button label'],
			'hero_cta_ghost'   => ['text', 'Secondary button label'],
		],
		'Categories' => [
			'cats_eyebrow'   => ['text', 'Eyebrow'],
			'cats_heading'   => ['text', 'Heading'],
			'cats_highlight' => ['text', 'Heading highlight'],
			'cats_text'      => ['textarea', 'Intro'],
		],
		'Best sellers' => [
			'best_eyebrow'   => ['text', 'Eyebrow'],
			'best_heading'   => ['text', 'Heading'],
			'best_highlight' => ['text', 'Heading highlight'],
			'best_intro'     => ['textarea', 'Intro'],
		],
		'Quality statement' => [
			'quality_big'  => ['textarea', 'Big statement', 'The giant line across the photo band.'],
			'quality_text' => ['textarea', 'Supporting copy'],
		],
		'Experience' => [
			'exp_eyebrow'   => ['text', 'Eyebrow'],
			'exp_heading'   => ['text', 'Heading'],
			'exp_highlight' => ['text', 'Heading highlight'],
			'exp_text'      => ['textarea', 'Text'],
		],
		'Reviews' => [
			'reviews_eyebrow'   => ['text', 'Eyebrow'],
			'reviews_heading'   => ['text', 'Heading'],
			'reviews_highlight' => ['text', 'Heading highlight'],
		],
		'How to order' => [
			'how_eyebrow'   => ['text', 'Eyebrow'],
			'how_heading'   => ['text', 'Heading'],
			'how_highlight' => ['text', 'Heading highlight'],
		],
		'New arrivals' => [
			'new_eyebrow'   => ['text', 'Eyebrow'],
			'new_heading'   => ['text', 'Heading'],
			'new_highlight' => ['text', 'Heading highlight'],
			'new_intro'     => ['textarea', 'Intro'],
		],
		'Dispensary' => [
			'disp_eyebrow'   => ['text', 'Eyebrow'],
			'disp_heading'   => ['text', 'Heading'],
			'disp_highlight' => ['text', 'Heading highlight'],
			'disp_text'      => ['textarea', 'Text'],
			'choose_heading' => ['text', '"Why choose us" heading'],
		],
		'FAQ' => [
			'faq_heading' => ['text', 'Heading'],
		],
		'Final CTA' => [
			'cta_eyebrow'   => ['text', 'Eyebrow'],
			'cta_heading'   => ['text', 'Heading'],
			'cta_highlight' => ['text', 'Heading highlight'],
		],
		'SEO' => [
			'seo_title'       => ['text', 'Meta title', 'Aim for 50–60 characters. Lead with "Buy Weed Online".'],
			'seo_description' => ['textarea', 'Meta description', 'Aim for 140–160 characters.'],
		],
	];
	for ($i = 1; $i <= 3; $i++) {
		$s['Hero']["stat_{$i}_value"] = ['text', "Stat {$i} value"];
		$s['Hero']["stat_{$i}_label"] = ['text', "Stat {$i} label"];
	}
	for ($i = 1; $i <= 4; $i++) {
		$s['Experience']["feature_{$i}_title"] = ['text', "Feature {$i} title"];
		$s['Experience']["feature_{$i}_text"]  = ['textarea', "Feature {$i} text"];
		$s['Dispensary']["choose_{$i}"]        = ['text', "Bullet {$i}"];
	}
	for ($i = 1; $i <= 3; $i++) {
		$s['How to order']["step_{$i}_title"] = ['text', "Step {$i} title"];
		$s['How to order']["step_{$i}_text"]  = ['textarea', "Step {$i} text"];
	}
	for ($i = 1; $i <= 5; $i++) {
		$s['FAQ']["faq_{$i}_q"] = ['text', "Question {$i}"];
		$s['FAQ']["faq_{$i}_a"] = ['textarea', "Answer {$i}"];
	}
	return $s;
}

function xb_acf_build($group, $schema, $defaults = []) {
	$fields = [];
	foreach ($schema as $tab => $items) {
		$fields[] = ['key' => "field_xb_{$group}_tab_" . sanitize_key($tab), 'label' => $tab, 'type' => 'tab', 'placement' => 'top'];
		foreach ($items as $name => $def) {
			[$type, $label] = $def;
			$f = ['key' => "field_xb_{$group}_{$name}", 'label' => $label, 'name' => $name, 'type' => $type, 'instructions' => $def[2] ?? ''];
			if (isset($defaults[$name])) $f['default_value'] = $defaults[$name];
			if ($type === 'textarea') { $f['rows'] = 3; $f['new_lines'] = ''; }
			if ($type === 'image') { $f['return_format'] = 'id'; $f['preview_size'] = 'medium'; }
			if ($name === 'seo_title') $f['maxlength'] = 70;
			$fields[] = $f;
		}
	}
	return $fields;
}

/** The two repeater overrides (Products & Reviews) appended to the home group. */
function xb_home_repeater_fields() {
	return [
		['key' => 'field_xb_home_tab_shelf_override', 'label' => 'Shelf overrides', 'type' => 'tab', 'placement' => 'top'],
		[
			'key' => 'field_xb_home_product', 'label' => 'Product rows (overrides Products manager)', 'name' => 'product',
			'type' => 'repeater', 'instructions' => 'Optional. Adding any rows for a shelf replaces the Products manager items on that shelf.',
			'layout' => 'row', 'button_label' => 'Add product',
			'sub_fields' => [
				['key' => 'field_xb_home_product_section', 'label' => 'Shelf', 'name' => 'section', 'type' => 'select', 'choices' => ['best-sellers' => 'Best sellers', 'new-arrivals' => 'New arrivals'], 'default_value' => 'best-sellers'],
				['key' => 'field_xb_home_product_name', 'label' => 'Name', 'name' => 'name', 'type' => 'text'],
				['key' => 'field_xb_home_product_cat', 'label' => 'Category label', 'name' => 'cat', 'type' => 'text'],
				['key' => 'field_xb_home_product_price', 'label' => 'Price', 'name' => 'price', 'type' => 'text'],
				['key' => 'field_xb_home_product_badge', 'label' => 'Badge', 'name' => 'badge', 'type' => 'text'],
				['key' => 'field_xb_home_product_link', 'label' => 'Link', 'name' => 'link', 'type' => 'url'],
				['key' => 'field_xb_home_product_image', 'label' => 'Image', 'name' => 'image', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium'],
			],
		],
		[
			'key' => 'field_xb_home_review', 'label' => 'Review rows (overrides Reviews manager)', 'name' => 'review',
			'type' => 'repeater', 'instructions' => 'Optional. Adding any row replaces the Reviews manager items on the homepage.',
			'layout' => 'row', 'button_label' => 'Add review',
			'sub_fields' => [
				['key' => 'field_xb_home_review_quote', 'label' => 'Review', 'name' => 'quote', 'type' => 'textarea', 'rows' => 3],
				['key' => 'field_xb_home_review_author', 'label' => 'Reviewer', 'name' => 'author', 'type' => 'text'],
				['key' => 'field_xb_home_review_context', 'label' => 'Context', 'name' => 'context', 'type' => 'text', 'instructions' => 'e.g. Verified buyer, product name'],
				['key' => 'field_xb_home_review_rating', 'label' => 'Stars', 'name' => 'rating', 'type' => 'number', 'min' => 1, 'max' => 5, 'default_value' => 5],
			],
		],
		[
			'key' => 'field_xb_home_poster', 'label' => 'Category posters (overrides the poster wall)', 'name' => 'poster',
			'type' => 'repeater', 'instructions' => 'Optional. Adding any row replaces the bundled category posters below the hero.',
			'layout' => 'row', 'button_label' => 'Add poster',
			'sub_fields' => [
				['key' => 'field_xb_home_poster_name', 'label' => 'Category name', 'name' => 'name', 'type' => 'text'],
				['key' => 'field_xb_home_poster_tag', 'label' => 'Tag line', 'name' => 'tag', 'type' => 'text', 'instructions' => 'Small caption under the name.'],
				['key' => 'field_xb_home_poster_link', 'label' => 'Link', 'name' => 'link', 'type' => 'url'],
				['key' => 'field_xb_home_poster_image', 'label' => 'Image', 'name' => 'image', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium'],
			],
		],
	];
}

add_action('acf/init', function () {
	if (!function_exists('acf_add_local_field_group')) return;

	acf_add_local_field_group([
		'key'            => 'group_xb_home',
		'title'          => 'Homepage content',
		'fields'         => array_merge(xb_acf_build('home', xb_home_field_schema(), xb_home_defaults()), xb_home_repeater_fields()),
		'location'       => [[['param' => 'page_type', 'operator' => '==', 'value' => 'front_page']]],
		'hide_on_screen' => ['the_content'],
		'menu_order'     => 0,
	]);

	acf_add_local_field_group([
		'key'      => 'group_xb_options',
		'title'    => 'Site Settings (footer & contact)',
		'fields'   => xb_acf_build('options', ['Site' => [
			'site_name'      => ['text', 'Site name', 'Footer + copyright name.'],
			'contact_email'  => ['text', 'Contact email', 'Overrides the Customizer email everywhere.'],
			'footer_tagline' => ['text', 'Footer tagline', 'e.g. "Medical grade cannabis at great prices."'],
			'footer_blurb'   => ['textarea', 'Footer blurb'],
			'footer_domains' => ['text', 'Sister domains', 'Shown small in the footer, e.g. "Xpressbud.ca · Xpressbud.shop"'],
		]], [
			'site_name'      => 'Xpressbud',
			'footer_tagline' => 'Medical grade cannabis at great prices.',
			'footer_blurb'   => 'Buy weed online with Canada\'s premier online cannabis dispensary. Fast, discreet XpressPost delivery from Vancouver to Toronto — free express shipping over $175.',
			'footer_domains' => 'Xpressbud.ca · Xpressbud.shop · Xpressbud.net',
		]),
		'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'xb-site-settings']]],
	]);

	acf_add_local_field_group([
		'key'      => 'group_xb_seo',
		'title'    => 'SEO',
		'fields'   => xb_acf_build('seo', ['SEO' => [
			'seo_title'       => ['text', 'Meta title', 'Aim for 50–60 characters.'],
			'seo_description' => ['textarea', 'Meta description', 'Aim for 140–160 characters.'],
		]]),
		'location' => [
			[['param' => 'post_type', 'operator' => '==', 'value' => 'page'], ['param' => 'page_type', 'operator' => '!=', 'value' => 'front_page']],
			[['param' => 'post_type', 'operator' => '==', 'value' => 'post']],
		],
		'position' => 'side',
	]);
});
