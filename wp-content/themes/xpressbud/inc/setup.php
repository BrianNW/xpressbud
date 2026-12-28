<?php
if (!defined('ABSPATH')) exit;

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('custom-logo', ['height' => 300, 'width' => 640, 'flex-height' => true, 'flex-width' => true]);
	add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
	add_theme_support('responsive-embeds');
	add_theme_support('align-wide');
	register_nav_menus([
		'primary' => __('Primary Menu', 'xpressbud'),
		'footer'  => __('Footer Menu', 'xpressbud'),
	]);
});

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('xb-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,700;1,9..144,500;1,9..144,700&family=Manrope:wght@400;500;600;700;800&display=swap', [], null);
	wp_enqueue_style('xb-style', get_stylesheet_uri(), ['xb-fonts'], XB_VER);
	wp_enqueue_script('xb-main', get_template_directory_uri() . '/assets/js/main.js', [], XB_VER, ['in_footer' => true, 'strategy' => 'defer']);
});

add_filter('wp_resource_hints', function ($urls, $type) {
	if ($type === 'preconnect') {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin'];
	}
	return $urls;
}, 10, 2);

// Generate WebP sub-sizes for uploaded JPEG/PNG images (e.g. a custom hero photo).
add_filter('image_editor_output_format', function () {
	return ['image/jpeg' => 'image/webp', 'image/png' => 'image/webp'];
});

// Preload the hero photo on the front page.
add_action('wp_head', function () {
	if (!is_front_page()) return;
	$img = xb_hero_image();
	printf(
		'<link rel="preload" as="image" href="%s"%s fetchpriority="high">' . "\n",
		esc_url($img['src']),
		$img['srcset'] ? ' imagesrcset="' . esc_attr($img['srcset']) . '"' : ''
	);
}, 3);

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');

add_action('wp_head', function () {
	echo '<meta name="theme-color" content="#060d08">' . "\n";
	if (!has_site_icon()) {
		printf(
			'<link rel="icon" href="%1$s" type="image/png"><link rel="apple-touch-icon" href="%2$s">' . "\n",
			esc_url(xb_img('favicon.png')), esc_url(xb_img('apple-touch-icon.png'))
		);
	}
}, 2);

// ACF options page for site-wide fields (footer, contact details).
add_action('acf/init', function () {
	if (function_exists('acf_add_options_page')) {
		acf_add_options_page([
			'page_title' => __('Site Settings', 'xpressbud'),
			'menu_title' => __('Site Settings', 'xpressbud'),
			'menu_slug'  => 'xb-site-settings',
		]);
	}
});

add_action('customize_register', function ($wp) {
	$d = xb_option_defaults();
	$wp->add_section('xb_settings', ['title' => 'Xpressbud Settings', 'priority' => 30]);
	$fields = [
		'business_name'  => ['Business name', 'text', 'sanitize_text_field', ''],
		'contact_email'  => ['Contact email', 'text', 'sanitize_email', 'Shown in the header, footer and on "Email us" buttons.'],
		'shop_url'       => ['Shop / menu URL', 'text', 'sanitize_text_field', 'Every "Shop now" button points here, e.g. /shop/ or your WooCommerce store URL.'],
		'free_ship_over' => ['Free shipping threshold ($)', 'number', 'absint', 'Used in the top bar and copy.'],
		'age_gate'       => ['Show 19+ age gate', 'checkbox', 'absint', 'A one-time overlay asking visitors to confirm they are of legal age.'],
		'legal_age'      => ['Legal age', 'text', 'sanitize_text_field', 'e.g. 19 (BC/ON) or 18 (AB) or 21 (QC).'],
	];
	foreach ($fields as $k => [$label, $type, $san, $desc]) {
		$wp->add_setting('xb_' . $k, ['default' => $d[$k], 'sanitize_callback' => $san]);
		$wp->add_control('xb_' . $k, ['label' => $label, 'section' => 'xb_settings', 'type' => $type, 'description' => $desc]);
	}
	$wp->add_setting('xb_og_image', ['default' => '', 'sanitize_callback' => 'esc_url_raw']);
	$wp->add_control(new WP_Customize_Image_Control($wp, 'xb_og_image', [
		'label'   => 'Default social share image (1200×630)',
		'section' => 'xb_settings',
	]));
});

// Remind admins to set the shop URL that powers every order button.
add_action('admin_notices', function () {
	if (!current_user_can('edit_theme_options')) return;
	if (xb_opt('shop_url') !== '/shop/') return;
	if (get_option('page_for_posts') || get_page_by_path('shop')) return; // a shop page already exists
	printf(
		'<div class="notice notice-info"><p><strong>Xpressbud:</strong> confirm your shop URL in <a href="%s">Appearance → Customize → Xpressbud Settings</a> so the order buttons point at your store.</p></div>',
		esc_url(admin_url('customize.php?autofocus[section]=xb_settings'))
	);
});
