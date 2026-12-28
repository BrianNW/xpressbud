</main>

<footer class="footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-about">
				<a href="<?php echo esc_url(home_url('/')); ?>" class="brand brand-foot"><img src="<?php echo esc_url(xb_logo_url()); ?>" alt="<?php echo esc_attr(xb_option('site_name', xb_opt('business_name'))); ?> logo" width="240" height="114" loading="lazy"></a>
				<p><?php echo esc_html(xb_option('footer_blurb', 'Buy weed online with Canada\'s premier online cannabis dispensary. Medical grade cannabis at great prices, shipped discreetly coast to coast.')); ?></p>
				<div class="footer-cta"><?php echo xb_buttons('Shop now', 'Email us', 'btn-sm'); ?></div>
			</div>
			<nav aria-label="Shop categories">
				<h2 class="footer-h">Shop</h2>
				<ul class="footer-links cols">
					<li><a href="/79oz/"><?php echo xb_icon('tag'); ?> $79 Ounces</a></li>
					<li><a href="/all-strains/"><?php echo xb_icon('leaf'); ?> All strains</a></li>
					<li><a href="/indica/"><?php echo xb_icon('leaf'); ?> Indica</a></li>
					<li><a href="/sativa/"><?php echo xb_icon('leaf'); ?> Sativa</a></li>
					<li><a href="/hybrid/"><?php echo xb_icon('leaf'); ?> Hybrid</a></li>
					<li><a href="/edibles/"><?php echo xb_icon('sparkle'); ?> Edibles</a></li>
					<li><a href="/concentrates/"><?php echo xb_icon('drop'); ?> Concentrates</a></li>
					<li><a href="/vapes/"><?php echo xb_icon('zap'); ?> Vapes</a></li>
					<li><a href="/cbd/"><?php echo xb_icon('pill'); ?> CBD</a></li>
					<li><a href="/hash/"><?php echo xb_icon('flame'); ?> Hash</a></li>
				</ul>
			</nav>
			<div>
				<h2 class="footer-h">Contact</h2>
				<ul class="footer-links">
					<li><a href="mailto:<?php echo esc_attr(xb_email()); ?>"><?php echo xb_icon('mail'); ?> <?php echo esc_html(xb_email()); ?></a></li>
					<li><?php echo xb_icon('truck'); ?> Free XpressPost over $<?php echo esc_html(xb_opt('free_ship_over')); ?></li>
					<li><?php echo xb_icon('pin'); ?> Shipping Canada-wide</li>
				</ul>
				<h2 class="footer-h" style="margin-top:2rem">Pages</h2>
				<ul class="footer-links">
					<li><a href="/about/">About</a></li>
					<li><a href="/faq/">FAQ</a></li>
					<li><a href="/contact-us/">Contact us</a></li>
					<li><a href="/reviews/">Reviews</a></li>
					<li><a href="/delivery-locations/">Delivery locations</a></li>
					<?php
					if (has_nav_menu('footer')) {
						wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'items_wrap' => '%3$s', 'depth' => 1, 'fallback_cb' => false]);
					}
					?>
				</ul>
			</div>
		</div>
		<p class="footer-word" aria-hidden="true">Xpressbud</p>
		<p class="footer-legal"><?php echo esc_html(xb_option('footer_domains', 'Xpressbud.ca · Xpressbud.shop · Xpressbud.net')); ?></p>
		<p class="footer-legal">© <?php echo esc_html(date('Y')); ?> <?php echo esc_html(xb_option('site_name', xb_opt('business_name'))); ?> · <?php echo esc_html(xb_opt('legal_age')); ?>+ only · Consume responsibly</p>
	</div>
</footer>

<div class="mobile-bar">
	<a href="<?php echo esc_url(xb_shop_url()); ?>" class="btn btn-primary"><span class="dot"></span>Shop now</a>
	<a href="mailto:<?php echo esc_attr(xb_email()); ?>" class="btn btn-ghost" aria-label="Email us"><?php echo xb_icon('mail'); ?></a>
</div>

<?php wp_footer(); ?>
</body>
</html>
