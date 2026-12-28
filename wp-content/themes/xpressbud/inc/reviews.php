<?php
/**
 * Reviews manager — customer reviews shown on the homepage.
 *
 * Registers a "Reviews" post type: title = reviewer name, editor = the review,
 * meta = star rating + context (what they bought).
 *
 * Render priority:
 *   1) ACF `review` repeater rows on the front page (if configured)
 *   2) Reviews entered here
 *   3) Bundled defaults in inc/defaults.php
 */

if (!defined('ABSPATH')) exit;

function xb_register_review_type() {
	register_post_type('xb_review', [
		'labels' => [
			'name'          => __('Reviews', 'xpressbud'),
			'singular_name' => __('Review', 'xpressbud'),
			'add_new_item'  => __('Add Review', 'xpressbud'),
			'edit_item'     => __('Edit Review', 'xpressbud'),
		],
		'public'        => false,
		'show_ui'       => true,
		'show_in_menu'  => true,
		'menu_icon'     => 'dashicons-star-filled',
		'menu_position' => 27,
		'supports'      => ['title', 'editor', 'page-attributes'],
		'has_archive'   => false,
		'rewrite'       => false,
	]);
}
add_action('init', 'xb_register_review_type');

add_action('add_meta_boxes', function () {
	add_meta_box('xb_review_details', __('Review Details', 'xpressbud'), 'xb_review_box_html', 'xb_review', 'normal', 'high');
});

function xb_review_box_html(WP_Post $post) {
	wp_nonce_field('xb_review_save', 'xb_review_nonce');
	?>
	<p>
		<label for="xb_rating"><strong><?php esc_html_e('Star rating', 'xpressbud'); ?></strong></label><br>
		<select id="xb_rating" name="xb_rating">
			<?php $r = (int) (get_post_meta($post->ID, 'xb_rating', true) ?: 5);
			for ($i = 5; $i >= 1; $i--) printf('<option value="%d"%s>%d ★</option>', $i, selected($r, $i, false), $i); ?>
		</select>
	</p>
	<p>
		<label for="xb_context"><strong><?php esc_html_e('Context (optional)', 'xpressbud'); ?></strong></label><br>
		<input type="text" id="xb_context" name="xb_context" class="widefat"
			value="<?php echo esc_attr(get_post_meta($post->ID, 'xb_context', true)); ?>" placeholder="Verified buyer, Purple Candy…">
		<span class="description"><?php esc_html_e('Shows under the reviewer name.', 'xpressbud'); ?></span>
	</p>
	<p class="description">
		<?php esc_html_e('Reviewer name = the post title · Review text = the editor content · Sort order = the Order box.', 'xpressbud'); ?>
	</p>
	<?php
}

add_action('save_post_xb_review', function ($post_id) {
	if (!isset($_POST['xb_review_nonce']) || !wp_verify_nonce($_POST['xb_review_nonce'], 'xb_review_save')) return;
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	update_post_meta($post_id, 'xb_rating', min(5, max(1, (int) ($_POST['xb_rating'] ?? 5))));
	update_post_meta($post_id, 'xb_context', sanitize_text_field($_POST['xb_context'] ?? ''));
});

// Rating column on the reviews list.
add_filter('manage_xb_review_posts_columns', function ($cols) {
	$cols['xb_rating'] = __('Rating', 'xpressbud');
	return $cols;
});
add_action('manage_xb_review_posts_custom_column', function ($col, $post_id) {
	if ($col === 'xb_rating') echo esc_html(str_repeat('★', (int) get_post_meta($post_id, 'xb_rating', true)));
}, 10, 2);

/**
 * Returns reviews in the shape the template renders. See priority note at top.
 */
function xb_get_reviews(): array {
	// 1) ACF `review` repeater on the front page.
	$pid = get_option('show_on_front') === 'page' ? (int) get_option('page_on_front') : 0;
	if ($pid && function_exists('have_rows') && have_rows('review', $pid)) {
		$out = [];
		while (have_rows('review', $pid)) {
			the_row();
			$out[] = [
				'quote'   => get_sub_field('quote'),
				'author'  => get_sub_field('author'),
				'context' => get_sub_field('context'),
				'rating'  => (int) (get_sub_field('rating') ?: 5),
			];
		}
		if ($out) return $out;
	}

	// 2) Reviews post type.
	$posts = get_posts([
		'post_type'      => 'xb_review',
		'posts_per_page' => -1,
		'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
	]);
	if ($posts) {
		return array_map(function ($p) {
			return [
				'quote'   => trim(wp_strip_all_tags($p->post_content)),
				'author'  => $p->post_title,
				'context' => get_post_meta($p->ID, 'xb_context', true),
				'rating'  => (int) (get_post_meta($p->ID, 'xb_rating', true) ?: 5),
			];
		}, $posts);
	}

	// 3) Bundled defaults.
	return xb_default_reviews();
}
