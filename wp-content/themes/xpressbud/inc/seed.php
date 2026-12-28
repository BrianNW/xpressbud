<?php
/**
 * One-click import of the bundled products/reviews into the managers, plus a
 * static Home page set as the front page — so editors start from the existing
 * content instead of a blank slate.
 *
 * Runs automatically on theme activation (once), and manually from the
 * "Populate content" button on the Xpressbud guide page.
 */

if (!defined('ABSPATH')) exit;

add_action('after_switch_theme', 'xb_seed_defaults');

// "Populate content" button on the guide page → admin.php?page=xpressbud-guide&xb_seed=1&_wpnonce=…
add_action('admin_init', function () {
	if (empty($_GET['xb_seed']) || !current_user_can('edit_theme_options')
		|| !wp_verify_nonce($_GET['_wpnonce'] ?? '', 'xb_seed_defaults')) {
		return;
	}
	$report = xb_seed_defaults();
	update_option('xb_seed_report', $report);
	wp_safe_redirect(admin_url('admin.php?page=xpressbud-guide&xb_seeded=1'));
	exit;
});

function xb_seed_defaults(): array {
	// after_switch_theme fires before init — register the types explicitly.
	xb_register_product_types();
	xb_register_review_type();

	$report = ['items' => 0, 'images' => 0, 'image_failures' => []];
	$section_terms = [];

	// Product shelves + items.
	foreach (['best-sellers' => 'Best Sellers', 'new-arrivals' => 'New Arrivals'] as $slug => $name) {
		$term_id = xb_seed_term($name, 'xb_product_section', $slug);
		update_term_meta($term_id, 'xb_section_order', $slug === 'best-sellers' ? 0 : 1);
		$section_terms[$slug] = $term_id;
	}

	foreach (xb_default_products() as $i => $item) {
		$existing = xb_seed_post_exists($item['name'], 'xb_product');
		if ($existing) {
			if (!has_post_thumbnail($existing) && !empty($item['image'])) {
				if (xb_seed_featured_image($existing, $item['image'], $item['name'])) {
					$report['images']++;
				} else {
					$report['image_failures'][] = $item['name'];
				}
			}
			continue;
		}
		$post_id = wp_insert_post([
			'post_type'   => 'xb_product',
			'post_title'  => $item['name'],
			'post_status' => 'publish',
			'menu_order'  => $i,
		]);
		if (is_wp_error($post_id)) continue;
		update_post_meta($post_id, 'xb_price', $item['price']);
		update_post_meta($post_id, 'xb_cat', $item['cat']);
		update_post_meta($post_id, 'xb_badge', $item['badge']);
		update_post_meta($post_id, 'xb_link', $item['link']);
		wp_set_post_terms($post_id, [$section_terms[$item['section']] ?? 0], 'xb_product_section');
		$report['items']++;
		if (!empty($item['image'])) {
			if (xb_seed_featured_image($post_id, $item['image'], $item['name'])) {
				$report['images']++;
			} else {
				$report['image_failures'][] = $item['name'];
			}
		}
	}

	// Reviews.
	foreach (xb_default_reviews() as $i => $r) {
		if (xb_seed_post_exists($r['author'], 'xb_review')) continue;
		$post_id = wp_insert_post([
			'post_type'    => 'xb_review',
			'post_title'   => $r['author'],
			'post_content' => $r['quote'],
			'post_status'  => 'publish',
			'menu_order'   => $i,
		]);
		if (is_wp_error($post_id)) continue;
		update_post_meta($post_id, 'xb_rating', $r['rating']);
		update_post_meta($post_id, 'xb_context', $r['context']);
		$report['items']++;
	}

	// A static Home page set as the front page.
	if (get_option('show_on_front') !== 'page' || !get_option('page_on_front')) {
		$home = get_page_by_path('home');
		$home_id = $home ? $home->ID : wp_insert_post([
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => 'Home',
			'post_name'   => 'home',
		]);
		if ($home_id && !is_wp_error($home_id)) {
			update_option('show_on_front', 'page');
			update_option('page_on_front', $home_id);
		}
	}

	flush_rewrite_rules();
	update_option('xb_defaults_seeded', time());
	return $report;
}

/** Returns an existing term's id or creates it. */
function xb_seed_term(string $name, string $taxonomy, string $slug = ''): int {
	$existing = term_exists($name, $taxonomy);
	if ($existing) return (int) (is_array($existing) ? $existing['term_id'] : $existing);
	$term = wp_insert_term($name, $taxonomy, $slug ? ['slug' => $slug] : []);
	return is_wp_error($term) ? 0 : (int) $term['term_id'];
}

/** Returns the existing post's ID, or 0. */
function xb_seed_post_exists(string $title, string $post_type): int {
	$found = get_posts([
		'post_type'      => $post_type,
		'title'          => $title,
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	]);
	return $found ? (int) $found[0] : 0;
}

/**
 * Copies a bundled theme image into the media library and sets it as the
 * post's featured image. Accepts a path relative to assets/img/.
 */
function xb_seed_featured_image(int $post_id, string $image_path, string $title): bool {
	$src = get_template_directory() . '/assets/img/' . ltrim($image_path, '/');
	if (!file_exists($src)) return false;

	require_once ABSPATH . 'wp-admin/includes/image.php';

	$upload_dir = wp_upload_dir();
	$filename   = wp_unique_filename($upload_dir['path'], sanitize_file_name(basename($src)));
	$dest       = $upload_dir['path'] . '/' . $filename;
	if (!copy($src, $dest)) return false;

	$attach_id = wp_insert_attachment([
		'guid'           => $upload_dir['url'] . '/' . $filename,
		'post_mime_type' => wp_check_filetype($filename)['type'] ?: 'image/jpeg',
		'post_title'     => $title,
		'post_content'   => '',
		'post_status'    => 'inherit',
	], $dest, $post_id);
	if (!$attach_id || is_wp_error($attach_id)) return false;
	wp_update_attachment_metadata($attach_id, wp_generate_attachment_metadata($attach_id, $dest));
	return set_post_thumbnail($post_id, $attach_id) !== false;
}
