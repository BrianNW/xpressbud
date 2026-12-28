<?php
if (!defined('ABSPATH')) exit;

/** Defer meta tags to a dedicated SEO plugin when one is active. Schema is always output. */
function xb_seo_plugin_active() {
	return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION')
		|| defined('SEOPRESS_VERSION') || defined('THE_SEO_FRAMEWORK_VERSION');
}

function xb_seo() {
	static $seo = null;
	if ($seo !== null) return $seo;
	$site = xb_option('site_name', xb_opt('business_name'));
	$seo = [
		'title'       => '',
		'description' => xb_home('seo_description'),
		'url'         => '',
		'image'       => xb_opt('og_image') ?: xb_img('banner2.jpg'),
		'type'        => 'website',
	];

	if (is_front_page()) {
		$seo['title'] = xb_home('seo_title');
		$seo['url']   = home_url('/');
	} elseif (is_singular()) {
		$id = get_queried_object_id();
		$seo['title'] = xb_field('seo_title', get_the_title($id) . ' | ' . $site, $id);
		$excerpt = wp_strip_all_tags(get_the_excerpt($id));
		$seo['description'] = xb_field('seo_description', $excerpt ?: $seo['description'], $id);
		$seo['url'] = get_permalink($id);
		$seo['type'] = is_singular('post') ? 'article' : 'website';
		if (has_post_thumbnail($id)) $seo['image'] = get_the_post_thumbnail_url($id, 'large');
	} elseif (is_archive()) {
		$seo['title'] = get_the_archive_title();
		$seo['url'] = '';
	} elseif (is_search()) {
		$seo['title'] = 'Search: ' . get_search_query() . ' | ' . $site;
	}
	$seo['description'] = wp_strip_all_tags($seo['description']);
	return $seo;
}

if (!xb_seo_plugin_active()) {
	add_filter('pre_get_document_title', function ($title) {
		$t = xb_seo()['title'];
		return $t ? wp_strip_all_tags($t) : $title;
	}, 20);

	remove_action('wp_head', 'rel_canonical');

	add_action('wp_head', function () {
		$s = xb_seo();
		$title = wp_get_document_title();
		$out = [];
		if ($s['description']) $out[] = '<meta name="description" content="' . esc_attr($s['description']) . '">';
		if ($s['url']) $out[] = '<link rel="canonical" href="' . esc_url($s['url']) . '">';
		$out[] = '<meta name="geo.region" content="CA">';
		$out[] = '<meta name="geo.placename" content="Canada">';
		$out[] = '<meta property="og:locale" content="en_CA">';
		$out[] = '<meta property="og:site_name" content="' . esc_attr(xb_option('site_name', xb_opt('business_name'))) . '">';
		$out[] = '<meta property="og:type" content="' . esc_attr($s['type']) . '">';
		$out[] = '<meta property="og:title" content="' . esc_attr($title) . '">';
		if ($s['description']) $out[] = '<meta property="og:description" content="' . esc_attr($s['description']) . '">';
		if ($s['url']) $out[] = '<meta property="og:url" content="' . esc_url($s['url']) . '">';
		$out[] = '<meta property="og:image" content="' . esc_url($s['image']) . '">';
		$out[] = '<meta name="twitter:card" content="summary_large_image">';
		$out[] = '<meta name="twitter:title" content="' . esc_attr($title) . '">';
		if ($s['description']) $out[] = '<meta name="twitter:description" content="' . esc_attr($s['description']) . '">';
		$out[] = '<meta name="twitter:image" content="' . esc_url($s['image']) . '">';
		echo implode("\n", $out) . "\n";
	}, 1);
}

function xb_faq_schema($faqs) {
	if (!$faqs) return null;
	return [
		'@type' => 'FAQPage',
		'mainEntity' => array_map(function ($f) {
			return [
				'@type' => 'Question',
				'name' => $f[0],
				'acceptedAnswer' => ['@type' => 'Answer', 'text' => wp_strip_all_tags($f[1])],
			];
		}, $faqs),
	];
}

function xb_home_faqs() {
	$out = [];
	for ($i = 1; $i <= 5; $i++) {
		$q = xb_home("faq_{$i}_q");
		$a = xb_home("faq_{$i}_a");
		if ($q && $a) $out[] = [$q, $a];
	}
	return $out;
}

function xb_breadcrumb_schema($items) {
	$list = [];
	foreach ($items as $i => [$name, $url]) {
		$list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => $url];
	}
	return ['@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

add_action('wp_head', function () {
	$home = home_url('/');
	$business_id = $home . '#business';
	$site = xb_option('site_name', xb_opt('business_name'));

	$graph = [[
		'@type'       => 'Store',
		'@id'         => $business_id,
		'name'        => $site,
		'url'         => $home,
		'image'       => xb_opt('og_image') ?: xb_img('banner2.jpg'),
		'logo'        => xb_logo_url(),
		'email'       => xb_email(),
		'description' => wp_strip_all_tags(xb_home('seo_description')),
		'areaServed'  => ['@type' => 'Country', 'name' => 'Canada'],
		'hasOfferCatalog' => [
			'@type' => 'OfferCatalog',
			'name' => 'Cannabis products',
			'itemListElement' => array_map(function ($n) {
				return ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Product', 'name' => $n]];
			}, ['Cannabis flower', 'Edibles', 'Concentrates', 'Vapes', 'CBD', 'Budget ounces']),
		],
	]];

	if (is_front_page()) {
		$graph[] = ['@type' => 'WebSite', '@id' => $home . '#website', 'name' => $site, 'url' => $home, 'inLanguage' => 'en-CA'];
		$graph[] = xb_faq_schema(xb_home_faqs());
		$products = array_merge(xb_get_products('best-sellers'), xb_get_products('new-arrivals'));
		if ($products) {
			$graph[] = [
				'@type' => 'ItemList',
				'itemListElement' => array_map(function ($p, $i) {
					return [
						'@type' => 'ListItem', 'position' => $i + 1,
						'item' => array_filter([
							'@type' => 'Product', 'name' => $p['name'], 'url' => $p['link'] ?: xb_shop_url(),
							'image' => $p['image'] ?: null,
						]),
					];
				}, $products, array_keys($products)),
			];
		}
	} elseif (is_singular()) {
		$graph[] = xb_breadcrumb_schema([['Home', $home], [wp_strip_all_tags(get_the_title()), get_permalink()]]);
	}

	$data = ['@context' => 'https://schema.org', '@graph' => array_values(array_filter($graph))];
	echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}, 20);

// Keep author archives (and usernames) out of the core sitemap.
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
	return $name === 'users' ? false : $provider;
}, 10, 2);
