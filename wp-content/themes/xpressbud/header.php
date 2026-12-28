<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main">Skip to content</a>
<div class="curtain" aria-hidden="true"><span></span></div>

<?php if (xb_opt('age_gate')) : ?>
<div class="gate" id="ageGate" role="dialog" aria-modal="true" aria-labelledby="gateTitle" hidden>
	<div class="gate-card">
		<img src="<?php echo esc_url(xb_logo_url()); ?>" alt="" class="gate-logo">
		<h2 id="gateTitle">Are you <?php echo esc_html(xb_opt('legal_age')); ?> or older?</h2>
		<p>You must be of legal age in your province to enter this site.</p>
		<div class="gate-btns">
			<button type="button" class="btn btn-primary btn-md" data-gate-yes><span class="btn-roll"><span data-t="I'm <?php echo esc_attr(xb_opt('legal_age')); ?>+ — enter">I'm <?php echo esc_html(xb_opt('legal_age')); ?>+ — enter</span></span></button>
			<a class="gate-no" href="https://www.google.com" rel="noreferrer">I'm under <?php echo esc_html(xb_opt('legal_age')); ?></a>
		</div>
	</div>
</div>
<?php endif; ?>

<div class="progress" aria-hidden="true"></div>
<div class="topbar" aria-hidden="true"><div class="container"><span class="dot"></span><?php echo esc_html(xb_home('topbar_text')); ?></div></div>

<?php $home = home_url('/'); ?>
<header class="nav" id="nav">
	<div class="nav-inner">
		<a href="<?php echo esc_url($home); ?>" class="brand" aria-label="<?php echo esc_attr(xb_opt('business_name')); ?> home">
			<img src="<?php echo esc_url(xb_logo_url()); ?>" alt="<?php echo esc_attr(xb_opt('business_name')); ?> logo" width="120" height="57">
		</a>
		<nav class="nav-links" id="navLinks" aria-label="Main">
			<?php
			if (has_nav_menu('primary')) {
				wp_nav_menu([
					'theme_location' => 'primary',
					'container'      => false,
					'items_wrap'     => '<ul class="menu-list">%3$s</ul>',
					'depth'          => 1,
					'fallback_cb'    => false,
				]);
			} else {
				$cats = xb_default_categories();
				?>
				<a href="<?php echo esc_url($home); ?>" style="--i:1">Home</a>
				<div class="dd" style="--i:2">
					<a href="<?php echo esc_url(xb_shop_url()); ?>">Shop <?php echo xb_icon('chev'); ?></a>
					<div class="dd-menu">
						<a href="/79oz/">$79 Ounces</a>
						<?php foreach ($cats as $c) : ?><a href="<?php echo esc_url($c['link']); ?>"><?php echo esc_html($c['title']); ?></a><?php endforeach; ?>
						<a href="/hash/">Hash</a>
						<a class="dd-all" href="<?php echo esc_url(xb_shop_url()); ?>">Browse everything <?php echo xb_icon('arrow'); ?></a>
					</div>
				</div>
				<a href="<?php echo esc_url($home . '#how'); ?>" style="--i:3">How to order</a>
				<a href="<?php echo esc_url($home . '#reviews'); ?>" style="--i:4">Reviews</a>
				<a href="<?php echo esc_url($home . '#faq'); ?>" style="--i:5">FAQ</a>
				<a href="<?php echo esc_url(xb_shop_url()); ?>" class="btn btn-primary btn-sm nav-cta" style="--i:6"><span class="dot"></span><span class="btn-roll"><span data-t="Shop now">Shop now</span></span></a>
				<?php
			}
			?>
		</nav>
		<button class="burger" id="burger" aria-label="Open menu" aria-expanded="false" aria-controls="navLinks"><span></span><span></span></button>
	</div>
</header>
<main id="main">
