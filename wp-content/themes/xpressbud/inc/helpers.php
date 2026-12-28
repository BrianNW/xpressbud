<?php
if (!defined('ABSPATH')) exit;

function xb_empty($v) {
	return $v === null || $v === false || $v === '' || $v === [];
}

/** Read an ACF field (or plain post meta when ACF is inactive) with a fallback. */
function xb_field($name, $default = '', $post_id = null) {
	$post_id = $post_id ?: get_queried_object_id();
	if (!$post_id) return $default;
	$v = function_exists('get_field') ? get_field($name, $post_id) : null;
	if (xb_empty($v)) $v = get_post_meta($post_id, $name, true);
	return xb_empty($v) ? $default : $v;
}

/** Homepage content: ACF field on the static front page, else built-in default. */
function xb_home($key) {
	$d = xb_home_defaults();
	$default = $d[$key] ?? '';
	$pid = get_option('show_on_front') === 'page' ? (int) get_option('page_on_front') : 0;
	return $pid ? xb_field($key, $default, $pid) : $default;
}

/** Site-wide ACF option field (Site Settings page), with fallback. */
function xb_option($key, $default = '') {
	if (function_exists('get_field')) {
		$v = get_field($key, 'option');
		if (!xb_empty($v)) return $v;
	}
	return $default;
}

function xb_option_defaults() {
	return [
		'business_name'  => 'Xpressbud',
		'contact_email'  => 'info@xpressbud.to',
		'shop_url'       => '/shop/',
		'free_ship_over' => '175',
		'age_gate'       => 1,
		'legal_age'      => '19',
		'og_image'       => '',
	];
}

/** Global settings live in Appearance > Customize > Xpressbud Settings. */
function xb_opt($key) {
	$d = xb_option_defaults();
	return get_theme_mod('xb_' . $key, $d[$key] ?? '');
}

function xb_email() {
	return sanitize_email(xb_option('contact_email', xb_opt('contact_email'))) ?: 'info@xpressbud.to';
}

/** Primary shop link: the Customizer shop URL, else /shop/. */
function xb_shop_url() {
	$u = trim((string) xb_opt('shop_url'));
	return $u ? $u : '/shop/';
}

function xb_text($text) {
	return esc_html($text);
}

function xb_inline($text) {
	return wp_kses($text, ['strong' => [], 'em' => [], 'b' => [], 'i' => [], 'br' => []]);
}

function xb_rich($html) {
	return wpautop(wp_kses_post($html));
}

function xb_img($file) {
	return get_template_directory_uri() . '/assets/img/' . $file;
}

/**
 * Resolve an ACF image (ID, URL or array) to a URL, else a theme asset fallback.
 */
function xb_image_url($field_value, string $fallback_asset = ''): string {
	if ($field_value) {
		if (is_numeric($field_value)) {
			$src = wp_get_attachment_image_url((int) $field_value, 'full');
			if ($src) return $src;
		} elseif (is_array($field_value) && !empty($field_value['url'])) {
			return $field_value['url'];
		} elseif (is_string($field_value)) {
			return $field_value;
		}
	}
	return $fallback_asset ? xb_img($fallback_asset) : '';
}

/**
 * Order buttons: "Shop now" always, plus a mail link when an email is set.
 */
function xb_buttons($primary = 'Shop now', $ghost = 'Email us', $size = 'btn-lg', $extra = '') {
	$out = [];
	$out[] = sprintf(
		'<a href="%s" class="btn btn-primary %s"><span class="btn-roll"><span data-t="%3$s">%3$s</span></span>%4$s</a>',
		esc_url(xb_shop_url()), esc_attr($size . ' ' . $extra), esc_html($primary), xb_icon('cart')
	);
	if ($ghost && xb_email()) {
		$out[] = sprintf(
			'<a href="mailto:%s" class="btn btn-ghost %s">%s<span class="btn-roll"><span data-t="%4$s">%4$s</span></span></a>',
			esc_attr(xb_email()), esc_attr($size . ' ' . $extra), xb_icon('mail'), esc_html($ghost)
		);
	}
	return implode('', $out);
}

/** Hero image: ACF "hero_image" on the front page (ID, URL or array), else the bundled photo. */
function xb_hero_image() {
	$alt = 'Close-up of premium cannabis bud at Xpressbud online dispensary';
	$val = xb_home('hero_image');
	if (is_array($val)) $val = $val['ID'] ?? ($val['url'] ?? '');
	if (is_numeric($val) && $val) {
		$img = wp_get_attachment_image_src((int) $val, 'large');
		if ($img) {
			$a = get_post_meta((int) $val, '_wp_attachment_image_alt', true);
			return ['src' => $img[0], 'srcset' => (string) wp_get_attachment_image_srcset((int) $val, 'large'), 'alt' => $a ?: $alt, 'w' => $img[1], 'h' => $img[2]];
		}
	}
	if (is_string($val) && $val) return ['src' => $val, 'srcset' => '', 'alt' => $alt, 'w' => 1600, 'h' => 1067];
	return ['src' => xb_img('hero-bud.jpg'), 'srcset' => '', 'alt' => $alt, 'w' => 1600, 'h' => 1067];
}

function xb_logo_url() {
	$id = get_theme_mod('custom_logo');
	return $id ? wp_get_attachment_image_url($id, 'medium') : xb_img('logo.png');
}

/** Five-star rating row. */
function xb_stars($rating = 5) {
	$rating = max(0, min(5, (int) $rating));
	$out = '<span class="stars" aria-label="' . esc_attr($rating . ' out of 5 stars') . '">';
	for ($i = 1; $i <= 5; $i++) {
		$out .= '<i class="' . ($i <= $rating ? 'on' : '') . '">' . xb_icon('star') . '</i>';
	}
	return $out . '</span>';
}

/** Inline SVG icons (lucide-style). */
function xb_icon($name) {
	$p = [
		'leaf'    => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
		'cart'    => '<path d="M5 8h14l-1 13H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'truck'   => '<path d="M1 3h15v13H1z"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
		'shield'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
		'flame'   => '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>',
		'package' => '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
		'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'pin'     => '<path d="M12 22s7-7.5 7-13a7 7 0 0 0-14 0c0 5.5 7 13 7 13z"/><circle cx="12" cy="9" r="2.5"/>',
		'check'   => '<path d="M20 6 9 17l-5-5"/>',
		'tag'     => '<path d="M12 2H2v10l9.29 9.29a1 1 0 0 0 1.42 0l8.58-8.58a1 1 0 0 0 0-1.42Z"/><circle cx="7" cy="7" r="1.5"/>',
		'sparkle' => '<path d="M12 3l1.9 5.8 5.8 1.9-5.8 1.9L12 18.4l-1.9-5.8-5.8-1.9 5.8-1.9Z"/>',
		'eye-off' => '<path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 10 8 10 8a18.5 18.5 0 0 1-2.16 3.19"/><path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3 8 10 8a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>',
		'award'   => '<circle cx="12" cy="8" r="6"/><path d="M15.5 13 17 22l-5-3-5 3 1.5-9"/>',
		'lock'    => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
		'users'   => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'percent' => '<line x1="19" x2="5" y1="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
		'zap'     => '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>',
		'dna'     => '<path d="M4 3c0 4 4 4 4 8s-4 4-4 8"/><path d="M20 3c0 4-4 4-4 8s4 4 4 8"/><path d="M7 6.5h10M7 17.5h10M9 12h6"/>',
		'pill'    => '<path d="m10.5 20.5-7-7a4.95 4.95 0 1 1 7-7l7 7a4.95 4.95 0 1 1-7 7Z"/><path d="m7 10 7 7"/>',
		'drop'    => '<path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"/>',
		'menu'    => '<line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/>',
		'chev'    => '<path d="M6 9l6 6 6-6"/>',
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'plus'    => '<path d="M12 5v14M5 12h14"/>',
		'gift'    => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5C11 3 12 8 12 8s1-5 4.5-5a2.5 2.5 0 0 1 0 5"/>',
		'quote'   => '<path d="M3 21c3 0 7-1 7-8V5c0-1.25-.75-2-2-2H4c-1.25 0-2 .75-2 2v6c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.03V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.75-2-2-2h-4c-1.25 0-2 .75-2 2v6c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/>',
	];
	if ($name === 'star') {
		return '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
	}
	if ($name === 'mail') {
		return '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>';
	}
	if ($name === 'phone') {
		return '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg>';
	}
	return '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
}
