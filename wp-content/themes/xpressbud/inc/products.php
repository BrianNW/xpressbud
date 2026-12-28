<?php
/**
 * Products manager — a dedicated admin UI for the homepage shelves.
 *
 * Registers a "Products" post type (title, photo, price, badge, link) plus a
 * "Product Shelves" taxonomy (Best Sellers, New Arrivals).
 *
 * Render priority for each shelf:
 *   1) ACF `product` repeater rows on the front page (if configured)
 *   2) Products entered here
 *   3) Bundled defaults in inc/defaults.php
 */

if (!defined('ABSPATH')) exit;

function xb_register_product_types() {
	register_post_type('xb_product', [
		'labels' => [
			'name'          => __('Products', 'xpressbud'),
			'singular_name' => __('Product', 'xpressbud'),
			'add_new_item'  => __('Add Product', 'xpressbud'),
			'edit_item'     => __('Edit Product', 'xpressbud'),
		],
		'public'        => false,
		'show_ui'       => true,
		'show_in_menu'  => true,
		'menu_icon'     => 'dashicons-products',
		'menu_position' => 26,
		'supports'      => ['title', 'thumbnail', 'page-attributes'],
		'has_archive'   => false,
		'rewrite'       => false,
	]);
	register_taxonomy('xb_product_section', 'xb_product', [
		'labels' => [
			'name'          => __('Product Shelves', 'xpressbud'),
			'singular_name' => __('Product Shelf', 'xpressbud'),
			'add_new_item'  => __('Add Product Shelf', 'xpressbud'),
		],
		'hierarchical'      => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'rewrite'           => false,
	]);
}
add_action('init', 'xb_register_product_types');

// ---------- Item meta: price, badge, category label, link ----------

add_action('add_meta_boxes', function () {
	add_meta_box('xb_product_details', __('Product Details', 'xpressbud'), 'xb_product_box_html', 'xb_product', 'normal', 'high');
});

function xb_product_box_html(WP_Post $post) {
	wp_nonce_field('xb_product_save', 'xb_product_nonce');
	?>
	<p>
		<label for="xb_price"><strong><?php esc_html_e('Price', 'xpressbud'); ?></strong></label><br>
		<input type="text" id="xb_price" name="xb_price" class="widefat"
			value="<?php echo esc_attr(get_post_meta($post->ID, 'xb_price', true)); ?>" placeholder="$8.50 – $153.99">
	</p>
	<p>
		<label for="xb_cat"><strong><?php esc_html_e('Category label', 'xpressbud'); ?></strong></label><br>
		<input type="text" id="xb_cat" name="xb_cat" class="widefat"
			value="<?php echo esc_attr(get_post_meta($post->ID, 'xb_cat', true)); ?>" placeholder="Indica, Edibles, Vapes…">
	</p>
	<p>
		<label for="xb_badge"><strong><?php esc_html_e('Badge (optional)', 'xpressbud'); ?></strong></label><br>
		<input type="text" id="xb_badge" name="xb_badge" class="widefat"
			value="<?php echo esc_attr(get_post_meta($post->ID, 'xb_badge', true)); ?>" placeholder="Sale · New · Fresh drop · $79 oz">
	</p>
	<p>
		<label for="xb_link"><strong><?php esc_html_e('Link (optional)', 'xpressbud'); ?></strong></label><br>
		<input type="url" id="xb_link" name="xb_link" class="widefat"
			value="<?php echo esc_attr(get_post_meta($post->ID, 'xb_link', true)); ?>" placeholder="https://…/product/… (defaults to the shop URL)">
	</p>
	<p class="description">
		<?php esc_html_e('Name = the post title · Photo = Featured image · Shelf = the Product Shelves box · Sort order = the Order box (Page Attributes).', 'xpressbud'); ?>
	</p>
	<?php
}

add_action('save_post_xb_product', function ($post_id) {
	if (!isset($_POST['xb_product_nonce']) || !wp_verify_nonce($_POST['xb_product_nonce'], 'xb_product_save')) return;
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	update_post_meta($post_id, 'xb_price', sanitize_text_field($_POST['xb_price'] ?? ''));
	update_post_meta($post_id, 'xb_cat', sanitize_text_field($_POST['xb_cat'] ?? ''));
	update_post_meta($post_id, 'xb_badge', sanitize_text_field($_POST['xb_badge'] ?? ''));
	update_post_meta($post_id, 'xb_link', esc_url_raw($_POST['xb_link'] ?? ''));
});

// ---------- Shelf term fields: order ----------

add_action('xb_product_section_add_form_fields', function () {
	?>
	<div class="form-field">
		<label for="xb_section_order"><?php esc_html_e('Order', 'xpressbud'); ?></label>
		<input type="number" id="xb_section_order" name="xb_section_order" value="0">
		<p class="description"><?php esc_html_e('Lower numbers appear earlier on the page.', 'xpressbud'); ?></p>
	</div>
	<?php
});

add_action('xb_product_section_edit_form_fields', function (WP_Term $term) {
	?>
	<tr class="form-field">
		<th><label for="xb_section_order"><?php esc_html_e('Order', 'xpressbud'); ?></label></th>
		<td><input type="number" id="xb_section_order" name="xb_section_order" value="<?php echo esc_attr(get_term_meta($term->term_id, 'xb_section_order', true)); ?>">
		<p class="description"><?php esc_html_e('Lower numbers appear earlier on the page.', 'xpressbud'); ?></p></td>
	</tr>
	<?php
});

add_action('created_xb_product_section', 'xb_save_section_meta');
add_action('edited_xb_product_section', 'xb_save_section_meta');
function xb_save_section_meta($term_id) {
	if (isset($_POST['xb_section_order'])) {
		update_term_meta($term_id, 'xb_section_order', (int) $_POST['xb_section_order']);
	}
}

// Price column on the products list.
add_filter('manage_xb_product_posts_columns', function ($cols) {
	$cols['xb_price'] = __('Price', 'xpressbud');
	return $cols;
});
add_action('manage_xb_product_posts_custom_column', function ($col, $post_id) {
	if ($col === 'xb_price') echo esc_html(get_post_meta($post_id, 'xb_price', true));
}, 10, 2);

// ---------- Normalized data for the template ----------

/**
 * Returns product cards for one shelf ('best-sellers' | 'new-arrivals') in the
 * shape the template renders. See priority note at top of file.
 */
function xb_get_products(string $section): array {
	// 1) ACF `product` repeater on the front page.
	$pid = get_option('show_on_front') === 'page' ? (int) get_option('page_on_front') : 0;
	if ($pid && function_exists('have_rows') && have_rows('product', $pid)) {
		$out = [];
		while (have_rows('product', $pid)) {
			the_row();
			$slot = get_sub_field('section');
			if ($slot !== $section && $slot !== sanitize_title($section)) continue;
			$out[] = [
				'name'  => get_sub_field('name'),
				'cat'   => get_sub_field('cat'),
				'price' => get_sub_field('price'),
				'badge' => get_sub_field('badge'),
				'link'  => get_sub_field('link'),
				'image' => xb_image_url(get_sub_field('image')),
			];
		}
		if ($out) return $out;
	}

	// 2) Products post type.
	$term = get_term_by('slug', $section, 'xb_product_section');
	if ($term && !is_wp_error($term)) {
		$posts = get_posts([
			'post_type'      => 'xb_product',
			'posts_per_page' => -1,
			'tax_query'      => [['taxonomy' => 'xb_product_section', 'field' => 'term_id', 'terms' => $term->term_id]],
			'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
		]);
		if ($posts) {
			return array_map(function ($p) {
				return [
					'name'  => $p->post_title,
					'cat'   => get_post_meta($p->ID, 'xb_cat', true),
					'price' => get_post_meta($p->ID, 'xb_price', true),
					'badge' => get_post_meta($p->ID, 'xb_badge', true),
					'link'  => get_post_meta($p->ID, 'xb_link', true),
					'image' => get_the_post_thumbnail_url($p->ID, 'large') ?: '',
				];
			}, $posts);
		}
	}

	// 3) Bundled defaults — theme-asset image paths become URLs.
	$out = [];
	foreach (xb_default_products() as $p) {
		if ($p['section'] !== $section) continue;
		$p['image'] = $p['image'] ? xb_img($p['image']) : '';
		$out[] = $p;
	}
	return $out;
}
