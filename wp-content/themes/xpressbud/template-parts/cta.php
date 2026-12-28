<section class="order-cta" id="order">
	<div class="container">
		<div class="order-box reveal">
			<div class="order-rings" aria-hidden="true"><span></span><span></span></div>
			<span class="eyebrow light"><span class="dot"></span><?php echo esc_html(xb_home('cta_eyebrow')); ?></span>
			<h2><?php echo esc_html(xb_home('cta_heading')); ?> <em><?php echo esc_html(xb_home('cta_highlight')); ?></em></h2>
			<a href="<?php echo esc_url(xb_shop_url()); ?>" class="phone-big">Shop the menu</a>
			<div class="hero-ctas center"><?php echo xb_buttons('Shop now', 'Email us'); ?></div>
			<p class="order-note">Free XpressPost over $<?php echo esc_html(xb_opt('free_ship_over')); ?> · Free 1/8th with first orders · <?php echo esc_html(xb_opt('legal_age')); ?>+ only</p>
		</div>
	</div>
</section>
