<?php
/**
 * Admin theme guide — a branded "Xpressbud Guide" page under its own
 * top-level menu. Renders the README's setup/ACF instructions.
 */

if (!defined('ABSPATH')) exit;

add_action('admin_menu', function () {
	add_menu_page(
		__('Xpressbud Guide', 'xpressbud'),
		__('Xpressbud', 'xpressbud'),
		'edit_theme_options',
		'xpressbud-guide',
		'xb_render_theme_guide',
		'dashicons-carrot',
		25
	);
});

function xb_render_theme_guide() {
	$logo = esc_url(get_template_directory_uri() . '/assets/img/logo.png');
	$seed_url = wp_nonce_url(admin_url('admin.php?page=xpressbud-guide&xb_seed=1'), 'xb_seed_defaults');
	if (!empty($_GET['xb_seeded'])) {
		$report = get_option('xb_seed_report');
		$msg = '<strong>Default content imported.</strong>';
		if (is_array($report)) {
			$msg .= ' ' . (int) $report['items'] . ' items created, ' . (int) $report['images'] . ' photos attached.';
			if (!empty($report['image_failures'])) {
				$msg .= ' <strong>' . count($report['image_failures']) . ' photos failed:</strong> ' . esc_html(implode(', ', $report['image_failures']));
			}
		}
		echo '<div class="notice notice-success is-dismissible"><p>' . $msg . ' Check Products and Reviews in the sidebar, and that Settings → Reading shows a static front page.</p></div>';
	}
	?>
	<style>
	  .xb-guide { max-width: 980px; margin: 24px 24px 64px 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #1d2a1f; }
	  .xb-guide * { box-sizing: border-box; }
	  .xb-hero { background: linear-gradient(120deg, #04120a 0%, #0d2b18 60%, #14532d 100%); border-radius: 16px; padding: 48px 44px; color: #eef7ec; position: relative; overflow: hidden; }
	  .xb-hero::after { content: ""; position: absolute; inset: 0; background: radial-gradient(ellipse at 80% 20%, rgba(163,230,53,.18), transparent 60%); pointer-events: none; }
	  .xb-hero img { height: 64px; width: auto; display: block; margin-bottom: 20px; }
	  .xb-hero h1 { color: #eef7ec; font-size: 34px; margin: 0 0 8px; }
	  .xb-hero p { font-size: 16px; opacity: .85; max-width: 560px; margin: 0; }
	  .xb-hero .xb-badge { display: inline-block; margin-top: 22px; background: rgba(163,230,53,.15); border: 1px solid rgba(163,230,53,.45); color: #bfe86e; font-size: 12px; letter-spacing: .14em; text-transform: uppercase; padding: 6px 14px; border-radius: 999px; }
	  .xb-toc { display: flex; flex-wrap: wrap; gap: 8px; margin: 22px 0 30px; }
	  .xb-toc a { background: #fff; border: 1px solid #d8e2d4; border-radius: 999px; padding: 7px 16px; font-size: 13px; font-weight: 600; color: #33473a; text-decoration: none; }
	  .xb-toc a:hover { border-color: #65a30d; color: #3f6212; }
	  .xb-card { background: #fff; border: 1px solid #dfe7da; border-radius: 14px; padding: 30px 34px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(20,40,25,.05); }
	  .xb-card h2 { font-size: 22px; margin: 0 0 6px; color: #14271a; }
	  .xb-card h2 .xb-num { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 50%; background: #84cc16; color: #04120a; font-size: 15px; margin-right: 10px; vertical-align: 3px; }
	  .xb-card > p.lead { color: #5d6f5e; font-size: 15px; margin: 0 0 18px; }
	  .xb-card h3 { font-size: 15px; text-transform: uppercase; letter-spacing: .1em; color: #4d7c0f; margin: 26px 0 8px; }
	  .xb-card ol, .xb-card ul { margin: 8px 0 0; padding-left: 22px; }
	  .xb-card li { margin-bottom: 8px; line-height: 1.55; font-size: 14.5px; }
	  .xb-card p { font-size: 14.5px; line-height: 1.6; }
	  .xb-card code { background: #f0f5ea; border: 1px solid #dfe7da; border-radius: 5px; padding: 1px 6px; font-size: 13px; color: #3f6212; }
	  .xb-card pre { background: #04120a; color: #dcf5d0; border-radius: 10px; padding: 18px 20px; overflow-x: auto; font-size: 13px; line-height: 1.55; margin: 12px 0 0; }
	  .xb-card pre code { background: none; border: 0; padding: 0; color: inherit; }
	  .xb-card table { border-collapse: collapse; width: 100%; margin: 10px 0 4px; font-size: 14px; }
	  .xb-card th { text-align: left; background: #f0f5ea; color: #33473a; font-size: 12px; text-transform: uppercase; letter-spacing: .08em; padding: 9px 12px; border: 1px solid #dfe7da; }
	  .xb-card td { padding: 9px 12px; border: 1px solid #dfe7da; vertical-align: top; }
	  .xb-card td code { white-space: nowrap; }
	  .xb-note { background: #f4f9e8; border: 1px solid #d9e7b8; border-left: 4px solid #84cc16; border-radius: 8px; padding: 12px 16px; font-size: 14px; margin: 14px 0 0; }
	  .xb-kv { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-top: 12px; }
	  .xb-kv div { background: #f6f9f1; border: 1px solid #dfe7da; border-radius: 10px; padding: 12px 14px; font-size: 13.5px; line-height: 1.5; }
	  .xb-kv strong { display: block; color: #14271a; margin-bottom: 4px; }
	</style>

	<div class="xb-guide">
	  <div class="xb-hero">
	    <img src="<?php echo $logo; ?>" alt="Xpressbud">
	    <h1>Theme Guide</h1>
	    <p>Everything you need to set up the Xpressbud theme: the home page, the Products &amp; Reviews managers, ACF fields for editable content, and SEO.</p>
	    <span class="xb-badge">Xpressbud · v1.0</span>
	  </div>

	  <nav class="xb-toc">
	    <a href="#xb-quickstart">1 · Quick start</a>
	    <a href="#xb-managers">★ · Products &amp; Reviews</a>
	    <a href="#xb-how">2 · How editing works</a>
	    <a href="#xb-acf">3 · Install ACF</a>
	    <a href="#xb-fields">4 · Field groups</a>
	    <a href="#xb-wiring">5 · Template wiring</a>
	    <a href="#xb-settings">6 · Global settings</a>
	    <a href="#xb-seo">7 · SEO</a>
	  </nav>

	  <div class="xb-card" id="xb-quickstart">
	    <h2><span class="xb-num">1</span>Quick start</h2>
	    <p class="lead">The theme renders the complete homepage with bundled default content — nothing to configure first. ACF fields simply take over once you fill them in.</p>
	    <ol>
	      <li><strong>Activate the theme.</strong> On activation it creates a <em>Home</em> page, sets it as your static front page, and imports the default products and reviews into the sidebar managers.</li>
	      <li><strong>Set the shop URL:</strong> Appearance → Customize → <em>Xpressbud Settings</em> → "Shop / menu URL" (e.g. <code>/shop/</code> — or your live WooCommerce store URL). Every "Shop now" button points there.</li>
	      <li>Optionally set a <strong>Site Icon</strong> and <strong>Logo</strong> under Appearance → Customize — otherwise the bundled favicon and logo are used.</li>
	      <li>If the homepage 404s: Settings → Reading → "A static page" → choose <em>Home</em>.</li>
	    </ol>
	    <div class="xb-note">Default content lives in <code>inc/defaults.php</code> — products, reviews, FAQs and copy. Editing the site never requires touching code.</div>
	  </div>

	  <div class="xb-card" id="xb-how">
	    <h2><span class="xb-num">2</span>How editing works</h2>
	    <p class="lead">Every editable element in the markup is labelled, so fields map straight onto the design.</p>
	    <div class="xb-kv">
	      <div><strong><code>data-acf="field"</code></strong>The element's text (or an image's src) comes from the ACF field with that name.</div>
	      <div><strong><code>data-acf-repeater="name"</code></strong>A repeatable row — e.g. each product card. Add/remove rows in ACF to add/remove cards.</div>
	      <div><strong>Render priority</strong>ACF rows → the sidebar managers → bundled defaults. Filling a field always wins; empty fields fall back.</div>
	    </div>
	  </div>

	  <div class="xb-card" id="xb-managers">
	    <h2><span class="xb-num">★</span>Easiest: the Products &amp; Reviews managers</h2>
	    <p class="lead">For the shelves and testimonials you don't need ACF at all — <strong>Products</strong> (box icon) and <strong>Reviews</strong> (star icon) are built into the sidebar.</p>
	    <h3>Homepage shelves — Products</h3>
	    <ol>
	      <li><strong>Shelves:</strong> Products → <em>Product Shelves</em> → two built in: <em>Best Sellers</em> and <em>New Arrivals</em>. Set an <em>Order</em> number to control shelf order.</li>
	      <li><strong>Add a product:</strong> Products → Add New.
	        <ul>
	          <li><strong>Title</strong> = product name</li>
	          <li><strong>Featured image</strong> = product photo (square works best)</li>
	          <li><strong>Price</strong> = e.g. "$8.50 – $153.99"</li>
	          <li><strong>Category label</strong> = Indica / Edibles / Vapes…</li>
	          <li><strong>Badge</strong> = optional ribbon: "Sale", "New", "$79 oz"</li>
	          <li><strong>Link</strong> = optional product URL (defaults to the shop URL)</li>
	          <li><strong>Product Shelf</strong> = tick Best Sellers or New Arrivals</li>
	          <li><strong>Order</strong> box = position within the shelf</li>
	        </ul>
	      </li>
	      <li><strong>Publish</strong> — it appears on the homepage shelf instantly.</li>
	    </ol>
	    <h3>Testimonials — Reviews</h3>
	    <ol>
	      <li><strong>Add a review:</strong> Reviews → Add New — <strong>title</strong> = reviewer name, <strong>editor</strong> = the review text, pick a <strong>star rating</strong> and optional <strong>context</strong> (e.g. "Verified buyer").</li>
	      <li><strong>Publish</strong> — it appears in the reviews row instantly.</li>
	    </ol>
	    <p>
	      <a href="<?php echo esc_url($seed_url); ?>" class="button button-primary button-hero">Populate with current content</a>
	    </p>
	    <p class="xb-note"><strong>Start from the existing content:</strong> the button imports every bundled shelf, product (with photo) and review into the managers so you can edit them directly. Already-added items are never duplicated, so it's safe to click again.</p>
	    <p class="xb-note"><strong>Priority:</strong> ACF <code>product</code>/<code>review</code> rows (if configured) → the managers → bundled defaults. Once items exist here, they replace the defaults; remove them all and the defaults return.</p>
	  </div>

	  <div class="xb-card" id="xb-acf">
	    <h2><span class="xb-num">3</span>Install ACF</h2>
	    <p class="lead"><strong>ACF Pro is recommended</strong> — the free version powers every field group except the Product/Review repeater overrides (the sidebar managers cover those anyway).</p>
	    <ol>
	      <li>Get ACF from <a href="https://www.advancedcustomfields.com/" target="_blank" rel="noreferrer">advancedcustomfields.com</a> (free) or install ACF Pro for repeaters.</li>
	      <li>Plugins → Add New → Upload Plugin → choose the zip → Install → Activate.</li>
	      <li><strong>No import needed:</strong> all field groups are registered in code (<code>inc/acf-fields.php</code>) and appear automatically — a "Homepage content" group on the front page, "SEO" on every other page/post, and "Site Settings" under its own sidebar page.</li>
	    </ol>
	  </div>

	  <div class="xb-card" id="xb-fields">
	    <h2><span class="xb-num">4</span>Field groups (auto-registered)</h2>
	    <p class="lead">These already exist once ACF is active — listed for reference. Field names match the <code>data-acf</code> labels in the markup.</p>

	    <h3>Homepage content (front page)</h3>
	    <table><tr><th>Tab</th><th>Fields</th></tr>
	      <tr><td>Top bar</td><td><code>topbar_text</code></td></tr>
	      <tr><td>Hero</td><td><code>hero_badge</code>, <code>hero_line1</code>, <code>hero_line2</code>, <code>hero_subtitle</code>, <code>hero_image</code>, <code>hero_cta_primary</code>, <code>hero_cta_ghost</code>, <code>stat_{1-3}_value</code> + <code>_label</code></td></tr>
	      <tr><td>Best sellers</td><td><code>best_eyebrow</code>, <code>best_heading</code>, <code>best_highlight</code>, <code>best_intro</code></td></tr>
	      <tr><td>Quality statement</td><td><code>quality_big</code>, <code>quality_text</code></td></tr>
	      <tr><td>Experience</td><td><code>exp_eyebrow</code>, <code>exp_heading</code>, <code>exp_highlight</code>, <code>exp_text</code>, <code>feature_{1-4}_title</code> + <code>_text</code></td></tr>
	      <tr><td>Reviews</td><td><code>reviews_eyebrow</code>, <code>reviews_heading</code>, <code>reviews_highlight</code></td></tr>
	      <tr><td>How to order</td><td><code>how_eyebrow</code>, <code>how_heading</code>, <code>how_highlight</code>, <code>step_{1-3}_title</code> + <code>_text</code></td></tr>
	      <tr><td>New arrivals</td><td><code>new_eyebrow</code>, <code>new_heading</code>, <code>new_highlight</code>, <code>new_intro</code></td></tr>
	      <tr><td>Dispensary</td><td><code>disp_eyebrow</code>, <code>disp_heading</code>, <code>disp_highlight</code>, <code>disp_text</code>, <code>choose_heading</code>, <code>choose_{1-4}</code></td></tr>
	      <tr><td>FAQ</td><td><code>faq_heading</code>, <code>faq_{1-5}_q</code> + <code>_a</code></td></tr>
	      <tr><td>Final CTA</td><td><code>cta_eyebrow</code>, <code>cta_heading</code>, <code>cta_highlight</code></td></tr>
	      <tr><td>Shelf overrides (ACF Pro)</td><td><code>product</code> repeater — <code>section, name, cat, price, badge, link, image</code> · <code>review</code> repeater — <code>quote, author, context, rating</code></td></tr>
	      <tr><td>SEO</td><td><code>seo_title</code>, <code>seo_description</code></td></tr></table>

	    <h3>Site Settings (options page — edited once)</h3>
	    <table><tr><th>Field</th><th>Used for</th></tr>
	      <tr><td><code>site_name</code></td><td>Footer + copyright + schema name</td></tr>
	      <tr><td><code>contact_email</code></td><td>Header/footer + "Email us" buttons</td></tr>
	      <tr><td><code>footer_tagline</code>, <code>footer_blurb</code></td><td>Footer intro</td></tr>
	      <tr><td><code>footer_domains</code></td><td>Sister-domain line in the footer</td></tr></table>

	    <h3>SEO (every other page &amp; post)</h3>
	    <table><tr><th>Field</th><th>Used for</th></tr>
	      <tr><td><code>seo_title</code></td><td>&lt;title&gt; + og:title (max 70 chars)</td></tr>
	      <tr><td><code>seo_description</code></td><td>meta description + og:description</td></tr></table>
	  </div>

	  <div class="xb-card" id="xb-wiring">
	    <h2><span class="xb-num">5</span>How the templates use the fields</h2>
	    <p class="lead">Already wired — this is just for reference if you edit templates. Fields render with fallbacks: ACF value if filled, otherwise the bundled default.</p>
	    <pre><code>&lt;!-- simple field --&gt;
&lt;h1 data-acf="hero_line1"&gt;&lt;?php echo esc_html(xb_home('hero_line1')); ?&gt;&lt;/h1&gt;

&lt;!-- site-wide option field --&gt;
&lt;?php echo esc_html(xb_option('site_name', 'Xpressbud')); ?&gt;

&lt;!-- product shelf (ACF → manager → defaults) --&gt;
&lt;?php foreach (xb_get_products('best-sellers') as $p) : ?&gt;
  &lt;article data-acf-repeater="product"&gt;
    &lt;span data-acf="name"&gt;&lt;?php echo esc_html($p['name']); ?&gt;&lt;/span&gt;
    &lt;span data-acf="price"&gt;&lt;?php echo esc_html($p['price']); ?&gt;&lt;/span&gt;
  &lt;/article&gt;
&lt;?php endforeach; ?&gt;</code></pre>
	  </div>

	  <div class="xb-card" id="xb-settings">
	    <h2><span class="xb-num">6</span>Global settings (Customizer)</h2>
	    <p class="lead">Appearance → Customize → <strong>Xpressbud Settings</strong> — no code needed.</p>
	    <table><tr><th>Setting</th><th>Controls</th></tr>
	      <tr><td>Business name</td><td>Schema, footer fallback, alt text</td></tr>
	      <tr><td>Contact email</td><td>"Email us" buttons, header + footer</td></tr>
	      <tr><td>Shop / menu URL</td><td>Every "Shop now" / product-card link fallback</td></tr>
	      <tr><td>Free shipping threshold</td><td>Top-bar + copy ($175 by default)</td></tr>
	      <tr><td>19+ age gate</td><td>One-time age-verification overlay (on by default)</td></tr>
	      <tr><td>Legal age</td><td>The number shown in the age gate</td></tr>
	      <tr><td>Social share image</td><td>og:image fallback (banner2.jpg bundled)</td></tr></table>
	  </div>

	  <div class="xb-card" id="xb-seo">
	    <h2><span class="xb-num">7</span>SEO</h2>
	    <ul>
	      <li><strong>Built in:</strong> title, meta description, canonical, Open Graph, Twitter cards and geo tags on every page.</li>
	      <li><strong>Schema (JSON-LD):</strong> Store (logo, email, offer catalog, Canada-wide service), WebSite, FAQPage from the homepage FAQs, ItemList of homepage products, BreadcrumbList on inner pages.</li>
	      <li><strong>SEO plugin friendly:</strong> if Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active, the theme leaves meta tags to it (schema stays).</li>
	      <li><strong>Sitemap:</strong> pages and posts are in WordPress's <code>/wp-sitemap.xml</code>; author archives are excluded.</li>
	      <li><strong>Performance:</strong> hero image preloaded, deferred JS, WebP sub-sizes generated for uploads, emoji/generator tags stripped.</li>
	    </ul>
	  </div>
	</div>
	<?php
}
