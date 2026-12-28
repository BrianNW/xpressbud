<?php
$img = xb_hero_image();
?>
<section class="hero">
	<div class="hero-bg" aria-hidden="true">
		<div class="hero-photo" style="background-image:url('<?php echo esc_url($img['src']); ?>')"></div>
		<span class="shape s1"></span><span class="shape s2"></span>
		<svg class="hero-leaf" viewBox="0 0 24 24" fill="currentColor"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
	</div>
	<div class="container hero-wrap">
		<div class="hero-top">
			<p class="pill"><span class="dot"></span><span data-acf="hero_badge"><?php echo esc_html(xb_home('hero_badge')); ?></span><span class="pill-clock">Free 1/8th · first order</span></p>
			<span class="hero-loc">Vancouver <?php echo xb_icon('arrow'); ?> Toronto · shipped nationwide</span>
		</div>
		<h1 class="hero-title">
			<span class="ht-line"><span class="split" data-acf="hero_line1"><?php echo esc_html(xb_home('hero_line1')); ?></span></span>
			<span class="ht-line l2"><em class="split" data-acf="hero_line2"><?php echo esc_html(xb_home('hero_line2')); ?></em></span>
		</h1>
		<div class="hero-mid">
			<p class="hero-sub" data-acf="hero_subtitle"><?php echo xb_inline(xb_home('hero_subtitle')); ?></p>
			<div class="hero-ctas">
				<a href="<?php echo esc_url(xb_shop_url()); ?>" class="btn btn-primary btn-lg"><span class="btn-roll"><span data-t="<?php echo esc_attr(xb_home('hero_cta_primary')); ?>"><?php echo esc_html(xb_home('hero_cta_primary')); ?></span></span><?php echo xb_icon('cart'); ?></a>
				<a href="/79oz/" class="btn btn-ghost btn-lg"><span class="btn-roll"><span data-t="<?php echo esc_attr(xb_home('hero_cta_ghost')); ?>"><?php echo esc_html(xb_home('hero_cta_ghost')); ?></span></span><?php echo xb_icon('tag'); ?></a>
			</div>
		</div>
		<ul class="hero-stats">
			<?php for ($i = 1; $i <= 3; $i++) : ?>
			<li><b data-acf="stat_<?php echo $i; ?>_value"><?php echo esc_html(xb_home("stat_{$i}_value")); ?></b><span data-acf="stat_<?php echo $i; ?>_label"><?php echo esc_html(xb_home("stat_{$i}_label")); ?></span></li>
			<?php endfor; ?>
		</ul>
		<div class="city-run" aria-hidden="true">
			<div class="city-track">
				<span>Vancouver</span><i>✦</i><span>Victoria</span><i>✦</i><span>Kelowna</span><i>✦</i><span>Calgary</span><i>✦</i><span>Edmonton</span><i>✦</i><span>Winnipeg</span><i>✦</i><span>Toronto</span><i>✦</i><span>Ottawa</span><i>✦</i><span>Montreal</span><i>✦</i><span>Quebec City</span><i>✦</i><span>Halifax</span><i>✦</i>
				<span>Vancouver</span><i>✦</i><span>Victoria</span><i>✦</i><span>Kelowna</span><i>✦</i><span>Calgary</span><i>✦</i><span>Edmonton</span><i>✦</i><span>Winnipeg</span><i>✦</i><span>Toronto</span><i>✦</i><span>Ottawa</span><i>✦</i><span>Montreal</span><i>✦</i><span>Quebec City</span><i>✦</i><span>Halifax</span><i>✦</i>
			</div>
		</div>
	</div>
	<a class="deal-tag" href="/79oz/" aria-label="$79 ounce deals — shop budget ounces">
		<span class="tag-string" aria-hidden="true"></span>
		<span class="tag-card">
			<i class="tag-badge">Deal of the week</i>
			<b class="tag-price"><sup>$</sup>79<em>/oz</em></b>
			<span class="tag-note">Mix &amp; match budget ounces</span>
			<span class="tag-tear" aria-hidden="true"></span>
			<span class="tag-cta">Shop oz deals <?php echo xb_icon('arrow'); ?></span>
			<span class="tag-bar" aria-hidden="true"></span>
		</span>
		<span class="burst" aria-hidden="true"><b>FREE</b><span>1/8TH</span><i>1st order</i></span>
	</a>
</section>
<div id="content"></div>
