<?php
/**
 * Xpressbud theme bootstrap.
 *
 * Content model: homepage copy lives in inc/defaults.php and is overridable
 * per-field via ACF on the static front page (xb_home()). Products and
 * reviews resolve ACF repeater rows → sidebar managers → bundled defaults.
 */
if (!defined('ABSPATH')) exit;

define('XB_VER', '1.0.0');
define('XB_DIR', get_template_directory());

foreach (['helpers', 'defaults', 'setup', 'acf-fields', 'products', 'reviews', 'seed', 'seo', 'theme-guide'] as $xb_file) {
	require_once XB_DIR . '/inc/' . $xb_file . '.php';
}
